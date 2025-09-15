<?php
include 'load.php';

$user = $scdb->get_row("SELECT tel FROM admin_users WHERE userID = '" . $_SESSION['auid'] . "';");
$user->tel = formatNumber($user->tel);

$conversation = $scdb->get_row("SELECT ID, 
        CASE 
            WHEN contact1 = '" . $user->tel . "' THEN contact2 
            ELSE contact1 
        END AS contact
    FROM sms_conversations 
    WHERE ID = '" . $_POST['conversationID'] . "'
;");

$contact = $scdb->get_row("SELECT * FROM sms_contacts WHERE tel = '" . $conversation->contact . "';");

$unformattedContact = legaliseNumber($conversation->contact);

error_log("WOOP");
error_log("SELECT ID FROM leads WHERE tel = '" . $conversation->contact . "' OR tel = '" . $unformattedContact . "';");

$learner = $scdb->get_var("SELECT ID FROM leads WHERE tel = '" . $conversation->contact . "' OR tel = '" . $unformattedContact . "';");
$learner = $learner ?: 0;
error_log($learner);

$response = (object)
[
    "learner" => $learner
];

echo json_encode($response);