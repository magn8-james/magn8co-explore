<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$siteName = site_name();
$fromEmail = from_email();
$imgPrefix = img_prefix();
$phoneNumber = phone_number();
$emailPassword = email_password();
$url = site_url();

$emailID = $emCheck['ID'];

$cus = getCustomer($_POST['learnerID']);
$firstname = $cus['firstName'];
$fullname = $cus['firstName'] . " " . $cus['lastName'];

$emCopy = $emCheck['emailContent'];
$smsCopy = $emCheck['smsContent'];
$emTitle = $emCheck['subject'];

$staff = $scdb->get_row("SELECT * FROM admin_users WHERE userID = '" . $auid . "';");
$staffName = $staff->firstName . ' ' . $staff->lastName;
$firstname = $cus['firstName'];
$lastname = $cus['lastName'];
$fullname = $cus['firstName'] . " " . $cus['lastName'];
$owner = $scdb->get_row("SELECT * FROM admin_users WHERE userID = '" . $cus['resourceID'] . "';");
$ownerName = stripslashes($owner->firstName) . ' ' . stripslashes($owner->lastName);

$courseID = $scdb->get_var("SELECT courseID FROM course_cohorts WHERE ID = " . $cohort . ";");
$courseName = $scdb->get_var("SELECT courseName FROM courses WHERE ID = '" . $courseID . "';");
$courseLoc = $scdb->get_var("SELECT cohortLocation FROM course_cohorts WHERE ID = " . $cohort . ";");
$esoID = $scdb->get_var("SELECT adminID FROM followup_bookings WHERE active = 1 AND leadID = " . $cus['ID'] . ";");

$scheduleID = $scdb->get_var("SELECT scheduleID FROM courses WHERE ID = '" . $courseID . "';");
$schedule = $scdb->get_row("SELECT * FROM schedules WHERE ID = '" . $scheduleID . "';");
if ($schedule->sessions) {
    $sessions = unserialize($schedule->sessions);
    $dayInSchedule = (floor((time() - strtotime($courseTime->start_date)) / 86400) % $schedule->length) - 1;
}

foreach ($sessions as $key => $session) {
    $newObject = clone $sessions[$key];
    $newObject->dayNumber += $schedule->length;
    $sessions[] = $newObject;
}

$nextSession = null;
foreach ($sessions as $session) {
    if ($session->dayNumber >= $dayInSchedule && ($nextSession == null || $session->dayNumber < $nextSession->dayNumber)) {
        $nextSession = $session;
    }
}

$courseDate = date("jS F Y", strtotime("+" . ($nextSession->dayNumber - $dayInSchedule) . " Days"));
$courseTime = $nextSession->startTime;

// Check for missing data ----------

