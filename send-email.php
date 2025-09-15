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

function sendEmail($learner, $cohort, $emailType)
{
    global $scdb;
    global $auid;
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;

    $cus = getCustomer($learner);
    $url = site_url();
    $siteName = site_name();
    $fromEmail = from_email();
    $imgPrefix = img_prefix();
    $phoneNumber = phone_number();
    $emailPassword = email_password();

    $email = $scdb->get_results("SELECT * FROM emails WHERE ID = '" . $emailType . "'", ARRAY_A)[0];
    $hour = date('H');
    if ($hour >= '00' && $hour <= '11') {
        $salutation = "morning";
    } elseif ($hour >= '12' && $hour <= '18') {
        $salutation = "afternoon";
    } else {
        $salutation = "evening";
    }

    // Basic Details ----------

    $emCopy = $email['emailContent'];
    $smsCopy = $email['smsContent'];
    $emTitle = $email['subject'];

    if (strpos($email['emailContent'], "%IDLink%") !== false) {
        $lid = $cus['ID'];
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $check = random_int(1, 13);
        $length = strlen($lid);
        $token = '' . $length;
        for ($i = 0; $i < 12; $i++) {
            $token .= $characters[random_int(0, $charactersLength - 1)];
        }

        $token .= dechex($check);
        $link = substr_replace($token, $lid, $check, 0);
        $fullLink = "<a href='" . $url . "/upload/index.php?id=" . $link . "'>Upload Portal</a>";
        $smsFullLink =  $url . "/upload/index.php?id=" . $link;
        $existing = $scdb->get_row("SELECT * FROM onboarding_identification WHERE leadID = " . $lid . ";");
        if ($existing) {
            $updated = $scdb->query("UPDATE onboarding_identification SET learnerLink = '" . $link . "' WHERE leadID = " . $lid . ";");
        } else {
            $inserted = $scdb->insert(
                "onboarding_identification",
                [
                    'leadID' => $lid,
                    'learnerLink' => $link
                ]
            );
        }
        $emCopy = str_replace("%IDLink%", $fullLink, $emCopy);
        $emTitle = str_replace("%IDLink%", $fullLink, $emTitle);
        $smsCopy = str_replace("%IDLink%", $smsFullLink, $smsCopy);
    }

    // Gather all the necessary data ----------

    $staff = $scdb->get_row("SELECT * FROM admin_users WHERE userID = '" . $auid . "';");
    $staffName = stripslashes($staff->firstName) . ' ' . stripslashes($staff->lastName);
    $firstname = stripslashes($cus['firstName']);
    $lastname = stripslashes($cus['lastName']);
    $fullname = stripslashes($cus['firstName']) . " " . stripslashes($cus['lastName']);

    $owner = $scdb->get_row("SELECT * FROM admin_users WHERE userID = '" . $cus['resourceID'] . "';");
    $ownerName = stripslashes($owner->firstName) . ' ' . stripslashes($owner->lastName);

    $courseID = $scdb->get_var("SELECT courseID FROM course_cohorts WHERE ID = " . $cohort . ";");
    $courseName = $scdb->get_var("SELECT courseName FROM courses WHERE ID = '" . $courseID . "';");
    $courseLoc = $scdb->get_var("SELECT cohortLocation FROM course_cohorts WHERE ID = " . $cohort . ";");
    $esoID = $scdb->get_var("SELECT adminID FROM followup_bookings WHERE active = 1 AND leadID = " . $cus['ID'] . ";");

    $scheduleID = $scdb->get_var("SELECT scheduleID FROM course_cohorts WHERE ID = '" . $cohort . "';");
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

    // var_dump('courseID ', $courseID, 'ScheduleID ', $scheduleID, 'Schedule ', $schedule, '<br><br><br>Sessions: ', $sessions, '<br><br><br>Next: ', $nextSession);

    $courseDate = date("jS F Y", strtotime("+" . ($nextSession->dayNumber - $dayInSchedule) . " Days"));
    $courseTime = $nextSession->startTime;

    $appliedStart = $scdb->get_var("SELECT startDate FROM onboarding_qualification_plan WHERE leadID = '" . $cus['ID'] . "';");
    $appliedDate = date("jS F Y", $appliedStart);

    $rejectedDoc = $scdb->get_row("SELECT displayName, notes FROM learner_docs WHERE leadID = '" . $lid . "' AND checked = 2 AND active = 1 ORDER BY ID DESC;");
    $rejectDoc = $rejectedDoc->displayName;
    $rejectReason = $rejectedDoc->notes;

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
        $emCopy = str_replace("%agent_tel%", $staff->personalTel, $emCopy);
        $smsCopy = str_replace("%agent_tel%", $staff->personalTel, $smsCopy);
        $emTitle = str_replace("%agent_tel%", $staff->personalTel, $emTitle);
        $emCopy = str_replace("%agent_clicksend%", $staff->tel, $emCopy);
        $smsCopy = str_replace("%agent_clicksend%", $staff->tel, $smsCopy);
        $emTitle = str_replace("%agent_clicksend%", $staff->tel, $emTitle);

        $emCopy = str_replace("%owner_name%", $ownerName, $emCopy);
        $emTitle = str_replace("%owner_name%", $ownerName, $emTitle);
        $smsCopy = str_replace("%owner_name%", $ownerName, $smsCopy);
        $emCopy = str_replace("%owner_email%", $owner->emailAddress, $emCopy);
        $emTitle = str_replace("%owner_email%", $owner->emailAddress, $emTitle);
        $smsCopy = str_replace("%owner_email%", $owner->emailAddress, $smsCopy);
        $emCopy = str_replace("%owner_tel%", $owner->personalTel, $emCopy);
        $emTitle = str_replace("%owner_tel%", $owner->personalTel, $emTitle);
        $smsCopy = str_replace("%owner_tel%", $owner->personalTel, $smsCopy);
        $emCopy = str_replace("%owner_clicksend%", $owner->tel, $emCopy);
        $emTitle = str_replace("%owner_clicksend%", $owner->tel, $emTitle);
        $smsCopy = str_replace("%owner_clicksend%", $owner->tel, $smsCopy);

        $emCopy = str_replace("%reject_doc%", $rejectDoc, $emCopy);
        $smsCopy = str_replace("%reject_doc%", $rejectDoc, $smsCopy);
        $emTitle = str_replace("%reject_doc%", $rejectDoc, $emTitle);
        $emCopy = str_replace("%reject_reason%", $rejectReason, $emCopy);
        $smsCopy = str_replace("%reject_reason%", $rejectReason, $smsCopy);
        $emTitle = str_replace("%reject_reason%", $rejectReason, $emTitle);

        $emCopy = str_replace("%refer_code%", $learner, $emCopy);
        $emTitle = str_replace("%refer_code%", $learner, $emTitle);
        $smsCopy = str_replace("%refer_code%", $learner, $smsCopy);

        if ($email['format'] == "E" || $email['format'] == "E&S") {
            $mail = new PHPMailer(true);
            try {
                //Server settings
                //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
                $mail->isSMTP();
                // $mail->SMTPDebug  = 3;// Send using SMTP
                $mail->Host = 'smtp.office365.com';                    // Set the SMTP server to send through
                $mail->SMTPAuth = true;                                   // Enable SMTP authentication
                $mail->Username = $fromEmail;                     // SMTP username
                $mail->Password = $emailPassword;                               // SMTP password
                $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
                $mail->Port = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

                //Recipients
                $mail->setFrom($fromEmail, $siteName);
                $mail->addAddress($cus['emailAddress']);     // Add a recipient             // Name is optional
                $mail->addReplyTo($fromEmail, $siteName);

                $mail->addAttachment('/home/magn8co/files/launch/' . $email['attachment']);

                // Content
                $mail->isHTML(true);                                  // Set email format to HTML
                $mail->Subject = $emTitle;
                $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

                $emCopy

                <br><br>
                Kind regards,<br><br>Team " . $siteName . "<br><br>";

                $mail->send();
            } catch (Exception $e) {
                return "failed";
            }
        }

        if ($email['format'] == 'S' || $email['format'] == "E&S") {
            // var_dump("SMS");
            // var_dump(clicksend_username());
            // var_dump(clicksend_password());
            // var_dump($text_message);
            $text_message = $smsCopy;
            // Configure HTTP basic authorization: BasicAuth
            $config = ClickSend\Configuration::getDefaultConfiguration()
                ->setUsername(clicksend_username())
                ->setPassword(clicksend_password());

            $apiInstance = new ClickSend\Api\SMSApi(new GuzzleHttp\Client(), $config);
            $msg = new \ClickSend\Model\SmsMessage();
            $msg->setBody($text_message);
            $msg->setTo($cus['tel']);
            $msg->setFrom("+447908662681");
            $msg->setSource("sdk");

            // \ClickSend\Model\SmsMessageCollection | SmsMessageCollection model
            $sms_messages = new \ClickSend\Model\SmsMessageCollection();
            $sms_messages->setMessages([$msg]);
            $result = $apiInstance->smsSendPost($sms_messages);
            // var_dump($result);
        }

        $inserted = $scdb->insert(
            'email_send',
            [
                'leadID' => $cus['ID'],
                'emailID' => $emailType,
                'agentID' => $auid
            ]
        );

        $inserted = $scdb->insert(
            'learner_history',
            [
                'leadID' => $cus['ID'],
                'action' => "Templated email with subject - " . $email['subject'] . " - sent via the contact tools.",
                'userID' => $auid
            ]
        );
        return "success";
    }
}

function sendBulkEmail($learner, $cohort, $emailType)
{
    global $scdb;
    global $auid;
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;

    $cus = getCustomer($learner);
    $url = site_url();
    $siteName = site_name();
    $fromEmail = from_email();
    $imgPrefix = img_prefix();
    $phoneNumber = phone_number();
    $emailPassword = email_password();

    $email = $scdb->get_results("SELECT * FROM emails WHERE ID = '" . $emailType . "'", ARRAY_A)[0];
    $hour = date('H');
    if ($hour >= '00' && $hour <= '11') {
        $salutation = "morning";
    } elseif ($hour >= '12' && $hour <= '18') {
        $salutation = "afternoon";
    } else {
        $salutation = "evening";
    }

    // Basic Details ----------

    $emCopy = $email['emailContent'];
    $smsCopy = $email['smsContent'];
    $emTitle = $email['subject'];

    if (strpos($email['emailContent'], "%IDLink%") !== false) {
        $lid = $cus['ID'];
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $check = random_int(1, 13);
        $length = strlen($lid);
        $token = '' . $length;
        for ($i = 0; $i < 12; $i++) {
            $token .= $characters[random_int(0, $charactersLength - 1)];
        }

        $token .= dechex($check);
        $link = substr_replace($token, $lid, $check, 0);
        $fullLink = "<a href='" . $url . "/upload/index.php?id=" . $link . "'>Upload Portal</a>";
        $smsFullLink =  $url . "/upload/index.php?id=" . $link;
        $existing = $scdb->get_row("SELECT * FROM onboarding_identification WHERE leadID = " . $lid . ";");
        if ($existing) {
            $updated = $scdb->query("UPDATE onboarding_identification SET learnerLink = '" . $link . "' WHERE leadID = " . $lid . ";");
        } else {
            $inserted = $scdb->insert(
                "onboarding_identification",
                [
                    'leadID' => $lid,
                    'learnerLink' => $link
                ]
            );
        }
        $emCopy = str_replace("%IDLink%", $fullLink, $emCopy);
        $emTitle = str_replace("%IDLink%", $fullLink, $emTitle);
        $smsCopy = str_replace("%IDLink%", $smsFullLink, $smsCopy);
    }

    // Gather all the necessary data ----------

    $staff = $scdb->get_row("SELECT * FROM admin_users WHERE userID = '" . $auid . "';");
    $staffName = stripslashes($staff->firstName) . ' ' . stripslashes($staff->lastName);
    $firstname = stripslashes($cus['firstName']);
    $lastname = stripslashes($cus['lastName']);
    $fullname = stripslashes($cus['firstName']) . " " . stripslashes($cus['lastName']);

    $owner = $scdb->get_row("SELECT * FROM admin_users WHERE userID = '" . $cus['resourceID'] . "';");
    $ownerName = stripslashes($owner->firstName) . ' ' . stripslashes($owner->lastName);

    $courseID = $scdb->get_var("SELECT courseID FROM course_cohorts WHERE ID = " . $cohort . ";");
    $courseName = $scdb->get_var("SELECT courseName FROM courses WHERE ID = '" . $courseID . "';");
    $courseLoc = $scdb->get_var("SELECT cohortLocation FROM course_cohorts WHERE ID = " . $cohort . ";");
    $esoID = $scdb->get_var("SELECT adminID FROM followup_bookings WHERE active = 1 AND leadID = " . $cus['ID'] . ";");

    $scheduleID = $scdb->get_var("SELECT scheduleID FROM course_cohorts WHERE ID = '" . $cohort . "';");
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

    // var_dump('courseID ', $courseID, 'ScheduleID ', $scheduleID, 'Schedule ', $schedule, '<br><br><br>Sessions: ', $sessions, '<br><br><br>Next: ', $nextSession);

    $courseDate = date("jS F Y", strtotime("+" . ($nextSession->dayNumber - $dayInSchedule) . " Days"));
    $courseTime = $nextSession->startTime;

    $appliedStart = $scdb->get_var("SELECT startDate FROM onboarding_qualification_plan WHERE leadID = '" . $cus['ID'] . "';");
    $appliedDate = date("jS F Y", $appliedStart);

    $rejectedDoc = $scdb->get_row("SELECT displayName, notes FROM learner_docs WHERE leadID = '" . $lid . "' AND checked = 2 AND active = 1 ORDER BY ID DESC;");
    $rejectDoc = $rejectedDoc->displayName;
    $rejectReason = $rejectedDoc->notes;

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
        $emCopy = str_replace("%agent_tel%", $staff->personalTel, $emCopy);
        $smsCopy = str_replace("%agent_tel%", $staff->personalTel, $smsCopy);
        $emTitle = str_replace("%agent_tel%", $staff->personalTel, $emTitle);
        $emCopy = str_replace("%agent_clicksend%", $staff->tel, $emCopy);
        $smsCopy = str_replace("%agent_clicksend%", $staff->tel, $smsCopy);
        $emTitle = str_replace("%agent_clicksend%", $staff->tel, $emTitle);

        $emCopy = str_replace("%owner_name%", $ownerName, $emCopy);
        $emTitle = str_replace("%owner_name%", $ownerName, $emTitle);
        $smsCopy = str_replace("%owner_name%", $ownerName, $smsCopy);
        $emCopy = str_replace("%owner_email%", $owner->emailAddress, $emCopy);
        $emTitle = str_replace("%owner_email%", $owner->emailAddress, $emTitle);
        $smsCopy = str_replace("%owner_email%", $owner->emailAddress, $smsCopy);
        $emCopy = str_replace("%owner_tel%", $owner->personalTel, $emCopy);
        $emTitle = str_replace("%owner_tel%", $owner->personalTel, $emTitle);
        $smsCopy = str_replace("%owner_tel%", $owner->personalTel, $smsCopy);
        $emCopy = str_replace("%owner_clicksend%", $owner->tel, $emCopy);
        $emTitle = str_replace("%owner_clicksend%", $owner->tel, $emTitle);
        $smsCopy = str_replace("%owner_clicksend%", $owner->tel, $smsCopy);

        $emCopy = str_replace("%reject_doc%", $rejectDoc, $emCopy);
        $smsCopy = str_replace("%reject_doc%", $rejectDoc, $smsCopy);
        $emTitle = str_replace("%reject_doc%", $rejectDoc, $emTitle);
        $emCopy = str_replace("%reject_reason%", $rejectReason, $emCopy);
        $smsCopy = str_replace("%reject_reason%", $rejectReason, $smsCopy);
        $emTitle = str_replace("%reject_reason%", $rejectReason, $emTitle);

        if ($email['format'] == "E" || $email['format'] == "E&S") {
            $mail = new PHPMailer(true);
            try {
                //Server settings
                //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
                $mail->isSMTP();
                // $mail->SMTPDebug  = 3;// Send using SMTP
                $mail->Host = 'smtp.office365.com';                    // Set the SMTP server to send through
                $mail->SMTPAuth = true;                                   // Enable SMTP authentication
                $mail->Username = $fromEmail;                     // SMTP username
                $mail->Password = $emailPassword;                               // SMTP password
                $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
                $mail->Port = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

                //Recipients
                $mail->setFrom($fromEmail, $siteName);
                $mail->addAddress($cus['emailAddress']);     // Add a recipient             // Name is optional
                $mail->addReplyTo($fromEmail, $siteName);

                // Content
                $mail->isHTML(true);                                  // Set email format to HTML
                $mail->Subject = $emTitle;
                $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

                $emCopy

                <br><br>
                Kind regards,<br><br>Team " . $siteName . "<br><br>";

                $mail->send();
            } catch (Exception $e) {
                return "failed";
            }
        }

        if ($email['format'] == 'S' || $email['format'] == "E&S") {
            $text_message = $smsCopy;
            // Configure HTTP basic authorization: BasicAuth
            $config = ClickSend\Configuration::getDefaultConfiguration()
                ->setUsername(clicksend_bulk_username())
                ->setPassword(clicksend_bulk_password());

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

        $inserted = $scdb->insert(
            'email_send',
            [
                'leadID' => $cus['ID'],
                'emailID' => $emailType,
                'agentID' => $auid
            ]
        );

        $inserted = $scdb->insert(
            'learner_history',
            [
                'leadID' => $cus['ID'],
                'action' => "Templated email with subject - " . $email['subject'] . " - sent via the contact tools.",
                'userID' => $auid
            ]
        );
        return "success";
    }
}

