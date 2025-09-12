<?php
include 'validate.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

?>
<body style="background:#a2c1e2;">
	
	<div class="card">
		<div class="card-body">
			<div class="policy_side">
				<h4 class="card-title section_title">Reschedule Booking</h4>
				<form method="POST" action="reschedule-thank-you.php">
					<p>Please leave a comment with the days and times you are available so that the team can review and send you another booking to schedule.</p>
					<textarea name="comments" class="form-control" placeholder="Please provide details for why you are rescheduling..." required></textarea>
					<button type="submit" name="reschedule" value="reschedule" class="btn btn-md btn-danger mt-4">Reschedule</button>
				</form>
			</div>
		</div>
	</div>
	
	<script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
	<script>$("[data-toggle=tooltip").tooltip();</script>
</body>

<style>
    .card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        border: none;
    }
</style>