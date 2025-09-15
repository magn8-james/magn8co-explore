<?php
include 'load.php';

$pass = password_hash("test123!", PASSWORD_BCRYPT);

$updated = $scdb->query("UPDATE learner_accounts SET learnerPassword = '" . $pass . "' WHERE ID = '3';");