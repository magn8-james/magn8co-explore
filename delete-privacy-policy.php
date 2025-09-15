<?php
include 'load.php';
$fid = isset($_GET['fid']) ? $_GET['fid'] : '';

$updated = $scdb->query("UPDATE funders SET privacy_policy = NULL WHERE ID = '" . $fid . "'");
header('Location:view-funder.php');
