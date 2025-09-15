<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$id = isset($_GET['cid']) ? $_GET['cid'] : 0;
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;

$cohort = $scdb->get_row("SELECT * FROM commercial_course_cohorts cc LEFT JOIN commercial_courses c ON cc.courseID = c.ID LEFT JOIN commercial_cohort_aims ca ON cc.ID = ca.cohortID LEFT JOIN accounts a ON a.ID = ca.tutorID LEFT JOIN commercial_aims oa ON oa.ID = ca.aimID WHERE cc.ID = $id AND cc.active = 1", ARRAY_A);
$learners = [];

$message = $_GET['message'] ?: '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$emailID = isset($_POST['email_type']) ? $_POST['email_type'] : 0;

	$email = $scdb->get_results("SELECT * FROM emails WHERE ID = '" . $emailID . "'", ARRAY_A)[0];

	foreach ($learners as $cus) {
		$emCopy = $email['emailContent'];
		$smsCopy = $email['smsContent'];

		$firstname = $cus['firstName'];
		$fullname = $cus['firstName'] . " " . $cus['lastName'];

		$emCopy = str_replace("%firstname%", $firstname, $emCopy);
		$smsCopy = str_replace("%firstname%", $firstname, $smsCopy);

		$mail = new PHPMailer(true);
		try {

			//Server settings
			//$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
			$mail->isSMTP();                                            // Send using SMTP
			$mail->Host       = 'smtp.office365.com';                    // Set the SMTP server to send through
			$mail->SMTPAuth   = true;                                   // Enable SMTP authentication
			$mail->Username   = 'vssnoreply@vocationalsolutions.co.uk';                     // SMTP username
			$mail->Password   = 'Djp030208!';                               // SMTP password
			$mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
			$mail->Port       = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above



			//Recipients
			$mail->setFrom('vssnoreply@vocationalsolutions.co.uk', 'VSS');
			$mail->addAddress($cus['emailAddress']);     // Add a recipient             // Name is optional
			$mail->addReplyTo('vssnoreply@vocationalsolutions.co.uk', 'VSS');

			// WELCOME LETTER


			// Content
			$mail->isHTML(true);                                  // Set email format to HTML
			$mail->Subject = $email['subject'];
			$mail->Body    = "<span style='font-family: Helvetica, Arial;font-size:14px'>

      $emCopy

      <br><br>
      Warm regards,<br><br>Team VSS<br><br><b>Landline:</b>&nbsp;&nbsp;&nbsp;01942 932 050<br>
      <p><img src='https://leads.vocationalsolutions.co.uk/assets/images/system-logo.jpg' alt='Vocational Skills Solutions (VSS) Logo'></p>
      <br>
      <span style='font-size:0.8em;'>The information transmitted is intended only for the person or entity to which it is addressed and may contain confidential and/or privileged material. Any unauthorised review, use, re-transmission, dissemination, copying, disclosure or other use of, or taking of any action in reliance upon this information is strictly prohibited. If you receive this message in error, please contact the sender immediately and delete the e-mail from any computer. Copyright in this e-mail and any attachments created by Vocational Skills Solutions (VSS) Ltd and belong to Vocational Skills Solutions (VSS) Ltd. Should you communicate with Vocational Skills Solutions (VSS) Ltd by e-mail, you consent to Vocational Skills Solutions (VSS) Ltd to read any such correspondence. Although the sender has taken steps to ensure that this email and attachments are free from any virus, the sender accepts no responsibility for any viruses. Before opening any attachments, recipients are responsible for checking for viruses or incompatibilities with their systems.</span></span>";

			$mail->send();
		} catch (Exception $e) {
		}

		if ($email['smsRequired'] == 'Y') {

			$text_message = $smsCopy;

			// Configure HTTP basic authorization: BasicAuth
			$config = ClickSend\Configuration::getDefaultConfiguration()
				->setUsername('jonpenn75')
				->setPassword('2543E303-52A0-01B9-B1CB-41130A438158');

			$apiInstance = new ClickSend\Api\SMSApi(new GuzzleHttp\Client(), $config);
			$msg = new \ClickSend\Model\SmsMessage();
			$msg->setBody($text_message);
			$msg->setTo($cus['tel']);
			$msg->setFrom("VSS");
			$msg->setSource("sdk");

			// \ClickSend\Model\SmsMessageCollection | SmsMessageCollection model
			$sms_messages = new \ClickSend\Model\SmsMessageCollection();
			$sms_messages->setMessages([$msg]);
			$result = $apiInstance->smsSendPost($sms_messages);
		}

		$inserted = $scdb->insert('email_send', ['leadID' => $cus['ID'], 'emailID' => $emailID, 'agentID' => $auid]);
		$inserted = $scdb->insert('learner_history', ['leadID' => $cus['ID'], 'action' => "Templated email with subject - " . $email['subject'] . " - sent via the contact tools.", 'userID' => $auid]);
	}
}
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
	<!-- END OF PAGE HEAD FILES -->
	<?php get_header_end(); ?>
	<div class="preloader">
		<div class="loader">
			<div class="loader__figure"></div>
			<p class="loader__label">View Cohort</p>
		</div>
	</div>

	<div id="main-wrapper">
		<?php
		get_topbar();
		get_leftbar();
		?>
		<div class="page-wrapper">
			<div class="container-fluid">
				<div class="row page-titles">
					<!--- BREADCUMBS --->
					<div class="col-md-5 align-self-center">
						<h2 class="text-themecolor w600"><b>View Cohort</b></h2>
					</div>
					<div class="col-md-7 align-self-center text-right">
						<div class="d-flex justify-content-end align-items-center">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="view-users.php">Home</a></li>
								<li class="breadcrumb-item"><a href="commercial-courses.php">All Courses</a></li>
								<li class="breadcrumb-item"><a href="view-commercial-course.php?ccid=<?php echo $ccid; ?>">View Course</a></li>
								<li class="breadcrumb-item active">View Cohort</li>
							</ol>
						</div>
					</div>
				</div>

				<!--- PAGE CONTENT --->
				<div class="row">
					<div class="col-12 col-md-8">
						<div class="card">
							<div class="card-body">
								<?php if ($message) { ?>
									<div class="more_bg">
										<?php echo $message; ?>
									</div>
								<?php } ?>
								<div class="row" style="background: #edf1f5;padding: 10px; margin-top: 15px;">
									<div class="col-12 col-md-8">
										<h3><strong><?php echo $cohort['courseName']; ?></strong></h3>
										<h4><strong><?php echo "Cohort Number: " . $cohort['cohortNumber']; ?></strong></h4>
										<p><?php echo $cohort['firstName'] . " " . $cohort['lastName']; ?><br><?php echo date('jS F Y', strtotime($cohort['start_date'])) . " - " . date('jS F Y', strtotime($cohort['end_date'])); ?></p>
									</div>
								</div>

								<div class="table-responsive mt-40">
									<table id="example" class="table display table-bordered table-striped">
										<thead>
											<tr>
												<th>Learner Name</th>
												<th>Tel</th>
												<th>Email</th>
												<th>Attended</th>
												<th>Tools</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$learners = $scdb->get_results("SELECT * FROM learner_commercial_courses WHERE cohortID = '" . $id . "'");
											foreach ($learners as $learner) {
												$ln = $scdb->get_results("SELECT * FROM leads WHERE ID = '" . $learner->learnerID . "'", ARRAY_A)[0];
											?>
												<tr>
													<td><?php echo $ln['firstName'] . " " . $ln['lastName']; ?></td>
													<td><?php echo $ln['tel']; ?></td>
													<td><?php echo $ln['emailAddress']; ?></td>
													<td></td>
													<td align="center"><a href="get-learner.php?id=<?php echo $ln['ID']; ?>" title="view profile"><i class="fas fa-search fa-lg"></i></a> &nbsp; <a href="remove-learner-from-commercial-cohort.php?cid=<?php echo $id; ?>&ccid=<?php echo $ccid; ?>&id=<?php echo $ln['ID']; ?>" title="Remove from cohort"><i class="fas fa-trash fa-lg"></i></a></td>
												</tr>
											<?php } ?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
					<div class="col-12 col-md-4">
						<div class="card">
							<div class="card-body">
								<div class="policy_side">
									<h4 class="card-title section_title">Send Email to all Learners</h4>
									<p class="mt-3">Choose an email template from below:</p>
									<form method="post">
										<select name="email_type" class="form-control">
											<option value="" selected>--- please select ---</option>
											<?php $emails = $scdb->get_results("SELECT * FROM emails WHERE emType = '1'");
											foreach ($emails as $email) { ?>
												<option value="<?php echo $email->ID; ?>"><?php echo $email->subject; ?></option>
											<?php } ?>
										</select>
										<button type="submit" class="btn btn-md btn-success mt-4">Send Email</button>
									</form>
								</div>
							</div>
						</div>


						<div class="card">
							<div class="card-body">
								<div class="policy_side">
									<h4 class="card-title section_title">Web Link For Learners</h4>
									<form method="post">
										<?php
										$leadSources = $scdb->get_results("SELECT * FROM lead_sources WHERE courseType = 'Commercial' AND cohortID = '" . $id . "' AND active = 1");

										if ($leadSources) {
											echo '<div class="col-sm-12">';
											echo '<label for="weblinks" class="col-sm-12 control-label"><a href="view-sources.php" target="_blank" >Available Web Links</a></label>';
											echo '<ul class="list-group">';

											//loop through the results and display the weblinks in a list
											foreach ($leadSources as $leadSource) {
												echo '<li class="list-group-item">';
												echo '<a href="' . $leadSource->weblink . '" target="_blank">' . $leadSource->source . " - "  . $leadSource->weblink . '</a>';
												echo '</li>';
											}

											echo '</ul>';
											echo '</div>';
										} else {
											//if no weblinks exist show the button to add a new source
											echo '<a href="add-source.php" class="btn btn-md btn-success mt-4">Generate Source</a>';
										}
										?>
									</form>
								</div>
							</div>
						</div>



						<div class="card">
							<div class="card-body">
								<div class="policy_side">
									<h4 class="card-title section_title">Add Learner To Cohort</h4>
									<form action="add-learner-to-commercial-cohort.php">
										<input type="text" name="search" placeholder="Search learners..." class="form-control">
										<button type="submit" class="btn btn-md btn-success mt-4">Search</button>
										<input type="hidden" name="cohortID" value="<?php echo $id; ?>">
										<input type="hidden" name="courseID" value="<?php echo $ccid; ?>">
									</form>
								</div>
							</div>
						</div>
						<?php if ($cohort['online']) { ?>
							<div class="card">
								<div class="card-body">
									<div class="policy_side">
										<h4 class="card-title section_title">Update Teams Link</h4>
										<p>NOTE: Updating the Teams link will send out an email and SMS to all learners on the cohort!</p>
										<form method="post">
											<input type="text" name="teamsLink" placeholder="https://teams.microsoft.com/abc123" class="form-control" value="<?php echo $cohort['meetingLink']; ?>">
											<button type="submit" class="btn btn-md btn-success mt-4">Update</button>
											<input type="hidden" name="cohortID" value="<?php echo $id; ?>">
										</form>
									</div>
								</div>
							</div>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>

		<footer class="footer">
			<?php include("inc/footer-text.php"); ?>
		</footer>
	</div>

	<!-- ============================================================== -->
	<!-- All Jquery -->
	<!-- ============================================================== -->
	<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<!-- Bootstrap popper Core JavaScript -->
	<script src="assets/node_modules/popper/popper.min.js"></script>
	<script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
	<!-- slimscrollbar scrollbar JavaScript -->
	<script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
	<!--Wave Effects -->
	<script src="dist/js/waves.js"></script>
	<!--Menu sidebar -->
	<script src="dist/js/sidebarmenu.js"></script>
	<!--Custom JavaScript -->
	<script src="dist/js/custom.min.js"></script>
	<!-- ============================================================== -->
	<!-- This page plugins -->
	<!-- ============================================================== -->
	<!--morris JavaScript -->
	<script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
	<script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
	<script>
		$(function() {
			$('#example').DataTable({
				"order": [
					[0, 'desc']
				],
				"displayLength": 25,
			});
		});
	</script>
</body>

</html>