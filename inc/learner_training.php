<?php
$courses = $scdb->get_results("SELECT * FROM learner_courses WHERE learnerID = '" . $cus['ID'] . "'", ARRAY_A);
$ccourses = $scdb->get_results("SELECT * FROM learner_commercial_courses WHERE learnerID = '" . $cus['ID'] . "'", ARRAY_A);
$chooseCourseDisplayed = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['sendAllExitReview'] == 'sendAllExitReview') {
    if (isset($_POST['selectedLearners']))
    {
        foreach ($_POST['selectedLearners'] as $learnerCourseID)
        {
            $lc = $scdb->get_row("SELECT * FROM learner_courses WHERE ID = '" . $learnerCourseID . "';");
            $ln = $scdb->get_row("SELECT * FROM leads WHERE ID = '" . $lc->learnerID . "';");

            if ($ln->status != 92 && $lc->lcStatus != 16)
            {
                $linkID = "";
                $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
                for ($i = 0; $i < 12; $i++)
                {
                    $linkID .= $chars[random_int(0, strlen($chars) - 1)];
                }
                $updated = $scdb->query("UPDATE learner_courses SET exitReviewLink = '" . $linkID . "', exitReviewExpiry = '" . strtotime("+1 week") . "' WHERE ID = '" . $lc->ID . "';");

                sendExitReviewEmail($lc->ID, $linkID);
            }
        }
    }
}

?>

<!-- <div class="row mt-4">
    <div class="col">
        <div class="card">
            <div class="card-body position-relative">
                <div id="notification-container" class="position-absolute" style="top: 10px; right: 10px; z-index: 1000;"></div>
                <h4 class="card-title section_title mb-4">Drop Off Details</h4>
                <div class="row">
                    <div class="col-12">
                        <?php
                            $picsDropOff = $scdb->get_row("SELECT * FROM pics_dropoff WHERE leadID = '" . $cus['ID'] . "'");
                            
                            if (!empty($picsDropOff->dropOffReason)) 
                            { 
                        ?>
                                <div class="mb-3">
                                    <p class="h5"><strong>Historic Pics Drop Off Reason:</strong> <?php echo  stripslashes($picsDropOff->dropOffReason) ?></p>
                                </div>
                        <?php 
                            } 
                        ?>

                        <div class="mb-3">
                            <label class="form-label"><strong>Drop-Off Reason:</strong></label>
                            <div class="input-group">
                                <select class="form-control" id="dropOffReasonNew" style="border-right: none;" <?php echo ($picsDropOff && $picsDropOff->dropOffReasonNew) ? '' : 'data-empty="true"'; ?>>
                                    <option value="">--- Please Select ---</option>
                                    <?php
                                        $reasons = 
                                        [
                                            'Unable to contact learner',
                                            'New employment',
                                            'New work commitments',
                                            'Existing work commitments',
                                            'Family commitments',
                                            'Ill-health or injury',
                                            'Personal commitments',
                                            'Other time commitments',
                                            'Course too easy',
                                            'Course too difficult',
                                            'Course not as expected',
                                            'Course not enjoyable',
                                            'Technical issues',
                                            'Not had enough support',
                                            'No longer wants IT career',
                                            'Unsuitable competency'
                                        ];

                                        foreach ($reasons as $reason) 
                                        {
                                            $selected = ($picsDropOff && $picsDropOff->dropOffReasonNew === $reason) ? 'selected' : '';
                                            echo "<option value=\"" . htmlspecialchars($reason) . "\" $selected>" . htmlspecialchars($reason) . "</option>";
                                        }
                                    ?>
                                </select>
                                <button class="btn btn-primary edit-btn" data-field="dropOffReasonNew" data-lead-id="<?php echo $cus['ID']; ?>" type="button" style="border-top-left-radius: 0; border-bottom-left-radius: 0;">Edit</button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>Further Info for Drop-Off:</strong></label>
                            <div class="input-group">
                                <textarea class="form-control" id="dropOffInfo" rows="3" readonly style="background-color: #fff; border-right: none;"><?php echo ($picsDropOff && $picsDropOff->dropOffInfo) ? stripslashes($picsDropOff->dropOffInfo) : ''; ?></textarea>
                                <button class="btn btn-primary edit-btn" data-field="dropOffInfo" data-lead-id="<?php echo $cus['ID']; ?>" type="button" style="border-top-left-radius: 0; border-bottom-left-radius: 0;">Edit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->


