<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
define('PATH', dirname(__FILE__, 2));
define('FILEPATH', "/home/magn8co/files/launch");
require_once PATH . '/vendor/autoload.php';
require_once PATH . '/inc/connection.php';
require_once PATH . '/inc/session.php';
require_once PATH . '/inc/functions.php';
require_once PATH . '/send-email.php';
session_start();
$id = isset($_GET['id']) ? $_GET['id'] : $_SESSION['nid'];
$_SESSION['nid'] = $id;
$check = hexdec(substr($id, -1));
$length = substr($id, 0, 1);
$lid = substr($id, $check, $length);

$assessment = $scdb->get_row("SELECT ID FROM assessments WHERE leadID = " . $lid . ";")->ID;
$link = $scdb->get_row("SELECT learnerLink FROM onboarding_identification WHERE leadID = " . $lid . ";")->learnerLink;

if (!($link && $link == $id)) {
    header("Location: validation-failed.php");
    exit;
}




/**
 * Get the next document that needs to be uploaded
 * 
 * @param int $lid The lead ID
 * @return string|false The next document page name or false if all documents are uploaded
 */
function getNextDocument($lid)
{
    global $scdb;

    $evidence = $scdb->get_row("SELECT * FROM learner_proof_document_uploads WHERE leadID = '" . $lid . "'");

    if (!$evidence) {
        return 'likeness'; //Start with identification
    }

    //Check which documents are missing
    if (!$evidence->identificationProofID) {
        return 'likeness';
    } else if (!$evidence->employmentProofID) {
        return 'upload_payslip';
    } else if (!$evidence->addressProofID) {
        return 'address';
    } else if (!$evidence->benefitsProofID) {
        return 'benefits';
    }

    //All documents are uploaded
    return false;
}