function sendCustomEmail($learner, $cohort, $emCopy, $emTitle)
{
    global $scdb;
    global $auid;
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;

    $cus = getCustomer($learner);

    $hour = date('H');
    if ($hour >= '00' && $hour <= '11') {
        $salutation = "morning";
    } elseif ($hour >= '12' && $hour <= '18') {
        $salutation = "afternoon";
    } else {
        $salutation = "evening";
    }

    // Basic Details ----------

    if (strpos($emCopy, "%IDLink%") !== false) {
        $lid = $cus['ID'];
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $check = random_int(1, 13);
        $length = strlen($lid);
        $token = '' . $length;
        for ($i = 0; $i < 12; $i++) {
            $token .= $characters[random_int(0, $charactersLength - 1)];
        }

        $token .= dechex($check);
        $link = substr_replace($token, $lid, $check, 0);
        $fullLink = "<a href='" . $url . "/upload/index.php?id=" . $link . "'>Upload Portal</a>";
        $smsFullLink =  $url . "/upload/index.php?id=" . $link;
        $existing = $scdb->get_row("SELECT * FROM onboarding_identification WHERE leadID = " . $lid . ";");
        if ($existing) {
            $updated = $scdb->query("UPDATE onboarding_identification SET learnerLink = '" . $link . "' WHERE leadID = " . $lid . ";");
        } else {
            $inserted = $scdb->insert(
                "onboarding_identification",
                [
                    'leadID' => $lid,
                    'learnerLink' => $link
                ]
            );
        }
        $emCopy = str_replace("%IDLink%", $fullLink, $emCopy);
        $emTitle = str_replace("%IDLink%", $fullLink, $emTitle);
        $smsCopy = str_replace("%IDLink%", $smsFullLink, $smsCopy);
    }

    // Gather all the necessary data ----------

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

    $appliedStart = $scdb->get_var("SELECT startDate FROM onboarding_qualification_plan WHERE leadID = '" . $cus['ID'] . "';");
    $appliedDate = date("jS F Y", strtotime($appliedStart));

    $rejectedDoc = $scdb->get_row("SELECT displayName, notes FROM learner_docs WHERE leadID = '" . $lid . "' AND checked = 2 AND active = 1 ORDER BY ID DESC;");
    $rejectDoc = $rejectedDoc->displayName;
    $rejectReason = $rejectedDoc->notes;

    // Check for missing data ----------

    if (strpos($emCopy, "%course_location%") !== false && !$courseLoc) {
        return "%course_location%";
    } else if (strpos($emCopy, "%course_datetime%") !== false && !$courseTime) {
        return "%course_datetime%";
    } else if (strpos($emCopy, "%esoname%") !== false && !$esoUser) {
        return "%esoname%";
    } else {
        //Replace all placeholders with relevant information ----------

        $emCopy = str_replace("%firstname%", $firstname, $emCopy);
        $emTitle = str_replace("%firstname%", $firstname, $emTitle);
        $emCopy = str_replace("%lastname%", $lastname, $emCopy);
        $emTitle = str_replace("%lastname%", $lastname, $emTitle);
        $emCopy = str_replace("%fullname%", $fullname, $emCopy);
        $emTitle = str_replace("%fullname%", $fullname, $emTitle);
        $emCopy = str_replace("%ampm%", $salutation, $emCopy);
        $emTitle = str_replace("%ampm%", $salutation, $emTitle);

        $emCopy = str_replace("%course_name%", $courseName, $emCopy);
        $emTitle = str_replace("%course_name%", $courseName, $emTitle);
        $emCopy = str_replace("%course_location%", $courseLoc, $emCopy);
        $emTitle = str_replace("%course_location%", $courseLoc, $emTitle);
        $emCopy = str_replace("%course_datetime%", $courseDate . ' at ' . $courseTime, $emCopy);
        $emTitle = str_replace("%course_datetime%", $courseDate . ' at ' . $courseTime, $emTitle);

        $emCopy = str_replace("%applied_start%", $appliedDate, $emCopy);
        $smsCopy = str_replace("%applied_start%", $appliedDate, $smsCopy);
        $emTitle = str_replace("%applied_start%", $appliedDate, $emTitle);

        $emCopy = str_replace("%agent_name%", $staffName, $emCopy);
        $emTitle = str_replace("%agent_name%", $staffName, $emTitle);
        $emCopy = str_replace("%agent_email%", $staff->emailAddress, $emCopy);
        $emTitle = str_replace("%agent_email%", $staff->emailAddress, $emTitle);
        $emCopy = str_replace("%agent_tel%", $staff->personalTel, $emCopy);
        $emTitle = str_replace("%agent_tel%", $staff->personalTel, $emTitle);
        $emCopy = str_replace("%agent_clicksend%", $staff->tel, $emCopy);
        $emTitle = str_replace("%agent_clicksend%", $staff->tel, $emTitle);

        $emCopy = str_replace("%owner_name%", $ownerName, $emCopy);
        $emTitle = str_replace("%owner_name%", $ownerName, $emTitle);
        $emCopy = str_replace("%owner_email%", $owner->emailAddress, $emCopy);
        $emTitle = str_replace("%owner_email%", $owner->emailAddress, $emTitle);
        $emCopy = str_replace("%owner_tel%", $owner->personalTel, $emCopy);
        $emTitle = str_replace("%owner_tel%", $owner->personalTel, $emTitle);
        $emCopy = str_replace("%owner_clicksend%", $owner->tel, $emCopy);
        $emTitle = str_replace("%owner_clicksend%", $owner->tel, $emTitle);

        $emCopy = str_replace("%reject_doc%", $rejectDoc, $emCopy);
        $emTitle = str_replace("%reject_doc%", $rejectDoc, $emTitle);
        $emCopy = str_replace("%reject_reason%", $rejectReason, $emCopy);
        $emTitle = str_replace("%reject_reason%", $rejectReason, $emTitle);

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
            $mail->addAddress($cus['emailAddress']);     // Add a recipient             // Name is optional
            $mail->addReplyTo($fromEmail, $siteName);

            // Content
            $mail->isHTML(true);                                  // Set email format to HTML
            $mail->Subject = $emTitle;
            $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

            $emCopy

            <br><br>
            Kind regards,<br><br>Team " . $siteName . "<br><br>";

            $mail->send();
        } catch (Exception $e) {
            return "failed";
        }

        $inserted = $scdb->insert(
            'email_send',
            [
                'leadID' => $cus['ID'],
                'customContent' => $emCopy,
                'agentID' => $auid
            ]
        );

        $inserted = $scdb->insert(
            'learner_history',
            [
                'leadID' => $cus['ID'],
                'action' => "Custom email with subject - " . $emTitle . " - sent via cohort email.",
                'userID' => $auid
            ]
        );
        return "success";
    }
}

function sendIQAActionEmail($group, $action)
{
    global $scdb;
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;
    $actionDetails = $scdb->get_row("SELECT * FROM cohort_iqa_actions WHERE ID = " . $action . ";");
    $cohort = $scdb->get_row("SELECT ID, tutorID, supportTutorID FROM cohort_aims WHERE cohortGroup = " . $group . " ORDER BY ID ASC;");
    $tutorEmail = $scdb->get_row("SELECT emailAddress FROM accounts WHERE ID = " . $cohort->tutorID . ";")->emailAddress;
    $supTutorEmail = $scdb->get_row("SELECT emailAddress FROM accounts WHERE ID = " . $cohort->supportTutorID . ";")->emailAddress;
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
        $mail->addAddress($tutorEmail);     // Add a recipient             // Name is optional
        $mail->addAddress($supTutorEmail);
        $mail->addReplyTo($fromEmail, $siteName);

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Cohort Action Required";
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hello,</p>
        <p>A member of the IQA team has set a task to complete for a cohort you are assigned to:</p>
        <p>" . $actionDetails->details . "</p>
        <p>Please use the link below to view the action.</p>
        <p><a href='" . $url . "/portal/view-iqa-report.php?cid=" . $cohort->ID . "'>View Task</a></p>
        <p>Don't forget to mark the action as complete once you have finished the task.</p>

        <br><br>
        Kind regards,<br><br>Team " . $siteName . "<br><br>";

        $mail->send();
        return "success";
    } catch (Exception $e) {
        return "failed";
    }
}

function sendIQACompleteEmail($group, $action)
{
    global $scdb;
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $emailPassword;
    global $phoneNumber;
    global $url;
    $actionDetails = $scdb->get_row("SELECT * FROM cohort_iqa_actions WHERE ID = " . $action . ";");
    $cohort = $scdb->get_row("SELECT ID, tutorID, supportTutorID FROM cohort_aims WHERE cohortGroup = " . $group . " ORDER BY ID ASC;");
    $tutorEmail = $scdb->get_row("SELECT emailAddress FROM accounts WHERE ID = " . $cohort->tutorID . ";")->emailAddress;
    $supTutorEmail = $scdb->get_row("SELECT emailAddress FROM accounts WHERE ID = " . $cohort->supportTutorID . ";")->emailAddress;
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
        $mail->addAddress($tutorEmail);     // Add a recipient             // Name is optional
        $mail->addAddress($supTutorEmail);
        $mail->addReplyTo($fromEmail, $siteName);

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Acknowledge IQA Report";
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hello,</p>
        <p>A member of the IQA team has completed the IQA report for a cohort you are assigned to. Please use the link below to view the report.</p>
        <p><a href='" . $url . "/portal/view-iqa-report.php?cid=" . $cohort->ID . "'>View Report</a></p>
        <p>Once you have reviewed the report, click the 'acknowledge' button on the right hand side to let the IQA staff know you have seen it.</p>

        <br><br>
        Kind regards,<br><br>Team " . $siteName . "<br><br>";

        $mail->send();
        return "success";
    } catch (Exception $e) {
        return "failed";
    }
}

function sendIDInternalEmail($learner)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;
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
        $mail->addAddress($fromEmail);     // Add a recipient             // Name is optional
        $mail->addReplyTo($fromEmail, $siteName);

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Identification Submitted";
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hi Team,</p>
        <p>A user has finished uploading their Identification documents. Please use the link below to view their documents.</p>
        <p><a href='" . $url . "/get-learner.php?id=" . $learner . "'>View Learner</a></p>
        <p>Once checked, send them an email to confirm their eligibilty.</p>

        <br><br>
        Kind regards,<br><br>Team " . $siteName . "<br><br>";

        $mail->send();
        return "success";
    } catch (Exception $e) {
        return "failed";
    }
}

