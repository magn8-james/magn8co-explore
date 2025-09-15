<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$isAvailable = $scdb->get_var("SELECT availableRecruiter FROM admin_users WHERE userID = '" . $id . "';");
$available = $isAvailable == 1 ? 0 : 1;
$updated = $scdb->query("UPDATE admin_users SET availableRecruiter = '" . $available . "' WHERE userID = '" . $id . "';");
header('Location: view-users.php');