<?php

include "load.php";



$page = $_POST['page'];

$perPage = $_POST['per_page'] ?: 25;

$search = $_GET['search'];

if(!$search) {
    die(json_encode([]));
}

$offset = ($page - 1) * $perPage;

$courses = [];

$courses = $lardb->get_results("SELECT * FROM LearningDelivery WHERE LearnAimRef LIKE '%$search%' OR LearnAimRefTitle LIKE '%$search%' LIMIT $perPage", ARRAY_A);
$awardOrgs = [];

$courses = array_map(function ($res) use ($awardOrgs) {

    global $lardb;

    $finalArray = [
        $res['LearnAimRef'],
        $res['LearnAimRefTitle'],
        $res['NotionalNVQLevel'],
    ];

    if($res['GuidedLearningHours']) {
        $finalArray[] = $res['GuidedLearningHours'];
    } else {
        $finalArray[] = 'N/A';
    }


    // Awarding Organisation
    if(!array_key_exists($res['AwardOrgCode'], $awardOrgs)) {
        $org = $lardb->get_row("SELECT * FROM AwardOrgCode WHERE AwardOrgCode = '$res[AwardOrgCode]'", ARRAY_A);
        $awardOrgs[$org['AwardOrgCode']] = $org['AwardOrgName'];
    }

    $finalArray[] = $awardOrgs[$res['AwardOrgCode']];

    //Date
    $lastValid = $lardb->get_row("SELECT * FROM Validity WHERE LearnAimRef = '$res[LearnAimRef]' ORDER BY StartDate DESC", ARRAY_A);

    $finalArray[] = date('d M Y', strtotime($lastValid['LastNewStartDate']));
    $finalArray[] = "<a href='course-overview.php?ref=$res[LearnAimRef]'><i class='fas fa-search fa-lg'></i></a>";

    return $finalArray;
}, $courses);



die(json_encode($courses));