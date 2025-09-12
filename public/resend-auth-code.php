<?php
include 'load.php'; 
include 'send-mfa-email.php';
$userID = $_POST['userID'];

$user = $scdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE userID = '" . $userID . "';");

sendMFAEmail($userID, $user->firstName, $user->emailAddress);