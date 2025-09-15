<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
include 'send-email.php';

$bid = isset($_GET['bid']) ? addslashes($_GET['bid']) : null;
$lid = isset($_GET['lid']) ? addslashes($_GET['lid']) : null;
$type = isset($_GET['type']) ? addslashes($_GET['type']) : null;
$view = isset($_GET['view']) ? addslashes($_GET['view']) : null;
$comments = isset($_GET['cancelComments']) ? addslashes($_GET['cancelComments']) : null;

$learner = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = '" . $lid . "';");

if ($type == "confirmed")
{
	$cf = $scdb->get_row("SELECT * FROM confirmed_bookings WHERE bid = '" . $bid . "';");

	$date = new DateTime ($cf->date);
	$date = $date->format('d/m/Y');
	$start = new DateTime ($cf->startTime);
	$start = $start->format('H:i');

	sendBookingCancelEmail($bid, $lid, $comments);

	$message = 'Booking for ' . $learner->firstName . " " . $learner->lastName . " on " . $date . " at " . $start . " cancelled!";
}
else
{
	sendBookingCancelEmail($bid, $lid, $comments);

	$message = 'Booking for ' . $learner->firstName . " " . $learner->lastName . " cancelled!";
}

$updated = $scdb->query("UPDATE bookings SET status = '6', cancelComments = '" . $comments . "' WHERE ID = '" . $bid . "';");


header('Location: booking-calendar.php?viewAs=' . $view . '&cmessage=' . $message);

?>