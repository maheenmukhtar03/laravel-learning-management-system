<h3>Hello, {{ $name }}!</h3>
<p>Please click on the following link to reset your password:</p>
<a href="{{ route('reset.password.get', $token) }}">Reset Password</a>

<p>If you did not request this forgotten password email, no action
    is needed, your password will not be reset. However, you may want to log into
    your account and change your security password as someone may have guessed it.</p>
<p>Thanks</p>
