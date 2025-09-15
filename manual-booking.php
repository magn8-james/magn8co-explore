<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$bid = isset($_GET['bid']) ? $_GET['bid'] : 0;
$msid = isset($_GET['msid']) ? $_GET['msid'] : 0;
$type = isset($_GET['type']) ? $_GET['type'] : null;
$view = isset($_GET['viewAs']) ? addslashes($_GET['viewAs']) : null;

$booking = $scdb->get_row("SELECT * FROM bookings WHERE scheduleID = '" . $msid . "';");

$learner = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $booking->learnerID . "';");

$agent = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $booking->userID . "';");
$agentName = stripslashes($agent->firstName) . " " . stripslashes($agent->lastName);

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

$learnerName = stripslashes($learner->firstName) . " " . stripslashes($learner->lastName);


$availability = $scdb->get_row("SELECT * FROM tutor_availability WHERE userID = '" . $booking->userID . "';");

$availableDays = [];
if ($availability->mon == 1)
{
    array_push($availableDays, 'Monday');
}
if ($availability->tue == 1)
{
    array_push($availableDays, 'Tuesday');
}
if ($availability->wed == 1)
{
    array_push($availableDays, 'Wednesday');
}
if ($availability->thu == 1)
{
    array_push($availableDays, 'Thursday');
}
if ($availability->fri == 1)
{
    array_push($availableDays, 'Friday');
}
$availableDates = getAvailableDates($availableDays);

$message = null;

?>
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<body class="horizontal-nav skin-megna fixed-layout">
<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<body style="background:#a2c1e2;">
	
	<div class="card">
		<div class="card-body">
			<div class="policy_side">
				<h4 class="card-title section_title">Manually Book for <?php echo $learnerName; ?> </h4>
				<form action="send-manual-booking.php">
					<?php
						if ($view != $auid)
						{
					?>
							<label for="bookingAgent" class="ticketSelect"><strong>Booking Agent:</strong></label>
							<select name="tutor" class="form-control">
								<?php
									$tutors = $scdb->get_results("SELECT * FROM admin_users");
									foreach ($tutors as $t)
									{
								?>
										<option value="<?php echo $t->userID; ?>" <?php echo $t->userID == $tutor ? 'selected' : null; ?>><?php echo stripslashes($t->firstName) . " " . stripslashes($t->lastName); ?></option>
								<?php
									}
								?>
							</select>
					<?php
						}
					?>
					<div class="col-sm-6">
						<label for="date" class="control-label mt-2 mb-0"><strong>Booking Date</strong></label>
						<select name="day" id="day" class="form-control">
							<option value="" selected>-- Please Select --</option>
							<?php 
								foreach ($availableDates as $date)
								{
									$dateFormatted = new DateTime ($date);
									$dateFormatted = $dateFormatted->format('Y-m-d');
							?>
									<option value="<?php echo $dateFormatted; ?>"><?php echo $date; ?></option>
							<?php
								}
							?>
						</select>
					</div>
					<div class="col-sm-6">
						<label for="time" class="control-label mt-2 mb-0"><strong>Session Slot</strong></label>
						<select name="manualSlot" id="manualSlot" class="form-control">
							<option value="" selected>-- Please Select --</option>
							<?php
								foreach ($dayTimes[$day] as $slot)
								{
							?>
									<option value="<?php echo $slot; ?>"><?php echo $slot; ?></option>
							<?php
								}
							?>
						</select>
					</div>
					<div class="col-sm-12">
						<label for="bookingComments" class="ticketSelect mt-2"><strong>Addtional Comments:</strong></label>
						<textarea name="bookingComments" class="form-control" rows="3" placeholder="Comments for booking..." required></textarea>
					</div>
					<input type="hidden" name="bid" value="<?php echo $bid; ?>">
					<input type="hidden" name="msid" value="<?php echo $msid; ?>">
					<input type="hidden" name="lid" value="<?php echo $booking->learnerID; ?>">
					<input type="hidden" name="type" value="<?php echo $type; ?>">
					<input type="hidden" name="viewAs" value="<?php echo $view; ?>">
					<button type="submit" class="btn btn-md btn-success mt-4">Send Booking</button>
				</form>
			</div>
		</div>
	</div>
	
	<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
	<script>$("[data-toggle=tooltip").tooltip();</script>
</body>