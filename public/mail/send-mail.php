<?php
include "PHPMailer/PHPMailer/PHPMailerAutoload.php";

function send_mail_function($mailto, $message, $subject)
{

  $arrResultss = array();

  $email = $mailto;
  $subject = base64_decode($subject);
  $message = base64_decode($message);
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
    $mail->setFrom($setfrom, "Indev Jobs");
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
?>

<?php
$email_id = $_GET['email_id'];
$event_all = '';
$event_allKKK = $_GET['message'];
$event_all = "<div style=\"box-sizing:border-box;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif,'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol';background-color:#ffffff;color:#718096;height:100%;line-height:1.4;margin:0 auto;padding:0;max-width:950px;width:100%!important\">
    <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" role=\"presentation\" style=\"box-sizing:border-box;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif,'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol';background-color:#edf2f7;margin:0;padding:0;width:100%\">
        <tbody>
            <tr>
                <td align=\"center\" style=\"box-sizing:border-box;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif,'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol'\">
                    <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" role=\"presentation\" style=\"box-sizing:border-box;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif,'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol';margin:0;padding:0;width:100%\">
                        <tbody>
                            <tr>
                                <td style=\"box-sizing:border-box;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif,'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol';padding:25px 0;text-align:center\">
                                    <a href=\"https://indevjobs.org\" style=\"box-sizing:border-box;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif,'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol';color:#3d4852;font-size:19px;font-weight:bold;text-decoration:none;display:inline-block\" target=\"_blank\" data-saferedirecturl=\"\"><img style=\"width: 177px;\" src=\"https://indevjobs.org/public/assets/images/header/logo2.png\" /> </a>
                                </td>
                            </tr>
                            <tr>
                                <td width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" style=\"box-sizing:border-box;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif,'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol';background-color:#edf2f7;border-bottom:1px solid #edf2f7;border-top:1px solid #edf2f7;margin:0;padding:0;width:100%\">
                                    <table class=\"m_-7102513161103293488inner-body\" align=\"center\" width=\"570\" cellpadding=\"0\" cellspacing=\"0\" role=\"presentation\" style=\"box-sizing:border-box;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif,'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol';background-color:#ffffff;border-color:#e8e5ef;border-radius:2px;border-width:1px;margin:0 auto;padding:0;width:570px\">
                                        <tbody>
                                            <tr>
                                                <td style=\"box-sizing:border-box;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif,'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol';max-width:100vw;padding:32px\">
                                                    <p>Please be informed that the One-Time Password (OTP) you've received is valid for 10 minutes. 
                                                    Your OTP is: $event_allKKK </p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td style=\"box-sizing:border-box;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif,'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol'\">
                                    <table class=\"m_-7102513161103293488footer\" align=\"center\" width=\"570\" cellpadding=\"0\" cellspacing=\"0\" role=\"presentation\" style=\"box-sizing:border-box;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif,'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol';margin:0 auto;padding:0;text-align:center;width:570px\">
                                        <tbody>
                                            <tr>
                                                <td align=\"center\" style=\"box-sizing:border-box;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif,'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol';max-width:100vw;padding:32px\">
                                                    <p style=\"box-sizing:border-box;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif,'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol';line-height:1.5em;margin-top:0;color:#b0adc5;font-size:12px;text-align:center\">© 2023 IndevJobs. All rights reserved.</p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>
    <div class=\"yj6qo\"></div>
    <div class=\"adL\"></div>
</div>";
$txt = $event_all;

$mailto = $email_id;
$subject = base64_encode("Thank you for choosing IndevJobs");
$message = base64_encode($txt);
$send_mail1 = send_mail_function($mailto, $message, $subject);

if ($send_mail1['status'] == 1) {
  echo "success";
} else {
  echo "error";
}