<style>
    /* Enhanced styling for the input groups */
    .input-group {
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .input-group .form-control {
        border: 1px solid #ced4da;
    }

    .input-group .form-control:focus {
        box-shadow: none;
        border-color: #80bdff;
    }

    .input-group .btn {
        border-left: none;
        padding-left: 1rem;
        padding-right: 1rem;
    }

    .input-group .btn:hover {
        background-color: #0056b3;
    }

    /* Notification styling */
    .notification {
        padding: 8px 15px;
        border-radius: 4px;
        font-size: 14px;
        opacity: 0;
        transform: translateY(-20px);
        transition: all 0.3s ease-in-out;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        margin-bottom: 10px;
        color: white;
    }

    .notification.success {
        background-color: rgba(47, 158, 68, 0.9);
    }

    .notification.error {
        background-color: rgba(220, 53, 69, 0.9);
    }

    .notification.show {
        opacity: 1;
        transform: translateY(0);
    }

    /* Label styling */
    .form-label {
        margin-bottom: 0.3rem;
        color: #495057;
    }
</style>

    <a href="learner-add-course.php">
        <button type="button" class="btn btn-info waves-effect mt-3" style="width:200px">Choose Course</button>
    </a>

<?php
if ($courses) 
{
    foreach ($courses as $course) 
    {
        $tc = $scdb->get_results("SELECT * FROM courses WHERE ID = '" . $course['courseID'] . "'");
        foreach ($tc as $c) 
        {
            $cohort = $scdb->get_row("SELECT cc.cohortNumber, cc.ID FROM learner_courses AS lc LEFT JOIN course_cohorts AS cc ON lc.courseID = cc.courseID AND lc.cohortID = cc.ID WHERE cc.ID = '" . $course['cohortID'] . "' AND lc.learnerID = '" . $cus['ID'] . "';");
?>
            <div class="row mt-4">
                <div class="col-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title"><?php echo $c->courseName; ?></h4>
                            <hr class="my-0">
                            <div class="row my-0 py-2">
                                <div class="col-4 d-flex align-items-center">
                                    <strong>Cohort:</strong>
                                </div>
                                <div class="col-8 d-flex justify-content-end">
                                    <a href="view-cohort.php?cid=<?php echo $cohort->ID; ?>"><?php echo $cohort->cohortNumber; ?></a>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row my-0 py-2">
                                <div class="col-4 d-flex align-items-center">
                                    <strong>Status:</strong>
                                </div>
                                <div class="col-8 d-flex justify-content-end">
                                    <select id="learnerCourseStatus_<?php echo $course['ID']; ?>" class="form-control">
                                        <?php
                                            $statuses = $scdb->get_results("SELECT * FROM learner_course_statuses WHERE active = '1' ORDER BY ordering ASC;");
                                            foreach ($statuses as $status)
                                            {
                                        ?>
                                                <option value="<?php echo $status->ID; ?>" <?php echo $status->ID == $course['lcStatus'] ? "selected" : null; ?>><?php echo $status->status; ?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <?php
                                if ($aul == 1 || $aul == 5)
                                {
                            ?>
                                    <hr class="mt-0 mb-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="remove-learner-from-cohort.php?cid=<?php echo $course['cohortID']; ?>&id=<?php echo $cus['ID']; ?>&learnerView=Yes" class="mt-2" title="Remove from cohort">
                                            <button type="button" class="btn btn-md btn-danger">Remove Learner From Cohort</button>
                                        </a>
                                        <form method="POST">
                                            <input type="hidden" name="selectedLearners[]" value="<?php echo $course['ID']; ?>">
                                            <button type="submit" name="sendAllExitReview" class="btn btn-md btn-info" value="sendAllExitReview">
                                                Request Exit Review
                                            </button>
                                        </form>
                                    </div>
                            <?php
                                }
                            ?>
                        </div>
                    </div>
                    <script>
                        $("#learnerCourseStatus_<?php echo $course['ID']; ?>").on("change", function ()
                        {
                            let statusID = $(this).val();
                            
                            $.ajax(
                            {
                                type: 'POST',
                                url: 'edit-learner-course-status.php',
                                data: 
                                {
                                    courseID: <?php echo $course['ID']; ?>,
                                    statusID: statusID
                                },
                                success: function(html) 
                                {
                                    console.log("successfully changed.");
                                },
                                error: function(html) 
                                {
                                    console.log("successfully changed.");
                                }
                            });
                        });
                    </script>
                </div>
                <div class="col-8">
                    <?php 
                        if ($c->deliveryType == 'Bootcamp') 
                        { 
                    ?>
                            <form method="post">
                                <div class="row mb-4">
                                    <div class="col-4">
                                        <select name="aimID" class="form-control" required>
                                            <option value="">Add Milestone</option>
                                            <?php
                                                $mss = $scdb->get_results("SELECT * FROM our_aims WHERE milestone = '1'");
                                                foreach ($mss as $ms) 
                                                { 
                                            ?>
                                                    <option value="<?php echo $ms->ID; ?>"><?php echo $ms->aimRef . ' - ' . $ms->aimName; ?></option>
                                            <?php 
                                                } 
                                            ?>
                                        </select>
                                    </div>
                                    <input type="hidden" name="courseID" value="<?php echo $course['courseID']; ?>">
                                    <input type="hidden" name="cohortID" value="<?php echo $course['cohortID']; ?>">
                                    <input type="hidden" name="learnerID" value="<?php echo $cus['ID']; ?>">
                                    <div class="col-1">
                                        <button type="submit" class="btn btn-success" name="add_milestone" value="add_milestone">Add Milestone</button>
                                    </div>
                                </div>
                            </form>
                    <?php 
                        } 
                    ?>
                    <div class="row mt-0">
                        <?php
                            $aims = $scdb->get_results("SELECT * FROM course_aims WHERE courseID = '" . $course['courseID'] . "'");
                            $i = 1;
                            foreach ($aims as $aim) 
                            {
                                $caim = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $aim->aimID . "'", ARRAY_A)[0];
                                $aimRes = $scdb->get_results("SELECT * FROM cohort_aims_results WHERE learnerID = '" . $cus['ID'] . "' AND cohortID = '" . $course['cohortID'] . "' AND aimID = '" . $aim->aimID . "'", ARRAY_A)[0];
                                $ad = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $course['cohortID'] . "' AND aimID = '" . $aim->aimID . "'", ARRAY_A)[0];
                                $aimInfo = $scdb->get_row("SELECT * FROM cohort_aims_results WHERE cohortID = '" . $course['cohortID'] . "' AND aimID = '" . $aim->aimID . "' AND learnerID = '" . $cus['ID'] . "'");
                                $aimDAMCodesDisplay = $scdb->get_results("SELECT adc.damCode, ilf.code, ilf.be_display 
                                    FROM aim_dam_codes adc
                                    INNER JOIN ilr_LearnDelFAMType_DAM ilf
                                    ON adc.damCode = ilf.code
                                    WHERE adc.aimID = '" . $aim->aimID . "'
                                ;");

                                $aimLDMCodesDisplay = $scdb->get_results("SELECT  ldc.ldmCode, ilf.code, ilf.be_display 
                                    FROM aim_ldm_codes ldc
                                    INNER JOIN ilr_LearnDelFAMType_LDM ilf
                                    ON ldc.ldmCode = ilf.code
                                    WHERE ldc.aimID = '" . $aim->aimID . "'
                                ;");

                                $currentAimType = $scdb->get_var("SELECT aimType FROM our_aims WHERE ID = '" . $aim->aimID . "'");
                                $setAimFamTypes = $scdb->get_results("
                                    SELECT * 
                                    FROM learner_learningDeliveryFAM 
                                    WHERE aimID = '" . $aim->aimID . "' 
                                    AND (learnerID IS NULL OR learnerID = '0') 
                                    AND famLOC = '1'
                                ;");

                                $varcharFamTypes = array('DAM', 'LDM');
                                //fam groups js will be used in the js to grey out any values that are pre existing on this aim
                                $famGroups = array();
                                foreach ($setAimFamTypes as $aimfam)
                                {
                                    $famType = $aimfam->famType;
                                    $famCode = $aimfam->famCode;

                                    if (in_array($famType, $varcharFamTypes)) 
                                    {
                                        $famCode = str_pad($famCode, 3, '0', STR_PAD_LEFT);
                                    } 
                                    else 
                                    {
                                        $famCode = intval($famCode);
                                    }

                                    if (!isset($famGroups[$famType])) 
                                    {
                                        $famGroups[$famType] = array();
                                    }

                                    $famGroups[$famType][] = $famCode;
                                }

                            //fetch existing FAM data
                                $existingFams = $scdb->get_results("
                                    SELECT * 
                                    FROM learner_learningDeliveryFAM 
                                    WHERE aimID = '" . $aim->aimID . "' 
                                    AND learnerID = '" . $cus['ID'] . "'
                                    AND famLOC = '2'
                                ;");

                            $existingFamGroups = array();

                            foreach ($existingFams as $fam) 
                            {
                                $famType = $fam->famType;
                                $famCode = $fam->famCode;

                                if (in_array($famType, $varcharFamTypes)) 
                                {
                                    $famCode = str_pad($famCode, 3, '0', STR_PAD_LEFT);
                                } 
                                else 
                                {
                                    $famCode = intval($famCode);
                                }

                                if (!isset($existingFamGroups[$famType])) 
                                {
                                    $existingFamGroups[$famType] = array();
                                }

                                $existingFamGroups[$famType][] = $famCode;
                            }

                            //change how we encode and output the JSON
                            $famTypesJSON = htmlspecialchars(json_encode($famGroups), ENT_QUOTES, 'UTF-8');
                            $existingFamDataJson = htmlspecialchars(json_encode($existingFamGroups), ENT_QUOTES, 'UTF-8');
                        ?>
                            <div class="col-6">
                                <form method="post" class="aim-form" data-aimid="<?php echo $aim->aimID; ?>" data-existing-fam-data="<?php echo $existingFamDataJson; ?>" data-fam-types='<?php echo $famTypesJSON; ?>'>
                                    <div class="card">
                                        <div class="card-body">
                                            <h4 class="card-title section_title">Learning Aim <?php echo $i; ?></h4>
                                            <?php
                                                $ilrCheck = $scdb->get_var("SELECT COUNT(*) FROM on_ilr_aims WHERE LearnAimRef = '" . $caim['aimRef'] . "' AND learnerID = '" . $cus['ID'] . "' AND active = '1'");
                                                if (!$ilrCheck) 
                                                { 
                                            ?>
                                                    <div class="row my-2">
                                                        <div class="col-12">
                                                            <div class="d-flex align-items-center" style="background:#af2b2b;padding: 10px 20px;color: white;font-size: 1.3em;">
                                                                <div class="col-10">
                                                                    THIS AIM IS NOT ON THE ILR
                                                                </div>
                                                                <?php
                                                                    if ($aul == 1 || $aul == 13)
                                                                    {
                                                                ?>
                                                                        <div class="col-2 text-right">
                                                                            <input type="checkbox" class="jp-tick mt-2" name="onILR" value="1">
                                                                        </div>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                            <?php 
                                                } 
                                                else 
                                                { 
                                            ?>
                                                    <div class="row my-2">
                                                        <div class="col-12">
                                                            <div class="d-flex align-items-center" style="background:#2baf2b;padding: 10px 20px;color: white;font-size: 1.3em;">
                                                                <div class="col-10">
                                                                    THIS AIM IS ON THE ILR
                                                                </div>
                                                                <?php
                                                                    if ($aul == 1 || $aul == 13)
                                                                    {
                                                                ?>
                                                                        <div class="col-2 text-right">
                                                                            <input type="checkbox" class="jp-tick mt-2" name="onILR" value="1" checked>
                                                                        </div>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                            <?php 
                                                } 
                                            ?>
                                            <div class="aim-deets">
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
                                                <hr class="my-0">
                                                <div class="row my-2">
                                                    <div class="col-3"><strong>Aim Type: </strong></div>
                                                    <?php $aimType = $scdb->get_var("SELECT be_display FROM ilr_AimType WHERE code = '" . $caim['aimType'] . "'"); ?>
                                                    <div class="col-9 d-flex justify-content-end"><?php echo $aimType; ?></div>
                                                </div>
                                                <hr class="my-0">
                                                <div class="row my-2">
                                                    <div class="col-3"><strong>Prog Type: </strong></div>
                                                    <?php $progType = $scdb->get_var("SELECT be_display FROM ilr_ProgType WHERE code = '" . $caim['progType'] . "'"); ?>
                                                    <div class="col-9 d-flex justify-content-end"><?php echo $progType; ?></div>
                                                </div>
                                                <hr class="my-0">
                                                <div class="row my-2">
                                                    <div class="col-3"><strong>Fund Model: </strong></div>
                                                    <?php $fundModel = $scdb->get_var("SELECT be_display FROM ilr_FundModel WHERE code = '" . $caim['fundModel'] . "'"); ?>
                                                    <div class="col-9 d-flex justify-content-end"><?php echo $fundModel; ?></div>
                                                </div>
                                                <hr class="my-0">
                                                <div class="row my-2">
                                                    <div class="col-3"><strong>SOF: </strong></div>
                                                    <?php
                                                        $lc = $scdb->get_var("SELECT cohortID FROM learner_courses WHERE courseID = '" . $course['courseID'] . "' AND learnerID = '" . $cus['ID'] . "'");
                                                        $sofID = $scdb->get_var("SELECT sof FROM course_cohorts WHERE ID = '" . $lc . "'");
                                                        $sofCode = $scdb->get_var("SELECT sofCode FROM funders WHERE ID = '" . $sofID . "'");
                                                        $sof = $scdb->get_var("SELECT be_display FROM ilr_LearnDelFAMType_SOF WHERE code = '" . $sofCode . "'");
                                                    ?>
                                                    <div class="col-9 d-flex justify-content-end"><?php echo $sof; ?></div>
                                                </div>
												<?php if($sofCode == 116){
												$check = $scdb->get_var("SELECT COUNT(ID) FROM cohort_aims_results WHERE learnerID = '".$cus['ID']."' AND aimID = '101' AND cohortID = '".$lc."'");
												if(!$check){?>
												
												<hr class="my-0">
                                                <div class="row my-2">
                                                    <div class="col-3"><strong>Progression: </strong></div>
                                                    <div class="col-9 d-flex justify-content-end"><a href="add-gla-progression.php?learnerID=<?php echo $cus['ID'];?>&cohortID=<?php echo $lc;?>"><button type="button" class="btn btn-info btn-sm">Add GLA Progression Record</button></a></div>
                                                </div>
												
												<?php }} ?>
                                            </div>

                                            <hr class="my-0">
                                            <!--start date input -->
                                            <div class="aim-deets">
                                                <div class="row my-2 align-items-center">
                                                    <div class="col-3"><strong>Start Date: </strong></div>
                                                    <div class="col-9 d-flex justify-content-end">
                                                        <?php
                                                            if ($ilrCheck && $aul != 1)
                                                            {
                                                        ?>
                                                                <input type="date" name="startDate" class="form-control" value="<?php echo date('Y-m-d', $aimInfo->startDate); ?>" disabled>
                                                        <?php
                                                            }
                                                            else if ($ilrCheck && $aul == 1)
                                                            {
                                                        ?>
                                                                <input type="date" name="startDate" class="form-control" value="<?php echo date('Y-m-d', $aimInfo->startDate); ?>">
                                                        <?php 
                                                            }
                                                            else
                                                            {
                                                        ?>
                                                                <input type="date" name="startDate" class="form-control" value="<?php echo date('Y-m-d', $aimInfo->startDate); ?>">
                                                        <?php
                                                            }
                                                        ?>
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                                <!--end date input -->
                                                <div class="row my-2 align-items-center">
                                                    <div class="col-3"><strong>End Date: </strong></div>
                                                    <div class="col-9 d-flex justify-content-end">
                                                        <?php
                                                            if ($ilrCheck && $aul != 1)
                                                            {
                                                        ?>
                                                                <input type="date" name="endDate" class="form-control" value="<?php echo date('Y-m-d', $aimInfo->endDate); ?>" disabled>
                                                        <?php
                                                            }
                                                            else if ($ilrCheck && $aul == 1)
                                                            {
                                                        ?>
                                                                <input type="date" name="endDate" class="form-control" value="<?php echo date('Y-m-d', $aimInfo->endDate); ?>">
                                                        <?php 
                                                            }
                                                            else
                                                            {
                                                        ?>
                                                                <input type="date" name="endDate" class="form-control" value="<?php echo date('Y-m-d', $aimInfo->endDate); ?>">
                                                        <?php
                                                            }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                                if (!empty($setAimFamTypes)) 
                                                {
                                                    echo '<hr class="my-0">';
                                                    echo '<div class="aim-deets">';

                                                    //collapsible header
                                                    echo '<div class="form-group row mt-2 mb-1">';
                                                    echo '<div class="col-sm-12">';
                                                    echo '<div class="card border-0 shadow-sm">';
                                                    echo '<div class="card-header bg-white" style="cursor: pointer;" data-toggle="collapse" data-target="#famTypesContent_' . $aim->aimID . '">';
                                                    echo '<h5 class="mb-0 d-flex justify-content-between align-items-center">';
                                                    echo '<span style="color: #2c3e50;">Aim FAM Types</span>';
                                                    echo '<i class="fas fa-chevron-down text-muted"></i>';
                                                    echo '</h5>';
                                                    echo '</div>';

                                                    //collapsible content
                                                    echo '<div id="famTypesContent_' . $aim->aimID . '" class="collapse">';
                                                    echo '<div class="card-body p-0">';

                                                    foreach ($famGroups as $famType => $famCodes) 
                                                    {
                                                        echo "<div class='border-bottom'>";
                                                        echo "<div class='p-3' style='background-color: #f8f9fa;'>";
                                                        echo "<h6 class='mb-0 font-weight-bold' style='color: #2c3e50;'>FAM Type: $famType</h6>";
                                                        echo "</div>";
                                                        echo "<div class='p-3'>";
                                                        echo "<ul class='list-unstyled mb-0'>";

                                                        $tableName = "ilr_LearnDelFAMType_" . $scdb->escape($famType);
                                                        $tableExists = $scdb->get_var("SHOW TABLES LIKE '$tableName'");

                                                        if ($tableExists) 
                                                        {
                                                            $isVarcharType = in_array($famType, $varcharFamTypes);

                                                            $escapedFamCodes = array();
                                                            foreach ($famCodes as $code) 
                                                            {
                                                                if ($isVarcharType) {
                                                                    $escapedFamCodes[] = "'" . $scdb->escape($code) . "'";
                                                                } 
                                                                else 
                                                                {
                                                                    $escapedFamCodes[] = intval($code);
                                                                }
                                                            }

                                                            $codesList = implode(',', $escapedFamCodes);
                                                            $query = "SELECT code, be_display FROM $tableName WHERE code IN ($codesList)";
                                                            $famDisplays = $scdb->get_results($query);

                                                            foreach ($famCodes as $famCode) 
                                                            {
                                                                $displayCode = $famCode;
                                                                $be_display = 'Unknown Code';

                                                                foreach ($famDisplays as $display) 
                                                                {
                                                                    $dbCode = $isVarcharType ? $display->code : intval($display->code);
                                                                    $compareCode = $isVarcharType ? $famCode : intval($famCode);

                                                                    if ($dbCode == $compareCode) 
                                                                    {
                                                                        $be_display = $display->be_display;
                                                                        break;
                                                                    }
                                                                }

                                                                // Styled list items
                                                                echo "<li class='py-2'>";
                                                                echo "<div class='d-flex align-items-start'>";
                                                                echo "<span class='badge badge-light mr-2 pt-1' style='min-width: 40px; background-color: #e9ecef;'>{$displayCode}</span>";
                                                                echo "<span>{$be_display}</span>";
                                                                echo "</div>";
                                                                echo "</li>";
                                                            }
                                                        } 
                                                        else 
                                                        {
                                                            echo "<li class='py-2 text-muted'>Table for FAM Type $famType does not exist.</li>";
                                                        }

                                                        echo "</ul>";
                                                        echo "</div>"; //end of content padding
                                                        echo "</div>"; //end of FAM Type section
                                                    }

                                                    echo '</div>'; //card-body
                                                    echo '</div>'; //collapse
                                                    echo '</div>'; //card
                                                    echo '</div></div></div>';
                                                }
                                            ?>

                                            <style>
                                                .aim-deets .card {
                                                    border-radius: 0.5rem;
                                                    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
                                                }

                                                .aim-deets .card-header {
                                                    border-bottom: 1px solid rgba(0, 0, 0, 0.1);
                                                    transition: background-color 0.2s ease;
                                                }

                                                .aim-deets .card-header:hover {
                                                    background-color: #f8f9fa !important;
                                                }

                                                .aim-deets .fam-type-section {
                                                    transition: all 0.2s ease;
                                                }

                                                .aim-deets .fam-type-section:hover {
                                                    background-color: #f8f9fa;
                                                }

                                                .aim-deets .fam-item {
                                                    transition: all 0.2s ease;
                                                    margin: 4px 0;
                                                }

                                                .aim-deets .fam-item:hover {
                                                    background-color: #f8f9fa;
                                                    transform: translateX(5px);
                                                }

                                                .aim-deets .badge {
                                                    font-family: monospace;
                                                    font-size: 0.9rem;
                                                    transition: all 0.2s ease;
                                                }

                                                .aim-deets .badge {
                                                    background-color: #211047;
                                                    color: white;
                                                }

                                                .aim-deets .fam-item:hover .badge {
                                                    transform: scale(1.05);
                                                }

                                                .aim-deets .fam-description {
                                                    color: #2c3e50;
                                                    font-size: 0.95rem;
                                                }

                                                .aim-deets .text-primary {
                                                    color: #1a73e8 !important;
                                                }

                                                .aim-deets .badge-primary {
                                                    background-color: #1a73e8;
                                                }
                                            </style>

                                            <!-- Add this JavaScript -->
                                            <script>
                                                $(document).ready(function() 
                                                {
                                                    // Handle collapse toggle for specific aim ID
                                                    $('[data-target="#famTypesContent_<?php echo $aim->aimID; ?>"]').on('click', function() 
                                                    {
                                                        $(this).find('i.fas').toggleClass('fa-chevron-down fa-chevron-up');
                                                    });
                                                });
                                            </script>

                                            <hr class="my-0">
                                            <div class="aim-deets">
                                                <div id="fam-sections-container-<?php echo $aim->aimID; ?>">
                                                    <div class="fam-section mb-3 position-relative" id="fam-section-<?php echo $aim->aimID; ?>-1">
                                                        <div class="form-group">
                                                            <label class="control-label">FAM Type</label>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><i class="fas fa-graduation-cap"></i></span>
                                                                </div>
                                                                <select name="famType[]" class="form-control fam-type-select">
                                                                    <option value="" selected>--- Please Select ---</option>
                                                                    <?php
                                                                        $famTypes = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType WHERE code != 'SOF';");
                                                                        foreach ($famTypes as $famType) 
                                                                        {
                                                                    ?>
                                                                            <option value="<?php echo $famType->code; ?>"
                                                                                data-fe-display="<?php echo $famType->fe_display; ?>">
                                                                                <?php echo $famType->be_display; ?>
                                                                            </option>
                                                                    <?php 
                                                                        } 
                                                                    ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="text-right mb-3">
                                                    <button type="button" id="add-fam-section-<?php echo $aim->aimID; ?>" class="btn" style="background-color: #211047; color: white">
                                                        <i class="fas fa-plus"></i> Add Another FAM Type
                                                    </button>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="aim-deets">
                                                <div class="form-group row mt-2 mb-1">
                                                    <div class="col-sm-12">
                                                        <label for="tel" class="control-label">Completion Status:</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                            <select class="form-control" name="completionStatus" id="cs_<?php echo $i; ?>">
                                                                <option value="" selected>--- please select ---</option>
                                                                <?php
                                                                    $statuses = $scdb->get_results("SELECT * FROM ilr_CompStatus ORDER BY code ASC");
                                                                    foreach ($statuses as $stat) 
                                                                    {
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
                                                <div id="comp_<?php echo $i; ?>" class="<?php if ($aimRes['compStatus'] != 2 && $aimRes['compStatus'] != 6 && $aimRes['compStatus'] != 1) { ?>hidden<?php } ?>">
                                                    <div class="form-group row">
                                                        <div class="col-sm-6">
                                                            <label for="tel" class="control-label">Outcome:</label>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                                <select class="form-control" name="outcome">
                                                                    <option value="" selected>--- please select ---</option>
                                                                    <?php
                                                                        $statuses = $scdb->get_results("SELECT * FROM ilr_Outcome ORDER BY code ASC");
                                                                        foreach ($statuses as $stat) 
                                                                        {
                                                                    ?>
                                                                            <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == $aimRes['outcome']) { ?>selected<?php } ?>><?php echo $stat->be_display; ?></option>
                                                                    <?php
                                                                        }
                                                                    ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label for="tel" class="control-label">Learn Act End Date:</label>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                                <input type="date" name="dateAcheived" value="<?php echo $aimRes['dateAcheived']; ?>" class="form-control">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php 
                                                        if ($caim['aimType'] == 1 || $caim['aimType'] == 3) 
                                                        { 
                                                    ?>
                                                            <div class="form-group row">
                                                                <?php if($caim['aimType'] == 1){?>
                                                                <div class="col-sm-6">
                                                                    <label for="tel" class="control-label">Ach Date:</label>
                                                                    <div class="input-group">
                                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                                        <input type="date" name="AchDate" value="<?php echo $aimRes['AchDate']; ?>" class="form-control">
                                                                    </div>
                                                                </div>
                                                                <?php } ?>
                                                                <div class="col-sm-6">
                                                                    <label for="tel" class="control-label">Aim Provider Monitoring:</label>
                                                                    <hr class="my-0">
                                                                    <div class="row my-2">
                                                                        <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                            <strong>A</strong>
                                                                        </div>
                                                                        <div class="col-sm-10">
                                                                            <input type="text" class="form-control" name="apmA" placeholder="Value..." value="<?php echo $aimRes['apmA']; ?>">
                                                                        </div>
                                                                    </div>
                                                                    <hr class="my-0">
                                                                    <div class="row my-2">
                                                                        <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                            <strong>B</strong>
                                                                        </div>
                                                                        <div class="col-sm-10">
                                                                            <input type="text" class="form-control" name="apmB" placeholder="Value..." value="<?php echo $aimRes['apmB']; ?>">
                                                                        </div>
                                                                    </div>
                                                                    <hr class="my-0">
                                                                    <div class="row my-2">
                                                                        <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                            <strong>C</strong>
                                                                        </div>
                                                                        <div class="col-sm-10">
                                                                            <input type="text" class="form-control" name="apmC" placeholder="Value..." value="<?php echo $aimRes['apmC']; ?>">
                                                                        </div>
                                                                    </div>
                                                                    <hr class="my-0">
                                                                    <div class="row my-2">
                                                                        <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                            <strong>D</strong>
                                                                        </div>
                                                                        <div class="col-sm-10">
                                                                            <input type="text" class="form-control" name="apmD" placeholder="Value..." value="<?php echo $aimRes['apmD']; ?>">
                                                                        </div>
                                                                    </div>
                                                                    <hr class="my-2">
                                                                </div>
                                                            </div>
                                                    <?php 
                                                        } 
                                                    ?>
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
                                                                        foreach ($statuses as $stat) 
                                                                        {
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
                                                            <label for="tel" class="control-label">Last Day of Learning:</label>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                                <input type="date" name="dateWithdrawn" value="<?php echo $aimRes['dateWithdrawn']; ?>" class="form-control">
                                                            </div>
                                                        </div>
														<div class="col-sm-6">
                                                            <label for="tel" class="control-label">Aim Provider Monitoring:</label>
                                                            <hr class="my-0">
                                                            <div class="row my-2">
                                                                <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                    <strong>A</strong>
                                                                </div>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" name="apmA" placeholder="Value..." value="<?php echo $aimRes['apmA']; ?>">
                                                                </div>
                                                            </div>
                                                            <hr class="my-0">
                                                            <div class="row my-2">
                                                                <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                    <strong>B</strong>
                                                                </div>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" name="apmB" placeholder="Value..." value="<?php echo $aimRes['apmB']; ?>">
                                                                </div>
                                                            </div>
                                                            <hr class="my-0">
                                                            <div class="row my-2">
                                                                <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                    <strong>C</strong>
                                                                </div>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" name="apmC" placeholder="Value..." value="<?php echo $aimRes['apmC']; ?>">
                                                                </div>
                                                            </div>
                                                            <hr class="my-0">
                                                            <div class="row my-2">
                                                                <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                    <strong>D</strong>
                                                                </div>
                                                                <div class="col-sm-10">
                                                                    <input type="text" class="form-control" name="apmD" placeholder="Value..." value="<?php echo $aimRes['apmD']; ?>">
                                                                </div>
                                                            </div>
                                                            <hr class="my-2">
                                                        </div>
                                                    </div>
                                                </div>

                                                <script>
                                                    $("#cs_<?php echo $i; ?>").change(function() 
                                                    {
                                                        var selectedStatus = $(this).val();

                                                        if (selectedStatus == 3) {
                                                            $("#wd_<?php echo $i; ?>").removeClass('hidden');
                                                        } else {
                                                            $("#wd_<?php echo $i; ?>").addClass('hidden');
                                                        }

                                                        if (selectedStatus == 2 || selectedStatus == 1 || selectedStatus == 6) {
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
                                            </div>
                                            <input type="hidden" name="aimID" value="<?php echo $aim->aimID; ?>">
                                            <input type="hidden" name="updateAim" value="<?php echo $aim->aimID; ?>">
                                            <input type="hidden" name="cohortID" value="<?php echo $course['cohortID']; ?>">
                                            <input type="hidden" name="courseID" value="<?php echo $course['courseID']; ?>">
                                            <input type="hidden" name="learnerID" value="<?php echo $cus['ID']; ?>">
                                            <button type="submit" name="updateAim" value="<?php echo $aim->aimID; ?>" class="btn-md btn btn-success mt-2">Update All Aims</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        <?php
                            $i++;
                        }
						$check = $scdb->get_var("SELECT COUNT(ID) FROM cohort_aims_results WHERE learnerID = '".$cus['ID']."' AND aimID = '101' AND cohortID = '".$lc."'");
						if($check)
						{
                                $caim = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '101'", ARRAY_A)[0];
                                $aimRes = $scdb->get_results("SELECT * FROM cohort_aims_results WHERE learnerID = '" . $cus['ID'] . "' AND cohortID = '" . $course['cohortID'] . "' AND aimID = '101'", ARRAY_A)[0];
                                $ad = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $course['cohortID'] . "' AND aimID = '101'", ARRAY_A)[0];
                                $aimInfo = $scdb->get_row("SELECT * FROM cohort_aims_results WHERE cohortID = '" . $course['cohortID'] . "' AND aimID = '101' AND learnerID = '" . $cus['ID'] . "'");
                               
                        ?>
                            <div class="col-6">
                                <form method="post" class="aim-form" data-aimid="<?php echo $aim->aimID; ?>" data-existing-fam-data="<?php echo $existingFamDataJson; ?>" data-fam-types='<?php echo $famTypesJSON; ?>'>
                                    <div class="card">
                                        <div class="card-body">
                                            <h4 class="card-title section_title">Learning Aim <?php echo $i; ?></h4>
                                            <?php
                                                $ilrCheck = $scdb->get_var("SELECT COUNT(*) FROM on_ilr_aims WHERE LearnAimRef = '" . $caim['aimRef'] . "' AND learnerID = '" . $cus['ID'] . "' AND active = '1'");
                                                if (!$ilrCheck) 
                                                { 
                                            ?>
                                                    <div class="row my-2">
                                                        <div class="col-12">
                                                            <div class="d-flex align-items-center" style="background:#af2b2b;padding: 10px 20px;color: white;font-size: 1.3em;">
                                                                <div class="col-10">
                                                                    THIS AIM IS NOT ON THE ILR
                                                                </div>
                                                                <?php
                                                                    if ($aul == 1 || $aul == 13)
                                                                    {
                                                                ?>
                                                                        <div class="col-2 text-right">
                                                                            <input type="checkbox" class="jp-tick mt-2" name="onILR" value="1">
                                                                        </div>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                            <?php 
                                                } 
                                                else 
                                                { 
                                            ?>
                                                    <div class="row my-2">
                                                        <div class="col-12">
                                                            <div class="d-flex align-items-center" style="background:#2baf2b;padding: 10px 20px;color: white;font-size: 1.3em;">
                                                                <div class="col-10">
                                                                    THIS AIM IS ON THE ILR
                                                                </div>
                                                                <?php
                                                                    if ($aul == 1 || $aul == 13)
                                                                    {
                                                                ?>
                                                                        <div class="col-2 text-right">
                                                                            <input type="checkbox" class="jp-tick mt-2" name="onILR" value="1" checked>
                                                                        </div>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                            <?php 
                                                } 
                                            ?>
                                            <div class="aim-deets">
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
                                                <hr class="my-0">
                                                <div class="row my-2">
                                                    <div class="col-3"><strong>Aim Type: </strong></div>
                                                    <?php $aimType = $scdb->get_var("SELECT be_display FROM ilr_AimType WHERE code = '" . $caim['aimType'] . "'"); ?>
                                                    <div class="col-9 d-flex justify-content-end"><?php echo $aimType; ?></div>
                                                </div>
                                                <hr class="my-0">
                                                <div class="row my-2">
                                                    <div class="col-3"><strong>Prog Type: </strong></div>
                                                    <?php $progType = $scdb->get_var("SELECT be_display FROM ilr_ProgType WHERE code = '" . $caim['progType'] . "'"); ?>
                                                    <div class="col-9 d-flex justify-content-end"><?php echo $progType; ?></div>
                                                </div>
                                                <hr class="my-0">
                                                <div class="row my-2">
                                                    <div class="col-3"><strong>Fund Model: </strong></div>
                                                    <?php $fundModel = $scdb->get_var("SELECT be_display FROM ilr_FundModel WHERE code = '" . $caim['fundModel'] . "'"); ?>
                                                    <div class="col-9 d-flex justify-content-end"><?php echo $fundModel; ?></div>
                                                </div>
                                                <hr class="my-0">
                                                <div class="row my-2">
                                                    <div class="col-3"><strong>SOF: </strong></div>
                                                    <?php
                                                        $lc = $scdb->get_var("SELECT cohortID FROM learner_courses WHERE courseID = '" . $course['courseID'] . "' AND learnerID = '" . $cus['ID'] . "'");
                                                        $sofID = $scdb->get_var("SELECT sof FROM course_cohorts WHERE ID = '" . $lc . "'");
                                                        $sofCode = $scdb->get_var("SELECT sofCode FROM funders WHERE ID = '" . $sofID . "'");
                                                        $sof = $scdb->get_var("SELECT be_display FROM ilr_LearnDelFAMType_SOF WHERE code = '" . $sofCode . "'");
                                                    ?>
                                                    <div class="col-9 d-flex justify-content-end"><?php echo $sof; ?></div>
                                                </div>

                                            </div>

                                            <hr class="my-0">
                                            <!--start date input -->
                                            <div class="aim-deets">
                                                <div class="row my-2 align-items-center">
                                                    <div class="col-3"><strong>Start Date: </strong></div>
                                                    <div class="col-9 d-flex justify-content-end">
                                                        <?php
                                                            if ($ilrCheck && $aul != 1)
                                                            {
                                                        ?>
                                                                <input type="date" name="startDate" class="form-control" value="<?php echo date('Y-m-d', $aimInfo->startDate); ?>" disabled>
                                                        <?php
                                                            }
                                                            else if ($ilrCheck && $aul == 1)
                                                            {
                                                        ?>
                                                                <input type="date" name="startDate" class="form-control" value="<?php echo date('Y-m-d', $aimInfo->startDate); ?>">
                                                        <?php 
                                                            }
                                                            else
                                                            {
                                                        ?>
                                                                <input type="date" name="startDate" class="form-control" value="<?php echo date('Y-m-d', $aimInfo->startDate); ?>">
                                                        <?php
                                                            }
                                                        ?>
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                                <!--end date input -->
                                                <div class="row my-2 align-items-center">
                                                    <div class="col-3"><strong>End Date: </strong></div>
                                                    <div class="col-9 d-flex justify-content-end">
                                                        <?php
                                                            if ($ilrCheck && $aul != 1)
                                                            {
                                                        ?>
                                                                <input type="date" name="endDate" class="form-control" value="<?php echo date('Y-m-d', $aimInfo->endDate); ?>" disabled>
                                                        <?php
                                                            }
                                                            else if ($ilrCheck && $aul == 1)
                                                            {
                                                        ?>
                                                                <input type="date" name="endDate" class="form-control" value="<?php echo date('Y-m-d', $aimInfo->endDate); ?>">
                                                        <?php 
                                                            }
                                                            else
                                                            {
                                                        ?>
                                                                <input type="date" name="endDate" class="form-control" value="<?php echo date('Y-m-d', $aimInfo->endDate); ?>">
                                                        <?php
                                                            }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <hr class="my-0">
                                            <div class="aim-deets">
                                                <div class="form-group row mt-2 mb-1">
                                                    <div class="col-sm-12">
                                                        <label for="tel" class="control-label">Completion Status:</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                            <select class="form-control" name="completionStatus" id="cs_<?php echo $i; ?>">
                                                                <option value="" selected>--- please select ---</option>
                                                                <?php
                                                                    $statuses = $scdb->get_results("SELECT * FROM ilr_CompStatus ORDER BY code ASC");
                                                                    foreach ($statuses as $stat) 
                                                                    {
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
                                                <div id="comp_<?php echo $i; ?>" class="<?php if ($aimRes['compStatus'] != 2 && $aimRes['compStatus'] != 6 && $aimRes['compStatus'] != 1) { ?>hidden<?php } ?>">
                                                    <div class="form-group row">
                                                        <div class="col-sm-6">
                                                            <label for="tel" class="control-label">Outcome:</label>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                                <select class="form-control" name="outcome">
                                                                    <option value="" selected>--- please select ---</option>
                                                                    <?php
                                                                        $statuses = $scdb->get_results("SELECT * FROM ilr_Outcome ORDER BY code ASC");
                                                                        foreach ($statuses as $stat) 
                                                                        {
                                                                    ?>
                                                                            <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == $aimRes['outcome']) { ?>selected<?php } ?>><?php echo $stat->be_display; ?></option>
                                                                    <?php
                                                                        }
                                                                    ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label for="tel" class="control-label">Learn Act End Date:</label>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                                <input type="date" name="dateAcheived" value="<?php echo $aimRes['dateAcheived']; ?>" class="form-control">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php 
                                                        if ($caim['aimType'] == 1 || $caim['aimType'] == 3) 
                                                        { 
                                                    ?>
                                                            <div class="form-group row">
                                                                <?php if($caim['aimType'] == 1){?>
                                                                <div class="col-sm-6">
                                                                    <label for="tel" class="control-label">Ach Date:</label>
                                                                    <div class="input-group">
                                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                                        <input type="date" name="AchDate" value="<?php echo $aimRes['AchDate']; ?>" class="form-control">
                                                                    </div>
                                                                </div>
                                                                <?php } ?>
                                                                <div class="col-sm-6">
                                                                    <label for="tel" class="control-label">Aim Provider Monitoring:</label>
                                                                    <hr class="my-0">
                                                                    <div class="row my-2">
                                                                        <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                            <strong>A</strong>
                                                                        </div>
                                                                        <div class="col-sm-10">
                                                                            <input type="text" class="form-control" name="apmA" placeholder="Value..." value="<?php echo $aimRes['apmA']; ?>">
                                                                        </div>
                                                                    </div>
                                                                    <hr class="my-0">
                                                                    <div class="row my-2">
                                                                        <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                            <strong>B</strong>
                                                                        </div>
                                                                        <div class="col-sm-10">
                                                                            <input type="text" class="form-control" name="apmB" placeholder="Value..." value="<?php echo $aimRes['apmB']; ?>">
                                                                        </div>
                                                                    </div>
                                                                    <hr class="my-0">
                                                                    <div class="row my-2">
                                                                        <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                            <strong>C</strong>
                                                                        </div>
                                                                        <div class="col-sm-10">
                                                                            <input type="text" class="form-control" name="apmC" placeholder="Value..." value="<?php echo $aimRes['apmC']; ?>">
                                                                        </div>
                                                                    </div>
                                                                    <hr class="my-0">
                                                                    <div class="row my-2">
                                                                        <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                                            <strong>D</strong>
                                                                        </div>
                                                                        <div class="col-sm-10">
                                                                            <input type="text" class="form-control" name="apmD" placeholder="Value..." value="<?php echo $aimRes['apmD']; ?>">
                                                                        </div>
                                                                    </div>
                                                                    <hr class="my-2">
                                                                </div>
                                                            </div>
                                                    <?php 
                                                        } 
                                                    ?>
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
                                                                        foreach ($statuses as $stat) 
                                                                        {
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
                                                            <label for="tel" class="control-label">Last Day of Learning:</label>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                                <input type="date" name="dateWithdrawn" value="<?php echo $aimRes['dateWithdrawn']; ?>" class="form-control">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <script>
                                                    $("#cs_<?php echo $i; ?>").change(function() 
                                                    {
                                                        var selectedStatus = $(this).val();

                                                        if (selectedStatus == 3) {
                                                            $("#wd_<?php echo $i; ?>").removeClass('hidden');
                                                        } else {
                                                            $("#wd_<?php echo $i; ?>").addClass('hidden');
                                                        }

                                                        if (selectedStatus == 2 || selectedStatus == 1 || selectedStatus == 6) {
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
                                            </div>
                                            <input type="hidden" name="aimID" value="101">
                                            <input type="hidden" name="updateAim" value="<101">
                                            <input type="hidden" name="cohortID" value="<?php echo $course['cohortID']; ?>">
                                            <input type="hidden" name="courseID" value="<?php echo $course['courseID']; ?>">
                                            <input type="hidden" name="learnerID" value="<?php echo $cus['ID']; ?>">
                                            <button type="submit" name="updateAim" value="101" class="btn-md btn btn-success mt-2">Update All Aims</button> <a href="del-gla-progression.php?learnerID=<?php echo $cus['ID'];?>&cohortID=<?php echo $lc;?>"><button type="button" class="btn-md btn btn-danger mt-2">Delete Progression</button></a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        <?php
                            $i++;
                        }
                        ?>

                        <!-- MILESTONES-->
                        <?php
                        $milestones = $scdb->get_results("SELECT * FROM cohort_aims_milestone_results WHERE courseID = '" . $course['courseID'] . "' AND learnerID = '" . $cus['ID'] . "'");
                        $i = 100;
                        foreach ($milestones as $milestone) {
                            $caim = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $milestone->aimID . "'", ARRAY_A)[0];
                            $aimDAMCodesDisplay = $scdb->get_results("SELECT adc.damCode, ilf.code, ilf.be_display 
                                                                    FROM aim_dam_codes adc
                                                                    INNER JOIN ilr_LearnDelFAMType_DAM ilf
                                                                    ON adc.damCode = ilf.code
                                                                    WHERE adc.aimID = '" . $milestone->aimID . "'");

                            $aimLDMCodesDisplay = $scdb->get_results("SELECT  ldc.ldmCode, ilf.code, ilf.be_display 
                                                                    FROM aim_ldm_codes ldc
                                                                    INNER JOIN ilr_LearnDelFAMType_LDM ilf
                                                                    ON ldc.ldmCode = ilf.code
                                                                    WHERE ldc.aimID = '" . $milestone->aimID . "'");

                            $currentAimType = $scdb->get_var("SELECT aimType FROM our_aims WHERE ID = '" . $milestone->aimID . "'");






                        ?>
                            <div class="col-sm-6">
                                <form method="post" class="milestone-aim-form" data-aimid="<?php echo $milestone->aimID; ?>">
                                    <div class="card">
                                        <div class="card-body" style="background:#e8f4ff;">
                                            <h4 class="card-title section_title">Milestone Aim</h4>
                                            <?php
                                            $ilrCheck = $scdb->get_var("SELECT COUNT(*) FROM on_ilr_aims WHERE LearnAimRef = '" . $caim['aimRef'] . "' AND learnerID = '" . $cus['ID'] . "' AND active = '1'");
                                            if (!$ilrCheck) { ?>
                                                <div class="row my-2">
                                                    <div class="col-12">
                                                        <div class="d-flex align-items-center" style="background:#af2b2b;padding: 10px 20px;color: white;font-size: 1.3em;">
                                                            <div class="col-10">
                                                                THIS MILESTONE IS NOT ON THE ILR
                                                            </div>
                                                            <div class="col-2 text-right">
                                                                <input type="checkbox" class="jp-tick mt-2" name="onILR" value="1">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php } else { ?>
                                                <div class="row my-2">
                                                    <div class="col-12">
                                                        <div class="d-flex align-items-center" style="background:#2baf2b;padding: 10px 20px;color: white;font-size: 1.3em;">
                                                            <div class="col-10">
                                                                THIS MILESTONE IS ON THE ILR
                                                            </div>
                                                            <div class="col-2 text-right">
                                                                <input type="checkbox" class="jp-tick mt-2" name="onILR" value="1" checked>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php } ?>

                                            <div class="aim-deets">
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
                                                <hr class="my-0">
                                                <div class="row my-2">
                                                    <div class="col-3"><strong>Aim Type: </strong></div>
                                                    <?php $aimType = $scdb->get_var("SELECT be_display FROM ilr_AimType WHERE code = '" . $caim['aimType'] . "'"); ?>
                                                    <div class="col-9 d-flex justify-content-end"><?php echo $aimType; ?></div>
                                                </div>
                                                <hr class="my-0">
                                                <div class="row my-2">
                                                    <div class="col-3"><strong>Prog Type: </strong></div>
                                                    <?php $progType = $scdb->get_var("SELECT be_display FROM ilr_ProgType WHERE code = '" . $caim['progType'] . "'"); ?>
                                                    <div class="col-9 d-flex justify-content-end"><?php echo $progType; ?></div>
                                                </div>
                                                <hr class="my-0">
                                                <div class="row my-2">
                                                    <div class="col-3"><strong>Fund Model: </strong></div>
                                                    <?php $fundModel = $scdb->get_var("SELECT be_display FROM ilr_FundModel WHERE code = '" . $caim['fundModel'] . "'"); ?>
                                                    <div class="col-9 d-flex justify-content-end"><?php echo $fundModel; ?></div>
                                                </div>
                                                <hr class="my-0">
                                                <div class="row my-2">
                                                    <div class="col-3"><strong>SOF: </strong></div>
                                                    <?php
                                                    $lc = $scdb->get_var("SELECT cohortID FROM learner_courses WHERE courseID = '" . $course['courseID'] . "' AND learnerID = '" . $cus['ID'] . "'");
                                                    $sofID = $scdb->get_var("SELECT sof FROM course_cohorts WHERE ID = '" . $lc . "'");
                                                    $sofCode = $scdb->get_var("SELECT sofCode FROM funders WHERE ID = '" . $sofID . "'");
                                                    $sof = $scdb->get_var("SELECT be_display FROM ilr_LearnDelFAMType_SOF WHERE code = '" . $sofCode . "'");
                                                    ?>
                                                    <div class="col-9 d-flex justify-content-end"><?php echo $sof; ?></div>
                                                </div>
                                            </div>

                                            <hr class="my-0">
                                            <!--start date input -->
                                            <div class="aim-deets">

                                                <div class="row my-2">
                                                    <div class="col-3"><strong>Start Date: </strong></div>
                                                    <div class="col-9 d-flex justify-content-end">
                                                        <input type="date" name="startDate" class="form-control" value="<?php echo date('Y-m-d', $milestone->startDate); ?>">
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                                <!--end date input -->
                                                <div class="row my-2">
                                                    <div class="col-3"><strong>End Date: </strong></div>
                                                    <div class="col-9 d-flex justify-content-end">
                                                        <input type="date" name="endDate" class="form-control" value="<?php echo date('Y-m-d', $milestone->endDate); ?>">
                                                    </div>
                                                </div>

                                            </div>






                                            <div class="aim-deets">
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
                                                                    <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == $milestone->compStatus) { ?>selected<?php } ?>><?php echo $stat->code . " - " . $stat->fe_display; ?></option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                </div>
                                                <input type="hidden" name="aimID" value="<?php echo $milestone->aimID; ?>">
                                                <div id="comp_<?php echo $i; ?>" class="<?php if ($milestone->compStatus != 2) { ?>hidden<?php } ?>">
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
                                                                        <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == $milestone->outcome) { ?>selected<?php } ?>><?php echo $stat->be_display; ?></option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <label for="tel" class="control-label">Learn Act End Date:</label>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                                <input type="date" name="dateAcheived" value="<?php echo $milestone->dateAcheived; ?>" class="form-control">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="wd_<?php echo $i; ?>" class="<?php if ($milestone->compStatus != 3) { ?>hidden<?php } ?>">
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
                                                                        <option value="<?php echo $stat->code; ?>" <?php if ($stat->code == $milestone->withdrawalReason) { ?>selected<?php } ?>><?php echo $stat->fe_display; ?></option>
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
                                                                <input type="date" name="dateWithdrawn" value="<?php echo $milestone->dateWithdrawn; ?>" class="form-control">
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
                                            </div>

                                            <input type="hidden" name="aimID" value="<?php echo $milestone->aimID; ?>">
                                            <input type="hidden" name="updateAim" value="<?php echo $milestone->aimID; ?>">
                                            <input type="hidden" name="cohortID" value="<?php echo $course['cohortID']; ?>">
                                            <input type="hidden" name="learnerID" value="<?php echo $cus['ID']; ?>">
                                            <button type="submit" name="updateAim" value="<?php echo $milestone->aimID; ?>" class="btn-md btn btn-success mt-2">Update Milestone</button>
                                            <a href="del-milestone.php?id=<?php echo $milestone->ID; ?>"><button type="button" class="btn btn-danger ml-1 mt-2">Delete</button></a>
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





<script>
    $(document).ready(function() {
        //initialize FAM Type sections for each aim form
        $('.aim-form').each(function() {
            var form = $(this);
            initializeFamTypeSection(form);
        });


        function initializeFamTypeSection(formElement) {
            let sectionCounter = 1;
            const famSections = new Map();
            const selectedFamTypes = new Set();

            // Safe JSON parsing with error handling
            let existingFamData = {};
            try {
                const existingFamDataJson = formElement.attr('data-existing-fam-data');
                console.log('Raw JSON string:', existingFamDataJson);

                if (existingFamDataJson) {
                    // Decode HTML entities before parsing JSON
                    const decodedJson = $('<div/>').html(existingFamDataJson).text();
                    existingFamData = JSON.parse(decodedJson);
                    console.log('Parsed existing FAM data:', existingFamData);
                }
            } catch (e) {
                console.error('Error parsing existing FAM data:', e);
                console.log('Raw data that failed to parse:', formElement.attr('data-existing-fam-data'));
            }
            //console.log(existingFamData);
            const aimId = formElement.data('aimid');
            const famSectionsContainer = formElement.find('#fam-sections-container-' + aimId);
            const addFamSectionButton = formElement.find('#add-fam-section-' + aimId);


            function loadExistingFamData() {
                if (!existingFamData || Object.keys(existingFamData).length === 0) {
                    //console.log('No existing FAM data to load for this form');
                    return;
                }

                Object.entries(existingFamData).forEach(([famType, codes], index) => {
                    //create new section for additional FAM types if needed
                    if (index > 0) {
                        createNewFamSection();
                    }

                    //get current section
                    const sectionId = `fam-section-${formElement.data('aimid')}-${index + 1}`;
                    const section = formElement.find(`#${sectionId}`);

                    //select the FAM type
                    const famTypeSelect = section.find('.fam-type-select');
                    famTypeSelect.val(famType).trigger('change');

                    //initialize codes after AJAX load
                    const checkForSelect = setInterval(() => {
                        const codeSelect = section.find('.fam-code-select');
                        if (codeSelect.length && codeSelect.find('option').length > 1) {
                            clearInterval(checkForSelect);

                            const sectionData = famSections.get(sectionId);
                            if (!sectionData) {
                                famSections.set(sectionId, {
                                    selectedCodes: new Map(),
                                    updateDisplay: updateDisplay
                                });
                            }

                            //pre-populate codes
                            codes.forEach(code => {
                                const option = codeSelect.find(`option[value="${code}"]`);
                                if (option.length) {
                                    sectionData.selectedCodes.set(code, {
                                        display: option.text()
                                    });
                                }
                            });

                            sectionData.updateDisplay();
                        }
                        if (sectionData.updateDisplay) {
                            sectionData.updateDisplay();
                        }
                    }, 200);
                });
            }

            function updateFamTypeSelects() {
                selectedFamTypes.clear();
                formElement.find('.fam-type-select').each(function() {
                    const selectedValue = $(this).val();
                    if (selectedValue) {
                        selectedFamTypes.add(selectedValue);
                    }
                });

                formElement.find('.fam-type-select').each(function() {
                    const currentSelect = $(this);
                    const currentValue = currentSelect.val();

                    currentSelect.find('option').each(function() {
                        const optionValue = $(this).val();
                        if (optionValue && optionValue !== currentValue) {
                            $(this).prop('disabled', selectedFamTypes.has(optionValue));
                        }
                    });
                });
            }

            function initializeFamSection(sectionId) {
                famSections.set(sectionId, {
                    selectedCodes: new Map(),
                    updateDisplay: null
                });

                formElement.find(`#${sectionId} .fam-type-select`).on('change', function() {
                    const selectedFamType = $(this).val();
                    const feDisplay = $(this).find("option:selected").data('fe-display');
                    const section = $(this).closest('.fam-section');

                    updateFamTypeSelects();

                    //remove existing code select area from this section
                    section.find('.dynamic-code-area').remove();

                    //reset the sectionData for this section
                    famSections.set(sectionId, {
                        selectedCodes: new Map(),
                        updateDisplay: null
                    });

                    if (selectedFamType) {
                        const dynamicSelect = `
                        <div class="col-sm-12">
                            <div class="dynamic-code-area mt-3">
                                <label class="control-label">${feDisplay}</label>
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="fas fa-code"></i>
                                        </span>
                                    </div>
                                    <select class="form-control fam-code-select">
                                        <option value="">Loading...</option>
                                    </select>
                                </div>
                                <div class="selected-fams mt-2"></div>
                                <small class="text-muted">You can select up to 6 options</small>
                                <input type="hidden" name="famCodes[${selectedFamType}][]" class="fam-codes-hidden">
                            </div>
                        </div>
                    `;

                        section.append(dynamicSelect);
                        initializeCodeSelect(section, selectedFamType, sectionId);
                    }
                });
            }

            function createNewFamSection() {
                sectionCounter++;
                const newSectionId = `fam-section-${aimId}-${sectionCounter}`;

                let famTypeOptions = '';
                formElement.find('.fam-type-select').first().find('option').each(function() {
                    const value = $(this).val();
                    const text = $(this).text();
                    const feDisplay = $(this).data('fe-display');
                    const isDisabled = value && selectedFamTypes.has(value);

                    if (!(text === '--- Please Select ---' && value === '')) {
                        famTypeOptions += `
                        <option value="${value}" 
                            ${feDisplay ? `data-fe-display="${feDisplay}"` : ''} 
                            ${isDisabled ? 'disabled' : ''}>
                            ${text}
                        </option>`;
                    }
                });

                const newSection = `
                <div class="fam-section mb-3 position-relative" id="${newSectionId}" data-section-id="${newSectionId}">
                    <button type="button" class="btn btn-danger btn-sm remove-section" style="top: 10px; right: 10px;">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="fam-type-container">
                        <div class="form-group">
                            <label class="control-label">FAM Type</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-graduation-cap"></i></span>
                                </div>
                                <select name="famType[]" class="form-control fam-type-select">
                                    <option value="" selected>--- Please Select ---</option>
                                    ${famTypeOptions}
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                `;

                famSectionsContainer.append(newSection);
                initializeFamSection(newSectionId);
            }

            function initializeCodeSelect(section, famType, sectionId) {
                const sectionData = famSections.get(sectionId);
                const form = section.closest('.aim-form');

                //get FAM types specific to this aim
                const aimFamTypes = JSON.parse(form.attr('data-fam-types') || '{}');

                console.log(aimFamTypes);

                console.log('Current famType:', famType);
                console.log(`FAM types for aim ${form.data('aimid')}:`, aimFamTypes);

                // Get codes that should be disabled for this specific aim
                const disabledCodes = aimFamTypes[famType] || [];
                console.log('Disabled codes for', famType, ':', disabledCodes);

                $.ajax({
                    url: 'get-fam-codes.php',
                    type: 'POST',
                    data: {
                        famType: famType
                    },
                    dataType: 'json',
                    success: function(response) {
                        let options = '<option value="">--- Please Select ---</option>';

                        if (Array.isArray(response)) {
                            response.forEach(function(code) {
                                const currentCode = (famType === 'DAM' || famType === 'LDM') ?
                                    code.code.toString().padStart(3, '0') :
                                    code.code.toString();

                                const isDisabled = disabledCodes.includes(currentCode);
                                console.log(`Checking code ${currentCode} for aim ${form.data('aimid')}:`, isDisabled);

                                options += `<option 
                        value="${code.code}"
                        ${isDisabled ? 'disabled' : ''}
                        ${isDisabled ? 'class="selected-option"' : ''}>
                        ${code.code} - ${code.be_display}
                        ${isDisabled ? ' (Already in use)' : ''}
                    </option>`;
                            });
                        }

                        const select = section.find('.fam-code-select');
                        select.html(options);


                        select.off('change').on('change', function() {
                            const selectedOption = $(this).find('option:selected');
                            const code = selectedOption.val();

                            if (code && !sectionData.selectedCodes.has(code) && sectionData.selectedCodes.size < 6) {
                                sectionData.selectedCodes.set(code, {
                                    display: selectedOption.text().replace(' (Already in use)', '')
                                });
                                updateDisplay();
                                $(this).val('');
                            } else if (sectionData.selectedCodes.size >= 6) {
                                alert('You can only select up to 6 options');
                                $(this).val('');
                            }
                        });

                        updateDisplay();
                    }
                });

                function updateDisplay() {
                    const container = section.find('.selected-fams');
                    const select = section.find('.fam-code-select');
                    const totalSelected = sectionData.selectedCodes.size;

                    container.empty();

                    if (totalSelected > 0) {
                        container.append(`
                <div class="selection-counter">
                    <strong>${totalSelected}</strong> of <strong>6</strong> items selected
                </div>
            `);
                    }

                    // Reset all options
                    select.find('option').prop('disabled', false)
                        .removeClass('selected-option existing-code');

                    // Disable codes for this specific aim
                    const disabledCodes = aimFamTypes[famType] || [];
                    disabledCodes.forEach(code => {
                        const optionValue = (famType === 'DAM' || famType === 'LDM') ?
                            code.toString().padStart(3, '0') :
                            code.toString();

                        select.find(`option[value="${code}"]`)
                            .prop('disabled', true)
                            .addClass('selected-option');
                    });

                    // Show selected codes as badges
                    sectionData.selectedCodes.forEach((value, code) => {
                        const badge = $(`
                <div class="badge badge-info mr-2 mb-2 p-2" data-code="${code}">
                    ${value.display}
                    <i class="fas fa-times ml-2 remove-fam" style="cursor: pointer;"></i>
                </div>
            `);

                        badge.find('.remove-fam').on('click', function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            sectionData.selectedCodes.delete(code);
                            updateDisplay();
                        });

                        container.append(badge);

                        select.find(`option[value="${code}"]`)
                            .prop('disabled', true)
                            .addClass('selected-option');
                    });

                    section.find('.fam-codes-hidden').val(JSON.stringify(Array.from(sectionData.selectedCodes.keys())));
                }
                // Store updateDisplay function with section data
                sectionData.updateDisplay = updateDisplay;
            }

            initializeFamSection(`fam-section-${aimId}-1`);

            addFamSectionButton.on('click', function() {
                createNewFamSection();
            });

            famSectionsContainer.on('click', '.remove-section', function() {
                const section = $(this).closest('.fam-section');
                const sectionId = section.attr('data-section-id');
                const famTypeSelect = section.find('.fam-type-select');

                const selectedValue = famTypeSelect.val();
                if (selectedValue) {
                    selectedFamTypes.delete(selectedValue);
                }

                famSections.delete(sectionId);
                section.remove();

                updateFamTypeSelects();
            });

            //load existing FAM data
            loadExistingFamData();
        }
    });
</script>




<script>
    $(document).ready(function() {

        //function to submit all forms
        function submitAllForms() {
            var forms = $('.aim-form');
            var totalForms = forms.length;
            var completedForms = 0;
            var hasError = false;

            forms.each(function() {
                var form = $(this);
                var formData = form.serialize();

                $.ajax({
                    url: 'update_aim_ajax.php',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        completedForms++;
                        if (completedForms == totalForms && !hasError) {
                            //all forms submitted successfully
                            alert('All aims updated successfully.');
                            location.reload(); // Optionally reload the page
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        hasError = true;
                        alert('Error updating aim: ' + errorThrown);
                    }
                });
            });
        }

        // Attach event handler to all "Update Aim" buttons
        $('.aim-form').on('submit', function(event) {
            event.preventDefault(); // Prevent the default form submission
            submitAllForms();
        });


        //function to submit all forms
        function submitAllMilestoneForms() {
            var forms = $('.milestone-aim-form');
            var totalForms = forms.length;
            var completedForms = 0;
            var hasError = false;

            forms.each(function() {
                var form = $(this);
                var formData = form.serialize();

                $.ajax({
                    url: 'update_milestone_aim_ajax.php',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        completedForms++;
                        if (completedForms == totalForms && !hasError) {
                            //all forms submitted successfully
                            alert('All Milestone aims updated successfully.');
                            location.reload(); // Optionally reload the page
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        hasError = true;
                        alert('Error updating aim: ' + errorThrown);
                    }
                });
            });
        }

        // Attach event handler to all "Update Aim" buttons
        $('.milestone-aim-form').on('submit', function(event) {
            event.preventDefault(); // Prevent the default form submission
            submitAllMilestoneForms();
        });


    });
</script>

<script>
    $(document).ready(function() {
        console.log('Document ready, initializing edit functionality');

        function showNotification(type, message) {
            const notification = $(`
            <div class="notification ${type}">
                ${message}
            </div>
        `);

            $('#notification-container').append(notification);

            //trigger reflow to enable animation
            notification[0].offsetHeight;

            //show notification
            setTimeout(() => notification.addClass('show'), 10);

            //remove notification after delay
            setTimeout(() => {
                notification.removeClass('show');
                setTimeout(() => notification.remove(), 300);
            }, 2000);
        }

        $('.edit-btn').on('click', function() {
            const btn = $(this);
            const fieldName = btn.data('field');
            const leadId = btn.data('lead-id');
            const field = $(`#${fieldName}`);

            if (btn.text() === 'Edit') {
                if (fieldName === 'dropOffReasonNew') {
                    field.prop('disabled', false).focus();
                } else {
                    field.prop('readonly', false).focus();
                }
                btn.text('Save').removeClass('btn-primary').addClass('btn-success');
            } else {
                const value = field.val();

                $.ajax({
                    url: 'update-dropoff.php',
                    method: 'POST',
                    data: {
                        leadId: leadId,
                        field: fieldName,
                        value: value
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            if (fieldName === 'dropOffReasonNew') {
                                field.prop('disabled', true);
                            } else {
                                field.prop('readonly', true);
                            }
                            btn.text('Edit').removeClass('btn-success').addClass('btn-primary');
                            showNotification('success', 'Saved');
                        } else {
                            showNotification('error', 'Failed to save');
                        }
                    },
                    error: function() {
                        showNotification('error', 'Connection error');
                    }
                });
            }
        });
    });
</script>




<style>
    .fam-section .input-group,
    .fam-section .selected-fams {
        max-width: 100%;
        overflow: hidden;
    }

    .fam-section {
        position: relative;
        margin-bottom: 15px;
        padding: 15px;
        border: 2px solid #dee2e6;
        /* Thicker border for visibility */
        border-radius: 6px;
        background-color: #f8f9fa;
        /* Light background for distinction */
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        /* Subtle shadow for depth */
    }

    .aim-deets .fam-section {
        margin-bottom: 10px;

    }

    /* Ensure the remove button aligns properly to the right */
    .fam-section .remove-section {
        position: absolute;
        top: 5px;
        right: 15px;
        z-index: 10;
        border: none;
        background: #dc3545;
        color: white;
        padding: 6px 10px;
        border-radius: 50%;
        font-size: 14px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        transition: all 0.2s ease;
    }




    /* Hover effect for the remove button */
    .fam-section .remove-section:hover {
        background: #bd2130;
        /* Darker red on hover */
        transform: scale(1.1);
        /* Slight enlarge on hover */
        cursor: pointer;
    }

    .text-right {
        text-align: right;
    }

    #add-fam-section-<?php echo $aim->aimID; ?> {
        margin-top: 10px;
    }

    #add-fam-section-<?php echo $aim->aimID; ?>i {
        margin-right: 5px;
    }


    .selected-fams {
        min-height: 42px;
        border-radius: 4px;
        padding: 12px;
        background-color: #f8f9fa;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);

    }


    .badge {
        font-size: 0.85em;
        padding: 6px 10px;
        margin-right: 5px;
        margin-bottom: 5px;
        display: inline-flex;
        align-items: center;
        border-radius: 20px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: all 0.2s ease;
    }

    .badge i {
        font-size: 0.9em;
        margin-left: 10px;
    }

    .badge-info {
        background: linear-gradient(45deg, #2962FF, #3d7dff);
        color: white;
        border: 1px solid #2952cc;
    }

    .badge:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.15);
    }

    .remove-fam:hover {
        opacity: 0.7;
        cursor: pointer;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        padding: 2px;
    }


    .fam-code-select option:disabled {
        background-color: #e9ecef;
        color: #777;
        font-style: italic;
        padding: 8px;
    }


    .fam-code-select option[disabled].selected-option {
        background-color: #2962FF20;
        color: #2962FF;
        font-weight: bold;
        border-left: 4px solid #2962FF;
        padding-left: 12px;
    }


    .selection-counter {
        font-size: 0.9em;
        color: #666;
        margin-top: 8px;
        padding: 4px 8px;
        background: #fff;
        border-radius: 4px;
        display: inline-block;
    }

    .selection-counter strong {
        color: #2962FF;
    }


    .selected-fams:before {
        content: 'Selected Items:';
        display: block;
        font-size: 0.9em;
        color: #666;
        margin-bottom: 8px;
        border-bottom: 1px solid #e0e0e0;
        padding-bottom: 4px;
    }


    .selected-fams:empty:before {
        content: 'No items selected';
        color: #999;
        font-style: italic;
        border-bottom: none;
    }


    .badge-info:hover {
        background: linear-gradient(45deg, #2952cc, #3d7dff);
    }

    .badge-info .remove-fam {
        transition: all 0.2s ease;
    }

    .badge-info .remove-fam:hover {
        transform: rotate(90deg);
    }


    .fam-type-select option:disabled {
        background-color: #e9ecef !important;
        color: #999 !important;
        font-style: italic;
        padding: 8px;
        text-decoration: line-through;
    }


    .fam-type-select option:disabled::before {
        content: '🔒 ';
        opacity: 0.7;
    }


    .fam-type-select option:checked {
        background: linear-gradient(45deg, #2962FF, #3d7dff) !important;

        font-weight: bold;
        padding: 8px;
    }


    .fam-type-select:has(option:checked:not([value=""])) {
        border-color: #2962FF;
        box-shadow: 0 0 0 1px #2962FF;
    }


    .fam-type-select option:not(:disabled):hover {
        background-color: #f8f9fa;
        cursor: pointer;
    }


    .fam-type-select option:disabled {
        position: relative;
        background: repeating-linear-gradient(45deg,
                #f5f5f5,
                #f5f5f5 10px,
                #e9ecef 10px,
                #e9ecef 20px) !important;
    }
</style>






<?php include "delete-modal.php" ?>

<?php areYouSureAboutThat("Cohort") ?>