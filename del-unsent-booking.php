<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$sid = isset($_GET['sid']) ? addslashes($_GET['sid']) : null;
$view = isset($_GET['viewAs']) ? addslashes($_GET['viewAs']) : null;

$deleted = $scdb->query("DELETE FROM bookings WHERE scheduleID = '" . $sid . "';");

$message = 'Unsent Booking has been Deleted.';

header('Location: booking-calendar.php?viewAs=' . $view . '&udmessage=' . $message);

?>