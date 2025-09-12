<?php
define('PATH', dirname(__FILE__, 2));
include PATH . "/load_api_nc.php";

// Fetch up to 300 learners from the bulk_action_queue where changeStatus = 'In Queue'
$learnersToUpdate = $scdb->get_results("SELECT * FROM bulk_action_queue WHERE changeStatus = 'In Queue' ORDER BY ID ASC LIMIT 300;");

if ($learnersToUpdate)
{
    foreach ($learnersToUpdate as $statusQueueEntry)
    {
        $queueID = $statusQueueEntry->ID;
        $leadID = $statusQueueEntry->leadID;
        $groupID = $statusQueueEntry->statusGroupID; //group ID from queue
        $newVal = $statusQueueEntry->newVal;
        $userID =  $statusQueueEntry->userID;
        $actionType =  $statusQueueEntry->actionType;

        if ($leadID)
        {
            if ($actionType == 'status')
            {
                $newval = (int)$newVal;
                $currentStatus = $scdb->get_var("SELECT s.status FROM status AS s LEFT JOIN leads AS l ON l.status = s.ID WHERE l.ID = '" . $leadID . "';");
                $newStatus = $scdb->get_var("SELECT status FROM status WHERE ID = '" . $newVal . "';");

                // Change Learner Status
                $updated = $scdb->query("UPDATE leads SET status = '" . $newVal . "' WHERE ID = '" . $leadID . "';");
                $inserted = $scdb->insert('learner_history',
                [
                    'leadID' => $leadID,
                    'action' => 'Status changed from ' . $currentStatus . ' to ' . $newStatus . ' via Bulk Action',
                    'userID' => $userID
                ]);

                //update the changeStatus to 'Changed' in the queue
                $scdb->query("UPDATE bulk_action_queue SET changeStatus = 'Changed' WHERE ID = '" . $queueID . "'");
            }
            if ($actionType == 'learnerOwner')
            {
                $newval = (int)$newVal;
                $currentOwner = $scdb->get_var("SELECT CONCAT(au.firstName, ' ', au.lastName) AS `name` FROM admin_users AS au LEFT JOIN leads AS l ON l.resourceID = au.userID WHERE l.ID = '" . $leadID . "';");
                $newOwner = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS `name` FROM admin_users WHERE userID = '" . $newVal . "';");

                // Change Learner Owner
                $updated = $scdb->query("UPDATE leads SET resourceID = '" . $newVal . "' WHERE ID = '" . $leadID . "';");
                $inserted = $scdb->insert('learner_history',
                [
                    'leadID' => $leadID,
                    'action' => 'Learner Owner changed from ' . $currentOwner . ' to ' . $newOwner . ' via Bulk Action',
                    'userID' => $userID
                ]);

                //update the changeStatus to 'Changed' in the queue
                $scdb->query("UPDATE bulk_action_queue SET changeStatus = 'Changed' WHERE ID = '" . $queueID . "'");
            }
            if ($actionType == 'area')
            {
                $currentArea = $scdb->get_var("SELECT learnerLocation FROM leads WHERE l.ID = '" . $leadID . "';");

                // Change Learner Owner
                $updated = $scdb->query("UPDATE leads SET learnerLocation = '" . $newVal . "' WHERE ID = '" . $leadID . "';");
                $inserted = $scdb->insert('learner_history',
                [
                    'leadID' => $leadID,
                    'action' => 'Learner Location changed from ' . $currentArea . ' to ' . $newVal . ' via Bulk Action',
                    'userID' => $userID
                ]);

                //update the changeStatus to 'Changed' in the queue
                $scdb->query("UPDATE bulk_action_queue SET changeStatus = 'Changed' WHERE ID = '" . $queueID . "'");
            }
            if ($actionType == 'sourceUser')
            {
                $newval = (int)$newVal;
                $currentSourceUser = $scdb->get_var("SELECT CONCAT(au.firstName, ' ', au.lastName) AS `name` FROM admin_users AS au LEFT JOIN leads AS l ON l.sourceUser = au.userID WHERE l.ID = '" . $leadID . "';");
                $newSourceUser = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS `name` FROM admin_users WHERE userID = '" . $newVal . "';");

                // Change Learner Owner
                $updated = $scdb->query("UPDATE leads SET resourceID = '" . $newVal . "' WHERE ID = '" . $leadID . "';");
                $inserted = $scdb->insert('learner_history',
                [
                    'leadID' => $leadID,
                    'action' => 'Learner Owner changed from ' . $currentOwner . ' to ' . $newOwner . ' via Bulk Action',
                    'userID' => $userID
                ]);

                //update the changeStatus to 'Changed' in the queue
                $scdb->query("UPDATE bulk_action_queue SET changeStatus = 'Changed' WHERE ID = '" . $queueID . "'");
            }
        }
        else
        {
            continue;
        }
    }
}