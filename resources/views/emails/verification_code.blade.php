<!DOCTYPE html>
<html>
<head>
    <title>Laravel Auth API Verification Code</title>
</head>
<body>
    <p>Use the following verification code to complete registration:</p>
    <p><strong>{{ $verificationCode }}</strong></p>
    <p>Registration link: <a href="{{ $registerUrl }}">{{ $registerUrl }}</a></p>
</body>
</html>

