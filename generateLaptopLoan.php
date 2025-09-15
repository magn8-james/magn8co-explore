<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$id = isset($_GET['id']) ? $_GET['id'] : 0;

use mikehaertl\pdftk\Pdf;

class GeneratePDF {
	public function generate($data, $id){
		$filename = $id."_Laptop_Loan_Agreement.pdf";
		//$pdf = new Pdf('blank_paperwork/TVCA_Paperwork.pdf');
		$pdf = new Pdf('blank_paperwork/Learner_Laptop_Agreement.pdf');
        $pdf->fillForm($data)
            ->flatten()
            ->saveAs('uploaded_docs/'.$filename);
			return $filename;
	}
}

$ll = $scdb->get_results("SELECT * FROM laptop_loan WHERE leadID = '".$id."' ORDER BY ID DESC", ARRAY_A)[0];

$data = [
	'todaysDate' => date('d/m/Y'),
	'fullName' => $ll['fullName'],
	'fullName_accept' => $ll['fullName'],
	'assignedDate' => date('d/m/Y',strtotime($ll['dateAssigned'])),
	'returnDate' => date('d/m/Y',strtotime($ll['dateReturned']))
];

	

$pdf = new GeneratePDF;
$response = $pdf->generate($data, $id);

$filename = $id."_Laptop_Loan_Agreement.pdf";

$check = $scdb->get_var("SELECT ID FROM learner_docs WHERE leadID = '".$id."' AND docName = '".$filename."' AND active = '1'");
if(!$check)
{
	$inserted = $scdb->insert('learner_docs',
    [
        'leadID' => $id, 
        'docName' => $filename, 
        'displayName' => 'Laptop Loan Agreement', 
        'fileType' => '52', 
        'agentID' => $auid
    ]);
} 
else
{
    $updated = $scdb->query("UPDATE learner_docs SET 
    agentID = '" . $auid . "'
    WHERE ID = '" . $check . "';
    ");
}


header('Location: view-learner.php');
?>