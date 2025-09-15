<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $_GET['cid'] . "';");
$leadID = $learnerCourse->learnerID;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['submitOTJ'] == "submitOTJ") 
{
    $course = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $_GET['cid'] . "';");
    $courseID = $course->courseID;

    $data = 
    [
        'dateOfTraining' => strtotime($_POST['date_of_training']),
        'courseID' => $courseID,
        'numberOfHours' => $_POST['hours'],
        'typeOfTraining' => $_POST['training_type'] === 'Other' ? $_POST['other_training_type'] : $_POST['training_type'],
        'whatSkills' => $_POST['skills_learned'],
        'whatKnowledge' => $_POST['knowledge_gained'],
        'criteria' => $_POST['ksbValues'],
        'evidenceStatus' => 'Pending',
        'leadID' => $learnerCourse->learnerID
    ];

    if ($_FILES['evidence']['size'] > 0) 
    {
        $fileName = uploadFile($_FILES["evidence"], "/otj_evidence/");
        $data['docPath'] = $fileName;
    }

    $response = simpleInsert('off_the_job_learner_answers', $data);
}
?>
    <div id="main-wrapper">
        <div class="page-wrapper">
            <div class="row">
                <div class="col-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">New Off The Job Record</h4>
                            <hr class="mt-2 mb-0">
                            <form method="post" enctype="multipart/form-data">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Training Date:</strong></div>
                                    <div class="col-8">
                                        <input type="date" name="date_of_training" class="form-control" id="date_of_training">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Hours Completed:</strong></div>
                                    <div class="col-8">
                                        <input type="number" name="hours" class="form-control" min="0" max="10000" placeholder="Hours...">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Category:</strong></div>
                                    <div class="col-8">
                                        <select class="form-control" name="training_type" id="training_type">
                                            <option value="" selected>--- please select ---</option>
                                            <option value="Workshop or Masterclass Session">Workshop or Masterclass Session</option>
                                            <option value="Skills Festival">Skills Festival</option>
                                            <option value="Assignment or Project">Assignment or Project</option>
                                            <option value="Masterclass Task">Masterclass Task</option>
                                            <option value="Training at Place of Work">Training at Place of Work</option>
                                            <option value="Portfolio Work">Portfolio Work</option>
                                            <option value="Applying Apprenticeship Learning to Work">Applying Apprenticeship Learning to Work</option>
                                            <option value="Aspire Ed / PPD Hub / CIMSPA">Aspire Ed / PPD Hub / CIMSPA</option>
                                            <option value="Shadowing">Shadowing</option>
                                            <option value="Communication with Coach">Communication with Coach</option>
                                            <option value="Cohort Collaboration">Cohort Collaboration</option>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>What did you learn:</strong></div>
                                    <div class="col-8">
                                        <textarea name="knowledge_gained" class="form-control" rows="3" placeholder="Knowledge gained"></textarea>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>KSBs Met:</strong></div>
                                    <div class="col-8">
                                        <select class="form-control" name="ksbs" id="ksbs">
                                            <option value="" selected>--- please select ---</option>
                                            <?php 
                                                $criteriaList = $scdb->get_results("SELECT l.*, c.title FROM learner_criteria l LEFT JOIN eps_course_criteria c ON l.criteriaID = c.ID WHERE l.learnerCourseID = '" . $learnerCourse->ID . "';");
                                                foreach ($criteriaList as $criteria)
                                                {
                                            ?>
                                                    <option value="<?= $criteria->ID; ?>"><?= $criteria->title; ?></option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div id="ksbList"></div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Upload Evidence:</strong></div>
                                    <div class="col-8">
                                        <input type="file" name="evidence" class="form-control file-input" id="evidence1" data-index="1">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Submit Record:</strong></div>
                                    <div class="col-8">
                                        <button type="submit" class="btn btn-block btn-success" name="submitOTJ" value="submitOTJ">Submit OTJ Record</button>
                                    </div>
                                </div>
                                <hr class="my-0">
                            </form>
                        </div>
                    </div>
                </div>
                
                <script>
                    $(document).on("change", "#ksbs", function ()
                    {
                        let ksb = $(this).val();
                        let text = $(this).find('option:selected').text();

                        if ($('#ksbList input[value="' + ksb + '"]').length > 0) 
                        {
                            alert('This option is already added.');
                            return;
                        }

                        const newElement = $(`
                            <hr class="my-0">
                            <div class="d-flex justify-content-between align-items-center ksb-item py-2">
                                <input type="hidden" name="ksbValues[]" value="${ksb}">
                                <span>${text}</span>
                                <button type="button" class="btn btn-md btn-danger remove-btn ml-4">Remove</button>
                            </div>
                        `);

                        $('#ksbList').append(newElement);

                        $('#ksbs option[value="' + ksb + '"]').remove();
                        $('#ksbs').val('');
                    });

                    $('#ksbList').on('click', '.remove-btn', function () 
                    {
                        let value = $(this).closest('.ksb-item').find('input').val();
                        let text = $(this).closest('.ksb-item').find('span').text();

                        $(this).closest('.ksb-item').prev().remove();
                        $(this).closest('.ksb-item').remove();

                        let newOption = $('<option>', 
                        {
                            value: value, 
                            text: text 
                        });

                        let added = false;

                        $('#ksbs option').each(function () 
                        {
                            if (text.localeCompare($(this).text()) < 0) 
                            {
                                $(this).before(newOption);
                                added = true;
                                return false;
                            }
                        });

                        if (!added) 
                        {
                            $('#ksbs').append(newOption);
                        }
                    });
                </script>

                <div class="col-8">
                    <?php
                        $table = new simpleTable("learnerOTJRecords");
                        
                        $table->setHeaders(["Date", "Hours", "Category", "Details", "Evidence", "Status"]);
                        $table->setQuery("SELECT * FROM off_the_job_learner_answers WHERE active = 1 AND leadID = '" . $leadID . "' AND courseID = '" . $learnerCourse->courseID . "';");

                        $table->setSearchable();
                        $table->setFullSort();
                        $table->setPageControl();
                        $table->setLengthControl();
                        $table->setSort(0, "DESC");
                        $table->setEmptyText("There are no OTJ records that match your criteria");
                        $table->setLengthControlText("OTJ Record");
                        $table->setLengthOptions([0, 10, 25, 50, 100]);
                        $table->setRowSelect();

                        $table->setRowSelectButtons(
                        [
                            (object)
                            [
                                "title" => "Approve OTJ",
                                "style" => "success",
                                "filePath" => "inc/approve-otj.js"
                            ],
                            (object)
                            [
                                "title" => "Reject OTJ",
                                "style" => "danger",
                                "filePath" => "inc/reject-otj.js"
                            ],
                            (object)
                            [
                                "title" => "Delete OTJ",
                                "style" => "danger",
                                "filePath" => "inc/delete-otj.js"
                            ]
                        ]);

                        $table->setMappings(function ($record) use ($scdb)
                        {
                            if ($record->docPath == "Register") 
                            {
                                $fileDisplay = "Register";
                            }
                            else if (!empty($record->docPath)) 
                            {
                                $files = explode(',', $record->docPath);
                                $fileDisplay = "";
                                foreach ($files as $index => $file) 
                                {
                                    $evidenceNumber = $index + 1;
                                    $fileDisplay .= "<a href='#' class='viewFile' data-path='" . $file . "'>Evidence " . $evidenceNumber . "</a><br>";
                                }
                            }
                            else
                            {
                                $fileDisplay = "No Evidence";
                            }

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
            </div>
        </div>
    </div>

    <script>
        $(document).on("click", ".viewFile", function() 
        {
            let filepath = $(this).data("path");

            $.ajax(
            {
                type: 'POST',
                url: 'create-file-pointer.php',
                data: 
                {
                    filepath: filepath
                },
                success: function(code) 
                {
                    $(location).attr('href', "file-viewer.php?id=" + code);
                }
            });
        });
    </script>

    <style>
        .action-buttons {
            text-align: center;
            white-space: nowrap;
        }

        .action-buttons .btn {
            padding: 0.25rem 0.75rem;
            font-size: 0.875rem;
            margin: 2px;
            width: 80px;
        }
        /* Ensure buttons are centered within the table cell */
        td.action-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Adjust button colors and hover effects */
        .btn-approve {
            background-color: #28a745;
            border-color: #28a745;
            color: white;
        }

        .btn-approve:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }

        .btn-reject {
            background-color: #dc3545;
            border-color: #dc3545;
            color: white;
        }

        .btn-reject:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }

        /* Card Styling */
        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border: none;
        }

        .card-title {
            font-weight: bold;
        }

        .card-text .label {
            font-weight: bold;
        }

        /* Modal Styling */
        .new-modal .modal-dialog {
            max-width: 600px;
            margin: 30px auto;
        }

        .new-modal .modal-content {
            border-radius: 6px;
            overflow: hidden;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .new-modal .modal-header,
        .new-modal .modal-footer {
            background-color: var(--primaryColour);
            color: white;
            border-top-left-radius: 6px;
            border-top-right-radius: 6px;
        }

        .new-modal .modal-header {
            padding: 1rem;
            border-bottom: none;
        }

        .new-modal .modal-header .close {
            color: white;
            opacity: 1;
        }

        .new-modal .modal-body {
            padding: 20px;
            background-color: #fff;
            text-align: center;
        }

        .new-modal .modal-footer {
            display: flex;
            justify-content: flex-end;
            border-top: none;
            padding: 1rem;
            border-bottom-left-radius: 6px;
            border-bottom-right-radius: 6px;
        }

        .new-modal .btn-secondary {
            background-color: #28a745;
            border-color: #28a745;
            color: white;
            border-radius: 4px;
            padding: 0.5rem 1rem;
            margin-right: 10px;
            transition: background-color 0.3s ease;
        }

        .new-modal .btn-secondary:hover {
            background-color: #494f54;
        }

        .new-modal .btn-danger {
            background-color: #dc3545;
            border: none;
            border-radius: 4px;
            padding: 0.5rem 1rem;
            transition: background-color 0.3s ease;
        }

        .new-modal .btn-danger:hover {
            background-color: #c82333;
        }
    </style>

    <script>
        $(document).ready(function() 
        {
            $('.file-input').dropify();
        });
    </script>