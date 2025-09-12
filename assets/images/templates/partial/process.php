<?php
global $step;
$canStepTo = max($_SESSION['assessment_status'], $step);

if(isset($_SESSION['is_admin'])) {
	$canStepTo = 23;
}
?>

<div class="process">
	<a href="assessment-contact-details.php" class="process-item <?php echo $step == 1 ? 'active' : ''; ?> <?php echo $canStepTo == 1 ? 'last' : ''; ?>">Contact Details</a>
	<a href="assessment-address.php" class="process-item <?php echo $step == 2 ? 'active' : ''; ?> <?php echo $canStepTo == 2 ? 'last' : ''; ?>">Address</a>
	<a href="assessment-emergency-contact.php" class="process-item <?php echo $step == 3 ? 'active' : ''; ?> <?php echo $canStepTo == 3 ? 'last' : ''; ?>">Emergency Contact</a>
	<a href="assessment-residence-eligibility.php" class="process-item <?php echo $step == 4 ? 'active' : ''; ?> <?php echo $canStepTo == 4 ? 'last' : ''; ?>">Residence Eligibility</a>
	<a href="assessment-identification.php" class="process-item <?php echo $step == 5 ? 'active' : ''; ?> <?php echo $canStepTo == 5 ? 'last' : ''; ?>">Identification</a>
	<a href="assessment-equal-opportunities.php" class="process-item <?php echo $step == 6 ? 'active' : ''; ?> <?php echo $canStepTo == 6 ? 'last' : ''; ?>">Equal Opportunities</a>
	<a href="assessment-housing-situation.php" class="process-item <?php echo $step == 7 ? 'active' : ''; ?> <?php echo $canStepTo == 7 ? 'last' : ''; ?>">Housing Situation</a>

	<a href="assessment-employment.php" class="process-item <?php echo $step == 8 ? 'active' : ''; ?> <?php echo $canStepTo == 8 ? 'last' : ''; ?>">Employment Status</a>
	<?php
	if ($_SESSION['assessmentID']) {
		$employment = $scdb->get_row("SELECT * FROM assessment_employment WHERE assessmentID = $_SESSION[assessmentID]", ARRAY_A);
		if ($employment['employmentCode'] == 10 && $canStepTo >= 9) { ?>
			<a href="assessment-employed.php" class="process-item <?php echo $step == 9 ? 'active' : ''; ?> <?php echo $canStepTo == 9 ? 'last' : ''; ?>">Employment</a>
		<?php } elseif (($employment['employmentCode'] == 11 || $employment['employmentCode'] == 12) && $canStepTo >= 9) { ?>
			<a href="assessment-unemployed.php" class="process-item <?php echo $step == 9 ? 'active' : ''; ?> <?php echo $canStepTo == 9 ? 'last' : ''; ?>">Unemployment</a>
		<?php }
	} ?>

	<a href="assessment-lldd-health-concerns.php" class="process-item <?php echo $step == 10 ? 'active' : ''; ?> <?php echo $canStepTo == 10 ? 'last' : ''; ?>">LLDD & Health Concerns</a>
	<a href="assessment-criminal-convictions.php" class="process-item <?php echo $step == 11 ? 'active' : ''; ?> <?php echo $canStepTo == 11 ? 'last' : ''; ?>">Criminal Convictions</a>
	<a href="assessment-declaration.php" class="process-item <?php echo $step == 12 ? 'active' : ''; ?> <?php echo $canStepTo == 12 ? 'last' : ''; ?>">Declaration</a>
</div>