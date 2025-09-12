<?php
include 'load.php';

$questionID = isset($_POST['ID']) ? $_POST['ID'] : 0;

$updated = $scdb->query("UPDATE eps_knowledge_questions SET active = '0' WHERE ID = '" . $questionID . "';");

echo true;