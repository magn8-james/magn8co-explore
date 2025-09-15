<?php

use mikehaertl\pdftk\Pdf;

include 'load.php';

$id = $_POST['leadID'];
$lead = getCustomer($id);
class PDFGenerator {
    public $leadID;
    public $pdf;
    public $data = [];
    public $fileName;

    public function __construct($leadID) {
        $this->leadID = $leadID;
        $this->pdf = new Pdf($this->get_template_file_path(), [
            'command' => 'C:\Program Files (x86)\PDFtk\bin\pdftk.exe',
            'useExec' => true
        ]);

        $this->load_dir();
    }

    public function get_directory() {
        return $_SERVER['DOCUMENT_ROOT'] . "/uploaded_docs/";
    }

    public function get_template_directory() {
        return $_SERVER['DOCUMENT_ROOT'] . "/files/";
    }

    public function get_file_name() {
        if(!$this->fileName) $this->fileName = rand(10001,99999) . "_" . $this->leadID . "_SelfDeclaration.pdf";

        return $this->fileName;
    }

    public function get_path() {
        return $this->get_directory() . $this->get_file_name();
    }

    public function get_template_file_name() {
        return "SelfDeclaration.pdf";
    }

    public function get_template_file_path() {
        return $this->get_template_directory() . $this->get_template_file_name();
    }

    public function mkdir() {
        if(!file_exists($this->get_directory())) {
            mkdir($this->get_directory(), 0777, true);
        }
    }

    public function load_dir() {
        $this->mkdir();
    }

    public function save() {
        $this->pdf
            ->fillForm($this->data)
            ->flatten()
            ->saveAs($this->get_path());

        global $scdb, $auid;

        $scdb->insert('learner_docs', [
            'leadID' => $this->leadID,
            'docName' => $this->get_file_name(),
            'displayName' => 'Enrolment Form - Self Declaration (Unsigned)',
            'agentID' => $auid,
            'deleteDate' => 'NULL'
        ]);
        $scdb->insert('learner_history', [
            'leadID' => $this->leadID,
            'action' => "The document - '".$this->get_file_name()."' was uploaded",
            'userID' => $auid
        ]);
    }

    public function populate() {

        global $scdb, $auid;

        $au = $scdb->get_row("SELECT * FROM admin_users WHERE userID = $auid", ARRAY_A);

        // GENERAL STUFF
        $cus = getCustomer($this->leadID);

        // GENERAL STUFF
        $assID = $scdb->get_var("SELECT ID FROM assessments WHERE leadID = $this->leadID");

        // PERSONAL DETAILS
        $contact = $scdb->get_row("SELECT * FROM ilr_questionnaire_contacts WHERE assessmentID = $assID", ARRAY_A);

        // EMPLOYMENT STATUS
        $es = $scdb->get_row("SELECT * FROM ilr_questionnaire_employment WHERE assessmentID = $assID", ARRAY_A);
        $u = $scdb->get_row("SELECT * FROM ilr_questionnaire_unemployment WHERE assessmentID = $assID", ARRAY_A);
        $uL = $scdb->get_var("SELECT fe_display FROM ilr_ESMType_LOU WHERE code = $u[unemploymentLength]");

        $data = [
            'LEARNER_NAME' => $cus['firstName'] . " " . $cus['lastName'],
            'LEARNER_ULN' => $contact['learnerNumber'],
            'PROVIDER_NAME' => $au['firstName'] . " " . $au['lastName'],


            'EMPLOYMENT_STATUS_EMPLOYED' => $es['employmentCode'] == 10 ? 'Yes' : '',
            'EMPLOYMENT_STATUS_CLAIMING' => $es['employmentCode'] == 11 && $u['benefits'] ? 'Yes' : '',
            'EMPLOYMENT_STATUS_NOT_CLAIMING' => $es['employmentCode'] == 11 && !$u['benefits'] ? 'Yes' : '',
            'UNEMPLOYMENT_LENGTH' => $es['employmentCode'] == 11 ? $uL : '',


            'IDENTIFICATION' => '',


            'ENROLLER_NO_EVIDENCE_REASON' => $_POST['NO_EVIDENCE_REASON'],
            'ENROLLER_EVIDENCE_COLLECTION' => $_POST['EVIDENCE_COLLECTION'],
            'ENROLLER_EVIDENCE_SATISFICATION' => $_POST['EVIDENCE_SATISFICATION'],
        ];

        $this->data = $data;
    }
}

try {
    $gen = new PDFGenerator($id);

    $gen->populate();
    $response = $gen->save();

    if(!$response) {
        echo $gen->pdf->getError();
    }

    header('Location: get-learner.php?id=' . $id);
} catch (Exception $e) {
    var_dump($e);
}