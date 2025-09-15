<?php
include 'load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="data.csv"');

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $_GET['cid'] . "';");
$learnerName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) FROM leads WHERE ID = '" . $learnerCourse->learnerID . "';");

$output = fopen('php://output', 'w');

$messages = $scdb->get_results("SELECT * FROM learner_tasks lt LEFT JOIN learner_messages lm ON lt.ID = lm.learnerTask WHERE lt.learnerCourseID = '" . $learnerCourse->ID . "' AND lm.ID IS NOT NULL ORDER BY lm.ID DESC;");

fputcsv($output, ["Message", "Sent By", "Sent At"]);

foreach ($messages as $message) 
{
    $senderName = $message->fromLearner == 1 ? $senderName = $learnerName : $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) FROM admin_users WHERE userID = '" . $message->senderID . "';");

    fputcsv($output, [strip_tags($message->body), $senderName, date("jS M Y \a\\t H:i", $message->timeSent)]);
}

fclose($output);

header("Location: view-learner-overview.php?cid=" . $learnerCourse->ID . "&tab=chat");