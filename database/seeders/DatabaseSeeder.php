<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->seedAdminUser();

        $this->call(PortfolioSeeder::class);
    }

    /**
     * The admin credentials come from the environment, never from this file —
     * a password committed to a repository is a published password, and the
     * panel it opens is the only thing guarding the site.
     *
     * With nothing set, a random password is generated and printed once. The
     * password is only ever written when the account is first created, so
     * re-seeding never quietly resets a password that has since been changed.
     */
    private function seedAdminUser(): void
    {
        $email = (string) (env('ADMIN_EMAIL') ?: 'admin@example.com');

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->name = (string) (env('ADMIN_NAME') ?: 'Site Owner');

        if ($user->exists) {
            $user->save();

            $this->command?->info("Admin account {$email} already exists; its password was left alone.");
            $this->command?->info('Change it with: php artisan admin:account --password=...');

            return;
        }

        $password = (string) (env('ADMIN_PASSWORD') ?: '');
        $wasGenerated = blank($password);

        if ($wasGenerated) {
            $password = Str::password(20);
        }

        $user->password = $password;
        $user->save();

        if ($wasGenerated) {
            $this->command?->warn('----------------------------------------------------------');
            $this->command?->warn("Admin account created: {$email}");
            $this->command?->warn("Generated password:    {$password}");
            $this->command?->warn('Save it now — it is not stored anywhere else.');
            $this->command?->warn('----------------------------------------------------------');
        }
    }
}
