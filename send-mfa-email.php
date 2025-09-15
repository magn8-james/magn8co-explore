<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendMFAEmail ($userID, $firstName, $email)
{
    global $scdb;
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $code = "";
    for ($i = 0; $i < 6; $i++) 
    {
        $code .= $characters[random_int(0, $charactersLength - 1)];
    }

    $updated = $scdb->query("UPDATE admin_users SET authCode = '" . $code . "', authCodeGenerated = '" . time() . "' WHERE userID = '" . $userID . "';");

    $mail = new PHPMailer(true);
    try 
    {
        //Server settings
        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
        $mail->isSMTP();      
        //$mail->SMTPDebug  = 3;// Send using SMTP
        $mail->Host       = 'smtp.office365.com';                    // Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
        $mail->Username   = 'jon@magn8.co.uk';                     // SMTP username
        $mail->Password   = 'Mdp120113!';                               // SMTP password
        $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
        $mail->Port       = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

        //Recipients
        $mail->setFrom('jon@magn8.co.uk', 'Magn8');
        $mail->addAddress($email);     // Add a recipient             // Name is optional
        $mail->addReplyTo('jon@magn8.co.uk', 'Magn8');

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Magn8 MFA Code";
        $mail->Body    = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hello " . $firstName . ",</p>
        <p>Below is your two-step authentication code for Magn8:</p>
        <h1><strong>" . $code . "</strong></h1>
        <p>This code will expire in 1 hour.</p>

        <br>
        Kind regards,<br>Magn8<br><b>Landline:</b>&nbsp;&nbsp;&nbsp;0191 492 2422<br>
        <p><img src='' alt=''></p>
        <span style='font-size:0.8em;'>The information transmitted is intended only for the person or entity to which it is addressed and may contain confidential and/or privileged material. Any unauthorised review, use, re-transmission, dissemination, copying, disclosure or other use of, or taking of any action in reliance upon this information is strictly prohibited. If you receive this message in error, please contact the sender immediately and delete the e-mail from any computer. Copyright in this e-mail and any attachments created and belong to Group Ltd. Should you communicate with Group Ltd by e-mail, you consent to Group Ltd to read any such correspondence. Although the sender has taken steps to ensure that this email and attachments are free from any virus, the sender accepts no responsibility for any viruses. Before opening any attachments, recipients are responsible for checking for viruses or incompatibilities with their systems.</span></span>";

        $mail->send();
        return "success";
    } 
    catch (Exception $e) 
    {
        return "failed";
    }
}
?>