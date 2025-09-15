<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$lid = isset($_GET['lid']) ? $_GET['lid'] : 0;
$page = isset($_GET['page']) ? $_GET['page'] : null;

$now = date('Y-m-d H:i');
$now = date('Y-m-d H:i', strtotime('+1 hour', strtotime($now)));
?>
<body style="background:#a2c1e2;">
	
	<div class="card">
		<div class="card-body">
			<div class="policy_side">
				<h4 class="card-title section_title">Add User Task</h4>
				<form method="POST" action="add-user-task.php">
					<div class="form-group row col-6">
						<label for="time" class="ticketSelect"><strong>Action By:</strong></label>
						<input type="datetime-local" name="time" value="<?php echo $now; ?>" class="form-control">
					</div>
					<div class="form-group row col-6">
						<label for="title" class="ticketSelect"><strong>Task Title:</strong></label>
						<input type="text" name="title" class="form-control" placeholder="Call Learner">
					</div>
					<div class="form-group row col-12">
						<label for="notes" class="ticketSelect"><strong>Task Notes:</strong></label>
						<textarea rows="3" name="notes" class="form-control" placeholder="Detailed Notes"></textarea>
					</div>
					<?php
						if ($lid != 0)
						{
					?>
							<div class="col-6 hidden">
								<label for="notes" class="ticketSelect"><strong>Select Learner:</strong></label>
								<select name="learnerSelect" id="learnerSelect" class="form-control">
									<option value="<?php echo $lid; ?>" selected></option>
								</select>
							</div>
					<?php
						}
						else
						{
					?>
							<div class="form-group row">
								<div class="col-6">
									<label for="notes" class="ticketSelect"><strong>Search For Learner:</strong></label>
									<input type="text" name="learnerSearch" id="learnerSearch" class="form-control" placeholder="Search for Learner">
								</div>
								<div class="col-6">
									<label for="notes" class="ticketSelect"><strong>Select Learner:</strong></label>
									<select name="learnerSelect" id="learnerSelect" class="form-control">
										<option value="" selected disabled>No Learners Found</option>
									</select>
								</div>
							</div>
					<?php
						}
					?>
					<input type="text" name="page" value="<?php echo $page; ?>" class="hidden">
					<button type="submit" name="addUserTask" value="addUserTask" class="btn btn-lg btn-info mt-3">Add Task</button>
				</form>
			</div>
		</div>
	</div>
	
	<script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
	<script>$("[data-toggle=tooltip").tooltip();</script>
	<script>
		// Event listener for learnerSearch input field
		$('#learnerSearch').on('change', function () {
			console.log('Keyup triggered with value:', $(this).val());
			const searchQuery = $(this).val(); // Get the input value

			// AJAX call to fetch filtered learner data
			$.ajax({
				url: 'get_learner_select_task_data.php', // PHP file to process the request
				method: 'POST', // Use GET method for fetching data
            	data: { query: searchQuery }, // Send the search query as a parameter
				dataType: 'json', // Expect a JSON response
				success: function (response) {
					console.log('AJAX response:', response);
					// Clear existing options
					$('#learnerSelect').empty();

					// Check if there are results
					if (response.length > 0) {
						// Add a default placeholder option
						$('#learnerSelect').append('<option value="" selected disabled>--- Please Select ---</option>');

						// Populate the dropdown with new options
						response.forEach(function (item) {
							$('#learnerSelect').append(`<option value="${item.ID}">${item.Name}</option>`);
						});
					} else {
						// If no results, show a message
						$('#learnerSelect').append('<option value="" disabled>No Learners Found</option>');
					}
				},
				error: function () {
					console.error('Error fetching learner data.');
				}
			});
		});
	</script>
</body>