<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

use Dompdf\Dompdf;
$inv = getInvestor($_SESSION['investorID']);

$novated = $scdb->get_results("SELECT * FROM investee_companies WHERE companyStatus = '5'");
$nov_array = array();
foreach($novated as $nov){
    $nov_array[] = $nov->ID;
}
$nov_array = "'".implode("','",$nov_array)."'";

$compcheck = $scdb->get_results("SELECT * FROM investments WHERE investorID = '".$inv['ID']."' AND companyName NOT IN (".$nov_array.") GROUP BY companyName");
$comp_array = array();
foreach($compcheck as $comp){
    $comp_array[] = $comp->companyName;
}
$comp_array = "'".implode("','",$comp_array)."'";

$active_check = $scdb->get_var("SELECT * FROM investee_companies WHERE ID IN (".$comp_array.") AND companyStatus = '4'");
if($active_check >= 1){
	$activeCompanies = 1;
} else {
	$activeCompanies = 0;
}

$sold_check = $scdb->get_var("SELECT * FROM investee_companies WHERE ID IN (".$comp_array.") AND companyStatus = '7'");
if($sold_check >= 1){
	$soldCompanies = 1;
} else {
	$soldCompanies = 0;
}

$zombie_check = $scdb->get_var("SELECT * FROM investee_companies WHERE ID IN (".$comp_array.") AND companyStatus = '8'");
if($zombie_check >= 1){
	$zombieCompanies = 1;
} else {
	$zombieCompanies = 0;
}

$inactive_check = $scdb->get_var("SELECT * FROM investee_companies WHERE ID IN (".$comp_array.") AND (companyStatus = '2' OR companyStatus = '3')");
if($inactive_check >= 1){
	$inactiveCompanies = 1;
} else {
	$inactiveCompanies = 0;
}


$rand = rand(100000,999999);
include ('PDFMerger.php');

$pdf = new PDFMerger;
$pdf->addPDF('pr_reports/cover_letters/'.$inv['ID'].'_030624_cover_letter.pdf', 'all');
$pdf->addPDF('pr_reports/templates/PR_Cover.pdf', 'all');
$pdf->addPDF('pr_reports/ips/'.$inv['ID'].'_030624_ips.pdf', 'all');
if($soldCompanies == 1){
	$pdf->addPDF('pr_reports/sold_companies/'.$inv['ID'].'_030624_sold_companies.pdf', 'all');
}
if($activeCompanies == 1){
	$pdf->addPDF('pr_reports/active_companies/'.$inv['ID'].'_030624_active_companies.pdf', 'all');
}
if($zombieCompanies == 1){
	$pdf->addPDF('pr_reports/zombie_companies/'.$inv['ID'].'_030624_zombie_companies.pdf', 'all');
}
if($inactiveCompanies == 1){
	$pdf->addPDF('pr_reports/closed_companies/'.$inv['ID'].'_030624_closed_companies.pdf', 'all');
}
$pdf->addPDF('pr_reports/introducer/'.$inv['ID'].'_030624_introducer.pdf', 'all');
$pdf->addPDF('pr_reports/templates/PR_Back_Cover.pdf', 'all');


$pdf->merge('file', 'pr_reports/completed_reports/'.$inv['ID'].'_030624_Periodic_Report.pdf');
$pdf->merge('file', 'uploaded_docs/'.$rand.'_'.$inv['ID'].'_030624_Periodic_Report.pdf');
$filename_use = $rand.'_'.$inv['ID'].'_030624_Periodic_Report.pdf';

$inserted = $scdb->insert('investor_key_docs',['invID' => $inv['ID'], 'docName' => $filename_use, 'docType' => 4, 'displayName' => 'Periodic Report', 'agentID' => $auid, 'uploadDate' => $now]);
$inserted = $scdb->insert('investor_history',['invID' => $inv['ID'], 'action' => "The document - '".$doc_title."' was uploaded", 'userID' => $auid, 'dateAdded' => $now]);

header ('Location: view-investor.php');
?>