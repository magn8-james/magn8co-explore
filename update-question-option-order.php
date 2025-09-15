<?php
include 'load.php';

$questionID = isset($_POST['questionID']) ? addslashes($_POST['questionID']) : 0;
$order = isset($_POST['order']) ? $_POST['order'] : [];

foreach ($order as $key => $option) 
{
    $updated = $scdb->query("UPDATE ia_question_options SET ordering = '" . $key . "' WHERE ID = '" . $option . "';");
}

echo true;