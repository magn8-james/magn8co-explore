<?php
include 'load.php';
include 'load-assessment.php';

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-goals-aspirations.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$goals = $scdb->get_row("SELECT * FROM assessment_goals_aspirations WHERE assessmentID = $_SESSION[onboardingID]", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if ($goals) {
		$related = $_POST['short_term'] ? "'$_POST[short_term]'" : 'NULL';
		$unrelated = $_POST['long_term'] ? "'$_POST[long_term]'" : 'NULL';
        $scdb->query("UPDATE assessment_goals_aspirations SET shortTermGoals = $related, longTermGoals = $unrelated WHERE assessmentID = $_SESSION[onboardingID]");
    } else {
        $scdb->insert("assessment_goals_aspirations", [
            'assessmentID' => $_SESSION['onboardingID'],
			'shortTermGoals' => $_POST['short_term'] ?: 'NULL',
			'longTermGoals' => $_POST['long_term'] ?: 'NULL',
        ]);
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
						<h2 class="card-title">Goals and Aspirations</h2>
						<hr>
						<div class="form-group row mt-2">
							<label>Please outline your short-term employment/career goal(s) <b>i.e. for the next 12 months</b></label>
							<textarea name="short_term" class="form-control" rows="3"><?php echo $goals['shortTermGoals'];?></textarea>
						</div>
						<div class="form-group row mt-2">
							<label>Please outline your long-term career aspirations <b>i.e. Where do you see yourself in 5 years' time?</b></label>
							<textarea name="long_term" class="form-control" rows="3"><?php echo $goals['longTermGoals'];?></textarea>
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
