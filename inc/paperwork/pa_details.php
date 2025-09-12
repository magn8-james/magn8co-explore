<?php
$pa = $scdb->get_results("SELECT * FROM onboarding_prior_attainments WHERE leadID = '" . $id . "'", ARRAY_A)[0];
$maxLevel = $scdb->get_var("SELECT fe_display FROM ilr_PriorLevel WHERE code = '" . $pa['maxLevel'] . "'");
$level6Subject = $scdb->get_row("SELECT * FROM level_6_options WHERE ID = '" . $pa['level6Subject'] . "'");

//check if variables are set and not empty, otherwise set to empty string
$maxLevel = isset($maxLevel) && !empty($maxLevel) ? $maxLevel : '';
$level6SubjectOptions = isset($level6Subject->options) && !empty($level6Subject->options) ? $level6Subject->options : '';
$otherProviderSkills = isset($pa['otherProviderSkills']) && !empty($pa['otherProviderSkills']) ? $pa['otherProviderSkills'] : '';
$otherQualName = isset($pa['otherQualName']) && !empty($pa['otherQualName']) ? $pa['otherQualName'] : '';
$otherQualLevel = isset($pa['otherQualLevel']) && !empty($pa['otherQualLevel']) ? $pa['otherQualLevel'] : '';
$otherProvider = isset($pa['otherProvider']) && !empty($pa['otherProvider']) ? $pa['otherProvider'] : '';

if ($pa['otherTraining'] == 1) {
    $pa_data = [
        'maxLevel' => $maxLevel,
        'otherTraining' => 'Yes',
        'level6Subject' => $level6SubjectOptions,
        'otherBootcamp' => $otherProviderSkills,
        'qualName' => $otherQualName,
        'qualLevel' => $otherQualLevel,
        'qualProvider' => $otherProvider
    ];
} else {
    $pa_data = [
        'maxLevel' => $maxLevel,
        'otherTraining' => 'No',
        'level6Subject' => $level6SubjectOptions,
        'otherBootcamp' => $otherProviderSkills
    ];
}
