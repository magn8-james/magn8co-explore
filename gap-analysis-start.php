<?php
include 'load.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
$cus = getCustomer();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_user'] == 'add_user') {
	$check = $scdb->get_var("SELECT * FROM learner_gap_analysis WHERE leadID = '" . $cus['ID'] . "' AND testTime = 'Start'");
	if (!$check) {
		$inserted = $scdb->insert('learner_gap_analysis', [
			'leadID' => $cus['ID'],
			'testTime' => 'Start',
			'q1' => $_POST['q1'],
			'q2' => $_POST['q2'],
			'q3' => $_POST['q3'],
			'q4' => $_POST['q4'],
			'q5' => $_POST['q5'],
			'q6' => $_POST['q6'],
			'q7' => $_POST['q7'],
			'q8' => $_POST['q8'],
			'q9' => $_POST['q9'],
			'q10' => $_POST['q10'],
			'q11' => $_POST['q11'],
			'q12' => $_POST['q12'],
			'q13' => $_POST['q13'],
			'q14' => $_POST['q14'],
			'q15' => $_POST['q15'],
			'q16' => $_POST['q16'],
			'q17' => $_POST['q17'],
			'q18' => $_POST['q18'],
			'q19' => $_POST['q19'],
			'q20' => $_POST['q20'],
			'q21' => $_POST['q21'],
			'q22' => $_POST['q22'],
			'q23' => $_POST['q23'],
			'q24' => $_POST['q24'],
			'q25' => $_POST['q25'],
			'q26' => $_POST['q26'],
			'q27' => $_POST['q27'],
			'q28' => $_POST['q28'],
			'q29' => $_POST['q29'],
			'q30' => $_POST['q30'],
			'q31' => $_POST['q31'],
			'q32' => $_POST['q32']
		]);
		if ($inserted) {
			$scdb->insert('learner_history', [
				'leadID' => $cus['ID'],
				'action' => "Completed Start Gap Analysis",
				'userID' => $auid
			]);
		}
	} else {
		$updated = $scdb->query("UPDATE learner_gap_analysis SET 
            q1 = '" . $_POST['q1'] . "', 
            q2 = '" . $_POST['q2'] . "', 
            q3 = '" . $_POST['q3'] . "', 
            q4 = '" . $_POST['q4'] . "', 
            q5 = '" . $_POST['q5'] . "', 
            q6 = '" . $_POST['q6'] . "', 
            q7 = '" . $_POST['q7'] . "', 
            q8 = '" . $_POST['q8'] . "', 
            q9 = '" . $_POST['q9'] . "', 
            q10 = '" . $_POST['q10'] . "', 
            q11 = '" . $_POST['q11'] . "', 
            q12 = '" . $_POST['q12'] . "', 
            q13 = '" . $_POST['q13'] . "', 
            q14 = '" . $_POST['q14'] . "', 
            q15 = '" . $_POST['q15'] . "', 
            q16 = '" . $_POST['q16'] . "', 
            q17 = '" . $_POST['q17'] . "', 
            q18 = '" . $_POST['q18'] . "', 
            q19 = '" . $_POST['q19'] . "', 
            q20 = '" . $_POST['q20'] . "', 
            q21 = '" . $_POST['q21'] . "', 
            q22 = '" . $_POST['q22'] . "', 
            q23 = '" . $_POST['q23'] . "', 
            q24 = '" . $_POST['q24'] . "', 
            q25 = '" . $_POST['q25'] . "', 
            q26 = '" . $_POST['q26'] . "', 
            q27 = '" . $_POST['q27'] . "', 
            q28 = '" . $_POST['q28'] . "', 
            q29 = '" . $_POST['q29'] . "', 
            q30 = '" . $_POST['q30'] . "', 
            q31 = '" . $_POST['q31'] . "', 
            q32 = '" . $_POST['q32'] . "' 
            WHERE leadID = '" . $cus['ID'] . "' AND testTime = 'Start'");
		if ($updated) {
			$scdb->insert('learner_history', [
				'leadID' => $cus['ID'],
				'action' => "Updated Start Gap Analysis",
				'userID' => $auid
			]);
		}
	}

	header('Location: view-learner.php');
}
$ga = $scdb->get_results("SELECT * FROM learner_gap_analysis WHERE leadID = '" . $cus['ID'] . "' AND testTime = 'Start'", ARRAY_A)[0];
$cus = getCustomer();
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">


<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>

