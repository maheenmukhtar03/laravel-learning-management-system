<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use DB;
use Carbon\Carbon;
use App\Models\User;
use Mail;
use Hash;
use Illuminate\Support\Str;
use App\Http\Requests\UserForgotPasswordRequest;
use App\Http\Requests\UserResetPasswordRequest;

class ForgotPasswordController extends Controller
{
    public function showForgetPasswordForm()
    {
        return view('auth.forgetPassword');
    }

    /**
     * Write code on Method
     *
     * @return response()
     */

     public function submitForgetPasswordForm(UserForgotPasswordRequest $request)
{
    $token = Str::random(64);

    // Get the user's name based on their email
    $user = User::where('email', $request->email)->first();

    if (!$user) {
        return back()->withInput()->withErrors(['error', 'User not found.']);
    }

    DB::table('password_resets')->insert([
        'email' => $request->email,
        'token' => $token,
        'created_at' => Carbon::now(),
    ]);

    Mail::send('emails.forgetPassword', ['token' => $token, 'name' => $user->name], function ($message) use ($request) {
        $message->to($request->email);
        $message->subject('Reset Password');
    });

    return back()->with('message', 'We have e-mailed your password reset link to ' . $request->email);
}
    // public function submitForgetPasswordForm(UserForgotPasswordRequest $request)
    // {
       

    //     $token = Str::random(64);

    //     DB::table('password_resets')->insert([
    //         'email' => $request->email,
    //         'token' => $token,
    //         'created_at' => Carbon::now(),
    //     ]);

    //     Mail::send('emails.forgetPassword', ['token' => $token], function ($message) use ($request) {
    //         $message->to($request->email);
    //         $message->subject('Reset Password');
    //     });

    //     return back()->with('message', 'We have e-mailed your password reset link!');
    // }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function showResetPasswordForm($token)
    {
        return view('auth.forgetPasswordLink', ['token' => $token]);
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    

    public function submitResetPasswordForm(UserResetPasswordRequest $request)
    {
        // Validation is handled by the CandidateResetPasswordRequest class
    
        // Get the email associated with the password reset token
        $resetData = DB::table('password_resets')
            ->where('token', $request->token)
            ->first();
    
        if (!$resetData) {
            return back()->withInput()->withErrors(['error', 'Invalid token!']);
        }
    
        // Use the email from the password reset token
        $email = $resetData->email;
    
        $user = User::where('email', $email)
            ->update(['password' => Hash::make($request->password)]);
    
        DB::table('password_resets')->where(['email' => $email])->delete();
    
        return redirect('/login')->with('message', 'Your password has been changed!');
    }
}
