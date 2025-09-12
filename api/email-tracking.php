<?php
include "load_api.php";

//retrieve params from the tracking pixel URL
$emailID = isset($_GET['emailID']) ? intval($_GET['emailID']) : 0;
$leadID = isset($_GET['leadID']) ? intval($_GET['leadID']) : 0;

//if these exist then log the open time
if ($emailID && $leadID) {
    $openTime = date('Y-m-d H:i:s');
    $ipAddress = $_SERVER['REMOTE_ADDR'];
    $userAgent = $_SERVER['HTTP_USER_AGENT'];

    $scdb->query("
    UPDATE marketing_emails_tracker 
    SET openTime = '$openTime', ipAddress = '$ipAddress', userAgent = '$userAgent'
    WHERE emailID = $emailID AND leadID = $leadID AND openTime IS NULL
");
}

//return a 1x1 transparent gif so the user doesn't see anything
header('Content-Type: image/gif');
echo base64_decode('R0lGODlhAQABAPAAAAAAAAAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==');
