<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
include 'send-email.php';

$sid = isset($_GET['sid']) ? $_GET['sid'] : 0;

$bookings = $scdb->get_results("SELECT * FROM bookings WHERE scheduleID = '" . $sid . "' AND status = 2;");

foreach($bookings as $bk)
{
	sendBookingEmail($bk->ID, $bk->learnerID);
}

$updated = $scdb->query("UPDATE bookings SET status = 3 WHERE scheduleID = '" . $sid . "';");

$message = 'Booking has been sent to the attached learners!';

header('Location: booking-calendar.php?smessage=' . $message);

?>