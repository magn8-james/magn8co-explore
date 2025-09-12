<?php
    $empStatus = $scdb->get_var("SELECT ies.fe_display FROM ilr_EmpStat AS ies LEFT JOIN onboarding_employment AS oe ON ies.code = oe.employmentCode WHERE oe.leadID = '" . $cus['ID'] . "';");
?>
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <strong>Employment Status:</strong> <?php echo $empStatus; ?>
            </div>
        </div>
        <div class="card" id="add-interview">
            <div class="card-body">
                <div class="col-12">
                    <h4 class="card-title section_title row mx-0 justify-content-between mt-2">
                        <div>Add Interview Record</div>
                        <i class="fas fa-level-down-alt align-items-right px-2" id="interviews" style="cursor: pointer;"></i>
                    </h4>

                    <div class="hidden" id="interviewRecord">
                        <form method="post">
                            <label class="mt-3">What is the Interview Type?</label>
                            <select name="interviewStage" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $jobStages = $scdb->get_results("SELECT * FROM job_stages");
                                if (is_array($jobStages) && !empty($jobStages)) {
                                    foreach ($jobStages as $job) { ?>
                                        <option value="<?php echo $job->ID; ?>"><?php echo $job->stage; ?></option>
                                    <?php }} ?>
                            </select>

                            <label class="mt-3">Employer</label>
                            <select name="interviewEmployer" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $employers = $scdb->get_results("SELECT * FROM employers WHERE active = 1");
                                if (is_array($employers) && !empty($employers)) {
                                    foreach ($employers as $employer) { ?>
                                        <option value="<?php echo $employer->ID; ?>"><?php echo $employer->companyName; ?></option>
                                    <?php }} ?>
                            </select>

                            <label class="mt-3">Job Title</label>
                            <select name="interviewJobTitle" id="jobTitle" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                    $jobs = $scdb->get_results("SELECT * FROM jobs WHERE active = 1");
                                    if (is_array($jobs) && !empty($jobs)) {
                                        foreach ($jobs as $job)
                                        {
                                    ?>
                                            <option value="<?php echo $job->ID; ?>"><?php echo $job->jobTitle; ?></option>
                                    <?php
                                        }
                                    }
                                    ?>
                                    <option value="9999999">Other</option>
                            </select>
                            <input type="text" name="othJobTitle" id="othJobTitle" class="form-control mt-2 hidden" placeholder="Job Title..."></input>

                            <script>
                                $('#jobTitle').on('change', function()
                                {
                                    if ($(this).val() == "9999999")
                                    {
                                        $('#othJobTitle').removeClass('hidden');
                                    }
                                    else
                                    {
                                        $('#othJobTitle').addClass('hidden');
                                    }
                                });
                            </script>

                            <label class="mt-3">Interview Offered Date:</label>
                            <input name="interviewOfferedDate" type="date" class="form-control">

                            <label class="mt-3">Interview Date:</label>
                            <input name="interviewDate" type="date" class="form-control">

                            <label class="mt-3">Feedback</label>
                            <textarea name="interviewFeedback" class="form-control" rows="3" placeholder="Add any feedback"></textarea>

                            <label class="mt-3">Interview Status</label>
                            <select name="interviewStatus" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $interviewStatus = $scdb->get_results("SELECT * FROM interview_status");
                                if (is_array($interviewStatus) && !empty($interviewStatus)) {
                                    foreach ($interviewStatus as $status) { ?>
                                        <option value="<?php echo $status->ID; ?>"><?php echo $status->status; ?></option>
                                    <?php }} ?>
                            </select>

                            <button type="submit" class="btn btn-md btn-success mt-4" name="addInterview" value="addInterview">Add Interview</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <div class="card" id="edit-interview-card" style="display: none;">
            <div class="card-body">
                <div class="col-12">
                    <h4 class="card-title section_title">Edit Interview Record</h4>
                    <form method="post">
                        <label class="mt-3">What is the Interview Type?</label>
                        <select name="editInterviewStage" class="form-control" id="interviewStage">
                            <option value="">--- please select ---</option>
                            <?php
                            $jobStages = $scdb->get_results("SELECT * FROM job_stages");
                            if (is_array($jobStages) && !empty($jobStages)) {
                                foreach ($jobStages as $job) { ?>
                                    <option value="<?php echo $job->ID; ?>"><?php echo $job->stage; ?></option>
                                <?php }} ?>
                        </select>

                        <label class="mt-3">Employer</label>
                        <select name="editInterviewEmployer" class="form-control" id="interviewEmployer">
                            <option value="" selected>--- please select ---</option>
                            <?php
                            $employers = $scdb->get_results("SELECT * FROM employers WHERE active = 1");
                            if (is_array($employers) && !empty($employers)) {
                                foreach ($employers as $employer) { ?>
                                    <option value="<?php echo $employer->ID; ?>"><?php echo $employer->companyName; ?></option>
                                <?php }} ?>
                        </select>

                        <label class="mt-3">Job Title</label>
                        <select name="editJobTitle" id="interviewJobTitle" class="form-control">
                            <option value="" selected>--- please select ---</option>
                            <?php
                                $jobs = $scdb->get_results("SELECT * FROM jobs WHERE active = 1");
                                if (is_array($jobs) && !empty($jobs)) {
                                    foreach ($jobs as $job)
                                    {
                                ?>
                                        <option value="<?php echo $job->ID; ?>"><?php echo $job->jobTitle; ?></option>
                                <?php
                                    }
                                }
                                ?>
                                <option value="9999999">Other</option>
                        </select>
                        <input type="text" name="editOthJobTitle" id="interviewOthJobTitle" class="form-control mt-2 hidden" placeholder="Job Title..."></input>

                        <script>
                            $('#interviewJobTitle').on('change', function()
                            {
                                if ($(this).val == "9999999")
                                {
                                    $('#interviewOthJobTitle').removeClass('hidden');
                                }
                                else
                                {
                                    $('#interviewOthJobTitle').addClass('hidden');
                                }
                            });
                        </script>

                        <label class="mt-3">Interview Offered Date:</label>
                        <input name="editInterviewOfferedDate" id="interviewOfferedDate" type="date" class="form-control">

                        <label class="mt-3">Interview Date:</label>
                        <input name="editInterviewDate" id="interviewDate" type="date" class="form-control">


                        <label class="mt-3">Feedback</label>
                        <textarea name="editInterviewFeedback" class="form-control" rows="3" placeholder="Add any feedback" id="interviewFeedback"></textarea>

                        <label class="mt-3">Interview Status</label>
                        <select name="editInterviewStatus" id="interviewStatus" class="form-control" id="interviewStatus">
                            <option value="">--- please select ---</option>
                            <?php
                            $interviewStatus = $scdb->get_results("SELECT * FROM interview_status");
                            if (is_array($interviewStatus) && !empty($interviewStatus)) {
                                foreach ($interviewStatus as $status) { ?>
                                    <option value="<?php echo $status->ID; ?>"><?php echo $status->status; ?></option>
                                <?php }} ?>
                        </select>

                        <input type="text" id="recordID" name="recordID" value="" hidden>

                        <button type="submit" class="btn btn-md btn-success mt-4" name="editInterview" value="editInterview">Edit Interview</button>

                        <button type="button" class="btn btn-md btn-danger mt-4" id="cancelEdit">Cancel</button>

                    </form>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="col-12">
                    <h4 class="card-title section_title row mx-0 justify-content-between mt-2">
                        <div>Historic Progressions</div>
                        <i class="fas fa-level-down-alt align-items-right px-2" id="historicProgressions" style="cursor: pointer;"></i>
                    </h4>

                    <?php
                        $picsProg = $scdb->get_row("SELECT * FROM pics_progressions WHERE leadID = '" . $cus['ID'] . "';"); 
                    ?>

                    <div class="hidden" id="viewProgressions">
                        <form method="POST">
                            <div class="row row_border mt-3">
                                <div class="col-4"><strong>CV received: </strong></div>
                                <div class="col-8">
                                    <select name="cvRec" class="form-control">
                                        <option value="" selected>---Please Select---</option>
                                        <option value="Yes" <?php echo stripslashes($picsProg->cvRec) == "Yes" ? 'selected' : null; ?>>Yes</option>
                                        <option value="No" <?php echo stripslashes($picsProg->cvRec) == "No" ? 'selected' : null; ?>>No</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Feedback sent: </strong></div>
                                <div class="col-8">
                                    <select name="feedSent" class="form-control">
                                        <option value="" selected>---Please Select---</option>
                                        <option value="Yes" <?php echo stripslashes($picsProg->feedSent) == "Yes" ? 'selected' : null; ?>>Yes</option>
                                        <option value="No" <?php echo stripslashes($picsProg->feedSent) == "No" ? 'selected' : null; ?>>No</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Final CV received: </strong></div>
                                <div class="col-8">
                                    <select name="finalCV" class="form-control">
                                        <option value="" selected>---Please Select---</option>
                                        <option value="Yes" <?php echo stripslashes($picsProg->finalCV) == "Yes" ? 'selected' : null; ?>>Yes</option>
                                        <option value="No" <?php echo stripslashes($picsProg->finalCV) == "No" ? 'selected' : null; ?>>No</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Date of last contact: </strong></div>
                                <div class="col-8"><input type="date" name="contactDate" class="form-control" value="<?php echo $picsProg->contactDate; ?>"></div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Contact successful: </strong></div>
                                <div class="col-8">
                                    <select name="contactSuc" class="form-control">
                                        <option value="" selected>---Please Select---</option>
                                        <option value="Yes" <?php echo stripslashes($picsProg->contactSuc) == "Yes" ? 'selected' : null; ?>>Yes</option>
                                        <option value="No" <?php echo stripslashes($picsProg->contactSuc) == "No" ? 'selected' : null; ?>>No</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Does the learner have a progression: </strong></div>
                                <div class="col-8">
                                    <select name="typeProg" class="form-control">
                                        <option value='' selected>---Please Select---</option>
                                        <?php
                                            $progressionTypes = $scdb->get_results("SELECT * FROM progTypes;");
                                            if (is_array($progressionTypes) && !empty($progressionTypes)) {
                                                foreach ($progressionTypes AS $prog)
                                                {
                                            ?>
                                                    <option value="<?php echo $prog->ID; ?>" <?php echo $picsProg->typeProg == $prog->ID ? 'selected' : null; ?>><?php echo $prog->prog;?></option>
                                            <?php
                                                }
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Date of progression notification: </strong></div>
                                <div class="col-8"><input type="date" name="progNotifDate" class="form-control" value="<?php echo $picsProg->progNotifDate; ?>"></div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Has an interview been offered: </strong></div>
                                <div class="col-8">
                                    <select name="progIntOffer" class="form-control">
                                        <option value="" selected>---Please Select---</option>
                                        <option value="Yes" <?php echo stripslashes($picsProg->progIntOffer) == "Yes" ? 'selected' : null; ?>>Yes</option>
                                        <option value="Pipeline" <?php echo stripslashes($picsProg->progIntOffer) == "Pipeline" ? 'selected' : null; ?>>Pipeline</option>
                                        <option value="Doesn't want interview" <?php echo stripslashes($picsProg->progIntOffer) == "Doesn't want interview" ? 'selected' : null; ?>>Doesn't want interview</option>
                                        <option value="No" <?php echo stripslashes($picsProg->progIntOffer) == "No" ? 'selected' : null; ?>>No</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Skills Bootcamps: Is the learner's new employment related to their course: </strong></div>
                                <div class="col-8">
                                    <select name="progRelate" class="form-control">
                                        <option value="" selected>---Please Select---</option>
                                        <option value="Yes" <?php echo stripslashes($picsProg->progRelate) == "Yes" ? 'selected' : null; ?>>Yes</option>
                                        <option value="No" <?php echo stripslashes($picsProg->progRelate) == "No" ? 'selected' : null; ?>>No</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>New job title: </strong></div>
                                <div class="col-8"><input type="text" name="progJobTitle" class="form-control" value="<?php echo stripslashes($picsProg->progJobTitle); ?>" placeholder="Not Provided"></div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>New employer name: </strong></div>
                                <div class="col-8"><input type="text" name="newEmpName" class="form-control" value="<?php echo stripslashes($picsProg->newEmpName); ?>" placeholder="Not Provided"></div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Industry: </strong></div>
                                <div class="col-8"><input type="text" name="newIndustry" class="form-control" value="<?php echo stripslashes($picsProg->newIndustry); ?>" placeholder="Not Provided"></div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Postcode of main workplace: </strong></div>
                                <div class="col-8"><input type="text" name="progPostcode" class="form-control" value="<?php echo stripslashes($picsProg->progPostcode); ?>" placeholder="Not Provided"></div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Hours worked per week: </strong></div>
                                <div class="col-8"><input type="number" name="progHours" class="form-control" value="<?php echo $picsProg->progHours; ?>" placeholder="Not Provided"></div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Estimated salary: </strong></div>
                                <div class="col-8"><input type="number" name="progSalary" class="form-control" value="<?php echo $picsProg->progSalary; ?>" placeholder="Not Provided"></div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Estimated salary rate: </strong></div>
                                <div class="col-8">
                                    <select name="SBM3Rate" class="form-control">
                                        <option value="" selected>---Please Select---</option>
                                        <option value="Hourly" <?php echo stripslashes($picsProg->SBM3Rate) == "Hourly" ? 'selected' : null; ?>>Hourly</option>
                                        <option value="Daily" <?php echo stripslashes($picsProg->SBM3Rate) == "Daily" ? 'selected' : null; ?>>Daily</option>
                                        <option value="Weekly" <?php echo stripslashes($picsProg->SBM3Rate) == "Weekly" ? 'selected' : null; ?>>Weekly</option>
                                        <option value="Monthly" <?php echo stripslashes($picsProg->SBM3Rate) == "Monthly" ? 'selected' : null; ?>>Monthly</option>
                                        <option value="Yearly" <?php echo stripslashes($picsProg->SBM3Rate) == "Yearly" ? 'selected' : null; ?>>Yearly</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Employment start date: </strong></div>
                                <div class="col-8"><input type="date" name="empStartDate" class="form-control" value="<?php echo $picsProg->empStartDate; ?>"></div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Full-time/Part-time: </strong></div>
                                <div class="col-8">
                                    <select name="newEmpFull" class="form-control">
                                        <option value="" selected>---Please Select---</option>
                                        <option value="Part-Time" <?php echo stripslashes($picsProg->newEmpFull) == "Part-Time" ? 'selected' : null; ?>>Part-Time</option>
                                        <option value="Full-Time" <?php echo stripslashes($picsProg->newEmpFull) == "Full-Time" ? 'selected' : null; ?>>Full-Time</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>12 (SB), or 4 (AEB/FCFJ) weeks or more: </strong></div>
                                <div class="col-8">
                                    <select name="newEmp124" class="form-control">
                                        <option value="" selected>---Please Select---</option>
                                        <option value="Yes" <?php echo stripslashes($picsProg->newEmp124) == "Yes" ? 'selected' : null; ?>>Yes</option>
                                        <option value="No" <?php echo stripslashes($picsProg->newEmp124) == "No" ? 'selected' : null; ?>>No</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>What skills that you acquired through your Bootcamp are required in this role? (DEC FORM): </strong></div>
                                <div class="col-8"><input type="text" name="newEmpSkill" class="form-control" value="<?php echo stripslashes($picsProg->newEmpSkill); ?>" placeholder="Not Provided"></div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Skills Bootcamps apprenticeship subject: </strong></div>
                                <div class="col-8"><input type="text" name="progAppSub" class="form-control" value="<?php echo stripslashes($picsProg->progAppSub); ?>" placeholder="Not Provided"></div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Apprenticeship level: </strong></div>
                                <div class="col-8"><input type="text" name="progAppLevel" class="form-control" value="<?php echo stripslashes($picsProg->progAppLevel); ?>" placeholder="Not Provided"></div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Is this an accelerated apprenticeship (reduced by 3 months or more): </strong></div>
                                <div class="col-8"><input type="text" name="progAppAcc" class="form-control" value="<?php echo stripslashes($picsProg->progAppAcc); ?>" placeholder="Not Provided"></div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Self-employed company name: </strong></div>
                                <div class="col-8"><input type="text" name="progSECOMN" class="form-control" value="<?php echo stripslashes($picsProg->progSECOMN); ?>" placeholder="Not Provided"></div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Self-employed job title: </strong></div>
                                <div class="col-8"><input type="text" name="selfEmpJob" class="form-control" value="<?php echo stripslashes($picsProg->selfEmpJob); ?>" placeholder="Not Provided"></div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Name of provider: </strong></div>
                                <div class="col-8"><input type="text" name="progFEProName" class="form-control" value="<?php echo stripslashes($picsProg->progFEProName); ?>" placeholder="Not Provided"></div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Course title: </strong></div>
                                <div class="col-8"><input type="text" name="progFECourse" class="form-control" value="<?php echo stripslashes($picsProg->progFECourse); ?>" placeholder="Not Provided"></div>
                            </div>
                            <div class="row row_border">
                                <div class="col-4"><strong>Course level: </strong></div>
                                <div class="col-8"><input type="text" name="progFELevel" class="form-control" value="<?php echo stripslashes($picsProg->progFELevel); ?>" placeholder="Not Provided"></div>
                            </div>
                            <div class="row">
                                <button type="submit" class="btn btn-success ml-2 mt-2" name="saveProgressions" value="saveProgressions">Save Progressions</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="col-12">
                    <h4 class="card-title section_title">Interview Records</h4>
                    <?php $intRecords = $scdb->get_results("SELECT * FROM learner_interviews WHERE leadID = '" . $cus['ID'] . "' AND active = 1 ORDER BY ID ASC");
                    foreach ($intRecords as $record) {
                        $interviewType = $scdb->get_var("SELECT stage FROM job_stages WHERE ID = " . $record->stageID);
                        $interviewStatus = $scdb->get_var("SELECT status FROM interview_status WHERE ID = " . $record->status);
                        $interviewEmployer = $scdb->get_var("SELECT companyName FROM employers WHERE ID = '" . $record->interviewEmployer . "';");
                        if ($record->jobTitle == "9999999")
                        {
                            $interviewJobTitle = $record->othJobTitle;
                        }
                        else
                        {
                            $interviewJobTitle = $scdb->get_var("SELECT jobTitle FROM jobs WHERE ID = '" . $record->jobTitle . "';");
                        }
                    ?>

                        <div class="ilr_aim_bg mb-4">
                            <p style="border-bottom:1px dashed"><strong>Interview Type: </strong><span class="ml-4"><?php echo $interviewType; ?></span></p>
                            <p class="mt-1" style="border-bottom:1px dashed"><strong>Employer: </strong><span class="ml-4"><?php echo $interviewEmployer; ?></span></p>
                            <p class="mt-1" style="border-bottom:1px dashed"><strong>Job Title: </strong><span class="ml-4"><?php echo $interviewJobTitle; ?></span></p>
                            <p class="mt-1" style="border-bottom:1px dashed"><strong>Interview Offered Date: </strong><span class="ml-4"><?php echo $record->interviewOfferedDate; ?></span></p>
                            <p class="mt-1" style="border-bottom:1px dashed"><strong>Interview Date: </strong><span class="ml-4"><?php echo $record->interviewDate; ?></span></p>
                            <p class="mt-1" style="border-bottom:1px dashed"><strong>Feedback: </strong><span class="ml-4"><?php echo $record->interviewFeedback; ?></span></p>
                            <p class="mt-1" style="border-bottom:1px dashed"><strong>Interview Status: </strong><span class="ml-4"><?php echo $interviewStatus; ?></span></p>
                            <button type="button" class="btn btn-success btn-sm edit-interview" data-record-id="<?php echo $record->ID; ?>">Edit</button>
                            <button type="button" class="btn btn-danger btn-sm delete-interview" data-record-id="<?php echo $record->ID; ?>">Delete</button>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>


    <script>
        $('#interviews').on('click', function () {
            if ($('#interviewRecord').hasClass('hidden')) {
                $('#interviewRecord').removeClass('hidden');
            }
            else {
                $('#interviewRecord').addClass('hidden');
            }
        });
        $('#historicProgressions').on('click', function () {
            if ($('#viewProgressions').hasClass('hidden')) {
                $('#viewProgressions').removeClass('hidden');
            }
            else {
                $('#viewProgressions').addClass('hidden');
            }
        });

        $(document).ready(function() {

            function formatDateForInput(dateStr) {
                var date = new Date(dateStr);
                var year = date.getFullYear();
                var month = ("0" + (date.getMonth() + 1)).slice(-2);
                var day = ("0" + date.getDate()).slice(-2);
                return `${year}-${month}-${day}`;
            }

            $('.edit-interview').on('click', function() {
                var recordId = $(this).data('record-id');

                $.ajax({
                    url: 'get_interview_data.php',
                    type: 'GET',
                    data: {
                        interviewID: recordId
                    },
                    success: function(response) {
                        try {
                            var data = JSON.parse(response);
                            console.log(data);
                            $('#interviewStage').val(data.stageID);
                            $('#interviewEmployer').val(data.interviewEmployer);
                            $('#interviewJobTitle').val(data.jobTitle);
                            $('#interviewOthJobTitle').val(data.othJobTitle);
                            $('#interviewOfferedDate').val(formatDateForInput(data.interviewOfferedDate));
                            $('#interviewDate').val(formatDateForInput(data.interviewDate));
                            $('#interviewFeedback').val(data.interviewFeedback);
                            $('#interviewStatus').val(data.status);
                            $('#recordID').val(recordId);
                            $('#add-interview').hide();
                            $('#edit-interview-card').show();
                            if (data.jobTitle == "9999999")
                            {
                                $('#interviewOthJobTitle').removeClass('hidden');
                            }
                            else
                            {
                                $('#interviewOthJobTitle').addClass('hidden');
                            }
                        } catch (e) {
                            console.error("Error parsing JSON:", e);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX error:", status, error);
                    }
                });
            });

            $('#cancelEdit').on('click', function() {
                $('#interviewStage').val('');
                $('#interviewEmployer').val('');
                $('#interviewJobTitle').val('');
                $('#interviewOfferedDate').val('');
                $('#interviewDate').val('');
                $('#interviewFeedback').val('');
                $('#interviewStatus').val('');
                $('#edit-interview-card').hide();
                $('#add-interview').show();
            });

            $(document).on('click', '.delete-interview', function() {
                var recordId = $(this).data('record-id');

                if (confirm('Are you sure you want to delete this interview record?')) {
                    $.ajax({
                        url: 'delete_interview_record.php',
                        type: 'POST',
                        data: {
                            interviewID: recordId,
                            _: new Date().getTime() // Prevents caching
                        },
                        success: function(response) {
                            try {
                                var data = typeof response === "object" ? response : JSON.parse(response);
                                if (data.success) {
                                    window.location.reload();
                                } else {
                                    alert("Failed to delete record: " + (data.error || "Unknown error"));
                                }
                            } catch (e) {
                                console.error("Error parsing JSON:", e);
                                alert("Failed to delete record.");
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error("AJAX error:", status, error);
                            alert("Failed to delete record: " + error);
                        }
                    });
                }
            });
        });
    </script>

</div>