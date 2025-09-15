<?php
include 'load.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;

$updated = $scdb->query("UPDATE leads SET active = 0 WHERE ID = '" . $id . "';");

header('Location: all-learners.php');