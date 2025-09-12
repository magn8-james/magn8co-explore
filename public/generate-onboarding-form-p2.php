<?php

use mikehaertl\pdftk\Pdf;

include 'load.php';

$id = $_GET['id'];
$lead = getCustomer($id);
class PDFGenerator
{
    public $leadID;
    public $pdf;
    public $data = [];
    public $fileName;

    public function __construct($leadID)
    {
        $this->leadID = $leadID;
        $this->pdf = new Pdf($this->get_template_file_path(), [
            'command' => 'C:\Program Files (x86)\PDFtk\bin\pdftk.exe',
            'useExec' => true
        ]);

        $this->load_dir();
    }

    public function get_directory()
    {
        return $_SERVER['DOCUMENT_ROOT'] . "/uploaded_docs/";
    }

    public function get_template_directory()
    {
        return $_SERVER['DOCUMENT_ROOT'] . "/files/";
    }

    public function get_file_name()
    {
        if (!$this->fileName) $this->fileName = rand(10001, 99999) . "_" . $this->leadID . "_FormPart2.pdf";

        return $this->fileName;
    }

    public function get_path()
    {
        return $this->get_directory() . $this->get_file_name();
    }

    public function get_template_file_name()
    {
        return "EnrolmentFormP2.pdf";
    }

    public function get_template_file_path()
    {
        return $this->get_template_directory() . $this->get_template_file_name();
    }

    public function mkdir()
    {
        if (!file_exists($this->get_directory())) {
            mkdir($this->get_directory(), 0777, true);
        }
    }

    public function load_dir()
    {
        $this->mkdir();
    }

    public function save()
    {
        $this->pdf
            ->fillForm($this->data)
            ->saveAs($this->get_path());

        global $scdb, $auid;

        $scdb->insert('learner_docs', [
            'leadID' => $this->leadID,
            'docName' => $this->get_file_name(),
            'displayName' => 'Enrolment Form - Part 2',
            'agentID' => $auid,
            'deleteDate' => 'NULL'
        ]);
        $scdb->insert('learner_history', [
            'leadID' => $this->leadID,
            'action' => "The document - '" . $this->get_file_name() . "' was uploaded",
            'userID' => $auid
        ]);
    }

