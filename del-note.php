<?php
include 'load.php'; 
$cus = getCustomer();
$id = isset($_GET['tcid']) ? $_GET['tcid'] : 0;
$deleted = $scdb->query("UPDATE customer_notes SET active = 0 WHERE ID = '".$id."'");
$inserted = $scdb->insert('learner_history', [
    'leadID' => $cus['ID'] ?? '', 
    'action' => "Note was deleted from learner", 
    'userID' => $auid ?? ''
]);
header('Location: view-learner.php');
?>
