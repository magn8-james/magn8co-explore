<?php
include 'load.php';
include 'load-assessment.php';

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-work-experience.php';");
$step = $page->step;

$experience = $scdb->get_row("SELECT * FROM onboarding_work_experience WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if ($experience) {
		$related = $_POST['previous_related'] ? "'$_POST[previous_related]'" : 'NULL';
		$unrelated = $_POST['previous_unrelated'] ? "'$_POST[previous_unrelated]'" : 'NULL';
        $scdb->query("UPDATE onboarding_work_experience SET experienceInField = $related, experienceNotInField = $unrelated WHERE leadID = $_SESSION[onboardingID]");
    } else {
        $scdb->insert("onboarding_work_experience", [
            'leadID' => $_SESSION['onboardingID'],
			'experienceInField' => $_POST['previous_related'] ?: 'NULL',
			'experienceNotInField' => $_POST['previous_unrelated'] ?: 'NULL',
        ]);
    }

	redirect('assessment-ssa.php');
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
						<h2 class="card-title">Work Experience</h2>
						<hr>
						<div class="form-group row mt-2">
							<label>Please outline your previous work experience in the intended programme's sector?</label>
							<textarea name="previous_related" class="form-control" rows="3"><?php echo $experience['experienceInField'];?></textarea>
						</div>
						<div class="form-group row mt-2">
							<label>Please outline your previous work experience in any other sector?</label>
							<textarea name="previous_unrelated" class="form-control" rows="3"><?php echo $experience['experienceNotInField'];?></textarea>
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
		</div>
	</div>
</div>

<?php get_footer(); ?>
