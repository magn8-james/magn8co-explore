<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$learnerCourseID = isset($_GET['learnerCourseID']) ? $_GET['learnerCourseID'] : 0;

use mikehaertl\pdftk\Pdf;

class GeneratePDF {
	public function generate($data, $id){
        global $learnerCourseID;
		$filename = $id."_BIL_Form_Course" . $learnerCourseID . ".pdf";
		//$pdf = new Pdf('blank_paperwork/TVCA_Paperwork.pdf');
		$pdf = new Pdf('blank_paperwork/BIL_Form.pdf');
        $pdf->fillForm($data)
            ->flatten()
            ->saveAs('uploaded_docs/'.$filename);
			return $filename;
	}
}

$learner = $scdb->get_row("
                            SELECT CONCAT(l.firstName, ' ', l.lastName) AS `fullName`, c.courseName, FROM_UNIXTIME(r.resultStartDate, '%d/%m/%Y') AS `startDate`,
                            DATE_FORMAT(reg.regDate, '%d/%m/%Y') AS `lastAttend`, b.reason
                            FROM leads AS l
                            LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
                            LEFT JOIN courses AS c ON lc.courseID = c.ID
                            LEFT JOIN (
                                        SELECT ca.learnerID, ca.cohortID, ca.aimID, MIN(ca.startDate) AS resultStartDate
                                        FROM cohort_aims_results AS ca
                                        GROUP BY ca.learnerID, ca.cohortID
                                        ) AS r ON r.learnerID = l.ID AND r.cohortID = lc.cohortID
                            LEFT JOIN cohort_aims AS aims ON aims.cohortID = r.cohortID AND aims.aimID = r.aimID
                            LEFT JOIN (
                                        SELECT cr.cohortAimID, cr.learnerID, cr.regDate
                                        FROM cohort_aim_register AS cr
                                        GROUP BY cr.learnerID
                                        ) AS reg ON reg.learnerID = l.ID AND aims.ID = reg.cohortAimID
                            LEFT JOIN bil_form AS b ON l.ID = b.leadID
                            WHERE l.ID = '" . $id . "' AND lc.ID = '" . $learnerCourseID . "';");

$fullName = stripslashes($learner->fullName);
$course = stripslashes($learner->courseName);
$reason = stripslashes($learner->reason);

$data = [
	'fullName' => $fullName,
    'course' => $course,
	'startDate' => $learner->startDate,
	'lastAttend' => $learner->lastAttend,
    'reason' => $reason
];

$pdf = new GeneratePDF;
$response = $pdf->generate($data, $id);

$filename = $id."_BIL_Form_Course" . $learnerCourseID . ".pdf";

$check = $scdb->get_var("SELECT ID FROM learner_docs WHERE leadID = '" . $id . "' AND docName = '" . $filename . "' AND active = '1'");
if(!$check)
{
	$inserted = $scdb->insert('learner_docs',
    [
        'leadID' => $id, 
        'docName' => $filename, 
        'displayName' => 'Break-In Learning Form', 
        'fileType' => '87', 
        'learnerCourseID' => $learnerCourseID,
        'agentID' => $auid
    ]
);
}
else
{
    $updated = $scdb->query("UPDATE learner_docs SET 
    agentID = '" . $auid . "',
    uploadDate = '" . date('Y-m-d H:i:s') . "'
    WHERE ID = '" . $check . "' AND docName = '" . $filename . "' AND learnerCourseID = '" . $learnerCourseID . "';
    ");
}

header('Location: view-learner.php');
?>