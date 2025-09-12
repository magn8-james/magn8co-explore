<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<?php 
					$items = explode(",", $cohort['cohortInfo']);
					if ($message) 
					{ 
				?>
					<div class="more_bg">
						<?php echo $message; ?>
					</div>
				<?php 
					} 
				?>
				<div class="row" style="background: #edf1f5;padding: 10px; margin-top: 15px;">
					<div class="col-6">
						<h3><strong><?php echo $cohort['courseName'];?></strong></h3>
						<p><?php echo $cohort['aimName'] . " - " . $cohort['aimRef']; ?><br><?php echo $cohort['firstName'] . " " . $cohort['lastName']; ?><br><?php echo date('jS F Y', strtotime($cohort['start_date'])) . " - " . date('jS F Y', strtotime($cohort['end_date'])); ?></p>
						<p><strong>Information Sent To:</strong>
							<?php 
								foreach ($items as $item) 
								{
									?>
										<br>
									<?php
									echo $item;
								}
							?>
						</p>
					</div>
					<div class="col-6">
						<form method="post">
							<div class="row">
								<label for="companyInfo" class="control-label"><b>Company Info:</b></label>                                                  
								<textarea name="companyInfo" class="form-control" rows="3" placeholder="Company Information..."></textarea>
							</div>
							<div class="row mt-3">
								<div class="col-sm-9">
									<button type="submit" name="sendInfo" value="sendInfo" class="btn btn-info btn-lg waves-effect waves-light">Send Information</button>
								</div>
							</div>
						</form>
					</div>
				</div>

				<div class="row col-12">
					<form method="post" class="col-6">
						<div class="col-12">
							<button type="submit" name="exportCSV" value="exportCSV" class="btn btn-info btn-lg waves-effect waves-light">Export To CSV</button>
						</div>
					</form>
				</div>

				<div class="table-responsive mt-40">
					<table id="example2" class="table display table-bordered table-striped">
						<thead>
						<tr>
							<th>Name</th>
                            <th>Tel</th>
                            <th>Email</th>
                            <th>DOB</th>
                            <th>NI Number</th>
                            <th>Health Problems</th>
                            <th>Criminal Convictions</th>
                            <th>Last Worked</th>
                            <th>Last Job</th>
                            <th>Job Wanted</th>
                            <th>FLT License</th>
                            <th>Car</th>
							<th>Tools</th>
						</tr>
						</thead>
						<tbody>
						<?php
						foreach($learners as $learner)
						{
							$lnAss = $scdb->get_results("SELECT * FROM assessments WHERE leadID = '" . $learner->learnerID . "';", ARRAY_A)[0];
							$ln = $scdb->get_results("SELECT * FROM assessment_contacts WHERE assessmentID = '" . $lnAss['ID'] . "';", ARRAY_A)[0];
							$lnHealth = $scdb->get_results("SELECT LLDD FROM assessment_lldd WHERE assessmentID = '" . $lnAss['ID'] . "';", ARRAY_A)[0];
							$lnFLT = $scdb->get_results("SELECT fltLicense, transport FROM assessment_access_restrictions WHERE assessmentID = '" . $lnAss['ID'] . "';", ARRAY_A)[0];
							$lnCon = $scdb->get_results("SELECT hasConvictions FROM assessment_convictions WHERE assessmentID = '" . $lnAss['ID'] . "';", ARRAY_A)[0];
							$lnjob = $scdb->get_results("SELECT unemploymentLength, previousJob, whatVacancies FROM assessment_unemployment WHERE assessmentID = '" . $lnAss['ID'] . "';", ARRAY_A)[0];

							?>
							<tr>
								<td><?php echo $ln['firstName']." ".$ln['lastName'];?></td>
								<td><?php echo $ln['telephoneMobile'];?></td>
								<td><?php echo $ln['emailAddress'];?></td>
								<td><?php echo $ln['dob'];?></td>
								<td><?php echo $ln['NINumber'];?></td>
								<td><?php echo $lnHealth['LLDD'] == 1 ? "Yes" : "No";?></td>
								<td><?php echo $lnCon['hasConvictions'] == 1 ? "Yes" : "No";?></td>
								<td><?php echo $lnjob['unemploymentLength'];?></td>
								<td><?php echo $lnjob['previousJob'];?></td>
								<td><?php echo $lnjob['whatVacancies'];?></td>
								<td><?php echo $lnFLT['fltLicense'];?></td>
								<td><?php echo $lnFLT['transport'];?></td>
								<td><button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#feedbackModal" data-feedback="<?php echo $learner->employer_feedback ?>" data-learner="<?php echo $learner->ID ?>"><i class="fas fa-comment-alt fa-lg"></i></button></td>
							</tr>
						<?php } ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	<div id="feedbackModal" class="modal fade" role="dialog">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-body">
					<form method="post">
						<div class="row">
							<label for="employerFeedback" class="control-label"><b>Employer Feedback:</b></label>                                                  
							<textarea id="employerFeedback" name="employerFeedback" class="form-control" rows="3" placeholder="Employer Feedback..."></textarea>
						</div>
						<input type="text" id="learnerID" name="learnerID" hidden />
						<div class="row mt-3">
							<div class="col-sm-9">
								<button type="submit" id="sendFeedbackBtn" name="sendFeedback" value="sendFeedback" class="btn btn-info btn-lg waves-effect waves-light">Send Feedback</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<script>
		$(document).ready(function()
		{
			$(document).on('show.bs.modal','#feedbackModal', function (event) 
			{
				var button = $(event.relatedTarget);
				var learner = button.data('learner');
				var feedback = button.data('feedback');
				console.log(feedback);
				var modal = $(this);
				modal.find('#employerFeedback').val(feedback);
				modal.find('#learnerID').val(learner);
			});
		});
	</script>
</div>