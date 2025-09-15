<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$learnerCourseID = isset($_GET['learnerCourseID']) ? $_GET['learnerCourseID'] : 0;

use mikehaertl\pdftk\Pdf;

class GeneratePDF
{
    public function generate($data, $id)
    {
        global $learnerCourseID;
        $filename = $id . "_GLA_Paperwork_Course" . $learnerCourseID . ".pdf";
        //$pdf = new Pdf('blank_paperwork/TVCA_Paperwork.pdf');
        $pdf = new Pdf('blank_paperwork/AEB_FCFJ_London_Enrolment_Form.pdf');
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

$filename = $id . "_GLA_Paperwork_Course" . $learnerCourseID . ".pdf";


$courseID = $scdb->get_var("SELECT courseID FROM learner_courses WHERE ID = '" . $learnerCourseID . "'");
$courseName = $scdb->get_var("SELECT courseName FROM courses WHERE ID = '" . $courseID . "'");

$check = $scdb->get_var("SELECT ID FROM learner_docs WHERE leadID = '" . $id . "' AND docName = '" . $filename . "' AND learnerCourseID = '" . $learnerCourseID . "' AND active = '1'");
if (!$check) {
    $inserted = $scdb->insert(
        'learner_docs',
        [
            'leadID' => $id,
            'docName' => $filename,
            'displayName' => 'GLA AEB Paperwork ' . $courseName,
            'fileType' => '48',
            'learnerCourseID' => $learnerCourseID,
            'agentID' => $auid
        ]
    );
} else {
    $updated = $scdb->query("UPDATE learner_docs SET 
    agentID = '" . $auid . "',
    uploadDate = '" . date('Y-m-d H:i:s') . "'
    WHERE ID = '" . $check . "' AND docName = '" . $filename . "' AND learnerCourseID = '" . $learnerCourseID . "';
    ");
}

$user = $scdb->get_row("SELECT firstName, lastName, signature FROM admin_users WHERE userID = '" . $auid . "';");



header('Location: view-learner.php');
