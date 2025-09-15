<?php
include 'load.php';
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$archived = $scdb->query("UPDATE leads SET active = 0 WHERE ID = '" . $id . "'");
header('Location: get-learner.php?id=' . $id);
