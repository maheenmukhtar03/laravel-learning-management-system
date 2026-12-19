<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserResetPasswordRequest extends FormRequest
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
            'password'                      => 'required|min:6|max:20',
            'password_confirmation'              => 'required|same:password|min:6|max:20',
        ];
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
                'password.required'                      => 'The Password field is required.',
                'password.min'                           => 'The Password must be at least :min characters.',
                'password.max'                           => 'The Password must not be greater than :max characters.',
                #confirm_password
                'password_confirmation.required'              => 'The Confirm Password field is required.',
                'password_confirmation.same'                  => 'The Confirm Password and Password must match.',
                'password_confirmation.min'                   => 'The Confirm Password must be at least :min characters.',
                'password_confirmation.max'                   => 'The Confirm Password must not be greater than :max characters.',
                       
         ];
    }
}
