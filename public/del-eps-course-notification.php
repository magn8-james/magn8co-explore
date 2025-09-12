<?php
include 'load.php';

$notificationID = isset($_POST['notificationID']) ? $_POST['notificationID'] : 0;

$updated = $scdb->query("UPDATE eps_course_notifications SET active = '0' WHERE ID = '" . $notificationID . "';");

echo true;