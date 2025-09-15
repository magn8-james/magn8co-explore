<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$bid = isset($_GET['bid']) ? addslashes($_GET['bid']) : null;
$lid = isset($_GET['lid']) ? addslashes($_GET['lid']) : null;
$view = isset($_GET['view']) ? addslashes($_GET['view']) : null;
$page = isset($_GET['page']) ? addslashes($_GET['page']) : null;

$updated = $scdb->query("UPDATE confirmed_bookings SET attended = 1 WHERE bid = '" . $bid . "';");

header('Location: ' . $page . '.php?bid=' . $bid . '&lid=' . $lid . '&view=' . $view);
?>