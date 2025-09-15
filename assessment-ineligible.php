<?php
include 'load.php';
include 'load-assessment.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$title = "Not Eligible";
$step = 23;

$ep = $scdb->get_row("SELECT * FROM assessment_eligibility WHERE assessmentID = $_SESSION[assessmentID]", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$ne_residential = isset($_POST['ne_residential']) ? $_POST['ne_residential'] : 0;
	$ne_otherCourse = isset($_POST['ne_otherCourse']) ? $_POST['ne_otherCourse'] : 0;
	$ne_employed = isset($_POST['ne_employed']) ? $_POST['ne_employed'] : 0;
	$ne_age = isset($_POST['ne_age']) ? $_POST['ne_age'] : 0;
    if ($ep) {
        $scdb->query("UPDATE assessment_eligibility SET ne_residential = '" . $ne_residential . "', ne_otherCourse = '".$ne_otherCourse."', ne_employed = '".$ne_employed."', ne_age = '".$ne_age."' WHERE assessmentID = $_SESSION[assessmentID]");
    } else {
        $scdb->insert('assessment_eligibility', [
            'assessmentID' => $_SESSION['assessmentID'],
            'ne_residential' => $ne_residential,
			'ne_otherCourse' => $ne_otherCourse,
			'ne_employed' => $ne_employed,
			'ne_age' => $ne_age
        ]);
    }

    $scdb->query("UPDATE assessments SET status = $step WHERE ID = $_SESSION[assessmentID] AND status < $step", ARRAY_A);
	
	header("Location: view-learner.php");

    
}

get_header_top();
get_header_end('assessment'); ?>

<div class="container-lg">
	<div class="row" id="assessment">
		<div class="assessment-nav">
            <?php include 'templates/partial/process.php'; ?>
		</div>
		<div class="assessment-form">
			<p>Thank you for your time, that is all we need at the moment from yourself, we can now submit your application. If you have been successful to process onto the next stage one of our Employment Support Team will be in touch by the end of the week via telephone.</p>
			<form method="post">
                <div class="form-group mt-3">
                    <label class="row align-items-center mt-4">
                        <div class="col-1 text-left">
                            <input type="checkbox" name="ne_residential" value="1" <?php if($ep['ne_residential'] == 1){?>checked<?php } ?> class="jp-tick">
                        </div>
                        <div class="col-11">
                            <span class="control-label">Not Eligible - Residential</span>
                        </div>
                    </label>
                </div>
                <div class="form-group mt-3">
                    <label class="row align-items-center mt-4">
                        <div class="col-1 text-left">
                            <input type="checkbox" name="ne_otherCourse" value="1" <?php if($ep['ne_otherCourse'] == 1){?>checked<?php } ?> class="jp-tick">
                        </div>
                        <div class="col-11">
                            <span class="control-label">Not Eligible - Other Course</span>
                        </div>
                    </label>
                </div>
                <div class="form-group mt-3">
                    <label class="row align-items-center mt-4">
                        <div class="col-1 text-left">
                            <input type="checkbox" name="ne_employed" value="1" <?php if($ep['ne_employed'] == 1){?>checked<?php } ?> class="jp-tick">
                        </div>
                        <div class="col-11">
                            <span class="control-label">Not Eligible - Employed Full Time</span>
                        </div>
                    </label>
                </div>
                <div class="form-group mt-3">
                    <label class="row align-items-center mt-4">
                        <div class="col-1 text-left">
                            <input type="checkbox" name="ne_age" value="1" <?php if($ep['ne_age'] == 1){?>checked<?php } ?> class="jp-tick">
                        </div>
                        <div class="col-11">
                            <span class="control-label">Not Eligible - Too Young</span>
                        </div>
                    </label>
                </div>
				
				<button class="btn btn-md btn-auto bg-blue text-white block">Submit</button>
				
			</form>
		</div>
		<div class="assessment-detail">
			<p>Learner is not eligible.</p>
		</div>
	</div>
</div>

<?php get_footer(); ?>
