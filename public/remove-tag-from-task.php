<?php
include 'load.php';

$tid = isset($_GET['tid']) ? $_GET['tid'] : 0;
$id = isset($_GET['id']) ? $_GET['id'] : 0;

if ($tid != 0 && $id != 0)
{
    $deleted = $scdb->query("DELETE FROM task_tags WHERE ID = '" . $id . "';");
}

header("Location: view-eps-task.php?tid=" . $tid);