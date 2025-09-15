<?php
include 'load.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=status_report.csv');

$selectedType = isset($_POST['courseType']) ? $_POST['courseType'] : 'all';
$selectedUser = isset($_POST['user']) ? $_POST['user'] : 'all';
$selectedStatus = isset($_POST['status']) ? $_POST['status'] : 'all';
$selectedPostcode = isset($_POST['postcode']) ? $_POST['postcode'] : '';
$selectedArea = isset($_POST['area']) ? $_POST['area'] : 'all';
$selectedSource = isset($_POST['source']) ? $_POST['source'] : 'all';

$today = date('Y-m-d');
$day2 = date('Y-m-d', strtotime($today . "-1 day"));
$day7 = date('Y-m-d', strtotime($today . "-6 days"));
$day8 = date('Y-m-d', strtotime($today . "-7 days"));
$day14 = date('Y-m-d', strtotime($today . "-13 days"));
$day15 = date('Y-m-d', strtotime($today . "-14 days"));
$day21 = date('Y-m-d', strtotime($today . "-20 days"));
$day22 = date('Y-m-d', strtotime($today . "-21 days"));
$day28 = date('Y-m-d', strtotime($today . "-27 days"));

$aul = isset($aul) ? $aul : null;

$whereSource = ($selectedSource != 'all' && $aul != 18) ? " AND sourceID = '" . intval($selectedSource) . "'" : "";
$whereUploader = ($aul == 17) ? " AND uploaderID = '" . $auid . "'" : "";
$whereType = ($selectedType != "all") ? " AND courseChosen = '" . $scdb->escape($selectedType) . "'" : "";
$whereUser = ($selectedUser != 'all') ? " AND resourceID = '" . intval($selectedUser) . "'" : "";
$whereStatus = ($selectedStatus != 'all') ? " AND status = '" . intval($selectedStatus) . "'" : "";
$whereArea = ($selectedArea != 'all') ? " AND learnerLocation = '" . $scdb->escape($selectedArea) . "'" : "";

$wherePostcode = '';
if (!empty($selectedPostcode)) {
    if ($selectedPostcode == 'no_postcode') {
        $wherePostcode = " AND (postcode IS NULL OR postcode = '')";
    } else {
        $selectedPostcodeNormalized = strtoupper(str_replace(' ', '', $selectedPostcode));
        $selectedPostcodeEscaped = $scdb->escape($selectedPostcodeNormalized);

        if (substr($selectedPostcodeEscaped, -4) === '*NUM') {
            $postcodePrefix = substr($selectedPostcodeEscaped, 0, -4);
            $wherePostcode = " AND REPLACE(UPPER(postcode), ' ', '') REGEXP '^" . $postcodePrefix . "[0-9]'";
        } elseif (substr($selectedPostcodeEscaped, -1) === '*') {
            $postcodePrefix = substr($selectedPostcodeEscaped, 0, -1);
            $wherePostcode = " AND REPLACE(UPPER(postcode), ' ', '') LIKE '" . $postcodePrefix . "%'";
        } else {
            $wherePostcode = " AND REPLACE(UPPER(postcode), ' ', '') = '" . $selectedPostcodeEscaped . "'";
        }
    }
}

$output = fopen('php://output', 'w');
fputcsv($output, array('Status Name', 'Cases', '1 day', '2-7 days', '8-14 days', '15-21 days', '22-28 days', '29+ days'));

$statuses = $scdb->get_results("SELECT * FROM status ORDER BY status ASC");
foreach ($statuses as $status) {
    $statusID = intval($status->ID);
    $queryFilters = $whereType . $whereUser . $whereStatus . $wherePostcode . $whereArea . $whereSource;


    $cases = $scdb->get_var("SELECT COUNT(*) FROM leads WHERE status = '$statusID' $queryFilters $whereUploader");
    $c_today = $scdb->get_var("SELECT COUNT(*) FROM leads WHERE status = '$statusID' AND statusUpdate = '$today' $queryFilters $whereUploader");
    $c_2_7 = $scdb->get_var("SELECT COUNT(*) FROM leads WHERE status = '$statusID' AND ((statusUpdate <= '$day2') AND (statusUpdate >= '$day7')) $queryFilters $whereUploader");
    $c_8_14 = $scdb->get_var("SELECT COUNT(*) FROM leads WHERE status = '$statusID' AND ((statusUpdate <= '$day8') AND (statusUpdate >= '$day14')) $queryFilters $whereUploader");
    $c_15_21 = $scdb->get_var("SELECT COUNT(*) FROM leads WHERE status = '$statusID' AND ((statusUpdate <= '$day15') AND (statusUpdate >= '$day21')) $queryFilters $whereUploader");
    $c_22_28 = $scdb->get_var("SELECT COUNT(*) FROM leads WHERE status = '$statusID' AND ((statusUpdate <= '$day22') AND (statusUpdate >= '$day28')) $queryFilters $whereUploader");
    $c_29 = $scdb->get_var("SELECT COUNT(*) FROM leads WHERE status = '$statusID' AND statusUpdate < '$day28' $queryFilters $whereUploader");

    fputcsv($output, array($status->status, $cases, $c_today, $c_2_7, $c_8_14, $c_15_21, $c_22_28, $c_29));
}

fclose($output);
?>