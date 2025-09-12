<?php
$lc = $scdb->get_results("SELECT * FROM learner_courses WHERE learnerID = '".$lid."' ORDER BY ID DESC", ARRAY_A)[0];
$course = $scdb->get_results("SELECT * FROM courses WHERE ID = '".$lc['courseID']."'", ARRAY_A)[0];
$cohort = $scdb->get_results("SELECT * FROM course_cohorts WHERE ID = '".$lc['cohortID']."'", ARRAY_A)[0];
$startDate = $scdb->get_var("SELECT start_date FROM cohort_aims WHERE cohortID = '".$lc['cohortID']."' ORDER BY start_date ASC");
$endDate = $scdb->get_var("SELECT end_date FROM cohort_aims WHERE cohortID = '".$lc['cohortID']."' ORDER BY end_date DESC");
$plh = $scdb->get_var("SELECT SUM(plh) FROM cohort_aims WHERE cohortID = '".$lc['cohortID']."'");
if($cohort['online'] == 1) { $modeAttendance = 'Online Delivery'; } else { $modeAttendance = 'Classroom Delivery'; }

$course_data = [
	'qualPlan' => $course['courseName'],
	'modeAttendance' => $modeAttendance,
	'startDate' => date('d/m/Y',strtotime($startDate)),
	'endDate' => date('d/m/Y',strtotime($endDate)),
	'plh' => $plh,
	'cohortID' => $cohort['cohortNumber'],
	'leadID' => $lid
];
?>