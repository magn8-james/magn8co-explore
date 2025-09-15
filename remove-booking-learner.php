<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$bid = isset($_GET['bid']) ? $_GET['bid'] : 0;
$lid = isset($_GET['lid']) ? $_GET['lid'] : 0;
$type = isset($_GET['type']) ? $_GET['type'] : 0;

$lids = $scdb->get_var("SELECT learnerIDs FROM bookings WHERE ID = '" . $bid . "';");
$lids = unserialize($lids);
$ids = [];

foreach($lids as $learner)
{
	if ($learner[0] != $lid)
	{
		array_push($ids, [$learner[0]]);
	}
}

$learnerIDs = serialize($ids);

$updated = $scdb->query("UPDATE bookings SET learnerIDs = '" . $learnerIDs . "' WHERE ID = '" . $bid . "';");

$message = 'Learner removed from booking!';

if ($type == 'manual')
{
	header('Location: booking-calendar.php?bid=' . $bid . '&mrmessage=' . $message);
}
else
{
	header('Location: booking-calendar.php?bid=' . $bid . '&rmessage=' . $message);
}

?>