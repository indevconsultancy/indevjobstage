<?php
require_once "PHPMailer/PHPMailer/PHPMailerAutoload.php";
$mail = new PHPMailer;
$mail->IsSMTP();  
 //$mail->isSMTP();  
//Enable SMTP debugging. 
$mail->SMTPDebug = 2;       
$mail->Host = "smtp.gmail.com";
//Set this to true if SMTP host requires authentication to send email
$mail->SMTPAuth = true;                          
//Provide username and password     
$mail->Username = "indevjobs.org@gmail.com";                 
$mail->Password = "Zaxscd@357";                           
//If SMTP requires TLS encryption then set it
$mail->SMTPSecure = "ssl";                           
//Set TCP port to connect to 
$mail->Port = 465;                                   

$mail->From = "indevjobs.org@gmail.com";
$mail->FromName = "Indve Job";

$mail->addAddress("sanjeevmahto01124@gmail.com", "sonu");

$mail->isHTML(true);

$mail->Subject = "Demo to send mail";
$mail->Body = "Dear sonu kumar gupta <br><br> Your Login Credentials username is Sonukumarg337@gmail.com and password: 12345";


if(!$mail->send()) 
{
    echo "Mailer Error: " . $mail->ErrorInfo;
    
} 
else 
{
  
    return 1;
}
?>