<?php
// define('PATH', dirname(__FILE__, 2));
// include PATH . "/load_api_nc.php";
error_reporting(E_ALL);
ini_set("display_errors", 1);


include '../load_api.php';

$testData = [
    'working' => 1
];


simpleInsert("lctest", $testData);

// function logToGravityFormFile(...$values)
// {
//     //define the path to the log file in the root directory
//     $logFile = $_SERVER['DOCUMENT_ROOT'] . '/gravityformlog_results.log';

//     //open the file for appending. If it doesn't exist, it will be created.
//     $fileHandle = fopen($logFile, 'a');

//     if ($fileHandle) {
//         //loop through each variable and write to the log file
//         foreach ($values as $value) {
//             //convert the variable to a readable string (for arrays/objects)
//             $output = print_r($value, true);
//             //write the output to the file, followed by a newline for separation
//             fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
//         }

//         //close the file after writing
//         fclose($fileHandle);
//     } else {
//         //if the file can't be opened, log an error to the default error log
//         error_log("Failed to open gravityformlog_results.log for writing.");
//     }
// }
// Function to fetch form details
function get_form_details($form_id)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://www.netcomtraining.co.uk/wp-json/gf/v2/forms/' . $form_id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
    curl_setopt($ch, CURLOPT_USERPWD, 'ck_8818e3c0c8e2dab0731193cb7d2058d423c3520a:cs_60f6f20b2f8799b195e5965bd2f0721242aa7769');

    $result = curl_exec($ch);
    if (curl_errno($ch)) {
        echo 'Error:' . curl_error($ch);
        return [];
    }

    $form = json_decode($result, true);
    curl_close($ch);
    return $form;
}

// Function to fetch recent entries
function get_recent_entries($form_ids)
{
    $ch = curl_init();
    $start_date = date('Y-m-d 00:00:01');
    //var_dump($start_date);
    curl_setopt($ch, CURLOPT_URL, 'https://www.netcomtraining.co.uk/wp-json/gf/v2/entries?form_ids=' . implode(',', $form_ids));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
    curl_setopt($ch, CURLOPT_USERPWD, 'ck_8818e3c0c8e2dab0731193cb7d2058d423c3520a:cs_60f6f20b2f8799b195e5965bd2f0721242aa7769');

    $result = curl_exec($ch);
    if (curl_errno($ch)) {
        echo 'Error:' . curl_error($ch);
        return [];
    }

    $entries = json_decode($result, true);
    curl_close($ch);
    return $entries['entries'];
}

// Fetch form details for Form 1 and Form 2
$form_details_1 = get_form_details(1);
$form_details_2 = get_form_details(2);

// Map form fields into separate arrays
$form_fields_1 = [];
$form_fields_2 = [];

if (isset($form_details_1['fields'])) {
    foreach ($form_details_1['fields'] as $field) {
        $form_fields_1[$field['id']] = $field['label'];
    }
}

if (isset($form_details_2['fields'])) {
    foreach ($form_details_2['fields'] as $field) {
        $form_fields_2[$field['id']] = $field['label'];
    }
}


