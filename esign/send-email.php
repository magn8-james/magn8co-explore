<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$siteName = site_name();
$fromEmail = from_email();
$imgPrefix = img_prefix();
$phoneNumber = phone_number();
$emailPassword = email_password();
$url = site_url();

function sendSuccessfulSigniningEmail($leadID)
{
    global $scdb;
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;

    $learner = $scdb->get_row("SELECT firstName, emailAddress FROM leads WHERE ID = '" . $leadID . "';");

    $mail = new PHPMailer(true);
    try {
        //Server settings
        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
        $mail->isSMTP();
        //$mail->SMTPDebug  = 3;// Send using SMTP
        $mail->Host = 'smtp.office365.com';                    // Set the SMTP server to send through
        $mail->SMTPAuth = true;                                   // Enable SMTP authentication
        $mail->Username = $fromEmail;                     // SMTP username
        $mail->Password = $emailPassword;                               // SMTP password
        $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
        $mail->Port = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

        //Recipients
        $mail->setFrom($fromEmail, $siteName);
        $mail->addAddress($learner->emailAddress);     // Add a recipient             // Name is optional
        $mail->addReplyTo($fromEmail, $siteName);

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Successfully Signed";
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hi " . $learner->firstName . ",</p>
        <p>This is confirmation that your most recent document has been successfully signed, thank you.</p>

        <br><br>
        Kind regards,<br><br>Team " . $siteName . "<br><br>";

        $mail->send();
        return "success";
    } catch (Exception $e) {
        return "failed";
    }
}