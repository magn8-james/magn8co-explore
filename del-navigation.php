<?php
include 'load.php';

$ID = isset($_POST['ID']) ? addslashes($_POST['ID']) : 0;

$inserted = $scdb->query("DELETE FROM navigation WHERE ID = '" . $ID . "';");

echo true;