function sendeoiEmail($learner)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $emailPassword;
    global $phoneNumber;
    global $url;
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
        $mail->addAddress($fromEmail);     // Add a recipient             // Name is optional
        $mail->addReplyTo($fromEmail, $siteName);

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Identification Submitted";
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hi Team,</p>
        <p>A user has finished uploading their Identification documents. Please use the link below to view their documents.</p>
        <p><a href='" . $url . "/get-learner.php?id=" . $learner . "'>View Learner</a></p>
        <p>Once checked, send them an email to confirm their eligibilty.</p>

        <br><br>
        Kind regards,<br><br>Team " . $siteName . "<br><br>";

        $mail->send();
        return "success";
    } catch (Exception $e) {
        return "failed";
    }
}

function sendSupportConfirmEmail($userID)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $emailPassword;
    global $phoneNumber;
    global $url;
    global $scdb;
    $cus = $scdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE userID = " . $userID . ";");
    $mail = new PHPMailer(true);
    try {
        //Server settings
        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
        $mail->isSMTP();
        //$mail->SMTPDebug  = 3;// Send using SMTP
        $mail->Host = 'smtp.office365.com';                    // Set the SMTP server to send through
        $mail->SMTPAuth = true;                                   // Enable SMTP authentication
        $mail->Username = 'support@magn8.co.uk';                     // SMTP username
        $mail->Password = 'stM8.9812!!!';                               // SMTP password
        $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
        $mail->Port = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

        //Recipients
        $mail->setFrom('support@magn8.co.uk', 'Magn8 Support');
        $mail->addAddress($cus->emailAddress);     // Add a recipient             // Name is optional
        $mail->addReplyTo('support@magn8.co.uk', 'Magn8 Support');

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Ticket Submitted";
        $mail->AddEmbeddedImage('assets/images/magn8-email-banner.png', 'banner');
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hi " . $cus->firstName . ",</p>
        <p>Thank you for submitting a ticket, we have received it and will get started right away.</p>
        <p>In the event we need any further information regarding the ticket, a member of our support team will reach out via email.</p>
        <p>Once the ticket is completed, we will notify you that it has been closed. If you need anything else, let us know via the support page.</p>

        <br><br>
        Office: 0161 706 2309 | Direct: 07821 21 5928 <br>
        Website: www.magn8.co.uk <br>
        Address: Unit 8, Rising Bridge Business Park, Accrington, BB5 2AL <br>
        <img src='banner'> <br>

        This email and the information it contains may be privileged and/or confidential. It is for the intended addressee(s) only. 
        The unauthorised use, disclosure or copying of this email, or any information it contains is prohibited and could in certain circumstances be a criminal offence. 
        If you are not the intended recipient, please notify support@magn8.co.uk immediately and delete the message from your system. 
        Please note that Magn8 does not enter into any form of contract by means of Internet email. None of the staff of Magn8 is authorised to enter into contracts on behalf of the company in this way. All contracts to which Magn8 is a party are documented by other means. 
        Magn8 monitors emails to ensure its systems operate effectively and to minimise the risk of viruses. 
        Whilst it has taken reasonable steps to scan this email, it does not accept liability for any virus that it may contain.";
        $mail->send();
        return "success";
    } catch (Exception $e) {
        return "failed";
    }
}

function sendSupportCompleteEmail($clientID, $userID)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;
    global $b2db;
    global $cvdb;
    global $fsdb;
    global $hsdb;
    global $obdb;
    global $pedb;
    global $scdb;
    global $dgdb;
    global $ftdb;
    global $nedb;
    switch ($clientID) {
        case 1:
            $cus = $b2db->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
        case 2:
            $cus = $cvdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
        case 3:
            $cus = $fsdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
        case 4:
            $cus = $hsdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
        case 5:
            $cus = $obdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
        case 6:
            $cus = $pedb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
        case 8:
            $cus = $scdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
        case 9:
            $cus = $dgdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
        case 10:
            $cus = $ftdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
        case 11:
            $cus = $nedb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
    }
    $mail = new PHPMailer(true);
    try {
        //Server settings
        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
        $mail->isSMTP();
        //$mail->SMTPDebug  = 3;// Send using SMTP
        $mail->Host = 'smtp.office365.com';                    // Set the SMTP server to send through
        $mail->SMTPAuth = true;                                   // Enable SMTP authentication
        $mail->Username = 'support@magn8.co.uk';                     // SMTP username
        $mail->Password = 'stM8.9812!!!';                               // SMTP password
        $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
        $mail->Port = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

        //Recipients
        $mail->setFrom('support@magn8.co.uk', 'Magn8 Support');
        $mail->addAddress($cus->emailAddress);     // Add a recipient             // Name is optional
        $mail->addReplyTo('support@magn8.co.uk', 'Magn8 Support');

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Ticket Completed";
        $mail->AddEmbeddedImage('assets/images/magn8-email-banner.png', 'banner');
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hi " . $cus->firstName . ",</p>
        <p>A ticket you submitted has been marked as complete. Please take a look at your support portal on the Magn8 system to view the ticket.</p>
        <p>If you need anything else regarding this ticket, you can reply to the ticket directly.</p>

        <br><br>
        Office: 0161 706 2309 | Direct: 07821 21 5928 <br>
        Website: www.magn8.co.uk <br>
        Address: Unit 8, Rising Bridge Business Park, Accrington, BB5 2AL <br>
        <img src='banner'> <br>

        This email and the information it contains may be privileged and/or confidential. It is for the intended addressee(s) only. <br>
        The unauthorised use, disclosure or copying of this email, or any information it contains is prohibited and could in certain circumstances be a criminal offence. <br>
        If you are not the intended recipient, please notify support@magn8.co.uk immediately and delete the message from your system.<br>
        Please note that Magn8 does not enter into any form of contract by means of Internet email. None of the staff of Magn8 is authorised to enter into contracts on behalf of the company in this way. All contracts to which Magn8 is a party are documented by other means.<br>
        Magn8 monitors emails to ensure its systems operate effectively and to minimise the risk of viruses. <br>
        Whilst it has taken reasonable steps to scan this email, it does not accept liability for any virus that it may contain.";
        $mail->send();
        return "success";
    } catch (Exception $e) {
        return "failed";
    }
}

function sendSupportMessageEmail($clientID, $userID, $ticketID)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $emailPassword;
    global $phoneNumber;
    global $url;
    global $scdb;
    $emailAddress = $scdb->get_row("SELECT emailAddress FROM magn8_accounts WHERE ID = " . $userID . ";")->emailAddress;
    $mail = new PHPMailer(true);
    try {
        //Server settings
        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
        $mail->isSMTP();
        //$mail->SMTPDebug  = 3;// Send using SMTP
        $mail->Host = 'smtp.office365.com';                    // Set the SMTP server to send through
        $mail->SMTPAuth = true;                                   // Enable SMTP authentication
        $mail->Username = 'support@magn8.co.uk';                     // SMTP username
        $mail->Password = 'stM8.9812!!!';                               // SMTP password
        $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
        $mail->Port = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

        //Recipients
        $mail->setFrom('support@magn8.co.uk', 'Magn8 Support');
        $mail->addAddress($emailAddress);     // Add a recipient             // Name is optional
        $mail->addReplyTo('support@magn8.co.uk', 'Magn8 Support');

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Ticket #" . $ticketID . " | Update";
        $mail->AddEmbeddedImage('assets/images/magn8-email-banner.png', 'banner');
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hi " . $cus->firstName . ",</p>
        <p>You have received a reply to a ticket that you are assigned to. Please view the ticket in the workflow tab of the hub to read the message.</p>

        <br><br>
        Office: 0161 706 2309 | Direct: 07821 21 5928 <br>
        Website: www.magn8.co.uk <br>
        Address: Unit 8, Rising Bridge Business Park, Accrington, BB5 2AL <br>
        <img src='banner'> <br>

        This email and the information it contains may be privileged and/or confidential. It is for the intended addressee(s) only. 
        The unauthorised use, disclosure or copying of this email, or any information it contains is prohibited and could in certain circumstances be a criminal offence. 
        If you are not the intended recipient, please notify support@magn8.co.uk immediately and delete the message from your system. 
        Please note that Magn8 does not enter into any form of contract by means of Internet email. None of the staff of Magn8 is authorised to enter into contracts on behalf of the company in this way. All contracts to which Magn8 is a party are documented by other means. 
        Magn8 monitors emails to ensure its systems operate effectively and to minimise the risk of viruses. 
        Whilst it has taken reasonable steps to scan this email, it does not accept liability for any virus that it may contain.";
        $mail->send();
        return "success";
    } catch (Exception $e) {
        return "failed";
    }
}

function sendMessageEmail($clientID, $userID)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;
    global $b2db;
    global $cvdb;
    global $fsdb;
    global $hsdb;
    global $obdb;
    global $pedb;
    global $scdb;
    global $dgdb;
    global $ftdb;
    global $nedb;

    switch ($clientID) {
        case 1:
            $cus = $b2db->get_row("SELECT firstName, emailAddress FROM admin_users WHERE userID = " . $userID . ";");
            break;
        case 2:
            $cus = $cvdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE userID = " . $userID . ";");
            break;
        case 3:
            $cus = $fsdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE userID = " . $userID . ";");
            break;
        case 4:
            $cus = $hsdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE userID = " . $userID . ";");
            break;
        case 5:
            $cus = $obdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE userID = " . $userID . ";");
            break;
        case 6:
            $cus = $pedb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE userID = " . $userID . ";");
            break;
        case 8:
            $cus = $scdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE userID = " . $userID . ";");
            break;
        case 9:
            $cus = $dgdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE userID = " . $userID . ";");
            break;
        case 10:
            $cus = $ftdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE userID = " . $userID . ";");
            break;
        case 11:
            $cus = $nedb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE userID = " . $userID . ";");
            break;
    }
    $mail = new PHPMailer(true);
    try {
        //Server settings
        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
        $mail->isSMTP();
        //$mail->SMTPDebug  = 3;// Send using SMTP
        $mail->Host = 'smtp.office365.com';                    // Set the SMTP server to send through
        $mail->SMTPAuth = true;                                   // Enable SMTP authentication
        $mail->Username = 'support@magn8.co.uk';                     // SMTP username
        $mail->Password = 'stM8.9812!!!';                               // SMTP password
        $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
        $mail->Port = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

        //Recipients
        $mail->setFrom('support@magn8.co.uk', 'Magn8 Support');
        $mail->addAddress($cus->emailAddress);     // Add a recipient             // Name is optional
        $mail->addReplyTo('support@magn8.co.uk', 'Magn8 Support');

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Ticket Update";
        $mail->AddEmbeddedImage('assets/images/magn8-email-banner.png', 'banner');
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hi " . $cus->firstName . ",</p>
        <p>You have received a reply to a ticket that you submitted. Please view the ticket in the support portal in the Magn8 system to read the message.</p>
        <p>In the event you need to send more information regarding this ticket, you can reply to the ticket directly in the support portal. Please do not send any information via email.</p>

        <br><br>
        Office: 0161 706 2309 | Direct: 07821 21 5928 <br>
        Website: www.magn8.co.uk <br>
        Address: Unit 8, Rising Bridge Business Park, Accrington, BB5 2AL <br>
        <img src='banner'> <br>

        This email and the information it contains may be privileged and/or confidential. It is for the intended addressee(s) only. 
        The unauthorised use, disclosure or copying of this email, or any information it contains is prohibited and could in certain circumstances be a criminal offence. 
        If you are not the intended recipient, please notify support@magn8.co.uk immediately and delete the message from your system. 
        Please note that Magn8 does not enter into any form of contract by means of Internet email. None of the staff of Magn8 is authorised to enter into contracts on behalf of the company in this way. All contracts to which Magn8 is a party are documented by other means. 
        Magn8 monitors emails to ensure its systems operate effectively and to minimise the risk of viruses. 
        Whilst it has taken reasonable steps to scan this email, it does not accept liability for any virus that it may contain.";
        $mail->send();
        return "success";
    } catch (Exception $e) {
        return "failed";
    }
}

