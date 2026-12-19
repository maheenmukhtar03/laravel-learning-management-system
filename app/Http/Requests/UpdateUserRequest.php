<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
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
         // Let's get the route param by name to get the User object value
         $user = request()->route('user');
        
         $passwordCondition          = 'nullable|min:6|max:20';
         if(!empty($this->request->get('password')) && !is_null($this->request->get('password')))
         {
             $confirmPasswordCondition   = 'required|same:password|min:6|max:20';
         }else{
             $confirmPasswordCondition   = 'nullable|same:password|min:6|max:20';
         }
 
         return [
            'password'                  => $passwordCondition,
            'confirm_password'          => $confirmPasswordCondition,
            'position'                  => 'required|max:255',
            'password'                  => 'required|min:6|max:20',
            'confirm_password'          => 'required|same:password|min:6|max:20',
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
            'reporting_manager_id'      => 'required|max:255|regex:/^[0-9]+$/',
            'reporting_manager_name'    => 'required|max:255',
            'birth_date'                => 'required|date',
            'gender'                    => 'required|in:' . implode(',', config('constants.gender_options')),
            'marital_status'            => 'required|in:' . implode(',', config('constants.marital_status')),
            'religion'                  => 'required|max:100',
            'cnic'                      => 'required|min:13|max:13|regex:/^[0-9]+$/',
            'education'                 => 'required|max:100',
            'email'                     => 'required|max:255|email:rfc,dns|unique:users,email,' . $user->id,
            'phone'                     => 'required|min:11|max:11|regex:/^[0-9]+$/',
            'address'                   => 'required|max:100',
            'role'                      => 'required|exists:roles,id'
        ];

    }
}