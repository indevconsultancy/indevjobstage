<?php
function send_mail_function($mailto, $message, $subject)
{

  $arrResultss = array();

  $email = $mailto;
  $subject = base64_decode($subject);
  $message = base64_decode($message) . '<br><br>Warm Regards,<br> UAC Portal Administrator <br><br> <img src="https://adqcc.indevconsultancy.in/images/logo.png" alt="logo" class="img-fluid"/>';
  if ($email != '') {

    $txt = str_replace('\.', '.', $message);

    $email_id_config = "editor@indevjobs.org";
    $mailhost = "tls://smtp.gmail.com";
    $email_pass_config = "aobb lvpv ovcb giob";
    $setfrom = "editor@indevjobs.org";
    $mailport = 587;
    $smtpSecure = "tls";
    date_default_timezone_set('Etc/UTC');

    $mail = new PHPMailer;
    $mail->isSMTP();

    $mail->SMTPDebug = 0;
    $mail->Debugoutput = 'html';
    $mail->Host = $mailhost;                        // Specify main and backup SMTP servers
    $mail->SMTPAuth = true;                         // Enable SMTP authentication
    $mail->Username = $email_id_config;             // SMTP username
    $mail->Password = $email_pass_config;           // SMTP password
    $mail->SMTPSecure = $smtpSecure;                // Enable TLS encryption, `ssl` also accepted
    $mail->Port = $mailport;                        // TCP port to connect to
    $mail->setFrom($setfrom, "UAC");
    $mail->addAddress($email);
    $mail->isHTML(true);                            // Set email format to HTML
    $mail->Subject = $subject;
    $mail->Body    = $txt;
    $mailsendto = $mail->send();
    //print_r($mail->ErrorInfo);
    // die;
    //////////////////////////////
    if ($mailsendto) {
      // echo "Success1";
      $arrResultss = array("status" => 1, "message" => "Success", "msg" => $txt);
    } else {
      // echo "Failed";
      $arrResultss = array("status" => 0, "message" => "Failed");
    }
    return $arrResultss;
  }
}
