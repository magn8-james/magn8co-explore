<?php
//error_reporting(E_ALL);
//ini_set('display_errors', 1);
include 'load.php';
include 'send-support-email.php';

$user = $scdb->get_row("SELECT * FROM admin_users WHERE userID = $auid");
$clientID = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clientID';");

$category = $_POST['supportCategory'] ?? '';
$priority = $_POST['supportPriority'] ?? '';
$impact = $_POST['supportImpact'] ?? '';
$message = $_POST['supportMessage'] ?? '';
$steps = $_POST['steps'] ?? '';
$title = $_POST['supportTitle'] ?? 'No Title';

$inserted = $demodb->insert('supportTickets', [ // demodb
    'userID' => $auid, 
    'clientID' => $clientID, 
    'categoryID' => $category,
    'publicImpact' => $impact,
    'publicPriority' => $priority,
    'publicStatus' => 1,
    'priorityID' => 1,
    'statusID' => 1,
    'handlerID' => 0,
    'title' => $title,
    'createdAt' => time()
]);

if (!$inserted) {
    die('Error inserting support ticket');
}

$ticketID = $demodb->getInsert_Id(); // demodb

$month = date('F Y');
$tickets = $demodb->get_row("SELECT tickets FROM tracker WHERE client = 'Aim Group' AND `Month` = '$month'")->tickets ?? 0; // demodb

if ($tickets == 0) {
    $demodb->insert('tracker', [
        'client' => 'Aim Group',
        'tickets' => 1,
        'Month' => $month
    ]);
} else {
    $tickets++;
    $demodb->query("UPDATE tracker SET tickets = $tickets WHERE client = 'Aim Group' AND Month = '$month'"); // demodb
}

$demodb->insert('supportMessages', [ // demodb
    'ticketID' => $ticketID, 
    'user' => $auid, 
    'content' => $message,
    'internal' => 0,
    'timePosted' => time()
]);

if (!empty($steps)) {
    $demodb->insert('supportMessages', [ // demodb
        'ticketID' => $ticketID, 
        'user' => $auid, 
        'content' => $steps,
        'internal' => 0,
        'timePosted' => time()
    ]);
}


if ($_FILES['fileToUpload1']['size'] > 0)
{
    $rand = rand(10001,99999);
    move_uploaded_file($_FILES["fileToUpload1"]["tmp_name"], "ticketAttachments/".$rand."_".$fid."_" . $_FILES["fileToUpload1"]["name"]);
    $filename_use = $rand."_".$fid."_".$_FILES["fileToUpload1"]["name"];
    $inserted = $demodb->insert('supportAttachments', // demodb
    [
        'ticketID' => $ticketID, 
        'type' => $_POST['fileType'], 
        'name' => $filename_use
    ]);
    header('Location: view-client-ticket.php?id=' . $ticketID);
}

sendSupportConfirmEmail($auid);

header('Location: support.php?submitted=true');
exit;
?>
