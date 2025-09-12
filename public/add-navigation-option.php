<?php
include 'load.php';

$parent = isset($_POST['parentID']) ? addslashes($_POST['parentID']) : 0;

$inserted = $scdb->insert("navigation",
[
    "title" => "",
    "isHeader" => 0,
    "parent" => $parent,
    "ordering" => 100,
    "filepath" => "",
    "active" => 1
]);

echo $scdb->getInsert_Id();