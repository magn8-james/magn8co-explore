<?php
include 'load.php';
$id = isset($_GET['id']) ? $_GET['id'] : 1;
$target = isset($_GET['target']) ? $_GET['target'] : 1;

session_start();
$_SESSION['fid'] = $id;
if ($target == "edit") {
    header('Location: edit-funder.php?id=' . $id);
} else {
    header('Location: view-funder.php');
};
