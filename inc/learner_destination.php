<?php
$earliest_start_date = $scdb->get_var("SELECT MIN(start_date) FROM cohort_aims WHERE cohortID IN (SELECT cohortID FROM learner_courses WHERE learnerID = '" . $cus['ID'] . "')");
$end_date = date('Y-m-d', strtotime("+6 months", strtotime($earliest_start_date)));
$current_date = date('Y-m-d');

$total_days = (strtotime($end_date) - strtotime($earliest_start_date)) / (60 * 60 * 24);
$elapsed_days = (strtotime($current_date) - strtotime($earliest_start_date)) / (60 * 60 * 24);
$progress_percentage = ($elapsed_days / $total_days) * 100;
$progress_percentage = min(100, max(0, $progress_percentage)); // Ensure the percentage is between 0 and 100

$days_left = (strtotime($end_date) - strtotime($current_date)) / (60 * 60 * 24);
$months_left = $days_left / 30;


if ($months_left < 0) {
    $bar_color_class = 'black-bar';
} elseif ($months_left <= 1) {
    $bar_color_class = 'red-bar';
} elseif ($months_left <= 2) {
    $bar_color_class = 'amber-bar';
} else {
    $bar_color_class = 'green-bar';
}

$empStatus = $scdb->get_var("SELECT ies.fe_display FROM ilr_EmpStat AS ies LEFT JOIN onboarding_employment AS oe ON ies.code = oe.employmentCode WHERE oe.leadID = '" . $cus['ID'] . "';");

