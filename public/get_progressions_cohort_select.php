<?php
include "load.php";

if (isset($_GET['userID']))
{
    $userID = $_GET['userID'];

    if ($userID != "All")
    {
        $cohorts = $scdb->get_results("SELECT cc.ID, cc.cohortNumber FROM careers_coach_cohorts AS ccc LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID WHERE ccc.userID = '" . $userID . "' AND cc.active = 1 ORDER BY cohortNumber ASC;");
    }
    else
    {
        $cohorts = $scdb->get_results("SELECT cc.ID, cc.cohortNumber FROM careers_coach_cohorts AS ccc LEFT JOIN course_cohorts AS cc ON ccc.cohortID = cc.ID WHERE active = 1 ORDER BY cohortNumber ASC;");
    }

    $response = [];

    if (is_array($cohorts) && !empty($cohorts) ){
        foreach ($cohorts as $cohort)
        {
            $response[] =
            [
                'cohortID' => $cohort->ID,
                'cohortNumber' => $cohort->cohortNumber
            ];
        }
    }


    // var_dump($userID, $cohorts, $response);
    echo json_encode($response);
}