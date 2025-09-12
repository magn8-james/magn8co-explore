<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

include 'load.php';
include 'send-email.php';


$id = isset($_GET['id']) ? $_GET['id'] : 0;
$cus = getCustomer();
$reason = isset($_POST['reason']) ? $_POST['reason'] : "Reason not provided.";

$user = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $id . "';");

$recruiterID = $scdb->get_var("SELECT resourceID FROM leads WHERE ID = '" . $cus['ID'] . "'");
$recruiterEmail = $scdb->get_var("SELECT emailAddress FROM admin_users WHERE userID = '" . $recruiterID . "'");

// sendDocumentRejectionEmail($cus['ID'], $id, $reason);

$deleted = $scdb->query("UPDATE learner_docs SET active = 0, notes = '" . $reason . "' WHERE ID = '" . $id . "';");
header('Location: view-learner.php');