?>
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <strong>Employment Status:</strong> <?php echo $empStatus; ?>
            </div>
        </div>
        <div class="card" id="add-destination-card">
            <div class="card-body">
                <div class="col-12">
                    <h4 class="card-title section_title">Add Destination Record</h4>

                    <form method="post">
                        <label class="mt-3">What is the Outcome Type?</label>
                        <select name="OutType" class="form-control" id="OutType">
                            <option value="" selected>--- please select ---</option>
                            <?php
                            $ots = $scdb->get_results("SELECT * FROM ilr_OutType");
                            if (is_array($ots) && !empty($ots)) {
                                foreach ($ots as $ot) { ?>
                                    <option value="<?php echo $ot->code; ?>"><?php echo $ot->be_display; ?></option>
                            <?php 
                                } 
                            }
                            ?>
                        </select>
                        <script>
                            $("#OutType").change(function() {
                                if ($(this).val() == 'EDU') {
                                    $("#edu").removeClass('hidden');
                                } else {
                                    $("#edu").addClass('hidden');
                                }
                                if ($(this).val() == 'EMP') {
                                    $("#emp").removeClass('hidden');
                                } else {
                                    $("#emp").addClass('hidden');
                                }
                                if ($(this).val() == 'GAP') {
                                    $("#gap").removeClass('hidden');
                                } else {
                                    $("#gap").addClass('hidden');
                                }
                                if ($(this).val() == 'NPE') {
                                    $("#npe").removeClass('hidden');
                                } else {
                                    $("#npe").addClass('hidden');
                                }
                                if ($(this).val() == 'OTH') {
                                    $("#oth").removeClass('hidden');
                                } else {
                                    $("#oth").addClass('hidden');
                                }
                                if ($(this).val() == 'SDE') {
                                    $("#sde").removeClass('hidden');
                                } else {
                                    $("#sde").addClass('hidden');
                                }
                                if ($(this).val() == 'VOL') {
                                    $("#vol").removeClass('hidden');
                                } else {
                                    $("#vol").addClass('hidden');
                                }
                            });
                        </script>

                        <div id="edu" class="hidden">
                            <label class="mt-3">Select an option:</label>
                            <select name="OutType_EDU" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_EDU");
                                if (is_array($ots) && !empty($ots)) {
                                    foreach ($ots as $ot) { ?>
                                        <option value="<?php echo $ot->code; ?>"><?php echo $ot->be_display; ?></option>
                                    <?php }} ?>
                            </select>
                        </div>
                        <div id="emp" class="hidden">
                            <label class="mt-3">Select an option:</label>
                            <select name="OutType_EMP" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_EMP");
                                if (is_array($ots) && !empty($ots)) {
                                    foreach ($ots as $ot) { ?>
                                        <option value="<?php echo $ot->code; ?>"><?php echo $ot->be_display; ?></option>
                                    <?php }} ?>
                            </select>
                        </div>
                        <div id="gap" class="hidden">
                            <label class="mt-3">Select an option:</label>
                            <select name="OutType_GAP" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_GAP");
                                if (is_array($ots) && !empty($ots)) {
                                    foreach ($ots as $ot) { ?>
                                        <option value="<?php echo $ot->code; ?>"><?php echo $ot->be_display; ?></option>
                                    <?php }} ?>
                            </select>
                        </div>
                        <div id="npe" class="hidden">
                            <label class="mt-3">Select an option:</label>
                            <select name="OutType_NPE" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_NPE");
                                if (is_array($ots) && !empty($ots)) {
                                        foreach ($ots as $ot) { ?>
                                            <option value="<?php echo $ot->code; ?>"><?php echo $ot->be_display; ?></option>
                                        <?php }} ?>
                            </select>
                        </div>
                        <div id="oth" class="hidden">
                            <label class="mt-3">Select an option:</label>
                            <select name="OutType_OTH" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_OTH");
                                if (is_array($ots) && !empty($ots)) {
                                    foreach ($ots as $ot) { ?>
                                        <option value="<?php echo $ot->code; ?>"><?php echo $ot->be_display; ?></option>
                                    <?php }} ?>
                            </select>
                        </div>
                        <div id="sde" class="hidden">
                            <label class="mt-3">Select an option:</label>
                            <select name="OutType_SDE" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_SDE");
                                if (is_array($ots) && !empty($ots)) {
                                    foreach ($ots as $ot) { ?>
                                        <option value="<?php echo $ot->code; ?>"><?php echo $ot->be_display; ?></option>
                                    <?php }} ?>
                            </select>
                        </div>
                        <div id="vol" class="hidden">
                            <label class="mt-3">Select an option:</label>
                            <select name="OutType_VOL" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_VOL");
                                if (is_array($ots) && !empty($ots)) {
                                    foreach ($ots as $ot) { ?>
                                        <option value="<?php echo $ot->code; ?>"><?php echo $ot->be_display; ?></option>
                                    <?php }} ?>
                            </select>
                        </div>
                        <label class="mt-3">Start Date:</label>
                        <input name="OutStartDate" type="date" class="form-control">

                        <button type="submit" class="btn btn-md btn-success mt-4" name="addDestination" value="addDestination">Add Destination</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="card" id="edit-destination-card" style="display: none;">
            <div class="card-body">
                <div class="col-12">
                    <h4 class="card-title section_title">Edit Destination Record</h4>

                    <form method="post">
                        <label class="mt-3">What is the Outcome Type?</label>
                        <select name="editOutType" class="form-control" id="editOutType">
                            <option value="" selected>--- please select ---</option>
                            <?php
                            $ots = $scdb->get_results("SELECT * FROM ilr_OutType");
                            if (is_array($ots) && !empty($ots)) {
                                foreach ($ots as $ot) { ?>
                                    <option value="<?php echo $ot->code; ?>"><?php echo $ot->be_display; ?></option>
                                <?php }} ?>
                        </select>
                        <script>
                            $("#editOutType").change(function() {
                                if ($(this).val() == 'EDU') {
                                    $("#editEDU").removeClass('hidden');
                                } else {
                                    $("#editEDU").addClass('hidden');
                                }
                                if ($(this).val() == 'EMP') {
                                    $("#editEMP").removeClass('hidden');
                                } else {
                                    $("#editEMP").addClass('hidden');
                                }
                                if ($(this).val() == 'GAP') {
                                    $("#editGAP").removeClass('hidden');
                                } else {
                                    $("#editGAP").addClass('hidden');
                                }
                                if ($(this).val() == 'NPE') {
                                    $("#editNPE").removeClass('hidden');
                                } else {
                                    $("#editNPE").addClass('hidden');
                                }
                                if ($(this).val() == 'OTH') {
                                    $("#editOTH").removeClass('hidden');
                                } else {
                                    $("#editOTH").addClass('hidden');
                                }
                                if ($(this).val() == 'SDE') {
                                    $("#editSDE").removeClass('hidden');
                                } else {
                                    $("#editSDE").addClass('hidden');
                                }
                                if ($(this).val() == 'VOL') {
                                    $("#editVOL").removeClass('hidden');
                                } else {
                                    $("#editVOL").addClass('hidden');
                                }
                            });
                        </script>

                        <div id="editEDU" class="hidden">
                            <label class="mt-3">Select an option:</label>
                            <select name="editOutType_EDU" class="form-control" id="OutType_EDU">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_EDU");
                                if (is_array($ots) && !empty($ots)) {
                                    foreach ($ots as $ot) { ?>
                                        <option value="<?php echo $ot->code; ?>"><?php echo $ot->be_display; ?></option>
                                    <?php }} ?>
                            </select>
                        </div>
                        <div id="editEMP" class="hidden">
                            <label class="mt-3">Select an option:</label>
                            <select name="editOutType_EMP" class="form-control" id="OutType_EMP">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_EMP");
                                if (is_array($ots) && !empty($ots)) {
                                    foreach ($ots as $ot) { ?>
                                        <option value="<?php echo $ot->code; ?>"><?php echo $ot->be_display; ?></option>
                                    <?php }} ?>
                            </select>
                        </div>
                        <div id="editGAP" class="hidden">
                            <label class="mt-3">Select an option:</label>
                            <select name="editOutType_GAP" class="form-control" id="OutType_GAP">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_GAP");
                                if (is_array($ots) && !empty($ots)) {
                                    foreach ($ots as $ot) { ?>
                                        <option value="<?php echo $ot->code; ?>"><?php echo $ot->be_display; ?></option>
                                    <?php }} ?>
                            </select>
                        </div>
                        <div id="editNPE" class="hidden">
                            <label class="mt-3">Select an option:</label>
                            <select name="editOutType_NPE" class="form-control" id="OutType_NPE">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_NPE");
                                if (is_array($ots) && !empty($ots)) {
                                    foreach ($ots as $ot) { ?>
                                        <option value="<?php echo $ot->code; ?>"><?php echo $ot->be_display; ?></option>
                                    <?php }} ?>
                            </select>
                        </div>
                        <div id="editOTH" class="hidden">
                            <label class="mt-3">Select an option:</label>
                            <select name="editOutType_OTH" class="form-control" id="OutType_OTH">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_OTH");
                                if (is_array($ots) && !empty($ots)) {
                                    foreach ($ots as $ot) { ?>
                                        <option value="<?php echo $ot->code; ?>"><?php echo $ot->be_display; ?></option>
                                    <?php }} ?>
                            </select>
                        </div>
                        <div id="editSDE" class="hidden">
                            <label class="mt-3">Select an option:</label>
                            <select name="editOutType_SDE" class="form-control" id="OutType_SDE">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_SDE");
                                if (is_array($ots) && !empty($ots)) {
                                    foreach ($ots as $ot) { ?>
                                        <option value="<?php echo $ot->code; ?>"><?php echo $ot->be_display; ?></option>
                                    <?php }} ?>
                            </select>
                        </div>
                        <div id="editVOL" class="hidden">
                            <label class="mt-3">Select an option:</label>
                            <select name="editOutType_VOL" class="form-control" id="OutType_VOL">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_VOL");
                                if (is_array($ots) && !empty($ots)) {
                                    foreach ($ots as $ot) { ?>
                                        <option value="<?php echo $ot->code; ?>"><?php echo $ot->be_display; ?></option>
                                    <?php }} ?>
                            </select>
                        </div>
                        <label class="mt-3">Start Date:</label>
                        <input name="editOutStartDate" type="date" class="form-control" id="OutStartDate">

                        <input type="text" id="recordID" name="recordID" value="" hidden>

                        <button type="submit" class="btn btn-md btn-success mt-4" name="editDestination" value="editDestination">Edit Destination</button>

                        <button type="button" class="btn btn-md btn-danger mt-4" id="cancelEdit">Cancel</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="col-12">
                    <h4 class="card-title section_title">Destination Records</h4>
                    <div class="mb-4">
                        <label class="mb-0"><strong>Time Remaining on Final Progression Payment: </strong></label>
                        <div class="timeBar">
                            <div class="timePercent <?php echo $bar_color_class; ?>" style="width: <?php echo $progress_percentage; ?>%;"></div>
                        </div>
                        <div class="timeLabels d-flex justify-content-between">
                            <div class="timeLabel"><?php echo date("jS F Y", strtotime($earliest_start_date)); ?></div>
                            <div class="timeLabel"><?php echo date("jS F Y", strtotime($end_date)); ?></div>
                        </div>
                    </div>

                    <?php
                    $drs = $scdb->get_results("SELECT * FROM destination WHERE leadID = '" . $cus['ID'] . "' ORDER BY ID ASC");
                    foreach ($drs as $dr) {
                        $outType = $scdb->get_results(
                            "SELECT * FROM ilr_OutType WHERE code = '" . $dr->OutType . "'",
                            ARRAY_A
                        )[0];
                        $outCode = $scdb->get_results(
                            "SELECT * FROM ilr_OutType_" . $dr->OutType . " WHERE code = '" . $dr->OutCode . "'",
                            ARRAY_A
                        )[0];
                    ?>
                        <div class="ilr_aim_bg mb-4">
                            <p style="border-bottom:1px dashed">
                                <strong>Outcome Type: </strong>
                                <span class="ml-4"><?php echo $outType['be_display'] ?? htmlspecialchars($dr->OutType); ?></span>
                            </p>

                            <?php if ($dr->OutType == 'EMP') { ?>
                                <p class="mt-1" style="border-bottom:1px dashed">
                                    <strong>Employer: </strong>
                                    <span class="ml-4"><?php echo htmlspecialchars($dr->employer); ?></span>
                                </p>
                                <p class="mt-1" style="border-bottom:1px dashed">
                                    <strong>Employer Postcode: </strong>
                                    <span class="ml-4"><?php echo htmlspecialchars($dr->employerPostcode); ?></span>
                                </p>
                                <p class="mt-1" style="border-bottom:1px dashed">
                                    <strong>Sector: </strong>
                                    <span class="ml-4"><?php echo htmlspecialchars($dr->sector); ?></span>
                                </p>
                                <p class="mt-1" style="border-bottom:1px dashed">
                                    <strong>Hours: </strong>
                                    <span class="ml-4"><?php echo htmlspecialchars($dr->hours); ?></span>
                                </p>
                                <p class="mt-1" style="border-bottom:1px dashed">
                                    <strong>Contract Type: </strong>
                                    <span class="ml-4"><?php echo htmlspecialchars($dr->contractType); ?></span>
                                </p>
                            <?php } ?>

                            <p class="mt-1" style="border-bottom:1px dashed">
                                <strong>Option: </strong>
                                <span class="ml-4"><?php echo $outCode['be_display'] ?? htmlspecialchars($dr->OutCode); ?></span>
                            </p>
                            <p class="mt-1" style="border-bottom:1px dashed">
                                <strong>Start Date: </strong>
                                <span class="ml-4"><?php echo !empty($dr->OutStartDate) ? date('d-m-Y', strtotime($dr->OutStartDate)) : ''; ?></span>
                            </p>
                            <p class="mt-1" style="border-bottom:1px dashed">
                                <strong>Collected Date: </strong>
                                <span class="ml-4"><?php echo !empty($dr->OutCollDate) ? date('d-m-Y', strtotime($dr->OutCollDate)) : ''; ?></span>
                            </p>
                            <?php if (!empty($dr->signature)) { ?>
                                <p class="mt-1">
                                    <strong>Signature:</strong>
                                </p>
                                <p>
                                    <img src="<?php echo htmlspecialchars($dr->signature); ?>"
                                        alt="Signature"
                                        style="max-width: 300px; height: auto;">
                                </p>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            function formatDateForInput(dateStr) {
                var date = new Date(dateStr);
                var year = date.getFullYear();
                var month = ("0" + (date.getMonth() + 1)).slice(-2);
                var day = ("0" + date.getDate()).slice(-2);
                return `${year}-${month}-${day}`;
            }

            $('.edit-destination').on('click', function() {
                var recordId = $(this).data('record-id');
                console.log('clicked');

                $.ajax({
                    url: 'get_destination_data.php',
                    type: 'GET',
                    data: {
                        destinationID: recordId
                    },
                    success: function(response) {
                        try {
                            var data = JSON.parse(response);
                            console.log(data);

                            $('#editOutType').val(data.OutType);

                            if (data.OutType == 'EDU') {
                                $("#editEDU").removeClass('hidden');
                                $('#OutType_EDU').val(data.OutCode);
                            } else {
                                $("#editEDU").addClass('hidden');
                            }

                            if (data.OutType == 'EMP') {
                                $("#editEMP").removeClass('hidden');
                                $('#OutType_EMP').val(data.OutCode);  // Set OutCode for EMP
                            } else {
                                $("#editEMP").addClass('hidden');
                            }

                            if (data.OutType == 'GAP') {
                                $("#editGAP").removeClass('hidden');
                                $('#OutType_GAP').val(data.OutCode);  // Set OutCode for GAP
                            } else {
                                $("#editGAP").addClass('hidden');
                            }

                            if (data.OutType == 'NPE') {
                                $("#editNPE").removeClass('hidden');
                                $('#OutType_NPE').val(data.OutCode);  // Set OutCode for NPE
                            } else {
                                $("#editNPE").addClass('hidden');
                            }

                            if (data.OutType == 'OTH') {
                                $("#editOTH").removeClass('hidden');
                                $('#OutType_OTH').val(data.OutCode);  // Set OutCode for OTH
                            } else {
                                $("#editOTH").addClass('hidden');
                            }

                            if (data.OutType == 'SDE') {
                                $("#editSDE").removeClass('hidden');
                                $('#OutType_SDE').val(data.OutCode);  // Set OutCode for SDE
                            } else {
                                $("#editSDE").addClass('hidden');
                            }

                            if (data.OutType == 'VOL') {
                                $("#editVOL").removeClass('hidden');
                                $('#OutType_VOL').val(data.OutCode);  // Set OutCode for VOL
                            } else {
                                $("#editVOL").addClass('hidden');
                            }
                            
                            $('#OutStartDate').val(formatDateForInput(data.OutStartDate));
                            $('#recordID').val(recordId);
                            $('#add-destination-card').hide();
                            $('#edit-destination-card').show();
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
                $('#OutType').val('');
                $('#OutType_EDU').val('');
                $('#OutType_EMP').val('');
                $('#OutType_GAP').val('');
                $('#OutType_NPE').val('');
                $('#OutType_OTH').val('');
                $('#OutType_SDE').val('');
                $('#OutType_VOL').val('');
                $('#OutStartDate').val('');
                $('#edit-destination-card').hide();
                $('#add-destination-card').show();
            });
        });
    </script>
</div>