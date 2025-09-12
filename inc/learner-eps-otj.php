<?php
$offTheJobAnswers = $scdb->get_results("SELECT * FROM off_the_job_learner_answers WHERE active = 1 AND leadID = '" . $cus['ID'] . "' ORDER BY ID ASC;");
$courses = $scdb->get_results("SELECT lec.*, c.courseName, lec.otjHours FROM learner_eps_courses lec LEFT JOIN eps_courses c ON lec.courseID = c.ID WHERE lec.learnerID = '" . $cus['ID'] . "';");
?>

<div class="row mt-2">
    <div class="col-8">
        <?php
            $table = new simpleTable("learnerTabOTJRecords");
            
            $table->setHeaders(["Date", "Hours", "Category", "Details", "Evidence", "Status"]);
            $table->setQuery("SELECT * FROM off_the_job_learner_answers WHERE active = 1 AND leadID = '" . $cus['ID'] . "';");

            $table->setSearchable();
            $table->setFullSort();
            $table->setPageControl();
            $table->setLengthControl();
            $table->setSort(0, "DESC");
            $table->setEmptyText("There are no OTJ records that match your criteria");
            $table->setLengthControlText("OTJ Record");
            $table->setLengthOptions([0, 10, 25, 50, 100]);

            $table->setMappings(function ($record) use ($scdb)
            {
                if (!empty($record->docPath)) 
                {
                    $files = explode(',', $record->docPath);
                    $fileDisplay = "";
                    foreach ($files as $index => $file) 
                    {
                        $filePath = "../" . $file;
                        $evidenceNumber = $index + 1;
                        if (file_exists($filePath)) 
                        {
                            $fileDisplay .= "<a href='" . $filePath . "' target='_blank'>Evidence " . $evidenceNumber . "</a><br>";
                        } 
                        else 
                        {
                            $fileDisplay .= "File not found: Evidence " . $evidenceNumber . "<br>";
                        }
                    }
                }

                $fileDisplay = $fileDisplay != "" ? $fileDisplay : "No Evidence";

                $formattedDate = date("jS M Y", $record->dateOfTraining);

                $details = $record->whatKnowledge != "" ? $record->whatKnowledge : "No Details";

                return [
                    [$formattedDate, $record->numberOfHours . " hours", $record->typeOfTraining, $details, $fileDisplay, $record->evidenceStatus],
                    [$record->dateOfTraining, $record->numberOfHours, $record->typeOfTraining, $details, $fileDisplay, $record->evidenceStatus]
                ];
            });

            $table->buildTable();
        ?>
    </div>
    <div class="col-4">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title">Learner OTJ Progress</h4>
                <?php
                    foreach ($courses as $course)
                    {
                        $otjHours = $scdb->get_var("SELECT SUM(numberOfHours) FROM off_the_job_learner_answers WHERE leadID = '" . $course->learnerID . "' AND courseID = '" . $course->courseID . "' AND evidenceStatus = 'Approved';");
                        $otjHoursSubmitted = $scdb->get_var("SELECT SUM(numberOfHours) FROM off_the_job_learner_answers WHERE leadID = '" . $course->learnerID . "' AND courseID = '" . $course->courseID . "' AND evidenceStatus = 'Pending';");
                        
                        $hoursWidth = floor(($otjHours / $course->otjHours) * 100);
                        $hoursSubmitWidth = floor(($otjHoursSubmitted / $course->otjHours) * 100);
                ?>
                        <hr class="my-0">
                        <div class="row py-2">
                            <div class="col-12">
                                <strong><?= $course->courseName; ?>:</strong>
                            </div>
                            <div class="col-12">
                                <div class="taskBar" title="<?php echo 100 - $hoursWidth - $hoursSubmitWidth; ?>% of Hours Remaining.">
                                    <div class="taskPercent" style="width: <?php echo $hoursWidth; ?>%;" title="<?php echo $hoursWidth; ?>% of Hours Complete."></div>
                                    <div class="submitPercent" style="width: <?php echo $hoursSubmitWidth; ?>%;" title="<?php echo $hoursSubmitWidth; ?>% of Hours Submitted."></div>
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-between">
                                <div><?= date("jS M Y", $course->start_date); ?></div>
                                <div><?= date("jS M Y", $course->end_date); ?></div>
                            </div>
                        </div>
                        <hr class="my-0">
                <?php
                    }
                ?>
            </div>
        </div>
    </div>
</div>