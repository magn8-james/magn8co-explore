<?php
include 'load.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    $id = intval($_POST['id']) ?? 0;

    $update = $scdb->query("UPDATE off_the_job_learner_answers SET evidenceStatus = 'Rejected' WHERE ID = '" . $id . "';");

    if ($update)
    {
        echo 'success';
    } 
    else 
    {
        echo $id;
    }
}
