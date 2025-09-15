<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);
include 'load_api.php';
$campaign = $scdb->get_row("SELECT * FROM recruiting_campaigns WHERE ID = '1';");
if ($campaign)
{
    $foundUser = 0;
    $foundUsers = [];
    $users = unserialize($campaign->allUsers);
    foreach ($users as $userID) 
    {
        $activeCheck = $scdb->get_var("SELECT availableRecruiter FROM admin_users WHERE userID = '" . $userID . "' AND (departments LIKE '%27%' OR departments LIKE '%28%');");
        if ($activeCheck == 1)
        {
            array_push($foundUsers, $userID);
            if ($userID > $campaign->lastUser && ($userID < $foundUser || $foundUser == 0)) 
            {
                $foundUser = $userID;
            }
        }
    }

    if ($foundUser == 0 && count($foundUsers) >= 1) 
    {
        $foundUser = min($foundUsers);
    }

    $updated = $scdb->query("UPDATE recruiting_campaigns SET
        lastUser = '" . $foundUser . "'
        WHERE ID = '" . $campaign->ID . "';"
    );
}

var_dump($foundUsers, $foundUser, $campaign->ID);