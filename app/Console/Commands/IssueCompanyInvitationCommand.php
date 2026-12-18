<?php

namespace App\Console\Commands;

use App\Models\CompanyInvitation;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class IssueCompanyInvitationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'company-invitations:issue
        {--expires= : Expiry as ISO 8601 with an explicit offset or Z, e.g. "2027-01-31T23:59:00+03:00" or "2027-01-31T20:59:00Z"}
        {--issued-by= : Label identifying the platform operator issuing the invitation}';

    /**
     * ISO 8601 date-time that must end in "Z" or a "+HH:MM" / "-HH:MM" offset.
     */
    private const EXPIRES_FORMAT = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}(:\d{2})?(Z|[+-]\d{2}:\d{2})$/';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Issue a single-use company registration invitation code';

    public function handle(): int
    {
        $validator = Validator::make([
            'expires' => $this->option('expires'),
            'issued_by' => $this->option('issued-by'),
        ], [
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
        $code = CompanyInvitation::generateCode();

        $expiresAt = CarbonImmutable::parse($validated['expires']);

        $invitation = new CompanyInvitation;
        $invitation->code_hash = CompanyInvitation::hashCode($code);
        $invitation->issued_by = $validated['issued_by'];
        // Eloquent stores the wall-clock time without converting offsets, so convert to UTC first.
        $invitation->expires_at = $expiresAt->utc();
        $invitation->save();

        $this->info(sprintf('Company invitation #%d issued.', $invitation->id));
        $this->line(sprintf(
            'Expires: %s (%s UTC)',
            $expiresAt->format('Y-m-d H:i:s P'),
            $invitation->expires_at->format('Y-m-d H:i:s'),
        ));
        $this->newLine();
        $this->line($code);
        $this->newLine();
        $this->warn('This code is shown only once and cannot be recovered. Send it to the company securely.');

        return self::SUCCESS;
    }
}
