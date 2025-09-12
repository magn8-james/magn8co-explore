<?php
include 'load.php';

$learnerID = isset($_POST['learnerID']) ? $_POST['learnerID'] : 0;
$listID = isset($_POST['listID']) ? $_POST['listID'] : 0;

if ($learnerID != 0 && $listID != 0)
{
    $tel = $scdb->get_var("SELECT tel FROM leads WHERE ID = '" . $learnerID . "';");
    $tel = formatNumber($tel);

    if ($tel != "" || $tel != "+44")
    {
        $inserted = $scdb->insert("sms_campaign_list_contacts",
        [
            "listID" => $listID,
            "learnerID" => $learnerID,
            "number" => $tel,
            "addedBy" => $auid,
            "addedAt" => time()
        ]);
    }

    $name = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = '" . $learnerID . "';");
    $name = $name->firstName . " " . $name->lastName;

    $object = (object)
    [
        "name" => $name,
        "number" => $tel
    ];

    echo json_encode($object);
}
else
{
    echo false;
}