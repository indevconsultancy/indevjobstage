<!DOCTYPE HTML>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Confirm your registration</title>
</head>

<body>
<div style="display:inline-block; padding:12px; border:1px solid #eee; border-radius:4px; margin-bottom:40px;">
  <p style="margin:0; font-size:13px; color:#aaa; font-family: 'arial', sans-serif; letter-spacing:1px;">Hi {{$data['name']}},  </p>
  <div style="display:flex; flex-direction: column; font-family: 'arial', sans-serif;">
    <div style="padding :30px; text-align:center;">
      <p style="margin:0; font-size:13px; color:#aaa; font-family: 'arial', sans-serif; letter-spacing:1px;">Greetings from indevjobs.org and thanks for registration.  </p>
      <p style="margin:0; font-size:13px; color:#aaa;font-family: 'arial', sans-serif; letter-spacing:1px; margin-top:.4em;">To confirm registration, please <a href="{{route('thankyou')}}"> <strong> click here</strong></a>.</p>
    </div>
    
</div>
<p style="font-family: 'arial', sans-serif;font-size:13px;">Best regards,</p>
<p style="font-family: 'arial', sans-serif;font-size:13px;"> <strong>Editor</strong>.</p>
<p style="font-family: 'arial', sans-serif;font-size:13px;"> In case of any problem, do write to editor@indevjobs.org.</p>
</div>

</body>
</html>




