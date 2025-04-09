<!DOCTYPE HTML>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Welcome to indevjobs customized alert system</title>
</head>

<body>
<div style="display:inline-block; padding:12px; border:1px solid #eee; border-radius:4px;">
<p style="font-family:Arial; font-size:13px; margin-bottom:15px;">Hi {{$data['name']}},</p>
<p style="font-family:Arial;font-size:13px; margin-bottom:35px">Thank you for validating your details. Your credential is given below. You may use it to change your preference at any point in time.</p>

<table style="font-family:Arial; text-align:left; font-size:13px;" cellpadding="0" cellspacing="0" width="520px">

    <tbody>
		<tr>
        	<th style="border:1px solid #ccc; border-right:none;border-bottom:none; padding:8px 15px;" width="80px">
            	URL:
            </th>
            
        	<td style="border:1px solid #ccc; border-left:none;border-bottom:none; padding:8px 15px;">
            	{{route('signin')}}
            </td>
        </tr>
    	<tr>
        	<th style="border:1px solid #ccc; border-right:none;border-bottom:none; padding:8px 15px;" width="80px">
            	Username:
            </th>
            
        	<td style="border:1px solid #ccc; border-left:none;border-bottom:none; padding:8px 15px;">
            	{{$data['email']}}
            </td>
        </tr>
        <tr>
        	<th style="border:1px solid #ccc; border-right:none; padding:8px 15px;">
            	Password:
            </th>
        	<td style="border:1px solid #ccc; border-left:none; padding:8px 15px;">
            	{{$data['password']}}
            </td>
        </tr>
    </tbody>
</table>

<p style="font-family:Arial;font-size:13px; margin-top:15px; margin-bottom:45px;">In case of any problem, do write to editor@indevjobs.org. We will be happy to support you.</p> 

<p style="font-family:Arial;font-size:13px;">Best regards,</p>
<p style="font-family:Arial;font-size:13px;"> <strong>Editor</strong>.</p>
</div>
</body>
</html>
