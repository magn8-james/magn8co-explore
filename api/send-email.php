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
        $emCopy = str_replace("%agent_tel%", $staff->wildixTel, $emCopy);
        $smsCopy = str_replace("%agent_tel%", $staff->wildixTel, $smsCopy);
        $emTitle = str_replace("%agent_tel%", $staff->wildixTel, $emTitle);
        $emCopy = str_replace("%agent_clicksend%", $staff->tel, $emCopy);
        $smsCopy = str_replace("%agent_clicksend%", $staff->tel, $smsCopy);
        $emTitle = str_replace("%agent_clicksend%", $staff->tel, $emTitle);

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
        }

        if ($email['format'] == 'S' || $email['format'] == "E&S") {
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
        $emCopy = str_replace("%agent_tel%", $staff->wildixTel, $emCopy);
        $emTitle = str_replace("%agent_tel%", $staff->wildixTel, $emTitle);
        $emCopy = str_replace("%agent_clicksend%", $staff->tel, $emCopy);
        $emTitle = str_replace("%agent_clicksend%", $staff->tel, $emTitle);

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
function sendReferralEmail($lid, $code)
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
        <h2>" . $code . "</h2>
        <h3>What happens next?</h3>
        <p>It would be apprieciated if you could forward this email to your friends and family. They will need to complete their application form by clicking the link below and providing your referral code. Our team will contact you as soon as the referral has been recieved to confirm the referral.</p>
        <p><a href='" . $url . "/referral'>Apply Now</a></p>

        <br><br>
        Kind regards,<br><br>Team " . $siteName . "<br><br>";

        $mail->send();
        return "success";
    } catch (Exception $e) {
        var_dump($e);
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

function sendEsignConfirmationEmail($lid)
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
