<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'employee_id'               => 'required|unique:users,employee_id|max:50',
            'position'                  => 'required|max:255',
            'password'                  => 'required|min:6|max:20',
            'confirm_password'          => 'required|same:password',
            'name'                      => 'required|max:255',
            'father_name'               => 'required|max:255',
            'joining_date'              => 'required|date',
            'confirmation_date'         => 'required|date',
            'last_working_date'         => 'nullable|date',
            'employment_type'           => 'required|in:' . implode(',', config('constants.employment_type')),
            'job'                       => 'required|max:255',
            'job_type'                  => 'required|in:' . implode(',', config('constants.job_type')),
            'grade'                     => 'required|max:255',
            'region'                    => 'required|max:255',
            'business_unit'             => 'required|max:255',
            'department'                => 'required|max:255',
            'location'                  => 'required|max:255',
            'unit'                      => 'required|max:255',
            'city'                      => 'required|max:255',
            'office_location'           => 'required|max:255',
            'reporting_manager_id'      => 'required|exists:users,employee_id|max:50',
            'reporting_manager_name'    => 'required|max:255',
            'birth_date'                => 'required|date',
            'gender'                    => 'required|in:' . implode(',', config('constants.gender_options')),
            'marital_status'            => 'required|in:' . implode(',', config('constants.marital_status')),
            'religion'                  => 'required|max:100',
            'cnic'                      => 'required|regex:/^[0-9]{13}$/|unique:users,cnic',
            'education'                 => 'required|max:100',
            'email'                     => 'required|email:rfc|unique:users,email|max:255',
            'phone'                     => 'required|regex:/^[0-9]{11}$/|unique:users,phone',
            'address'                   => 'required|max:100',
            'role'                      => 'required|exists:roles,id',
        ];
        
    }
}