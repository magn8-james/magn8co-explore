<?php
include '../../load.php';


//params
$draw = intval($_POST['draw']);
$start = intval($_POST['start']);
$length = intval($_POST['length']);
$orderColumnIndex = $_POST['order'][0]['column'];
$orderDir = $_POST['order'][0]['dir'];
$searchValue = $_POST['searchValue'];
$whereAdminUser = $_POST['whereAdminUser'];

// Map the order column index to the actual column name
$columns = array
(
    'Number',
    'Last Message',
    'Time Sent',
    'Agent',
    'Select'
);
$data = array();

$orderColumn = $columns[$orderColumnIndex];

$users = $scdb->get_results("SELECT CONCAT(firstName, ' ', lastName) AS `fullName`, tel FROM admin_users WHERE active = '1'" . $whereAdminUser . ";");
$totalFiltered = 0;

foreach ($users as $user)
{
    if (!isset($user->tel) || formatNumber($user->tel) == "")
    {
        continue;
    }
    else
    {
        $tel = formatNumber($user->tel);
    }
    
    $unreadSMS = $scdb->get_results("
        SELECT ID, contact1, contact2, status1, status2, lastMessage, lastTime
        FROM sms_conversations
        WHERE ((contact1 = '"  . $tel . "' AND status1 = 'Received') OR (contact2 = '"  . $tel . "' AND status2 = 'Received'))
        ORDER BY lastTime DESC LIMIT $start, $length;
    ");

    $totalFiltered += count($unreadSMS);

    foreach($unreadSMS as $SMS)
    {
        $dateTimeFormat = $SMS->lastTime < strtotime("1/1/" . date("Y")) ? "jS M Y H:i" : "jS M H:i";
        $dateTime = date($dateTimeFormat, $SMS->lastTime);
        $staus = $SMS->contact1 == $tel ? $SMS->status1 : $SMS->status2;

        $contactNum = $SMS->contact1 == $tel ? $SMS->contact2 : $SMS->contact1;
        $contactNum = str_replace(" ", "", $contactNum);
        $unformattedNum = str_replace("+44", "0", $contactNum);
        $contact = $smsdb->get_row("SELECT * FROM sms_contacts WHERE tel = '" . $contactNum . "';");
        $contactName = $contact && $contact->Name != "" ? $contact->Name : $contactNum;

        if (!$contact || $contact->Name == "")
        {
            $foundLearner = $scdb->get_row("SELECT ID, firstName, lastName, emailAddress FROM leads WHERE tel = '" . $contactNum . "' OR tel = '" . $unformattedNum . "';");
            if ($foundLearner && !$contact)
            {
                $contactName = $foundLearner->firstName . " " . $foundLearner->lastName;
                $inserted = $scdb->insert('sms_contacts',
                [
                    'tel' => $contactNum,
                    'Name' => $foundLearner->firstName . " " . $foundLearner->lastName,
                    'Email' => $foundLearner->emailAddress
                ]);
                $contact = $scdb->get_row("SELECT * FROM sms_contacts WHERE tel = '" . $contactNum . "';");
            }
            else if ($foundLearner)
            {
                $contactName = $foundLearner->firstName . " " . $foundLearner->lastName;
                $inserted = $scdb->query("UPDATE sms_contacts SET Name = '" . $foundLearner->firstName . " " . $foundLearner->lastName . "', Email = '" . $foundLearner->emailAddress . "' WHERE ID = '" . $contact->ID . "';");
            }
        }
        $learnerID = $scdb->get_var("SELECT ID FROM leads WHERE tel = '" . $contactNum . "' OR tel = '" . $unformattedNum . "';");

        $learnerID = isset($learnerID) ? $learnerID : 0;

        $SMS->lastMessage = strlen($SMS->lastMessage) > 150 ? rtrim(substr($SMS->lastMessage, 0, 148)) . '...' : $SMS->lastMessage;

        $rowObject = array
        (
            'Number' => stripslashes($contactName),
            'Last Message' => stripslashes($SMS->lastMessage),
            'Time Sent' => $dateTime,
            'Agent' => $user->fullName,
            'Select' => $SMS->ID,
            'LearnerID' => $learnerID
        );
        $data[] = (object) $rowObject;
    }
}

//apply search filter
// if (!empty($searchValue)) {
//     $searchValueEscaped = $scdb->escape($searchValue);
//     $baseQuery .= " AND (
//         l.firstName LIKE '%$searchValueEscaped%' OR 
//         l.lastName LIKE '%$searchValueEscaped%' OR 
//         CONCAT(l.firstName, ' ', l.lastName) LIKE '%$searchValueEscaped%' OR
//         l.emailAddress LIKE '%$searchValueEscaped%' OR 
//         Age LIKE '%$searchValueEscaped%' OR 
//         l.tel LIKE '%$searchValueEscaped%' OR 
//         oa.postcode LIKE '%$searchValueEscaped%' OR 
//         l.learnerLocation LIKE '%$searchValueEscaped%' OR 
//         l.dateAdded LIKE '%$searchValueEscaped%' OR 
//         au.firstName LIKE '%$searchValueEscaped%' OR 
//         au.lastName LIKE '%$searchValueEscaped%' OR 
//         CONCAT(au.firstName, ' ', au.lastName) LIKE '%$searchValueEscaped%' OR 
//         l.statusUpdate LIKE '%$searchValueEscaped%'
//     )";
// }

//prepare ajax response
$response = [
    "draw" => $draw,
    "recordsTotal" => $totalFiltered,
    "recordsFiltered" => $totalFiltered,
    "data" => $data
];

//return thhe JSON response

echo json_encode($response);
