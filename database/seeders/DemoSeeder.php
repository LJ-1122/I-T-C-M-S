<?php

namespace Database\Seeders;

use App\Enums\CompanyRole;
use App\Models\JobType;
use App\Models\Role;
use App\Models\Team;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderPhoto;
use App\Tenancy\CurrentTenant;
use App\WorkOrders\WorkOrderWorkflow;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Two invented companies to try the app with: php artisan db:seed --class=DemoSeeder
 *
 * Every account has the password "password", so it refuses to run in
 * production. The work orders go through WorkOrderWorkflow, so their history
 * is the real one.
 */
class DemoSeeder extends Seeder
{
    private const PASSWORD = 'password';

    /** Whether the company being created writes in Arabic. */
    private bool $arabic = true;

    public function __construct(
        private readonly CurrentTenant $currentTenant,
        private readonly WorkOrderWorkflow $workflow,
    ) {}

    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('The demo accounts have a public password. They must not exist in production.');
        }

        if (Tenant::query()->where('slug', 'like', 'demo-%')->exists()) {
            $this->command->warn('The demo companies already exist.');

            return;
        }

        DB::transaction(function (): void {
            $this->company('nakhla', 'شركة النخلة التجريبية', [
                ['name' => 'فريق عمّان', 'followUp' => 'سارة', 'technicians' => ['أحمد', 'خالد']],
                ['name' => 'فريق إربد', 'followUp' => 'ليلى', 'technicians' => ['عمر']],
            ], ['تركيب ألياف', 'استبدال راوتر', 'صيانة برج'], [
                'عمّان، شارع الجامعة، مبنى 12', 'إربد، شارع الحصن، مبنى 4', 'الزرقاء، حي النخيل، مبنى 7',
            ]);
            $this->company('cedar', 'Cedar Demo Networks', [
                ['name' => 'North team', 'followUp' => 'Dana', 'technicians' => ['Sami', 'Nour']],
            ], ['Fiber installation', 'Router replacement'], [
                'Irbid, University Street, building 3', 'Ajloun, Castle Road, building 9',
            ]);
        });

        $this->command->info('Demo accounts, all with the password "'.self::PASSWORD.'":');
        $this->command->table(['Company', 'Role', 'Email'], User::query()
            ->with(['tenant', 'role'])
            ->where('email', 'like', '%@demo-%.test')
            ->orderBy('id')
            ->get()
            ->map(fn (User $user): array => [$user->tenant?->name, $user->role?->display_name, $user->email])
            ->all());
    }

    /**
     * @param  array<int, array{name: string, followUp: string, technicians: array<int, string>}>  $teams
     * @param  array<int, string>  $jobTypes
     * @param  array<int, string>  $addresses
     */
    private function company(string $slug, string $name, array $teams, array $jobTypes, array $addresses): void
    {
        $this->arabic = $slug === 'nakhla';
        $tenant = Tenant::query()->create(['name' => $name, 'slug' => "demo-{$slug}", 'status' => 'active']);
        $admin = $this->user($tenant, $slug, 'admin', $this->say('رامي', 'Omar'), CompanyRole::CompanyAdmin);

        $this->currentTenant->run($tenant, function () use ($tenant, $slug, $teams, $jobTypes, $addresses, $admin): void {
            $types = array_map(fn (string $type): JobType => JobType::query()->create(['name' => $type]), $jobTypes);
            $technicianNumber = 0;

            foreach ($teams as $index => $data) {
                $followUp = $this->user($tenant, $slug, 'followup'.($index + 1), $data['followUp'], CompanyRole::FollowUp);
                $team = Team::query()->create(['name' => $data['name'], 'follow_up_id' => $followUp->id]);
                $technicians = array_map(function (string $technician) use ($tenant, $slug, $team, &$technicianNumber): User {
                    $technicianNumber++;

                    return $this->user($tenant, $slug, "tech{$technicianNumber}", $technician, CompanyRole::Technician, $team);
                }, $data['technicians']);

                $this->workOrders($admin, $followUp, $team, $technicians, $types, $addresses);
            }

            $this->user($tenant, $slug, 'free', $this->say('يزن', 'Rana'), CompanyRole::Technician);
        });
    }

    /**
     * One work order in every status.
     *
     * @param  array<int, User>  $technicians
     * @param  array<int, JobType>  $types
     * @param  array<int, string>  $addresses
     */
    private function workOrders(User $admin, User $followUp, Team $team, array $technicians, array $types, array $addresses): void
    {
        $steps = [
            'new' => [],
            'assigned' => ['assign'],
            'in_progress' => ['assign', 'start', 'photo'],
            'submitted' => ['assign', 'start', 'photo', 'submit'],
            'returned' => ['assign', 'start', 'photo', 'submit', 'return'],
            'approved' => ['assign', 'start', 'photo', 'submit', 'approve'],
            'cancelled' => ['cancel'],
        ];
        $day = 0;

        foreach (array_values($steps) as $index => $actions) {
            $type = $types[$index % count($types)];
            $address = $addresses[$index % count($addresses)];
            $technician = $technicians[$index % count($technicians)];
            $workOrder = $this->workflow->create($admin, $team->id, [
                'title' => $type->name.' - '.str($address)->before('،')->before(','),
                'job_type_id' => $type->id,
                'address' => $address,
                'customer_name' => $this->say('عميل تجريبي ', 'Demo customer ').($index + 1),
                'customer_phone' => '+962 7 0000 000'.$index,
                'scheduled_for' => now('Asia/Amman')->addDays($day++ - 1)->format('Y-m-d'),
            ]);

            foreach ($actions as $action) {
                $version = (int) $workOrder->refresh()->version;

                match ($action) {
                    'assign' => $this->workflow->assign($workOrder, $version, $followUp, $technician->id),
                    'start' => $this->workflow->start($workOrder, $version, $technician),
                    'photo' => $this->photo($workOrder),
                    'submit' => $this->workflow->submit($workOrder, $version, $technician, $this->say('تم العمل، والإشارة ممتازة.', 'Done, the signal is strong.')),
                    'return' => $this->workflow->return($workOrder, $version, $followUp, $this->say('صورة الملصق غير واضحة.', 'The label is not readable.')),
                    'approve' => $this->workflow->approve($workOrder, $version, $followUp),
                    'cancel' => $this->workflow->cancel($workOrder, $version, $followUp, $this->say('ألغى العميل الطلب.', 'The customer cancelled.')),
                };
            }
        }
    }

    private function say(string $arabic, string $english): string
    {
        return $this->arabic ? $arabic : $english;
    }

    private function photo(WorkOrder $workOrder): void
    {
        // The logo stands in for a photo of the site.
        $image = (string) file_get_contents(public_path('apple-touch-icon.png'));
        $path = "photos/{$workOrder->tenant_id}/{$workOrder->id}/demo-".$workOrder->openRound()->firstOrFail()->id.'.png';
        Storage::put($path, $image);

        (new WorkOrderPhoto)->forceFill([
            'work_order_round_id' => $workOrder->openRound()->firstOrFail()->id,
            'path' => $path,
            'mime_type' => 'image/png',
            'size' => strlen($image),
        ])->save();
    }

    private function user(Tenant $tenant, string $slug, string $account, string $name, CompanyRole $role, ?Team $team = null): User
    {
        $user = (new User)->forceFill([
            'tenant_id' => $tenant->id,
            'role_id' => Role::query()->where('name', $role->value)->valueOrFail('id'),
            'team_id' => $team?->id,
            'name' => $name,
            'email' => "{$account}@demo-{$slug}.test",
            'email_verified_at' => now(),
            'password' => self::PASSWORD,
        ]);
        $user->save();

        return $user;
    }
}
