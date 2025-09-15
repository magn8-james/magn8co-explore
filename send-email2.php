<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$emailID = isset($_POST['email_type']) ? $_POST['email_type'] : 0;
$cus = getCustomer();
$email = $scdb->get_results("SELECT * FROM emails WHERE ID = '" . $emailID . "'", ARRAY_A)[0];

$referrerID = $scdb->get_row("SELECT * FROM learner_referral_partners WHERE leadID = " . $cus['ID'] . ";")->jobCentre;
$referrerEmail = $scdb->get_row("SELECT * FROM job_centres WHERE ID = " . $referrerID . ";")->contactEmail;

$firstname = $cus['firstName'];
$fullname = $cus['firstName'] . " " . $cus['lastName'];

$emCopy = $email['emailContent'];
$smsCopy = $email['smsContent'];

if (strpos($email['emailContent'], "%uploadEmp%") !== false) {
  $lid = $cus['ID'];
  $uploadLink = "<a href='https://launch.magn8test.co.uk/index.php?showEmp=1&lid=" . $lid . "'>Upload Employment Evidence</a>";
  $emCopy = str_replace("%uploadEmp%", $uploadLink, $emCopy);
  $smsCopy = str_replace("%uploadEmp%", $uploadLink, $smsCopy);
}

$emCopy = str_replace("%firstname%", $firstname, $emCopy);
$smsCopy = str_replace("%firstname%", $firstname, $smsCopy);

$shortTitle = img_prefix();
$companyName = company_name();
$phoneNumber = phone_number();
//$email = from_email();

$mail = new PHPMailer(true);
try {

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
  $mail->setFrom('jon@magn8.co.uk', strtoupper($companyName));
  $mail->addAddress($cus['emailAddress']);     // Add a recipient             // Name is optional
  if ($email['referrer'] == "Y") {
    $mail->addAddress($referrerEmail);
  }
  $mail->addReplyTo('jon@magn8.co.uk', strtoupper($companyName));
  $mail->addAttachment("uploaded_docs/" . $email['attachment']);

  // WELCOME LETTER


  // Content
  $mail->isHTML(true);                                  // Set email format to HTML
  $mail->Subject = $email['subject'];
  $mail->Body    = "<span style='font-family: Helvetica, Arial;font-size:14px'>

      $emCopy

       <br><br>
       Kind regards,<br><br>Team " . $companyName . "<br><br><b>Landline:</b>&nbsp;&nbsp;&nbsp;" . $phoneNumber . "<br>
        <p><img src='https://" . $shortTitle . ".magn8.co.uk/assets/images/" . $shortTitle . "-logo.png' alt='" . $companyName . " Logo'></p>
        <br>
        <span style='font-size:0.8em;'>The information transmitted is intended only for the person or entity to which it is addressed and may contain confidential and/or privileged material. Any unauthorised review, use, re-transmission, dissemination, copying, disclosure or other use of, or taking of any action in reliance upon this information is strictly prohibited. If you receive this message in error, please contact the sender immediately and delete the e-mail from any computer. Copyright in this e-mail and any attachments created by " . $companyName . " Ltd and belong to " . $companyName . " Ltd. Should you communicate with " . $companyName . " Ltd by e-mail, you consent to " . $companyName . " Ltd to read any such correspondence. Although the sender has taken steps to ensure that this email and attachments are free from any virus, the sender accepts no responsibility for any viruses. Before opening any attachments, recipients are responsible for checking for viruses or incompatibilities with their systems.</span></span>";

  $mail->send();
} catch (Exception $e) {
}

if ($email['smsRequired'] == 'Y') {

  $text_message = $smsCopy;

  // Configure HTTP basic authorization: BasicAuth
  $config = ClickSend\Configuration::getDefaultConfiguration()
    ->setUsername('jonpenn75')
    ->setPassword('2543E303-52A0-01B9-B1CB-41130A438158');

  $apiInstance = new ClickSend\Api\SMSApi(new GuzzleHttp\Client(), $config);
  $msg = new \ClickSend\Model\SmsMessage();
  $msg->setBody($text_message);
  $msg->setTo($cus['tel']);
  $msg->setFrom(strtoupper($shortTitle));
  $msg->setSource("sdk");

  // \ClickSend\Model\SmsMessageCollection | SmsMessageCollection model
  $sms_messages = new \ClickSend\Model\SmsMessageCollection();
  $sms_messages->setMessages([$msg]);
  $result = $apiInstance->smsSendPost($sms_messages);
}

$inserted = $scdb->insert('email_send', ['leadID' => $cus['ID'], 'emailID' => $emailID, 'agentID' => $auid]);
$inserted = $scdb->insert('learner_history', ['leadID' => $cus['ID'], 'action' => "Templated email with subject - " . $email['subject'] . " - sent via the contact tools.", 'userID' => $auid]);
header('Location: view-learner.php')
