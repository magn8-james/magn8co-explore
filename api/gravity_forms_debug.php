<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

include '../load_api.php';

//function to fetch Form 1 entries
function get_form1_entries()
{
    $ch = curl_init();
    $url = 'https://www.netcomtraining.co.uk/wp-json/gf/v2/entries?form_ids=1';

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
    curl_setopt($ch, CURLOPT_USERPWD, 'ck_8818e3c0c8e2dab0731193cb7d2058d423c3520a:cs_60f6f20b2f8799b195e5965bd2f0721242aa7769');

    $result = curl_exec($ch);

    if (curl_errno($ch)) {
        curl_close($ch);
        return [];
    }

    curl_close($ch);
    $entries = json_decode($result, true);
    return $entries['entries'] ?? [];
}

//function to fetch Form 2 entries
function get_form2_entries()
{
    $ch = curl_init();
    $url = 'https://www.netcomtraining.co.uk/wp-json/gf/v2/entries?form_ids=2&paging[page_size]=2000&paging[offset]=1000';

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
    curl_setopt($ch, CURLOPT_USERPWD, 'ck_8818e3c0c8e2dab0731193cb7d2058d423c3520a:cs_60f6f20b2f8799b195e5965bd2f0721242aa7769');

    $result = curl_exec($ch);

    if (curl_errno($ch)) {
        curl_close($ch);
        return [];
    }

    curl_close($ch);
    $entries = json_decode($result, true);
    return $entries['entries'] ?? [];
}

//process Form 1 entries
function process_form1_entries($entries)
{
    global $scdb;

    foreach ($entries as $entry) {
        $foundUser = 0;
        $courseCheck = $scdb->get_var("SELECT ID FROM course_interests WHERE name = '" . $entry['16'] . "';");
        $locationCheck = $scdb->get_var("SELECT ID FROM web_leads_locations WHERE name = '" . $entry['22'] . "';");

        if (!$courseCheck) {
            $insertArgs = ['name' => $entry['16']];
            $inserted = simpleInsert('course_interests', $insertArgs);
            $courseCheck = $inserted->ID;
        }

        if (!$locationCheck) {
            $insertArgs = ['name' => $entry['22']];
            $inserted = simpleInsert('web_leads_locations', $insertArgs);
            $locationCheck = $inserted->ID;
        }

        $campaign = $scdb->get_row("SELECT * FROM recruiting_campaigns WHERE courseInterest = '" . $courseCheck . "' AND location = '" . $locationCheck . "';");
        if (!$campaign) {
            $campaign = $scdb->get_row("SELECT * FROM recruiting_campaigns WHERE courseInterest = '" . $courseCheck . "' AND location = '0';");
            if (!$campaign) {
                $campaign = $scdb->get_row("SELECT * FROM recruiting_campaigns WHERE location = '" . $locationCheck . "' AND courseInterest = '0';");
                if (!$campaign) {
                    $campaign = $scdb->get_row("SELECT * FROM recruiting_campaigns WHERE ID = '1';");
                }
            }
        }

        $dupeCheck = $scdb->get_results("SELECT * FROM leads WHERE emailAddress = '" . $entry['12'] . "' OR tel = '" . $entry['13'] . "' ");

        if (empty($dupeCheck)) {
            if ($campaign) {
                $foundUsers = [];
                $users = unserialize($campaign->allUsers);

                foreach ($users as $userID) {
                    $activeCheck = $scdb->get_var("SELECT availableRecruiter FROM admin_users WHERE userID = '" . $userID . "' AND (departments LIKE '%27%' OR departments LIKE '%28%');");

                    if ($activeCheck == 1) {
                        $foundUsers[] = $userID;
                        if ($userID > $campaign->lastUser && ($userID < $foundUser || $foundUser == 0)) {
                            $foundUser = $userID;
                        }
                    }
                }

                if ($foundUser == 0 && count($foundUsers) >= 1) {
                    $foundUser = min($foundUsers);
                }

                $scdb->query(
                    "UPDATE recruiting_campaigns SET
                    lastUser = '" . $foundUser . "'
                    WHERE ID = '" . $campaign->ID . "';"
                );
            }

            $leadData = [
                'gravityFormLead' => 1,
                'visaStatus' => $entry['38'] ?? '',
                'courseChosen' => $courseCheck ?? '',
                'ukRes' => $entry['5'] ?? '',
                'older19' => $entry['6'] ?? '',
                'learnerLocation' => $entry['22'] ?? '',
                'postcode' => $entry['7.5'] ?? '',
                'learnerCountry' => $entry['7.6'] ?? '',
                'locationCourseCode' => $entry['23'] ?? '',
                'learnerTitle' => $entry['8'] ?? '',
                'firstName' => $entry['9'] ?? '',
                'status' => 1,
                'statusUpdate' => date("Y-m-d"),
                'lastName' => $entry['11'] ?? '',
                'emailAddress' => $entry['12'] ?? '',
                'tel' => $entry['13'] ?? '',
                'dob' => $entry['14'] ?? '',
                'resourceID' => $foundUser,
                'learnerEmploymentStatus' => $entry['15'] ?? ''
            ];

            simpleInsert('leads', $leadData);

            $leadID = $scdb->get_var("SELECT ID FROM leads WHERE firstName = '" . $entry['9'] . "' AND lastName = '" . $entry['11'] . "'");

            $trackingData = [
                'leadID' => $leadID,
                'sourceURL' => $entry['source_url'] ?? '',
                'userAgent' => $entry['user_agent'] ?? '',
                'embedURL' => $entry['28'] ?? '',
                'referralURL' => $entry['27'] ?? '',
                'gclID' => $entry['36'] ?? '',
                'utmID' => $entry['35'] ?? '',
                'utmSource' => $entry['30'] ?? 'Organic Website',
                'utmCampaign' => $entry['33'] ?? '',
                'utmContent' => $entry['32'] ?? '',
                'utmMedium' => $entry['34'] ?? '',
                'utmTerm' => $entry['31'] ?? ''
            ];

            simpleInsert('lead_tracking', $trackingData);

            $historyData = [
                'leadID' => $leadID,
                'action' => "Learner Created"
            ];

            simpleInsert('learner_history', $historyData);
        }
    }
}

