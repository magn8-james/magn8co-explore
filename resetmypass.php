<?php
include "load.php";

$password = password_hash("JvH3XWiHr4avQBa!", PASSWORD_BCRYPT);

$update = $scdb->query("UPDATE learner_accounts SET learnerPassword = '" . $password . "';");