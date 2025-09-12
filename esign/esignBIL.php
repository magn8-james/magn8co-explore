<?php
include 'validate.php';

//Get Information
$doc = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $id . "';");
$lid = $doc->leadID;
$learnerDetails = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = " . $lid);
$learnerSignature = $scdb->get_var("SELECT learnerSignature FROM onboarding_signature WHERE leadID = '" . $lid . "';");

$sourcePath = PATH . '/uploaded_docs/' . $lid . '_BIL_Form.pdf';
$signedPath = PATH . '/uploaded_docs/' . $lid . '_Signed_BIL_Form.pdf';

//Apply Signatures / Text
$signatures = new SimpleSignatureList;
$texts = new SimpleTextList;

$signatures->addSignature($learnerSignature, 1, 115, 199, 100, 20);
$texts->addText(date("jS F Y"), 1, 115, 228, 90, 12);

simpleSign($sourcePath, $signedPath, $signatures->signatures);
simpleText($signedPath, $signedPath, $texts->texts, true);

//Update Database
$fileName = $lid . '_Signed_BIL_Form.pdf';

$inserted = $scdb->insert(
    'learner_docs',
    [
        'leadID' => $lid,
        'docName' => $fileName,
        'displayName' => 'Signed Break-In Learning Form',
        'signatureStage' => 2,
        'checked' => 0,
        'fileType' => 84
    ]
);

header('Location: esignCertificate.php');