//process Form 2 entries
function process_form2_entries($entries)
{
    global $scdb;

    foreach ($entries as $entry) {
        if ($entry['form_id'] != 2) continue;

        $foundUser = 0;
        $courseCheck = $scdb->get_var("SELECT ID FROM course_interests WHERE name = '" . $entry['6'] . "';");

        if (!$courseCheck) {
            $insertArgs = ['name' => $entry['6']];
            $inserted = simpleInsert('course_interests', $insertArgs);
            $courseCheck = $inserted->ID;
        }

        $campaign = $scdb->get_row("SELECT * FROM recruiting_campaigns WHERE courseInterest = '" . $courseCheck . "' AND location = '0';");
        if (!$campaign) {
            $campaign = $scdb->get_row("SELECT * FROM recruiting_campaigns WHERE ID = '1';");
        }

        list($fname, $lname) = explode(' ', $entry['1'], 2);
        $dupeCheck = $scdb->get_results("SELECT * FROM leads WHERE emailAddress = '" . $entry['4'] . "'");

        if (empty($dupeCheck)) {
            if ($campaign) {
                $foundUsers = [];
                $users = unserialize($campaign->allUsers);

                foreach ($users as $userID) {
                    $activeCheck = $scdb->get_var(
                        "SELECT availableRecruiter FROM admin_users 
                        WHERE userID = '" . $userID . "' 
                        AND (departments LIKE '%27%' OR departments LIKE '%28%');"
                    );

                    if ($activeCheck == 1) {
                        $foundUsers[] = $userID;
                        if ($userID > $campaign->lastUser && ($userID < $foundUser || $foundUser == 0)) {
                            $foundUser = $userID;
                        }
                    }
                }

                if ($foundUser == 0 && count($foundUsers) >= 1) {
                    $foundUser = min($foundUsers);
                }

                $scdb->query(
                    "UPDATE recruiting_campaigns SET
                    lastUser = '" . $foundUser . "'
                    WHERE ID = '" . $campaign->ID . "';"
                );
            }

            $leadData = [
                'gravityFormLead' => 1,
                'courseChosen' => $courseCheck ?? '',
                'firstName' => $fname,
                'lastName' => $lname,
                'emailAddress' => $entry['4'] ?? '',
                'learnerMessage' => $entry['7'] ?? '',
                'status' => 1,
                'resourceID' => $foundUser,
                'statusUpdate' => date("Y-m-d"),
            ];

            simpleInsert('leads', $leadData);

            $leadID = $scdb->get_var("SELECT ID FROM leads WHERE firstName = '" . $fname . "' AND lastName = '" . $lname . "'");

            $trackingData = [
                'leadID' => $leadID,
                'sourceURL' => $entry['source_url'] ?? '',
                'userAgent' => $entry['user_agent'] ?? '',
                'embedURL' => $entry['13'] ?? '',
                'referralURL' => $entry['12'] ?? '',
                'gclID' => $entry['20'] ?? '',
                'utmID' => $entry['19'] ?? '',
                'utmSource' => $entry['14'] ?? '',
                'utmCampaign' => $entry['16'] ?? '',
                'utmContent' => $entry['17'] ?? '',
                'utmMedium' => $entry['15'] ?? '',
                'utmTerm' => $entry['18'] ?? ''
            ];

            simpleInsert('lead_tracking', $trackingData);

            $historyData = [
                'leadID' => $leadID,
                'action' => "Learner Created"
            ];

            simpleInsert('learner_history', $historyData);
        }
    }
}

// Main execution
$form1_entries = get_form1_entries();
process_form1_entries($form1_entries);

$form2_entries = get_form2_entries();
process_form2_entries($form2_entries);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Processing Results</title>
    <style>
        body {
            font-family: Arial;
            margin: 20px;
        }

        .form-section {
            border: 1px solid #ccc;
            padding: 20px;
            margin: 20px 0;
        }

        .entry {
            background: #f5f5f5;
            padding: 10px;
            margin: 10px 0;
        }
    </style>
</head>

<body>
    <h1>Form Processing Results</h1>

    <div class="form-section">
        <h2>Form 1 Entries (<?php echo count($form1_entries); ?>)</h2>
        <?php foreach ($form1_entries as $entry): ?>
            <div class="entry">
                <p>ID: <?php echo htmlspecialchars($entry['id']); ?></p>
                <p>Date: <?php echo htmlspecialchars($entry['date_created']); ?></p>
                <p>Name: <?php echo htmlspecialchars($entry['9'] ?? ''); ?> <?php echo htmlspecialchars($entry['11'] ?? ''); ?></p>
                <p>Email: <?php echo htmlspecialchars($entry['12'] ?? ''); ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="form-section">
        <h2>Form 2 Entries (<?php echo count($form2_entries); ?>)</h2>
        <?php foreach ($form2_entries as $entry): ?>
            <div class="entry">
                <p>ID: <?php echo htmlspecialchars($entry['id']); ?></p>
                <p>Date: <?php echo htmlspecialchars($entry['date_created']); ?></p>
                <p>Name: <?php echo htmlspecialchars($entry['1'] ?? ''); ?></p>
                <p>Email: <?php echo htmlspecialchars($entry['4'] ?? ''); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</body>

</html>