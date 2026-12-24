<?php

namespace App\Console\Commands;

use App\Models\PlatformOwner;
use Illuminate\Console\Command;
use Illuminate\Contracts\Console\PromptsForMissingInput;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class SavePlatformOwnerCommand extends Command implements PromptsForMissingInput
{
    /**
     * @var string
     */
    protected $signature = 'platform-owner:save
        {email : Email address of the owner}
        {--name= : Name shown on the invitations that the owner issues (TickLink for a new owner)}';

    /**
     * @var string
     */
    protected $description = 'Create a platform owner, or give an existing one a new password and a new authenticator app';

    /**
     * @return array<string, string>
     */
    protected function promptForMissingArgumentsUsing(): array
    {
        return ['email' => 'Email address of the owner'];
    }

    public function handle(): int
    {
        $email = Str::lower((string) $this->argument('email'));
        $owner = PlatformOwner::query()->firstOrNew(['email' => $email], ['name' => 'TickLink']);

        $validator = Validator::make([
            'email' => $email,
            'name' => $this->option('name') ?? $owner->name,
            // Asked for, never an option: options stay in the terminal's history.
            'password' => $this->secret('Password'),
        ], [
            'email' => ['required', 'email', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', Password::default()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $owner->fill($validator->validated())->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        $this->info("Saved {$owner->email}. Sign in now to connect an authenticator app:");
        $this->line(route('platform.login'));

        return self::SUCCESS;
    }
}
