<?php
include 'load-learner.php'; 
define('PATH', dirname(__FILE__));
require_once PATH.'/vendor/autoload.php';
require_once PATH.'/inc/connection.php';
require_once PATH.'/inc/session.php';
require_once PATH.'/inc/functions.php';

$newPassword = password_hash("JvH3XWiHr4avQBa!");
$updated = $scdb->query("UPDATE learner_accounts SET password = '" . $newPassword . "' WHERE ID = '1';");

?>