<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

include 'load.php';

$eid = isset($_GET['eid']) ? $_GET['eid'] : 0;
$jid = isset($_GET['jid']) ? $_GET['jid'] : 0;
$did = isset($_GET['did']) ? $_GET['did'] : 0;

$deleted = $scdb->query("UPDATE job_docs SET active = 0 WHERE ID = '" . $did . "';");
header('Location: view-job.php?eid=' . $eid . '&jid=' . $jid);
