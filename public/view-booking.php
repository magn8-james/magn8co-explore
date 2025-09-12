<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$bid = isset($_GET['bid']) ? addslashes($_GET['bid']) : 0;
$lid = isset($_GET['lid']) ? addslashes($_GET['lid']) : 0;
$type = isset($_GET['type']) ? addslashes($_GET['type']) : null;
$view = isset($_GET['view']) ? addslashes($_GET['view']) : null;
$manual = isset($_GET['manual']) ? addslashes($_GET['manual']) : null;
$page = isset($_GET['page']) ? addslashes($_GET['page']) : null;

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

$title = $learner->firstName . " " . $learner->lastName;

$confirmed = null;
$confirmCheck = $scdb->get_row("SELECT * FROM confirmed_bookings WHERE bid = '" . $bid . "';");
if ($confirmCheck)
{

	$date = new DateTime ($confirmCheck->date);
	$date = $date->format('d/m/Y');
	$start = new DateTime ($confirmCheck->startTime);
	$start = $start->format('H:i');
	$end = new DateTime ($confirmCheck->endTime);
	$end = $end->format('H:i');

	$confirmed = 1;
}

if ($manual)
{
	$mBooking = $scdb->get_row("SELECT * FROM manual_bookings WHERE bid = '" . $bid . "';");
	$mDate = new DateTime ($mBooking->date);
	$mDate = $mDate->format('d/m/Y');
	$mStart = new DateTime ($mBooking->startTime);
	$mStart = $mStart->format('H:i');
	$mEnd = new DateTime ($mBooking->endTime);
	$mEnd = $mEnd->format('H:i');
}

$rescheduled = null;
$rescheduleCheck = $scdb->get_row("SELECT * FROM rescheduled_bookings WHERE bid = '" . $bid . "';");
if ($rescheduleCheck)
{
	$rescheduled = 1;
}

if ($type == 'cancelled')
{
	$typeTitle = 'Cancelled';
}
if ($type == 'previous')
{
	$typeTitle = 'Previous';
}
if ($type == 'unsent')
{
	$typeTitle = 'Unsent';
}
if ($type == 'pending')
{
	$typeTitle = 'Pending';
}
if ($type == 'rescheduled')
{
	$typeTitle = 'Rescheduled';
}
if ($type == 'confirmed')
{
	$typeTitle = 'Confirmed';
}

if ($manual)
{
	$typeTitle .= ' Manual';
}

?>
<body style="background:#a2c1e2;">
	
	<div class="card">
		<div class="card-body">
			<div class="policy_side">
				<h4 class="card-title section_title">Viewing <?php echo $typeTitle; ?> Booking for <?php echo $title; ?> </h4>
				<p><strong>Booking Agent:</strong> <?php echo $agentName; ?></p>
				<p><strong>Status:</strong> <?php echo $bookingStatus; ?></p>
				<?php
					if ($confirmed)
					{
				?>
						<p><strong>Booking Date:</strong> <?php echo $date; ?></p>
						<p><strong>Start Time:</strong> <?php echo $start; ?></p>
				<?php
					}
					if ((!$confirmed && $manual) && ($type != "unsent"))
					{
				?>
						<p><strong>Booking Date:</strong> <?php echo $mDate; ?></p>
						<p><strong>Start Time:</strong> <?php echo $mStart; ?></p>
				<?php
					}
				?>
				<p><strong>Booking Length:</strong> <?php echo $sessionLength != '0 minutes' ? $sessionLength : 'No Session Length Attached'; ?></p>
				<?php 
					if ($confirmed)
					{
				?>
						<p><strong>Expected End Time:</strong> <?php echo $end; ?></p>
				<?php
					}
					if ((!$confirmed && $manual) && ($type != "unsent"))
					{
				?>
						<p><strong>Expected End Time:</strong> <?php echo $mEnd; ?></p>
				<?php
					}
				?>
				<p><strong>Booking Comments:</strong> <?php echo $booking->comments != null ? $booking->comments : 'No Comments Attached'; ?></p>
				<?php
					if ($rescheduled)
					{
				?>
						<p><strong>Reschedule Comments:</strong> <?php echo $rescheduleCheck->comments != null ? $rescheduleCheck->comments : 'No Comments Attached'; ?></p>
				<?php
					}
					if ($type == 'cancelled')
					{
				?>
						<p><strong>Cancellation Comments:</strong> <?php echo $booking->cancelComments != null ? $booking->cancelComments : 'No Comments Attached'; ?></p>
				<?php
					}
					if ($confirmed)
					{
				?>
						<p><strong>Attended:</strong> <?php echo $confirmCheck->attended == 1 ? 'Yes' : 'No'; ?></p>
				<?php
					}
					if ($confirmed && $confirmCheck->attended != 1 && $type != 'cancelled')
					{
				?>
						<div class="row">
							<form action="attended-booking.php">
								<input type="hidden" name="bid" value="<?php echo $bid;?>">
								<input type="hidden" name="lid" value="<?php echo $lid;?>">
								<input type="hidden" name="view" value="<?php echo $view;?>">
								<input type="hidden" name="page" value="<?php echo $page;?>">
								<button type="submit" class="btn btn-md btn-success mt-4">Mark Attended</button>
							</form>
						</div>
				<?php
					}
				?>
			</div>
		</div>
	</div>
	
	<script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
	<script>$("[data-toggle=tooltip").tooltip();</script>
</body>