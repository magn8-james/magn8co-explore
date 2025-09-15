<?php
include 'load.php';
$id = isset($_GET['pid']) ? $_GET['pid'] : 0;
$deleted = $scdb->query("UPDATE referral_partners SET active = 0 WHERE ID = '" . $id . "'");
header('Location: referral-partners.php');
