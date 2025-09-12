<?php
define('PATH', dirname(__FILE__, 2));
include PATH . "/load_api.php";


// Include PHPMailer for email
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include ClickSend for SMS
use ClickSend\Api\SMSApi;
use ClickSend\Model\SmsMessage;
use ClickSend\Model\SmsMessageCollection;
use GuzzleHttp\Client;

$siteName = site_name();
$fromEmail = from_email();
$imgPrefix = img_prefix();
$phoneNumber = phone_number();
$emailPassword = email_password();
$url = site_url();





// Fetch up to 300 emails from the queue where emailStatus = 'In Queue'
$emailsToSend = $scdb->get_results("
    SELECT * FROM marketing_emails_queue 
    WHERE emailStatus = 'In Queue' 
    ORDER BY ID ASC 
    LIMIT 300
");

if ($emailsToSend) {
    foreach ($emailsToSend as $emailQueueEntry) {

        // Fetch the marketing email record
        $marketingEmailRecord = $scdb->get_row("SELECT * FROM marketing_emails WHERE ID = '" . $emailQueueEntry->emailID . "'");
        $leadID = $emailQueueEntry->leadID;
        $emailID = $emailQueueEntry->emailID;
        $queueID = $emailQueueEntry->ID;
        $groupID = $emailQueueEntry->emailGroupID; // Group ID from queue

        // Fetch the lead information
        $lead = $scdb->get_row("SELECT emailAddress, firstName, lastName, tel FROM leads WHERE ID = '" . $leadID . "'");

        if ($lead) {
            $toEmail = $lead->emailAddress;
            $learnerFirstName = $lead->firstName;
            $learnerLastName = $lead->lastName;
            $learnerPhone = $lead->tel;

            // Choose email subject A or B based on percentages
            $emailSubject = selectContentBasedOnPercentage(
                $marketingEmailRecord->subjectA,
                $marketingEmailRecord->subjectB,
                $marketingEmailRecord->subjectAPercentage,
                $marketingEmailRecord->subjectBPercentage
            );
            $subjectSelected = $emailSubject === $marketingEmailRecord->subjectA ? 'A' : 'B'; // Track which subject was sent

            // Choose email body A or B based on percentages
            $emailBody = selectContentBasedOnPercentage(
                $marketingEmailRecord->emailContentA,
                $marketingEmailRecord->emailContentB,
                $marketingEmailRecord->emailContentAPercentage,
                $marketingEmailRecord->emailContentBPercentage
            );
            $bodySelected = $emailBody === $marketingEmailRecord->emailContentA ? 'A' : 'B'; // Track which body was sent

            // Include tracking pixel in email body (also pass the subject and body version)
            $trackingPixelURL = "http://netcom.magn8.co.uk/email-tracking.php?emailID=$emailID&leadID=$leadID&groupID=$groupID&subject=$subjectSelected&body=$bodySelected";
            $emailBody .= '<img src="' . $trackingPixelURL . '" width="1" height="1" alt="" />';

            // Determine if we need to send an SMS as well (format is E&S)
            $smsSent = 'N'; // Default to no SMS sent
            $smsSelected = '';
            if ($marketingEmailRecord->format == 'E&S') {
                $smsBody = selectContentBasedOnPercentage(
                    $marketingEmailRecord->smsContentA,
                    $marketingEmailRecord->smsContentB,
                    $marketingEmailRecord->smsContentAPercentage,
                    $marketingEmailRecord->smsContentBPercentage
                );
                $smsSelected = $smsBody === $marketingEmailRecord->smsContentA ? 'A' : 'B'; //Track which SMS was sent
                sendSMS($learnerPhone, $smsBody);
                $smsSent = 'Y'; // Mark SMS as sent
            }

            // Send the email
            sendBulkEmail($toEmail, $emailSubject, $emailBody);

            // Update the emailStatus to 'Sent' in the queue
            $scdb->query("UPDATE marketing_emails_queue SET emailStatus = 'Sent' WHERE ID = $queueID");

            $scdb->insert('marketing_emails_tracker', [
                'emailID'    => $emailID,
                'leadID'     => $leadID,
                'groupID'    => $groupID,
                'subject'    => $subjectSelected,
                'body'       => $bodySelected,
                'sms'        => $smsSelected
            ]);
        } else {
            // Handle the case where no lead is found
            continue;
        }
    }
}

/**
 * Helper function to select content based on percentage
 */
function selectContentBasedOnPercentage($contentA, $contentB, $percentageA, $percentageB)
{
    $random = rand(1, 100); //generate a random number between 1 and 100

    if ($random <= $percentageA) {
        return $contentA;
    } else {
        return $contentB;
    }
}

/**
 * Function to send an email
 */
function sendEmail($toEmail, $subject, $body)
{
    global $fromEmail, $emailPassword, $siteName;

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
        $mail->addAddress($toEmail);
        $mail->addReplyTo($fromEmail, $siteName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        // Send the email
        $mail->send();
    } catch (Exception $e) {
        // Handle email sending failure
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

/**
 * Function to send an SMS using ClickSend
 */
function sendSMS($phoneNumber, $smsBody)
{
    $config = ClickSend\Configuration::getDefaultConfiguration()
        ->setUsername("info@netcomtraining.co.uk")
        ->setPassword("70795400-A4AB-D4AE-7308-A64E2204425E");

    $apiInstance = new SMSApi(new Client(), $config);
    $msg = new SmsMessage();
    $msg->setBody($smsBody);
    $msg->setTo($phoneNumber);
    $msg->setFrom("Netcom");
    $msg->setSource("sdk");

    $smsMessages = new SmsMessageCollection();
    $smsMessages->setMessages([$msg]);

    try {
        $apiInstance->smsSendPost($smsMessages);
    } catch (Exception $e) {
        echo 'Exception when sending SMS: ', $e->getMessage(), PHP_EOL;
    }
}
