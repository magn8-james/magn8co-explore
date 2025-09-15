<?php
include 'load.php';

$exists = $scdb->get_var("SELECT ID FROM pics_export WHERE leadID = '" . $_POST['learnerID'] . "';");

if ($exists)
{
    $updated = $scdb->query("
        UPDATE pics_export
        SET
            doNotExportTag = '" . addslashes($_POST['dneVal']) . "'
        WHERE leadID = '" . $_POST['learnerID'] . "';");
}
else
{
    $inserted = $scdb->insert('pics_export',
    [
        'leadID' => $_POST['learnerID'],
        'doNotExportTag' => addslashes($_POST['dneVal'])
    ]);
}

$inserted = $scdb->insert('learner_history',
[
    'leadID' => $_POST['learnerID'],
    'action' => "Do Not Export changed to " . addslashes($_POST['dneVal']) . "",
    'userID' => $auid
]);

echo true;