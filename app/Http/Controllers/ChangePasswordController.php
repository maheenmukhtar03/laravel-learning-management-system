<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\UserChangePasswordRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;
use App\Models\User;
use Beta\Microsoft\Graph\Model\UserType;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends Controller
{
    /**
     * Handle account registration request
     *
     * @param UserChangePasswordRequest $request
     *
     * @return \Illuminate\Http\Response
     */

    public function changePassword(UserChangePasswordRequest $request)
    {
        try
		{

            $validateValues = $request->validated();

            if (!empty($validateValues))
            {
                $newPassword = Arr::get($validateValues, 'new_password');
                $input['password']   = Hash::make($newPassword);
            
                $updatedPassword = User::where(['id' => Auth::user()->id])->update($input);
                if($updatedPassword)
                { 
                    return redirect(route('profile.index'))->with('success', "Password has been changed Successfully!");
                }
                else
                {
                    return redirect(route('profile.index'))->withErrors(['error', "Unable to change password. Please try again!"]);
                } 
            }
            else
            {
                return redirect(route('profile.index'))->withErrors(['error', "Whoops, looks like something went wrong."]);
            }
        
        }catch(\Exception $e)
		{
			return $this->getCustomExceptionMessage($e);
            
        }	    
    }
}
