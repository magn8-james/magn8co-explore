<?php
$pa = $scdb->get_results("SELECT * FROM onboarding_prior_attainments WHERE leadID = '".$lid."'", ARRAY_A)[0];
$maxLevel = $scdb->get_var("SELECT fe_display FROM ilr_PriorLevel WHERE code = '".$pa['maxLevel']."'");
if($pa['otherTraining'] == 1){
	$pa_data = [
        'maxLevel' => $maxLevel,
        'otherTraining' => 'Yes',
		'qualName' => $pa['otherQualName'],
		'qualLevel' => $pa['otherQualLevel'],
		'qualProvider' => $pa['otherProvider']
    ];
} else {
	$pa_data = [
        'maxLevel' => $maxLevel,
        'otherTraining' => 'No'
    ];
}

?>