function sendNewTicketEmail($userID, $ticketID)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;
    $cus = $scdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
    $mail = new PHPMailer(true);
    try {
        //Server settings
        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
        $mail->isSMTP();
        //$mail->SMTPDebug  = 3;// Send using SMTP
        $mail->Host = 'smtp.office365.com';                    // Set the SMTP server to send through
        $mail->SMTPAuth = true;                                   // Enable SMTP authentication
        $mail->Username = 'support@magn8.co.uk';                     // SMTP username
        $mail->Password = 'stM8.9812!!!';                               // SMTP password
        $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
        $mail->Port = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

        //Recipients
        $mail->setFrom('support@magn8.co.uk', 'Magn8 Support');
        $mail->addAddress($cus->emailAddress);     // Add a recipient             // Name is optional
        $mail->addReplyTo('support@magn8.co.uk', 'Magn8 Support');

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Ticket #" . $ticketID . " | Submitted";
        $mail->AddEmbeddedImage('assets/images/magn8-email-banner.png', 'banner');
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hi Team,</p>
        <p>A user from Demo has submitted a new ticket.</p>
        <p>Take a look at the workflow to review the ticket and action accordingly.</p>
        <p>Once the ticket is completed, we will notify you that it has been closed. If you need anything else, let us know via the support page.</p>

        <br><br>
        Office: 0161 706 2309 | Direct: 07821 21 5928 <br>
        Website: www.magn8.co.uk <br>
        Address: Unit 8, Rising Bridge Business Park, Accrington, BB5 2AL <br>
        <img src='banner'> <br>

        This email and the information it contains may be privileged and/or confidential. It is for the intended addressee(s) only. <br>
        The unauthorised use, disclosure or copying of this email, or any information it contains is prohibited and could in certain circumstances be a criminal offence. <br>
        If you are not the intended recipient, please notify support@magn8.co.uk immediately and delete the message from your system.<br>
        Please note that Magn8 does not enter into any form of contract by means of Internet email. None of the staff of Magn8 is authorised to enter into contracts on behalf of the company in this way. All contracts to which Magn8 is a party are documented by other means.<br>
        Magn8 monitors emails to ensure its systems operate effectively and to minimise the risk of viruses. <br>
        Whilst it has taken reasonable steps to scan this email, it does not accept liability for any virus that it may contain.";
        $mail->send();
        return "success";
    } catch (Exception $e) {
        return "failed";
    }
}
function sendReferralEmail($lid)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $emailPassword;
    global $phoneNumber;
    global $url;
    global $scdb;
    $learnerDetails = $scdb->get_row("SELECT firstName, lastName, emailAddress FROM leads WHERE ID = '" . $lid . "';");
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
        $mail->addAddress($learnerDetails->emailAddress);     // Add a recipient             // Name is optional
        $mail->addReplyTo($fromEmail, $siteName);

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Refer a friend!";
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <h3>Hello " . $learnerDetails->firstName . ",</h3>
        <p>I would like to invite you to participate in our Refer a Friend programme. We will provide a £75 Amazon voucher for any friend or family member who enrols on one of our FREE fully funded courses and attends the course (T&Cs apply).</p>
        <p>Your code:</p>
        <h2>" . $lid . "</h2>
        <h3>What happens next?</h3>
        <p>It would be apprieciated if you could forward this email to your friends and family. They will need to complete their application form by clicking the link below and providing your referral code. Our team will contact you as soon as the referral has been recieved to confirm the referral.</p>
        <p><a href='" . $url . "eoi/startnow/index.php?ls=46&ref=" . $lid . "'>Apply Now</a></p>

        <br><br>
        Kind regards,<br><br>Team " . $siteName . "<br><br>";

        $mail->send();
        return "success";
    } catch (Exception $e) {
        return "failed";
    }
}

function sendTeamsEmail($learnerID, $teamsLink)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;
    global $scdb;
    $learner = $scdb->get_row("SELECT firstName, lastName, emailAddress FROM leads WHERE ID = " . $learnerID . ";");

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
        $mail->Subject = "Session Meeting Link";
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hello " . $learner->firstName . " " . $learner->lastName . ",</p>
        <p>Below is the link to your next session.</p>
        <p><a href='" . $teamsLink . "'>Join Meeting</a></p>
        <p>Please join the meeting a few minutes early to ensure you are ready to start at the given time.</p>

        <br><br>
        Kind regards,<br><br>Team " . $siteName . "<br><br>";

        $mail->send();
        return "success";
    } catch (Exception $e) {
        return "failed";
    }
}

function sendEsignConfirmationEmail($lid, $tutor)
{
    global $siteName;
    global $auid;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;
    global $scdb;
    $learner = $scdb->get_row("SELECT firstName, lastName, resourceID FROM leads WHERE ID = '" . $lid . "';");
    $owner = $scdb->get_row("SELECT firstName, lastName, emailAddress FROM accounts WHERE ID = '" . $tutor . "';");

    $learnerLink = $url . "get-learner.php?id=" . $lid;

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
        $mail->addAddress($owner->emailAddress);     // Add a recipient             // Name is optional
        $mail->addReplyTo($fromEmail, $siteName);

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Learner Has Signed E-Sign";
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hello " . $owner->firstName . ",</p>
        <p>Learner <a href=" . $learnerLink . ">" . $learner->firstName . " " . $learner->lastName . "</a> has e-signed a document.</p>
        <br><br>
        Kind regards,<br><br>Team " . $siteName . "<br><br>";

        $mail->send();
        return "success";
    } catch (Exception $e) {
        return "failed";
    }
}

function sendBookingEmail($bid, $lid)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;
    global $auid;
    global $scdb;

    $booking = $scdb->get_row("SELECT ID, userID, sessionLength, comments FROM bookings WHERE ID = '" . $bid . "';");
    $learner = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $lid . "';");

    $hours = floor($booking->sessionLength / 60);
    $mins = $booking->sessionLength % 60;
    if ($hours > 0) {
        $duration = $hours . " hour(s), " . $mins . " minutes";
    } else {
        $duration = $mins . " minutes";
    }

    $user = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM admin_users WHERE userID = '" . $auid . "';");

    $confirmationLink = $url . "booking/index.php?bid=" . $booking->ID . "&lid=" . $lid;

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
        $mail->Subject = "Confirm Booking";
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hello " . $learner->firstName . " " . $learner->lastName . ",</p>
        <p>Please find the information regarding your latest booking below.</p>
        <p>When you are ready, please click on the confirmation link <a href=" . $confirmationLink . ">here</a> to confirm your booking appointment.</p>
        
        <br><br>
        <p><strong>Booking Agent: </strong> " . $user->firstName . " " . $user->lastName . "</p>
        <p><strong>Contact Email: </strong> " . $user->emailAddress . "</p>
        <p><strong>Contact Tel: </strong> " . $user->tel . "</p>
        <p><strong>Expected Session Length: </strong> " . $duration . "</p>
        <p><strong>Booking Agent Comments: </strong> " . $booking->comments . "</p>

        <br><br>
        Kind regards,<br><br>Team " . $siteName . "<br><br>";

        $mail->send();
    } catch (Exception $e) {
    }


    $text_message = "
        Hello " . $learner->firstName . " " . $learner->lastName . ",
        Please find the information regarding your latest booking below.
        When you are ready, please click on the confirmation link here: " . $confirmationLink . " to confirm your booking appointment.
        
        Booking Agent: " . $user->firstName . " " . $user->lastName . "
        Contact Email: " . $user->emailAddress . "
        Contact Tel: " . $user->tel . "
        Expected Session Length: " . $duration . "
        Booking Agent Comments: " . $booking->comments . "

        Kind regards, Team " . $siteName;

    // Configure HTTP basic authorization: BasicAuth
    $config = ClickSend\Configuration::getDefaultConfiguration()
        ->setUsername(clicksend_username())
        ->setPassword(clicksend_password());

    $apiInstance = new ClickSend\Api\SMSApi(new GuzzleHttp\Client(), $config);
    $msg = new \ClickSend\Model\SmsMessage();
    $msg->setBody($text_message);
    $msg->setTo($learner->tel);
    $msg->setFrom("Netcom");
    $msg->setSource("sdk");

    $sms_messages = new \ClickSend\Model\SmsMessageCollection();
    $sms_messages->setMessages([$msg]);

    $result = $apiInstance->smsSendPost($sms_messages);
}

function sendManualBookingEmail($bid, $lid)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;
    global $auid;
    global $scdb;

    $booking = $scdb->get_row("SELECT ID, userID, sessionLength, comments FROM bookings WHERE ID = '" . $bid . "';");
    $manualBooking = $scdb->get_row("SELECT * FROM manual_bookings WHERE bid = '" . $bid . "';");
    $learner = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $lid . "';");

    $hours = floor($booking->sessionLength / 60);
    $mins = $booking->sessionLength % 60;
    if ($hours > 0) {
        $duration = $hours . " hour(s), " . $mins . " minutes";
    } else {
        $duration = $mins . " minutes";
    }

    $user = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM admin_users WHERE userID = '" . $auid . "';");

    $confirmationLink = $url . "booking/index.php?bid=" . $booking->ID . "&lid=" . $lid . '&type=manual';

    $date = new DateTime($manualBooking->date);
    $date = $date->format('l, d F Y');

    $startTime = new DateTime($manualBooking->startTime);
    $endTime = new DateTime($manualBooking->endTime);
    $startTime = $startTime->format('H:i');
    $endTime = $endTime->format('H:i');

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
        $mail->Subject = "Confirm Booking";
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hello " . $learner->firstName . " " . $learner->lastName . ",</p>
        <p>Please find the information regarding your latest booking below.</p>
        <p>When you are ready, please click on the confirmation link <a href=" . $confirmationLink . ">here</a> to confirm your booking appointment.</p>
        
        <br><br>
        <p><strong>Booking Agent: </strong> " . $user->firstName . " " . $user->lastName . "</p>
        <p><strong>Contact Email: </strong> " . $user->emailAddress . "</p>
        <p><strong>Contact Tel: </strong> " . $user->tel . "</p>
        <p><strong>Booking Date: </strong> " . $date . "</p>
        <p><strong>Session Start Time: </strong> " . $startTime . "</p>
        <p><strong>Expected Session Length: </strong> " . $duration . "</p>
        <p><strong>Expected End Time: </strong> " . $endTime . "</p>
        <p><strong>Booking Agent Comments: </strong> " . $booking->comments . "</p>

        <br><br>
        Kind regards,<br><br>Team " . $siteName . "<br><br>";

        $mail->send();
    } catch (Exception $e) {
    }


    $text_message = "
    Hello " . $learner->firstName . " " . $learner->lastName . ",>
    Please find the information regarding your latest booking below.
    When you are ready, please click on the confirmation link here: " . $confirmationLink . " to confirm your booking appointment.
    
    Booking Agent: " . $user->firstName . " " . $user->lastName . "
    Contact Email: " . $user->emailAddress . "
    Contact Tel: " . $user->tel . "
    Booking Date: " . $date . "
    Session Start Time: " . $startTime . "
    Expected Session Length: " . $duration . "
    Expected End Time: " . $endTime . "
    Booking Agent Comments: " . $booking->comments . "

    Kind regards, Team " . $siteName;

    // Configure HTTP basic authorization: BasicAuth
    $config = ClickSend\Configuration::getDefaultConfiguration()
        ->setUsername(clicksend_username())
        ->setPassword(clicksend_password());

    $apiInstance = new ClickSend\Api\SMSApi(new GuzzleHttp\Client(), $config);
    $msg = new \ClickSend\Model\SmsMessage();
    $msg->setBody($text_message);
    $msg->setTo($learner->tel);
    $msg->setFrom("Netcom");
    $msg->setSource("sdk");

    $sms_messages = new \ClickSend\Model\SmsMessageCollection();
    $sms_messages->setMessages([$msg]);

    $result = $apiInstance->smsSendPost($sms_messages);
}

function sendBookingCancelEmail($bid, $lid, $comments)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;
    global $auid;
    global $scdb;

    $booking = $scdb->get_row("SELECT * FROM bookings WHERE ID = '" . $bid . "';");
    $learner = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $lid . "';");

    $user = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM admin_users WHERE userID = '" . $auid . "';");
    if ($auid != $booking->userID) {
        $bookingUser = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM admin_users WHERE userID = '" . $booking->userID . "';");
    } else {
        $bookingUser = $user;
    }

    if ($booking->status == 4) {
        $cf = $scdb->get_row("SELECT * FROM confirmed_bookings WHERE learnerID = '" . $lid . "';");

        $date = new DateTime($cf->date);
        $date = $date->format('l, d F Y');
        $start = new DateTime($cf->startTime);
        $start = $start->format('H:i');

        $message = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hello " . $learner->firstName . " " . $learner->lastName . ",</p>
        <p>Your booking which was scheduled for <strong>" . $date . "</strong> at <strong>" . $start . "</strong> has been cancelled.</p>
        <p>Please find below any relevant information regarding this booking.</p>
        
        <br><br>
        <p><strong>Booking Agent: </strong> " . $user->firstName . " " . $user->lastName . "</p>
        <p><strong>Contact Email: </strong> " . $user->emailAddress . "</p>
        <p><strong>Contact Tel: </strong> " . $user->tel . "</p>";
        if ($auid != $booking->userID) {
            $message .= "
            <p><strong>Cancelling Agent: </strong> " . $bookingUser->firstName . " " . $bookingUser->lastName . "</p>
            <p><strong>Contact Email: </strong> " . $bookingUser->emailAddress . "</p>
            <p><strong>Contact Tel: </strong> " . $bookingUser->tel . "</p>";
        }
        $message .= "
        <p><strong>Date: </strong> " . $date . "</p>
        <p><strong>Start Time: </strong> " . $start . "</p>
        <p><strong>Cancellation Comments: </strong> " . $comments . "</p>
        
        <br><br>
        <p>The team may reach out to reschedule a new booking with you shortly, if you do not receive one or wish to know more information regarding the cancellation of the booking, please contact our office.</p>";



        $SMSmessage = "
        Hello " . $learner->firstName . " " . $learner->lastName . ",
        Your booking which was scheduled for " . $date . " at " . $start . " has been cancelled.
        Please find below any relevant information regarding this booking.
        
        Booking Agent: " . $user->firstName . " " . $user->lastName . "
        Contact Email: " . $user->emailAddress . "
        Contact Tel: " . $user->tel;
        if ($auid != $booking->userID) {
            $message .= "
            Cancelling Agent: " . $bookingUser->firstName . " " . $bookingUser->lastName . "
            Contact Email: " . $user->emailAddress . "
            Contact Tel: " . $user->tel;
        }
        $message .= "
        Date: " . $date . "
        Start Time: " . $start . "
        Cancellation Comments: " . $comments . "
        
        The team may reach out to reschedule a new booking with you shortly, if you do not receive one or wish to know more information regarding the cancellation of the booking, please contact our office.";
    } else {
        $message = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hello " . $learner->firstName . " " . $learner->lastName . ",</p>
        <p>Your unconfirmed booking has been cancelled.</p>
        <p>Please find below any relevant information regarding this booking.</p>
        
        <br><br>
        <p><strong>Booking Agent: </strong> " . $user->firstName . " " . $user->lastName . "</p>
        <p><strong>Contact Email: </strong> " . $user->emailAddress . "</p>
        <p><strong>Contact Tel: </strong> " . $user->tel . "</p>";
        if ($auid != $booking->userID) {
            $message .= "
            <p><strong>Cancelling Agent: </strong> " . $bookingUser->firstName . " " . $bookingUser->lastName . "</p>
            <p><strong>Contact Email: </strong> " . $bookingUser->emailAddress . "</p>
            <p><strong>Contact Tel: </strong> " . $bookingUser->tel . "</p>";
        }
        $message .= "
        <p><strong>Cancellation Comments: </strong> " . $comments . "</p>
        
        <br><br>
        <p>The team may reach out to reschedule a new booking with you shortly, if you do not receive one or wish to know more information regarding the cancellation of the booking, please contact our office.</p>";

        $SMSmessage = "
        Hello " . $learner->firstName . " " . $learner->lastName . ",
        Your unconfirmed booking has been cancelled.
        Please find below any relevant information regarding this booking.
        
        Booking Agent: " . $user->firstName . " " . $user->lastName . "
        Contact Email: " . $user->emailAddress . "
        Contact Tel: " . $user->tel;
        if ($auid != $booking->userID) {
            $message .= "
            Cancelling Agent: " . $bookingUser->firstName . " " . $bookingUser->lastName . "
            Contact Email: " . $bookingUser->emailAddress . "
            Contact Tel: " . $bookingUser->tel;
        }
        $message .= "
        Cancellation Comments: " . $comments . "
        
        The team may reach out to reschedule a new booking with you shortly, if you do not receive one or wish to know more information regarding the cancellation of the booking, please contact our office.";
    }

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
        $mail->Subject = "Cancelled Booking";
        $mail->Body = $message . "
        <br><br>
        Kind regards,<br><br>Team " . $siteName . "<br><br>";

        $mail->send();
        return "success";
    } catch (Exception $e) {
        return "failed";
    }

    // Configure HTTP basic authorization: BasicAuth
    $config = ClickSend\Configuration::getDefaultConfiguration()
        ->setUsername(clicksend_username())
        ->setPassword(clicksend_password());

    $apiInstance = new ClickSend\Api\SMSApi(new GuzzleHttp\Client(), $config);
    $msg = new \ClickSend\Model\SmsMessage();
    $msg->setBody($SMSmessage);
    $msg->setTo($learner->tel);
    $msg->setFrom("Netcom");
    $msg->setSource("sdk");

    $sms_messages = new \ClickSend\Model\SmsMessageCollection();
    $sms_messages->setMessages([$msg]);

    $result = $apiInstance->smsSendPost($sms_messages);
}

