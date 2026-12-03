<?php

namespace Modules\Core\Database\Seeders;

use Illuminate\Database\Seeder;

class CoreDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            StaffSeeder::class,
            ShowcaseSeeder::class,
        ]);

        if (app()->environment('local', 'testing') || config('app.debug')) {
            $this->call(DemoDataSeeder::class);
        }
    }
}
