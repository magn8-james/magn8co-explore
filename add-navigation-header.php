<?php
include 'load.php';

$inserted = $scdb->insert("navigation",
[
    "title" => "",
    "isHeader" => 1,
    "parent" => 0,
    "ordering" => 100,
    "filepath" => "",
    "active" => 1
]);

echo $scdb->getInsert_Id();