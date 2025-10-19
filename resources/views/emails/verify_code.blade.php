<!doctype html>
<html>
<head><meta charset="utf-8"></head>
<body>
    <p>Hi {{ $name ?: 'User' }},</p>
    <p>Your verification code is: <strong>{{ $code }}</strong></p>
    <p>Enter this code in the app to verify your account.</p>
    <p>Regards,<br/>Techerudite Practical Team</p>
</body>
</html>
