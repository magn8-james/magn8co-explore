<?php
//error_reporting(E_ALL);
include 'load.php';

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-contact-details.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

//var_dump($_SESSION['onboardingID']);

$conditions =
	[
		'ID' => $_SESSION['onboardingID']
	];

$learner = simpleRow('leads', $conditions);

$pageTitle = $_SESSION['onboardingID'] == "New" ? "Onboarding Form" : "Edit " . $learner->firstName . " " . $learner->lastName;

$contact = [];
if ($_SESSION['onboardingID'] != "New") {
	$contact = $scdb->get_row("SELECT * FROM onboarding_contact_details WHERE leadID = '" . $_SESSION['onboardingID'] . "';", ARRAY_A);
}



if ($_SERVER['REQUEST_METHOD'] == 'POST') {

	//var_dump($_POST);


	$title = isset($_POST['title']) ? addslashes($_POST['title']) : "";
	$other_title = isset($_POST['other_title']) ? addslashes($_POST['other_title']) : "";
	$first_name = isset($_POST['first_name']) ? trim(addslashes($_POST['first_name'])) : "";
	$last_name = isset($_POST['last_name']) ? trim(addslashes($_POST['last_name'])) : "";
	$home_tel = isset($_POST['home_tel']) ? addslashes($_POST['home_tel']) : "";
	$mobile = isset($_POST['mobile']) ? addslashes($_POST['mobile']) : "";
	$email_address = isset($_POST['email_address']) ? addslashes($_POST['email_address']) : "";
	$student_email_address = isset($_POST['student_email_address']) ? addslashes($_POST['student_email_address']) : "";
	$preferred_email = isset($_POST['preferred_email']) ? addslashes($_POST['preferred_email']) : "";
	$em_type = isset($_POST['em_type']) ? addslashes($_POST['em_type']) : "0";
	$email_type = isset($_POST['email_type']) ? addslashes($_POST['email_type']) : "";
	$gender = isset($_POST['gender']) ? addslashes($_POST['gender']) : "";
	$dob = isset($_POST['dob']) ? addslashes($_POST['dob']) : "";
	$uln = isset($_POST['uln']) ? addslashes($_POST['uln']) : "";
	$ni = isset($_POST['ni']) ? addslashes($_POST['ni']) : "";
	$noContact = isset($_POST['noContact']) ? addslashes($_POST['noContact']) : "";
	$previousNames = isset($_POST['previousNames']) ? addslashes($_POST['previousNames']) : "";

	$invalidLandline = false;
	$invalidMobile = false;
	$validationErrors = [];


	if ($home_tel != "") {
		$home_tel = trim($home_tel);
	}

	if ($mobile != "") {
		$mobile = formatNumber($mobile);

		if (!preg_match('/^\+447\d{9}$/', $mobile)) {
			$invalidMobile = true;
			$validationErrors[] = "The mobile number you submitted is not a valid UK mobile number. Please enter a number starting with 07 or +447.";
		}
	}

	if (!$invalidMobile) {
		if ($_POST['leadID'] != "New") {
			$scdb->query(
				"UPDATE
	                onboarding_contact_details
	            SET
	            titleID = '" . $title . "',
	            titleOther = '" . $other_title . "',
	            firstName = '" . $first_name . "',
	            lastName = '" . $last_name . "',
	            previousNames = '" . $previousNames . "',
	            homeTel = '" . $home_tel . "',
	            mobileTel = '" . $mobile . "',
	            email = '" . $email_address . "',
	            studentEmail = '" . $student_email_address . "',
	            preferredEmail = '" . $preferred_email . "',
	            emailType = '" . $em_type . "',
	            emailTypeOther = '" . $email_type . "',
	            gender = '" . $gender . "',
	            dob = '" . $dob . "',
	            ulNumber = '" . $uln . "',
	            niNumber = '" . $ni . "'
	            WHERE leadID = '" . $_POST['leadID'] . "'"
			);

			$scdb->query(
				"UPDATE
	                leads
	            SET
	            firstName = '" . $first_name . "',
	            lastName = '" . $last_name . "',
	            tel = '" . $mobile . "',
	            emailAddress = '" . $email_address . "',
	            studentEmailAddress = '" . $student_email_address . "',
	            preferredEmail = '" . $preferred_email . "',
	            dob = '" . $dob . "'
	            WHERE ID = '" . $_POST['leadID'] . "'"
			);

			$cus = getCustomer();

			$inserted = $scdb->insert(
				'learner_history',
				[
					'leadID' => $_POST['leadID'],
					'action' => "Updated Contact Details",
					'userID' => $auid
				]
			);

			$learnerAccount = $scdb->get_var("SELECT ID FROM learner_accounts WHERE learnerID = '" . $_POST['leadID'] . "';");
			if ($learnerAccount > 0)
			{
				$updated = $scdb->query("UPDATE learner_accounts SET email = '" . $email_address . "' WHERE learnerID = '" . $_POST['leadID'] . "';");
			}

			$onboardingID = $_POST['leadID'];
			$_SESSION['onboardingID'] = $_POST['leadID'];
			$_SESSION['cid'] = $_POST['leadID'];
		} else {

			//var_dump("trying to insert");
			$campaign = $scdb->get_row("SELECT allUsers, lastUser FROM recruiting_campaigns WHERE ID = '1';");
			$recruiters = $scdb->get_col("SELECT userID FROM admin_users WHERE availableRecruiter = 1 AND (departments LIKE '%27%' OR departments LIKE '%28%');");
			$nextUser = 0;
			$minActive = max($recruiters);
			$activeCount = 0;
			foreach ($recruiters as $recruiter) {
				$activeCheck = $scdb->get_var("SELECT availableRecruiter FROM admin_users WHERE userID = '" . $recruiter . "';");
				if ($activeCheck == 1) {
					$activeCount += 1;
					if ($recruiter < $minActive) {
						$minActive = $recruiter;
					}
					if ($recruiter > $campaign->lastUser && ($recruiter < $nextUser || $nextUser == 0)) {
						$nextUser = $recruiter;
					}
				}
			}

			if ($nextUser == 0) {
				if ($activeCount >= 1) {
					$nextUser = $minActive;
				}
			}

			$updated = $scdb->query(
				"UPDATE recruiting_campaigns SET
	            lastUser = '" . $nextUser . "'
	            WHERE ID = '" . $campaignID . "';"
			);

			$duplicateCheck = $scdb->get_col("SELECT ID FROM leads WHERE emailAddress = '" . $email_address . "' OR tel = '" . $mobile . "';");
			$duplicateMessage = false;

			if ($aul != 18 && $aul != 10) {
				$inserted = $scdb->insert(
					'leads',
					[
						'firstName' => $first_name,
						'lastName' => $last_name,
						'tel' => $mobile,
						'emailAddress' => $email_address,
						'studentEmailAddress' => $student_email_address,
						'preferredEmail' => $preferred_email,
						'resourceID' => $nextUser,
						'dob' => $dob
					]
				);

				//var_dump("trying to insert aul not 18 or not 10");
			} else if ($aul == 18) {
				$inserted = $scdb->insert(
					'leads',
					[
						'sourceID' => 34,
						'firstName' => $first_name,
						'lastName' => $last_name,
						'tel' => $mobile,
						'emailAddress' => $email_address,
						'studentEmailAddress' => $student_email_address,
						'preferredEmail' => $preferred_email,
						'resourceID' => $auid,
						'dob' => $dob
					]
				);

				//var_dump("trying to insert aul = 18");
			} else {
				$inserted = $scdb->insert(
					'leads',
					[
						'firstName' => $first_name,
						'lastName' => $last_name,
						'tel' => $mobile,
						'emailAddress' => $email_address,
						'studentEmailAddress' => $student_email_address,
						'preferredEmail' => $preferred_email,
						'resourceID' => $auid,
						'dob' => $dob
					]
				);
				//var_dump("trying to insert default ");
			}

			$_SESSION['cid'] = $scdb->getInsert_Id();
			$_SESSION['onboardingID'] = $scdb->getInsert_Id();

			$onboardingID = $_SESSION['onboardingID'];

			if (count($duplicateCheck) >= 1) {
				$duplicateMessage = $duplicateCheck[0];
				$updated = $scdb->query("UPDATE leads SET potentialDuplicateOf = '" . $duplicateMessage . "', active = 0 WHERE ID = '" . $_SESSION['onboardingID'] . "';");
			}

			$month = date("F Y");
			$learners = $demodb->get_row("SELECT learners FROM tracker WHERE client = 'Launch' AND `Month` = '" . $month . "';")->learners;
			if (!isset($learners)) {
				$inserted = $demodb->insert("tracker", [
					'client' => "Netcom",
					'learners' => 1,
					'Month' => $month
				]);
			} else {
				$learners += 1;
				$updated = $demodb->query("UPDATE tracker SET learners = " . $learners . " WHERE client = 'Launch' AND Month = '" . $month . "';");
			}

			$scdb->insert(
				'onboarding_contact_details',
				[
					'leadID' => $_SESSION['onboardingID'],
					'titleID' => $title,
					'titleOther' => $other_title,
					'firstName' => $first_name,
					'lastName' => $last_name,
					'homeTel' => $home_tel,
					'previousNames' => $previousNames,
					'mobileTel' => $mobile,
					'email' => $email_address,
					'studentEmail' => $student_email_address,
					'preferredEmail' => $preferred_email,
					'emailType' => $em_type,
					'emailTypeOther' => $email_type,
					'gender' => $gender,
					'dob' => $dob,
					'ulNumber' => $uln,
					'niNumber' => $ni
				]
			);

			$inserted = $scdb->insert(
				'learner_history',
				[
					'leadID' => $_SESSION['onboardingID'],
					'action' => "Learner Created",
					'userID' => $auid
				]
			);
		}

		if ($noContact == "Yes") {
			$check = $scdb->get_var("SELECT COUNT(*) FROM flags WHERE subjectID = '" . $onboardingID . "' AND subjectType = 'learner' AND flagType = 8;");
			if ($check < 1) {
				$inserted = $scdb->insert(
					"flags",
					[
						"subjectID" => $onboardingID,
						"subjectType" => "learner",
						"flagType" => 8,
						"flagTime" => time()
					]
				);
			}

			$blocklistCheck = $smsdb->get_var("SELECT COUNT(*) FROM blocked_numbers WHERE number = '" . formatNumber($learner->tel) . "';");
			if ($blocklistCheck < 1) {
				$inserted = $smsdb->insert(
					"blocked_numbers",
					[
						"number" => formatNumber($learner->tel),
						"blockDate" => time()
					]
				);
			}
		} else {
			$deleted = $scdb->query("DELETE FROM flags WHERE subjectID = '" . $onboardingID . "' AND subjectType = 'learner' AND flagType = 8;");
			// commented this code out as it was causing an error im guessing because smsdb is not defined in launch???
			//does this need to be here now? 
			// $deletedNum = $smsdb->query("DELETE FROM blocked_numbers WHERE number = '" . formatNumber($learner->tel) . "';");
		}

		if (!$duplicateMessage) {
			header("Location: " . $next);
		}
	}
}


