<?php
include 'load.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$now = date('Y-m-d_G:i:s');
$s = isset($_GET['s']) ? $_GET['s'] : 'all';

$where = $s == 'all' ? " WHERE status > '0' " : " WHERE status = '$s' ";
$title = $s == 'all' ? "All Status" : $scdb->get_var("SELECT status FROM user_status WHERE ID = $s");

$getSales = $scdb->get_results("SELECT * FROM leads $where ORDER BY ID ASC");

if ($getSales) {
	$result = [];

	// Title row
	$result[] = [
		'firstname' => 'First Name',
		'lastname' => 'Last Name',
		'contactTel' => 'Contact Tel',
		'email' => 'Email Address',
		'age' => 'Age',
		'older19' => 'Older than 19',
		'address1' => 'Address1',
		'postcode' => 'Postcode',
		'ukRes' => 'UK Resident',
		'benefits' => 'Claiming Benefits',
		'empStatus' => 'Employment Status',
		'criminal' => 'Unspent Criminal Convictions',
		'interested' => 'Course Interest',
		'refEmail' => 'Referral Email',
		'refLoc' => 'Referral Location',
		'assessmentDate' => 'Assessment Date',
		'assessmentLocation' => 'Assessment Location',
		'archiveReason' => 'Archive Reason',
		'status' => 'Status',
		'statusUpdate' => 'Latest Update',
		'dateAdded' => 'Date Added',
		'source' => 'Lead Source',
		'notes' => 'Lead Notes'
	];

	foreach ($getSales as $sale) {
		$source = $scdb->get_var("SELECT source FROM lead_sources WHERE ID = '{$sale->sourceID}'");
		$location = $scdb->get_var("SELECT location FROM locations WHERE ID = '{$sale->location}'");
		$status = $scdb->get_var("SELECT status FROM user_status WHERE ID = '{$sale->status}'");
		$programmes = unserialize($sale->interestedIn);
		$programmeNames = array_map(function ($id) use ($scdb) {
			return $scdb->get_var("SELECT programme FROM programmes WHERE ID = '$id'");
		}, $programmes);
		$show_ii = implode(", ", $programmeNames);
		$assessDate = ($sale->assessmentDate >= '2022-10-10') ? date('d-m-Y', strtotime($sale->assessmentDate)) : '';
		$archiveReason = $scdb->get_var("SELECT reason FROM archive_reasons WHERE ID = '{$sale->archiveReason}'");
		$notes = $scdb->get_results("SELECT note FROM customer_notes WHERE leadID = '{$sale->ID}' ORDER BY ID ASC", ARRAY_A);
		$noteStr = '';
		foreach ($notes as $index => $note) {
			$noteStr .= "NOTE " . ($index + 1) . ": " . $note['note'] . " ";
		}

		$result[] = [
			'firstname' => $sale->firstName,
			'lastname' => $sale->lastName,
			'contactTel' => $sale->tel,
			'email' => $sale->emailAddress,
			'age' => $sale->age,
			'older19' => $sale->older19,
			'address1' => $sale->address1,
			'postcode' => $sale->postcode,
			'ukRes' => $sale->ukRes,
			'benefits' => $sale->benefits,
			'empStatus' => $sale->empStatus,
			'criminal' => $sale->criminal,
			'interested' => $show_ii,
			'refEmail' => $sale->referralEmail,
			'refLoc' => $sale->referralLocation,
			'assessmentDate' => $assessDate,
			'assessmentLocation' => $location,
			'archiveReason' => $archiveReason,
			'status' => $status,
			'statusUpdate' => date('d/m/Y', strtotime($sale->statusUpdate)),
			'dateAdded' => date('d/m/Y', strtotime($sale->dateAdded)),
			'source' => $source,
			'notes' => $noteStr
		];
	}

	function outputCSV($data)
	{
		$outputBuffer = fopen("php://output", 'w');
		foreach ($data as $val) {
			fputcsv($outputBuffer, $val);
		}
		fclose($outputBuffer);
	}

	$filename = "VSS_{$title}_Export_{$now}";
	header("Content-type: text/csv");
	header("Content-Disposition: attachment; filename={$filename}.csv");
	header("Pragma: no-cache");
	header("Expires: 0");

	outputCSV($result);
}
?>