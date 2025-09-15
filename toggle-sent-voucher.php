<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$cus = getCustomer();
$id = isset($_GET['id']) ? $_GET['id'] : "0";
$updated = $scdb->query("UPDATE leads SET referredVoucher = '1' WHERE ID = '" . $id . "'");
$inserted = $scdb->insert('learner_history', ['leadID' => $cus['ID'], 'action' => "Referral voucher sent", 'userID' => $auid]);
header('Location: view-learner.php');
