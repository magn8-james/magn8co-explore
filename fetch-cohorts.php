<?php
include "load.php";

if (isset($_POST['courseID']) && isset($_POST['courseType'])) {
    $courseID = $_POST['courseID'];
    $courseType = $_POST['courseType'];

    //based on course type, fetch the relevant cohorts
    if ($courseType == 'ESFA') {
        $cohorts = $scdb->get_results("SELECT * FROM course_cohorts WHERE courseID = '" . $courseID . "'");
    } else if ($courseType == 'Commercial') {
        $cohorts = $scdb->get_results("SELECT * FROM commercial_course_cohorts WHERE courseID = '" . $courseID . "'");
    }

    //if cohorts are found, return them as options
    if (!empty($cohorts)) {
        foreach ($cohorts as $cohort) {
            echo '<option value="' . $cohort->ID . '">' . $cohort->cohortNumber . '</option>';
        }
    } else {
        //no cohorts found, return a default option
        echo '<option value="">No cohorts available</option>';
    }
} else {
    //handle the case where POST data is not set
    echo '<option value="">Invalid course selection</option>';
}