function sendBookingConfirmationEmail($bid, $lid)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;
    global $auid;
    global $scdb;

    $booking = $scdb->get_row("SELECT ID, userID, sessionLength, comments FROM bookings WHERE ID = '" . $bid . "';");
    $confirmed = $scdb->get_row("SELECT * FROM confirmed_bookings WHERE bid = '" . $bid . "';");
    $learner = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $lid . "';");

    $date = new DateTime($confirmed->date);
    $date = $date->format('l, d F Y');
    $start = new DateTime($confirmed->startTime);
    $startTime = $start->format('H:i');
    $end = new DateTime($confirmed->endTime);
    $endTime = $end->format('H:i');

    $hours = floor($booking->sessionLength / 60);
    $mins = $booking->sessionLength % 60;
    if ($hours > 0) {
        $duration = $hours . " hour(s), " . $mins . " minutes";
    } else {
        $duration = $mins . " minutes";
    }

    $user = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM admin_users WHERE userID = '" . $booking->userID . "';");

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
        $mail->Subject = "Confirmed Booking";
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hello " . $learner->firstName . " " . $learner->lastName . ",</p>
        <p>Thank you for confirming your booking, please see the details of the booking below.</p>
        
        <br><br>
        <p><strong>Booking Agent: </strong> " . $user->firstName . " " . $user->lastName . "</p>
        <p><strong>Contact Email: </strong> " . $user->emailAddress . "</p>
        <p><strong>Contact Tel: </strong> " . $user->tel . "</p>
        <p><strong>Booking Date: </strong> " . $date . "</p>
        <p><strong>Session Start Time: </strong> " . $startTime . "</p>
        <p><strong>Expected Session Length: </strong> " . $duration . "</p>
        <p><strong>Expected End Time: </strong> " . $endTime . "</p>
        <p><strong>Booking Agent Comments: </strong> " . $booking->comments . "</p>

        <br><br>
        <p>If anything changes and you can no longer attend this booking, please contact the Booking Agent as soon as possible.</p>

        <br><br>
        Kind regards,<br><br>Team " . $siteName . "<br><br>";

        $mail->send();
    } catch (Exception $e) {
    }


    $text_message = "
        Hello " . $learner->firstName . " " . $learner->lastName . ",
        Thank you for confirming your booking, please see the details of the booking below.
        
        Booking Agent: " . $user->firstName . " " . $user->lastName . "
        Contact Email: " . $user->emailAddress . "
        Contact Tel: " . $user->tel . "
        Booking Date: " . $date . "
        Session Start Time: " . $startTime . "
        Expected Session Length: " . $duration . "
        Expected End Time: " . $endTime . "
        Booking Agent Comments: " . $booking->comments . "

        Kind regards, Team " . $siteName;

    // Configure HTTP basic authorization: BasicAuth
    $config = ClickSend\Configuration::getDefaultConfiguration()
        ->setUsername(clicksend_username())
        ->setPassword(clicksend_password());

    $apiInstance = new ClickSend\Api\SMSApi(new GuzzleHttp\Client(), $config);
    $msg = new \ClickSend\Model\SmsMessage();
    $msg->setBody($text_message);
    $msg->setTo($learner->tel);
    $msg->setFrom("Netcom");
    $msg->setSource("sdk");

    $sms_messages = new \ClickSend\Model\SmsMessageCollection();
    $sms_messages->setMessages([$msg]);

    $result = $apiInstance->smsSendPost($sms_messages);
}


function sendDocumentRejectionEmail($lid, $docID, $reason)
{
    global $siteName;
    global $auid;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;
    global $scdb;
    $learner = $scdb->get_row("SELECT firstName, lastName, resourceID FROM leads WHERE ID = '" . $lid . "';");
    $owner = $scdb->get_row("SELECT firstName, lastName, emailAddress FROM admin_users WHERE userID = '" . $learner->resourceID . "';");
    $docName = $scdb->get_var("SELECT displayName FROM learner_docs WHERE ID = '" . $docID . "';");

    $learnerLink = $url . "get-learner.php?id=" . $lid;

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
        $mail->addAddress($owner->emailAddress);     // Add a recipient             // Name is optional
        $mail->addReplyTo($fromEmail, $siteName);

        //content
        $mail->isHTML(true);
        $mail->Subject = $learner->firstName . " " . $learner->lastName . " - " . $docName . " Rejected";
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hi " . $owner->firstName  . ",</p>
        <p>Learner <a href=" . $learnerLink . ">" . $learner->firstName . " " . $learner->lastName . "</a> has had the following document(s) rejected: <strong>" . $docName . "</strong>.</p>
        
        <p>The reason(s) for rejection:</p>
        <ul>";

        //check if $reason is a string, and handle newlines by splitting into an array
        if (!is_array($reason)) {
            $reason = preg_split('/\r\n|\r|\n/', $reason); //split reasons by newlines
        }

        //loop through reasons and add each as a bullet point
        foreach ($reason as $r) {
            $mail->Body .= "<li>" . htmlspecialchars(trim($r)) . "</li>"; //trim whitespace and create list item
        }

        $mail->Body .= "</ul>
        <p>Please review the document and contact the learner to provide further instructions or clarify any mistakes on your end.</p>
        
        <br><br>
        Kind regards,<br><br>Team " . $siteName . "<br><br>";

        $mail->send();
        return "success";
    } catch (Exception $e) {
        return "failed";
    }
}


function sendDocumentRejectionEmailToLearner($lid, $docID, $reason)
{
    global $siteName;
    global $auid;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;
    global $scdb;
    $learner = $scdb->get_row("SELECT firstName, lastName, resourceID, emailAddress FROM leads WHERE ID = '" . $lid . "';");
    $owner = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM admin_users WHERE userID = '" . $learner->resourceID . "';");
    $docName = $scdb->get_var("SELECT displayName FROM learner_docs WHERE ID = '" . $docID . "';");

    $learnerLink = $url . "get-learner.php?id=" . $lid;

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

        //content
        $mail->isHTML(true);
        $mail->Subject = $learner->firstName . " " . $learner->lastName . " - " . $docName . " Rejected";
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hi " .  $learner->firstName . " " . $learner->lastName .  ",</p>
        <p>Unfortunately your document <strong>" . $docName . "</strong> has been rejected:</p>
        <p>The reason(s) for rejection:</p>
        <ul>";
        //unforturnately your recent document has been rejected please contact $owner email or number
        //
        //check if $reason is a string, and handle newlines by splitting into an array
        if (!is_array($reason)) {
            $reason = preg_split('/\r\n|\r|\n/', $reason); //split reasons by newlines
        }
        //loop through reasons and add each as a bullet point
        foreach ($reason as $r) {
            $mail->Body .= "<li>" . htmlspecialchars(trim($r)) . "</li>"; //trim whitespace and create list item
        }
        $mail->Body .= "</ul>";

        //check if email and phone number are available, and construct the message accordingly
        if (!empty($owner->emailAddress) && !empty($owner->tel)) {
            $mail->Body .= "<p>Please review the document and if you have any questions or require further clarification, kindly reach out to " . $owner->firstName . " " . $owner->lastName . " at <a href='mailto:" . $owner->emailAddress . "'>" . $owner->emailAddress . "</a> or call " . $owner->tel . ". They will be happy to assist you with the necessary changes or details regarding the rejected document.</p>";
        } elseif (!empty($owner->emailAddress)) {
            $mail->Body .= "<p>Please review the document and if you have any questions or require further clarification, kindly reach out to " . $owner->firstName . " " . $owner->lastName . " via email at <a href='mailto:" . $owner->emailAddress . "'>" . $owner->emailAddress . "</a>. They will be happy to assist you with the necessary changes or details regarding the rejected document.</p>";
        } elseif (!empty($owner->tel)) {
            $mail->Body .= "<p>Please review the document and if you have any questions or require further clarification, kindly reach out to " . $owner->firstName . " " . $owner->lastName . " by phone at " . $owner->tel . ". They will be happy to assist you with the necessary changes or details regarding the rejected document.</p>";
        } else {
            $mail->Body .= "<p>Please review the document and if you have any questions or require further clarification, kindly reach out to " . $owner->firstName . " " . $owner->lastName . ". They will be happy to assist you with the necessary changes or details regarding the rejected document.</p>";
        }

        $mail->Body .= "<br><br>
        Kind regards,<br><br>Team " . $siteName . "<br><br>";

        $mail->send();
        return "success";
    } catch (Exception $e) {
        return "failed";
    }
}


/**
 * Sends a welcome email to the learner with a secure link to continue their application
 * 
 * @param int $learnerID ID of the learner in the database
 * @param string $secLink Secure link token
 * @param int $source Source ID for tracking
 * @return bool True on success, false on failure
 */
