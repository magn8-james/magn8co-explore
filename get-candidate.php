<?php
include 'load.php'; 
$cid = isset($_GET['id']) ? $_GET['id'] : 1;
session_start();
$_SESSION['cid'] = $cid;

header('Location: view-candidate.php');
end();