<body class="horizontal-nav skin-megna fixed-layout">
	<div class="preloader">
		<div class="loader">
			<div class="loader__figure"></div>
			<p class="loader__label">Gap Analysis Start</p>
		</div>
	</div>

	<div id="main-wrapper">
		<?php
		get_topbar();
		get_leftbar();
		?>
		<div class="page-wrapper">
			<div class="container-fluid">
				<div class="row page-titles">
					<!--- BREADCUMBS --->
					<div class="col-md-5 align-self-center">
						<h2 class="text-themecolor w600"><?php echo $cus['firstName'] . ' ' . $cus['lastName']; ?></h2>
					</div>
					<div class="col-md-7 align-self-center text-right">
						<div class="d-flex justify-content-end align-items-center">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item active">Gap Analysis - Start of Programme</li>
							</ol>
							<a href="view-learner.php">
								<button type="button" class="btn btn-info btn-md ml-3 ml-3">Back to Learner View</button>
							</a>
						</div>
					</div>
				</div>

				<!--- PAGE CONTENT --->
				<div class="row">
					<div class="col-12 col-md-8">
						<div class="card">
							<div class="card-body">
								<h3 class="card-title">Gap Analysis - Start of Programme</h3>
								<hr>
								<form class="form-horizontal p-t-20" method="post">
									<div class="row">
										<div class="col-12 ga_info text-center">
											Read the statements and score yourself against each comment with 1 being least least like you and 10 being most like you
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											<strong>Maths</strong> - I am confident with maths skills such as multiplication, fractions and percentages in everyday life.
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q1" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q1'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											<strong>English</strong> - I am confident I have strong undrstanding of English language and use of spelling, punctuation and grammar
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q2" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q2'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											<strong>IT</strong> - I am confident with my ability with using IT systems such as Microsoft Word, Excel and Outlook
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q3" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q3'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-12 ga_info text-center">
											Time Management
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I am always on time when I start something new
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q4" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q4'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I am always punctual and manage my time well
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q5" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q5'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I am reliable and turn up when I am needed
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q6" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q6'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-12 ga_info text-center">
											Confidence
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I always introduce myself to people that I do not know
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q7" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q7'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I feel comfortable talking to new people
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q8" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q8'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I am willing to contribute to discussions and explore other points of view
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q9" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q9'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-12 ga_info text-center">
											Working with others
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I enjoy working with other people
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q10" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q10'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I like working with others who are different to me
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q11" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q11'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I listen without interrupting others
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q12" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q12'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I ask others for help when I need it
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q13" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q13'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-12 ga_info text-center">
											Communication
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I communicate my feelings to other well
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q14" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q14'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I pass on simple instructions or messages to other people
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q15" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q15'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I avoid swearing or using inappropriate language when talking to different people
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q16" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q16'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I ask questions if I am unsure of what to do
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q17" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q17'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-12 ga_info text-center">
											Presentation Skills
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I make a good impression on people I meet for the first time
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q18" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q18'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I understand and respect the importance of good personal hygiene
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q19" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q19'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I am aware of my body language and the impact it has on people
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q20" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q20'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-12 ga_info text-center">
											Motivation
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I am happy to try out new tasks
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q21" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q21'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I am able to cope when things do not go to plan
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q22" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q22'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I avoid distraction when carrying out a task
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q23" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q23'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I pull myself together quickly after a set back
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q24" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q24'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I set realistic goals for myself
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q25" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q25'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>


									<div class="row">
										<div class="col-12 ga_info text-center">
											Personal Skills
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I get on with other people
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q26" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q26'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I behave in an appropriate manner in different situations
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q27" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q27'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I stay calm under pressure and have a can do attitude
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q28" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q28'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I take responsibility for my actions and behaviours
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q29" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q29'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-12 ga_info text-center">
											Values
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I respect other peoples cultures, beliefs and abilities
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q30" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q30'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I consider the affect of my attitude might have on others
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q31" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q31'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>
									<div class="row align-items-center ga_question p-2">
										<div class="col-sm-8">
											I act in an honest and inclusive manner
										</div>
										<div class="col-sm-4 text-center">
											<div class="input-group">
												<select name="q32" class="form-control">
													<option value="" selected>--- please select ---</option>
													<?php
													for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i; ?>" <?php echo $ga['q32'] == $i ? 'selected' : ''; ?>><?php echo $i; ?>
														<?php } ?>
												</select>
											</div>
										</div>
									</div>


							</div>
						</div>

						<div class="form-group row mb-5">
							<div class="col-sm-9">
								<button type="submit" name="add_user" value="add_user" class="btn btn-info btn-lg waves-effect waves-light">Submit Gap Analysis</button> <a href="view-learner.php"><button type="button" class="btn btn-secondary btn-lg">Cancel</button></a>
							</div>
						</div>
						</form>
					</div>
					<div class="col-12 col-md-4">
						<div class="card bg-dark">
							<div class="card-body">
								<h3>Information</h3>
								<p>Answer every question by marking an honest score out of 10, where 1 being Least Like You and 10 being Most Like You.</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>



		<footer class="footer">
			<?php include("inc/footer-text.php"); ?>
		</footer>
		<!-- ============================================================== -->
		<!-- End footer -->
		<!-- ============================================================== -->
	</div>
	<!-- ============================================================== -->
	<!-- End Wrapper -->
	<!-- ============================================================== -->
	<!-- ============================================================== -->
	<!-- All Jquery -->
	<!-- ============================================================== -->
	<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<!-- Bootstrap popper Core JavaScript -->
	<script src="assets/node_modules/popper/popper.min.js"></script>
	<script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
	<!-- slimscrollbar scrollbar JavaScript -->
	<script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
	<!--Wave Effects -->
	<script src="dist/js/waves.js"></script>
	<!--Menu sidebar -->
	<script src="dist/js/sidebarmenu.js"></script>
	<!--Custom JavaScript -->
	<script src="dist/js/custom.min.js"></script>
	<!-- ============================================================== -->
	<!-- This page plugins -->
	<!-- ============================================================== -->
</body>

</html>