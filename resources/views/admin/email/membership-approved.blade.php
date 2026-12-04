<!DOCTYPE html>
<html>

<head>
    <title>PPF Kuwait Membership Application Approved</title>
</head>

<body>
    <p>Dear {{ $memberName }},</p>
    <p>We are pleased to let you know that your membership application has been approved. Welcome to PPF Kuwait!</p>
    <p>Username: {{ $username }}</p>
    @if ($temporaryPassword !== null)
        <p>Temporary password: {{ $temporaryPassword }}</p>
        <p>Please change your temporary password after signing in.</p>
    @else
        <p>Sign in with your existing password. If you have forgotten it, you can <a href="{{ route('forgot.password') }}">request a password reset</a>.</p>
    @endif
    <p><a href="{{ route('login') }}">Sign in to your member account</a></p>
    <p>Kind regards,<br />PPF Kuwait Membership Team</p>
</body>

</html>
