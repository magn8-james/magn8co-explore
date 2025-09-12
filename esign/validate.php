<?php
/* error_reporting(E_ALL);
 ini_set("display_errors", 1);*/
define('PATH', dirname(__FILE__, 2));
define('FILEPATH', "/home/magn8co/files/launch");
require_once PATH.'/vendor/autoload.php';
require_once PATH.'/inc/connection.php';
require_once PATH.'/inc/session.php';
require_once PATH.'/inc/functions.php';
//require_once PATH.'/send-email.php';
session_start();
$id = isset($_GET['id']) ? $_GET['id'] : $_SESSION['nid'];
$_SESSION['nid'] = $id;
$sec = isset($_GET['sec']) ? $_GET['sec'] : $_SESSION['sid'];
$_SESSION['sid'] = $sec;
$details = $scdb->get_row("SELECT * FROM esign_details WHERE docID = '" . $id . "' AND seclink = '" . $sec . "';");
date_default_timezone_set('Europe/London');
if(!isset($details))
{
    header("Location: validation-failed.php");
}

?>