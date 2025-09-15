<?php
include 'load.php';
$s = isset($_GET['s']) ? $_GET['s'] : 1;
$cid = isset($_GET['id']) ? $_GET['id'] : 1;
session_start();
$_SESSION['s'] = $s;
$_SESSION['cid'] = $cid;

FunkyAssInsert($cid);


header('Location: view-learner.php');
end();