function SendOnlineFormEmailGlobal($learnerID, $secLink, $source)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $scdb;
    global $url;

    // Get learner details
    $learner = $scdb->get_row("SELECT * FROM leads WHERE ID = " . $learnerID);
    if (!$learner) {
        return false; // No learner found
    }

    // Create the secure link URL
    $fullLink = $url . "online-form-new/online-form/online-contact-details.php?id=" . $secLink . "&ls=" . $source;

    // Primary brand colors - update these to match your brand
    $primaryColor = "#1b0b41"; // Dark purple
    $secondaryColor = "#482e82"; // Medium purple
    $accentColor = "#6a4bc4"; // Light purple
    $textColor = "#333333"; // Dark gray
    $backgroundColor = "#f5f7fa"; // Light gray background
    $buttonColor = "#1b0b41"; // Button color
    $buttonTextColor = "#ffffff"; // Button text color

    // Build HTML email template with CSS styling
    $emailHtml = '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Welcome to ' . $siteName . '</title>
    </head>
    <body style="margin: 0; padding: 0; font-family: Arial, Helvetica, sans-serif; background-color: ' . $backgroundColor . '; color: ' . $textColor . ';">
        <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td align="center" style="padding: 20px 0;">
                    <table role="presentation" width="600" border="0" cellspacing="0" cellpadding="0" style="background-color: #ffffff; border-radius: 8px; box-shadow: 0 3px 10px rgba(0,0,0,0.1);">
                        <!-- Header -->
                        <tr>
                            <td style="background-color: ' . $primaryColor . '; padding: 30px; text-align: center; border-top-left-radius: 8px; border-top-right-radius: 8px;">
                                <img src="https://launch.magn8.co.uk/assets/images/m8-logo.png" alt="' . $siteName . ' Logo" style="max-width: 200px; height: auto;">
                            </td>
                        </tr>
                        
                        <!-- Content -->
                        <tr>
                            <td style="padding: 30px 40px;">
                                <h1 style="color: ' . $primaryColor . '; margin-top: 0; margin-bottom: 15px; font-size: 24px;">Welcome to ' . $siteName . '</h1>
                                
                                <p style="margin-bottom: 15px; line-height: 1.6; font-size: 16px;">Hi ' . $learner->firstName . ',</p>
                                
                                <p style="margin-bottom: 15px; line-height: 1.6; font-size: 16px;">Thank you for trusting ' . $siteName . ' with your training needs, it is a responsibility we do not take lightly.</p>
                                
                                <p style="margin-bottom: 15px; line-height: 1.6; font-size: 16px;">A member of our team will be in contact with you within 72hr to discuss your requirements and book you onto an assessment day.</p>
                                
                                <p style="margin-bottom: 25px; line-height: 1.6; font-size: 16px;">In the meantime, please fill out the form below with as much information as possible, completing this form will speed up your induction and get you on your course quicker:</p>
                                
                                <table role="presentation" border="0" cellspacing="0" cellpadding="0" style="margin: 0 auto;">
                                    <tr>
                                        <td style="border-radius: 4px; background-color: ' . $buttonColor . ';">
                                            <a href="' . $fullLink . '" target="_blank" style="border: solid 1px ' . $buttonColor . '; border-radius: 4px; color: ' . $buttonTextColor . '; padding: 12px 22px; text-decoration: none; display: inline-block; font-weight: bold; font-size: 16px;">Complete Your Application</a>
                                        </td>
                                    </tr>
                                </table>
                                
                                <p style="margin-top: 30px; margin-bottom: 15px; line-height: 1.6; font-size: 16px;">
                                    Kind regards,<br>
                                    Team ' . $siteName . '
                                </p>
                                
                                <p style="margin-bottom: 15px; font-weight: bold; font-size: 16px;">
                                    Landline: ' . $phoneNumber . '
                                </p>
                            </td>
                        </tr>
                        
                        <!-- Information box -->
                        <tr>
                            <td style="padding: 20px 40px; background-color: #f0f5ff; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                                <p style="margin: 0; line-height: 1.6; font-size: 14px; color: #666;">
                                    If you have any questions, please don\'t hesitate to contact us at 
                                    <a href="mailto:' . $fromEmail . '" style="color: ' . $secondaryColor . '; text-decoration: none; font-weight: bold;">' . $fromEmail . '</a>
                                </p>
                            </td>
                        </tr>
                    </table>
                    
                    <!-- Footer with disclaimer -->
                    <table role="presentation" width="600" border="0" cellspacing="0" cellpadding="0">
                        <tr>
                            <td style="padding: 20px 40px; text-align: center;">
                                <p style="margin: 0; font-size: 12px; line-height: 1.5; color: #999;">
                                    The information transmitted is intended only for the person or entity to which it is addressed and may contain confidential and/or privileged material. 
                                    Any unauthorised review, use, re-transmission, dissemination, copying, disclosure or other use of, or taking of any action in reliance upon this information 
                                    is strictly prohibited. If you receive this message in error, please contact the sender immediately and delete the e-mail from any computer.
                                </p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
    </html>';

    // Send email using PHPMailer
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.office365.com';
        $mail->SMTPAuth = true;
        $mail->Username = $fromEmail;
        $mail->Password = $emailPassword;
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Recipients
        $mail->setFrom($fromEmail, $siteName);
        $mail->addAddress($learner->emailAddress);
        $mail->addReplyTo($fromEmail, $siteName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Welcome to " . $siteName;
        $mail->Body = $emailHtml;

        // Set plain text alternative
        $mail->AltBody = "Hi " . $learner->firstName . ",\n\n" .
            "Thank you for trusting " . $siteName . " with your training needs, it is a responsibility we do not take lightly.\n\n" .
            "A member of our team will be in contact with you within 72hr to discuss your requirements and book you onto an assessment day.\n\n" .
            "In the meantime, please fill out the form by clicking on the following link to complete your onboarding:\n" .
            $fullLink . "\n\n" .
            "Kind regards,\n" .
            "Team " . $siteName . "\n\n" .
            "Landline: " . $phoneNumber;

        $mail->send();
        
        $text_message = "Hi " . $learner->firstName . ", thank you for your expression of interest. A member of our team will be in contact with you within 72hr. In the meantime, please fill out this form below with as much information as possible, completing this form will speed up your induction and get you on your course quicker: " . $fullLink . " Kind regards, Team " . $siteName;

        // Configure HTTP basic authorization: BasicAuth
        $config = ClickSend\Configuration::getDefaultConfiguration()
            ->setUsername(clicksend_username())
            ->setPassword(clicksend_password());

        $apiInstance = new ClickSend\Api\SMSApi(new GuzzleHttp\Client(), $config);
        $msg = new \ClickSend\Model\SmsMessage();
        $msg->setBody($text_message);
        $msg->setTo($learner->tel);
        $msg->setFrom(phone_number());
        $msg->setSource("sdk");

        // \ClickSend\Model\SmsMessageCollection | SmsMessageCollection model
        $sms_messages = new \ClickSend\Model\SmsMessageCollection();
        $sms_messages->setMessages([$msg]);
        $result = $apiInstance->smsSendPost($sms_messages);

        return true;
    } catch (Exception $e) {
        // Log the error instead of var_dump for production
        error_log("Email sending failed: " . $e->getMessage());
        return false;
    }
}


function sendLearnerAccountCreatedEmail($firstName, $email, $password)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $emailPassword;
    global $url;

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.office365.com';
        $mail->SMTPAuth = true;
        $mail->Username = $fromEmail;
        $mail->Password = $emailPassword;
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Recipients
        $mail->setFrom($fromEmail, $siteName);
        $mail->addAddress($email);
        $mail->addReplyTo($fromEmail, $siteName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Welcome to " . $siteName;

        // Logo URL - Update with your actual logo path
        $logoUrl = $imgPrefix . "/logo.png";

        // HTML styled email body
        $mail->Body = "
            <!DOCTYPE html>
            <html lang='en'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Welcome to {$siteName}</title>
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        line-height: 1.6;
                        color: #333333;
                        margin: 0;
                        padding: 0;
                    }
                    .email-container {
                        max-width: 600px;
                        margin: 0 auto;
                        padding: 20px;
                    }
                    .header {
                        background-color: #0066cc;
                        padding: 20px;
                        text-align: center;
                    }
                    .logo {
                        max-width: 180px;
                        height: auto;
                    }
                    .content {
                        background-color: #ffffff;
                        padding: 30px;
                        border-radius: 4px;
                    }
                    .greeting {
                        font-size: 22px;
                        font-weight: bold;
                        margin-bottom: 20px;
                        color: #0066cc;
                    }
                    .message {
                        margin-bottom: 25px;
                    }
                    .login-details {
                        background-color: #f7f7f7;
                        padding: 20px;
                        border-radius: 4px;
                        margin-bottom: 25px;
                        border-left: 4px solid #0066cc;
                    }
                    .login-details h3 {
                        margin-top: 0;
                        color: #0066cc;
                    }
                    .btn {
                        display: inline-block;
                        background-color: #0066cc;
                        color: #ffffff !important;
                        text-decoration: none;
                        padding: 12px 24px;
                        border-radius: 4px;
                        font-weight: bold;
                        margin: 15px 0;
                    }
                    .note {
                        font-size: 14px;
                        color: #666666;
                        font-style: italic;
                    }
                    .footer {
                        text-align: center;
                        margin-top: 30px;
                        padding-top: 20px;
                        border-top: 1px solid #eeeeee;
                        color: #888888;
                        font-size: 12px;
                    }
                </style>
            </head>
            <body>
                <div class='email-container'>
                    <div class='header'>
                        <img src='{$logoUrl}' alt='{$siteName} Logo' class='logo'>
                    </div>
                    <div class='content'>
                        <div class='greeting'>Welcome, {$firstName}!</div>
                        
                        <div class='message'>
                            <p>You have been given access to your learner portal. This portal allows you to:</p>
                            <ul>
                                <li>View your course progress</li>
                                <li>Communicate with your tutors</li>
                                <li>Submit coursework and required documents</li>
                            </ul>
                        </div>
                        
                        <div class='login-details'>
                            <h3>Your Login Information</h3>
                            <p><strong>Username:</strong> {$email}</p>
                            <p><strong>Temporary Password:</strong> {$password}</p>
                            <a href='https://launch.magn8.co.uk/learner/login.php' class='btn'>Access Learner Portal</a>
                        </div>
                        
                        <p class='note'>Please note: This password is temporary and you will be asked to reset it when you first login. If you forget your login details, please contact a member of staff.</p>
                        
                        <p>If you have any questions or need assistance, don't hesitate to contact us.</p>
                        
                        <p>Kind regards,<br>
                        Team {$siteName}</p>
                    </div>
                    
                    <div class='footer'>
                        <p>&copy; " . date('Y') . " {$siteName}. All rights reserved.</p>
                    </div>
                </div>
            </body>
            </html>
        ";

        // Set plain text alternative
        $mail->AltBody = "Hi {$firstName},

        You have been given access to your learner portal. You can use the learner portal to view your course progress, speak with your tutors, and to submit work and required documents.
            
        Please use the details below to access your account:
            
        Username: {$email}
        Password: {$password}
            
        Please note, this password is temporary and you will be asked to reset it when you first login. In the event you forget your login details, please contact a member of staff.
            
        Kind regards,
        Team {$siteName}";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email sending failed: " . $e->getMessage());
        return false;
    }
}


function sendLearnerDocumentRejectedEmail($firstName, $email, $docType, $reason, $notes)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $emailPassword;
    global $url;

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.office365.com';
        $mail->SMTPAuth = true;
        $mail->Username = $fromEmail;
        $mail->Password = $emailPassword;
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Recipients
        $mail->setFrom($fromEmail, $siteName);
        $mail->addAddress($email);
        $mail->addReplyTo($fromEmail, $siteName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Document Action Required: {$docType}";

        // Logo URL - Update with your actual logo path
        $logoUrl = $imgPrefix . "/logo.png";

        // HTML styled email body
        $mail->Body = "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Document Action Required</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    line-height: 1.6;
                    color: #333333;
                    margin: 0;
                    padding: 0;
                }
                .email-container {
                    max-width: 600px;
                    margin: 0 auto;
                    padding: 20px;
                }
                .header {
                    background-color: #0066cc;
                    padding: 20px;
                    text-align: center;
                }
                .logo {
                    max-width: 180px;
                    height: auto;
                }
                .content {
                    background-color: #ffffff;
                    padding: 30px;
                    border-radius: 4px;
                }
                .greeting {
                    font-size: 22px;
                    font-weight: bold;
                    margin-bottom: 20px;
                    color: #0066cc;
                }
                .message {
                    margin-bottom: 25px;
                }
                .alert-box {
                    background-color: #fff7f7;
                    padding: 20px;
                    border-radius: 4px;
                    margin-bottom: 25px;
                    border-left: 4px solid #cc0000;
                }
                .alert-box h3 {
                    margin-top: 0;
                    color: #cc0000;
                }
                .details-box {
                    background-color: #f7f7f7;
                    padding: 20px;
                    border-radius: 4px;
                    margin-bottom: 25px;
                }
                .details-box h4 {
                    margin-top: 0;
                    color: #333333;
                    border-bottom: 1px solid #dddddd;
                    padding-bottom: 10px;
                }
                .detail-item {
                    margin-bottom: 15px;
                }
                .detail-label {
                    font-weight: bold;
                    display: block;
                    margin-bottom: 5px;
                }
                .detail-value {
                    background-color: #ffffff;
                    padding: 10px;
                    border-radius: 3px;
                    border: 1px solid #eeeeee;
                }
                .btn {
                    display: inline-block;
                    background-color: #0066cc;
                    color: #ffffff !important;
                    text-decoration: none;
                    padding: 12px 24px;
                    border-radius: 4px;
                    font-weight: bold;
                    margin: 15px 0;
                }
                .note {
                    font-size: 14px;
                    color: #666666;
                    font-style: italic;
                }
                .footer {
                    text-align: center;
                    margin-top: 30px;
                    padding-top: 20px;
                    border-top: 1px solid #eeeeee;
                    color: #888888;
                    font-size: 12px;
                }
            </style>
        </head>
        <body>
            <div class='email-container'>
                <div class='header'>
                    <img src='{$logoUrl}' alt='{$siteName} Logo' class='logo'>
                </div>
                <div class='content'>
                    <div class='greeting'>Hello, {$firstName}</div>
                    
                    <div class='alert-box'>
                        <h3>Action Required: Document Submission</h3>
                        <p>Your <strong>{$docType}</strong> document was reviewed and requires your attention.</p>
                    </div>
                    
                    <div class='message'>
                        <p>We've reviewed your document submission and found some issues that need to be addressed. Please review the details below and resubmit an updated version of your document.</p>
                    </div>
                    
                    <div class='details-box'>
                        <h4>Review Details</h4>
                        
                        <div class='detail-item'>
                            <span class='detail-label'>Document Type:</span>
                            <div class='detail-value'>{$docType}</div>
                        </div>
                        
                        <div class='detail-item'>
                            <span class='detail-label'>Reason for Rejection:</span>
                            <div class='detail-value'>{$reason}</div>
                        </div>
                        
                        <div class='detail-item'>
                            <span class='detail-label'>Additional Notes:</span>
                            <div class='detail-value'>{$notes}</div>
                        </div>
                    </div>
                    
                    <p>To resubmit your document, please access your learner portal using the button below:</p>
                    
                    <div style='text-align: center;'>
                        <a href='https://launch.magn8.co.uk/learner/login.php' class='btn' style='color: white;'>Access Learner Portal</a>
                    </div>
                    
                    <p class='note'>If you have any questions about this request or need assistance with your submission, please contact a member of our team.</p>
                    
                    <p>Kind regards,<br>
                    Team {$siteName}</p>
                </div>
                
                <div class='footer'>
                    <p>&copy; " . date('Y') . " {$siteName}. All rights reserved.</p>
                
                </div>
            </div>
        </body>
        </html>
        ";

        // Set plain text alternative
        $mail->AltBody = "Hi {$firstName},

            Action Required: Your {$docType} document was rejected.

            Reason for Rejection: {$reason}

            Additional Notes: {$notes}

            You can reupload your document and view your past submissions by visiting your Learner Portal.

            Kind regards,
            Team {$siteName}";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email sending failed: " . $e->getMessage());
        return false;
    }
}



function logToLukesLog2(...$values)
{
    //define the path to the log file in the root directory
    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/email_log.log';

    //open the file for appending. If it doesn't exist, it will be created.
    $fileHandle = fopen($logFile, 'a');

    if ($fileHandle) {
        //loop through each variable and write to the log file
        foreach ($values as $value) {
            //convert the variable to a readable string (for arrays/objects)
            $output = print_r($value, true);
            //write the output to the file, followed by a newline for separation
            fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
        }

        //close the file after writing
        fclose($fileHandle);
    } else {
        //if the file can't be opened, log an error to the default error log
        error_log("Failed to open lukeTesting.log for writing.");
    }
}



// Added neccesary email functions from aspire to work with the employers section of launch. These functions will have to be restyled to work with launch. 


