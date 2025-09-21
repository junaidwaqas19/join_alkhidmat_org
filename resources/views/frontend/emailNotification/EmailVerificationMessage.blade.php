<!DOCTYPE html>
<html>
<head>
    <title>Mail From Al-khidmat Org</title>
</head>
<body>
    <h5>Welcom In AlKhdimat</h5>
    <p> Dear {{ $user['name'] }};</p>
     <p>You email verify. Kindly click folloing link to change password <br>
     </p>
     <a href="{{ route('passwordChange',$user['token']) }}" target="_blank">Reset Password</a>
</html>
