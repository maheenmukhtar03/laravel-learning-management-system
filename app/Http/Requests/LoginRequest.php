<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Factory as ValidationFactory;
use Illuminate\Support\Facades\Auth;

class LoginRequest extends FormRequest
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
            'employee_id' => 'required',
            'password' => 'required'
        ];
    }

    /**
     * Get the needed authorization credentials from the request.
     *
     * @return array
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function getCredentials()
    {
        // The form field for providing username or password
        // have name of "username", however, in order to support
        // logging users in with both (username and email)
        // we have to check if user has entered one or another
        $employeeId = $this->get('employee_id');

        if ($this->isEmail($employeeId)) {
            return [
                'email' => $employeeId,
                'password' => $this->get('password')
            ];
        }

        $loginFields = ['employee_id'];

        foreach ($loginFields as $field) 
        {
            $credentials = [
                $field => $employeeId,
                'password' => $this->get('password'),
                'last_working_date' => NULL
            ];
            
            // Attempt to log in with the current field
            if (Auth::attempt($credentials)) {
                return $credentials; // Return the valid credentials
            }
        }

        return $this->only('employee_id', 'password');
    }

    /**
     * Validate if provided parameter is valid email.
     *
     * @param $param
     * @return bool
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    private function isEmail($param)
    {
        $factory = $this->container->make(ValidationFactory::class);

        return ! $factory->make(
            ['employee_id' => $param],
            ['employee_id' => 'email']
        )->fails();
    }


     /**
     * Custom message for validation
     *
     * @return array
     */
    public function messages()
    {
         return [
                     
                #password
                'employee_id.required'                          => 'The Username field is required.',
                'password.required'                          => 'The Password field is required.',

         ];
    }

}
