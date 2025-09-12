<?php
include 'load.php';
include 'load-assessment.php';
$cus = getCustomer();
if (!$cus) 
{
    $_SESSION['onboardingID'] = "New";
	header('Location: assessment-contact-details.php?addlearner=1');
}
$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-access-restriction.php';");
$step = $page->step;
$next = $scdb->get_row("SELECT url FROM onboardingPages WHERE step = " . ((int)$step + 1) . ";")->url;

$restrictions = $scdb->get_var("SELECT restrictions FROM onboarding_access_restriction WHERE leadID = $_SESSION[onboardingID]");

if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{
	$newRestrictions = isset($_POST['restrictions']) ? addslashes($_POST['restrictions']) : "";

	$isDifferent = $restrictions !== $newRestrictions;

	if ($isDifferent) 
	{
		$scdb->insert('learner_history', 
		[
			'leadID' => $cus['ID'], 
			'action' => "Updated Access Restrictions", 
			'userID' => $auid
		]);
	}

	if (isset($_POST['restrictions']) && $restrictions) 
	{
		$scdb->query("UPDATE onboarding_access_restriction SET 
			restrictions = '" . $newRestrictions . "' 
			WHERE leadID = '" . $_SESSION['onboardingID'] . "'"
		);
	} 
	elseif ($_POST['restrictions'] && !$restrictions) 
	{
		$scdb->insert("onboarding_access_restriction", 
		[
			'leadID' => $_SESSION['onboardingID'],
			'restrictions' => $newRestrictions
		]);
	} 
	else 
	{
		$scdb->query("DELETE FROM onboarding_access_restriction WHERE leadID = $_SESSION[onboardingID]");
	}
	header("Location: " . $next);
}

get_header_top();
get_header_end('assessment'); ?>

<?php
	calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Edit " . $cus['firstName'] . " " . $cus['lastName']);
	bread_button("Back To Learner", "view-learner.php", "fa-user");
	close_breadcrumbs();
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
							<label for="userlevel" class="col-sm-12 control-label">Things impacting on the delivery of your training.</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
								<textarea name="restrictions" class="form-control" placeholder="detail here..." rows="5"><?php echo $restrictions; ?></textarea>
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
		<p>Please detail anything that we should be aware of, that might affect how or when we deliver the training to you, that has not already been disclosed during your initial assessment. For example, do you have forthcoming holidays, absences or other commitments planned?</p>
	</div>
</div>
</div>

<?php get_footer(); ?>