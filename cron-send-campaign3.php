<?php
include "load.php";
require("sendgrid-php/sendgrid-php.php");
require_once '/home/magn8test/config.php';


// BATCH_SIZE: Set to 50 records per batch
// - Processing too many records at once can:
//   1. Overwhelm the email/SMS APIs
//   2. Consume too much memory
//   3. Risk timeouts on slower servers
// - 50 is a balanced number that:
//   * Allows good throughput
//   * Keeps memory usage reasonable
//   * Gives APIs time to recover between batches

// MAX_EXECUTION_TIME: Set to 900 seconds (15 minutes)
// - PHP's default max execution time is usually 30 seconds
// - 15 minutes allows for:
//   1. Processing multiple batches
//   2. Handling API delays
//   3. Network latency
//   4. Database operations
// - If script needs longer, consider using a cron job manager

// SLEEP_BETWEEN_BATCHES: Set to 2 seconds
// - Prevents overwhelming external APIs
// - Allows server resources to recover
// - Reduces risk of rate limiting
// - Can be adjusted based on API provider requirements

define('BATCH_SIZE', 50); //process 50 records at a time
define('MAX_EXECUTION_TIME', 900); //15 minutes
define('SLEEP_BETWEEN_BATCHES', 2); //2 second pause between batches

//set execution time limit
set_time_limit(MAX_EXECUTION_TIME);

//initialize counters for reporting
$stats = [
    'total_processed' => 0,
    'emails_sent' => 0,
    'sms_sent' => 0,
    'failures' => 0,
    'start_time' => microtime(true)
];



// Helper Functions
function logToLukesLog(...$values)
{
    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/send-campaign-log.log';
    $fileHandle = fopen($logFile, 'a');

    if ($fileHandle) {
        foreach ($values as $value) {
            $output = print_r($value, true);
            fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
        }
        fclose($fileHandle);
    } else {
        error_log("Failed to open send-campaign-log.log for writing.");
    }
}

function processEmailPlaceholders($message, $emailHtml, $firstName, $lastName)
{
    //first decode any HTML entities in the template
    $emailHtml = html_entity_decode($emailHtml, ENT_QUOTES | ENT_HTML5, 'UTF-8');

    $fullName = trim($firstName . ' ' . $lastName);
    $hour = date('H');
    $ampm = ($hour < 12) ? 'morning' : 'evening';

    $placeholders = [
        '%firstname%' => htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8'),
        '%lastname%'  => htmlspecialchars($lastName, ENT_QUOTES, 'UTF-8'),
        '%fullname%'  => htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'),
        '%ampm%'      => $ampm
    ];

    return str_replace(array_keys($placeholders), array_values($placeholders), $emailHtml);
}


function handleRateLimit($response)
{
    if ($response->statusCode() === 429) {  // Too Many Requests
        $headers = $response->headers();
        $retryAfter = 30;  // Default to 30 seconds

        // Check if Sendgrid provided a retry-after header
        foreach ($headers as $header) {
            if (strpos(strtolower($header), 'retry-after:') === 0) {
                $retryAfter = intval(trim(str_replace('retry-after:', '', strtolower($header))));
                break;
            }
        }

        logToLukesLog("Rate limit hit, waiting {$retryAfter} seconds before retry");
        sleep($retryAfter);
        return true;  // Signal that we should retry
    }
    return false;  // No retry needed
}



function sendSMS($phoneNumber, $message)
{
    try {
        $username = "info@netcomtraining.co.uk";
        $password = "70795400-A4AB-D4AE-7308-A64E2204425E";

        $phoneNumber = formatPhoneNumber($phoneNumber);

        $data = array(
            "messages" => array(
                array(
                    "source" => "php",
                    "from" => "Netcom",
                    "body" => $message,
                    "to" => $phoneNumber
                )
            )
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://rest.clicksend.com/v3/sms/send");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Authorization: Basic ' . base64_encode($username . ":" . $password)
        ));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 200 && $httpCode < 300) {
            return true;
        }
        error_log("SMS Send Error: HTTP Code " . $httpCode . " Response: " . $response);
        return false;
    } catch (Exception $e) {
        error_log("SMS Send Error: " . $e->getMessage());
        return false;
    }
}

function formatPhoneNumber($phone)
{
    $phone = preg_replace('/[^0-9]/', '', $phone);

    if (strlen($phone) == 11 && substr($phone, 0, 1) == '0') {
        $phone = '+44' . substr($phone, 1);
    } elseif (substr($phone, 0, 1) != '+') {
        $phone = '+' . $phone;
    }

    return $phone;
}

