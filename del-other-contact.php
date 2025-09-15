<?php
include 'load.php'; 
$cus = getCustomer();
$id = isset($_GET['ocid']) ? $_GET['ocid'] : 0;
$deleted = $scdb->query("UPDATE other_contacts SET active = 0 WHERE ID = '".$id."'");

header('Location: other-contacts.php');
?>
