<?php
include 'load.php';

$learners = $scdb->get_results("SELECT ID, tel FROM leads;");

foreach ($learners as $learner)
{
    $newNumber = str_replace("+44", "0", $learner->tel);
    $newNumber = str_replace(" ", "", $newNumber);

    $updated = $scdb->query("UPDATE leads SET tel = '" . $newNumber . "' WHERE ID = '" . $learner->ID . "';");
}

echo "DONE";