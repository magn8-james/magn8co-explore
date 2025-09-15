<?php
include 'load.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    $id = intval($_POST['id']) ?? 0;

    $result = $scdb->query("UPDATE off_the_job_learner_answers SET evidenceStatus = 'Approved' WHERE ID = '" . $id . "';");

    if ($result) 
    {
        echo 'success';
    }
    else 
    {
        echo $id;
    }
}