function sendEoiEmailNew($learner)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $emailPassword;
    global $phoneNumber;
    global $url;
    global $scdb;
    $mail = new PHPMailer(true);
    try {
        logToLukesLog2("Email sent to: " . $fromEmail);
        logToLukesLog2("Email sent from: " . $siteName);
        logToLukesLog2("Email sent to: " . $learner);

        $learnerDetails = $scdb->get_row("SELECT firstName, emailAddress, tel FROM leads WHERE ID = " . $learner . ";");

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
        $mail->addAddress($learnerDetails->emailAddress);     // Add a recipient
        // Name is optional
        $mail->addReplyTo($fromEmail, $siteName);

        $mail->CharSet = 'UTF-8';

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Application Received";
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>
        <p>Hi " . $learnerDetails->firstName . ",</p>
        <p>Thank you for expressing your interest in a course with UK Skills Academy.</p>
        <p>A member of our team will be in touch within 48 hours to provide more information and support your next steps. If you need anything in the meantime, please do not hesitate to call us on <strong>0345 017 9613</strong> — we're always happy to help! </p>
        <br><br>
        
        Thanks ,<br><br>Team UKSA</p><br><br>";

        $mail->send();
    } catch (Exception $e) {
        // var_dump($e);
    }

    $eoiMessage = "Thank you for expressing your interest in a course with UK Skills Academy. A member of our team will be in touch within 48 hours to provide more information and support your next steps. If you need anything in the meantime, please call us on 0345 017 9613 — we're always happy to help! Team UKSA";

    $config = ClickSend\Configuration::getDefaultConfiguration()
        ->setUsername(clicksend_username())
        ->setPassword(clicksend_password());

    $apiInstance = new ClickSend\Api\SMSApi(new GuzzleHttp\Client(), $config);
    $msg = new \ClickSend\Model\SmsMessage();
    $msg->setBody($eoiMessage);
    $msg->setTo($learnerDetails->tel);
    $msg->setFrom("Uk Skills Academy");
    $msg->setSource("sdk");

    // \ClickSend\Model\SmsMessageCollection | SmsMessageCollection model
    $sms_messages = new \ClickSend\Model\SmsMessageCollection();
    $sms_messages->setMessages([$msg]);
    $result = $apiInstance->smsSendPost($sms_messages);
}
function sendApplicationEmail($learnerID, $secureLink, $companyName)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;
    global $scdb;

    // Get learner details
    $learner = $scdb->get_row("SELECT * FROM leads WHERE ID = " . $learnerID);
    if (!$learner) {
        return false;
    }

    // Create the application form URL
    $applicationLink = "https://launch.magn8.co.uk/form/index.php?id=" . $secureLink;

    // Colors matching the form design
    $primaryColor = "#dc2626"; // Red to match header
    $gradientStart = "#dc2626"; // Red
    $gradientEnd = "#991b1b"; // Darker red
    $textColor = "#1a202c"; // Dark text
    $backgroundColor = "#f8fafc"; // Light background
    $buttonColor = "#dc2626"; // Red button
    $buttonHoverColor = "#991b1b"; // Darker red for hover effect
    $cardBackground = "#ffffff"; // White cards
    $borderColor = "#e2e8f0"; // Light border

    // Simple HTML email template with new wording
    $emailHtml = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>You\'ve Been Invited to Begin Your Apprenticeship Application</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f8f9fa; color: #333; line-height: 1.6;">
    <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <table role="presentation" width="600" border="0" cellspacing="0" cellpadding="0" style="background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 600px;">
                    
                    <!-- Logo section -->
                    <tr>
                        <td style="text-align: center; padding: 2rem 2rem 1rem 2rem;">
                            <img src="https://launch.magn8.co.uk/assets/images/launch-logo.png" alt="Launch Training Solutions" style="height: 60px; width: auto;">
                        </td>
                    </tr>
                    
                    <!-- Main Content -->
                    <tr>
                        <td style="padding: 2rem;">
                            <p style="margin: 0 0 1.5rem 0; font-size: 1rem;">Dear ' . htmlspecialchars($learner->firstName) . ',</p>
                            
                            <p style="margin: 0 0 1.5rem 0; font-size: 1rem;">Great news! ' . htmlspecialchars($companyName) . ' has added you to their apprenticeship programme and we\'re excited to welcome you to Magn8, our online learning and communication platform.</p>
                            
                            <p style="margin: 0 0 1rem 0; font-size: 1rem;">To begin your journey, please complete the following steps:</p>
                            
                            <ol style="margin: 0 0 2rem 0; padding-left: 1.5rem; font-size: 1rem;">
                                <li style="margin-bottom: 0.5rem;">Click the link below to access your application form:<br>
                                    👉 <a href="' . $applicationLink . '" target="_blank" style="color: #dc2626; text-decoration: none; font-weight: 600;">Complete My Application</a>
                                </li>
                                <li style="margin-bottom: 0.5rem;">Upload your identification documents</li>
                                <li style="margin-bottom: 0;">Submit your details so we can begin your onboarding</li>
                            </ol>
                            
                            <p style="margin: 0 0 1.5rem 0; font-size: 1rem;">Once this is completed, our Learner Engagement Coordinator will be in touch to schedule your engagement and onboarding meeting.</p>
                            
                            <p style="margin: 0 0 2rem 0; font-size: 1rem;">This is the first step in your exciting apprenticeship journey — we\'re here to support you every step of the way.</p>
                            
                            <p style="margin: 0 0 2rem 0; font-size: 1rem;"><strong>Need help?</strong> Contact Magn8 (Compliance and Data Manager) <a href="mailto:d@magn8.co.uk" style="color: #dc2626; text-decoration: none;">d@magn8.co.uk</a></p>
                            
                            <p style="margin: 0 0 0.5rem 0; font-size: 1rem;">Warm regards,</p>
                            <p style="margin: 0 0 0.25rem 0; font-size: 1rem; font-weight: 600;">Jon Doe</p>
                            <p style="margin: 0 0 0.25rem 0; font-size: 0.9rem;">Training and Delivery Manager (Operations Lead)</p>
                            <p style="margin: 0; font-size: 0.9rem;">Launch Training Solutions (UK) Ltd</p>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="padding: 1.5rem 2rem; background-color: #f8f9fa; border-top: 1px solid #e9ecef;">
                            <p style="margin: 0 0 0.5rem 0; font-size: 0.875rem; color: #6c757d; text-align: center;">
                                <strong>Launch Training Solutions (UK) Ltd</strong>
                            </p>
                            <p style="margin: 0; font-size: 0.75rem; color: #6c757d; text-align: center; line-height: 1.4;">
                                This email contains confidential information intended only for ' . htmlspecialchars($learner->firstName) . ' ' . htmlspecialchars($learner->lastName) . '.<br>
                                If you received this email in error, please delete it immediately and contact us.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';

    // Plain text version
    $textVersion = "Dear " . $learner->firstName . ",\n\n" .
        "Great news! " . $companyName . " has added you to their apprenticeship programme and we're excited to welcome you to Magn8, our online learning and communication platform.\n\n" .
        "To begin your journey, please complete the following steps:\n\n" .
        "1. Click the link below to access your application form:\n" .
        "   Complete My Application: " . $applicationLink . "\n" .
        "2. Upload your identification documents\n" .
        "3. Submit your details so we can begin your onboarding\n\n" .
        "Once this is completed, our Learner Engagement Coordinator will be in touch to schedule your engagement and onboarding meeting.\n\n" .
        "This is the first step in your exciting apprenticeship journey — we're here to support you every step of the way.\n\n" .
        "Need help? Contact Magn8 (Compliance and Data Manager) d@magn8.co.uk\n\n" .
        "Warm regards,\n" .
        "Jon Doe\n" .
        "Training and Delivery Manager (Operations Lead)\n" .
        "Launch Training Solutions (UK) Ltd";

    // Send email using PHPMailer
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->CharSet = "UTF-8";
        $mail->Host = 'smtp.office365.com';
        $mail->SMTPAuth = true;
        $mail->Username = $fromEmail;
        $mail->Password = $emailPassword;
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Recipients
        $mail->setFrom($fromEmail, 'Launch Training Solutions');
        $mail->addAddress($learner->emailAddress, $learner->firstName . ' ' . $learner->lastName);
        $mail->addReplyTo($fromEmail, 'Launch Training Solutions');

        // Content
        $mail->isHTML(true);
        $mail->Subject = "You've Been Invited to Begin Your Apprenticeship Application";
        $mail->Body = $emailHtml;
        $mail->AltBody = $textVersion;

        $mail->send();

        // Log the email send
        $scdb->insert(
            'email_send',
            [
                'leadID' => $learnerID,
                'emailID' => 0, // Custom email, no template ID
                'agentID' => 0  // System generated
            ]
        );

        // Add to learner history
        $scdb->insert(
            'learner_history',
            [
                'leadID' => $learnerID,
                'action' => "Apprenticeship application email sent via employer portal.",
                'userID' => 0 // System generated
            ]
        );

        return true;
    } catch (Exception $e) {
        // Log the error for debugging
        error_log("Apprenticeship application email sending failed: " . $e->getMessage());
        return false;
    }
}

function sendOwnerEmail($lid, $ownerName, $ownerEmail, $eid)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;
    global $scdb;
    global $auid;

    // Get time-based salutation
    $hour = date('H');
    if ($hour >= '00' && $hour <= '11') {
        $salutation = "morning";
    } elseif ($hour >= '12' && $hour <= '18') {
        $salutation = "afternoon";
    } else {
        $salutation = "evening";
    }

    // Get learner details
    $learner = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = " . $lid);
    if (!$learner) {
        return "failed - learner not found";
    }

    // Get employer details
    $employer = $scdb->get_row("SELECT companyName FROM employers WHERE ID = " . $eid);
    if (!$employer) {
        return "failed - employer not found";
    }

    $learnerName = $learner->firstName . " " . $learner->lastName;
    $employerName = $employer->companyName;

    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.office365.com';
        $mail->SMTPAuth = true;
        $mail->Username = $fromEmail;
        $mail->Password = $emailPassword;
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Recipients
        $mail->setFrom($fromEmail, $siteName);
        $mail->addAddress($ownerEmail);
        $mail->addReplyTo($fromEmail, $siteName);

        $mail->addEmbeddedImage('assets/images/' . img_prefix() . '-logo.png', 'clientLogo');

        // Content
        $mail->isHTML(true);
        $mail->Subject = "New Applicant Added - " . $learnerName;
        $mail->Body = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        Good " . $salutation . " " . $ownerName . ",

        <br><br>
        A new applicant ' . $learnerName . ' has been added to the system by ' . $employerName . '

        <br><br>
        To view this please access the employer by clicking here - <a href='https://launch.magn8.co.uk/view-employer.php?eid=" . $eid . "'>View Employer</a>

        <br><br>
        <img src='cid:clientLogo'>";

        $mail->send();

        return "success";
    } catch (Exception $e) {
        return "owner email failed to send";
    }
}

function sendCompletedAppEmail($learnerID)
{
    global $siteName;
    global $fromEmail;
    global $emailPassword;
    global $url;
    global $scdb;

    // Time-based salutation
    $hour = date('H');
    $salutation = ($hour <= 11) ? 'morning' : (($hour <= 18) ? 'afternoon' : 'evening');

    // Learner details
    $learner = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = " . (int)$learnerID);
    if (!$learner) {
        return "failed - learner not found";
    }
    $learnerName = trim($learner->firstName . ' ' . $learner->lastName);

    // Link to learner record (adjust route if needed)
    $baseUrl     = rtrim($url ?: 'https://launch.magn8.co.uk', '/');
    $learnerLink = $baseUrl . '/get-learner.php?id=' . (int)$learnerID;

    $mail = new PHPMailer(true);
    try {
        // SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.office365.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $fromEmail;
        $mail->Password   = $emailPassword;
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom($fromEmail, $siteName);
        $mail->addAddress('');
        $mail->addReplyTo($fromEmail, $siteName);

        // Embed client logo (always)
        $mail->addEmbeddedImage('assets/images/' . img_prefix() . '-logo.png', 'clientLogo');

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Application Form Completed - " . $learnerName;
        $mail->Body = "<span style='font-family: Helvetica, Arial; font-size:14px'>
            Good {$salutation},<br><br>
            {$learnerName} has completed their apprenticeship application form.<br><br>
            To view this new application, please access the Magn8 platform:<br>
            <a href='{$learnerLink}'>View Learner</a><br><br>
            <img src='cid:clientLogo'>
        </span>";

        $mail->send();
        return "success";
    } catch (Exception $e) {
        return "completed application email failed to send";
    }
}

function apprenticeFinishFormEmail($learnerID)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;
    global $scdb;

    // Get learner details
    $learner = $scdb->get_row("SELECT * FROM leads WHERE ID = " . $learnerID);
    if (!$learner) {
        return false;
    }
    
    $hour = date('H');
    if ($hour >= '00' && $hour <= '11') {
        $salutation = "morning";
    } elseif ($hour >= '12' && $hour <= '18') {
        $salutation = "afternoon";
    } else {
        $salutation = "evening";
    }

    // Simple HTML email template
    $emailHTML = 'Good %ampm% %firstname%,
    <br><br>
    Thank you for submitting your apprenticeship application.
    <br><br>
    We are currently reviewing all applications, and yours is now in the process of being assessed by our team. We will be in touch with an update as soon as possible.
    <br><br>
    %logo%';

    $emailHTML = str_replace("%ampm%", $salutation, $emailHTML);
    $emailHTML = str_replace("%firstname%", stripslashes($learner->firstName), $emailHTML);

    $emailHTML = str_replace("%logo%", '<img src="cid:clientLogo">', $emailHTML);

    // Send email using PHPMailer
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->CharSet = "UTF-8";
        $mail->Host = 'smtp.office365.com';
        $mail->SMTPAuth = true;
        $mail->Username = $fromEmail;
        $mail->Password = $emailPassword;
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Recipients
        $mail->setFrom($fromEmail, 'Launch Training Solutions');
        $mail->addAddress($learner->emailAddress, $learner->firstName . ' ' . $learner->lastName);
        $mail->addReplyTo($fromEmail, 'Launch Training Solutions');

        $mail->addEmbeddedImage('../assets/images/' . img_prefix() . '-logo.png', 'clientLogo');

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Welcome to Your Apprenticeship – Next Steps Inside";
        $mail->Body = $emailHTML;
        $mail->AltBody = $textVersion;

        $mail->send();

        // Log the email send
        $scdb->insert(
            'email_send',
            [
                'leadID' => $learnerID,
                'emailID' => 0, // Custom email, no template ID
                'agentID' => 0  // System generated
            ]
        );

        // Add to learner history
        $scdb->insert(
            'learner_history',
            [
                'leadID' => $learnerID,
                'action' => "Welcome email sent after completing apprenticeship application form.",
                'userID' => 0 // System generated
            ]
        );

        return true;
    } catch (Exception $e) {
        // Log the error for debugging
        error_log("Apprentice welcome email sending failed: " . $e->getMessage());
        return false;
    }
}

