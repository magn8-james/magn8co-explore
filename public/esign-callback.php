<?php
include "load.php";
include "load-esign.php";

$code = $_GET['code'];

if($_GET['error_description']) {
    die(ucfirst($_GET['error_description']));
}

$_SESSION['accessToken'] = $token = generate_access_token();

header('Location: send-to-esign.php');

