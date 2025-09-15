<?php
include 'load.php';

$campaignID = isset($_POST['campaignID']) ? $_POST['campaignID'] : 0;
$campaign = $scdb->get_row("SELECT * FROM sms_cmapaign_content WHERE ID = '" . $campaignID . "';");

$cancelledMessages = $scdb->get_var("SELECT COUNT(*) FROM sms_campaign_queue WHERE campaignID = '" . $campaignID . "' AND processing < 3;");

$messageSize = ceil(strlen($campaign->content) / 160);
$newCost = number_format((float)(substr($campaign->cost, 1)) - ($messageSize * $cancelledMessages * 0.03), 2, ".", ",");

$updated = $scdb->query("UPDATE sms_campaign_content SET status = '3', cancelledNumbers = '" . $cancelledMessages . "', cost = '£" . $newCost . "' WHERE ID = '" . $campaignID . "';");
$updated = $scdb->query("UPDATE sms_campaign_queue SET processing = '5' WHERE campaignID = '" . $campaignID . "' AND processing < 3;");

echo $newCost;