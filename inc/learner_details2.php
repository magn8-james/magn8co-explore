<style>
    .grid {
        column-count: 2;
    }

    .grid-item {
        margin: 0;
        display: grid;
        grid-template-rows: 1fr auto;
        break-inside: avoid;
    }
</style>
<?php
$pages = [];
$onboardingPages = $scdb->get_results("SELECT * FROM onboardingPages WHERE active = 1;");
foreach ($onboardingPages as $onboardingPage) {
    $onboardingPage ? array_push($pages, $onboardingPage->title) : null;
}

$picsExport = $scdb->get_row("SELECT * FROM pics_export WHERE leadID = '" . $cus['ID'] . "';");
?>
<div class="row mt-4">
    <div class="col-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex section_title align-items-centre justify-content-md-between mt-0">
                    <h4 class="card-title mb-0">
                        <div><i class="fas fa-id-badge mr-3"></i>Learner Details</div>
                    </h4>
                    <?php
                    if ($aul != 17) {
                    ?>
                        <a href="init-assessment.php?id=<?php echo $cus['ID']; ?>&target=contact-details"
                            title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>
                    <?php
                    }
                    ?>
                </div>

                <?php
                $asc = $scdb->get_results("SELECT * FROM onboarding_contact_details WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                $add = $scdb->get_results("SELECT * FROM onboarding_address WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                $webLeads = $scdb->get_results("SELECT * FROM leads WHERE ID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                $title = getTitle($asc['titleID']);
                $oec = $scdb->get_results("SELECT * FROM onboarding_equal_opportunities WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                $eth = $scdb->get_results("SELECT * FROM ilr_ethnicity WHERE code = '" . $oec['ethnicity'] . "'", ARRAY_A)[0];
                $lldd = $scdb->get_results("SELECT * FROM onboarding_lldd_health WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                $ahps = $scdb->get_results("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $cus['ID'] . "'");
                ?>

                <hr class="mt-2 mb-0">
                <div class="row align-items-center py-2">
                    <div class="col-4">
                        <strong>Name:</strong>
                    </div>
                    <div class="col-8 d-flex justify-content-end">
                        <?php echo $title['title'] . " " . stripslashes($cus['firstName'] . " " . $cus['lastName']); ?>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row align-items-center py-2">
                    <div class="col-4">
                        <strong>Email:</strong>
                    </div>
                    <div class="col-8 d-flex justify-content-end">
                        <a href="mailto:<?php echo stripslashes($cus['emailAddress']); ?>"><?php echo stripslashes($cus['emailAddress']); ?></a>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row align-items-center py-2">
                    <div class="col-4">
                        <strong>Mobile:</strong>
                    </div>
                    <div class="col-8 d-flex justify-content-end">
                        <?php echo $asc['mobileTel'] ? $asc['mobileTel'] : 'Unknown'; ?>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row align-items-center py-2">
                    <div class="col-4">
                        <strong>DOB:</strong>
                    </div>
                    <div class="col-8 d-flex justify-content-end">
                        <?php echo $asc['dob'] ? date('jS F Y', strtotime($asc['dob'])) : 'Unknown'; ?>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row align-items-center py-2">
                    <div class="col-4">
                        <strong>Gender:</strong>
                    </div>
                    <div class="col-8 d-flex justify-content-end">
                        <?php
                        if ($asc['gender'] && $asc['gender'] != "") {
                            echo $asc['gender'] == "M" ? "Male" : "Female";
                        } else {
                            echo "Unknown";
                        }
                        ?>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row align-items-center py-2">
                    <div class="col-4">
                        <strong>Ethnicity:</strong>
                    </div>
                    <div class="col-8 d-flex justify-content-end">
                        <?php echo $eth['be_display'] ? $eth['be_display'] : "Unknown"; ?>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row align-items-center py-2">
                    <div class="col-4">
                        <strong>Postcode:</strong>
                    </div>
                    <div class="col-8 d-flex justify-content-end">
                        <?php echo $add['postcode'] ? $add['postcode'] : "Unknown"; ?>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row align-items-center py-2">
                    <div class="col-4">
                        <strong>ULN:</strong>
                    </div>
                    <div class="col-8 d-flex justify-content-end">
                        <?php echo $asc['ulNumber'] ? $asc['ulNumber'] : "Unknown"; ?>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row align-items-center py-2">
                    <div class="col-4">
                        <strong>LRN:</strong>
                    </div>
                    <div class="col-8 d-flex justify-content-end">
                        <?php echo $cus['ID'] ? $cus['ID'] : "Unknown"; ?>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row align-items-center py-2">
                    <div class="col-4">
                        <strong>FLG ID:</strong>
                    </div>
                    <div class="col-8 d-flex justify-content-end">
                        <?php echo $asc['flgID'] ? $asc['flgID'] : "Unknown"; ?>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row align-items-center py-2">
                    <div class="col-4">
                        <strong>NI Number:</strong>
                    </div>
                    <div class="col-8 d-flex justify-content-end">
                        <?php echo $asc['niNumber'] ? $asc['niNumber'] : "Unknown"; ?>
                    </div>
                </div>
                <hr class="my-0">
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="d-flex section_title align-items-centre justify-content-md-between mt-0">
                    <h4 class="card-title mb-0">
                        <div><i class="fas fa-id-badge mr-3"></i>Learner Options</div>
                    </h4>
                </div>
                <hr class="mt-2 mb-0">
                <div class="row align-items-center py-2">
                    <div class="col-4">
                        <strong>Learner Status:</strong>
                    </div>
                    <div class="col-8 d-flex justify-content-end">
                        <select name="status" class="form-control" id="status">
                            <?php
                            $statuses = $scdb->get_results("SELECT * FROM status WHERE active = 1 ORDER BY status ASC");
                            $userDepts = unserialize($scdb->get_var("SELECT departments FROM admin_users WHERE userID = '" . $auid . "';"));
                            foreach ($statuses as $stat) {
                                $statDepts = unserialize($stat->depts);
                                $statDepts = is_array($statDepts) ? $statDepts : [];
                                foreach ($userDepts as $dpt) {
                                    if (in_array($dpt, $statDepts)) {
                            ?>
                                        <option value="<?php echo $stat->ID; ?>" <?php if ($stat->ID == $cus['status']) { ?>selected<?php } ?>><?php echo $stat->status; ?></option>
                            <?php
                                        break;
                                    }
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row align-items-center py-2">
                    <div class="col-4">
                        <strong>Learner Owner:</strong>
                    </div>
                    <div class="col-8 d-flex justify-content-end">
                        <select name="owner" class="form-control" id="owner">
                            <option value="">--- Please Select ---</option>
                            <?php
                            $allStaff = $scdb->get_results("SELECT * FROM admin_users ;");
                            foreach ($allStaff as $staff) {
                                $depts = unserialize($staff->departments);
                                $depts = is_array($depts) ? $depts : [];
                                if (in_array(27, $depts)) {
                            ?>
                                    <option value="<?php echo $staff->userID; ?>" <?php echo $staff->userID == $cus['resourceID'] ? "selected" : null; ?>>
                                        <?php echo $staff->firstName . " " . $staff->lastName; ?>
                                    </option>
                            <?php
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row align-items-center py-2">
                    <div class="col-4">
                        <strong>Learner Careers Coach:</strong>
                    </div>
                    <div class="col-8 d-flex justify-content-end">
                        <select name="careersCoach" class="form-control" id="careersCoach">
                            <option value="">--- Please Select ---</option>
                            <?php
                            $allStaff = $scdb->get_results("SELECT * FROM admin_users;");
                            foreach ($allStaff as $staff) {
                                $departments = unserialize($staff->departments);
                                $departments = is_array($departments) ? $departments : [];
                                if (is_array($departments) && in_array(29, $departments)) {
                            ?>
                                    <option value="<?php echo $staff->userID; ?>" <?php echo $staff->userID == $cus['careersCoach'] ? "selected" : null; ?>><?php echo $staff->firstName . " " . $staff->lastName; ?></option>
                            <?php
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row align-items-center py-2">
                    <div class="col-4">
                        <strong>Employer:</strong>
                    </div>
                    <div class="col-8 d-flex justify-content-end">
                        <select name="employer" class="form-control" id="employer">
                            <option value="" selected>--- Please Select ---</option>
                            <?php
                            $employers = $scdb->get_results("SELECT * FROM employers ORDER BY companyName ASC");
                            foreach ($employers as $emp) {
                            ?>
                                <option value="<?php echo $emp->ID; ?>" <?php if ($emp->ID == $cus['employerID']) { ?>selected<?php } ?>><?php echo $emp->companyName; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row align-items-center py-2">
                    <div class="col-4">
                        <strong>Learner Location:</strong>
                    </div>
                    <div class="col-8 d-flex justify-content-end">
                        <select name="learnerLocation" class="form-control" id="learnerLocation">
                            <option value="" selected>--- Please Select ---</option>
                            <?php
                            $areas = $scdb->get_col("SELECT DISTINCT(learnerLocation) FROM leads WHERE gravityFormLead = 1 AND learnerLocation != '' ORDER BY learnerLocation ASC");
                            foreach ($areas as $area) {
                            ?>
                                <option value="<?php echo $area; ?>" <?php if ($area == $cus['learnerLocation']) { ?>selected<?php } ?>><?php echo $area; ?></option>
                            <?php
                            }
                            ?>
                            <option value="North East Midlands" <?php echo $cus['learnerLocation'] == 'North East Midlands' ? 'selected' : null; ?>>North East Midlands</option>
                        </select>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row align-items-center py-2">
                    <div class="col-4">
                        <strong>Course Interest:</strong>
                    </div>
                    <div class="col-8 d-flex justify-content-end">
                        <select name="courseInterest" class="form-control" id="courseInterest">
                            <option value="" selected>--- Please Select ---</option>
                            <?php
                            $types = $scdb->get_col("SELECT DISTINCT(courseChosen) FROM leads");
                            foreach ($types as $type) {
                                $displayName = $scdb->get_var("SELECT name FROM course_interests WHERE ID = '" . $type . "';");
                                if ($displayName != "" && $displayName != NULL) {
                            ?>
                                    <option value="<?php echo $type; ?>" <?php echo $cus['courseChosen'] == $type ? "selected" : null; ?>><?php echo $displayName; ?></option>
                            <?php
                                }
                            }
                            ?>
                            <option value="684" <?php echo $cus['courseChosen'] == '684' ? 'selected' : null; ?>>L2 Certificate in Cyber Security</option>
                            <option value="685" <?php echo $cus['courseChosen'] == '685' ? 'selected' : null; ?>>L2 Certificate in Understanding Coding</option>
                            <option value="686" <?php echo $cus['courseChosen'] == '686' ? 'selected' : null; ?>>L2 Certificate in Digital Skills for Work</option>
                            <option value="687" <?php echo $cus['courseChosen'] == '687' ? 'selected' : null; ?>>L2 Certificate in Data</option>
                            <option value="688" <?php echo $cus['courseChosen'] == '688' ? 'selected' : null; ?>>L3 Certificate in Data</option>
                            <option value="689" <?php echo $cus['courseChosen'] == '689' ? 'selected' : null; ?>>Business Data Analytics</option>
                            <option value="690" <?php echo $cus['courseChosen'] == '690' ? 'selected' : null; ?>>Infrastructure Technician</option>
                        </select>
                    </div>
                </div>
                <hr class="my-0">
                <div class="row align-items-center py-2">
                    <div class="col-4">
                        <strong>Do Not Export:</strong>
                    </div>
                    <div class="col-8 d-flex justify-content-end">
                        <select name="dne" class="form-control" id="dne">
                            <option value="EXPORT" selected>Export</option>
                            <option value="DO NOT EXPORT" <?php echo $picsExport->doNotExportTag == "DO NOT EXPORT" ? 'selected' : null; ?>>Do Not Export</option>
                        </select>
                    </div>
                </div>
                <hr class="my-0">
                <button type="submit" class="btn btn-success btn-md mt-4" value="update_learner_options" name="update_learner_options" id="update_learner_options">
                    Save Changes
                </button>
            </div>
        </div>

        <script>
            $('#update_learner_options').click(function() {
                $('#update_learner_options').html('Saving...');
                $('#update_learner_options').attr('disabled', true);
                $.ajax({
                    type: 'POST',
                    url: 'update-learner-options.php',
                    data: {
                        learnerID: '<?php echo $cus['ID']; ?>',
                        status: $('#status').val(),
                        owner: $('#owner').val(),
                        careersCoach: $('#careersCoach').val(),
                        employer: $('#employer').val(),
                        learnerLocation: $('#learnerLocation').val(),
                        courseInterest: $('#courseInterest').val(),
                        dne: $('#dne').val()
                    },
                    success: function(response) {
                        $('#update_learner_options').html('Save Changes');
                        $('#update_learner_options').attr('disabled', false);
                    },
                    error: function(response) {
                        console.error(response);
                    }
                });
            });
            /*
            $(document).on("change", "#status", function() {
                let statusID = $(this).val();

                $.ajax({
                    type: 'POST',
                    url: 'update-learner-status.php',
                    data: {
                        learnerID: '<?php echo $cus['ID']; ?>',
                        statusID: statusID
                    },
                    success: function(response) {
                        console.log("YES");
                    }
                });
            });

            $(document).on("change", "#learnerLocation", function() {
                let location = $(this).val();

                $.ajax({
                    type: 'POST',
                    url: 'update-learner-location.php',
                    data: {
                        learnerID: '<?php echo $cus['ID']; ?>',
                        location: location
                    },
                    success: function(response) {
                        console.log("YES");
                    }
                });
            });

            $(document).on("change", "#courseInterest", function() {
                let interestID = $(this).val();

                $.ajax({
                    type: 'POST',
                    url: 'update-learner-course-interest.php',
                    data: {
                        learnerID: '<?php echo $cus['ID']; ?>',
                        interestID: interestID
                    },
                    success: function(response) {
                        console.log("YES");
                    }
                });
            });

            $(document).on("change", "#owner", function() {
                let userID = $(this).val();

                $.ajax({
                    type: 'POST',
                    url: 'update-learner-owner.php',
                    data: {
                        learnerID: '<?php echo $cus['ID']; ?>',
                        userID: userID
                    },
                    success: function(response) {
                        console.log("YES");
                    }
                });
            });

            $(document).on("change", "#careersCoach", function() {
                let userID = $(this).val();

                $.ajax({
                    type: 'POST',
                    url: 'update-learner-careers-coach.php',
                    data: {
                        learnerID: '<?php echo $cus['ID']; ?>',
                        userID: userID
                    },
                    success: function(response) {
                        console.log("YES");
                    }
                });
            });

            $(document).on("change", "#employer", function() {
                let employerID = $(this).val();

                $.ajax({
                    type: 'POST',
                    url: 'update-learner-employer.php',
                    data: {
                        learnerID: '<?php echo $cus['ID']; ?>',
                        employerID: employerID
                    },
                    success: function(response) {
                        console.log("YES");
                    }
                });
            });

            $(document).on("change", "#dne", function() {
                let dneVal = $(this).val();

                $.ajax({
                    type: 'POST',
                    url: 'update-learner-dne.php',
                    data: {
                        learnerID: '<?php echo $cus['ID']; ?>',
                        dneVal: dneVal
                    },
                    success: function(response) {
                        console.log("YES");
                    }
                });
            });
            */
        </script>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title">Flags</h4>
                <?php
                $flags = $scdb->get_results("SELECT * FROM flags WHERE subjectID = '" . $cus['ID'] . "' AND subjectType = 'learner';");
                if (is_array($flags) && count($flags) > 0) {
                ?>
                    <div class="row">
                        <div class="col-7">
                            <strong>Current Flags</strong>
                        </div>
                        <div class="col-5">
                            <strong>Time flagged</strong>
                        </div>
                    </div>
                    <?php
                    foreach ($flags as $flag) {
                        $flagType = $scdb->get_row("SELECT * FROM flag_types WHERE ID = '" . $flag->flagType . "';");
                        switch ($flagType->severity) {
                            case 1:
                                $colour = "#339933";
                                break;
                            case 2:
                                $colour = "#FF5000";
                                break;
                            case 3:
                                $colour = "#993333";
                                break;
                        }
                    ?>
                        <hr class="my-2">
                        <div class="row">
                            <div class="col-7" style="color: <?php echo $colour; ?>">
                                <?php echo $flagType->name; ?>
                            </div>
                            <div class="col-5" style="color: <?php echo $colour; ?>">
                                <?php echo date("jS F \a\\t H:i", $flag->flagTime); ?>
                            </div>
                        </div>
                    <?php
                    }
                } else {
                    ?>
                    <div class="text-center">This Learner has no flags.</div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
    <div class="grid col-8">
        <div class="grid-item">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title">Learner Information</h4>
                    <hr class="my-0">
                    <div class="row align-items-center py-2">
                        <div class="col-4">
                            <strong>Event Attended:</strong>
                        </div>
                        <div class="col-8 d-flex justify-content-end">
                            <?php echo $cus['event'] ? $cus['event'] : "Unknown"; ?>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row align-items-center py-2">
                        <div class="col-4">
                            <strong>Initial Meeting:</strong>
                        </div>
                        <div class="col-8 d-flex justify-content-end">
                            <?php echo $cus['data11'] ? $cus['data11'] : "Unknown"; ?>
                        </div>
                    </div>
                    <hr class="my-0">
                </div>
            </div>
        </div>
        <div class="grid-item">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title">Do Not Export Details</h4>
                    <div class="row align-items-center py-2">
                        <div class="col-4">
                            <strong>Embed URL:</strong>
                        </div>
                        <div class="col-8 d-flex justify-content-end">
                            <?php echo $picsExport->doNotExportReason ? $picsExport->doNotExportReason : 'Unknown'; ?>
                        </div>
                    </div>
                    <hr class="my-0">
                </div>
            </div>
        </div>
        <div class="grid-item">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title">Source Details</h4>
                    <?php
                    $sourceInfo = $scdb->get_row("SELECT * FROM lead_tracking WHERE leadID = '" . $cus['ID'] . "';");
                    ?>
                    <hr class="my-0">
                    <div class="row align-items-center py-2">
                        <div class="col-4"><strong>Referral URL:</strong></div>
                        <div class="col-8 d-flex justify-content-end wrap-text" style="word-break: break-all;">
                            <?php echo $sourceInfo->referralURL ? $sourceInfo->referralURL : 'Unknown'; ?>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row align-items-center py-2">
                        <div class="col-4"><strong>utmID:</strong></div>
                        <div class="col-8 d-flex justify-content-end">
                            <?php echo $sourceInfo->utmID ? $sourceInfo->utmID : 'Unknown'; ?>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row align-items-center py-2">
                        <div class="col-4"><strong>utmSource:</strong></div>
                        <div class="col-8 d-flex justify-content-end">
                            <?php echo $sourceInfo->utmSource ? $sourceInfo->utmSource : 'Unknown'; ?>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row align-items-center py-2">
                        <div class="col-4"><strong>utmCampaign:</strong></div>
                        <div class="col-8 d-flex justify-content-end">
                            <?php echo $sourceInfo->utmCampaign ? $sourceInfo->utmCampaign : 'Unknown'; ?>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="row align-items-center py-2">
                        <div class="col-4"><strong>utmTerm:</strong></div>
                        <div class="col-8 d-flex justify-content-end">
                            <?php echo $sourceInfo->utmTerm ? $sourceInfo->utmTerm : 'Unknown'; ?>
                        </div>
                    </div>
                    <hr class="my-0">
                </div>
            </div>
        </div>
        <?php
        if (in_array("Residence Eligibility", $pages)) {
        ?>
            <div class="grid-item">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex section_title align-items-centre justify-content-md-between">
                            <h4 class="card-title mb-0">
                                <div>Residence Eligibility</div>
                            </h4>
                        </div>
                        <?php
                        $are = $scdb->get_results("SELECT * FROM onboarding_residence_eligibility WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                        ?>
                        <hr class="mt-2 mb-0">
                        <div class="row align-items-center py-2">
                            <div class="col-4">
                                <strong>British or EEA Citizen:</strong>
                            </div>
                            <div class="col-8 d-flex justify-content-end">
                                <?php echo $are['ukNational'] ? $are['ukNational'] : "Unknown"; ?>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="row align-items-center py-2">
                            <div class="col-4">
                                <strong>Nationality:</strong>
                            </div>
                            <div class="col-8 d-flex justify-content-end">
                                <?php echo $are['nationality'] ? $are['nationality'] : "Unknown"; ?>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="row align-items-center py-2">
                            <div class="col-4">
                                <strong>VISA Status:</strong>
                            </div>
                            <div class="col-8 d-flex justify-content-end">
                                <?php echo $cus['visaStatus'] ? $cus['visaStatus'] : "Unknown"; ?>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="row align-items-center py-2">
                            <div class="col-4">
                                <strong>Right to work:</strong>
                            </div>
                            <div class="col-8 d-flex justify-content-end">
                                <?php echo $are['RightToWork'] ? $are['RightToWork'] : "Unknown"; ?>
                            </div>
                        </div>
                        <hr class="my-0">
                    </div>
                </div>
            </div>
        <?php
        }
        if (in_array("Emergency Contact", $pages)) {
        ?>
            <div class="grid-item">
                <div class="card">
                    <div class="card-body">
                        <div class="row section_title align-items-centre justify-content-md-between">
                            <h4 class="card-title mb-0">
                                <div><i class="fas fa-id-badge mr-3"></i> Emergency Contacts</div>
                            </h4>
                            <?php
                            if ($aul != 17) {
                            ?>
                                <a href="init-assessment.php?id=<?php echo $cus['ID']; ?>&target=emergency-contact"
                                    title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>
                            <?php
                            }
                            ?>
                        </div>

                        <?php
                        $ecd = $scdb->get_results("SELECT * FROM onboarding_emergency_contact WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                        if (!$ecd) {
                            echo "<p class='mt-3'>No details supplied.</p>";
                        } else {
                        ?>
                            <h4 class="mt-3"><strong><?php echo $ecd['firstName'] . " " . $ecd['lastName']; ?></strong></h4>

                            <p class="mt-3">
                                <i class="fas fa-phone mr-3"></i> <?php echo $ecd['tel']; ?>
                            </p>
                            <p class="mt-3">
                                <i class="fas fa-home"></i> <strong>Address</strong><br>
                                <?php
                                if ($ecd['line2'] != '') {
                                    $add2 = ',<br>' . $ecd['line2'];
                                } else {
                                    $add2 = '';
                                }
                                if ($ecd['line3'] != '') {
                                    $add3 = ',<br>' . $ecd['line3'];
                                } else {
                                    $add3 = '';
                                }
                                if ($ecd['postcode'] != '') {
                                    $postcode = ',<br>' . $ecd['postcode'];
                                } else {
                                    $postcode = '';
                                }
                                echo $ecd['line1'] . $add2 . $add3 . $postcode; ?>
                            </p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        <?php
        }
        if (in_array("Other Courses", $pages)) {
        ?>
            <div class="grid-item">
                <div class="card">
                    <div class="card-body">
                        <div class="row section_title align-items-centre justify-content-md-between">
                            <h4 class="card-title mb-0">
                                <div>Other Courses</div>
                            </h4>
                            <?php
                            if ($aul != 17) {
                            ?>
                                <a href="init-assessment.php?id=<?php echo $cus['ID']; ?>&target=other-courses" title="Edit Learner"
                                    class="white"><i class="fas fa-pencil-alt fa-md"></i></a>
                            <?php
                            }
                            ?>
                        </div>
                        <?php
                        $aoc = $scdb->get_results("SELECT * FROM onboarding_other_courses WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                        if (!$aoc) {
                            echo "<p class='mt-3'>No details supplied.</p>";
                        } else {
                        ?>
                            <p class="mt-3">
                                <strong>Are you currently enrolled on a training course / working towards a qualification?</strong>
                            </p>
                            <?php
                            if ($aoc['value'] == 0) {
                                echo "<p>No</p>";
                            } else {
                                echo "<p>Yes</p><p>" . $aoc['details'] . "</p>";
                            }
                            ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
        <?php
        }
        if (in_array("Criminal Convictions", $pages)) {
        ?>
            <div class="grid-item">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex section_title align-items-centre justify-content-md-between">
                            <h4 class="card-title mb-0">
                                <div><i class="fas fa-id-badge mr-3"></i> Criminal Convictions</div>
                            </h4>
                        </div>
                        <?php
                        $cc = $scdb->get_results("SELECT * FROM onboarding_criminal_convictions WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                        ?>
                        <hr class="my-0">
                        <div class="row align-items-center py-2">
                            <div class="col-6">
                                <strong>Unspent Criminal Convictions:</strong>
                            </div>
                            <div class="col-6 d-flex justify-content-end">
                                <?php
                                if ($cc['hasConvictions']) {
                                    echo $cc['hasConvictions'] == 1 ? "Yes" : "No";
                                } else {
                                    echo "Unknown";
                                }
                                ?>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="row align-items-center py-2">
                            <div class="col-6">
                                <strong>Contact Offender Manager:</strong>
                            </div>
                            <div class="col-6 d-flex justify-content-end">
                                <?php
                                if ($cc['hasConvictions']) {
                                    if ($cc['hasConvictions'] == 1) {
                                        echo $cc['RSLConsent'] == 1 ? "Consented" : "Not consented";
                                    } else {
                                        echo "Not Applicable";
                                    }
                                } else {
                                    echo "Unknown";
                                }
                                ?>
                            </div>
                        </div>
                        <hr class="my-0">
                    </div>
                </div>
            </div>
        <?php
        }
        if (in_array("Employment", $pages)) {
        ?>
            <div class="grid-item">
                <div class="card">
                    <div class="card-body">
                        <div class="row section_title align-items-centre justify-content-md-between">
                            <h4 class="card-title mb-0">
                                <div>Employment Status</div>
                            </h4>
                            <?php
                            if ($aul != 17) {
                            ?>
                                <a href="init-assessment.php?id=<?php echo $cus['ID']; ?>&target=employment" title="Edit Learner"
                                    class="white"><i class="fas fa-pencil-alt fa-md"></i></a>
                            <?php
                            }
                            ?>
                        </div>
                        <?php
                        $et = $scdb->get_results("SELECT * FROM onboarding_employment WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                        $emt = $scdb->get_results("SELECT * FROM ilr_EmpStat WHERE code = '" . $et['employmentCode'] . "'", ARRAY_A)[0];
                        $ue = $scdb->get_results("SELECT * FROM onboarding_unemployed WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                        $emp = $scdb->get_results("SELECT * FROM onboarding_employed WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                        $uel = $scdb->get_results("SELECT * FROM ilr_ESMType_LOU WHERE code = '" . $ue['unemploymentLength'] . "'", ARRAY_A)[0];
                        $ben = $scdb->get_results("SELECT * FROM ilr_ESMType_BSI WHERE code = '" . $ue['benefits'] . "'", ARRAY_A)[0];
                        ?>
                        <p class="mt-3 row_border"><strong class="mr-3">Employment Status:
                            </strong><br><?php echo $emt['be_display']; ?></p>

                        <?php if ($et['employmentCode'] == 10) { ?>

                            <p class="mt-3 row_border"><strong class="mr-3">Hours per week: </strong><br>
                                <?php echo $emp['hoursWorked'] == 1 ? '0 - 10 hours per week' : null; ?>
                                <?php echo $emp['hoursWorked'] == 2 ? '11 - 20 hours per week' : null; ?>
                                <?php echo $emp['hoursWorked'] == 3 ? '21 - 30 hours per week' : null; ?>
                                <?php echo $emp['hoursWorked'] == 4 ? '31 hours or more per week' : null; ?>
                            </p>
                            <p class="mt-3 row_border"><strong class="mr-3">Employed for: </strong><br>
                                <?php echo $emp['employmentLength'] == 5 ? 'Up to 3 months' : null; ?>
                                <?php echo $emp['employmentLength'] == 6 ? '4 - 6 months' : null; ?>
                                <?php echo $emp['employmentLength'] == 7 ? '7 - 12 months' : null; ?>
                                <?php echo $emp['employmentLength'] == 8 ? '12+ months' : null; ?>
                            </p>
                            <p class="mt-3 row_border"><strong class="mr-3">Risk of Redundancy: </strong><br>
                                <?php if ($emp['redundancy'] > 0) {
                                    echo "Yes";
                                } else {
                                    echo "No";
                                } ?>
                            </p>
                        <?php } ?>

                        <?php if ($et['employmentCode'] == 11 || $et['employmentCode'] == 12) { ?>

                            <p class="mt-3"><strong class="mr-3">How long unemployed: </strong><br>
                                <?php echo $ue['unemploymentLength'] == 1 ? 'Less than 6 months' : null; ?>
                                <?php echo $ue['unemploymentLength'] == 2 ? '6-11 months' : null; ?>
                                <?php echo $ue['unemploymentLength'] == 3 ? '12-23 months' : null; ?>
                                <?php echo $ue['unemploymentLength'] == 4 ? '24-35 months' : null; ?>
                                <?php echo $ue['unemploymentLength'] == 5 ? '36 months or more' : null; ?>
                            </p>
                            <p class="mt-3"><strong class="mr-3">Benefits Claimed: </strong><br><?php echo $ben['be_display']; ?>
                            </p>
                            <?php if ($ue['benefits'] == 4) {
                                if ($ue['usType'] == "'Singl" || $ue['usType'] == 'Single') {
                                    $ut = 'Single';
                                } else {
                                    $ut = 'None Selected';
                                }
                            ?>
                                <p class="mt-3"><strong class="mr-3">Type of Universal Credit: </strong><br> <?php echo $ut; ?></p>
                        <?php }
                        } ?>
                    </div>
                </div>
            </div>
        <?php
        }
        if (in_array("Personal Goals", $pages)) {
        ?>
            <div class="grid-item">
                <div class="card">
                    <div class="card-body">
                        <div class="row section_title align-items-centre justify-content-md-between">
                            <h4 class="card-title mb-0">
                                <div><i class="fas fa-id-badge mr-3"></i> Personal Goals</div>
                            </h4>
                            <?php
                            if ($aul != 17) {
                            ?>
                                <a href="init-assessment.php?id=<?php echo $cus['ID']; ?>&target=personal-goals"
                                    title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>
                            <?php
                            }
                            ?>
                        </div>
                        <?php
                        $opg = $scdb->get_results("SELECT * FROM onboarding_personal_goals WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                        ?>
                        <p class="mt-3">
                            <?php echo $opg['personalGoals']; ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php
        }
        if (in_array("Prior Attainments", $pages)) {
        ?>
            <div class="grid-item">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex section_title align-items-centre justify-content-md-between">
                            <h4 class="card-title mb-0">
                                <div>Prior Attainment</div>
                            </h4>
                        </div>
                        <?php
                        $pa = $scdb->get_results("SELECT * FROM onboarding_prior_attainments WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                        ?>
                        <hr class="mt-2 mb-0">
                        <div class="row align-items-center py-2">
                            <div class="col-4">
                                <strong>Highest Qualification:</strong>
                            </div>
                            <div class="col-8 d-flex justify-content-end">
                                <?php
                                if ($pa['maxLevel']) {
                                    switch ($pa['maxLevel']) {
                                        case "1":
                                            echo "Entry level";
                                            break;
                                        case "2":
                                            echo "Level 1";
                                            break;
                                        case "3":
                                            echo "Level 2";
                                            break;
                                        case "4":
                                            echo "Full Level 2";
                                            break;
                                        case "5":
                                            echo "Level 3";
                                            break;
                                        case "6":
                                            echo "Full Level 3";
                                            break;
                                        case "7":
                                            echo "Level 4";
                                            break;
                                        case "8":
                                            echo "Level 5";
                                            break;
                                        case "9":
                                            echo "Level 6";
                                            break;
                                        case "10":
                                            echo "Level 7+";
                                            break;
                                        case "99":
                                            echo "No Prior Qualifications";
                                            break;
                                    }
                                } else {
                                    echo "Unknown";
                                }
                                ?>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="row align-items-center py-2">
                            <div class="col-7">
                                <strong>English GCSE A*-C or 4-9:</strong>
                            </div>
                            <div class="col-5 d-flex justify-content-end">
                                <?php echo $pa['englishPass'] == 1 ? 'Yes' : 'No'; ?>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="row align-items-center py-2">
                            <div class="col-7">
                                <strong>Maths GCSE A*-C or 4-9:</strong>
                            </div>
                            <div class="col-5 d-flex justify-content-end">
                                <?php echo $pa['mathsPass'] == 1 ? 'Yes' : 'No'; ?>
                            </div>
                        </div>
                        <hr class="my-0">
                    </div>
                </div>
            </div>
        <?php
        }
        if (in_array("Access Restrictions", $pages)) {
        ?>
            <div class="grid-item">
                <div class="card">
                    <div class="card-body">
                        <div class="row section_title align-items-centre justify-content-md-between">
                            <h4 class="card-title mb-0">
                                <div><i class="fas fa-id-badge mr-3"></i> Access Restrictions</div>
                            </h4>
                            <?php
                            if ($aul != 17) {
                            ?>
                                <a href="init-assessment.php?id=<?php echo $cus['ID']; ?>&target=access-restriction"
                                    title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>
                            <?php
                            }
                            ?>
                        </div>
                        <?php
                        $accessRestriction = $scdb->get_results("SELECT * FROM onboarding_access_restriction WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                        ?>
                        <p class="mt-3">
                            <?php echo $accessRestriction['restrictions']; ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php
        }
        if (in_array("LLDD and Health Concerns", $pages)) {
        ?>
            <div class="grid-item">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex section_title align-items-centre justify-content-md-between">
                            <h4 class="card-title mb-0">
                                <div>Learner Health</div>
                            </h4>
                        </div>
                        <hr class="my-0">
                        <div class="row align-items-center py-2">
                            <div class="col-4">
                                <strong>Status:</strong>
                            </div>
                            <div class="col-8 d-flex justify-content-end text-right">
                                <?php
                                if ($lldd['lldd'] == 2) {
                                ?>
                                    2 - Learner does not consider himself or herself to have a learning difficulty and/or disability and/or health problem.
                                <?php
                                } else if ($lldd['lldd'] == 1) {
                                ?>
                                    1 - Learner considers himself or herself to have a learning difficulty and/or disability and/or health problem.
                                <?php
                                } else {
                                ?>
                                    Unknown
                                <?php
                                }
                                ?>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="row align-items-center py-2">
                            <div class="col-4">
                                <strong>Disclosed:</strong>
                            </div>
                            <div class="col-8 d-flex justify-content-end text-right">
                                <?php
                                if (is_array($ahps) && count($ahps) > 0) {
                                    foreach ($ahps as $key => $ahp) {
                                        if ($key > 0) {
                                            echo "<br>";
                                        }

                                        $issue = $scdb->get_row("SELECT * FROM ilr_LDDCat WHERE code = '" . $ahp->healthProblemID . "';");
                                        echo $issue->fe_display;
                                    }
                                } else {
                                    echo "None";
                                }
                                ?>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="row align-items-center py-2">
                            <div class="col-4">
                                <strong>Primary Concern:</strong>
                            </div>
                            <div class="col-8 d-flex justify-content-end">
                                <?php
                                $phc = $scdb->get_results("SELECT * FROM onboarding_health_problems WHERE leadID = '" . $cus['ID'] . "' AND isPrimary = '1'", ARRAY_A)[0];
                                $pissue = $scdb->get_results("SELECT * FROM ilr_LDDCat WHERE code = '" . $phc['healthProblemID'] . "'", ARRAY_A)[0];
                                echo $pissue['be_display'] ? $pissue['be_display'] : "None";
                                ?>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="row align-items-center py-2">
                            <div class="col-4">
                                <strong>Active EHCP:</strong>
                            </div>
                            <div class="col-8 d-flex justify-content-end">
                                <?php
                                if ($lldd['hasEHCPlan']) {
                                    if ($lldd['hasEHCPlan'] == 1) {
                                        echo "Expires: " . date('jS M Y', strtotime($lldd['EHCPlanExpiryDate']));
                                    } else {
                                        echo "None";
                                    }
                                } else {
                                    echo "Unknown";
                                }
                                ?>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="row align-items-center py-2">
                            <div class="col-4">
                                <strong>ALS Meeting:</strong>
                            </div>
                            <div class="col-8 d-flex justify-content-end">
                                <?php
                                if ($lldd['ALSMeeting']) {
                                    if ($lldd['ALSMeeting'] == 1) {
                                        echo "Requested";
                                    } else {
                                        echo "No";
                                    }
                                } else {
                                    echo "Unknown";
                                }
                                ?>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="row align-items-center py-2">
                            <div class="col-4">
                                <strong>Pastoral Support:</strong>
                            </div>
                            <div class="col-8 d-flex justify-content-end">
                                <?php
                                if ($lldd['ASPDetail']) {
                                    if ($lldd['ASPDetail'] == '') {
                                        echo "Nothing specified.";
                                    } else {
                                        echo $lldd['ASPDetail'];
                                    }
                                } else {
                                    echo "Unknown";
                                }
                                ?>
                            </div>
                        </div>
                        <hr class="my-0">
                    </div>
                </div>
            </div>
        <?php
        }
        if (in_array("Target Employment", $pages)) {
        ?>
            <div class="grid-item">
                <div class="card">
                    <div class="card-body">
                        <div class="row section_title align-items-centre justify-content-md-between">
                            <h4 class="card-title mb-0">
                                <div><i class="fas fa-id-badge mr-3"></i> Target Employment</div>
                            </h4>
                            <?php
                            if ($aul != 17) {
                            ?>
                                <a href="init-assessment.php?id=<?php echo $cus['ID']; ?>&target=target-employment"
                                    title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>
                            <?php
                            }
                            ?>
                        </div>
                        <?php
                        $accessRestriction = $scdb->get_results("SELECT employmentTypeID FROM onboarding_target_employment WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A);
                        ?>
                        <p class="mt-3">
                        <ul>
                            <?php foreach ($accessRestriction as $restriction) {
                                $restriction = implode($restriction);
                                $employmentTypes = $scdb->get_row("SELECT be_display FROM target_employment_types WHERE ID = " . $restriction . " ORDER BY ID ASC", ARRAY_A); ?>
                                <li><?php echo implode($employmentTypes); ?></li>
                            <?php } ?>
                        </ul>
                        </p>
                    </div>
                </div>
            </div>
        <?php
        }
        if (in_array("Goals and Aspirations", $pages)) {
        ?>
            <div class="grid-item">
                <div class="card">
                    <div class="card-body">
                        <div class="row section_title align-items-centre justify-content-md-between">
                            <h4 class="card-title mb-0">
                                <div>Goals and Aspirations</div>
                            </h4>
                            <?php
                            if ($aul != 17) {
                            ?>
                                <a href="init-assessment.php?id=<?php echo $cus['ID']; ?>&target=goals-aspirations"
                                    title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>
                            <?php
                            }
                            ?>
                        </div>
                        <?php
                        $oga = $scdb->get_results("SELECT * FROM assessment_goals_aspirations WHERE assessmentID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                        ?>
                        <p class="mt-3 row_border"><strong class="mr-3">Short term goal: </strong><br>
                            <?php echo $oga['shortTermGoals']; ?>
                        </p>
                        <p class="mt-3 row_border"><strong class="mr-3">Long term goal: </strong><br>
                            <?php echo $oga['longTermGoals']; ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php
        }
        if (in_array("Work Experience", $pages)) {
        ?>
            <div class="grid-item">
                <div class="card">
                    <div class="card-body">
                        <div class="row section_title align-items-centre justify-content-md-between">
                            <h4 class="card-title mb-0">
                                <div>Work Experience</div>
                            </h4>
                            <?php
                            if ($aul != 17) {
                            ?>
                                <a href="init-assessment.php?id=<?php echo $cus['ID']; ?>&target=work-experience"
                                    title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>
                            <?php
                            }
                            ?>
                        </div>
                        <?php
                        $owe = $scdb->get_results("SELECT * FROM onboarding_work_experience WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A)[0];
                        ?>
                        <p class="mt-3 row_border"><strong class="mr-3">Short term goal: </strong><br>
                            <?php echo $owe['experienceInField']; ?>
                        </p>
                        <p class="mt-3 row_border"><strong class="mr-3">Long term goal: </strong><br>
                            <?php echo $owe['experienceNotInField']; ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
    </div>

    <style>
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
            background: #ffffff;
        }

        .card-header {
            background-color: #0d80c1;
            color: white;
            border-top-left-radius: 8px !important;
            border-top-right-radius: 8px !important;
            border-bottom: 0;
            padding: 1rem 1.25rem;
        }

        .card-header h5 {
            font-weight: 700;
            margin-bottom: 0;
            font-size: 1.1rem;
            line-height: 1.4;
        }

        .card-body {
            padding: 1.5rem;
            background-color: #ffffff;
            border-bottom-left-radius: 8px;
            border-bottom-right-radius: 8px;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group label {
            font-weight: normal;
            color: #212529;
            margin-bottom: 0.5rem;
            line-height: 1.5;
        }


        .form-control {
            background-color: #f8f9fa;
            border: 1px solid #ced4da;
            border-radius: 4px;
            padding: 0.5rem 0.75rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .form-control:focus {
            border-color: #6a0dad;
            /* Purple border color */
            box-shadow: 0 0 0 0.2rem rgba(106, 13, 173, 0.25);
            /* Purple box-shadow */
        }



        .form-check-input[type="radio"],
        .form-check-input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin: 0;
            margin-right: 0.35rem;
            border: 1px solid #ced4da;
            border-radius: 3px !important;
            cursor: pointer;
            position: relative;
            top: 0;
            appearance: none;
            -webkit-appearance: none;
            background-color: #fff;
        }

        .form-check-input[type="radio"]:checked,
        .form-check-input[type="checkbox"]:checked {
            background-color: #6244a6;
            border-color: #6a0dad;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='M6 10l3 3l6-6'/%3e%3c/svg%3e");
            background-position: center;
            background-repeat: no-repeat;
            background-size: 14px;
        }

        .form-check-input[type="radio"]:hover,
        .form-check-input[type="checkbox"]:hover {
            border-color: #6a0dad;
        }

        .form-check-input[type="radio"]:focus,
        .form-check-input[type="checkbox"]:focus {
            border-color: #6a0dad;
            box-shadow: 0 0 0 0.2rem rgba(106, 13, 173, 0.25);
            outline: none;
        }

        .form-check {
            display: inline-flex;
            align-items: center;
            margin: 0;
            padding: 0;
            min-height: auto;
        }

        .form-check-label {
            font-size: 1rem;
            margin: 0;
            padding: 0;
            cursor: pointer;
            color: #495057;
            font-weight: normal;
        }


        .checkbox-group,
        .d-flex.gap-3 {
            display: flex !important;
            gap: 3rem !important;
            margin: 0.75rem 0;
            align-items: center;
            flex-wrap: nowrap;
        }


        .btn-success {
            background-color: #211047;
            border-color: #0d80c1;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            box-shadow: 0 2px 4px rgba(13, 128, 193, 0.2);
        }

        .btn-success:hover {
            background-color: #6244a6;
            border-color: #0b6da3;
            transform: scale(1.02);
            box-shadow: 0 4px 6px rgba(13, 128, 193, 0.3);
        }


        .btn:hover {
            transform: scale(1.02) !important;

        }


        .input-group-prepend .input-group-text {
            background-color: #f8f9fa;
            border-color: #dee2e6;
        }


        .text-muted {
            color: #6c757d !important;
            font-size: 0.9rem;
            margin-left: 0.5rem;
        }


        input[type="date"].form-control {
            padding: 0.375rem 0.75rem;
            height: calc(1.5em + 0.75rem + 2px);
        }


        .form-control-light {
            background-color: #e9ecef;
        }

        .input-group-custom {
            display: flex;
            flex-direction: column;
        }


        .gx-4 {
            --bs-gutter-x: 2rem;
        }
    </style>
</div>