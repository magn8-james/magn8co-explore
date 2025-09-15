<?php
include 'load.php';
$cus = getCustomer();
if (!$cus) {
	$_SESSION['onboardingID'] = "New";
	header('Location: assessment-contact-details.php?addlearner=1');
}
$conditions =
	[
		'ID' => $_SESSION['onboardingID']
	];

$learner = simpleRow('leads', $conditions);


$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-prior-attainments.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;
$pageTitle = $_SESSION['onboardingID'] == "New" ? "Onboarding Form" : "Edit " . $learner->firstName . " " . $learner->lastName;
$attainments = $scdb->get_row("SELECT * FROM onboarding_prior_attainments WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

	$level6Subject = isset($_POST['level6Subject']) ? addslashes($_POST['level6Subject']) : "";
	$otherProviderSkills = isset($_POST['otherProviderSkills']) ? addslashes($_POST['otherProviderSkills']) : "";

	$hloa = isset($_POST['hloa']) ? addslashes($_POST['hloa']) : "";
	$englishPass = isset($_POST['englishPass']) ? addslashes($_POST['englishPass']) : "";
	$mathsPass = isset($_POST['mathsPass']) ? addslashes($_POST['mathsPass']) : "";
	$otherTraining = isset($_POST['otherTraining']) ? addslashes($_POST['otherTraining']) : 0;
	$otherQualName = isset($_POST['otherQualName']) ? addslashes($_POST['otherQualName']) : "";
	$otherQualLevel = isset($_POST['otherQualLevel']) ? addslashes($_POST['otherQualLevel']) : "";
	$otherProvider = isset($_POST['otherProvider']) ? addslashes($_POST['otherProvider']) : "";

	$isDifferent = !$attainments ||
		$attainments['maxLevel'] != $hloa ||
		$attainments['englishPass'] != $englishPass ||
		$attainments['mathsPass'] != $mathsPass ||
		$attainments['level6Subject'] != $level6Subject ||
		$attainments['otherProviderSkills'] != $otherProviderSkills;

	if ($isDifferent) {
		$scdb->insert(
			'learner_history',
			[
				'leadID' => $_POST['leadID'],
				'action' => "Updated Prior Attainments",
				'userID' => $auid
			]
		);
	}

	if ($attainments) {
		$scdb->query(
			"UPDATE onboarding_prior_attainments SET 
				maxLevel = '" . $hloa . "', 
				englishPass = '" . $englishPass . "', 
				mathsPass = '" . $mathsPass . "', 
				level6Subject = '" . $level6Subject . "', 
				otherProviderSkills = '" . $otherProviderSkills . "', 
				otherTraining = '" . $otherTraining . "',
				otherQualName = '" . $otherQualName . "',
				otherQualLevel = '" . $otherQualLevel . "',
				otherProvider = '" . $otherProvider . "'
				WHERE leadID = '" . $_POST['leadID'] . "'"
		);
	} else {
		$scdb->insert(
			'onboarding_prior_attainments',
			[
				'leadID' => $_POST['leadID'],
				'maxLevel' => $hloa,
				'englishPass' => $englishPass,
				'mathsPass' => $mathsPass,
				'otherProviderSkills' => $otherProviderSkills,
				'level6Subject' => $level6Subject,
				'otherTraining' => $otherTraining,
				'otherQualName' => $otherQualName,
				'otherQualLevel' => $otherQualLevel,
				'otherProvider' => $otherProvider
			]
		);
	}

	$_SESSION['onboardingID'] = $_POST['leadID'];
	header("Location: " . $next);
}

get_header_top();
?>

<link rel="stylesheet" href="/dist/css/assessment-modern.css">

<?php
get_header_end('assessment'); ?>

<?php

echo '<div class="page-header-container mt-2">
    <h2 class="text-themecolor w600"><b>' . $pageTitle . '</b></h2>
    <a href="get-learner.php?id=' . $learner->ID . '">
        <button type="button" class="btn btn-info back-to-learner-btn">
            <i class="fas fa-user mr-2"></i> Back To Learner
        </button>
    </a>
</div>';
?>

