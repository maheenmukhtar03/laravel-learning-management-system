<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CreateAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::updateOrCreate(['email' => 'admin@example.com'], [
            'employee_id' => 'A00001',
            'worker_status' => 'Employed',
            'worker_type'  => '',
            'is_disabled' => 'No',
            'name' => 'Admin',
            'username' => 'TSadmin',
            'email' => 'admin@example.com',
            'password' => 'admin123',
            // password is code
            'first_name' =>'',
            'middle_name' => '',
            'last_name' => '',
            'name_alias' => '',
            'title_id' => '',
            'known_as' => '',
            'gender' => '',
            'person_details_valid_to' => '',
            'primary_contact_phone' =>'',

        ]);

        //User Detail
        UserDetail::updateOrCreate(['user_id' => $user->id], [ 

            'user_id'                           => $user->id,
            'dimension_display_value'           => '',
            'ethnic_origin_id'                  => '',
            'birth_date'                        => '',
            'address_state'                     => '',
            'address_city'                      => '',
            'address_street'                    => '',
            'is_fulltime_student'               => 'No',
            'marital_status'                    => 'None',
            'address_country_region_iso_code'   => '',
            'education'                         => '',
            'address_country_region_id'         => '',
            'summary_valid_from'                => '',
            'office_location'                   => '',
            'idsebs_code'                       => '',
            'ids_bar_code_number_seq'           => '',
        ]);

    
        $role = Role::updateOrCreate(['name' => 'admin'],['name' => 'admin']);
     
        $permissions = Permission::pluck('id','id')->all();
   
        $role->syncPermissions($permissions);
     
        $user->assignRole([$role->id]);
    }
}