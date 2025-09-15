<?php
include 'load.php';

$learnerID = isset($_POST['learnerID']) ? $_POST['learnerID'] : 0;
$listID = isset($_POST['listID']) ? $_POST['listID'] : 0;

if ($learnerID != 0 && $listID != 0)
{
    $deleted = $scdb->query("DELETE FROM sms_campaign_list_contacts WHERE learnerID = '" . $learnerID . "' AND listID = '" . $listID . "';");
    echo true;
}
else
{
    echo false;
}