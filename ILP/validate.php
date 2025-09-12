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

$id = isset($_GET['id']) ? $_GET['id'] : $_SESSION['nid'];
$learnerCourse = $scdb->get_row("SELECT * FROM learner_courses WHERE startILPLink = '" . $id . "' OR middleILPLink = '" . $id . "' OR endILPLink = '" . $id . "' ORDER BY ILPExpiry DESC;");

if (!$learnerCourse || $learnerCourse->ILPExpiry < time()) 
{
    header("Location: validation-failed.php");
    exit;
}
