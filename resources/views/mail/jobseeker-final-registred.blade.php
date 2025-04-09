<!DOCTYPE html>
<html>
<head>
    <title>Indevjobs.org</title>
</head>
<body>
    <p>Dear Sir,</p>
	
<table style="font-family:Arial; text-align:left; font-size:13px;" cellpadding="0" cellspacing="0" width="520px">
	<thead>
    	<tr>
        	<th colspan="2" style="padding:15px; background:#e60000; color:#fff; border:1px solid #e60000;">{{$data[0]->name}} is registered successfully.</th>
        </tr>
    </thead>
    <tbody>
    	<tr>
        	<th style="border:1px solid #ccc; border-right:none;border-bottom:none; padding:8px 15px;" width="80px">
            	Age :
            </th>
        	<td style="border:1px solid #ccc; border-left:none;border-bottom:none; padding:8px 15px;">
            	{{$data[0]->age}}
            </td>
        </tr>
        <tr>
        	<th style="border:1px solid #ccc; border-right:none; padding:8px 15px;">
            	Qualification:
            </th>
        	<td style="border:1px solid #ccc; border-left:none; padding:8px 15px;">
            	{{$data[0]->qualification_name}}
            </td>
        </tr>
    </tbody>
</table>
    <p>Thanks & Best Regards</p>
    <p>Indevjobs</p>
</body>
</html>
 
