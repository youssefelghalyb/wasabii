<?php

namespace Modules\Core\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Core\Enums\UserRole;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => env('ADMIN_EMAIL', 'admin@wassabii.test')], [
            'name' => 'Wassabii Admin',
            'password' => env('ADMIN_PASSWORD', 'password'),
            'role' => UserRole::Admin,
            'job_title' => 'Founder',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        User::updateOrCreate(['email' => 'team@wassabii.test'], [
            'name' => 'Sara Nabil',
            'password' => 'password',
            'role' => UserRole::Team,
            'job_title' => 'Project Manager',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
    }
}
