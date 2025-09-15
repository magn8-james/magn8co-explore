<?php
include 'load.php';

function logToLukesLog(...$values)
{
    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/csv-upload-debug.log';
    $fileHandle = fopen($logFile, 'a');

    if ($fileHandle) {
        foreach ($values as $value) {
            $output = print_r($value, true);
            fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
        }
        fclose($fileHandle);
    } else {
        error_log("Failed to open lukeTesting.log for writing.");
    }
}

ob_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

try {
    $scheduleDate = isset($_POST['scheduleDate']) ? $_POST['scheduleDate'] : '';
    $scheduleTime = isset($_POST['scheduleTime']) ? $_POST['scheduleTime'] : '';
    $senderEmail = isset($_POST['senderEmail']) ? $_POST['senderEmail'] : '';
    $campaignID = isset($_POST['campaign']) ? (int)$_POST['campaign'] : 0;
    $csvNotes = isset($_POST['csvNotes']) ? $_POST['csvNotes'] : '';

    if (!$scheduleDate || !$scheduleTime || !$senderEmail) {
        throw new Exception('Schedule date, time and sender email are required');
    }

    if (!$campaignID) {
        throw new Exception('Campaign ID is required');
    }

    // Convert schedule datetime to Unix timestamp
    $scheduleTimestamp = strtotime("$scheduleDate $scheduleTime");
    if ($scheduleTimestamp === false) {
        throw new Exception('Invalid schedule date/time');
    }

    if (!isset($_FILES['csv_file']) || empty($_FILES['csv_file']['tmp_name'])) {
        throw new Exception('No CSV file uploaded');
    }

    $file = $_FILES['csv_file'];
    $csvMimes = array(
        'text/x-comma-separated-values',
        'text/comma-separated-values',
        'application/octet-stream',
        'application/vnd.ms-excel',
        'application/x-csv',
        'text/x-csv',
        'text/csv',
        'application/csv',
        'application/excel',
        'application/vnd.msexcel',
        'text/plain'
    );

    if (!in_array($file['type'], $csvMimes)) {
        throw new Exception('Please upload a valid CSV file');
    }

    $scdb->query('START TRANSACTION');

    $groupInsert = $scdb->insert('marketing_email_groups', [
        'filtersApplied' => $csvNotes,
        'campaignID' => $campaignID,
        'userID' => $auid,
        'isCSV' => 1
    ]);

    $emailGroupID = $scdb->getInsert_Id();

    $successCountSMS = 0;
    $invalidCount = 0;
    $blockCount = 0;
    $optoutCount = 0;
    $inactiveCount = 0;

    $campaign = $scdb->get_row("SELECT * FROM marketing_email_groups WHERE ID = '" . $emailGroupID . "';");
    $template = $scdb->get_row("SELECT * FROM marketing_emails WHERE ID = '" . $campaign->campaignID . "';");
    logToLukesLog("Campaign:", $campaign);

    if ($template->format == "E&S" || $template->format == "S")
    {
        logToLukesLog("Correct Format");
        $smsInserted = $scdb->insert("sms_campaign_content",
        [
            "title" => $template->subject,
            "content" => $template->smsContent,
            "sender" => "NETCOM",
            "userID" => $auid,
            "scheduled" => $scheduleTimestamp,
            "totalNumbers" => count($learnerIDsArray),
            "emailCampaignID" => $emailGroupID
        ]);

        $smsCampaignID = $scdb->getInsert_Id();
        logToLukesLog($smsCampaignID);
    }

    if (!$groupInsert) {
        throw new Exception('Failed to create email group');
    }

    $emailGroupID = $scdb->getInsert_Id();

    $handle = fopen($file['tmp_name'], 'r');
    if (!$handle) {
        throw new Exception('Failed to open CSV file');
    }

    $headers = fgetcsv($handle);
    if (!$headers) {
        throw new Exception('Empty or invalid CSV file');
    }

    logToLukesLog('Original headers:', $headers);

    $headers = array_map(function ($header) {
        $header = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $header);
        $header = preg_replace('/[^a-zA-Z0-9\s]/', '', $header);
        $header = strtolower(trim($header));
        return $header;
    }, $headers);

    logToLukesLog('Processed headers after cleaning:', $headers);

    $expectedHeaders = ['email', 'firstname', 'lastname', 'phone'];
    logToLukesLog('Expected headers:', $expectedHeaders);

    $missingHeaders = array_diff($expectedHeaders, $headers);
    logToLukesLog('Missing headers:', $missingHeaders);

    if (!empty($missingHeaders)) {
        logToLukesLog('Header comparison failed. Details:', [
            'Expected' => $expectedHeaders,
            'Actual' => $headers,
            'Missing' => $missingHeaders
        ]);
        throw new Exception('Missing required columns: ' . implode(', ', $missingHeaders));
    }

    $emailIndex = array_search('email', $headers);
    $firstNameIndex = array_search('firstname', $headers);
    $lastNameIndex = array_search('lastname', $headers);
    $phoneIndex = array_search('phone', $headers);

    logToLukesLog('Column indexes:', [
        'Email index' => $emailIndex,
        'FirstName index' => $firstNameIndex,
        'LastName index' => $lastNameIndex,
        'Phone index' => $phoneIndex
    ]);

    $processedRows = 0;
    $skippedRows = 0;
    $smsTotalNumbers = 0;

    while (($data = fgetcsv($handle)) !== FALSE) {
        $smsTotalNumbers += 1;
        if (count($data) < max($emailIndex, $firstNameIndex, $lastNameIndex, $phoneIndex) + 1) {
            $skippedRows++;
            continue;
        }

        if (!filter_var(trim($data[$emailIndex]), FILTER_VALIDATE_EMAIL)) {
            $skippedRows++;
            continue;
        }

        $email = $scdb->escape(trim($data[$emailIndex]));
        $firstName = $scdb->escape(trim($data[$firstNameIndex]));
        $lastName = $scdb->escape(trim($data[$lastNameIndex]));
        $phone = $scdb->escape(trim($data[$phoneIndex]));

        $detailInsert = $scdb->insert('marketing_csv_user_details', [
            'emailGroupID' => $emailGroupID,
            'email' => $email,
            'firstName' => $firstName,
            'lastName' => $lastName,
            'phone' => $phone
        ]);

        if (!$detailInsert) {
            throw new Exception('Failed to create user detail entry');
        }

        //get the inserted user details ID
        $csvUserDetailsID = $scdb->getInsert_Id();

        if ($template->format == "E&S" || $template->format == "E")
        {
            $queueInsert = $scdb->insert('marketing_emails_queue', [
                'emailGroupID' => $emailGroupID,
                'campaignID' => $campaignID,
                'scheduleTime' => $scheduleTimestamp,
                'emailAddress' => $senderEmail,
                'emailStatus' => 'In Queue',
                'isCSV' => 1,
                'csvUserDetailsID' => $csvUserDetailsID
            ]);
        }

        if ($template->format == "E&S" || $template->format == "S")
        {
            $phone = formatNumber($phone);
            logToLukesLog("Correct Format in learner");

            $isBlocked = $scdb->get_var("SELECT COUNT(ID) FROM sms_blocked_numbers WHERE number = '" . $phone . "';");
            $isOptout = $scdb->get_var("SELECT COUNT(ID) FROM sms_optout_list WHERE number = '" . $phone . "';");
            if (strlen($phone) != 13 || substr($phone, 0, 4) != "+447")
            {
                $invalidCount += 1;
            }
            else
            {
                if ($isBlocked == 0) 
                {
                    if ($isOptout == 0) 
                    {
                        $inserted = $scdb->insert("sms_campaign_queue",
                        [
                            "campaignID" => $smsCampaignID,
                            "number" => $phone
                        ]);
                        $successCountSMS += 1;
                    } 
                    else
                    {
                        $optoutCount += 1;
                    }
                } 
                else 
                {
                    $blockCount += 1;
                }
            }
        }

        if (!$queueInsert) {
            throw new Exception('Failed to create email queue entry');
        }

        $processedRows++;
    }

    if ($template->format == "E&S" || $template->format == "S")
    {
        logToLukesLog("Correct Format at end", $successCountSMS);
        $cost = "£" . (min(ceil(strlen($content) / 160), 5) * 0.03 * $successCountSMS);
        if ($successCountSMS >= 1)
        {
            $updated = $scdb->query("UPDATE sms_campaign_content SET 
                cost = '" . $cost . "',
                totalNumbers = '" . $smsTotalNumbers . "',
                blockedNumbers = '" . $blockCount . "',
                optoutNumbers = '" . $optoutCount . "',
                deadNumbers = '" . $inactiveCount . "',
                invalidNumbers = '" . $invalidCount . "'
                WHERE ID = '" . $smsCampaignID . "'
            ;");
        }
        else
        {
            $deleted = $scdb->query("DELETE FROM sms_campaign_content WHERE ID = '" . $smsCampaignID . "';");
        }
    }

    fclose($handle);

    $scdb->query('COMMIT');

    echo json_encode([
        'success' => true,
        'message' => "CSV processed successfully. Processed $processedRows rows" .
            ($skippedRows > 0 ? ", Skipped $skippedRows invalid rows" : ""),
        'groupId' => $emailGroupID
    ]);
} catch (Exception $e) {
    if (isset($scdb)) {
        $scdb->query('ROLLBACK');
    }

    if (isset($handle)) {
        fclose($handle);
    }

    error_log("CSV Upload Error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
