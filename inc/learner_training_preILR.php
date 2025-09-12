<?php
$courses = $scdb->get_results("SELECT * FROM learner_courses WHERE learnerID = '" . $cus['ID'] . "'", ARRAY_A);
$ccourses = $scdb->get_results("SELECT * FROM learner_commercial_courses WHERE learnerID = '" . $cus['ID'] . "'", ARRAY_A);
$chooseCourseDisplayed = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['updateAim'])) {
    $aimID = intval($_POST['aimID']);
    $cohortID = intval($_POST['cohortID']);
    $learnerID = intval($cus['ID']); 

    $startDate = !empty($_POST['startDate']) ? strtotime($_POST['startDate']) : null;
    $endDate = !empty($_POST['endDate']) ? strtotime($_POST['endDate']) : null;

    if ($startDate && $endDate) {
        // Directly include the SQL in the query
        $sql = "
            UPDATE cohort_aims_results
            SET startDate = $startDate, endDate = $endDate
            WHERE aimID = $aimID AND cohortID = $cohortID AND learnerID = $learnerID
        ";

        $scdb->query($sql);
    }
}


if ($courses) {
    foreach ($courses as $course) {
        $tc = $scdb->get_results("SELECT * FROM courses WHERE ID = '" . $course['courseID'] . "'");
        foreach ($tc as $c) {
?>


            <div class="row mt-4">
                <div class="col">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4><strong><?php echo $c->courseName; ?></strong> <a href="remove-learner-from-cohort.php?cid=<?php echo $course['cohortID']; ?>&id=<?php echo $cus['ID']; ?>&learnerView=Yes" title="Remove from cohort"><i class="fas fa-trash fa-lg delete-confirm" style="color: red;"></i></a></h4>
                        <?php
                        //only show choose course for the first course
                        if (!$chooseCourseDisplayed) {
                            $chooseCourseDisplayed = true; //set to true so another is not displayed
                        ?>
                            <a href="learner-add-course.php">
                                <button type="button" class="btn btn-info waves-effect">Choose Course</button>
                            </a>
                        <?php
                        }
                        ?>
                    </div>
                    <p class="mt-2"><strong>The following Learning Aims are covered in this course:</strong></p>
                    <div class="row">
                        <?php
                        $aims = $scdb->get_results("SELECT * FROM course_aims WHERE courseID = '" . $course['courseID'] . "'");
                        $i = 1;
                        foreach ($aims as $aim) {
                            $caim = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $aim->aimID . "'", ARRAY_A)[0];
                            $aimRes = $scdb->get_results("SELECT * FROM cohort_aims_results WHERE learnerID = '" . $cus['ID'] . "' AND cohortID = '" . $course['cohortID'] . "' AND aimID = '" . $aim->aimID . "'", ARRAY_A)[0];
                            $ad = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $course['cohortID'] . "' AND aimID = '" . $aim->aimID . "'", ARRAY_A)[0];
                            $aimInfo = $scdb->get_row("SELECT * FROM cohort_aims_results WHERE cohortID = '" . $course['cohortID'] . "' AND aimID = '" . $aim->aimID . "' AND learnerID = '" . $cus['ID'] . "'");
                            $aimDAMCodesDisplay = $scdb->get_results("SELECT adc.damCode, ilf.code, ilf.be_display 
                                                                    FROM aim_dam_codes adc
                                                                    INNER JOIN ilr_LearnDelFAMType_DAM ilf
                                                                    ON adc.damCode = ilf.code
                                                                    WHERE adc.aimID = '" . $aim->aimID . "'");

                            $aimLDMCodesDisplay = $scdb->get_results("SELECT  ldc.ldmCode, ilf.code, ilf.be_display 
                                                                    FROM aim_ldm_codes ldc
                                                                    INNER JOIN ilr_LearnDelFAMType_LDM ilf
                                                                    ON ldc.ldmCode = ilf.code
                                                                    WHERE ldc.aimID = '" . $aim->aimID . "'");

                            $currentAimType = $scdb->get_var("SELECT aimType FROM our_aims WHERE ID = '" . $aim->aimID . "'");






                        ?>
                            <div class="col-sm-4">
                                <form method="post">
                                    <div class="card">
                                        <div class="card-body">
                                            <h4 class="card-title section_title">Learning Aim <?php echo $i; ?></h4>
                                            <div class="row my-2">
                                                <div class="col-3"><strong>Aim Reference: </strong></div>
                                                <div class="col-9 d-flex justify-content-end"><?php echo $caim['aimRef']; ?></div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row my-2">
                                                <div class="col-3"><strong>Aim Name: </strong></div>
                                                <div class="col-9 d-flex justify-content-end"><?php echo $caim['aimName']; ?></div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row my-2">
                                                <div class="col-3"><strong>GLH: </strong></div>
                                                <div class="col-9 d-flex justify-content-end"><?php echo $caim['glh']; ?></div>
                                            </div>

                                            <!--aim dam codes -->
                                            <hr class="my-0">
                                            <div class="row my-2">
                                                <div class="col-12">
                                                    <strong>Aim DAM Codes</strong>
                                                </div>
                                            </div>

                                            <!-- display the dam codes -->
                                            <?php if (!empty($aimDAMCodesDisplay)): ?>
                                                <?php foreach ($aimDAMCodesDisplay as $damCode): ?>
                                                    <div class="row my-2">
                                                        <div class="col-12">
                                                            <?php echo htmlspecialchars($damCode->code . ' - ' . $damCode->be_display); ?>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <div class="row my-2">
                                                    <div class="col-12">
                                                        No Aim DAM Codes available.
                                                    </div>
                                                </div>
                                            <?php endif; ?>


                                            <!--aim ldm codes -->
                                            <hr class="my-0">
                                            <div class="row my-2">
                                                <div class="col-12">
                                                    <strong>Aim LDM Codes</strong>
                                                </div>
                                            </div>

                                            <!-- display the dam codes -->
                                            <?php if (!empty($aimLDMCodesDisplay)): ?>
                                                <?php foreach ($aimLDMCodesDisplay as $ldmCode): ?>
                                                    <div class="row my-2">
                                                        <div class="col-12">
                                                            <?php echo htmlspecialchars($ldmCode->code . ' - ' . $ldmCode->be_display); ?>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <div class="row my-2">
                                                    <div class="col-12">
                                                        No Aim LDM Codes available.
                                                    </div>
                                                </div>
                                            <?php endif; ?>


                                            <hr class="my-0">
                                            <!--start date input -->
                                            <div class="row my-2">
                                                <div class="col-3"><strong>Start Date: </strong></div>
                                                <div class="col-9 d-flex justify-content-end">
                                                    <input type="date" name="startDate" class="form-control" value="<?php echo ($aimInfo->startDate && $aimInfo->startDate > 0) ? date('Y-m-d', $aimInfo->startDate) : ''; ?>"
>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <!--end date input -->
                                            <div class="row my-2">
                                                <div class="col-3"><strong>End Date: </strong></div>
                                                <div class="col-9 d-flex justify-content-end">
                                                    <input type="date" name="endDate" class="form-control" value="<?php echo ($aimInfo->endDate && $aimInfo->endDate > 0) ? date('Y-m-d', $aimInfo->endDate) : ''; ?>"
>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="form-group row mt-2 mb-0">
                                                <div class="col-12">
                                                    <p><strong>Additional DAM Codes</strong></p>
                                                    <div class="form-group row">
                                                        <div class="col-sm-7">
                                                            <div id="dam_choices_<?php echo $aim->aimID; ?>">
                                                                <?php
                                                                $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_DAM ORDER BY code ASC");

                                                                $conditions =
                                                                    [
                                                                        'learnerID' => $cus['ID'],
                                                                        'aimID' => $aim->aimID
                                                                    ];
                                                                $damCodes = simpleResults('learner_aim_dam_codes', $conditions);

                                                                foreach ($damCodes as $key => $damCode) {
                                                                ?>
                                                                    <div class="dchoice">
                                                                        <div class="row align-items-center mb-2">
                                                                            <div class="col-sm-10">
                                                                                <select class="form-control" name="dam_<?php echo $aim->aimID; ?>[<?php echo $key + 1; ?>]">
                                                                                    <option value="" selected>--- please select ---</option>
                                                                                    <?php
                                                                                    foreach ($statuses as $stat) {
                                                                                    ?>
                                                                                        <option value="<?php echo $stat->code; ?>" <?php echo $stat->code == $damCode->damCode ? "selected" : null; ?>><?php echo $stat->code . ' - ' . $stat->be_display; ?></option>
                                                                                    <?php
                                                                                    }
                                                                                    ?>
                                                                                </select>
                                                                            </div>
                                                                            <?php
                                                                            if ($key != 0) {
                                                                            ?>
                                                                                <div class="col-sm-2 text-center">
                                                                                    <a href="#repeater_<?php echo $aim->aimID; ?>" id="dam_remove_<?php echo $aim->aimID; ?>"><i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a>
                                                                                </div>
                                                                            <?php
                                                                            }
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                <?php
                                                                }

                                                                if (count($damCodes) == 0) {
                                                                ?>
                                                                    <div class="row align-items-center mb-2">
                                                                        <div class="col-sm-10">
                                                                            <select class="form-control" name="dam_<?php echo $aim->aimID; ?>[0]">
                                                                                <option value="" selected>--- please select ---</option>
                                                                                <?php
                                                                                foreach ($statuses as $stat) {
                                                                                ?>
                                                                                    <option value="<?php echo $stat->code; ?>"><?php echo $stat->code . ' - ' . $stat->be_display; ?></option>
                                                                                <?php
                                                                                }
                                                                                ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                <?php
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-5 d-flex justify-content-end">
                                                            <a href="#dam_repeater_<?php echo $aim->aimID; ?>" style="height: fit-content;" id="dam_add_<?php echo $aim->aimID; ?>"><button type="button" class="btn btn-success btn-md waves-effect waves-light">Add Another DAM</button></a>
                                                        </div>
                                                    </div>
                                                    <script>
                                                        $("#dam_add_<?php echo $aim->aimID; ?>").click(function() {
                                                            var a = $("#dam_choices_<?php echo $aim->aimID; ?>").children().length;
                                                            if (a < 5) {
                                                                var html = '<div class="dchoice"><div class="row align-items-center mt-3"><div class="col-sm-10"><select class="form-control" name="dam_<?php echo $aim->aimID; ?>[' + a + ']"><option value="" selected>--- please select ---</option><?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_DAM ORDER BY code ASC");
                                                                                                                                                                                                                                                                                                        foreach ($statuses as $stat) { ?><option value="<?php echo $stat->code; ?>"><?php echo $stat->code . ' - ' . $stat->be_display; ?></option><?php } ?></select></div><div class="col-sm-2 text-center"><a href="#repeater_<?php echo $aim->aimID; ?>" id="dam_remove_<?php echo $aim->aimID; ?>"><i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a></div></div>';
                                                                $("#dam_choices_<?php echo $aim->aimID; ?>").append(html);
                                                            }
                                                        });

                                                        //REMOVE
                                                        $("#dam_choices_<?php echo $aim->aimID; ?>").on('click', '#dam_remove_<?php echo $aim->aimID; ?>', function() {
                                                            $(this).closest('.dchoice').remove();
                                                        });
                                                    </script>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="form-group row mt-2 mb-0">
                                                <div class="col-12">
                                                    <p><strong>Additional LDM Codes</strong></p>
                                                    <div class="form-group row">
                                                        <div class="col-sm-7">
                                                            <div id="ldm_choices_<?php echo $aim->aimID; ?>">
                                                                <?php
                                                                $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_LDM ORDER BY code ASC");

                                                                $conditions =
                                                                    [
                                                                        'learnerID' => $cus['ID'],
                                                                        'aimID' => $aim->aimID
                                                                    ];
                                                                $ldmCodes = simpleResults('learner_aim_ldm_codes', $conditions);

                                                                foreach ($ldmCodes as $key => $ldmCode) {
                                                                ?>
                                                                    <div class="dchoice">
                                                                        <div class="row align-items-center mb-2">
                                                                            <div class="col-sm-10">
                                                                                <select class="form-control" name="ldm_<?php echo $aim->aimID; ?>[<?php echo $key + 1; ?>]">
                                                                                    <option value="" selected>--- please select ---</option>
                                                                                    <?php
                                                                                    foreach ($statuses as $stat) {
                                                                                    ?>
                                                                                        <option value="<?php echo $stat->code; ?>" <?php echo $stat->code == $ldmCode->ldmCode ? "selected" : null; ?>><?php echo $stat->code . ' - ' . $stat->be_display; ?></option>
                                                                                    <?php
                                                                                    }
                                                                                    ?>
                                                                                </select>
                                                                            </div>
                                                                            <?php
                                                                            if ($key != 0) {
                                                                            ?>
                                                                                <div class="col-sm-2 text-center">
                                                                                    <a href="#repeater_<?php echo $aim->aimID; ?>" id="ldm_remove_<?php echo $aim->aimID; ?>"><i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a>
                                                                                </div>
                                                                            <?php
                                                                            }
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                <?php
                                                                }

                                                                if (count($ldmCodes) == 0) {
                                                                ?>
                                                                    <div class="row align-items-center mb-2">
                                                                        <div class="col-sm-10">
                                                                            <select class="form-control" name="ldm_<?php echo $aim->aimID; ?>[0]">
                                                                                <option value="" selected>--- please select ---</option>
                                                                                <?php
                                                                                foreach ($statuses as $stat) {
                                                                                ?>
                                                                                    <option value="<?php echo $stat->code; ?>"><?php echo $stat->code . ' - ' . $stat->be_display; ?></option>
                                                                                <?php
                                                                                }
                                                                                ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                <?php
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-5 d-flex justify-content-end">
                                                            <a href="#ldm_repeater_<?php echo $aim->aimID; ?>" style="height: fit-content;" id="ldm_add_<?php echo $aim->aimID; ?>"><button type="button" class="btn btn-success btn-md waves-effect waves-light">Add Another LDM</button></a>
                                                        </div>
                                                    </div>
                                                    <script>
                                                        $("#ldm_add_<?php echo $aim->aimID; ?>").click(function() {
                                                            var a = $("#ldm_choices_<?php echo $aim->aimID; ?>").children().length;
                                                            if (a < 5) {
                                                                var html = '<div class="dchoice"><div class="row align-items-center mt-3"><div class="col-sm-10"><select class="form-control" name="ldm_<?php echo $aim->aimID; ?>[' + a + ']"><option value="" selected>--- please select ---</option><?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_LDM ORDER BY code ASC");
                                                                                                                                                                                                                                                                                                        foreach ($statuses as $stat) { ?><option value="<?php echo $stat->code; ?>"><?php echo $stat->code . ' - ' . $stat->be_display; ?></option><?php } ?></select></div><div class="col-sm-2 text-center"><a href="#repeater_<?php echo $aim->aimID; ?>" id="ldm_remove_<?php echo $aim->aimID; ?>"><i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a></div></div>';
                                                                $("#ldm_choices_<?php echo $aim->aimID; ?>").append(html);
                                                            }
                                                        });

                                                        //REMOVE
                                                        $("#ldm_choices_<?php echo $aim->aimID; ?>").on('click', '#ldm_remove_<?php echo $aim->aimID; ?>', function() {
                                                            $(this).closest('.dchoice').remove();
                                                        });
                                                    </script>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="form-group row mt-2 mb-1">
                                                <div class="col-sm-12">

                                                    <label for="tel" class="control-label">Completion Status:</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                        <select class="form-control" name="completionStatus" id="cs_<?php echo $i; ?>">
                                                            <option value="" selected>--- please select ---</option>
                                                            <?php
                                                            $statuses = $scdb->get_results("SELECT * FROM ilr_CompStatus ORDER BY code ASC");
                                                            foreach ($statuses as $stat) {

                                                            ?>
                                                                <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == $aimRes['compStatus']) { ?>selected<?php } ?>><?php echo $stat->code . " - " . $stat->fe_display; ?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>

                                            </div>
                                            <input type="hidden" name="aimID" value="<?php echo $aim->aimID; ?>">
                                            <div id="comp_<?php echo $i; ?>" class="<?php if ($aimRes['compStatus'] != 2) { ?>hidden<?php } ?>">
                                                <div class="form-group row">
                                                    <div class="col-sm-6">
                                                        <label for="tel" class="control-label">Outcome:</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                            <select class="form-control" name="outcome">
                                                                <option value="" selected>--- please select ---</option>
                                                                <?php
                                                                $statuses = $scdb->get_results("SELECT * FROM ilr_Outcome ORDER BY code ASC");
                                                                foreach ($statuses as $stat) {
                                                                ?>
                                                                    <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == $aimRes['outcome']) { ?>selected<?php } ?>><?php echo $stat->be_display; ?></option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <label for="tel" class="control-label">Date Achieved:</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                            <input type="date" name="dateAcheived" value="<?php echo $aimRes['dateAcheived']; ?>" class="form-control">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="wd_<?php echo $i; ?>" class="<?php if ($aimRes['compStatus'] != 3) { ?>hidden<?php } ?>">
                                                <div class="form-group row">
                                                    <div class="col-sm-12">
                                                        <label for="tel" class="control-label">Withdrawal Reason:</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                            <select class="form-control" name="withdrawalReason">
                                                                <option value="" selected>--- please select ---</option>
                                                                <?php
                                                                $statuses = $scdb->get_results("SELECT * FROM ilr_WithdrawReason ORDER BY code ASC");
                                                                foreach ($statuses as $stat) {
                                                                ?>
                                                                    <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == $aimRes['withdrawalReason']) { ?>selected<?php } ?>><?php echo $stat->fe_display; ?></option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <div class="col-sm-6">
                                                        <label for="tel" class="control-label">Date Withdrawn:</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                            <input type="date" name="dateWithdrawn" value="<?php echo $aimRes['dateWithdrawn']; ?>" class="form-control">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="outcome_section_<?php echo $i; ?>" class="<?php if ($currentAimType != 1 || $aimRes['compStatus'] != 1) { ?>hidden<?php } ?>">
                                                <div class="form-group row">
                                                    <div class="col-sm-6">
                                                        <label for="tel" class="control-label">Outcome:</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text"><i class="fas fa-star"></i></span>
                                                            </div>
                                                            <select class="form-control" name="outcome">
                                                                <option value="" selected>--- please select ---</option>
                                                                <?php
                                                                $statuses = $scdb->get_results("SELECT * FROM ilr_Outcome ORDER BY code ASC");
                                                                foreach ($statuses as $stat) {
                                                                    // Only show option 8 if currentAimType == 1
                                                                    if ($currentAimType == 1 && $stat->code == 8) {
                                                                ?>
                                                                        <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == $aimRes['outcome']) { ?>selected<?php } ?>>
                                                                            <?php echo $stat->be_display; ?>
                                                                        </option>
                                                                <?php
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <script>
                                                $("#cs_<?php echo $i; ?>").change(function() {
                                                    var selectedStatus = $(this).val();

                                                    if (selectedStatus == 3) {
                                                        $("#wd_<?php echo $i; ?>").removeClass('hidden');
                                                    } else {
                                                        $("#wd_<?php echo $i; ?>").addClass('hidden');
                                                    }

                                                    if (selectedStatus == 2) {
                                                        $("#comp_<?php echo $i; ?>").removeClass('hidden');
                                                    } else {
                                                        $("#comp_<?php echo $i; ?>").addClass('hidden');
                                                    }

                                                    if (selectedStatus == 1 && "<?php echo $currentAimType; ?>" == 1) {
                                                        $("#outcome_section_<?php echo $i; ?>").removeClass('hidden');
                                                    } else {
                                                        $("#outcome_section_<?php echo $i; ?>").addClass('hidden');
                                                    }
                                                });
                                            </script>


                                            <input type="hidden" name="aimID" value="<?php echo $aim->aimID; ?>">
                                            <input type="hidden" name="cohortID" value="<?php echo $course['cohortID']; ?>">
                                            <button type="submit" name="updateAim" class="btn-md btn btn-success mt-2" value="<?php echo $aim->aimID; ?>">Update Aim NEW</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        <?php
                            $i++;
                        }
                        ?>
                    </div>
                </div>
            </div>
    <?php
        }
    }
} else {
    ?>
    <div class="row mt-4">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title">Courses</h4>
                    <p class="mt-3">This learner has yet be be assigned a training course. Add one now to proceed.</p>
                    <a href="learner-add-course.php">
                        <button type="button" class="btn btn-info waves-effect ml-3 mt-4">Choose Course</button>
                    </a>
                </div>
                <div class="col">&nbsp;</div>
            </div>
        </div>
    </div>
<?php
}
?>



<?php include "delete-modal.php" ?>

<?php areYouSureAboutThat("Are you sure you want to delete this learner from the Cohort"); ?>