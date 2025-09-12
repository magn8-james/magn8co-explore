<?php
$qualPlan = $scdb->get_row("SELECT * FROM onboarding_qualification_plan WHERE leadID = " . $id);
$courseName = $scdb->get_var("SELECT c.displayName FROM courses AS c LEFT JOIN learner_courses AS lc ON c.ID = lc.courseID WHERE lc.ID = '" . $learnerCourseID . "'");

$car = $scdb->get_row("SELECT car.*, cc.cohortNumber FROM learner_courses AS lc LEFT JOIN cohort_aims_results AS car ON lc.cohortID = car.cohortID AND lc.learnerID = car.learnerID LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID WHERE lc.learnerID = '" . $id . "' AND lc.ID = '" . $learnerCourseID . "';");

// $course = $scdb->get_row("SELECT * FROM learner_courses WHERE learnerID = '" . $id . "';");
// $courseName = $scdb->get_var("SELECT displayName FROM courses WHERE ID = '" . $course->courseID . "';");
// $dates = $scdb->get_row("SELECT MIN(start_date) AS startDate, MAX(end_date) AS endDate FROM cohort_aims WHERE cohortID = '" . $course->cohortID . "';");
$plh = $scdb->get_var("SELECT ca.plh FROM learner_courses AS lc LEFT JOIN cohort_aims AS ca ON lc.cohortID = ca.cohortID WHERE lc.learnerID = '" . $id . "';");
// $cohortName = $scdb->get_var("SELECT cohortNumber FROM course_cohorts WHERE ID = '" . $course->cohortID . "';");

$course_data = 
[
	'qualPlan' => $courseName,
	'modeAttendance' => $qualPlan->attendanceMode,
	'startDate' => date('d/m/Y', $car->startDate),
	'endDate' => date('d/m/Y', $car->endDate),
	'plh' => $plh,
	'cohortID' => $car->cohortNumber,
	'leadID' => $id
];


// $course_data = [
// 	'qualPlan' => $courseName,
// 	'cohortID' => $qualPlan->cohortID,
// 	'modeAttendance' => $qualPlan->attendanceMode,
// 	'startDate' => date('d/m/Y', $qualPlan->startDate),
// 	'endDate' => date('d/m/Y', $qualPlan->endDate),
// 	'plh' => $plh,
// 	'leadID' => $id
// ];
