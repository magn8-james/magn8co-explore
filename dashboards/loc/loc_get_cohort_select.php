<?php
include "../../load.php";

if (isset($_GET['userID']))
{
    $userID = $_GET['userID'];

    if ($userID != "All")
    {
        $cohorts = $scdb->get_results("SELECT cc.ID, cc.cohortNumber FROM onboarding_coach_cohorts AS occ LEFT JOIN course_cohorts AS cc ON occ.cohortID = cc.ID WHERE occ.userID = '" . $userID . "' AND cc.active = 1 ORDER BY cohortNumber ASC;");
    }
    else
    {
        $cohorts = $scdb->get_results("SELECT cc.ID, cc.cohortNumber FROM onboarding_coach_cohorts AS occ LEFT JOIN course_cohorts AS cc ON occ.cohortID = cc.ID WHERE cc.active = 1 ORDER BY cohortNumber ASC;");
    }

    $response = [];
    foreach ($cohorts as $cohort)
    {
        $response[] =
        [
            'cohortID' => $cohort->ID,
            'cohortNumber' => $cohort->cohortNumber
        ];
    }


    // var_dump($userID, $cohorts, $response);
    echo json_encode($response);
}