<?php
define('PATH', dirname(__FILE__, 2));
include PATH . "/load_api.php";


$testData = [
    'working' => 1
];


simpleInsert("lctest", $testData);

//function to fetch Form 1 entries
function get_form1_entries()
{
    $ch = curl_init();
    $url = 'https://www.netcomtraining.co.uk/wp-json/gf/v2/entries?form_ids=1&paging[page_size]=5';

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
                'learnerEmploymentStatus' => $entry['15'] ?? '',
                'preferredCourseTime' => $entry['41'] ?? ''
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


// Main execution
$form1_entries = get_form1_entries();
process_form1_entries($form1_entries);

header('Location: https://apply.netcomtraining.co.uk');
?>