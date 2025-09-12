<?php
/* error_reporting(E_ALL);
 ini_set("display_errors", 1);*/
define('PATH', dirname(__FILE__, 2));
require_once PATH.'/vendor/autoload.php';
require_once PATH.'/inc/connection.php';
require_once PATH.'/inc/session.php';
require_once PATH.'/inc/functions.php';
//require_once PATH.'/send-email.php';
session_start();
$bid = isset($_GET['bid']) ? $_GET['bid'] : $_SESSION['bid'];
$_SESSION['bid'] = $bid;
$lid = isset($_GET['lid']) ? $_GET['lid'] : $_SESSION['lid'];
$_SESSION['lid'] = $lid;
$type = isset($_GET['type']) ? $_GET['type'] : null;
$_SESSION['type'] = $type;
$details = $scdb->get_row("SELECT * FROM bookings WHERE ID = '" . $bid . "';");
date_default_timezone_set('Europe/London');
if(!isset($details))
{
    header("Location: validation-failed.php");
}

?>