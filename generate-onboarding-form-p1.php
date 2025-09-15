<?php

use mikehaertl\pdftk\Pdf;

include 'load.php';

$id = $_GET['id'];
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
        if(!$this->fileName) $this->fileName = rand(10001,99999) . "_" . $this->leadID . "_FormPart1.pdf";

        return $this->fileName;
    }

    public function get_path() {
        return $this->get_directory() . $this->get_file_name();
    }

    public function get_template_file_name() {
        return "EnrolmentFormP1.pdf";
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
            ->saveAs($this->get_path());

        global $scdb, $auid;

        $scdb->insert('learner_docs', [
            'leadID' => $this->leadID,
            'docName' => $this->get_file_name(),
            'displayName' => 'Enrolment Form - Part 1',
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

        global $scdb;

        // GENERAL STUFF
        $assID = $scdb->get_var("SELECT ID FROM assessments WHERE leadID = $this->leadID");

        // PERSONAL DETAILS
        $contact = $scdb->get_row("SELECT * FROM ilr_questionnaire_contacts WHERE assessmentID = $assID", ARRAY_A);
        // title
        $title = $scdb->get_var("SELECT title FROM titles WHERE ID = $contact[titleID]");
        $titleOther = $contact['titleOther'];
        $title = $titleOther ?: $title;
        // gender
        $gender = $scdb->get_var("SELECT fe_display FROM ilr_sex WHERE code = '$contact[gender]'");

        if($contact['dob']) {
            $dob = new DateTime($contact['dob']);
            $now = new DateTime('2022-08-31');
            $age = $now->diff($dob)->y;
        }


        // ADDRESS
        $add = $scdb->get_row("SELECT * FROM ilr_questionnaire_addresses WHERE assessmentID = $assID", ARRAY_A);


        // EMERGENCY CONTACT
        $econtact = $scdb->get_row("SELECT * FROM ilr_questionnaire_emergency_contacts WHERE assessmentID = $assID", ARRAY_A);
        $relationship = $scdb->get_var("SELECT status FROM relationship_statuses WHERE ID = $econtact[relationship]");


        // RESIDENCY
        $residency = $scdb->get_row("SELECT * FROM ilr_questionnaire_residence_eligibility WHERE assessmentID = $assID", ARRAY_A);


        // IDENTIFICATION/PROOF OF RTW

        // HEALTH
        $problems = $scdb->get_results("SELECT * FROM ilr_questionnaire_health_problems WHERE assessmentID = $assID", ARRAY_A);
        $lldd = $scdb->get_row("SELECT * FROM ilr_questionnaire_lldd WHERE assessmentID = $assID", ARRAY_A);

        // CRIMINAL
        $criminal = $scdb->get_row("SELECT * FROM ilr_questionnaire_convictions WHERE assessmentID = $assID", ARRAY_A);
        $supervisor = unserialize($criminal['supervisor'] ?: '') ?: [];
        $supervision = unserialize($criminal['supervision'] ?: '') ?: [];
        $nature = unserialize($criminal['nature'] ?: '') ?: [];

        // EMPLOYMENT STATUS
        $es = $scdb->get_row("SELECT * FROM ilr_questionnaire_employment WHERE assessmentID = $assID", ARRAY_A);
        $u = $scdb->get_row("SELECT * FROM ilr_questionnaire_unemployment WHERE assessmentID = $assID", ARRAY_A);
        $e = $scdb->get_row("SELECT * FROM ilr_questionnaire_employed WHERE assessmentID = $assID", ARRAY_A);

        // HOUSING SITUATION
        $hs = $scdb->get_row("SELECT * FROM ilr_questionnaire_housing_situation WHERE assessmentID = $assID", ARRAY_A);

        // PRIOR ATTAINMENTS
        $prior = $scdb->get_row("SELECT * FROM ilr_questionnaire_prior_attainments WHERE assessmentID = $assID", ARRAY_A);

        // DECLARATION
        $dec = $scdb->get_row("SELECT * FROM ilr_questionnaire_declaration WHERE assessmentID = $assID", ARRAY_A);

        $data = [
            'LEARNER_ULN' => $contact['learnerNumber'],
            'LEARNER_TITLE' => $title,
            'LEARNER_NAME_FIRST' => $contact['firstName'],
            'LEARNER_NAME_LAST' => $contact['lastName'],
            'LEARNER_NAME_PREVIOUS_FIRST' => $contact['prevFirstName'],
            'LEARNER_NAME_PREVIOUS_LAST' => $contact['prevLastName'],
            'LEARNER_AGE' => $age,
            'LEARNER_DOB' => $contact['dob'],
            'LEARNER_GENDER' => $gender,
            'LEARNER_CONTACT_TEL' => $contact['telephoneHome'],
            'LEARNER_CONTACT_EMAIL' => $contact['emailAddress'],
            'LEARNER_ADDRESS' => $add['line_1'] . ", " . $add['line_2'] . ", " . $add['line_3'],
            'LEARNER_ADDRESS_LENGTH' => $add['lengthYears'] . " Years, " . $add['lengthMonths'] . " months",
            'LEARNER_ADDRESS_POSTCODE' => $add['postcode'],
            'LEARNER_ECONTACT_NAME' => $econtact['firstName'] . " " . $econtact['lastName'],
            'LEARNER_ECONTACT_RELATION' => $relationship,
            'LEARNER_CONTACT_METHOD' => $contact['preferredContactMethod'],
            'LEARNER_ECONTACT_TEL' => $econtact['contactTel'],


            'LEARNER_ADDRESS_EXCLUSION_YES' => $add['homeless'] ? 'Yes' : '',
            'LEARNER_ADDRESS_EXCLUSION_NO' => !$add['homeless'] ? 'Yes' : '',
            'LEARNER_RESIDENCY_UK_YES' => $residency['ukNational'] ? 'Yes' : '',
            'LEARNER_RESIDENCY_UK_NO' => !$residency['ukNational'] ? 'Yes' : '',
            'LEARNER_RESIDENCY_LONDON_YES' => $residency['londonResident'] ? 'Yes' : '',
            'LONDON_RESIDENCY_LONDON_NO' => !$residency['londonResident'] ? 'Yes' : '',
            'LEARNER_NATIONALITY' => ucwords($residency['nationality']),
            'LEARNER_RESIDENCY_UK_LENGTH' => $residency['ukResidentLength'],


            'LEARNER_HEALTH_YES' => $problems ? 'Yes' : '',
            'LEARNER_HEALTH_NO' => !$problems ? 'Yes' : '',
            'LEARNER_PROBLEMS_DETAILS' => $lldd['support'],
            'LEARNER_MEDICATION_YES' => $lldd['medication'] ? 'Yes' : '',
            'LEARNER_MEDICATION_NO' => !$lldd['medication'] ? 'Yes' : '',
            'LEARNER_MEDICATION' => $lldd['medication'],
            'LEARNER_ALLERGIES' => $lldd['allergies'],
            'LEARNER_ALLERGIES_YES' => $lldd['allergies'] ? 'Yes' : '',
            'LEARNER_ALLERGIES_NO' => !$lldd['allergies'] ? 'Yes' : '',


            'LEARNER_SUPERVISION_YES' => $criminal['supervision'] ? 'Yes' : '',
            'LEARNER_SUPERVISION_NO' => !$criminal['supervision'] ? 'Yes' : '',
            'LEARNER_SUPERVISION_SOCIAL' => in_array('social', $supervision) ? 'Yes' : '',
            'LEARNER_SUPERVISION_PROBATION' => in_array('probation', $supervision) ? 'Yes' : '',
            'LEARNER_SUPERVISION_SUPPORT' => in_array('support', $supervision) ? 'Yes' : '',
            'LEARNER_SUPERVISION_WELFARE' => in_array('welfare', $supervision) ? 'Yes' : '',
            'LEARNER_SUPERVISION_OTHER' => in_array('other', $supervision) ? 'Yes' : '',
            'LEARNER_SUPERVISOR_NAME' => $supervisor['name'],
            'LEARNER_SUPERVISOR_CONTACT_TEL' => $supervisor['tel'],
            'LEARNER_SUPERVISOR_CONTACT_EMAIL' => $supervisor['email'],
            'LEARNER_CRIMINAL_YES' => $criminal['hasConvictions'] ? 'Yes' : '',
            'LEARNER_CRIMINAL_NO' => !$criminal['hasConvictions'] ? 'Yes' : '',
            'LEARNER_CNATURE_CRIMINAL' => in_array('criminal', $nature) ? 'Yes' : '',
            'LEARNER_CNATURE_SEXUAL' => in_array('sexual', $nature) ? 'Yes' : '',
            'LEARNER_CNATURE_EMOTIONAL' => in_array('emotional', $nature) ? 'Yes' : '',
            'LEARNER_CNATURE_FINANCIAL' => in_array('financial', $nature) ? 'Yes' : '',
            'LEARNER_CNATURE_NEGLECT' => in_array('neglect', $nature) ? 'Yes' : '',
            'LEARNER_CNATURE_PHYSICAL' => in_array('physical', $nature) ? 'Yes' : '',
            'LEARNER_OFFENCE_DETAILS' => $criminal['details'],


            'LEARNER_PRIOR_1' => $prior['maxLevel'] == 1 ? 'Yes' : '',
            'LEARNER_PRIOR_2' => $prior['maxLevel'] == 2 ? 'Yes' : '',
            'LEARNER_PRIOR_3' => $prior['maxLevel'] == 3 ? 'Yes' : '',
            'LEARNER_PRIOR_4' => $prior['maxLevel'] == 4 ? 'Yes' : '',
            'LEARNER_PRIOR_5' => $prior['maxLevel'] == 5 ? 'Yes' : '',
            'LEARNER_PRIOR_6' => $prior['maxLevel'] == 6 ? 'Yes' : '',
            'LEARNER_PRIOR_7' => $prior['maxLevel'] == 7 ? 'Yes' : '',
            'LEARNER_PRIOR_8' => $prior['maxLevel'] == 8 ? 'Yes' : '',
            'LEARNER_PRIOR_9' => $prior['maxLevel'] == 9 ? 'Yes' : '',
            'LEARNER_PRIOR_10' => $prior['maxLevel'] == 10 ? 'Yes' : '',
            'LEARNER_PRIOR_99' => $prior['maxLevel'] == 99 ? 'Yes' : '',
            'LEARNER_GCSE_MATHS_YES' => $prior['mathsPass'] ? 'Yes' : '',
            'LEARNER_GCSE_MATHS_NO' => !$prior['mathsPass'] ? 'Yes' : '',
            'LEARNER_GCSE_ENGLISH_YES' => $prior['englishPass'] ? 'Yes' : '',
            'LEARNER_GCSE_ENGLISH_NO' => !$prior['englishPass'] ? 'Yes' : '',
            'LEARNER_HIGHEST_QUALIFICATION' => $prior['maxLevelName'],


            'LEARNER_HOUSEHOLD_HHS1' => $hs['situationID'] == 1 ? 'Yes' : '',
            'LEARNER_HOUSEHOLD_HHS2' => $hs['situationID'] == 2 ? 'Yes' : '',
            'LEARNER_HOUSEHOLD_HHS3' => $hs['situationID'] == 3 ? 'Yes' : '',
            'LEARNER_HOUSEHOLD_98' => $hs['situationID'] == 99 ? 'Yes' : '',
            'LEARNER_HOUSEHOLD_99' => $hs['situationID'] == 98 ? 'Yes' : '',


            'LEARNER_EMPLOYMENT_11_5' => $es['employmentCode'] == 11 && $es['codeID'] == 5 ? 'Yes' : '',
            'LEARNER_EMPLOYMENT_11_6' => $es['employmentCode'] == 11 && $es['codeID'] == 6 ? 'Yes' : '',
            'LEARNER_EMPLOYMENT_SUPPORT' =>  $es['employmentCode'] == 11 && $u['support'],
            'LEARNER_BENEFITS_OTHER_TEXT' => $es['employmentCode'] == 11 && $u['benefitsType'],
            'LEARNER_BENEFITS_CREDIT' => $es['employmentCode'] == 11 && $u['benefits'] == 4 ? 'Yes' : '',
            'LEARNER_BENEFITS_OTHER' => $es['employmentCode'] == 11 && $u['benefits'] == 6 ? 'Yes' : '',
            'LEARNER_BENEFITS_JSA' => $es['employmentCode'] == 11 && $u['benefits'] == 1 ? 'Yes' : '',
            'LEARNER_BENEFITS_ESA' => $es['employmentCode'] == 11 && $u['benefits'] == 5 ? 'Yes' : '',


            'LEARNER_BENEFITS_NO' => $es['employmentCode'] == 11 && !$u['benefits'] ? 'Yes' : '',
            'LEARNER_BENEFITS_YES' => $es['employmentCode'] == 11 && $u['benefits'] ? 'Yes' : '',


            'LEARNER_UNEMPLOYMENT_LENGTH_1' => $es['employmentCode'] == 11 && $u['unemploymentLength'] == 1 ? 'Yes' : '',
            'LEARNER_UNEMPLOYMENT_LENGTH_2' => $es['employmentCode'] == 11 && $u['unemploymentLength'] == 2 ? 'Yes' : '',
            'LEARNER_UNEMPLOYMENT_LENGTH_3' => $es['employmentCode'] == 11 && $u['unemploymentLength'] == 3 ? 'Yes' : '',
            'LEARNER_UNEMPLOYMENT_LENGTH_4' => $es['employmentCode'] == 11 && $u['unemploymentLength'] == 4 ? 'Yes' : '',
            'LEARNER_UNEMPLOYMENT_LENGTH_5' => $es['employmentCode'] == 11 && $u['unemploymentLength'] == 5 ? 'Yes' : '',


            'LEARNER_EMPLOYMENT_LENGTH_0' => $es['employmentCode'] == 10 && $e['employmentLength'] == 1 ? 'Yes' : '',
            'LEARNER_EMPLOYMENT_LENGTH_1' => $es['employmentCode'] == 10 && $e['employmentLength'] == 2 ? 'Yes' : '',
            'LEARNER_EMPLOYMENT_LENGTH_2' => $es['employmentCode'] == 10 && $e['employmentLength'] == 3 ? 'Yes' : '',
            'LEARNER_EMPLOYMENT_LENGTH_3' => $es['employmentCode'] == 10 && $e['employmentLength'] == 4 ? 'Yes' : '',
            'LEARNER_EMPLOYED_LENGTH_0' =>  $es['employmentCode'] == 10 && $e['hoursWorked'] == 1 ? 'Yes' : '',
            'LEARNER_EMPLOYED_LENGTH_1' => $es['employmentCode'] == 10 && $e['hoursWorked'] == 2 ? 'Yes' : '',
            'LEARNER_EMPLOYED_LENGTH_2' => $es['employmentCode'] == 10 && $e['hoursWorked'] == 3 ? 'Yes' : '',
            'LEARNER_EMPLOYED_LENGTH_3' => $es['employmentCode'] == 10 && $e['hoursWorked'] == 4 ? 'Yes' : '',
            'LEARNER_EMPLOYED_LENGTH_4' => $es['employmentCode'] == 10 && $e['hoursWorked'] == 5 ? 'Yes' : '',
            'LEARNER_EMPLOYMENT_REDUNDANCY_YES' => $es['employmentCode'] == 10 && $e['redundancy'] ? 'Yes' : '',
            'LEARNER_EMPLOYMENT_REDUNDANCY_NO' => $es['employmentCode'] == 10 && !$e['redundancy'] ? 'Yes' : '',


            'OFFICE_EVIDENCE_EMPLOYMENT_TYPE' => '',
            'OFFICE_EVIDENCE_EMPLOYMENT_DATE' => '',
            'OFFICE_EVIDENCE_EMPLOYMENT_SIGN' => '',
            'OFFICE_BENEFIT_TYPE' => '',
            'OFFICE_BENEFIT_SIGN' => '',
            'OFFICE_CREDIT_SIGN' => '',
            'OFFICE_CREDIT_YES' => '',
            'OFFICE_CREDIT_NO' => '',
            'OFFICE_CREDIT_NA' => '',
            'OFFICE_ARMED_FORCES_NO' => '',
            'OFFICE_ARMED_FORCES_YES' => '',
            'OFFICE_LOW_WAGE_YES' => '',
            'OFFICE_LOW_WAGE_NO' => '',
            'OFFICE_PLR_YES' => '',
            'OFFICE_PLR_NO' => '',
            'OFFICE_ID_SIGN' => '',
            'OFFICE_ID_YES' => '',
            'OFFICE_ID_NO' => '',
            'OFFICE_CONTRACT_DIRECT' => '',
            'OFFICE_CONTRACT_SUBCONTRACT' => '',
            'OFFICE_FUNDING_AEB' => '',
            'OFFICE_FUNDING_GWFA' => '',
            'OFFICE_POA_EVIDENCE' => '',
            'OFFICE_WORK_PERMIT_YES' => '',
            'OFFICE_WORK_PERMIT_NO' => '',
            'OFFICE_SETTLE_YES' => '',
            'OFFICE_SETTLE_NO' => '',
            'OFFICE_LAST_RESIDENCE' => '',
            'OFFICE_RESIDENCY_STATUS' => '',
            'OFFICE_PRESETTLED_YES' => '',
            'OFFICE_PRESETTLED_NO' => '',
            'OFFICE_SETTLED_YES' => '',
            'OFFICE_SETTLED_NO' => '',
            'OFFICE_GOV_CONFIRM_YES' => '',
            'OFFICE_GOV_CONFIRM_NO' => '',
            'OFFICE_POI_EVIDENCE_YES' => '',
            'OFFICE_POI_EVIDENCE_NO' => '',
            'OFFICE_POA_SIGNATURE' => '',
            'OFFICE_POI_SIGNATURE' => '',
            'OFFICE_POI_EVIDENCE_NA' => '',
            'OFFICE_POI_CRITERIA_YES' => '',
            'OFFICE_POI_CRITERIA_NO' => '',
            'OFFICE_PERMISSION_YES' => '',
            'OFFICE_PERMISSION_NO' => '',
            'OFFICE_EVIDENCE' => '',


            'SUBCONTRACTOR_PROVIDER_NAME' => '',
            'SUBCONTRACTOR_ADDRESS' => '',
            'SUBCONTRACTOR_POSTCODE' => '',
            'SUBCONTRACTOR_UKPRN_0' => '',
            'SUBCONTRACTOR_UKPRN_1' => '',
            'SUBCONTRACTOR_UKPRN_2' => '',
            'SUBCONTRACTOR_UKPRN_3' => '',
            'SUBCONTRACTOR_UKPRN_4' => '',
            'SUBCONTRACTOR_UKPRN_5' => '',
            'SUBCONTRACTOR_UKPRN_6' => '',
            'SUBCONTRACTOR_UKPRN_7' => '',
            'SUBCONTRACTOR_CONTACT_NAME' => '',
            'SUBCONTRACTOR_CONTACT_TEL' => '',
            'SUBCONTRACTOR_CONTACT_EMAIL' => '',


            'DECLARATION_MARKETING_POST' => $dec['contactByPost'] ? 'Yes' : '',
            'DECLARATION_MARKETING_EMAIL' => $dec['contactByEmail'] ? 'Yes' : '',
            'DECLARATION_MARKETING_TEXT' => $dec['contactByText'] ? 'Yes' : '',
            'DECLARATION_MARKETING_MOBILE' => $dec['contactByPhone'] ? 'Yes' : '',
            'DECLARATION_MARKETING_DNC' => $dec['contactByText'] || $dec['contactByEmail'] || $dec['contactByPost'] || $dec['contactByPhone'] ? '' : 'Yes',
            'DECLARATION_CONSENT_PHOTO' => $dec['contactByPost'] ? 'Yes' : '',
            'DECLARATION_CONSENT_WEBCAM' => $dec['contactByPost'] ? 'Yes' : '',
            'DECLARATION_PLR_YES' => $dec['contactByPost'] ? 'Yes' : '',
            'DECLARATION_PLR_NO' => !$dec['contactByPost'] ? 'Yes' : '',

            'DECLARATION_CONTACT_COURSES' => '',
            'DECLARATION_CONTACT_SURVEYS' => '',
            'DECLARATION_CONTACT_POST' => '',
            'DECLARATION_CONTACT_PHONE' => '',
            'DECLARATION_CONTACT_EMAIL' => '',
        ];

        $data["LEARNER_ETH_$contact[ethnicity]"] = 'Yes';

        $primary = '';
        foreach ($problems as $problem) {
            if($problem['isPrimary']) {
                $primary = $scdb->get_var("SELECT fe_display FROM ilr_LDDCat WHERE code = $problem[healthProbID]");
            }

            $data["LEARNER_PROBLEM_$problem[healthProbID]"] = "Yes";
        }

        $data['LEARNER_PROBLEM_PRIMARY'] = $primary;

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

    header('Location: generate-onboarding-form-p2.php?id=' . $id);
} catch (Exception $e) {
    var_dump($e);
}