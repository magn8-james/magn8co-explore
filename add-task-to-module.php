<?php
include 'load.php';

$tid = isset($_GET['tid']) ? $_GET['tid'] : 0;
$mid = isset($_GET['mid']) ? $_GET['mid'] : 0;

if ($tid != 0 && $mid != 0)
{
    $inserted = $scdb->insert("module_tasks",
    [
        "moduleID" => $mid,
        "taskID" => $tid
    ]);
}

header("Location: view-eps-module.php?caid=" . $mid);