get_header_top();
?>



<link rel="stylesheet" href="/dist/css/assessment-modern.css">


<?php
get_header_end('assessment');



?>

<?php
echo "<div class='page-header-container mt-2'>
<h2 class='text-themecolor w600'><b>" . $pageTitle . "</b></h2>";
if ($_SESSION['onboardingID'] != "New") {
	echo "<a href='get-learner.php?id=" . $learner->ID . "'>
	<button type='button' class='btn btn-info back-to-learner-btn'>
		<i class='fas fa-user mr-2'></i> Back To Learner
	</button>
  </a>";
}
echo "</div>";
?>

<div class="row mt-2" id="assessment">
	<div class="assessment-nav">
		<?php include 'templates/partial/process.php'; ?>
	</div>
	<div class="col-12 col-md-6">
		<form class="form-horizontal page-form" method="post">
			<div class="card">
				<div class="card-body">
					<input type="hidden" name="leadID" value="<?php echo $_SESSION['onboardingID'] ?>">
					<h2 class="card-title"><?php echo $page->title ?></h2>
					<hr class="mb-2">
					<?php
					if ($invalidLandline || $invalidMobile) {
						$message = $invalidLandline ? "The home number you submitted is not a valid Landline number. Please validate the number and submit it in an approved format." : "The mobile number you submitted is not a valid mobile number. Please validate the number and submit it in an approved format.";
					?>
						<p><?php echo $message; ?></p>
						<hr class="mt-2">
					<?php
					}
					if ($duplicateMessage) {
					?>
						<p class="mb-2">The details you entered are similar to an existing learner. Your entry has been
							marked as a potential duplicate. Click here or view the duplicate report to review and action
							the potential duplicate record.</p>
						<a href="manage-duplicate.php?lid=<?php echo $_SESSION['onboardingID']; ?>"><button type="button"
								class="btn btn-md btn-info">Manage Duplicate</button></a>
						<hr class="mt-2">
					<?php
					}
					?>
					<div class="form-group row mt-2">
						<div class="col-sm-6">
							<label for="first_name" class="col-sm-12 control-label">Title</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i
											class="fas fa-user"></i></span></div>
								<select class="form-control" name="title" id="title" required>
									<option value="" selected>--- please select ---</option>
									<?php $titles = $scdb->get_results("SELECT * FROM titles ORDER BY ID ASC");
									foreach ($titles as $title) {
									?>
										<option value="<?php echo $title->ID; ?>"
											<?php echo $contact['titleID'] == $title->ID ? 'selected' : ''; ?>>
											<?php echo $title->title; ?></option>
									<?php } ?>
								</select>
								<script>
									$("#title").change(function() {
										if ($(this).val() == 5) {
											$("#other").removeClass('hidden');
										} else {
											$("#other").addClass('hidden');
										}
									});
								</script>
							</div>
						</div>
						<div class="col-sm-6">
							<div id="other" class="<?php echo $contact['titleID'] == 5 ? null : "hidden"; ?>">
								<label for="other_title" class="col-sm-12 control-label">Your title</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i
												class="fas fa-user"></i></span></div>
									<input type="text" name="other_title" class="form-control" id="other_title"
										placeholder="what is your title?" value="<?php echo $contact['titleOther']; ?>">
								</div>
							</div>
						</div>
					</div>

					<div class="form-group row">
						<div class="col-sm-6">
							<label for="first_name" class="col-sm-12 control-label">First Name*</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i
											class="fas fa-user"></i></span></div>
								<input type="text" name="first_name" class="form-control" id="first_name"
									value="<?php echo stripslashes($contact['firstName']) ?? stripslashes($learner->firstName); ?>"
									placeholder="First Name" required>
							</div>
						</div>
						<div class="col-sm-6">
							<label for="last_name" class="col-sm-12 control-label">Last Name*</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i
											class="fas fa-user"></i></span></div>
								<input type="text" name="last_name" class="form-control" id="last_name"
									value="<?php echo stripslashes($contact['lastName']) ?? stripslashes($learner->lastName); ?>"
									placeholder="Last Name" required>
							</div>
						</div>
					</div>

					<div class="form-group row">
						<div class="col-sm-12">
							<label for="previousNames" class="col-sm-12 control-label">Previous Names</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i
											class="fas fa-user"></i></span></div>
								<input type="text" name="previousNames" class="form-control" id="last_name"
									value="<?php echo stripslashes($contact['previousNames']) ?? stripslashes($learner->previousNames); ?>"
									placeholder="Previous Names">
							</div>
						</div>
					</div>

					<div class="form-group row">
						<div class="col-sm-6">
							<label for="home_tel" class="col-sm-12 control-label">Home Tel</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i
											class="fas fa-phone"></i></span></div>
								<input type="tel" name="home_tel"
									class="form-control <?php echo $invalidLandline ? 'is-invalid' : ''; ?>"
									id="home_tel" value="<?php echo $contact['homeTel'] ?? $learner->tel; ?>"
									placeholder="Home telephone number">
							</div>
						</div>
						<div class="col-sm-6">
							<label for="tel" class="col-sm-12 control-label">Mobile</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i
											class="fas fa-phone"></i></span></div>
								<input type="text" name="mobile"
									class="form-control <?php echo $invalidMobile ? 'is-invalid' : ''; ?>" id="tel"
									value="<?php echo $contact['mobileTel'] ?? $learner->tel; ?>"
									placeholder="Telephone Number" required>
							</div>
						</div>
					</div>

					<div class="form-group row">
						<div class="col-sm-6">
							<label for="email_address" class="col-sm-12 control-label">Email</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i
											class="fas fa-envelope"></i></span></div>
								<input type="email" name="email_address" class="form-control" id="Email Address"
									value="<?php echo stripslashes($contact['email']) ?? stripslashes($learner->emailAddress); ?>"
									placeholder="Email Address" required>
							</div>
						</div>
						<div class="col-sm-6">
							<label for="userlevel" class="col-sm-12 control-label">Email Type</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i
											class="fas fa-envelope"></i></span></div>
								<select class="form-control" name="em_type" id="em_type">
									<option value="" selected>--- please select ---</option>
									<?php $em_types = $scdb->get_results("SELECT * FROM learner_email_types ORDER BY ID ASC");
									foreach ($em_types as $type) {
									?>
										<option value="<?php echo $type->ID; ?>"
											<?php echo $contact['emailType'] == $type->ID ? 'selected' : ''; ?>>
											<?php echo $type->type; ?></option>
									<?php } ?>
								</select>
								<script>
									$("#em_type").change(function() {
										if ($(this).val() == 4) {
											$("#em_other").removeClass('hidden');
										} else {
											$("#em_other").addClass('hidden');
										}
									});
								</script>
							</div>
							<div class="col-sm-12 p-0">
								<div id="em_other" class="mt-4 hidden">
									<label for="email_address" class="col-sm-12 control-label">Email Type</label>
									<div class="input-group">
										<div class="input-group-prepend"><span class="input-group-text"><i
													class="fas fa-envelope"></i></span></div>
										<input type="text" name="email_type" class="form-control"
											placeholder="Type of email address"
											value="<?php echo $contact['emailTypeOther']; ?>">
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="form-group row">
						<div class="col-sm-6">
							<label for="student_email_address" class="col-sm-12 control-label">Student Email</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i
											class="fas fa-envelope"></i></span></div>
								<input type="email" name="student_email_address" class="form-control"
									id="Student Email Address"
									value="<?php echo stripslashes($contact['studentEmail']) ?? stripslashes($learner->studentEmailAddress); ?>"
									placeholder="Student Email Address">
							</div>
						</div>
						<div class="col-sm-6">
							<label for="preferred_email" class="col-sm-12 control-label">Preferred Contact Email</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i
											class="fas fa-envelope"></i></span></div>
								<select class="form-control" name="preferred_email" id="preferred_email">
									<option value="0" selected>--- Please Select ---</option>
									<option value="1">Non-Student Email Address</option>
									<option value="2">Student Email Address</option>
								</select>
							</div>
						</div>
					</div>

					<div class="form-group row">
						<div class="col-sm-6">
							<label for="userlevel" class="col-sm-12 control-label">Gender</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i
											class="fas fa-user"></i></span></div>
								<select class="form-control" name="gender" required>
									<option value="" selected>--- please select ---</option>
									<?php $statuses = $scdb->get_results("SELECT * FROM ilr_sex ORDER BY code ASC");
									foreach ($statuses as $stat) {
									?>
										<option value="<?php echo $stat->code; ?>"
											<?php echo $contact['gender'] == $stat->code ? 'selected' : ''; ?>>
											<?php echo $stat->be_display; ?>
										</option>
									<?php } ?>
								</select>
							</div>
						</div>
						<div class="col-sm-6">
							<label for="dob" class="col-sm-12 control-label">Date of Birth</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i
											class="fas fa-calendar-alt"></i></span></div>
								<input type="date" name="dob" class="form-control" id="Date or Birth"
									value="<?php echo $contact['dob'] ?? $learner->dob; ?>" required>
							</div>
						</div>
					</div>

					<div class="form-group row">
						<div class="col-sm-6">
							<label for="uln" class="col-sm-12 control-label">Unique Learner Number</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i
											class="fas fa-star"></i></span></div>
								<input type="text" name="uln" class="form-control" id="uln" placeholder="123456789"
									value="<?php echo $contact['ulNumber']; ?>"
									>
							</div>
						</div>
					</div>

					<div class="form-group row">
						<div class="col-sm-6">
							<label for="ni" class="col-sm-12 control-label">National Insurance Number</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i
											class="fas fa-star"></i></span></div>
								<input type="text" name="ni" class="form-control" id="ni" placeholder="AB123456C"
									value="<?php echo $contact['niNumber']; ?>"
									<?php echo $aul != 10 ? 'required' : null; ?>>
							</div>
						</div>
						<div class="col-sm-6">
							<label for="noContact" class="col-sm-12 control-label">Has this learner requested not to be
								contacted?</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i
											class="fas fa-star"></i></span></div>
								<select name="noContact" class="form-control">
									<?php
									$noContact = $scdb->get_var("SELECT COUNT(ID) FROM flags WHERE subjectID = '" . $_SESSION['onboardingID'] . "' AND subjectType = 'learner' AND flagType = 8;");
									//var_dump($noContact);
									?>
									<option value="No" <?php echo $noContact < 1 ? "selected" : null; ?>>No</option>
									<option value="Yes" <?php echo $noContact >= 1 ? "selected" : null; ?>>Yes</option>
								</select>
							</div>
						</div>
					</div>
				</div>
			</div>
			<button class="btn btn-md btn-auto bg-blue text-white block">Submit</button>

		</form>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

	<script>
		// JS helper for showing toasts with multiple errors
		function showToast(messages, type = 'info', duration = 3000) {
			let formattedMessage = Array.isArray(messages) ?
				messages.map(msg => '• ' + msg).join('<br>') :
				messages;
			Swal.fire({
				toast: true,
				position: 'top',
				icon: type,
				title: formattedMessage,
				showConfirmButton: false,
				timer: duration,
				timerProgressBar: true,
				didOpen: (toast) => {
					toast.addEventListener('mouseenter', Swal.stopTimer)
					toast.addEventListener('mouseleave', Swal.resumeTimer)
				}
			});
		}

		$(document).ready(function() {
			$('#assessment .page-form').on('submit', function(e) {
				// var uln = $('#uln').val().trim();
				// var ulnRegex = /^\d{10}$/;
				var homeTel = $('#home_tel').val().trim();
				var mobile = $('#tel').val().trim();
				var validationErrors = [];

				//uLN validation
				// if (!ulnRegex.test(uln)) {
				// 	validationErrors.push('ULN must be exactly 10 digits');
				// 	$('#uln').addClass('is-invalid');
				// }


				//home Tel validation
				if (homeTel !== '') {
					//uK landline pattern - national format: starts with 0 followed by 10 or 11 digits total
					//this accommodates common UK landline formats like 01xxx xxxxxx or 02xx xxxx xxxx
					const homeTelRegex = /^0[1-9]\d{8,9}$/;

					if (!homeTelRegex.test(homeTel)) {
						validationErrors.push(
							'Please enter a valid UK landline number');
						$('#home_tel').addClass('is-invalid');
					}
				}

				//mobile validation
				if (mobile !== '') {
					var mobileRegex = /^(07\d{9}|\+447\d{9})$/;
					if (!mobileRegex.test(mobile)) {
						validationErrors.push('Mobile number is not in a valid format');
						$('#tel').addClass('is-invalid');
					}
				}

				//if there are any validation errors, prevent form submission and show toast
				if (validationErrors.length > 0) {
					e.preventDefault();
					showToast(validationErrors, 'error', 5000);
				}

				//remove invalid class when user starts typing
				$('input').on('input', function() {
					$(this).removeClass('is-invalid');
				});
			});
		});
	</script>

	<style>
		.is-invalid {
			border-color: #dc3545 !important;
			background-color: #fff8f8 !important;
		}
	</style>

	<div class="assessment-detail">
		<h3>Information</h3>
		<p>Fill in all fields possible. Pressing submit will move you onto the next section.</p>
		<p>All fields marked with a * are mandatory</p>
	</div>
</div>
</div>

<?php get_footer(); ?>