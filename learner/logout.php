<?php include 'load-learner.php'; 

global $session;
$seg = $session->getSegment('SCAdmin/User');
$seg->set('lid', '');
session_destroy();
header('Location: index.php');