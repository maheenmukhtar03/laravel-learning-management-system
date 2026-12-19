<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Run `php artisan permission:create-permission-routes` first so the admin role receives every permission.
     */
    public function run(): void
    {
        $this->call([
            LookupSeeder::class,
            CreateAdminUserSeeder::class,
        ]);
    }
}