function newStaffEmail($userID, $plainPassword)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;
    global $scdb;

    // Get staff member details
    $staffMember = $scdb->get_row("SELECT * FROM admin_users WHERE userID = " . $userID);
    if (!$staffMember) {
        return false;
    }

    // Get employer details
    $employer = $scdb->get_row("SELECT * FROM employers WHERE ID = " . $staffMember->employerID);
    if (!$employer) {
        return false;
    }

    // Set up login link
    $loginLink = "https://launch.magn8.co.uk/login.php";

    // Simple HTML email template
    $emailHtml = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>You\'ve Been Added to a Magn8 Employer Account</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f8f9fa; color: #333; line-height: 1.6;">
    <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <table role="presentation" width="600" border="0" cellspacing="0" cellpadding="0" style="background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 600px;">
                    
                    <!-- Logo section -->
                    <tr>
                        <td style="text-align: center; padding: 2rem 2rem 1rem 2rem;">
                            <img src="https://launch.magn8.co.uk/assets/images/launch-logo.png" alt="Launch Training Solutions" style="height: 60px; width: auto;">
                        </td>
                    </tr>
                    
                    <!-- Main Content -->
                    <tr>
                        <td style="padding: 2rem;">
                            <p style="margin: 0 0 1.5rem 0; font-size: 1rem;">Dear ' . htmlspecialchars($staffMember->firstName) . ',</p>
                            
                            <p style="margin: 0 0 1.5rem 0; font-size: 1rem;">You\'ve been added to the Magn8 employer account for <strong>' . htmlspecialchars($employer->companyName) . '</strong> as a supporting staff member for their apprentices.</p>
                            
                            <p style="margin: 0 0 1rem 0; font-size: 1rem;">To access the system, please complete your account setup here:</p>
                            
                            <div style="text-align: center; margin: 1.5rem 0;">
                                <a href="' . $loginLink . '" target="_blank" style="display: inline-block; background: #dc2626; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 1rem;">👉 Set Up My Account</a>
                            </div>
                            
                            <div style="background: #f8fafc; padding: 1.5rem; border-radius: 8px; margin: 1.5rem 0; border-left: 4px solid #dc2626;">
                                <h4 style="margin: 0 0 1rem 0; color: #333; font-size: 1rem;">Your Login Details:</h4>
                                <p style="margin: 0 0 0.5rem 0; font-size: 0.95rem;"><strong>Username:</strong> ' . htmlspecialchars($staffMember->username) . '</p>
                                <p style="margin: 0; font-size: 0.95rem;"><strong>Password:</strong> ' . htmlspecialchars($plainPassword) . '</p>
                                <p style="margin: 0.75rem 0 0 0; font-size: 0.85rem; color: #6b7280; font-style: italic;">Please change your password after your first login for security.</p>
                            </div>
                            
                            <p style="margin: 0 0 1rem 0; font-size: 1rem;">Once set up, you\'ll be able to:</p>
                            
                            <ul style="margin: 0 0 2rem 0; padding-left: 1.5rem; font-size: 1rem;">
                                <li style="margin-bottom: 0.5rem;">View progress and tasks of the apprentices you support</li>
                                <li style="margin-bottom: 0.5rem;">Communicate with Skills Coaches</li>
                                <li style="margin-bottom: 0.5rem;">Stay informed on apprentice development and training plans</li>
                                <li style="margin-bottom: 0;">View our online guide to being a successful workplace mentor for apprentices</li>
                            </ul>
                            
                            <p style="margin: 0 0 2rem 0; font-size: 1rem;">If you\'re mentoring apprentices or involved in their learning, this will help ensure you\'re fully engaged and able to contribute to their success.</p>
                            
                            <p style="margin: 0 0 2rem 0; font-size: 1rem;"><strong>Need help?</strong> Contact Magn8 (Compliance and Data Manager) <a href="mailto:d@magn8.co.uk" style="color: #dc2626; text-decoration: none;">d@magn8.co.uk</a></p>
                            
                            <p style="margin: 0 0 0.5rem 0; font-size: 1rem;">Warm regards,</p>
                            <p style="margin: 0 0 0.25rem 0; font-size: 1rem; font-weight: 600;">Jon Doe</p>
                            <p style="margin: 0 0 0.25rem 0; font-size: 0.9rem;">Training and Delivery Manager (Operations Lead)</p>
                            <p style="margin: 0; font-size: 0.9rem;">Launch Training Solutions (UK) Ltd</p>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="padding: 1.5rem 2rem; background-color: #f8f9fa; border-top: 1px solid #e9ecef;">
                            <p style="margin: 0 0 0.5rem 0; font-size: 0.875rem; color: #6c757d; text-align: center;">
                                <strong>Launch Training Solutions (UK) Ltd</strong>
                            </p>
                            <p style="margin: 0; font-size: 0.75rem; color: #6c757d; text-align: center; line-height: 1.4;"> 
                                This email contains confidential information intended only for ' . htmlspecialchars($staffMember->firstName) . ' ' . htmlspecialchars($staffMember->lastName) . '.<br>
                                If you received this email in error, please delete it immediately and contact us.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';

    // Plain text version
    $textVersion = "Dear " . $staffMember->firstName . ",\n\n" .
        "You've been added to the Magn8 employer account for " . $employer->companyName . " as a supporting staff member for their apprentices.\n\n" .
        "To access the system, please complete your account setup here:\n" .
        "Set Up My Account: " . $loginLink . "\n\n" .
        "Your Login Details:\n" .
        "Username: " . $staffMember->username . "\n" .
        "Password: " . $plainPassword . "\n" .
        "Please change your password after your first login for security.\n\n" .
        "Once set up, you'll be able to:\n\n" .
        "• View progress and tasks of the apprentices you support\n" .
        "• Communicate with Skills Coaches\n" .
        "• Stay informed on apprentice development and training plans\n" .
        "• View our online guide to being a successful workplace mentor for apprentices\n\n" .
        "If you're mentoring apprentices or involved in their learning, this will help ensure you're fully engaged and able to contribute to their success.\n\n" .
        "Need help? Contact Adam Walton (Compliance and Data Manager) d@magn8.co.uk\n\n" .
        "Warm regards,\n" .
        "Jon Doe\n" .
        "Training and Delivery Manager (Operations Lead)\n" .
        "Launch Training Solutions (UK) Ltd";

    // Send email using PHPMailer
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->CharSet = "UTF-8";
        $mail->Host = 'smtp.office365.com';
        $mail->SMTPAuth = true;
        $mail->Username = $fromEmail;
        $mail->Password = $emailPassword;
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Recipients
        $mail->setFrom($fromEmail, 'Launch Training Solutions');
        $mail->addAddress($staffMember->emailAddress, $staffMember->firstName . ' ' . $staffMember->lastName);
        $mail->addReplyTo($fromEmail, 'Launch Training Solutions');

        // Content
        $mail->isHTML(true);
        $mail->Subject = "You've Been Added to a Magn8 Employer Account";
        $mail->Body = $emailHtml;
        $mail->AltBody = $textVersion;

        $mail->send();

        // Log the email send
        $scdb->insert(
            'email_send',
            [
                'leadID' => 0, // No learner ID for staff emails
                'emailID' => 0, // Custom email, no template ID
                'agentID' => 0  // System generated
            ]
        );

        return true;
    } catch (Exception $e) {
        // Log the error for debugging
        error_log("Staff welcome email sending failed: " . $e->getMessage());
        return false;
    }
}

function employerWelcomeEmail($employerID)
{
    global $siteName;
    global $fromEmail;
    global $imgPrefix;
    global $phoneNumber;
    global $emailPassword;
    global $url;
    global $scdb;

    // Get employer details
    $employer = $scdb->get_row("SELECT * FROM employers WHERE ID = " . $employerID);
    if (!$employer) {
        return false;
    }

    // Get main contact details
    $mainContact = $scdb->get_row("SELECT * FROM employer_contacts WHERE contactEmployer = " . $employerID . " ORDER BY ID ASC LIMIT 1");
    if (!$mainContact) {
        return false;
    }

    // Simple HTML email template
    $emailHtml = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Magn8 - Your Employer Dashboard is Now Live</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f8f9fa; color: #333; line-height: 1.6;">
    <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <table role="presentation" width="600" border="0" cellspacing="0" cellpadding="0" style="background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 600px;">
                    
                    <!-- Logo section -->
                    <tr>
                        <td style="text-align: center; padding: 2rem 2rem 1rem 2rem;">
                            <img src="https://launch.magn8.co.uk/assets/images/launch-logo.png" alt="launch Training Solutions" style="height: 60px; width: auto;">
                        </td>
                    </tr>
                    
                    <!-- Main Content -->
                    <tr>
                        <td style="padding: 2rem;">
                            <p style="margin: 0 0 1.5rem 0; font-size: 1rem;">Dear ' . htmlspecialchars($employer->companyName) . ',</p>
                            
                            <p style="margin: 0 0 1.5rem 0; font-size: 1rem;">Thank you for setting up your account on Magn8 — welcome aboard!</p>
                            
                            <p style="margin: 0 0 1rem 0; font-size: 1rem;">You now have access to your employer dashboard, where you can:</p>
                            
                            <ul style="margin: 0 0 2rem 0; padding-left: 1.5rem; font-size: 1rem;">
                                <li style="margin-bottom: 0.5rem;">See training delivery dates to help with your timetabling and organising release time for your apprentice</li>
                                <li style="margin-bottom: 0.5rem;">Track your apprentices\' learning and progress in real time</li>
                                <li style="margin-bottom: 0.5rem;">Review and assign tasks</li>
                                <li style="margin-bottom: 0.5rem;">Submit your Training Needs Analysis and Training Priorities</li>
                                <li style="margin-bottom: 0.5rem;">Upload any due diligence documents and answer our health and safety questions</li>
                                <li style="margin-bottom: 0.5rem;">Add new apprentices to start the onboarding process</li>
                                <li style="margin-bottom: 0;">Invite colleagues who are mentoring or supervising learners</li>
                            </ul>
                            
                            <p style="margin: 0 0 1.5rem 0; font-size: 1rem;">These features are designed to give you full transparency and control, helping us tailor the apprenticeship programme to your organisation\'s needs and ensure the best possible outcomes for your learners.</p>
                            
                            <p style="margin: 0 0 2rem 0; font-size: 1rem;">If you need any help getting started, our team is here to support you.</p>
                            
                            <p style="margin: 0 0 0.5rem 0; font-size: 1rem;">Warm regards,</p>
                            <p style="margin: 0 0 0.25rem 0; font-size: 1rem; font-weight: 600;">Jon Doe</p>
                            <p style="margin: 0 0 0.25rem 0; font-size: 0.9rem;">Training and Delivery Manager (Operations Lead)</p>
                            <p style="margin: 0; font-size: 0.9rem;">Launch Training Solutions (UK) Ltd</p>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="padding: 1.5rem 2rem; background-color: #f8f9fa; border-top: 1px solid #e9ecef;">
                            <p style="margin: 0 0 0.5rem 0; font-size: 0.875rem; color: #6c757d; text-align: center;">
                                <strong>Launch Training Solutions (UK) Ltd</strong>
                            </p>
                            <p style="margin: 0; font-size: 0.75rem; color: #6c757d; text-align: center; line-height: 1.4;">
                                This email contains confidential information intended only for ' . htmlspecialchars($employer->companyName) . '.<br>
                                If you received this email in error, please delete it immediately and contact us.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';

    // Plain text version
    $textVersion = "Dear " . $employer->companyName . ",\n\n" .
        "Thank you for setting up your account on Magn8 — welcome aboard!\n\n" .
        "You now have access to your employer dashboard, where you can:\n\n" .
        "• See training delivery dates to help with your timetabling and organising release time for your apprentice\n" .
        "• Track your apprentices' learning and progress in real time\n" .
        "• Review and assign tasks\n" .
        "• Submit your Training Needs Analysis and Training Priorities\n" .
        "• Upload any due diligence documents and answer our health and safety questions\n" .
        "• Add new apprentices to start the onboarding process\n" .
        "• Invite colleagues who are mentoring or supervising learners\n\n" .
        "These features are designed to give you full transparency and control, helping us tailor the apprenticeship programme to your organisation's needs and ensure the best possible outcomes for your learners.\n\n" .
        "If you need any help getting started, our team is here to support you.\n\n" .
        "Warm regards,\n" .
        "Jon Doe\n" .
        "Training and Delivery Manager (Operations Lead)\n" .
        "Launch Training Solutions (UK) Ltd";

    // Send email using PHPMailer
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->CharSet = "UTF-8";
        $mail->Host = 'smtp.office365.com';
        $mail->SMTPAuth = true;
        $mail->Username = $fromEmail;
        $mail->Password = $emailPassword;
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Recipients
        $mail->setFrom($fromEmail, 'Launch Training Solutions');
        $mail->addAddress($mainContact->contactEmail, $mainContact->contactName);
        $mail->addReplyTo($fromEmail, 'launch Training Solutions');

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Welcome to Magn8 - Your Employer Dashboard is Now Live";
        $mail->Body = $emailHtml;
        $mail->AltBody = $textVersion;

        $mail->send();


        return true;
    } catch (Exception $e) {
        // Log the error for debugging
        error_log("Employer welcome email sending failed: " . $e->getMessage());
        return false;
    }
}