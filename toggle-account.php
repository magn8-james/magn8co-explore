<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$id = isset($_GET['id']) ? $_GET['id'] : NULL;
$a = (int)!$scdb->get_var("SELECT active FROM accounts WHERE ID = $id");
$updated = $scdb->query("UPDATE accounts SET active = $a WHERE ID = '".$id."'");
header('Location: view-accounts.php');
end;
?>