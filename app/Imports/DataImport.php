<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Carbon\Carbon;

class DataImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $existingUser = User::where('employee_id', $row[1] ?? null)->first();

        if ($existingUser) {
        //     // Update the existing user if needed
        //     $existingUser->update([
        //         'image'                         => $row[0] ?? null,
        //         'employee_id'                   => $row[1] ?? null,
        //         'password'                      => $row[2] ?? null,
        //         'name'                          => $row[3] ?? null,
        //         'father_name'                   => $row[4] ?? null,
        //         'joining_date'                  => $this->transformDate($row[5]) ?? null,
        //         'confirmation_date'             => $this->transformDate($row[6]) ?? null,
        //         'last_working_date'             => $this->transformDate($row[7]) ?? null,
        //         'employment_type'               => $row[8] ?? null,
        //         'position'                      => $row[9] ?? null,
        //         'job'                           => $row[10] ?? null,
        //         'job_type'                      => $row[11] ?? null,
        //         'grade'                         => $row[12] ?? null,
        //         'region'                        => $row[13] ?? null,
        //         'business_unit'                 => $row[14] ?? null,
        //         'department'                    => $row[15] ?? null,
        //         'location'                      => $row[16] ?? null,
        //         'unit'                          => $row[17] ?? null,
        //         'city'                          => $row[18] ?? null,
        //         'office_location'               => $row[19] ?? null,
        //         'reporting_manager_id'          => $row[20] ?? null,
        //         'reporting_manager_name'        => $row[21] ?? null,
        //         'birth_date'                    => $row[22] ?? null,
        //         'gender'                        => $row[23] ?? null,
        //         'marital_status'                => $row[24] ?? null,
        //         'religion'                      => $row[25] ?? null,
        //         'education'                     => $row[26] ?? null,
        //         'cnic'                          => $row[27] ?? null,
        //         'email'                         => $row[28] ?? null,
        //         'phone'                         => $row[29] ?? null,
        //         'address'                       => $row[30] ?? null,
        //     ]);
    
        //     return null;
        }
        else
        {
            return new User([
                'image'                         => $row[0] ?? null,
                'employee_id'                   => $row[1] ?? null,
                'password'                      => $row[1] ?? null,
                'name'                          => $row[2] ?? null,
                'father_name'                   => $row[3] ?? null,
                'joining_date'                  => $this->transformDate($row[4]) ?? null,
                'confirmation_date'             => $this->transformDate($row[5]) ?? null,
                'last_working_date'             => $this->transformDate($row[6]) ?? null,
                'employment_type'               => $row[7] ?? null,
                'position'                      => $row[8] ?? null,
                'job'                           => $row[9] ?? null,
                'job_type'                      => $row[10] ?? null,
                'grade'                         => $row[11] ?? null,
                'region'                        => $row[12] ?? null,
                'business_unit'                 => $row[13] ?? null,
                'department'                    => $row[14] ?? null,
                'location'                      => $row[15] ?? null,
                'unit'                          => $row[16] ?? null,
                'city'                          => $row[17] ?? null,
                'office_location'               => $row[18] ?? null,
                'reporting_manager_id'          => $row[19] ?? null,
                'reporting_manager_name'        => $row[20] ?? null,
                'birth_date'                    => $row[21] ?? null,
                'gender'                        => $row[22] ?? null,
                'marital_status'                => $row[23] ?? null,
                'religion'                      => $row[24] ?? null,
                'education'                     => $row[25] ?? null,
                'cnic'                          => $row[26] ?? null,
                'email'                         => $row[27] ?? null,
                'phone'                         => $row[28] ?? null,
                'address'                       => $row[29] ?? null,
            ]);
       }
    }

    private function transformDate($value)
    {
        if (!$value) {
            return null;
        }

        try {
            // Check if the value is an Excel date number (i.e., numeric)
            if (is_numeric($value)) {
                return Carbon::createFromFormat('Y-m-d', Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value))->format('Y-m-d'));
            }

            // Otherwise, assume it's already a date string (e.g., YYYY-MM-DD)
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            \Log::error('Error parsing date: ' . $value);
            return null;
        }
    }

}
