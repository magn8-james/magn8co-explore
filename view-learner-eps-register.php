<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $_GET['cid'] . "';");

?>

<div class="row mt-2">
    <div class="col-8">
        <?php
            $table = new simpleTable("learnerRegister");
            
            $table->setHeaders(["Session", "Date", "Tutor", "Mark"]);
            $table->setQuery("SELECT ecs.*, '" . $learnerCourse->learnerID . "' AS learnerID
                FROM eps_course_cohorts ecc 
                LEFT JOIN eps_cohort_sessions ecs ON ecc.ID = ecs.cohortID 
                WHERE ecc.ID = '" . $learnerCourse->cohortID . "' 
                ORDER BY ecs.startTime ASC
            ;");
            
            $table->setSearchable();
            $table->setFullSort();
            $table->setPageControl();
            $table->setLengthControl();
            $table->setSort(1, "ASC");
            $table->setEmptyText("There are no registers that match your criteria");
            $table->setLengthControlText("Register");
            $table->setLengthOptions([0, 10, 25, 50, 100]);

            $table->setMappings(function ($record) use ($scdb)
            {
                $date = date("jS M Y \a\\t H:i", $record->startTime);
                $tutorName = $record->tutor != 0 ? $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) FROM admin_users WHERE userID = '" . $record->tutor . "';") : "No Tutor";

                $anyRegister = $scdb->get_var("SELECT COUNT(*) FROM eps_cohort_registers WHERE sessionID = '" . $record->ID . "';");
                if ($anyRegister)
                {
                    $mark = $scdb->get_var("SELECT mark FROM eps_cohort_registers WHERE sessionID = '" . $record->ID . "' AND learnerID = '" . $record->learnerID . "';");
                }
                else
                {
                    $mark = "No Mark";
                }

                $mark = $mark == "Authorised" || $header == "Unauthorised" ? $mark . " Absence" : $mark;

                return [
                    [$record->title, $date, $tutorName, $mark],
                    [$record->title, $record->startTime, $tutorName, $mark]
                ];
            });

            $table->buildTable();
        ?>
    </div>
    <div class="col-4">
        <?php
            $totalSessions = $scdb->get_var("SELECT COUNT(*) FROM eps_cohort_registers WHERE cohortID = '" . $learnerCourse->cohortID . "' AND learnerID = '" . $learnerCourse->learnerID . "';");
            
            $presentSessions = $scdb->get_var("SELECT COUNT(*) FROM eps_cohort_registers WHERE cohortID = '" . $learnerCourse->cohortID . "' AND learnerID = '" . $learnerCourse->learnerID . "' AND mark = 'Present';");
            $authorisedSessions = $scdb->get_var("SELECT COUNT(*) FROM eps_cohort_registers WHERE cohortID = '" . $learnerCourse->cohortID . "' AND learnerID = '" . $learnerCourse->learnerID . "' AND mark = 'Authorised';");
            $unauthorisedSessions = $scdb->get_var("SELECT COUNT(*) FROM eps_cohort_registers WHERE cohortID = '" . $learnerCourse->cohortID . "' AND learnerID = '" . $learnerCourse->learnerID . "' AND mark = 'Unauthorised';");
            
            $presentPercentage = round(($presentSessions / $totalSessions) * 100, 2);
            $authorisedPercentage = round(($authorisedSessions / $totalSessions) * 100, 2);
            $unauthorisedPercentage = round(($unauthorisedSessions / $totalSessions) * 100, 2);

            $presentPercentage = $presentPercentage > 0 ? $presentPercentage . "%" : "0%";
            $authorisedPercentage = $authorisedPercentage > 0 ? $authorisedPercentage . "%" : "0%";
            $unauthorisedPercentage = $unauthorisedPercentage > 0 ? $unauthorisedPercentage . "%" : "0%";
        ?>
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title">Modify All Learner Deadlines</h4>
                <hr class="mt-2 mb-0">
                <div class="row py-2">
                    <div class="col-4"><strong>Total Marks:</strong></div>
                    <div class="col-8 text-right"><?= $totalSessions; ?></div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-4"><strong>Present:</strong></div>
                    <div class="col-8 text-right"><?= $presentSessions; ?> (<?= $presentPercentage; ?>)</div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-4"><strong>Authorised:</strong></div>
                    <div class="col-8 text-right"><?= $authorisedSessions; ?> (<?= $authorisedPercentage; ?>)</div>
                </div>
                <hr class="my-0">
                <div class="row py-2">
                    <div class="col-4"><strong>Unauthorised:</strong></div>
                    <div class="col-8 text-right"><?= $unauthorisedSessions; ?> (<?= $unauthorisedPercentage; ?>)</div>
                </div>
                <hr class="my-0">
            </div>
        </div>
    </div>
</div>