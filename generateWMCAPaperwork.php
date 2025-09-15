<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$id = isset($_GET['id']) ? $_GET['id'] : 0;

use mikehaertl\pdftk\Pdf;

class GeneratePDF
{
    public function generate($data, $id)
    {
        $filename = $id . "_WMCA_Paperwork.pdf";
        //$pdf = new Pdf('blank_paperwork/TVCA_Paperwork.pdf');
        $pdf = new Pdf('blank_paperwork/SKILLS_BOOTCAMPS_West_Midlands_Enrolment_Form.pdf');
        $pdf->fillForm($data)
            ->flatten()
            ->saveAs('uploaded_docs/' . $filename);
        return $filename;
    }
}

include('inc/paperwork/course_details.php');
include('inc/paperwork/learner_details.php');
include('inc/paperwork/residential_details.php');
include('inc/paperwork/lldd_details.php');
include('inc/paperwork/criminal_details.php');
include('inc/paperwork/pa_details.php');
include('inc/paperwork/emp_details.php');
include('inc/paperwork/optin_details.php');
include('inc/paperwork/recruit_details.php');


$data = array_merge($course_data, $learner_details_data, $res_data, $lldd_data, $criminal_data, $pa_data, $emp_data, $optin_data, $rec_data);
$pdf = new GeneratePDF;
$response = $pdf->generate($data, $id);

$filename = $id . "_WMCA_Paperwork.pdf";

$check = $scdb->get_var("SELECT COUNT(*) FROM learner_docs WHERE leadID = '" . $id . "' AND docName = '" . $filename . "' AND active = '1'");
if (!$check) {
    $inserted = $scdb->insert(
        'learner_docs',
        [
            'leadID' => $id,
            'docName' => $filename,
            'displayName' => 'WMCA Paperwork',
            'fileType' => '54',
            'agentID' => $auid
        ]
    );
}

$user = $scdb->get_row("SELECT firstName, lastName, signature FROM admin_users WHERE userID = '" . $auid . "';");

// // ADD RECRUITER NAME AND SIGNATURE DATE
// $texts = new SimpleTextList;
// $texts->addText($user->firstName . " " . $user->lastName, 10, 106, 191);
// $texts->addText(date("jS F Y"), 10, 106, 199);

// simpleText("uploaded_docs/" . $filename, "uploaded_docs/" . $filename, $texts->texts);

// // ADD RECRUITER SIGNATURE
// $signatures = new SimpleSignatureList;
// $signatures->addSignature($user->signature, 10, 106, 171, 92, 14);

// simpleSign("uploaded_docs/" . $filename, "uploaded_docs/" . $filename, $signatures->signatures, []);

header('Location: view-learner.php');
