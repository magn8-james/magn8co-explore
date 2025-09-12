<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load-hub.php'; 
$id = isset($_GET['uid']) ? $_GET['uid'] : NULL;
$clientID = isset($_GET['cid']) ? $_GET['cid'] : NULL;

switch ($clientID)
{
    case 1:
        $users = $b2db->query("UPDATE admin_users SET active = '0' WHERE userID = '".$id."'");
        break;
    case 2:
        $users = $cvdb->query("UPDATE admin_users SET active = '0' WHERE userID = '".$id."'");
        break;
    case 3:
        $users = $fsdb->query("UPDATE admin_users SET active = '0' WHERE userID = '".$id."'");
        break;
    case 4:
        $users = $hsdb->query("UPDATE admin_users SET active = '0' WHERE userID = '".$id."'");
        break;
    case 5:
        $users = $obdb->query("UPDATE admin_users SET active = '0' WHERE userID = '".$id."'");
        break;
    case 6:
        $users = $pedb->query("UPDATE admin_users SET active = '0' WHERE userID = '".$id."'");
        break;
    case 8:
        $users = $scdb->query("UPDATE admin_users SET active = '0' WHERE userID = '".$id."'");
        break;
    case 9:
        $users = $dgdb->query("UPDATE admin_users SET active = '0' WHERE userID = '".$id."'");
        break;
    case 10:
        $users = $ftdb->query("UPDATE admin_users SET active = '0' WHERE userID = '".$id."'");
        break;
}

header('Location: view-client.php?id=' . $clientID);