    public function populate()
    {

        global $scdb;

        // GENERAL STUFF
        $cus = getCustomer($this->leadID);

        // COURSE
        $course = $scdb->get_row("SELECT c.* FROM courses c LEFT JOIN learner_courses lc ON lc.courseID = c.ID WHERE lc.learnerID = $cus[ID] AND lc.active = 1", ARRAY_A);
        $cohorts = $scdb->get_results("SELECT * FROM learner_courses WHERE courseID = $course[ID] AND learnerID = $cus[ID] AND active = 1", ARRAY_A);

        $online = $course['online'];

        // ABOUT
        $about = $scdb->get_row("SELECT * FROM learner_about WHERE leadID = $this->leadID", ARRAY_A);

        // INITIAL ASSESSMENT RESULTS
        $results = $scdb->get_results("SELECT * FROM learner_initial_assessments WHERE leadID = $cus[ID]", ARRAY_A);
        $results = array_column_custom($results, 'subject');

        // PROGRAMME JUSTIFICATION
        $prog = $scdb->get_row("SELECT * FROM learner_programme_justification WHERE leadID = $cus[ID]", ARRAY_A);

        // PRIOR LEARNING
        $learnings = $scdb->get_results("SELECT * FROM learner_prior_learning WHERE leadID = $cus[ID]", ARRAY_A);
        array_splice($learnings, 5); // Done bc the file only has support for 5 different learnings max


        $data = [
            'PROGRAMME_TITLE' => $course['courseName'],
            'PROGRAMME_START_DATE' => '',
            'PROGRAMME_END_DATE' => '',
            'PROGRAMME_LEARNING_HOURS' => '',
            'PROGRAMME_NO_WEEKS' => '',
            'COURSE_VENUE_NAME' => '',
            'COURSE_VENUE_ADDRESS' => '',
            'COURSE_VENUE_TELEPHONE' => '',
            'COURSE_TUTOR_NAME' => '',


            'IA_RESULT_ENGLISH' => $results['english']['result'],
            'IA_RESULT_MATHS' => $results['maths']['result'],
            'IA_RESULT_ICT' => $results['ict']['result'],
            'IA_DATE_ENGLISH' => $results['english']['date'],
            'IA_DATE_MATHS' => $results['maths']['date'],
            'IA_DATE_ICT' => $results['ict']['date'],
            'IA_COMMENT_ENGLISH' => $results['english']['comment'],
            'IA_COMMENT_MATHS' => $results['maths']['comment'],
            'IA_COMMENT_ICT' => $results['ict']['comment'],


            'LEARNER_ABOUT_HTG' => $about['hopeToGain'],
            'LEARNER_ABOUT_ASPIRATIONS' => $about['careerAspirations'],
            'LEARNER_JUSTIFICATION_SUMMARY' => $prog['summary'],
            'LEARNER_JUSTIFICATION_SUPPORT' => $prog['support'],
            'PLAN_FUNDING_FULL' => 'check',
            'PLAN_FUNDING_CO' => '',
            'PLAN_DELIVERY_CLASS' => !$online ? 'Yes' : '',
            'PLAN_DELIVERY_ONLINE' => $online ? 'Yes' : '',
            'PLAN_DELIVERY_DISTANCE' => '',
            'COURSE_VENUE_POSTCODE' => '',
            'PLAN_FLEXIBILITY_YES' => '',
            'PLAN_FLEXIBILITY_NO' => '',
            'CONFIRM_ACTIVITIES' => '',
            'CONFIRM_COMPONENTS' => '',
            'CONFIRM_EVIDENCE' => '',
            'CONFIRM_RECORD' => '',
            'LEARNER_SIGN' => '',
            'LEARNER_FULL_NAME' => $cus['firstName'] . " " . $cus['lastName'],
            'DATE_LEARNER_SIGN' => date('Y-m-d'),
            'PROVIDER_NAME' => '',
            'PROVIDER_SIGNATURE' => '',
            'DATE_PROVIDER_SIGN' => '',
        ];


        foreach ($learnings as $i => $learning) {
            $data = array_merge($data, [
                "LEARNER_PRIOR_UNIT_NUMBER_$i" => $learning['unitNumber'],
                "LEARNER_PRIOR_UNIT_TITLE_$i" => $learning['unitTitle'],
                "LEARNER_PRIOR_DATE_START_$i" => $learning['startDate'],
                "LEARNER_PRIOR_DATE_END_$i" => $learning['endDate'],
                "LEARNER_PRIOR_RPL_$i" => $learning['RPL'],
            ]);
        }

        $count = $learningHours = 0;
        foreach ($cohorts as $cohort) {
            $cohortAims = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = $cohort[cohortID]", ARRAY_A);
            $startDate = date('Y-m-d', strtotime('2099-12-31'));
            $endDate = date('Y-m-d');

            foreach ($cohortAims as $index => $cohort_aim) {
                $aim = $scdb->get_row("SELECT * FROM our_aims WHERE ID = $cohort_aim[aimID]", ARRAY_A);

                if ($tryStartDate = date("Y-m-d", strtotime($cohort['start_date'])) < $startDate) {
                    $startDate = $tryStartDate;
                }

                if ($tryEndDate = date("Y-m-d", strtotime($cohort['end_date'])) > $endDate) {
                    $endDate = $tryEndDate;
                }

                $startDate = new DateTime($cohort['start_date']);
                $endDate = (new DateTime($cohort['end_date']))->modify("+1 day"); // make it inclusive

                $interval = new DateInterval('P1D'); // 1 day interval

                $period = new DatePeriod($startDate, $interval, $endDate);

                $workingDays = 0;
                foreach ($period as $date) {
                    if ($date->format('N') < 6) { // 6 and 7 represent Saturday and Sunday
                        $workingDays++;
                    }
                }

                $learningHours += $workingDays * 8;

                $data = array_merge($data, [
                    "PLAN_QRM_$count" => $aim['aimRef'],
                    "PLAN_QTITLE_$count" => $aim['aimName'],
                    "PLAN_QDATE_START_$count" => $cohort['start_date'],
                    "PLAN_QDATE_END_$count" => $cohort['end_date'],
                    "PLAN_QDAYS_$count" => $workingDays,
                ]);

                $count++;

                if (!$index) {
                    $venue = $scdb->get_row("SELECT * FROM assessment_centres WHERE ID = $cohort_aim[deliveryPostcode]", ARRAY_A);

                    $pattern = '/\b[A-Za-z]{1,2}\d{1,2} ?\d[A-Za-z]{2}\b/';

                    preg_match($pattern, $venue['address'], $matches);

                    if ($venue && !$online) {
                        $data['COURSE_VENUE_NAME'] = $venue['name'];
                        $data['COURSE_VENUE_ADDRESS'] = $venue['address'];
                        $data['COURSE_VENUE_TELEPHONE'] = $venue['tel'];
                    }

                    $data['COURSE_VENUE_POSTCODE'] = $online ? 'ZZ99 9ZZ' : $matches[0];

                    // Tutor
                    $tutor = $scdb->get_row("SELECT * FROM accounts WHERE ID = $cohort_aim[tutorID]", ARRAY_A);

                    if ($tutor) {
                        $data['COURSE_TUTOR_NAME'] = $tutor['firstName'] . " " . $tutor['lastName'];
                    }
                }

                if ($count == 10) continue 2;
            }
        }

        $data['PROGRAMME_START_DATE'] = $startDate->format('Y-m-d');
        $data['PROGRAMME_END_DATE'] = $endDate->format('Y-m-d');

        $interval = $endDate->diff($startDate);
        $numberOfWeeks = floor($interval->days / 7) + 1;

        $data['PROGRAMME_NO_WEEKS'] = $numberOfWeeks;
        $data['PROGRAMME_LEARNING_HOURS'] = $learningHours;

        $this->data = $data;
    }
}

try {
    $gen = new PDFGenerator($id);

    $gen->populate();
    $response = $gen->save();

    if (!$response) {
        echo $gen->pdf->getError();
    }

    header('Location: view-learner.php?id=' . $id);
} catch (Exception $e) {
    var_dump($e);
}
