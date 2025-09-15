<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
include 'load.php';

$password = password_hash("123", PASSWORD_BCRYPT);

$updated = $scdb->query("UPDATE learner_accounts SET learnerPassword = '" . $password . "' WHERE learnerID = '20';");
var_dump($updated);