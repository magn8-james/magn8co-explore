<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$bid = isset($_GET['bid']) ? addslashes($_GET['bid']) : null;
$lid = isset($_GET['lid']) ? addslashes($_GET['lid']) : null;
$type = isset($_GET['type']) ? addslashes($_GET['type']) : null;
$view = isset($_GET['view']) ? addslashes($_GET['view']) : null;

$lastSID = $scdb->get_var("SELECT scheduleID FROM bookings ORDER BY scheduleID DESC;");
if (!$lastSID)
{
	$sid = 1;
}
else
{
	$sid = $lastSID + 1;
}

$booking = $scdb->get_row("SELECT * FROM bookings WHERE ID = '" . $bid . "';");

$inserted = $scdb->insert('bookings', 
[
	'userID' => $auid,
	'scheduleID' => $sid,
	'learnerID' => $lid,
	'sessionLength' => $booking->sessionLength,
	'comments' => $booking->comments,
	'status' => 1
]);

$rescheduleID = $scdb->getInsert_Id();

$updated = $scdb->query("UPDATE rescheduled_bookings SET rescheduled = 1 WHERE bid = '" . $bid . "';");

$updated = $scdb->query("UPDATE bookings SET status = 7, rescheduleID = '" . $rescheduleID . "' WHERE ID = '" . $bid . "';");

header('Location: booking-calendar.php?sid=' . $sid . '&viewAs=' . $view);

?>