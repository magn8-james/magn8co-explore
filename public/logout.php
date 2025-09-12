<?php include 'load.php'; 

global $session;
$seg = $session->getSegment('SCAdmin/User');
$seg->set('userID', '');
$seg->set('userLevel', '');
session_destroy();
header('Location: login.php');

