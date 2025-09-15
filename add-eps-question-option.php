<?php
include 'load.php';

$questionID = isset($_POST['ID']) ? $_POST['ID'] : 0;

$inserted = $scdb->insert("eps_knowledge_options",
[
    "questionID" => $questionID,
    "name" => "",
    "correct" => 2
]);

echo $scdb->getInsert_Id();