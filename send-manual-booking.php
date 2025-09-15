<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
include 'send-email.php';

$bid = isset($_GET['bid']) ? $_GET['bid'] : 0;
$msid = isset($_GET['msid']) ? $_GET['msid'] : 0;
$lid = isset($_GET['lid']) ? $_GET['lid'] : 0;
$type = isset($_GET['type']) ? $_GET['type'] : null;
$view = isset($_GET['viewAs']) ? $_GET['viewAs'] : null;
$day = isset($_GET['day']) ? $_GET['day'] : null;
$manualSlot = isset($_GET['manualSlot']) ? $_GET['manualSlot'] : null;
$time = substr($manualSlot, 0, 5);

$tutor = isset($_GET['tutor']) ? $_GET['tutor'] : $auid;
$bookingComments = isset($_GET['bookingComments']) ? addslashes($_GET['bookingComments']) : '';

$date = new DateTime ($day);
$date = $date->format('Y-m-d');

if ($type == 'rescheduled')
{
	$updated = $scdb->query("UPDATE rescheduled_bookings SET rescheduled = 1 WHERE bid = '" . $bid . "';");
}

$booking = $scdb->get_row("SELECT * FROM bookings WHERE scheduleID = '" . $msid . "';");

$hours = floor($booking->sessionLength / 60);
$mins = $booking->sessionLength % 60;

$hourMins = $hours * 60;
$sessionLength = $hourMins + $mins;

$updated = $scdb->query("UPDATE bookings SET comments = '" . $bookingComments . "' WHERE ID = '" . $booking->ID . "';");

$start = new DateTime ($time);
$startTime = $start->format('H:i');
$endTime = clone($start);
$endTime->add(new DateInterval('PT' . $sessionLength . 'M'));
$endTime = $endTime->format('H:i');

$inserted = $scdb->insert('manual_bookings', 
[
	'userID' => $auid,
	'bid' => $booking->ID,
	'date' => $date,
	'startTime' => $startTime,
	'endTime' => $endTime
]);

sendManualBookingEmail($booking->ID, $lid);

$updated = $scdb->query("UPDATE bookings SET status = 3 WHERE scheduleID = '" . $msid . "';");

$learner = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = '" . $lid . "';");
$message = 'Booking has been sent to ' . stripslashes($learner->firstName) . ' ' . stripslashes($learner->lastName) . '!';

header('Location: booking-calendar.php?viewAs=' . $view . '&mmessage=' . $message);
?>