<?php
include 'load.php';

$openChats = $scdb->get_var("SELECT smsChats FROM admin_users WHERE userID = '" . $_SESSION['auid'] . "';");
$openChats = unserialize($openChats);
$openChats = is_array($openChats) ? $openChats : [];

if (($key = array_search($_POST['conversationID'], $openChats)) !== false)
{
    unset($openChats[$key]);
}

$openChats = serialize($openChats);
$updated = $scdb->query("UPDATE admin_users SET smsChats = '" . $openChats . "' WHERE userID = '" . $_SESSION['auid'] . "';");

echo true;