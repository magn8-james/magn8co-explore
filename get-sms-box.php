<?php
include 'load.php';

$user = $scdb->get_row("SELECT tel FROM admin_users WHERE userID = '" . $_SESSION['auid'] . "';");
$user->tel = formatNumber($user->tel);

$conversation = $scdb->get_row("SELECT ID, 
        CASE 
            WHEN contact1 = '" . $user->tel . "' THEN contact2 
            ELSE contact1 
        END AS contact, 
        CASE 
            WHEN contact1 = '" . $user->tel . "' THEN 'status1' 
            ELSE 'status2' 
        END AS me, 
        CASE 
            WHEN contact1 = '" . $user->tel . "' THEN status1 
            ELSE status2 
        END AS status, 
        lastMessage, 
        lastTime 
    FROM sms_conversations 
    WHERE ID = '" . $_POST['conversationID'] . "'
;");

$updated = $scdb->query("UPDATE sms_conversations SET " . $conversation->me . " = 'Read' WHERE ID = '" . $_POST['conversationID'] . "';");

$openChats = $scdb->get_var("SELECT smsChats FROM admin_users WHERE userID = '" . $auid . "';");
$openChats = unserialize($openChats);
$openChats = is_array($openChats) ? $openChats : [];

$openChats[] = $conversation->ID;

$openChats = serialize($openChats);
$updated = $scdb->query("UPDATE admin_users SET smsChats = '" . $openChats . "' WHERE userID = '" . $auid . "';");

$contact = $scdb->get_row("SELECT * FROM sms_contacts WHERE tel = '" . $conversation->contact . "';");
$contactName = $contact && $contact->name != "" ? $contact->name : $conversation->contact;

$disabled = $scdb->get_var("SELECT COUNT(*) FROM sms_blocked_numbers WHERE number = '" . $conversation->contact . "';");
$disabled = $disabled >= 1 ? "disabled" : "";

$messages = $scdb->get_results("SELECT * FROM sms_messages WHERE conversationID = '" . $_POST['conversationID'] . "' ORDER BY timeSent DESC;");

$messageArray = [];

foreach ($messages as $key => $message)
{
    $outbound = $message->fromContact == $user->tel ? "outbound" : "";

    $nextOutbound = $messages[$key + 1]->fromContact == $user->tel ? "outbound" : "";
    $nextTime = $messages[$key + 1]->timeSent;

    if ($message->timeSent >= strtotime("today")) 
    {
        $datetimeFormat = "H:i";
    } 
    elseif ($message->timeSent >= strtotime("yesterday")) 
    {
        $datetimeFormat = "\Y\\e\s\\t\\e\\r\d\a\y \A\\t H:i";
    } 
    elseif ($message->timeSent >= strtotime("-6 days")) 
    {
        $datetimeFormat = "l \A\\t H:i";
    } 
    elseif ($message->timeSent >= strtotime("1 January " . date("Y"))) 
    {
        $datetimeFormat = "jS M \A\\t H:i";
    } 
    else 
    {
        $datetimeFormat = "jS M Y \A\\t H:i";
    }
    $datetime = Date($datetimeFormat, $message->timeSent);

    $split = $nextOutbound != $outbound || ($message->timeSent - $nextTime) > 600;

    if (!$split)
    {
        $radius = $outbound == "outbound" ? "border-radius: 10px 0px 0px 10px;" : "border-radius: 0px 10px 10px 0px;";
    }
    else
    {
        $radius = "";
    }

    $object = (object)
    [
        "outbound" => $outbound,
        "timeSent" => $datetime,
        "split" => $split,
        "radius" => $radius,
        "content" => stripslashes($message->body)
    ];

    $messageArray[] = $object;
}

$contactName = str_replace(" ", "_", $contactName);

$response = (object)
[
    "title" => $contactName,
    "disabled" => $disabled,
    "messages" => $messageArray
];

echo json_encode($response);