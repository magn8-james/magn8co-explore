<?php
include 'validate.php';
session_start();

if ($learnerCourse->startILPLink == $id)
{
	$type = "start";
}
else if ($learnerCourse->middleILPLink == $id)
{
	$type = "middle";
}
else
{
	$type = "end";
}

$ratingHeaders = $scdb->get_results("SELECT * FROM course_ilp_headers WHERE courseID = '" . $learnerCourse->courseID . "' AND type = 'rating' AND active = 1;");
$textHeaders = $scdb->get_results("SELECT * FROM course_ilp_headers WHERE courseID = '" . $learnerCourse->courseID . "' AND type = '" . $type . "' AND active = 1;");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['submitILP'] == "submitILP") 
{
	$ratingAnswers = isset($_POST['ratingAnswers']) ? $_POST['ratingAnswers'] : "";
	$textAnswers = isset($_POST['textAnswers']) ? $_POST['textAnswers'] : "";
	$ratingQuestions = [];
	$textQuestions = [];

	foreach ($ratingHeaders as $key => $header)
	{
		$questions = $scdb->get_results("SELECT * FROM course_ilp WHERE courseID = '" . $learnerCourse->courseID . "' AND questionType = 'rating' AND headerID = '" . $header->ID . "' AND active = 1;");
		foreach ($questions as $question)
		{
			array_push($ratingQuestions, $question);
		}
	}
	
	foreach ($ratingQuestions as $key => $question)
	{
		$exists = $scdb->get_var("SELECT COUNT(*) FROM learner_course_ilp WHERE learnerCourseID = '" . $learnerCourse->courseID . "' AND questionID = '" . $question->ID . "' AND type = '" . $type . "';");
		if ($exists >= 1)
		{
			$updated = $scdb->query("UPDATE learner_course_ilp SET answer = '" . addslashes($ratingAnswers[$key]) . "' WHERE learnerCourseID = '" . $learnerCourse->ID . "' AND questionID = '" . $question->ID . "' AND type = '" . $type . "';");
		}
		else
		{
			$inserted = $scdb->insert("learner_course_ilp",
			[
				"learnerCourseID" => $learnerCourse->ID,
				"questionID" => $question->ID,
				"type" => $type,
				"answer" => addslashes($ratingAnswers[$key]),
			]);
		}
	}

	foreach ($textHeaders as $key => $header)
	{
		$questions = $scdb->get_results("SELECT * FROM course_ilp WHERE courseID = '" . $learnerCourse->courseID . "' AND questionType = '" . $type . "' AND headerID = '" . $header->ID . "' AND active = 1;");
		foreach ($questions as $question)
		{
			array_push($textQuestions, $question);
		}
	}

	foreach ($textQuestions as $key => $question)
	{
		$exists = $scdb->get_var("SELECT COUNT(*) FROM learner_course_ilp WHERE learnerCourseID = '" . $learnerCourse->ID . "' AND questionID = '" . $question->ID . "' AND type = '" . $type . "';");
		if ($exists >= 1)
		{
			$updated = $scdb->query("UPDATE learner_course_ilp SET answer = '" . addslashes($textAnswers[$key]) . "' WHERE learnerCourseID = '" . $learnerCourse->ID . "' AND questionID = '" . $question->ID . "' AND type = '" . $type . "';");
		}
		else
		{
			$inserted = $scdb->insert("learner_course_ilp",
			[
				"learnerCourseID" => $learnerCourse->ID,
				"questionID" => $question->ID,
				"type" => $type,
				"answer" => addslashes($textAnswers[$key]),
			]);
		}
	}

	header("Location: sign-ilp.php?id=" . $id . "&type=" . $type);
}

?>
<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="">
	<meta name="author" content="">
	<link rel="icon" type="image/png" sizes="16x16" href="../assets/images/netcom-favicon.png">
	<title><?php echo site_name(); ?> | powered by magn8</title>
	<link href="../dist/css/style.min.css" rel="stylesheet">
	<script src="../assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<link href="../dist/css/pages/dashboard1.css" rel="stylesheet">
</head>

<body>
	<?php get_upload_topbar(); ?>

	<div class="row mt-5">
		<div class="col-12 col-md-6 offset-md-3">
			<div class="card mt-2">
				<div class="card-body">
					<h4 class="section_title card-title mb-0">Your ILP</h4>
					<form method="POST">
						<?php 
							foreach ($ratingHeaders as $header)
							{
						?>
								<div class="row">
									<h4 class="col-12 align-self-center py-2 my-0"><strong><?php echo $header->title; ?></strong></h4>
								</div>
								<hr class="my-0">
						<?php
                                $ratingQuestions = $scdb->get_results("SELECT * FROM course_ilp WHERE courseID = '" . $learnerCourse->courseID . "' AND questionType = 'rating' AND headerID = '" . $header->ID . "' AND active = 1;");
								foreach ($ratingQuestions as $question)
								{
						?>
									<div class="row my-2">
										<div class="col-6 align-self-center"><strong><?php echo $question->title; ?></strong></div>
										<div class="col-3"></div>
										<div class="col-3">
											<select name="ratingAnswers[]" class="form-control" required>
												<option value="">--- Please Select ---</option>
												<option value="1">1</option>
												<option value="2">2</option>
												<option value="3">3</option>
												<option value="4">4</option>
												<option value="5">5</option>
												<option value="6">6</option>
												<option value="7">7</option>
												<option value="8">8</option>
												<option value="9">9</option>
												<option value="10">10</option>
											</select>
										</div>
									</div>
									<hr class="my-0">
						<?php
								}
							}

							foreach ($textHeaders as $header)
							{
						?>
								<div class="row">
									<h4 class="col-12 align-self-center py-2 my-0"><strong><?php echo $header->title; ?></strong></h4>
								</div>
								<hr class="my-0">
						<?php
								$textQuestions = $scdb->get_results("SELECT * FROM course_ilp WHERE courseID = '" . $learnerCourse->courseID . "' AND questionType = '" . $type . "' AND headerID = '" . $header->ID . "' AND active = 1;");
								foreach ($textQuestions as $question)
								{
						?>
									<div class="row my-2">
										<div class="col-6 align-self-center"><strong><?php echo $question->title; ?></strong></div>
										<div class="col-6">
											<textarea name="textAnswers[]" class="form-control" rows="3" placeholder="Details..." required></textarea>
										</div>
									</div>
									<hr class="my-0">
						<?php
								}
							}
						?>
						<button type="submit" class="btn btn-md btn-info mt-2" name="submitILP" value="submitILP">Submit ILP</button>
					</form>
				</div>
			</div>
		</div>
	</div>
	<?php get_footer(); ?>
</body>

</html>