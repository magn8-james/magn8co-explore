<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load-hub.php'; 

$seg = $session->getSegment('SCAdmin/User');
$seg->set('page', $_POST['pageName']);