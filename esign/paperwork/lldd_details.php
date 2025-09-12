<?php
$lldd = $scdb->get_results("SELECT * FROM onboarding_lldd_health WHERE leadID = '".$lid."'", ARRAY_A)[0];

if($lldd['lldd'] == 1){ $llddType = 'Yes'; } else { $llddType = 'No'; }
$lldd_4_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '4'");
if($lldd_4_check){ $lldd_4 = 'On'; } else { $lldd_4 = ''; }
$lldd_5_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '5'");
if($lldd_5_check){ $lldd_5 = 'On'; } else { $lldd_5 = ''; }
$lldd_6_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '6'");
if($lldd_6_check){ $lldd_6 = 'On'; } else { $lldd_6 = ''; }
$lldd_7_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '7'");
if($lldd_7_check){ $lldd_7 = 'On'; } else { $lldd_7 = ''; }
$lldd_8_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '8'");
if($lldd_8_check){ $lldd_8 = 'On'; } else { $lldd_8 = ''; }
$lldd_9_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '9'");
if($lldd_9_check){ $lldd_9 = 'On'; } else { $lldd_9 = ''; }
$lldd_10_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '10'");
if($lldd_10_check){ $lldd_10 = 'On'; } else { $lldd_10 = ''; }
$lldd_11_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '11'");
if($lldd_11_check){ $lldd_11 = 'On'; } else { $lldd_11 = ''; }
$lldd_12_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '12'");
if($lldd_12_check){ $lldd_12 = 'On'; } else { $lldd_12 = ''; }
$lldd_13_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '13'");
if($lldd_13_check){ $lldd_13 = 'On'; } else { $lldd_13 = ''; }
$lldd_14_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '14'");
if($lldd_14_check){ $lldd_14 = 'On'; } else { $lldd_14 = ''; }
$lldd_15_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '15'");
if($lldd_15_check){ $lldd_15 = 'On'; } else { $lldd_15 = ''; }
$lldd_16_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '16'");
if($lldd_16_check){ $lldd_16 = 'On'; } else { $lldd_16 = ''; }
$lldd_93_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '93'");
if($lldd_93_check){ $lldd_93 = 'On'; } else { $lldd_93 = ''; }
$lldd_94_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '94'");
if($lldd_94_check){ $lldd_94 = 'On'; } else { $lldd_94 = ''; }
$lldd_95_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '95'");
if($lldd_95_check){ $lldd_95 = 'On'; } else { $lldd_95 = ''; }
$lldd_96_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '96'");
if($lldd_96_check){ $lldd_96 = 'On'; } else { $lldd_96 = ''; }
$lldd_97_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '97'");
if($lldd_97_check){ $lldd_97 = 'On'; } else { $lldd_97 = ''; }
$lldd_98_check = $scdb->get_var("SELECT * FROM onboarding_health_problems WHERE leadID = '".$lid."' AND healthProblemID = '98'");
if($lldd_98_check){ $lldd_98 = 'On'; } else { $lldd_98 = ''; }

$llddp = $scdb->get_var("SELECT healthProblemID FROM onboarding_health_problems WHERE leadID = '".$lid."' AND isPrimary = '1'");
$primary = $scdb->get_var("SELECT fe_display FROM ilr_LDDCat WHERE code = '".$llddp."'");


$lldd_data = [
	'lldd' => $llddType,
	'lldd_4' => $lldd_4,
	'lldd_5' => $lldd_5,
	'lldd_6' => $lldd_6,
	'lldd_7' => $lldd_7,
	'lldd_8' => $lldd_8,
	'lldd_9' => $lldd_9,
	'lldd_10' => $lldd_10,
	'lldd_11' => $lldd_11,
	'lldd_12' => $lldd_12,
	'lldd_13' => $lldd_13,
	'lldd_14' => $lldd_14,
	'lldd_15' => $lldd_15,
	'lldd_16' => $lldd_16,
	'lldd_93' => $lldd_93,
	'lldd_94' => $lldd_94,
	'lldd_95' => $lldd_95,
	'lldd_96' => $lldd_96,
	'lldd_97' => $lldd_97,
	'lldd_98' => $lldd_98,
	'llddPrimary' => $primary,
	'ehcp' => $lldd['ehcp'],
	'llddInfo' => $lldd['support']
];
?>