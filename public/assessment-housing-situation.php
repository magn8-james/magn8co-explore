<?php
include 'load.php';
include 'load-assessment.php';

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-housing-situation.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$housing = $scdb->get_row("SELECT * FROM assessment_housing_situation WHERE assessmentID = $_SESSION[assessmentID]", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($housing) {
        $scdb->query("UPDATE assessment_housing_situation SET situationID = '$_POST[hhs]' WHERE assessmentID = $_SESSION[assessmentID]");
    } else {
        $scdb->insert("assessment_housing_situation", [
            'assessmentID' => $_SESSION['assessmentID'],
            'situationID' => $_POST['hhs'],
        ]);
    }

    $scdb->query("UPDATE assessments SET status = $step WHERE ID = $_SESSION[assessmentID] AND status < $step", ARRAY_A);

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
						<hr>
						<div class="form-group row mt-2">
							<div class="col-sm-12">
								<label for="userlevel" class="col-sm-12 control-label">What is your current housing situation?</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-home"></i></span></div>
									<select class="form-control" name="hhs">
										<option value="" selected>--- please select ---</option>
										<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_HHS ORDER BY code ASC");
										foreach ($statuses as $stat){?>
											<option value="<?php echo $stat->code;?>" <?php echo $stat->code == $housing['situationID'] ? 'selected' : '';?>><?php echo $stat->be_display;?></option>
										<?php } ?>
									</select>
								</div>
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
		</div>
	</div>
</div>

<?php get_footer(); ?>
