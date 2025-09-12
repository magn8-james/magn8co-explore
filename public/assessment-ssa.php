<?php
include 'load.php';
include 'load-assessment.php';
$cus = getCustomer();
if (!$cus) {
	header('Location: assessment-contact-details.php?addlearner=1');
}
$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-ssa.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$ssa_values = [];

$ssa = $scdb->get_results("SELECT * FROM assessment_ssa WHERE assessmentID = $_SESSION[assessmentID]", ARRAY_A);
$ssa_values = array_column($ssa, 'value', 'ssaID');

$ssa_items = $scdb->get_results("SELECT * FROM ssa_types", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

	$scdb->query("DELETE FROM assessment_ssa WHERE assessmentID = $_SESSION[assessmentID]");

	foreach ($_POST['ssa'] as $ssa_id => $value) {
		$scdb->insert('assessment_ssa', [
			'assessmentID' => $_SESSION['assessmentID'],
			'ssaID' => $ssa_id,
			'value' => $value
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
					<table class="mt-2">
						<thead>
							<tr>
								<th></th>
								<th>I have no awareness of this & need full development</th>
								<th>I have limited awareness of this & need full development</th>
								<th>I have basic awareness of this & need full development</th>
								<th>I have considerable awareness of this & would need some development</th>
								<th>I have full awareness of this & need no development</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($ssa_items as $item) { ?>
								<tr>
									<td><b><?php echo $item['title']; ?></b> - <?php echo $item['description']; ?></td>
									<?php for ($i = 1; $i <= 5; $i++) { ?>
										<td>
											<input type="radio" name="ssa[<?php echo $item['ID']; ?>]" value="<?php echo $i; ?>" <?php echo $ssa_values[$item['ID']] == $i ? 'checked' : ''; ?> required>
										</td>
									<?php } ?>
								</tr>
							<?php } ?>
						</tbody>
					</table>
				</div>
			</div>
			<button class="btn btn-md btn-auto bg-blue text-white block">Submit</button>
		</form>
	</div>
	<div class="assessment-detail">
		<h3>Information</h3>
		<p>Please select the most applicable option for each statement.</p>
	</div>
</div>
</div>

<?php get_footer(); ?>