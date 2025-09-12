<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
define('PATH', dirname(__FILE__, 2));
require_once PATH . '/vendor/autoload.php';
require_once PATH . '/inc/connection.php';
require_once PATH . '/inc/session.php';
require_once PATH . '/inc/functions.php';
require_once PATH . '/send-email.php';
session_start();
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$check = hexdec(substr($id, -1));
$length = substr($id, 0, 1);
$lid = substr($id, $check, $length);

$link = $scdb->get_var("SELECT seclink FROM leads WHERE ID = " . $lid . ";");
$_SESSION['onboardingID'] = $lid;

// var_dump($id);
// var_dump($link);

if (!($link && $link == $id)) {
    header("Location: validation-failed.php");
}
