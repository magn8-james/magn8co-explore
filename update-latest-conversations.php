<?php
include 'load.php'; 

$tel = isset($_POST['tel']) ? $_POST['tel'] : 0;
$current = isset($_POST['current']) ? $_POST['current'] : [];
$unread = isset($_POST['unread']) ? $_POST['unread'] : [];

$openChats = $scdb->get_var("SELECT smsChats FROM admin_users WHERE userID = '" . $_SESSION['auid'] . "';");
$openChats = unserialize($openChats);
$openChats = is_array($openChats) ? $openChats : [];

$objects = [];

$conversations = $scdb->get_results("SELECT ID, 
        CASE 
            WHEN contact1 = '" . $tel . "' THEN contact2 
            ELSE contact1 
        END AS contact, 
        CASE 
            WHEN contact1 = '" . $tel . "' THEN status1 
            ELSE status2 
        END AS status, 
        lastMessage, 
        lastTime 
    FROM sms_conversations 
    WHERE (contact1 = '" . $tel . "' 
    OR contact2 = '" . $tel . "')
    AND type = 'Standard'
    ORDER BY lastTime DESC
    LIMIT 10
;");

$new = false;

if (is_array($conversations) && !empty($conversations) ){
    foreach ($conversations as $key => $conversation)
    {
        if ($conversation->ID != $current[$key])
        {
            $new = true;
        }

        $receieved = $conversation->status == "Received" ? "true" : "false";

        if ($receieved != $unread[$key])
        {
            $new = true;
        }

        $contact = $scdb->get_row("SELECT * FROM sms_contacts WHERE tel = '" . $conversation->contact . "';");
        $contactName = $contact && $contact->name != "" ? $contact->name : $conversation->contact;

        if (substr($contactName, 0, 1) != "+")
        {
            $nameArray = explode(" ", $contactName);
            $initials = count($nameArray) > 1 ? strtoupper(substr($nameArray[0], 0, 1) . substr($nameArray[1], 0, 1)) : strtoupper(substr($nameArray[0], 0, 2));
        }
        else
        {
            $initials = "44";
        }

        $open = in_array($conversation->ID, $openChats) ? "open" : "";
        $received = $conversation->status == "Received" ? "smsNotification" : "";

        $objects[] = "
            <div class='smsContact " . $open . " " . $received . "' data-contact='" . $contactName . "' id='" . $conversation->ID . "'>" . $initials . "</div>
        ";
    }
}

$response = (object)
[
    "new" => $new,
    "unread" => $unread,
    "contacts" => $objects
];

echo json_encode($response);