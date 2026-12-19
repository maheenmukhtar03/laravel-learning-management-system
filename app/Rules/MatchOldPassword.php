<?php
  
namespace App\Rules;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Arr;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
  
class MatchOldPassword implements ValidationRule
{
    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function validate($attribute, $value, Closure $fail):void
    {
        $postData = request()->all();

        $currentPassword = Arr::get($postData, 'current_password');
        $newPassword = Arr::get($postData, 'new_password');

        $hashedPassword = Auth::user()->password;
        
        #check Current password is valid or not
        if(Hash::check($currentPassword,$hashedPassword)){
            
            #check Current password and new password are not same
            if(Hash::check($newPassword,$hashedPassword)){
                $fail(' Current and New Passwords are same');
            }
            
        }
        else
        {
            $fail('The :attribute is Invalid!.');
        }
    }
}