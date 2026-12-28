<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $owner = config('portfolio.owner');

        if (blank($owner['password']) || (app()->isProduction() && $owner['password'] === 'password')) {
            throw new RuntimeException('Set a private OWNER_PASSWORD in the .env file before seeding.');
        }

        $this->createUser($owner['name'], $owner['email'], $owner['password'], isOwner: true);

        // A regular account, used only to check that non-owners are denied access.
        if (! app()->isProduction()) {
            $this->createUser('Demo Visitor', 'visitor@example.com', 'password', isOwner: false);
        }

        $this->call(ProjectSeeder::class);
    }

    private function createUser(string $name, string $email, string $password, bool $isOwner): void
    {
        $user = User::firstOrNew(['email' => $email]);

        // is_owner is not mass assignable, so no web request can ever set it.
        $user->forceFill([
            'name' => $name,
            'password' => $password,
            'is_owner' => $isOwner,
            'email_verified_at' => now(),
        ])->save();
    }
}
