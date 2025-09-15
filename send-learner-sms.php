<?php
include 'load.php';

$content = isset($_POST['content']) ? $_POST['content'] : "";
$sender = isset($_POST['sender']) ? $_POST['sender'] : "";
$learner = isset($_POST['learner']) ? $_POST['learner'] : "";
$conversationID = isset($_POST['conversationID']) ? $_POST['conversationID'] : "";

$sender = formatNumber($sender);
$learner = formatNumber($learner);

if ($conversationID == "New")
{
    $inserted = $scdb->insert("sms_conversations",
    [
        "contact1" => $sender,
        "contact2" => $learner,
        "type" => "Standard",
        "status1" => "Sent",
        "status2" => "Received",
        "lastMessage" => $content,
        "lastTime" => 0
    ]);

    $conversationID = $scdb->getInsert_Id();
}

if ($learner == "")
{
    $learner = $scdb->get_var("SELECT 
            CASE 
                WHEN contact1 = '" . $sender . "' THEN contact2 
                ELSE contact1 
            END AS contact
        FROM sms_conversations 
        WHERE ID = '" . $conversationID . "'
    ;");
}

$inserted = $scdb->insert("sms_queue",
[
    "conversationID" => $conversationID,
    "fromContact" => $sender,
    "toContact" => $learner,
    "content" => $content,
    "schedule" => time()
]);

echo $scdb->getInsert_Id();