// Define the function to process entries and insert them into the database
function processEntries($entries)
{
    global $scdb;

    //list($fname, $lname) = explode(' ', $name,2);


    $tableName = 'lead_tracking';
    $leadTableName = 'leads';
    $historyTableName = 'learner_history';

    foreach ($entries as $entry) {

        // logToGravityFormFile($entry);

        if ($entry['form_id'] == 1) {
            /*
                1 - Check for a course interest and a location - DONE
                2 - Check for a campaign that has both - DONE
                3 - Check for a campaign that has the same course interest - DONE
                4 - Check for a campaign that has the same location - DONE
                5 - Choose the global campaign - DONE
                6 - Find the next user in the campaign - DONE
                7 - Set them as the last user of the campaign - DONE
                8 - Assign that user to the resourceID of the learner - DONE
                9 - Repeat for other form ID
            */
            $foundUser = 0;
            //get the ID of the provided interest and location, insert it as a new record if it doesnt find one
            $courseCheck = $scdb->get_var("SELECT ID FROM course_interests WHERE name = '" . $entry['16'] . "';");
            $locationCheck = $scdb->get_var("SELECT ID FROM web_leads_locations WHERE name = '" . $entry['22'] . "';");
            if (!$courseCheck) {
                $insertArgs =
                    [
                        'name' => $entry['16']
                    ];

                $inserted = simpleInsert('course_interests', $insertArgs);
                $courseCheck = $inserted->ID;
            }
            if (!$locationCheck) {
                $insertArgs =
                    [
                        'name' => $entry['22']
                    ];

                $inserted = simpleInsert('web_leads_locations', $insertArgs);
                $locationCheck = $inserted->ID;
            }

            //find a campaign that matches the most criteria, uses global campaign as a fallback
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

            // Get next allocation and update the campaigns last allocation column


            $dupeCheck = $scdb->get_results("SELECT * FROM leads WHERE emailAddress = '" . $entry['12'] . "' OR tel = '" . $entry['13'] . "' ");

            if (empty($dupeCheck)) {
                if ($campaign) {
                    $foundUsers = [];
                    $users = unserialize($campaign->allUsers);
                    //logToGravityFormFile($campaign);
                    foreach ($users as $userID) {
                        $activeCheck = $scdb->get_var("SELECT availableRecruiter FROM admin_users WHERE userID = '" . $userID . "' AND (departments LIKE '%27%' OR departments LIKE '%28%');");
                        //logToGravityFormFile($activeCheck);
                        if ($activeCheck == 1) {
                            array_push($foundUsers, $userID);
                            if ($userID > $campaign->lastUser && ($userID < $foundUser || $foundUser == 0)) {
                                $foundUser = $userID;
                            }
                        }
                    }

                    if ($foundUser == 0 && count($foundUsers) >= 1) {
                        $foundUser = min($foundUsers);
                    }

                    $updated = $scdb->query(
                        "UPDATE recruiting_campaigns SET
                        lastUser = '" . $foundUser . "'
                        WHERE ID = '" . $campaign->ID . "';"
                    );
                }

                $leadData =
                    [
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

                simpleInsert($leadTableName, $leadData);

                $leadID = $scdb->get_var("SELECT ID FROM leads WHERE firstName = '" . $entry['9'] . "' AND lastName = '" . $entry['11'] . "'");

                $data =
                    [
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

                //insert the entry into the database
                simpleInsert($tableName, $data);

                $historyData =
                    [
                        'leadID' => $leadID,
                        'action' => "Learner Created"

                    ];

                simpleInsert($historyTableName, $historyData);
            } else {
                foreach ($dupeCheck as $dupe) {
                    $leadID = $dupe->ID;
                    $dateAdded = strtotime($dupe->dateAdded);
                    $today = strtotime(date('Y-m-d'));

                    if ($dateAdded < $today) {
                        $scdb->query(
                            "UPDATE leads SET 
                            dateAdded = '" . date('Y-m-d H:i:s') . "'
                            WHERE ID = '" . $leadID . "';"
                        );
                    }

                    $historyData =
                        [
                            'leadID' => $leadID,
                            'action' => "Learners date added updated"

                        ];

                    simpleInsert($historyTableName, $historyData);
                }
            }
        } else if ($entry['form_id'] == 2) {
            $foundUser = 0;
            $courseCheck = $scdb->get_var("SELECT ID FROM course_interests WHERE name = '" . $entry['6'] . "';");
            if (!$courseCheck) {
                $insertArgs =
                    [
                        'name' => $entry['6']
                    ];

                $inserted = simpleInsert('course_interests', $insertArgs);
                $courseCheck = $inserted->ID;
            }

            $campaign = $scdb->get_row("SELECT * FROM recruiting_campaigns WHERE courseInterest  = '" . $courseCheck . "' AND location = '0';");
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
                        $activeCheck = $scdb->get_var("SELECT availableRecruiter FROM admin_users WHERE userID = '" . $userID . "' AND (departments LIKE '%27%' OR departments LIKE '%28%');");

                        if ($activeCheck == 1) {
                            array_push($foundUsers, $userID);
                            if ($userID > $campaign->lastUser && ($userID < $foundUser || $foundUser == 0)) {
                                $foundUser = $userID;
                            }
                        }
                    }
                    if ($foundUser == 0 && count($foundUsers) >= 1) {
                        $foundUser = min($foundUsers);
                    }

                    $updated = $scdb->query(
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
                    'learnerMessage' => $entry['7'] ?? '',  //make sure field 7 exists for messages
                    'status' => 1,
                    'resourceID' => $foundUser,
                    'statusUpdate' => date("Y-m-d"),
                ];

                simpleInsert($leadTableName, $leadData);

                $leadID = $scdb->get_var("SELECT ID FROM leads WHERE firstName = '" . $fname . "' AND lastName = '" . $lname . "'");


                $data = [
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

                // Insert the entry into the database
                simpleInsert($tableName, $data);

                $historyData =
                    [
                        'leadID' => $leadID,
                        'action' => "Learner Created"

                    ];

                simpleInsert($historyTableName, $historyData);
            } else {
                foreach ($dupeCheck as $dupe) {
                    $leadID = $dupe->ID;
                    $dateAdded = strtotime($dupe->dateAdded);
                    $today = strtotime(date('Y-m-d'));

                    if ($dateAdded < $today) {
                        $scdb->query(
                            "UPDATE leads SET 
                            dateAdded = '" . date('Y-m-d H:i:s') . "'
                            WHERE ID = '" . $leadID . "';"
                        );
                    }

                    $historyData =
                        [
                            'leadID' => $leadID,
                            'action' => "Learners date added updated"
                        ];

                    simpleInsert($historyTableName, $historyData);
                }
            }
        }
    }
}

//fetch entries from the API (assuming get_recent_entries() fetches the data correctly)
$entries = get_recent_entries([1, 2]);

// Process the entries
processEntries($entries);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gravity Forms Details and Recent Entries</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .form-structure,
        .entry {
            border: 1px solid #ccc;
            margin: 10px 0;
            padding: 10px;
            border-radius: 5px;
        }

        .form-structure h2,
        .entry-header {
            font-weight: bold;
            margin-bottom: 10px;
        }

        .form-structure table,
        .entry-content {
            width: 100%;
            border-collapse: collapse;
        }

        .form-structure th,
        .form-structure td,
        .entry-content p {
            padding: 8px;
            border: 1px solid #ddd;
        }

        .entry-content {
            margin: 10px 0;
        }

        h3 {
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <h1>Gravity Forms Details and Recent Entries</h1>

    <div class="form-structure">
        <h2>Form 1 Structure</h2>
        <table>
            <thead>
                <tr>
                    <th>Field ID</th>
                    <th>Label</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($form_details_1['fields'])) : ?>
                    <?php foreach ($form_details_1['fields'] as $field) : ?>
                        <tr>
                            <td><?php echo htmlspecialchars($field['id']); ?></td>
                            <td><?php echo htmlspecialchars($field['label']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="form-structure">
        <h2>Form 2 Structure</h2>
        <table>
            <thead>
                <tr>
                    <th>Field ID</th>
                    <th>Label</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($form_details_2['fields'])) : ?>
                    <?php foreach ($form_details_2['fields'] as $field) : ?>
                        <tr>
                            <td><?php echo htmlspecialchars($field['id']); ?></td>
                            <td><?php echo htmlspecialchars($field['label']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <h1>Recent Gravity Forms Entries</h1>
    <?php if (!empty($entries)) : ?>
        <?php foreach ($entries as $entry) : ?>
            <div class="entry">
                <div class="entry-header">Entry ID: <?php echo ($entry['id']); ?></div>
                <div class="entry-content">
                    <p><strong>Form ID:</strong> <?php echo ($entry['form_id']); ?></p>
                    <p><strong>Date Created:</strong> <?php echo ($entry['date_created']); ?></p>
                    <p><strong>Date Updated:</strong> <?php echo ($entry['date_updated']); ?></p>
                    <p><strong>Is Starred:</strong> <?php echo ($entry['is_starred']); ?></p>
                    <p><strong>Is Read:</strong> <?php echo ($entry['is_read']); ?></p>
                    <p><strong>IP Address:</strong> <?php echo ($entry['ip']); ?></p>
                    <p><strong>Source URL:</strong> <?php echo ($entry['source_url']); ?></p>
                    <p><strong>User Agent:</strong> <?php echo ($entry['user_agent']); ?></p>
                    <p><strong>Currency:</strong> <?php echo ($entry['currency']); ?></p>
                    <p><strong>Payment Status:</strong> <?php echo ($entry['payment_status'] ?? 'null'); ?></p>
                    <p><strong>Payment Date:</strong> <?php echo ($entry['payment_date'] ?? 'null'); ?></p>
                    <p><strong>Payment Amount:</strong> <?php echo ($entry['payment_amount'] ?? 'null'); ?></p>
                    <p><strong>Payment Method:</strong> <?php echo ($entry['payment_method'] ?? 'null'); ?></p>
                    <p><strong>Transaction ID:</strong> <?php echo ($entry['transaction_id'] ?? 'null'); ?></p>
                    <p><strong>Is Fulfilled:</strong> <?php echo ($entry['is_fulfilled'] ?? 'null'); ?></p>
                    <p><strong>Created By:</strong> <?php echo ($entry['created_by'] ?? 'null'); ?></p>
                    <p><strong>Transaction Type:</strong> <?php echo ($entry['transaction_type'] ?? 'null'); ?></p>
                    <p><strong>Status:</strong> <?php echo ($entry['status']); ?></p>
                    <h3>Form Fields:</h3>
                    <?php
                    // Select appropriate field mapping based on the form ID
                    $form_fields = $entry['form_id'] == 1 ? $form_fields_1 : $form_fields_2;
                    foreach ($entry as $key => $value) :
                    ?>
                        <?php if (!is_array($value) && !in_array($key, ['id', 'form_id', 'date_created', 'date_updated', 'is_starred', 'is_read', 'ip', 'source_url', 'user_agent', 'currency', 'payment_status', 'payment_date', 'payment_amount', 'payment_method', 'transaction_id', 'is_fulfilled', 'created_by', 'transaction_type', 'status'])) : ?>
                            <p><strong>Field ID <?php echo htmlspecialchars($key); ?>:</strong> <?php echo htmlspecialchars($value); ?> <span style="font-style: italic;">(<?php echo htmlspecialchars($form_fields[$key] ?? 'Unknown Field'); ?>)</span></p>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else : ?> <p>No new entries in the last 10 minutes.</p>
    <?php endif; ?>
</body>

</html>