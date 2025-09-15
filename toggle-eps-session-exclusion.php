<?php
include 'load.php';

$sessionID = isset($_POST['sessionID']) ? $_POST['sessionID'] : 0;
$learnerID = isset($_POST['learnerID']) ? $_POST['learnerID'] : 0;

$excluded = $scdb->get_var("SELECT excluded FROM eps_cohort_sessions WHERE ID = '" . $sessionID . "';");
$excluded = unserialize($excluded);

$excluded = is_array($excluded) ? $excluded : [];

if (in_array($learnerID, $excluded))
{
    $key = array_search($learnerID, $excluded);
    unset($excluded[$key]);

    $excluded = serialize($excluded);
    $updated = $scdb->query("UPDATE eps_cohort_sessions SET excluded = '" . $excluded . "' WHERE ID = '" . $sessionID . "';");

    echo "Attending";
}
else
{
    $excluded[] = $learnerID;
    
    $excluded = serialize($excluded);
    $updated = $scdb->query("UPDATE eps_cohort_sessions SET excluded = '" . $excluded . "' WHERE ID = '" . $sessionID . "';");

    echo "Excluded";
}