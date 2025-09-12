<?php
define('PATH', dirname(__FILE__, 2));
include PATH . "/load_api.php";
include PATH . "/send-email.php";


// Fetch up to 300 emails from the bulk_emails_queue where emailStatus = 'In Queue'
$emailsToSend = $scdb->get_results("
    SELECT * FROM bulk_emails_queue 
    WHERE emailStatus = 'In Queue' 
    ORDER BY ID ASC 
    LIMIT 300
");

if ($emailsToSend) {
    foreach ($emailsToSend as $emailQueueEntry) {

        //fetch the email template from emails table
        $emailRecord = $scdb->get_row("SELECT * FROM emails WHERE ID = '" . $emailQueueEntry->emailID . "'");
        $leadID = $emailQueueEntry->leadID;
        $emailID = $emailQueueEntry->emailID;
        $queueID = $emailQueueEntry->ID;
        $groupID = $emailQueueEntry->emailGroupID; //group ID from queue


        if ($leadID && $emailRecord) {

            //send the email
            sendEmail($leadID, null, $emailID);

            //update the emailStatus to 'Sent' in the queue
            $scdb->query("UPDATE bulk_emails_queue SET emailStatus = 'Sent' WHERE ID = $queueID");
        } else {

            continue;
        }
    }
}
