<?php
include 'load.php';
include 'load-assessment.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$cus = getCustomer();
if (!$cus) {
	header('Location: assessment-contact-details.php?addlearner=1');
}
if ($_SESSION['onboardingID'] != $cus['ID']) {
	$_SESSION['onboardingID'] = $cus['ID'];
}

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-identification.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$idRecord = $scdb->get_row("SELECT * FROM onboarding_identification WHERE leadID = '" . $_SESSION['onboardingID'] . "';");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$_SESSION['onboardingID'] = $_POST['oid'];
	$typeProvided = isset($_POST['idType']) ? addslashes($_POST['idType']) : "";
	$reference = isset($_POST['reference']) ? addslashes($_POST['reference']) : "";
	$expiry = isset($_POST['expiry']) ? strtotime($_POST['expiry']) : "";

	$isDifferent = !$idRecord || $idRecord->typeProvided != $typeProvided || $idRecord->reference != $reference || $idRecord->expiry != $expiry;

	if ($isDifferent) {
		$scdb->insert('learner_history', ['leadID' => $cus['ID'], 'action' => "Updated Identification Details", 'userID' => $auid]);
	}

	if (isset($idRecord)) {
		$updated = $scdb->query(
			"UPDATE onboarding_identification SET
            typeProvided = '" . $typeProvided . "',
            reference = '" . $reference . "',
            expiry = '" . $expiry . "'
            WHERE ID = '" . $idRecord->ID . "';"
		);
	} else {
		$inserted = $scdb->insert(
			"onboarding_identification",
			[
				"leadID" => $_SESSION['onboardingID'],
				"typeProvided" => $typeProvided,
				"reference" => $reference,
				"expiry" => $expiry
			]
		);
	}

	header("Location: " . $next);
}

get_header_top();
get_header_end('assessment'); ?>

<?php
$crumbs = array("Home=index.php", "View Learners=latest-learners.php", "View Learner=view-learner.php", "Onboarding");
$buttons = array("Back To Learner=fa-user=view-learner.php");
echo get_breadcrumbs("Onboarding Form", $crumbs, $buttons);
?>
<div class="row mt-2" id="assessment">
	<div class="assessment-nav">
		<?php include 'templates/partial/process.php'; ?>
	</div>
	<div class="col-12 col-md-6">
		<form class="form-horizontal" method="post">
			<div class="card">
				<div class="card-body">
					<h2 class="card-title"><?php echo $page->title ?></h2>
					<div class="form-group row">
						<div class="col-sm-6">
							<label for="idType" class="col-sm-12 control-label">Type of ID provided</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
								<select name="idType" class="form-control" id="idType">
									<option value="" selected>--- Please Select ---</option>
									<option value="1" <?php echo $idRecord->typeProvided == "1" ? "selected" : null; ?>>UK/Other Passport</option>
									<option value="2" <?php echo $idRecord->typeProvided == "2" ? "selected" : null; ?>>UK/EU Photo Driving Licence</option>
									<option value="3" <?php echo $idRecord->typeProvided == "3" ? "selected" : null; ?>>Birth Certificate</option>
									<option value="5" <?php echo $idRecord->typeProvided == "5" ? "selected" : null; ?>>Residence Permit</option>
									<option value="4" <?php echo $idRecord->typeProvided == "4" ? "selected" : null; ?>>Other</option>
								</select>
							</div>
						</div>
					</div>
					<div class="form-group row">
						<div class="col-sm-6">
							<label for="reference" class="col-sm-12 control-label">ID Reference Number</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
								<input type="text" name="reference" class="form-control" placeholder="Reference Number..." value="<?php echo $idRecord->reference; ?>">
							</div>
						</div>
					</div>
					<div class="form-group row <?php echo $idRecord->typeProvided != "3" ? null : "hidden"; ?>" id="expiry">
						<div class="col-sm-6">
							<label for="expiry" class="col-sm-12 control-label">Identification Expiry Date</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
								<input type="date" name="expiry" class="form-control" value="<?php echo date("Y-m-d", $idRecord->expiry); ?>">
							</div>
						</div>
					</div>
					<script>
						$("#idType").change(function() {
							$("#expiry").addClass("hidden");
							if ($(this).val() != 3) {
								$("#expiry").removeClass("hidden");
							}
						});
					</script>
				</div>
			</div>
			<input type="text" name="oid" value="<?php echo $_SESSION['onboardingID']; ?>" class="hidden" hidden>
			<button type="submit" class="btn btn-md btn-info">Submit</button>
		</form>
	</div>
	<div class="assessment-detail">
		<h3>Notice</h3>
		<p>I confirm that the identification and/or evidence below has been checked, and that the above Applicant is eligible for the intended programme of learning.</p>
		<p>Please note that evidence to confirm benefit status &amp; address, must be dated within 3 months of intended programme start date.</p>
	</div>
</div>
</div>
<?php get_footer(); ?>