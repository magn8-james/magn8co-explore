<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$sid = isset($_GET['sid']) ? addslashes($_GET['sid']) : null;
$type = isset($_GET['type']) ? addslashes($_GET['type']) : null;

if (!$sid)
{
	$lastSID = $scdb->get_var("SELECT scheduleID FROM bookings ORDER BY scheduleID DESC;");
	
	if (!$lastSID)
	{
		$sid = 1;
	}
	else
	{
		$sid = $lastSID + 1;
	}
}

$message = isset($_GET['bMessage']) ? addslashes($_GET['bMessage']) : null;
?>
<body style="background:#a2c1e2;">
	
	<div class="card">
		<div class="card-body">
			<div class="policy_side">
				<?php
					if ($message)
					{
				?>
						<div class="more_bg">
							<?php
								echo $message;
							?>
						</div>
				<?php
					}
				?>
				<h4 class="card-title section_title">Add Learner To Booking</h4>
				<form action="add-learner-to-booking.php">
					<input type="text" name="search" placeholder="Search learners..." class="form-control">
					<input type="hidden" name="sid" value="<?php echo $sid;?>">
					<input type="hidden" name="type" value="<?php echo $type;?>">
					<button type="submit" class="btn btn-md btn-success mt-4">Search</button>
				</form>
			</div>
		</div>
	</div>
	
	<script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
	<script>$("[data-toggle=tooltip").tooltip();</script>
</body>