<?php
include '../load.php';

$conversationID = isset($_POST['conversationID']) ? $_POST['conversationID'] : 0;

$user = $scdb->get_row("SELECT * FROM admin_users WHERE userID = '" . $auid . "';");
$user->tel = formatNumber($user->tel);

$conversation = $scdb->get_row("SELECT ID,
        CASE 
            WHEN contact1 = '" . $user->tel . "' THEN status1 
            ELSE status2 
        END AS status,
        CASE 
            WHEN contact1 = '" . $user->tel . "' THEN 'status1'
            ELSE 'status2'
        END AS statusVar
    FROM sms_conversations 
    WHERE ID = '" . $conversationID . "'
;");

if ($conversation->status == "Received")
{
    $updated = $scdb->query("UPDATE sms_conversations SET " . $conversation->statusVar . " = 'Read' WHERE ID = '" . $conversationID . "';");
}

echo true;