{{-- Email for new user registration --}}
<p>Hello {{ $admin->first_name }},</p>
<p>Your account has been created. Here is your temporary password:</p>
<p>
    <strong>{{ $plainPassword }}</strong>
</p>
<p>
    You can log in using this password. For your security, you may change your password using the link below:
</p>
<p>
    <a href="{{ $resetUrl }}">Change your password</a>
</p>
<p>
    Thank you!
</p>
