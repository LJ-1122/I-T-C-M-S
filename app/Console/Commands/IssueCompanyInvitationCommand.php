<?php

namespace App\Console\Commands;

use App\Actions\IssueCompanyInvitation;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Contracts\Console\PromptsForMissingInput;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class IssueCompanyInvitationCommand extends Command implements PromptsForMissingInput
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'company-invitations:issue
        {email : Email address of the person who will become the Company Admin}
        {--expires= : Expiry, 7 days from now by default, as ISO 8601 with an explicit offset or Z, e.g. "2027-01-31T23:59:00+03:00" or "2027-01-31T20:59:00Z"}
        {--issued-by=TickLink : Label identifying the platform owner issuing the invitation}';

    /**
     * ISO 8601 date-time that must end in "Z" or a "+HH:MM" / "-HH:MM" offset.
     */
    private const EXPIRES_FORMAT = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}(:\d{2})?(Z|[+-]\d{2}:\d{2})$/';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Issue a single-use link that lets one company register';

    /**
     * The question for an email address that was left out.
     *
     * @return array<string, string>
     */
    protected function promptForMissingArgumentsUsing(): array
    {
        return ['email' => 'Email address of the Company Admin'];
    }

    public function handle(IssueCompanyInvitation $issue): int
    {
        $validator = Validator::make([
            'email' => Str::lower((string) $this->argument('email')),
            'expires' => $this->option('expires') ?? now('Asia/Amman')->addDays(IssueCompanyInvitation::DEFAULT_DAYS)->toIso8601String(),
            'issued_by' => $this->option('issued-by'),
        ], [
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'expires' => ['bail', 'required', 'string', 'regex:'.self::EXPIRES_FORMAT, 'date', 'after:now'],
            'issued_by' => ['required', 'string', 'max:255'],
        ], [
            'expires.regex' => 'The expires option must be an ISO 8601 date-time with a timezone offset or Z, e.g. 2027-01-31T23:59:00+03:00.',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $validated = $validator->validated();
        $expiresAt = CarbonImmutable::parse($validated['expires']);

        [$invitation, $link] = $issue->handle($validated['email'], $validated['issued_by'], $expiresAt);

        $this->info(sprintf('Company invitation #%d issued for %s.', $invitation->id, $validated['email']));
        $this->line(sprintf(
            'Expires: %s (%s UTC)',
            $expiresAt->format('Y-m-d H:i:s P'),
            $invitation->expires_at->format('Y-m-d H:i:s'),
        ));
        $this->newLine();
        $this->line($link);
        $this->newLine();
        $this->warn('This link is shown only once and cannot be recovered. Send it only to the person it was issued for.');

        return self::SUCCESS;
    }
}
