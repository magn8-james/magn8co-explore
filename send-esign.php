<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$id = isset($_GET['did']) ? $_GET['did'] : 0;
$esignDocs = "47,48,49,50,51,83";
$doc = $scdb->get_results("SELECT * FROM learner_docs WHERE ID = '" . $id . "'", ARRAY_A)[0];
$leadID = $doc['leadID'];
$cus = getCustomer($leadID);
if (strpos($esignDocs, $doc['fileType']) !== false) {
  $docType = 'Onboarding Paperwork';
} elseif ($doc['fileType'] == 52) {
  $docType = 'Laptop Loan Agreement';
} elseif ($doc['fileType'] == 87) {
  $docType = 'Break-In Learning Form';
} else {
  $docType = '';
}
$rand = rand(100000000, 999999999);
$shortTitle = img_prefix();
$fromEmail = from_email();
$emailPassword = email_password();
$companyName = company_name();
$phoneNumber = phone_number();
$url = site_url();

$inserted = $scdb->insert('esign_details', ['docID' => $id, 'leadID' => $leadID, 'seclink' => $rand, 'docType' => $docType, 'sentDate' => date('Y-m-d H:i:s'), 'agentID' => $auid]);

$sl = "<a href='" . $url . "esign/index.php?id=" . $id . "&sec=" . $rand . "'>E-sign Portal</a>";
$smssl = $url . "esign/index.php?id=" . $id . "&sec=" . $rand;

$mail = new PHPMailer(true);
try {

  //Server settings
  //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
  $mail->isSMTP();
  // $mail->SMTPDebug  = 3;// Send using SMTP
  $mail->Host       = 'smtp.office365.com';                    // Set the SMTP server to send through
  $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
  $mail->Username   = $fromEmail;                     // SMTP username
  $mail->Password   = $emailPassword;                               // SMTP password
  $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
  $mail->Port       = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

  //Recipients
  $mail->setFrom($fromEmail, strtoupper($companyName));
  $mail->addAddress($cus['emailAddress']);     // Add a recipient             // Name is optional
  $mail->addReplyTo($fromEmail, strtoupper($companyName));

  // WELCOME LETTER


  // Content
  $mail->isHTML(true);                                  // Set email format to HTML
  $mail->Subject = "Magn8 DFE Application";
  $mail->Body    = "
        <p>Hi " . $cus['firstName'] . ",</p>
        <p>Please electronically sign your document by clicking on the secure link below.</p>
        <p>" . $sl . "</p>
        <p>Please ensure that you check the application carefully and let us know if there are any mistakes before signing.</p>
        <br><br>
        Kind regards,<br><br>Team " . $companyName . "<br><br>";

  $mail->send();
} catch (Exception $e) {
  // var_dump($e);
}

$text_message = "Hi " . $cus['firstName'] . ". Please electronically sign your Application Form by clicking on the secure link below. We have also sent the link to your email. Please let us know if there are any mistakes before signing. " . $smssl;

//var_dump(clicksend_username(),clicksend_password());
// Configure HTTP basic authorization: BasicAuth
// $config = ClickSend\Configuration::getDefaultConfiguration()
//   ->setUsername(clicksend_username())
//   ->setPassword(clicksend_password());

// $apiInstance = new ClickSend\Api\SMSApi(new GuzzleHttp\Client(), $config);
// $msg = new \ClickSend\Model\SmsMessage();
// $msg->setBody($text_message);
// $msg->setTo($cus['tel']);
// $msg->setFrom("Netcom");
// $msg->setSource("sdk");

// // \ClickSend\Model\SmsMessageCollection | SmsMessageCollection model
// $sms_messages = new \ClickSend\Model\SmsMessageCollection();
// $sms_messages->setMessages([$msg]);
// //var_dump($apiInstance->smsSendPost($sms_messages));
// $result = $apiInstance->smsSendPost($sms_messages);


header('Location: view-learner.php');