<div class="row mt-2" id="assessment">
	<div class="assessment-nav">
		<?php include 'templates/partial/process.php'; ?>
	</div>
	<div class="col-12 col-md-6">
		<form class="form-horizontal" method="post">
			<input type="hidden" name="leadID" value="<?php echo $_SESSION['onboardingID'] ?>">
			<div class="card">
				<div class="card-body">
					<h2 class="card-title"><?php echo $page->title ?></h2>
					<hr>
					<label class="mt-2">Please indicate your highest level of achievement prior to starting this programme</label>
					<div class="radio_choice mt-2">
						<div class="col-1 text-right">
							<input id="hla1" type="radio" name="hloa" value="99" <?php echo $attainments['maxLevel'] == '99' ? 'checked' : ''; ?> class="jp-tick" required>
						</div>
						<div class="col-11">
							<label for="hla1">No Prior Qualifications</label>
						</div>
					</div>
					<div class="radio_choice mt-2">
						<div class="col-1 text-right">
							<input id="hla2" type="radio" name="hloa" value="1" <?php echo $attainments['maxLevel'] == '1' ? 'checked' : ''; ?> class="jp-tick" required>
						</div>
						<div class="col-11">
							<label for="hla2">Entry level</label>
						</div>
					</div>
					<div class="radio_choice mt-2">
						<div class="col-1 text-right">
							<input id="hla3" type="radio" name="hloa" value="2" <?php echo $attainments['maxLevel'] == '2' ? 'checked' : ''; ?> class="jp-tick" required>
						</div>
						<div class="col-11">
							<label for="hla3">Level 1 <span class="small">(GCSE/O Level (at grades D-G or fewer than 5 at grades A-C) CSE grade 2 and 3.</span></label>
						</div>
					</div>
					<div class="radio_choice mt-2">
						<div class="col-1 text-right">
							<input id="hla4" type="radio" name="hloa" value="3" <?php echo $attainments['maxLevel'] == '3' ? 'checked' : ''; ?> class="jp-tick" required>
						</div>
						<div class="col-11">
							<label for="hla4">Level 2 <span class="small">Vocational and technical qualifications at level 2 (not on the level 2 and level 3 legal entitlement list) Functional skills at level 2.</span></label>
						</div>
					</div>
					<div class="radio_choice mt-2">
						<div class="col-1 text-right">
							<input id="hla5" type="radio" name="hloa" value="4" <?php echo $attainments['maxLevel'] == '4' ? 'checked' : ''; ?> class="jp-tick" required>
						</div>
						<div class="col-11">
							<label for="hla5">Full Level 2<span class="small">GCSE/O Level (5 or more GCSEs grades A*-C or grade 4-9). 2 or 3 AS Levels, CSE Grade 1 (5 or more), 1 A Level.</span></label>
						</div>
					</div>
					<div class="radio_choice mt-2">
						<div class="col-1 text-right">
							<input id="hla6" type="radio" name="hloa" value="5" <?php echo $attainments['maxLevel'] == '5' ? 'checked' : ''; ?> class="jp-tick" required>
						</div>
						<div class="col-11">
							<label for="hla6">Level 3 <span class="small">Vocational and technical qualifications at level 3 (not on the level 2 and level 3 legal entitlement list)</span></label>
						</div>
					</div>
					<div class="radio_choice mt-2">
						<div class="col-1 text-right">
							<input id="hla6" type="radio" name="hloa" value="6" <?php echo $attainments['maxLevel'] == '6' ? 'checked' : ''; ?> class="jp-tick" required>
						</div>
						<div class="col-11">
							<label for="hla6">Full Level 3 <span class="small">A Levels (2 or more advanced level passes), 4 or more AS Levels (for AS qualifications regulated before 1 September 2015), QCF Diploma Level 3, NVQ level 3.</span></label>
						</div>
					</div>
					<div class="radio_choice mt-2">
						<div class="col-1 text-right">
							<input id="hla6" type="radio" name="hloa" value="7" <?php echo $attainments['maxLevel'] == '7' ? 'checked' : ''; ?> class="jp-tick" required>
						</div>
						<div class="col-11">
							<label for="hla6">Level 4 <span class="small">Certificates of higher education, QCF Award / Certificate / Diploma Level 4, HNC, RQF</span></label>
						</div>
					</div>
					<div class="radio_choice mt-2">
						<div class="col-1 text-right">
							<input id="hla6" type="radio" name="hloa" value="8" <?php echo $attainments['maxLevel'] == '8' ? 'checked' : ''; ?> class="jp-tick" required>
						</div>
						<div class="col-11">
							<label for="hla6">Level 5 <span class="small">Foundation degrees, QCF Award / Certificate / Diploma Level 5, HND, RQF.</span></label>
						</div>
					</div>
					<div class="radio_choice mt-2">
						<div class="col-1 text-right">
							<input id="hla6" type="radio" name="hloa" value="9" <?php echo $attainments['maxLevel'] == '9' ? 'checked' : ''; ?> class="jp-tick" required>
						</div>
						<div class="col-11">
							<label for="hla6">Level 6 <span class="small">Bachelor's degrees, graduate certificates and diplomas, QCF Award / Certificate / Diploma Level 6, RQF</span></label>
						</div>
					</div>
					<div class="radio_choice mt-2">
						<div class="col-1 text-right">
							<input id="hla6" type="radio" name="hloa" value="10" <?php echo $attainments['maxLevel'] == '10' ? 'checked' : ''; ?> class="jp-tick" required>
						</div>
						<div class="col-11">
							<label for="hla6">Level 7+ <span class="small">Doctorates, Masters degrees, postgraduate certificates and diplomas, QCF Award / Certificate / Diploma Level 7 or 8, RQF.</span></label>
						</div>
					</div>



					<div class="form-group row mt-3 skills-bootcamp">
						<div class="col-sm-6">
							<label for="level6Subject" class="col-sm-12 control-label">If you have completed a Level 6 or higher, which subject was it in?</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
								<select name="level6Subject" class="form-control">
									<option value="" selected>--- Please Select ---</option>
									<?php
									$level6Options = $scdb->get_results("SELECT ID, options FROM level_6_options WHERE active = 1;");
									foreach ($level6Options as $option) {
										$selected = ($attainments['level6Subject'] == $option->ID) ? 'selected' : '';
									?>
										<option value="<?php echo $option->ID; ?>" <?php echo $selected; ?>><?php echo $option->options; ?></option>
									<?php
									}
									?>
								</select>
							</div>
						</div>
						<div class="col-sm-6">
							<label for="otherProviderSkills" class="col-sm-12 control-label">Have you completed any other Skills Bootcamps with another provider since April 2024? </label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
								<select name="otherProviderSkills" class="form-control">
									<option value="" selected>--- Please Select ---</option>
									<option value="Yes" <?php echo ($attainments['otherProviderSkills'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
									<option value="No" <?php echo ($attainments['otherProviderSkills'] == 'No') ? 'selected' : ''; ?>>No</option>
								</select>
							</div>
						</div>
					</div>





					<div class="form-group row mt-3 ">
						<div class="col-sm-6">
							<label for="otherTraining" class="col-sm-12 control-label">Are you currently undertaking any other training?</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
								<select class="form-control" name="otherTraining" id="otherTraining">
									<option value="" selected>--- please select ---</option>
									<option value="1" <?php echo ($attainments['otherTraining'] == '1') ? 'selected' : null; ?>>Yes</option>
									<option value="0" <?php echo ($attainments['otherTraining'] == '0') ? 'selected' : null; ?>>No</option>
								</select>
								<script>
									$("#otherTraining").change(function() {
										if ($(this).val() == 1) {
											$(".otherTraining").removeClass('hidden');
										} else {
											$(".otherTraining").addClass('hidden');
										}
									});
								</script>
							</div>
						</div>
						<div class="col-sm-6 otherTraining <?php if ($attainments['otherTraining'] != 1) { ?>hidden<?php } ?>">
							<label for="referralPartner" class="col-sm-12 control-label">Qualification Name:</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
								<input type="text" name="otherQualName" class="form-control" value="<?php echo $attainments['otherQualName']; ?>" placeholder="Qualification Name">
							</div>
						</div>
					</div>

					<div class="form-group row mt-3">
						<div class="col-sm-6 otherTraining <?php if ($attainments['otherTraining'] != 1) { ?>hidden<?php } ?>">
							<label for="referralPartner" class="col-sm-12 control-label">Qualification Level:</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
								<input type="text" name="otherQualLevel" class="form-control" value="<?php echo $attainments['otherQualLevel']; ?>" placeholder="Qualification Level">
							</div>
						</div>
						<div class="col-sm-6 otherTraining <?php if ($attainments['otherTraining'] != 1) { ?>hidden<?php } ?>">
							<label for="referralPartner" class="col-sm-12 control-label">Qualification Provider Name:</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
								<input type="text" name="otherProvider" class="form-control" value="<?php echo $attainments['otherProvider']; ?>" placeholder="Name of Provider">
							</div>
						</div>
					</div>



					<div class="form-group row">
						<div class="col-sm-12">
							<label class="mt-3">Do you have a GCSE Grade A* - C or Grade 4 or above in English?</label>
							<label class="row col-sm-6 m-t-5">
								<input type="radio" class="jp-tick" value="1" name="englishPass" <?php echo $attainments['englishPass'] ? 'checked' : ''; ?>>
								<span class="control-label m-l-5">Yes</span>
							</label>
							<label class="row col-sm-6 m-t-5">
								<input type="radio" class="jp-tick" value="0" name="englishPass" <?php echo !$attainments['englishPass'] ? 'checked' : ''; ?>>
								<span class="control-label m-l-5">No</span>
							</label>

							<label class="mt-3">Do you have a GCSE Grade A* - C or Grade 4 or above in Maths?</label>
							<label class="row col-sm-6 m-t-5">
								<input type="radio" class="jp-tick" value="1" name="mathsPass" <?php echo $attainments['mathsPass'] ? 'checked' : ''; ?>>
								<span class="control-label m-l-5">Yes</span>
							</label>
							<label class="row col-sm-6 m-t-5">
								<input type="radio" class="jp-tick" value="0" name="mathsPass" <?php echo !$attainments['mathsPass'] ? 'checked' : ''; ?>>
								<span class="control-label m-l-5">No</span>
							</label>
						</div>
					</div>
				</div>
			</div>
			<button class="btn btn-md btn-auto bg-blue text-white block">Submit</button>
		</form>
	</div>
	<div class="assessment-detail">
		<h3>Information</h3>
		<p>Fill in all fields possible. Pressing submit will move you onto the next section.</p>
		<p>All fields marked with a * are mandatory</p>
		<p class="skills-bootcamp mt-2">Anything Highlighted in blue like this are questions specifically for Skills-Bootcamps.</p>
	</div>
</div>
</div>

<?php get_footer(); ?>


<style>
	.skills-bootcamp {
		background-color: #e0f7fa;
		border-left: 4px solid #00acc1;
		padding: 15px;
		margin-bottom: 15px;
	}
</style>