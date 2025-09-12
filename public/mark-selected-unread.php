<?php
include 'load.php';
error_reporting(E_ALL);
//ini_set("display_errors", 1);

$conversations = isset($_POST['conversations']) ? $_POST['conversations'] : [];
$thisNumber = $scdb->get_var("SELECT tel FROM admin_users WHERE userID = '" . $auid . "'");
$thisNumber = formatNumber($thisNumber);

foreach ($conversations as $conversationID) 
{
    $conversation = $smsdb->get_row("SELECT * FROM conversations WHERE ID = '" . $conversationID . "';");
    if ($conversation->contact1 == $thisNumber)
    {
        $updated = $smsdb->query("UPDATE conversations SET status1 = 'Received' WHERE ID = '" . $conversationID . "';");
    }
    else
    {
        $updated = $smsdb->query("UPDATE conversations SET status2 = 'Received' WHERE ID = '" . $conversationID . "';");
    }
}

echo true;