function sendEmail($toEmail, $subject, $body, $groupID, $senderEmail)
{
    logToLukesLog("=== Starting Email Send Process (SendGrid Version) ===");
    logToLukesLog("Request Details:", [
        'Group ID' => $groupID,
        'To Email' => $toEmail,
        'From Email' => $senderEmail,
        'Subject' => $subject,
        'Body Length' => strlen($body) . " characters"
    ]);

    try {
        //create new SendGrid email object
        $email = new \SendGrid\Mail\Mail();

        //set the from address
        $email->setFrom($senderEmail, "NETCOM");

        //set reply-to address
        $email->setReplyTo($senderEmail, "NETCOM");

        //set subject
        $email->setSubject($subject);

        //add recipient
        $email->addTo($toEmail);

        //decode any HTML entities in the body and clean up UTF-8 BOM
        $body = html_entity_decode($body, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $body = preg_replace('/\x{EF}\x{BB}\x{BF}/', '', $body);
        $body = preg_replace_callback('/&[a-zA-Z]+;/', function ($matches) {
            return html_entity_decode($matches[0], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }, $body);

        //add content
        $email->addContent("text/html", $body);

        //add custom tracking headers
        $email->addCustomArg("campaign_id", $groupID);
        $email->addCustomArg("x_job", $groupID);

        //add categories for better organization in SendGrid dashboard
        $email->addCategory("campaign_" . $groupID);
        $email->addCategory("marketing_emails");
        $email->addCategory("netcom_communications");

        //enable all tracking options
        $trackingSettings = new \SendGrid\Mail\TrackingSettings();

        //click tracking
        $clickTracking = new \SendGrid\Mail\ClickTracking();
        $clickTracking->setEnable(true);
        $clickTracking->setEnableText(true);
        $trackingSettings->setClickTracking($clickTracking);

        //open tracking
        $openTracking = new \SendGrid\Mail\OpenTracking();
        $openTracking->setEnable(true);
        $trackingSettings->setOpenTracking($openTracking);

        //subscription tracking
        $subscriptionTracking = new \SendGrid\Mail\SubscriptionTracking();
        $subscriptionTracking->setEnable(true);
        //et custom subscription text
        $subscriptionTracking->setText("If you would like to unsubscribe and stop receiving these emails click here: %%unsubscribe%%");
        $subscriptionTracking->setHtml("<p>If you would like to unsubscribe and stop receiving these emails <a href='%%unsubscribe%%'>click here</a></p>");
        $trackingSettings->setSubscriptionTracking($subscriptionTracking);

        //google Analytics tracking
        $ganalytics = new \SendGrid\Mail\Ganalytics();
        $ganalytics->setEnable(true);
        $ganalytics->setCampaignSource("email");
        $ganalytics->setCampaignMedium("email");
        $ganalytics->setCampaignName("campaign_" . $groupID);
        $ganalytics->setCampaignTerm("marketing");
        $ganalytics->setCampaignContent($subject);
        $trackingSettings->setGanalytics($ganalytics);

        //apply all tracking settings
        $email->setTrackingSettings($trackingSettings);

        //create SendGrid instance and send
        $sendgrid = new \SendGrid(SENDGRID_API_KEY);
        $response = $sendgrid->send($email);

        if (handleRateLimit($response)) {
            // Retry the send once
            $response = $sendgrid->send($email);
        }

        //check response
        if ($response->statusCode() >= 200 && $response->statusCode() < 300) {
            //extract message ID from headers
            $headers = $response->headers();
            $messageId = null;

            foreach ($headers as $header) {
                if (strpos($header, 'X-Message-Id:') === 0) {
                    $messageId = trim(str_replace('X-Message-Id:', '', $header));
                    break;
                }
            }

            logToLukesLog("SendGrid Success Details:", [
                'Status Code' => $response->statusCode(),
                'Message ID' => $messageId ?: 'Not provided',
                'Headers' => $headers,
                'Response Body' => $response->body()
            ]);

            return $messageId ?: true;
        } else {
            logToLukesLog("SendGrid Error Details:", [
                'Status Code' => $response->statusCode(),
                'Response Headers' => $response->headers(),
                'Response Body' => $response->body(),
                'Error Details' => json_decode($response->body(), true) ?: 'No detailed error information'
            ]);
            return false;
        }
    } catch (Exception $e) {
        logToLukesLog("SendGrid Exception Details:", [
            'Error Message' => $e->getMessage(),
            'Error Code' => $e->getCode(),
            'File' => $e->getFile(),
            'Line' => $e->getLine(),
            'Trace' => $e->getTraceAsString()
        ]);
        error_log("SendGrid Error: " . $e->getMessage());
        return false;
    }
}

function processQueueBatch($offset = 0)
{
    global $scdb, $stats;

    $queuedMessages = $scdb->get_results(
        "
        SELECT mq.*, 
               me.format, 
               me.subject, 
               me.smsContent,
               me.ID as campaignID,
               et.htmlContent as emailBody,
               mq.emailAddress as senderEmail,
               mq.isCSV,
               mq.csvUserDetailsID
        FROM marketing_emails_queue mq
        JOIN marketing_emails me ON mq.campaignID = me.ID
        LEFT JOIN emailTemplates et ON me.emailContentID = et.ID
        WHERE mq.emailStatus = 'In Queue'
        AND mq.scheduleTime <= UNIX_TIMESTAMP()  
        ORDER BY mq.ID ASC
        LIMIT {$offset}, " . BATCH_SIZE
    );

    if (!$queuedMessages) {
        return false;
    }

    //pre-fetch all CSV contacts in one query if needed
    $csvContactIds = array_filter(array_map(function ($msg) {
        return $msg->isCSV == 1 ? $msg->csvUserDetailsID : null;
    }, $queuedMessages));

    $csvContacts = [];
    if (!empty($csvContactIds)) {
        $csvContactsResult = $scdb->get_results("
            SELECT ID, email, firstName, lastName, phone 
            FROM marketing_csv_user_details 
            WHERE ID IN (" . implode(',', $csvContactIds) . ")
        ");
        foreach ($csvContactsResult as $contact) {
            $csvContacts[$contact->ID] = $contact;
        }
    }

    //pre-fetch all leads in one query
    $leadIds = array_filter(array_map(function ($msg) {
        return $msg->isCSV != 1 ? $msg->leadID : null;
    }, $queuedMessages));

    $leads = [];
    if (!empty($leadIds)) {
        $leadsResult = $scdb->get_results("
            SELECT ID, emailAddress, firstName, lastName, tel 
            FROM leads 
            WHERE ID IN (" . implode(',', $leadIds) . ")
        ");
        foreach ($leadsResult as $lead) {
            $leads[$lead->ID] = $lead;
        }
    }

    //batch update preparation
    $batchUpdates = [];

    foreach ($queuedMessages as $message) {
        $stats['total_processed']++;

        //get contact details
        if ($message->isCSV == 1) {
            $contact = $csvContacts[$message->csvUserDetailsID] ?? null;
            if (!$contact) {
                $batchUpdates[] = [
                    'id' => $message->ID,
                    'status' => 'Contact Not Found',
                    'emailStatus' => 'Failed'
                ];
                $stats['failures']++;
                continue;
            }
            $recipientEmail = $contact->email;
            $firstName = $contact->firstName;
            $lastName = $contact->lastName;
            $phoneNumber = $contact->phone;
        } else {
            $lead = $leads[$message->leadID] ?? null;
            if (!$lead) {
                $batchUpdates[] = [
                    'id' => $message->ID,
                    'status' => 'Lead Not Found',
                    'emailStatus' => 'Failed'
                ];
                $stats['failures']++;
                continue;
            }
            $recipientEmail = $lead->emailAddress;
            $firstName = $lead->firstName;
            $lastName = $lead->lastName;
            $phoneNumber = $lead->tel;
        }

        $emailSent = false;
        $smsSent = false;
        $messageId = '';

        //process email if needed
        if ($message->format == 'E' || $message->format == 'E&S') {
            $processedEmailBody = processEmailPlaceholders(
                $message,
                $message->emailBody,
                $firstName,
                $lastName
            );

            $sendResult = sendEmail(
                $recipientEmail,
                $message->subject,
                $processedEmailBody,
                $message->emailGroupID,
                $message->senderEmail
            );

            // Check if send was successful
            if ($sendResult === true || (is_string($sendResult) && !empty($sendResult))) {
                $emailSent = true;
                $messageId = is_string($sendResult) ? $sendResult : '';
                $stats['emails_sent']++;
            } else {
                $emailSent = false;
                $stats['failures']++;
            }
        }

        //prepare status update
        $status = determineStatus($message->format, $emailSent);
        $batchUpdates[] = [
            'id' => $message->ID,
            'status' => $status['status'],
            'emailStatus' => $status['emailStatus'],  //now using the status from determineStatus
            'smtpMessageID' => $messageId
        ];
    }

    // Perform batch updates
    if (!empty($batchUpdates)) {
        performBatchUpdate($batchUpdates);
    }

    return true;
}

function determineStatus($format, $emailSent)
{
    switch ($format) {
        case 'E':
        case 'E&S':
            $status = $emailSent ? 'Email Sent Successfully' : 'Email Failed';
            return [
                'status' => $status,
                'emailStatus' => $emailSent ? 'Sent' : 'Failed'
            ];
        default:
            return [
                'status' => 'Processing Failed - Invalid Format',
                'emailStatus' => 'Failed'
            ];
    }
}

function performBatchUpdate($updates)
{
    global $scdb;

    foreach ($updates as $update) {
        $id = intval($update['id']);
        $status = $scdb->escape($update['status']);
        $emailStatus = $scdb->escape($update['emailStatus']);
        $smtpMessageID = $scdb->escape($update['smtpMessageID']);

        $query = "
            UPDATE marketing_emails_queue 
            SET status = '{$status}',
                emailStatus = '{$emailStatus}',
                smtpMessageID = '{$smtpMessageID}'
            WHERE ID = {$id}
        ";

        $scdb->query($query);
    }
}

// Main execution loop
$offset = 0;
while (processQueueBatch($offset)) {
    $offset += BATCH_SIZE;

    // Add a small delay between batches to prevent overwhelming the APIs
    sleep(SLEEP_BETWEEN_BATCHES);

    // Log progress
    logToLukesLog("Batch processed. Current stats:", [
        'Processed' => $stats['total_processed'],
        'Emails sent' => $stats['emails_sent'],
        'SMS sent' => $stats['sms_sent'],
        'Failures' => $stats['failures'],
        'Execution time' => round(microtime(true) - $stats['start_time'], 2) . 's'
    ]);
}

// Log final results
logToLukesLog("Campaign processing completed.", $stats);






// function sendEmail($toEmail, $subject, $body, $groupID, $senderEmail)
// {
//     logToLukesLog("=== Starting Email Send Process (API Version) ===");
//     logToLukesLog("Group ID (campaign in our system): " . $groupID);
//     logToLukesLog("To Email: " . $toEmail);
//     logToLukesLog("Sender Email: " . $senderEmail);

//     $apiKey = 'de0b4da9e63e3c5a2e9f2a4237859a5a7631ace3';
//     $apiUrl = 'https://api.smtp.com/v4/messages';

//     //decode any HTML entities in the body
//     $body = html_entity_decode($body, ENT_QUOTES | ENT_HTML5, 'UTF-8');
//     $body = preg_replace('/\x{EF}\x{BB}\x{BF}/', '', $body);
//     $body = preg_replace_callback('/&[a-zA-Z]+;/', function ($matches) {
//         return html_entity_decode($matches[0], ENT_QUOTES | ENT_HTML5, 'UTF-8');
//     }, $body);

//     $trackingHeaders = [
//         'X-SMTPCOM-TRACK' => 'TRUE',
//         'X-SMTPCOM-TRACK-CLICKS' => 'TRUE',
//         'X-SMTPCOM-TRACK-OPENS' => 'TRUE',
//         'X-Mailer-Sid' => $groupID,
//         'X-Job' => $groupID,
//         'X-Smtpcom-CPID' => $groupID,
//         'X-SMTPCOM-API' => $apiKey
//     ];

//     $payload = [
//         "channel" => "magn8_marketing_test",
//         "recipients" => [
//             "to" => [
//                 [
//                     "name" => "",
//                     "address" => $toEmail
//                 ]
//             ]
//         ],
//         "originator" => [
//             "from" => [
//                 "name" => "NETCOM",
//                 "address" => $senderEmail
//             ],
//             "reply_to" => [
//                 "name" => "NETCOM",
//                 "address" => $senderEmail
//             ]
//         ],
//         "custom_headers" => $trackingHeaders,
//         "subject" => $subject,
//         "body" => [
//             "parts" => [
//                 [
//                     "type" => "text/html",
//                     "charset" => "UTF-8",
//                     "content" => $body
//                 ]
//             ]
//         ]
//     ];

//     $ch = curl_init();
//     curl_setopt($ch, CURLOPT_URL, $apiUrl);
//     curl_setopt($ch, CURLOPT_POST, true);
//     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//     curl_setopt($ch, CURLOPT_ENCODING, '');
//     $headers = [
//         'Content-Type: application/json',
//         'Authorization: Basic ' . base64_encode('api:' . $apiKey)
//     ];
//     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

//     $response = curl_exec($ch);
//     $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
//     $curlErr = curl_error($ch);
//     curl_close($ch);

//     if ($curlErr) {
//         logToLukesLog("cURL Error:", $curlErr);
//         return false;
//     }

//     if ($httpCode == 200) {
//         $data = json_decode($response, true);
//         if (isset($data['data']['message'])) {
//             $messageStr = $data['data']['message'];
//             if (preg_match('/msg_id:\s*([a-f0-9\-]+)/i', $messageStr, $matches)) {
//                 return $matches[1];
//             }
//         }
//         return false;
//     }

//     return false;
// }