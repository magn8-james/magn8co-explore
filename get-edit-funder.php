<?php
include 'load.php'; 
$id = isset($_GET['id']) ? $_GET['id'] : 1;

session_start();
$_SESSION['fid'] = $id;

header('Location: edit-funder.php');
end();