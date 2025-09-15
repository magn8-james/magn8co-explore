<?php
include 'load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=all_client_tickets.csv');

// Ensure the query orders the learners alphabetically by their name
$baseQuery = "
    SELECT
        st.title,
        CASE
            WHEN st.public = 1 THEN 
                CASE
                    WHEN st.publicStatus IN (5, 6, 7, 8) THEN 'Complete'
                    WHEN st.publicStatus IN (1, 2, 3, 4) THEN 'Pending'
                END
            WHEN st.public != 1 THEN 
                CASE
                    WHEN st.statusID IN (6, 7) THEN 'Complete'
                    WHEN st.statusID IN (1, 2) THEN 'Pending'
                    WHEN st.statusID IN (3, 4, 5, 8) THEN 'Waiting on Client'
                END
        END AS `status`,
        CASE
            WHEN st.public != 1 AND st.statusID IN (6, 7) THEN
                CASE
                    WHEN st.completedAt IS NOT NULL AND st.completedAt != 0 THEN DATE_FORMAT(FROM_UNIXTIME(st.completedAt), '%d/%m/%Y')
                    WHEN st.statusChange IS NOT NULL AND st.statusChange != 0 THEN DATE_FORMAT(FROM_UNIXTIME(st.statusChange), '%d/%m/%Y')
                    ELSE 'Not Captured'
                END
            WHEN st.public = 1 AND st.publicStatus IN (6, 7, 8) THEN
                CASE
                    WHEN st.completedAt IS NOT NULL AND st.completedAt != 0 THEN DATE_FORMAT(FROM_UNIXTIME(st.completedAt), '%d/%m/%Y')
                    WHEN st.statusChange IS NOT NULL AND st.statusChange != 0 THEN DATE_FORMAT(FROM_UNIXTIME(st.statusChange), '%d/%m/%Y')
                    ELSE 'Not Captured'
                END
            ELSE 'Outstanding'
        END AS `completed`
    FROM supportTickets AS st
    LEFT JOIN supportPublicStatus AS pbS ON st.publicStatus = pbS.ID
    LEFT JOIN supportStatuses AS prS ON st.statusID = prS.ID
    WHERE st.clientID = 11 AND st.ID NOT IN (154, 1129, 1130, 1132, 1133, 1134)
    ORDER BY st.ID ASC
";

$tickets = $demodb->get_results($baseQuery);

$output = fopen('php://output', 'w');
fputcsv($output, array(
    'Title',
    'Status',
    'Completed'
));

foreach ($tickets as $ticket) {
    fputcsv($output, 
        array(
            stripslashes($ticket->title),
            stripslashes($ticket->status),
            stripslashes($ticket->completed)
        )
    );
}

fclose($output);
?>