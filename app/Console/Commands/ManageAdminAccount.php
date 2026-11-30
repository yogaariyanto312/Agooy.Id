<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ManageAdminAccount extends Command
{
    protected $signature = 'admin:account
                            {--name= : Set the display name}
                            {--email= : Set the sign-in email address}
                            {--password= : Set a new password}';

    protected $description = 'Show or update the admin account from the server — the way back in if sign-in codes cannot be received';

    public function handle(): int
    {
        $user = User::query()->oldest('id')->first();

        if (! $user) {
            $this->error('No admin account exists yet. Run `php artisan db:seed` first.');

            return self::FAILURE;
        }

        $changes = array_filter([
            'name' => $this->option('name'),
            'email' => $this->option('email'),
            'password' => $this->option('password'),
        ], fn (?string $value): bool => filled($value));

        if ($changes === []) {
            $this->line('Admin account:');
            $this->line("  Name:  {$user->name}");
            $this->line("  Email: {$user->email}");
            $this->newLine();
            $this->comment('Change it with --name, --email, or --password.');
            $this->comment('Sign-in codes are emailed, so a working mailer is required to use the panel.');

            return self::SUCCESS;
        }

        $validator = Validator::make($changes, [
            'name' => ['sometimes', 'string', 'min:2', 'max:120'],
            'email' => ['sometimes', 'string', 'email:rfc', 'max:190', Rule::unique('users')->ignore($user)],
            'password' => ['sometimes', 'string', Password::default()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        // The model hashes the password on the way in, and changing it here
        // deliberately skips the emailed confirmation: this command already
        // requires shell access to the server.
        $user->fill($validator->validated())->save();

        $this->info('Admin account updated.');
        $this->line("  Name:  {$user->name}");
        $this->line("  Email: {$user->email}");

        if (array_key_exists('password', $changes)) {
            $this->line('  Password: changed');
        }

        return self::SUCCESS;
    }
}
