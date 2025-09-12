<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
$id = isset($_GET['did']) ? $_GET['did'] : 0;
$esignDocs = "47,48,49,50,51";
$doc = $scdb->get_results("SELECT * FROM learner_docs WHERE ID = '".$id."'", ARRAY_A)[0];
$leadID = $doc['leadID'];
$cus = getCustomer($leadID);
if (strpos($esignDocs, $doc['fileType']) !== false) { $docType = 'Onboarding Paperwork'; } elseif($doc['fileType'] == 52){ $docType = 'Laptop Loan Agreement'; } else { $docType = ''; }
$rand = rand(100000000,999999999);
$shortTitle = img_prefix();
$companyName = company_name();
$phoneNumber = phone_number();

$inserted = $scdb->insert('esign_details',['docID' => $id, 'leadID' => $leadID, 'seclink' => $rand, 'docType' => $docType, 'sentDate' => date('Y-m-d H:i:s'), 'agentID' => $auid]);

$sl = "<a href='https://launch.magn8test.co.uk/esign/index.php?id=" . $id . "&sec=" . $rand . "'>E-sign Document</a>";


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
    $mail->addReplyTo('jon@magn8.co.uk', strtoupper($companyName));

    // WELCOME LETTER


    // Content
    $mail->isHTML(true);                                  // Set email format to HTML
    $mail->Subject = "Launch Training Application";
    $mail->Body    = "
        <p>Hi ".$cus['firstName'].",</p>
        <p>Please electronically sign your document by clicking on the secure link below.</p>
        <p>".$sl."</p>
        <p>Please ensure that you check the application carefully and let us know if there are any mistakes before signing.</p>
        <br><br>
        Kind regards,<br><br>Team " . $companyName . "<br><br><b>Landline:</b>&nbsp;&nbsp;&nbsp;" . $phoneNumber . "<br>
        <p><img src='https://launch.magn8test.co.uk/assets/images/" . $shortTitle . "-logo.png' alt='" . $companyName . " Logo'></p>
        <br>
        <span style='font-size:0.8em;'>The information transmitted is intended only for the person or entity to which it is addressed and may contain confidential and/or privileged material. Any unauthorised review, use, re-transmission, dissemination, copying, disclosure or other use of, or taking of any action in reliance upon this information is strictly prohibited. If you receive this message in error, please contact the sender immediately and delete the e-mail from any computer. Copyright in this e-mail and any attachments created by " . $companyName . " Ltd and belong to " . $companyName . " Ltd. Should you communicate with " . $companyName . " Ltd by e-mail, you consent to " . $companyName . " Ltd to read any such correspondence. Although the sender has taken steps to ensure that this email and attachments are free from any virus, the sender accepts no responsibility for any viruses. Before opening any attachments, recipients are responsible for checking for viruses or incompatibilities with their systems.</span></span>";

    $mail->send();

  } 
  catch (Exception $e) 
  {

  }

$text_message = "Hi ".$cus['firstName'].". Please electronically sign your Application Form by clicking on this secure link. ".$sl." Please let us know if there are any mistakes before signing.";

//var_dump(clicksend_username(),clicksend_password());
// Configure HTTP basic authorization: BasicAuth
$config = ClickSend\Configuration::getDefaultConfiguration()
    ->setUsername(clicksend_username())
    ->setPassword(clicksend_password());

$apiInstance = new ClickSend\Api\SMSApi(new GuzzleHttp\Client(), $config);
$msg = new \ClickSend\Model\SmsMessage();
$msg->setBody($text_message);
$msg->setTo($cus['tel']);
$msg->setFrom("Netcom");
$msg->setSource("sdk");

// \ClickSend\Model\SmsMessageCollection | SmsMessageCollection model
$sms_messages = new \ClickSend\Model\SmsMessageCollection();
$sms_messages->setMessages([$msg]);
$result = $apiInstance->smsSendPost($sms_messages);

header('Location: view-learner.php');
?>