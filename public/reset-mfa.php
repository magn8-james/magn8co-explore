<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$uid = isset($_GET['uid']) ? $_GET['uid'] : NULL;
$puid = isset($_GET['puid']) ? $_GET['puid'] : NULL;

if ($uid) {
    $user = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '" . $uid . "'", ARRAY_A)[0];
    $updated = $scdb->query("UPDATE admin_users SET selectMFA = 1 WHERE userID = '" . $uid . "'");
    header('Location: view-users.php');
} elseif ($puid) {
    $user = $scdb->get_results("SELECT * FROM accounts WHERE ID = '" . $puid . "'", ARRAY_A)[0];
    $updated = $scdb->query("UPDATE accounts SET selectMFA = 1 WHERE ID = '" . $puid . "'");
    header('Location: view-accounts.php');
}

// Redirect to view-users.php

exit;