if (strpos($email['emailContent'], "%course_location%") !== false && !$courseLoc) {
    return "%course_location%";
} else if (strpos($email['emailContent'], "%course_datetime%") !== false && !$courseTime) {
    return "%course_datetime%";
} else if (strpos($email['emailContent'], "%esoname%") !== false && !$esoUser) {
    return "%esoname%";
} else {
    //Replace all placeholders with relevant information ----------

    $emCopy = str_replace("%firstname%", $firstname, $emCopy);
    $smsCopy = str_replace("%firstname%", $firstname, $smsCopy);
    $emTitle = str_replace("%firstname%", $firstname, $emTitle);
    $emCopy = str_replace("%lastname%", $lastname, $emCopy);
    $smsCopy = str_replace("%lastname%", $lastname, $smsCopy);
    $emTitle = str_replace("%lastname%", $lastname, $emTitle);
    $emCopy = str_replace("%fullname%", $fullname, $emCopy);
    $smsCopy = str_replace("%fullname%", $fullname, $smsCopy);
    $emTitle = str_replace("%fullname%", $fullname, $emTitle);
    $emCopy = str_replace("%ampm%", $salutation, $emCopy);
    $smsCopy = str_replace("%ampm%", $salutation, $smsCopy);
    $emTitle = str_replace("%ampm%", $salutation, $emTitle);

    $emCopy = str_replace("%course_name%", $courseName, $emCopy);
    $smsCopy = str_replace("%course_name%", $courseName, $smsCopy);
    $emTitle = str_replace("%course_name%", $courseName, $emTitle);
    $emCopy = str_replace("%course_location%", $courseLoc, $emCopy);
    $smsCopy = str_replace("%course_location%", $courseLoc, $smsCopy);
    $emTitle = str_replace("%course_location%", $courseLoc, $emTitle);
    $emCopy = str_replace("%course_datetime%", $courseDate . ' at ' . $courseTime, $emCopy);
    $smsCopy = str_replace("%course_datetime%", $courseDate . ' at ' . $courseTime, $smsCopy);
    $emTitle = str_replace("%course_datetime%", $courseDate . ' at ' . $courseTime, $emTitle);

    $emCopy = str_replace("%applied_start%", $appliedDate, $emCopy);
    $smsCopy = str_replace("%applied_start%", $appliedDate, $smsCopy);
    $emTitle = str_replace("%applied_start%", $appliedDate, $emTitle);

    $emCopy = str_replace("%agent_name%", $staffName, $emCopy);
    $smsCopy = str_replace("%agent_name%", $staffName, $smsCopy);
    $emTitle = str_replace("%agent_name%", $staffName, $emTitle);
    $emCopy = str_replace("%agent_email%", $staff->emailAddress, $emCopy);
    $smsCopy = str_replace("%agent_email%", $staff->emailAddress, $smsCopy);
    $emTitle = str_replace("%agent_email%", $staff->emailAddress, $emTitle);
    $emCopy = str_replace("%agent_tel%", $staff->wildixTel, $emCopy);
    $smsCopy = str_replace("%agent_tel%", $staff->wildixTel, $smsCopy);
    $emTitle = str_replace("%agent_tel%", $staff->wildixTel, $emTitle);
    $emCopy = str_replace("%agent_clicksend%", $staff->tel, $emCopy);
    $smsCopy = str_replace("%agent_clicksend%", $staff->tel, $smsCopy);
    $emTitle = str_replace("%agent_clicksend%", $staff->tel, $emTitle);

    $emCopy = str_replace("%owner_name%", $ownerName, $emCopy);
    $emTitle = str_replace("%owner_name%", $ownerName, $emTitle);
    $smsCopy = str_replace("%owner_name%", $ownerName, $smsCopy);
    $emCopy = str_replace("%owner_email%", $owner->emailAddress, $emCopy);
    $emTitle = str_replace("%owner_email%", $owner->emailAddress, $emTitle);
    $smsCopy = str_replace("%owner_email%", $owner->emailAddress, $smsCopy);
    $emCopy = str_replace("%owner_tel%", $owner->wildixTel, $emCopy);
    $emTitle = str_replace("%owner_tel%", $owner->wildixTel, $emTitle);
    $smsCopy = str_replace("%owner_tel%", $owner->wildixTel, $smsCopy);
    $emCopy = str_replace("%owner_clicksend%", $owner->tel, $emCopy);
    $emTitle = str_replace("%owner_clicksend%", $owner->tel, $emTitle);
    $smsCopy = str_replace("%owner_clicksend%", $owner->tel, $smsCopy);

    $emCopy = str_replace("%reject_doc%", $rejectDoc, $emCopy);
    $smsCopy = str_replace("%reject_doc%", $rejectDoc, $smsCopy);
    $emTitle = str_replace("%reject_doc%", $rejectDoc, $emTitle);
    $emCopy = str_replace("%reject_reason%", $rejectReason, $emCopy);
    $smsCopy = str_replace("%reject_reason%", $rejectReason, $smsCopy);
    $emTitle = str_replace("%reject_reason%", $rejectReason, $emTitle);
}

$shortTitle = img_prefix();
$companyName = company_name();
$phoneNumber = phone_number();
$email = from_email();

$mail = new PHPMailer(true);
try {

    //Server settings
    //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
    $mail->isSMTP();
    //$mail->SMTPDebug  = 3;// Send using SMTP
    $mail->Host = 'smtp.office365.com';                    // Set the SMTP server to send through
    $mail->SMTPAuth = true;                                   // Enable SMTP authentication
    $mail->Username = $fromEmail;                     // SMTP username
    $mail->Password = $emailPassword;                          // SMTP password
    $mail->SMTPSecure = 'tls';                          // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
    $mail->Port = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above


    //Recipients
    $mail->setFrom($fromEmail, $siteName);
    $mail->addAddress($cus['emailAddress']);     // Add a recipient             // Name is optional
    $mail->addReplyTo($fromEmail, $siteName);

    // WELCOME LETTER


    // Content
    $mail->isHTML(true);                                  // Set email format to HTML
    $mail->Subject = $emTitle;
    $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

    $emCopy

    <br><br>
    Kind regards,<br><br>Team " . $companyName . "<br><br><b>Landline:</b>&nbsp;&nbsp;&nbsp;" . $phoneNumber . "<br>
    <p><img src='https://" . $shortTitle . ".magn8.co.uk/assets/images/" . $shortTitle . "-logo.png' alt='" . $companyName . " Logo'></p>
    <br>
    <span style='font-size:0.8em;'>The information transmitted is intended only for the person or entity to which it is addressed and may contain confidential and/or privileged material. Any unauthorised review, use, re-transmission, dissemination, copying, disclosure or other use of, or taking of any action in reliance upon this information is strictly prohibited. If you receive this message in error, please contact the sender immediately and delete the e-mail from any computer. Copyright in this e-mail and any attachments created by " . $companyName . " Ltd and belong to " . $companyName . " Ltd. Should you communicate with " . $companyName . " Ltd by e-mail, you consent to " . $companyName . " Ltd to read any such correspondence. Although the sender has taken steps to ensure that this email and attachments are free from any virus, the sender accepts no responsibility for any viruses. Before opening any attachments, recipients are responsible for checking for viruses or incompatibilities with their systems.</span></span>";

    $mail->send();
} catch (Exception $e) {
}

if ($emCheck['smsRequired'] == 'Y') {

    $text_message = $smsCopy;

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
}

error_log("error log is working");
$inserted = $scdb->insert('email_send', ['leadID' => $cus['ID'], 'emailID' => $emailID, 'agentID' => $auid]);
