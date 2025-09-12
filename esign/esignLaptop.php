<?php
include 'validate.php';

//Get Information
$doc = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $id . "';");
$lid = $doc->leadID;
$learnerDetails = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = " . $lid);
$learnerSignature = $scdb->get_var("SELECT learnerSignature FROM onboarding_signature WHERE leadID = '" . $lid . "';");

$loan = $scdb->get_row("SELECT * FROM laptop_loan WHERE leadID = '" . $lid . "' ORDER BY ID DESC;");

$data = 
[
	'todaysDate' => date('d/m/Y'),
	'fullName' => $loan->fullName,
	'fullName_accept' => $loan->fullName,
	'assignedDate' => date('jS F Y', strtotime($loan->dateAssigned)),
	'returnDate' => date('jS F Y', strtotime($loan->dateReturned))
];

$sourcePath = PATH . '/blank_paperwork/Learner_Laptop_Agreement.pdf';
$signedPath = PATH . '/uploaded_docs/' . $lid . '_Signed_Laptop_Loan_Agreement.pdf';

//Apply Signatures / Text
$signatures = new SimpleSignatureList;

$signatures->addSignature($learnerSignature, 3, 45, 142, 37, 7);

simpleSign($sourcePath, $signedPath, $signatures->signatures, $data);

//Update Database
$fileName = $lid . '_Signed_Laptop_Loan_Agreement.pdf';

$inserted = $scdb->insert('learner_docs',
[
    'leadID' => $lid, 
    'docName' => $fileName, 
    'displayName' => 'Signed Laptop Loan Agreement',
    'signatureStage' => 0,
    'checked' => 3,
    'fileType' => 86
]);

header('Location: esignCertificate.php?docID=' . $learnerSignedDocID);