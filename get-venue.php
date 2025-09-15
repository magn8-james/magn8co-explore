<?php
include 'load.php'; 
$vid = isset($_GET['id']) ? $_GET['id'] : 1;
session_start();
$_SESSION['vid'] = $vid;
header('Location: view-venue.php');
end();