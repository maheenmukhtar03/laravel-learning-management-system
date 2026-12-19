<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Reference data the application expects to exist.
 */
class LookupSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Goal workflow statuses (see config/constants.php -> goal_status_id)
        foreach ([1 => 'Goals assigned', 2 => 'Approved by employee', 3 => 'Approved by HOD', 4 => 'Locked by HR'] as $id => $name) {
            DB::table('goal_statuses')->updateOrInsert(['id' => $id], ['name' => $name, 'created_at' => $now, 'updated_at' => $now]);
        }

        foreach ([1 => 'Training feedback', 2 => 'Trainer feedback'] as $id => $name) {
            DB::table('feedback_types')->updateOrInsert(['id' => $id], ['name' => $name, 'created_at' => $now, 'updated_at' => $now]);
        }

        // Default rating scale for training feedback
        foreach (['Excellent', 'Good', 'Average', 'Poor'] as $answer) {
            DB::table('answers')->updateOrInsert(['answer' => $answer], ['employee_display' => 1, 'created_at' => $now, 'updated_at' => $now]);
        }

        foreach (['Head Office', 'Training Room', 'Online'] as $location) {
            DB::table('locations')->updateOrInsert(['name' => $location], ['created_at' => $now, 'updated_at' => $now]);
        }

        // Settings edited from the "API Settings" and "Review Deadlines" screens
        $settings = [
            'api_environment_type'                        => 'sandbox',
            'enabled_or_disabled_cron'                    => '0',
            'employees_sync_cron_interval'                => '60',
            'dynamics_odata_employees_token_api_url'      => '',
            'dynamics_odata_employees_sandbox_api_url'    => '',
            'dynamics_odata_employees_production_api_url' => '',
            'dynamics_odata_employees_api_query_limit'    => '100',
            'mid_year_review_start'                       => '',
            'mid_year_review_end'                         => '',
            'final_year_review_start'                     => '',
            'final_year_review_end'                       => '',
        ];
        foreach ($settings as $name => $value) {
            DB::table('configurations')->updateOrInsert(['name' => $name], ['value' => $value]);
        }
    }
}
