<!DOCTYPE HTML>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Welcome to indevjobs customized alert system</title>
</head>

<body>
<div style="display:inline-block; padding:12px; border:1px solid #eee; border-radius:4px;">
<p style="font-family:Arial; font-size:13px; margin-bottom:15px;">Dear <strong>{{$data['name']}}</strong>,</p>
<p style="font-family:Arial;font-size:13px; margin-bottom:35px">Welcome to Indevjobs.org - The leading job portal for development sector.</p>


<table style="font-family:Arial; text-align:left; font-size:13px;" cellpadding="0" cellspacing="0" width="520px">
	<thead>
    	<tr>
        	<th colspan="2" style="padding:15px; background:#e60000; color:#fff; border:1px solid #e60000;">Your login credentials are as follows.</th>
        </tr>
    </thead>
    <tbody>
		<tr>
        	<th style="border:1px solid #ccc; border-right:none;border-bottom:none; padding:8px 15px;" width="80px">
            	URL :
            </th>
            
        	<td style="border:1px solid #ccc; border-left:none;border-bottom:none; padding:8px 15px;">
            	{{route('signin')}}
            </td>
        </tr>
    	<tr>
        	<th style="border:1px solid #ccc; border-right:none;border-bottom:none; padding:8px 15px;" width="80px">
            	Username :
            </th>
            
        	<td style="border:1px solid #ccc; border-left:none;border-bottom:none; padding:8px 15px;">
            	{{$data['email']}}
            </td>
        </tr>
        <tr>
        	<th style="border:1px solid #ccc; border-right:none; padding:8px 15px;">
            	Password link :
            </th>
        	<td style="border:1px solid #ccc; border-left:none; padding:8px 15px;">Click here to generate  your password.<a href="{{url('/recruiter-change-password/'.$data['user_id'])}}}}" style="background:#e60000; padding:5px 15px; border-radius:4px; color:#fff; font-size:13px; text-decoration:none;">password  Link</a></p>
            </td>
        </tr>
    </tbody>
</table>
<p style="font-family:Arial;font-size:13px; margin-top:15px; margin-bottom:45px;">Now you can edit and update your profile.</p> 

<p style="font-family:Arial;font-size:13px;">Thanks & Best Regards,</p>
<p style="font-family:Arial;font-size:13px;"> Webmaster, Indevjobs.org</p>
</div>
</body>
</html>
