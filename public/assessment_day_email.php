<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$firstname = $cus['firstName'];
$fullname = $cus['firstName']." ".$cus['lastName'];

$assess = $scdb->get_results("SELECT * FROM assessments WHERE ID = '".$assessDate."'", ARRAY_A)[0];
$ad = date('jS M Y',strtotime($assess['assessmentDate']));
$at = date('h:ia',strtotime($assess['assessmentDate']));

$acs = $scdb->get_results("SELECT * FROM assessment_centres WHERE ID = '".$assess['centreID']."'", ARRAY_A)[0];
$acn = $acs['name'];
$aca = $acs['address'];

$password = random_str();

$scdb->insert('accounts', [
    'firstName' => $cus['firstName'],
    'lastName' => $cus['lastName'],
    'emailAddress' => $cus['emailAddress'],
    'password' => password_hash($password, PASSWORD_BCRYPT),
    'roleID' => 1,
    'active' => 1
]);

$mail = new PHPMailer(true);
try {        

      //Server settings
      //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
      $mail->isSMTP();                                            // Send using SMTP
      $mail->Host       = 'smtp.office365.com';                    // Set the SMTP server to send through
      $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
      $mail->Username   = 'vssnoreply@vocationalsolutions.co.uk';                     // SMTP username
      $mail->Password   = 'Djp030208!';                               // SMTP password
      $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
      $mail->Port       = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above



      //Recipients
      $mail->setFrom('vssnoreply@vocationalsolutions.co.uk', 'VSS');
      $mail->addAddress($cus['emailAddress']);     // Add a recipient             // Name is optional
      $mail->addReplyTo('vssnoreply@vocationalsolutions.co.uk', 'VSS');

      // WELCOME LETTER


      // Content
      $mail->isHTML(true);                                  // Set email format to HTML
      $mail->Subject = "VSS Assessment Day";
      $mail->Body    = "<span style='font-family: Helvetica, Arial;font-size:14px'>

      Congratulations $firstname,<br><br>
      You are now booked on to an Assessment and Enrolment day on ".$ad." at ".$at." at our ".$acn." centre, the address of which is ".$aca.".<br><br>
      We have created an account for you which can be logged into with the details below:<br><br>
      Email Address: " . $cus['emailAddress']. "<br>
      Password: " . $password . "<br>
      Login URL: https://portal.magn8designs.co.uk/login.php<br><br>
      Please ensure that you bring your in date photographic ID (passport/driving license/citizenship card), a letter no older than 3 months to show your current address, and your proof of benefits if applicable.<br><br>
      Please ensure that you arrive on time. If you are having problems, please call Kelly on 01942 932 050 extension number 215.<br><br>
      Looking forward to seeing you then.

      <br><br>
      Warm regards,<br><br>Team VSS<br><br><b>Landline:</b>&nbsp;&nbsp;&nbsp;01942 932 050<br>
      <p><img src='https://leads.vocationalsolutions.co.uk/assets/images/system-logo.jpg' alt='Vocational Skills Solutions (VSS) Logo'></p>
      <br>
      <span style='font-size:0.8em;'>The information transmitted is intended only for the person or entity to which it is addressed and may contain confidential and/or privileged material. Any unauthorised review, use, re-transmission, dissemination, copying, disclosure or other use of, or taking of any action in reliance upon this information is strictly prohibited. If you receive this message in error, please contact the sender immediately and delete the e-mail from any computer. Copyright in this e-mail and any attachments created by Vocational Skills Solutions (VSS) Ltd and belong to Vocational Skills Solutions (VSS) Ltd. Should you communicate with Vocational Skills Solutions (VSS) Ltd by e-mail, you consent to Vocational Skills Solutions (VSS) Ltd to read any such correspondence. Although the sender has taken steps to ensure that this email and attachments are free from any virus, the sender accepts no responsibility for any viruses. Before opening any attachments, recipients are responsible for checking for viruses or incompatibilities with their systems.</span></span>";

      $mail->send();

  } catch (Exception $e) {

  }

 $text_message = "Congratulations $firstname! We have booked you onto an Assessment and Enrolment day on $ad in $acn. Please see your email for further information. Thank you";

// Configure HTTP basic authorization: BasicAuth
$config = ClickSend\Configuration::getDefaultConfiguration()
    ->setUsername('jonpenn75')
    ->setPassword('2543E303-52A0-01B9-B1CB-41130A438158');

$apiInstance = new ClickSend\Api\SMSApi(new GuzzleHttp\Client(),$config);
$msg = new \ClickSend\Model\SmsMessage();
$msg->setBody($text_message); 
$msg->setTo($cus['tel']);
$msg->setFrom("VSS");
$msg->setSource("sdk");

// \ClickSend\Model\SmsMessageCollection | SmsMessageCollection model
$sms_messages = new \ClickSend\Model\SmsMessageCollection(); 
$sms_messages->setMessages([$msg]);
$result = $apiInstance->smsSendPost($sms_messages);

if($cus['referralEmail'] != ''){

$mail = new PHPMailer(true);
try {        

      //Server settings
      //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
      $mail->isSMTP();                                            // Send using SMTP
      $mail->Host       = 'smtp.office365.com';                    // Set the SMTP server to send through
      $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
      $mail->Username   = 'vssnoreply@vocationalsolutions.co.uk';                     // SMTP username
      $mail->Password   = 'Djp030208!';                               // SMTP password
      $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
      $mail->Port       = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above



      //Recipients
      $mail->setFrom('vssnoreply@vocationalsolutions.co.uk', 'VSS');
      $mail->addAddress($cus['referralEmail']);     // Add a recipient             // Name is optional
      $mail->addReplyTo('vssnoreply@vocationalsolutions.co.uk', 'VSS');

      // WELCOME LETTER


      // Content
      $mail->isHTML(true);                                  // Set email format to HTML
      $mail->Subject = "VSS Assessment Day";
      $mail->Body    = "<span style='font-family: Helvetica, Arial;font-size:14px'>

      Thank you for referring $fullname to VSS. We are pleased to say that they have been invited to the VSS centre on $ad in $acn to enrol onto the course.
      <br><br>
      Warm regards,<br><br>Team VSS<br><br><b>Landline:</b>&nbsp;&nbsp;&nbsp;01942 932 050<br>
      <p><img src='https://leads.vocationalsolutions.co.uk/assets/images/system-logo.jpg' alt='Vocational Skills Solutions (VSS) Logo'></p>
      <br>
      <span style='font-size:0.8em;'>The information transmitted is intended only for the person or entity to which it is addressed and may contain confidential and/or privileged material. Any unauthorised review, use, re-transmission, dissemination, copying, disclosure or other use of, or taking of any action in reliance upon this information is strictly prohibited. If you receive this message in error, please contact the sender immediately and delete the e-mail from any computer. Copyright in this e-mail and any attachments created by Vocational Skills Solutions (VSS) Ltd and belong to Vocational Skills Solutions (VSS) Ltd. Should you communicate with Vocational Skills Solutions (VSS) Ltd by e-mail, you consent to Vocational Skills Solutions (VSS) Ltd to read any such correspondence. Although the sender has taken steps to ensure that this email and attachments are free from any virus, the sender accepts no responsibility for any viruses. Before opening any attachments, recipients are responsible for checking for viruses or incompatibilities with their systems.</span></span>";

      $mail->send();

  } catch (Exception $e) {

  }
}
?>