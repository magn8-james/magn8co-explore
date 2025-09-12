<?php

use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer(true);


//Server settings
//$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
$mail->isSMTP();                                            // Send using SMTP
$mail->Host = 'smtp.office365.com';                    // Set the SMTP server to send through
$mail->SMTPAuth = true;                                   // Enable SMTP authentication
$mail->Username = 'reports@theremedykitchen.co.uk';                     // SMTP username
$mail->Password = 'rsTRK.2023!!!';                               // SMTP password
$mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
$mail->Port = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

$mail->setFrom('reports@theremedykitchen.co.uk', 'The Remedy Kitchen');
$mail->addReplyTo('reports@theremedykitchen.co.uk', 'The Remedy Kitchen');

return $mail;
