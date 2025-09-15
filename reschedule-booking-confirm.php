<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$bid = isset($_GET['bid']) ? addslashes($_GET['bid']) : 0;
$lid = isset($_GET['lid']) ? addslashes($_GET['lid']) : 0;
$type = isset($_GET['type']) ? addslashes($_GET['type']) : null;
$view = isset($_GET['view']) ? addslashes($_GET['view']) : null;

$learner = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $lid . "';");
$booking = $scdb->get_row("SELECT * FROM bookings WHERE ID = '" . $bid . "';");

$agent = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $booking->userID . "';");
$agentName = $agent->firstName . " " . $agent->lastName;

$bookingStatus = $scdb->get_var("SELECT status FROM booking_status WHERE ID = '" . $booking->status . "';");

$hours = floor($booking->sessionLength / 60);
$mins = $booking->sessionLength % 60;
if ($hours > 0)
{
	$sessionLength = $hours . " hour(s), " . $mins . " minutes";
}
else
{
	$sessionLength = $mins . " minutes";
}

$rescheduleTitle = $learner->firstName . " " . $learner->lastName;

$confirmed = null;
if ($type == "confirmed")
{
	$cf = $scdb->get_row("SELECT * FROM confirmed_bookings WHERE bid = '" . $bid . "';");

	$date = new DateTime ($cf->date);
	$date = $date->format('d/m/Y');
	$start = new DateTime ($cf->startTime);
	$start = $start->format('H:i');
	$end = new DateTime ($cf->endTime);
	$end = $end->format('H:i');

	$confirmed = 1;
}

$rescheduled = null;
if ($type == "rescheduled")
{
	$rs = $scdb->get_row("SELECT * FROM rescheduled_bookings WHERE bid = '" . $bid . "';");

	$rescheduled = 1;
}

?>
<body style="background:#a2c1e2;">
	
	<div class="card">
		<div class="card-body">
			<div class="policy_side">
				<h4 class="card-title section_title">Reschedule Booking for <?php echo $rescheduleTitle; ?> </h4>
				<?php
					if ($view != $auid)
					{
				?>
						<p><strong>Booking Agent:</strong> <?php echo $agentName; ?></p>
				<?php
					}
				?>
				<p><strong>Status:</strong> <?php echo $bookingStatus; ?></p>
				<?php
					if ($confirmed)
					{
				?>
						<p><strong>Booking Date:</strong> <?php echo $date; ?></p>
						<p><strong>Start Time:</strong> <?php echo $start; ?></p>
				<?php
					}
				?>
				<p><strong>Booking Length:</strong> <?php echo $sessionLength; ?></p>
				<?php 
					if ($confirmed)
					{
				?>
						<p><strong>Expected End Time:</strong> <?php echo $end; ?></p>
				<?php
					}
				?>
				<p><strong>Booking Comments:</strong> <?php echo $booking->comments; ?></p>
				<?php
					if ($rescheduled)
					{
				?>
						<p><strong>Reschedule Comments:</strong> <?php echo $rs->comments; ?></p>
				<?php
					}
				?>
				<div class="row">
					<form action="reschedule-booking.php">
						<input type="hidden" name="bid" value="<?php echo $bid;?>">
						<input type="hidden" name="lid" value="<?php echo $lid;?>">
						<input type="hidden" name="type" value="<?php echo $type;?>">
						<input type="hidden" name="view" value="<?php echo $view;?>">
						<button type="submit" class="btn btn-md btn-success mt-4 ml-2">Schedule New Booking</button>
					</form>
					<form action="booking-calendar.php">
						<input type="hidden" name="bk" value="manual">
						<input type="hidden" name="bid" value="<?php echo $bid;?>">
						<input type="hidden" name="type" value="<?php echo $type;?>">
						<input type="hidden" name="viewAs" value="<?php echo $view;?>">
						<button type="submit" class="btn btn-md btn-info mt-4 ml-2">Manually Reschedule</button>
					</form>
					<form action="booking-calendar.php">
						<input type="hidden" name="bid" value="<?php echo $bid;?>">
						<input type="hidden" name="lid" value="<?php echo $lid;?>">
						<input type="hidden" name="type" value="<?php echo $type;?>">
						<input type="hidden" name="viewAs" value="<?php echo $view;?>">
						<button type="submit" class="btn btn-md btn-danger mt-4 ml-2">Cancel</button>
					</form>
				</div>
			</div>
		</div>
	</div>
	
	<script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
	<script>$("[data-toggle=tooltip").tooltip();</script>
</body>