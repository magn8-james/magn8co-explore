<?php
include 'load.php';
include 'load-assessment.php';
$cus = getCustomer();
if (!$cus) {
	header('Location: assessment-contact-details.php?addlearner=1');
}
$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-learning-barriers.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$cats = $scdb->get_results("SELECT * FROM learning_barrier_categories", ARRAY_A);

$myAnswers = $scdb->get_results("SELECT * FROM assessment_learning_barriers WHERE assessmentID = $_SESSION[assessmentID]", ARRAY_A);
$RAG = array_column($myAnswers, 'value', 'barrierID');
$comments = array_column($myAnswers, 'comments', 'barrierID');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

	$oldAnswers = $myAnswers; // Save old answers for comparison

	$scdb->query("DELETE FROM assessment_learning_barriers WHERE assessmentID = $_SESSION[assessmentID]");

	foreach ($_POST['barriers'] as $barrierID => $barrier) {
		$newRAG = $barrier['RAG'];
		$newComments = $barrier['comments'] ?: 'NULL';
		$scdb->insert('assessment_learning_barriers', [
			'assessmentID' => $_SESSION['assessmentID'],
			'barrierID' => $barrierID,
			'value' => $newRAG,
			'comments' => $newComments
		]);

		$oldAnswer = array_filter($oldAnswers, function ($answer) use ($barrierID) {
			return $answer['barrierID'] == $barrierID;
		});

		if ($oldAnswer) {
			$oldRAG = $oldAnswer[0]['value'];
			$oldComments = $oldAnswer[0]['comments'];
			$isDifferent = $oldRAG != $newRAG || $oldComments != $newComments;
		} else {
			$isDifferent = true;
		}

		if ($isDifferent) {
			$scdb->insert('learner_history', ['leadID' => $cus['ID'], 'action' => "Updated Learning Barriers", 'userID' => $auid]);
		}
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
					<hr>
					<table style="width: 100%">
						<thead>
							<tr>
								<th></th>
								<th style="padding: 5px;">RED</th>
								<th style="padding: 5px;">AMBER</th>
								<th style="padding: 5px;">GREEN</th>
								<th style="padding: 5px;">COMMENTS</th>
							</tr>
						</thead>
						<tbody>
							<?php
							foreach ($cats as $category) {
								$items = $scdb->get_results("SELECT * FROM learning_barriers WHERE categoryID = $category[ID]", ARRAY_A); ?>

								<tr style="background: #dddddd">
									<td colspan="5" style="padding: 8px; font-weight: bold;"><?php echo $category['barrierTitle']; ?></td>
								</tr>

								<?php foreach ($items as $item) { ?>
									<tr>
										<td><?php echo $item['description']; ?></td>
										<td>
											<input type="radio" name="barriers[<?php echo $item['ID']; ?>][RAG]" value="1" required <?php echo $RAG[$item['ID']] == 1 ? 'checked' : ''; ?>>
										</td>
										<td>
											<input type="radio" name="barriers[<?php echo $item['ID']; ?>][RAG]" value="2" required <?php echo $RAG[$item['ID']] == 2 ? 'checked' : ''; ?>>
										</td>
										<td>
											<input type="radio" name="barriers[<?php echo $item['ID']; ?>][RAG]" value="3" required <?php echo $RAG[$item['ID']] == 3 ? 'checked' : ''; ?>>
										</td>
										<td>
											<input type="text" class="form-control" name="barriers[<?php echo $item['ID']; ?>][comments]" value="<?php echo $comments[$item['ID']]; ?>">
										</td>
									</tr>
							<?php }
							} ?>
						</tbody>
					</table>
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