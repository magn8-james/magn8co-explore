<?php
include 'load.php';

$eid = isset($_GET['eid']) ? $_GET['eid'] : 0;
$did = isset($_GET['did']) ? $_GET['did'] : 0;

$deleted = $scdb->query("UPDATE employer_documents SET active = 0 WHERE ID = '" . $did . "';");
// setcookie("activeTabEmp", "documents");
header('Location: view-employer.php?eid=' . $eid);
