<?php

include 'load.php';


// Initialize $filters with default values
$filters = array(
    'Area' => 'All',
    'CareersCoach' => 'All',
    'CohortNumber' => 'All',
    'CourseType' => 'All',
    'DOB' => 'All',
    'DOBDate' => '',
    'Employment' => 'All',
    'Event' => 'All',
    'LearnerOwner' => 'All',
    'Postcode' => 'All',
    'Source' => 'All',
    'Status' => 'All'
);

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['updateFilters'])) {
    // Update filters with submitted values
    $filters = array(
        'Area' => isset($_POST['area']) ? $_POST['area'] : 'All',
        'CareersCoach' => isset($_POST['filterCareersCoach']) ? $_POST['filterCareersCoach'] : 'All',
        'CohortNumber' => isset($_POST['filterCohortNumber']) ? $_POST['filterCohortNumber'] : 'All',
        'CourseType' => isset($_POST['courseType']) ? $_POST['courseType'] : 'All',
        'DOB' => isset($_POST['filterDOB']) ? $_POST['filterDOB'] : 'All',
        'DOBDate' => isset($_POST['filterDOBDate']) ? $_POST['filterDOBDate'] : '',
        'Employment' => isset($_POST['filterEmployment']) ? $_POST['filterEmployment'] : 'All',
        'Event' => isset($_POST['filterEvent']) ? $_POST['filterEvent'] : 'All',
        'LearnerOwner' => isset($_POST['filterLearnerOwner']) ? $_POST['filterLearnerOwner'] : 'All',
        'Postcode' => isset($_POST['postcode']) ? $_POST['postcode'] : 'All',
        'Source' => isset($_POST['filterSource']) ? $_POST['filterSource'] : 'All',
        'Status' => isset($_POST['filterStatus']) ? $_POST['filterStatus'] : 'All'
    );
}

get_header_top();
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">All Learners</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();


        //alert for success of bulk email queue
        if (isset($_GET['bulkEmailSuccess'])) {
            echo '<div class="alert alert-success">Bulk emails have been queued successfully.</div>';
        }

        //alert for success of bulk action queue
        if (isset($_GET['bulkActionSuccess'])) {
            echo '<div class="alert alert-success">Bulk actions have been queued successfully.</div>';
        }

        ?>

        <style>
            .custom-card {
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                border: none;
                margin-bottom: 20px;
            }

            .custom-card .card-title {
                font-size: 1.5em;
                font-weight: bold;
                color: #444;
            }

            .custom-card .card-body {
                padding: 20px;
                background-color: #fff;
            }

            .custom-card .section_title {
                color: #333;
                margin-bottom: 15px;
            }

            .custom-card .btn {
                padding: 10px 20px;
                font-size: 1rem;
            }

            #bulkEmailForm .d-flex {
                padding-top: 15px;
                padding-bottom: 10px;
            }

            #bulkEmailForm .input-group-text {
                background-color: #211047;
                color: white;
            }
        </style>


        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                $crumbs = array("Home=index.php", "View Learners");
                if ($aul != 17) {
                    $buttons = array("Add a Learner=fa-user-plus=init-assessment.php");
                    echo get_breadcrumbs("View Learners", $crumbs, $buttons);
                } else {
                    echo get_breadcrumbs("View Learners", $crumbs);
                }
                ?>
                <!--- PAGE CONTENT --->
                <div class="row mt-1">
                    <?php if ($aul == 18 || $aul == 17) { ?>
                        <div class="col-12">
                        <?php } else { ?>
                            <div class="col-8">
                            <?php } ?>
                            <div class="card custom-card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="example" class="table display table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Owner</th>
                                                    <th>Postcode</th>
                                                    <th>Area</th>
                                                    <th>Course Type</th>
                                                    <th>Status</th>
                                                    <th>Last Update</th>
                                                    <th>Creation</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            </div>


                            <!--filter part-->
                            <?php if ($aul != 18 && $aul != 17) { ?>
                                <div class="col-4">
                                    <div class="card custom-card">
                                        <div class="card-body">
                                            <h4 class="card-title section_title text-white">Filter Learners</h4>
                                            <form method="POST">
                                                <div class="form-group row mb-2">
                                                    <div class="col-sm-6">
                                                        <label for="filterArea" class="control-label mb-0">Area</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                            <select name="filterArea" class="form-control">
                                                                <option value="All" selected>All</option>
                                                                <?php
                                                                    $areas = $scdb->get_col("SELECT DISTINCT(learnerLocation) FROM leads WHERE learnerLocation != '';");
                                                                    foreach ($areas as $area)
                                                                    {
                                                                ?>
                                                                        <option value="<?php echo $area; ?>" <?php echo $filters['Area'] == $area ? "selected" : null; ?>>
                                                                            <?php echo $area; ?>
                                                                        </option>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <label for="filterCareersCoach" class="control-label mb-0">Careers Coach</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                            <select name="filterCareersCoach" id="filterCareersCoach" class="form-control">
                                                                <option value="All" selected>All</option>
                                                                <?php
                                                                    $coaches = $scdb->get_results("SELECT userID, firstName, lastName FROM admin_users WHERE userLevel = 8;");
                                                                    foreach ($coaches as $coach)
                                                                    {
                                                                ?>
                                                                        <option value="<?php echo $coach->userID; ?>" <?php echo $filters['CareersCoach'] == $coach->userID ? "selected" : null; ?>>
                                                                            <?php echo stripslashes($coach->firstName) . " " . stripslashes($coach->lastName); ?>
                                                                        </option>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-sm-6">
                                                        <label for="CohortNumber" class="control-label mb-0">Cohort Number</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                            <select name="filterCohortNumber" class="form-control">
                                                                <option value="All" selected>All</option>
                                                                <?php
                                                                    $cohorts = $scdb->get_col("SELECT DISTINCT(cohortNumber) FROM course_cohorts WHERE active = 1 ORDER BY cohortNumber ASC");
                                                                    foreach ($cohorts as $cohort)
                                                                    {
                                                                ?>
                                                                        <option value="<?php echo $cohort; ?>" <?php echo $filters['CohortNumber'] == $cohort ? "selected" : null; ?>>
                                                                            <?php echo $cohort; ?>
                                                                        </option>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <label for="filterCourseType" class="control-label mb-0">Course Type</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                            <select name="filterCourseType" class="form-control">
                                                                <option value="All" selected>All</option>
                                                                <?php
                                                                    $types = $scdb->get_results("SELECT * FROM course_interests;");
                                                                    foreach ($types as $type)
                                                                    {
                                                                ?>
                                                                        <option value="<?php echo $type->ID; ?>" <?php echo $filters['CourseType'] == $type->ID ? "selected" : null; ?>>
                                                                            <?php echo $type->name; ?>
                                                                        </option>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <label for="filterDOB" class="control-label mb-0">DOB</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                            <select name="filterDOB" id="filterDOB" class="form-control">
                                                                <option value="All" selected>All</option>
                                                                <option value="Before">Before</option>
                                                                <option value="After">After</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6 hidden" id="filterDOBDateContainer">
                                                        <label for="filterDOBDate" class="control-label mb-0">&nbsp;</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                            <input type="date" class="form-control" name="filterDOBDate" id="filterDOBDate">
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <label for="filterEmployment" class="control-label mb-0">Employment</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                            <select name="filterEmployment" class="form-control">
                                                                <option value="All" selected>All</option>
                                                                <?php
                                                                    $outcomes = $scdb->get_results("SELECT * FROM ilr_OutType");
                                                                    foreach ($outcomes as $outcome)
                                                                    {
                                                                ?>
                                                                        <option value="<?php echo $outcome->code; ?>" <?php echo $filters['Employment'] == $outcome->code ? "selected" : null; ?>><?php echo $outcome->be_display; ?></option>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <label for="filterEvent" class="control-label mb-0">Event</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                            <select name="filterEvent" class="form-control">
                                                                <option value="All" selected>All</option>
                                                                <?php
                                                                    $leadEvents = $scdb->get_results("SELECT DISTINCT(`event`) FROM leads WHERE `event` IS NOT NULL AND `event` != '' ORDER BY `event` ASC;");
                                                                    if ($leadEvents)
                                                                    {
                                                                        foreach ($leadEvents as $leadEvent)
                                                                        {
                                                                ?>
                                                                            <option value="<?php echo $leadEvent->event; ?>" <?php echo $filter['Event'] == $leadEvent->event ? "selected" : null; ?>><?php echo $leadEvent->event; ?></option>
                                                                <?php
                                                                        }
                                                                    }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <label for="filterLearnerOwner" class="control-label mb-0">Learner Owner</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                            <select name="filterLearnerOwner" id="filterLearnerOwner" class="form-control">
                                                                <option value="All" selected>All</option>
                                                                <option value="Unassigned">Unassigned</option>
                                                                <?php
                                                                    $users = $scdb->get_results("SELECT * FROM admin_users;");
                                                                    foreach ($users as $user)
                                                                    {
                                                                        $userDepts = unserialize($user->departments);
                                                                        $userDepts = is_array($userDepts) ? $userDepts : [];
                                                                        if (in_array(27, $userDepts))
                                                                        {
                                                                ?>
                                                                            <option value="<?php echo $user->userID; ?>" <?php echo $filters['ResourceID'] == $user->userID ? "selected" : null; ?>>
                                                                                <?php echo stripslashes($user->firstName) . " " . stripslashes($user->lastName); ?>
                                                                            </option>
                                                                <?php
                                                                        }
                                                                    }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <label for="filterSource" class="control-label mb-0">Source</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                            <select name="filterSource" class="form-control">
                                                                <option value="All" selected>All</option>
                                                                <?php
                                                                    $sources = $scdb->get_results("SELECT * FROM lead_sources WHERE active = 1;");
                                                                    foreach ($sources as $source)
                                                                    {
                                                                ?>
                                                                        <option value="<?php echo $source->ID; ?>" <?php echo $filters['Source'] == $source->ID ? "selected" : null; ?>>
                                                                            <?php echo $source->source; ?>
                                                                        </option>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <label for="filterStatus" class="control-label mb-0">Status</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                            <select name="filterStatus" id="filterStatus" class="form-control">
                                                                <option value="All" selected>All</option>
                                                                <optgroup label="Learner Statuses">
                                                                    <?php
                                                                        $statuses = $scdb->get_results("SELECT * FROM `status` WHERE active = 1 ORDER BY ordering ASC;");
                                                                        foreach ($statuses as $status)
                                                                        {
                                                                    ?>
                                                                            <option value="learner_<?php echo $status->ID; ?>" <?php echo $filters['Status'] == 'learner_' . $status->ID ? "selected" : null; ?>> <?php echo $status->status; ?></option>
                                                                    <?php
                                                                        }
                                                                    ?>
                                                                </optgroup>
                                                                <optgroup label="Course Statuses">
                                                                    <?php
                                                                        $statuses = $scdb->get_results("SELECT * FROM learner_course_statuses WHERE active = 1 ORDER BY ordering ASC;");
                                                                        foreach ($statuses as $status)
                                                                        {
                                                                    ?>
                                                                            <option value="course_<?php echo $status->ID; ?>" <?php echo $filters['Status'] == 'course_' . $status->ID ? "selected" : null; ?>> <?php echo $status->status; ?></option>
                                                                    <?php
                                                                        }
                                                                    ?>
                                                                </optgroup>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-sm-6">
                                                        <label for="postcodeSelect" class="control-label mb-0">Postcode</label>
                                                        <div class="input-group">
                                                            <select name="postcode" id="postcodeSelect" class="form-control">
                                                                <option value="All">All</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group row mt-2">
                                                    <div class="col-sm-12 d-flex justify-content-between">
                                                        <button type="button" id="clearFilters" class="btn btn-md btn-danger">Clear Filters</button>
                                                        <button type="button" id="applyFilters" class="btn btn-md btn-info">Filter Learners</button>
                                                    </div>
                                                </div>
                                                <script>
                                                    $(document).ready(function() {
                                                        // Show/hide DOB date field based on selection
                                                        $("#filterDOB").change(function() {
                                                            if ($(this).val() == "Before" || $(this).val() == "After") {
                                                                $("#filterDOBDateContainer").removeClass("hidden");
                                                            } else {
                                                                $("#filterDOBDateContainer").addClass("hidden");
                                                                $("#filterDOBDate").val('');
                                                            }
                                                        });

                                                        // Apply Filters button functionality
                                                        $("#applyFilters").click(function()
                                                        {
                                                            $('#example').DataTable().ajax.reload();
                                                        });
                                                    });
                                                </script>
                                            </form>
                                        </div>
                                    </div>

                                    <?php if ($auid = 1001) { ?>
                                        <!-- Bulk Email Form -->
                                        <form method="POST" action="queue_bulk_emails.php" id="bulkEmailForm">
                                            <div class="card custom-card mt-4">
                                                <div class="card-body">
                                                    <h4 class="card-title section_title text-white">Bulk Email</h4>
                                                    <div class="col-sm-12">
                                                        <label for="bulkEmailTemplates" class="control-label">Email Templates</label>
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                            </div>
                                                            <select name="bulkEmailTemplates" class="form-control" required>
                                                                <option value="" selected>--- Please Select ---</option>
                                                                <?php
                                                                $emails = $scdb->get_results("SELECT * FROM emails WHERE active = 1;");
                                                                foreach ($emails as $email) {
                                                                ?>
                                                                    <option value="<?php echo $email->ID; ?>">
                                                                        <?php echo htmlspecialchars($email->subject); ?>
                                                                    </option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- hidden inputs for filters -->
                                                    <input type="hidden" name="filterGender" value="<?php echo $filters['Gender']; ?>">
                                                    <input type="hidden" name="filterEthnicity" value="<?php echo $filters['Ethnicity']; ?>">
                                                    <input type="hidden" name="filterDOB" value="<?php echo $filters['DOB']; ?>">
                                                    <input type="hidden" name="filterDOBDate" value="<?php echo $filters['DOBDate']; ?>">
                                                    <input type="hidden" name="filterEmployment" value="<?php echo $filters['Employment']; ?>">
                                                    <input type="hidden" name="filterDisability" value="<?php echo $filters['Disability']; ?>">
                                                    <input type="hidden" name="filterStatus" value="<?php echo $filters['Status']; ?>">
                                                    <input type="hidden" name="filterCourseType" value="<?php echo $filters['CourseType']; ?>">
                                                    <input type="hidden" name="filterArea" value="<?php echo $filters['Area']; ?>">
                                                    <input type="hidden" name="filterLearnerOwner" value="<?php echo $filters['LearnerOwner']; ?>">
                                                    <input type="hidden" name="filterCohortNumber" value="<?php echo $filters['CohortNumber']; ?>">
                                                    <input type="hidden" name="filterCareersCoach" value="<?php echo $filters['CareersCoach']; ?>">
                                                    <input type="hidden" name="filterPostcode" value="">


                                                    <!-- hidden input for search value -->
                                                    <input type="hidden" name="searchValue" value="<?php echo isset($_POST['searchValue']) ? htmlspecialchars($_POST['searchValue']) : ''; ?>">

                                                    <!-- Button styling -->
                                                    <div class="d-flex justify-content-end mt-3">
                                                        <button type="submit" id="bulkEmailBtn" class="btn btn-md text-white" style="background-color: #211047;">Send Bulk Email</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    <?php
                                    }

                                    if (in_array($auid, ['1001'])) {
                                    ?>
                                        <form method="POST" action="bulk_learner_action.php" id="bulkLearnerAction">
                                            <div class="card custom-card mt-4">
                                                <div class="card-body">
                                                    <h4 class="card-title section_title text-white">Bulk Learner Action</h4>
                                                    <div class="col-sm-12">
                                                        <label for="bulkActionType" class="control-label">Action Type</label>
                                                        <div class="input-group mb-3">
                                                            <select name="bulkActionType" id="bulkActionType" class="form-control" required>
                                                                <option value="" selected disabled>--- Please Select ---</option>
                                                                <option value="status">Change Status</option>
                                                                <option value="learnerOwner">Change Learner Owner</option>
                                                                <option value="area">Change Area</option>
                                                                <option value="source">Change Source</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 hidden" id="statusChange">
                                                        <label for="bulkStatus" class="control-label">New Status</label>
                                                        <div class="input-group mb-3">
                                                            <select name="bulkStatus" id="bulkStatus" class="form-control">
                                                                <option value="" selected disabled>--- Please Select ---</option>
                                                                <?php
                                                                    $statuses = $scdb->get_results("SELECT * FROM status WHERE active = 1 ORDER BY status ASC;");
                                                                    foreach ($statuses as $status)
                                                                    {
                                                                ?>
                                                                        <option value="learner_<?php echo $status->ID; ?>"> <?php echo $status->status; ?></option>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 hidden" id="learnerOwnerChange">
                                                        <label for="bulkLearnerOwner" class="control-label">New Learner Owner</label>
                                                        <div class="input-group mb-3">
                                                            <select name="bulkLearnerOwner" id="bulkLearnerOwner" class="form-control">
                                                                <option value="" selected disabled>--- Please Select ---</option>
                                                                <?php
                                                                    $allStaff = $scdb->get_results("SELECT userID, CONCAT(firstName, ' ', lastName) AS `name`, departments FROM admin_users ;");
                                                                    foreach ($allStaff as $staff)
                                                                    {
                                                                        $depts = unserialize($staff->departments);
                                                                        $depts = is_array($depts) ? $depts : [];
                                                                        if (in_array(27, $depts))
                                                                        {
                                                                ?>
                                                                            <option value="<?php echo $staff->userID; ?>"><?php echo stripslashes($staff->name); ?></option>
                                                                <?php
                                                                        }
                                                                    }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 hidden" id="areaChange">
                                                        <label for="bulkArea" class="control-label">New Area</label>
                                                        <div class="input-group mb-3">
                                                            <select name="bulkArea" id="bulkArea" class="form-control">
                                                                <option value="" selected disabled>--- Please Select ---</option>
                                                                <?php
                                                                    $areas = $scdb->get_col("SELECT DISTINCT(learnerLocation) FROM leads WHERE learnerLocation != '' AND learnerLocation IS NOT NULL;");
                                                                    foreach ($areas as $area)
                                                                    {
                                                                ?>
                                                                        <option value="<?php echo $area; ?>"><?php echo $area; ?></option>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 hidden" id="sourceChange">
                                                        <label for="bulkSource" class="control-label">New Source</label>
                                                        <div class="input-group mb-3">
                                                            <select name="bulkSource" id="bulkSource" class="form-control">
                                                                <option value="" selected disabled>--- Please Select ---</option>
                                                                <?php
                                                                    $sources = $scdb->get_results("SELECT * FROM lead_sources WHERE active = 1;");
                                                                    foreach ($sources as $source)
                                                                    {
                                                                ?>
                                                                        <option value="<?php echo $source->source; ?>">
                                                                            <?php echo $source->source; ?>
                                                                        </option>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <script>
                                                        $('#bulkActionType').on('change', function() {
                                                            // Hide all sections and remove 'required' from all fields
                                                            $('#statusChange').addClass("hidden");
                                                            $('#learnerOwnerChange').addClass("hidden");
                                                            $('#areaChange').addClass("hidden");
                                                            $('#sourceChange').addClass("hidden");

                                                            $('#bulkStatus').attr('required', false);
                                                            $('#bulkLearnerOwner').attr('required', false);
                                                            $('#bulkArea').attr('required', false);
                                                            $('#bulkSource').attr('required', false);

                                                            // Show the relevant section based on selection
                                                            if ($(this).val() == 'status')
                                                            {
                                                                $('#statusChange').removeClass("hidden");
                                                                $('#bulkStatus').attr('required', true);
                                                            }
                                                            else if ($(this).val() == 'learnerOwner')
                                                            {
                                                                $('#learnerOwnerChange').removeClass("hidden");
                                                                $('#bulkLearnerOwner').attr('required', true);
                                                            }
                                                            else if ($(this).val() == 'area')
                                                            {
                                                                $('#areaChange').removeClass("hidden");
                                                                $('#bulkArea').attr('required', true);
                                                            }
                                                            else if ($(this).val() == 'source')
                                                            {
                                                                $('#sourceChange').removeClass("hidden");
                                                                $('#bulkSource').attr('required', true);
                                                            }
                                                        });
                                                    </script>

                                                    <!-- hidden inputs for filters -->
                                                    <input type="hidden" name="filterStatus2" value="<?php echo $filters['Status']; ?>">
                                                    <input type="hidden" name="filterLearnerOwner2" value="<?php echo $filters['LearnerOwner']; ?>">
                                                    <input type="hidden" name="filterDOB2" value="<?php echo $filters['DOB']; ?>">
                                                    <input type="hidden" name="filterDOBDate2" value="<?php echo $filters['DOBDate']; ?>">
                                                    <input type="hidden" name="filterCareersCoach2" value="<?php echo $filters['CareersCoach']; ?>">
                                                    <input type="hidden" name="filterEmployment2" value="<?php echo $filters['Employment']; ?>">
                                                    <input type="hidden" name="filterEvent2" value="<?php echo $filters['Event']; ?>">
                                                    <input type="hidden" name="filterArea2" value="<?php echo $filters['Area']; ?>">
                                                    <input type="hidden" name="filterCourseType2" value="<?php echo $filters['CourseType']; ?>">
                                                    <input type="hidden" name="filterCohortNumber2" value="<?php echo $filters['CohortNumber']; ?>">
                                                    <input type="hidden" name="filterSource2" value="<?php echo $filters['Source']; ?>">
                                                    <input type="hidden" name="filterPostcode2" value="<?php echo $filters['Postcode']; ?>">
                                                    <input type="hidden" name="searchValue" value="<?php echo isset($_POST['searchValue']) ? htmlspecialchars($_POST['searchValue']) : ''; ?>">

                                                    <!-- Button styling -->
                                                    <div class="d-flex justify-content-end mt-3">
                                                        <button type="button" id="bulkLearnerActionBtn" class="btn btn-md text-white" style="background-color: #211047;" data-toggle="modal" data-target="#confirmBulkActionModal">Bulk Change Status</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>

                                        <!-- Confirmation Modal -->
                                        <div class="modal fade" id="confirmBulkActionModal" tabindex="-1" role="dialog" aria-labelledby="confirmBulkActionModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Confirm Bulk Action</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Are you sure you want to do this? You will affect <span id="affectedCount"></span> learners with this change.</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" id="confirmYes" class="btn btn-success">Yes</button>
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    <?php
                                    }
                                    ?>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                </div>
            </div>
        </div>

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>

    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <!-- jQuery (Required) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <!--Wave Effects -->
    <script src="dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="dist/js/custom.min.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <!--morris JavaScript -->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>



    <script>
        $(document).ready(function()
        {
            var table = $('#example').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "get_all_learners_data.php",
                    "type": "POST",
                    "data": function(d)
                    {
                        d.filters = {
                            'Area': $('select[name="filterArea"]').val(),
                            'CareersCoach': $('select[name="filterCareersCoach"]').val(),
                            'CohortNumber': $('select[name="filterCohortNumber"]').val(),
                            'CourseType': $('select[name="filterCourseType"]').val(),
                            'DOB': $('select[name="filterDOB"]').val(),
                            'DOBDate': $('input[name="filterDOBDate"]').val(),
                            'Employment': $('select[name="filterEmployment"]').val(),
                            'Event': $('select[name="filterEvent"]').val(),
                            'LearnerOwner': $('select[name="filterLearnerOwner"]').val(),
                            'Postcode': $('#postcodeSelect').val(),
                            'Source': $('select[name="filterSource"]').val(),
                            'Status': $('select[name="filterStatus"]').val()
                        };
                    },
                    "error": function(xhr, error, code)
                    {
                        console.log("DataTables error:", error);
                        console.log("Response:", xhr.responseText);
                    },
                },
                "columns": [
                    {
                        "data": "name"
                    },
                    {
                        "data": "owner"
                    },
                    {
                        "data": "postcode"
                    },
                    {
                        "data": "area"
                    },
                    {
                        "data": "courseType"
                    },
                    {
                        "data": "status",
                        "render": function(data, type, row)
                        {
                            if (type === 'display') { // Apply the styling only for display type rendering
                                const purpleStatuses = ["Contact 1", "Contact 2", "Contact 3", "Contact 4", "Contact 5", "New Application"];
                                const orangeStatuses = ["Appointment Booked"];
                                const redStatuses = ["Remarket"];
                                const blueStatuses = ["Qualified (Waiting List)", "Enrolment Form Sent"];
                                const greenStatuses = ["Awaiting IA Result", "Ready to Process", "Ready to Process (Paid Learner)", "Processed Onto Course", "Processed Onto Course (Paid Learner)"];

                                let backgroundColor = "";
                                if (purpleStatuses.includes(data))
                                {
                                    backgroundColor = "purple";
                                }
                                else if (orangeStatuses.includes(data))
                                {
                                    backgroundColor = "orange";
                                }
                                else if (redStatuses.includes(data))
                                {
                                    backgroundColor = "red";
                                }
                                else if (blueStatuses.includes(data))
                                {
                                    backgroundColor = "blue";
                                }
                                else if (greenStatuses.includes(data))
                                {
                                    backgroundColor = "green";
                                }
                                else if (!data)
                                { // Check if status is undefined or falsy
                                    backgroundColor = "purple";
                                    data = "New Application"; // Assign default status
                                }
                                else
                                {
                                    backgroundColor = "gray";
                                }

                                return `<div style="background-color: ${backgroundColor}; color: white; padding: 4px; border-radius: 4px;">${data}</div>`;
                            }
                            return data; // Return raw data for non-display rendering (e.g., sorting)
                        }
                    },
                    {
                        "data": "lastUpdate"
                    },
                    {
                        "data": "creation"
                    }
                ],
                "order": [
                    [7, 'desc']
                ],
                "displayLength": 25,
            });

            $('#confirmBulkActionModal').on('show.bs.modal', function()
            {
                // Get the current table info
                var info = table.page.info();
                var count = info.recordsDisplay; // total number of learners matching the query

                // Update the modal text with this count
                $('#affectedCount').text(count);
            });

            $('#confirmYes').on('click', function()
            {
                $('#bulkLearnerAction').submit();
            });

            //function to update hidden inputs with current filter values
            function updateHiddenFilterInputs()
            {
                $('input[name="filterArea"]').val($('select[name="filterArea"]').val());
                $('input[name="filterCareersCoach"]').val($('select[name="filterCareersCoach"]').val());
                $('input[name="filterCohortNumber"]').val($('select[name="filterCohortNumber"]').val());
                $('input[name="filterCourseType"]').val($('select[name="filterCourseType"]').val());
                $('input[name="filterDOB"]').val($('select[name="filterDOB"]').val());
                $('input[name="filterDOBDate"]').val($('input[name="filterDOBDate"]').val());
                $('input[name="filterEmployment"]').val($('select[name="filterEmployment"]').val());
                $('input[name="filterEvent"]').val($('select[name="filterEvent"]').val());
                $('input[name="filterLearnerOwner"]').val($('select[name="filterLearnerOwner"]').val());
                $('input[name="filterPostcode"]').val($('#postcodeSelect').val());
                $('input[name="filterSource"]').val($('select[name="filterSource"]').val());
                $('input[name="filterStatus"]').val($('select[name="filterStatus"]').val());
            }

            function updateHiddenFilterInputs2()
            {
                $('input[name="filterArea2"]').val($('select[name="filterArea"]').val());
                $('input[name="filterCareersCoach2"]').val($('select[name="filterCareersCoach"]').val());
                $('input[name="filterCohortNumber2"]').val($('select[name="filterCohortNumber"]').val());
                $('input[name="filterCourseType2"]').val($('select[name="filterCourseType"]').val());
                $('input[name="filterDOB2"]').val($('select[name="filterDOB"]').val());
                $('input[name="filterDOBDate2"]').val($('input[name="filterDOBDate"]').val());
                $('input[name="filterEmployment2"]').val($('select[name="filterEmployment"]').val());
                $('input[name="filterEvent2"]').val($('select[name="filterEvent"]').val());
                $('input[name="filterLearnerOwner2"]').val($('select[name="filterLearnerOwner"]').val());
                $('input[name="filterPostcode2"]').val($('#postcodeSelect').val());
                $('input[name="filterSource2"]').val($('select[name="filterSource"]').val());
                $('input[name="filterStatus2"]').val($('select[name="filterStatus"]').val());
            }

            //call updateHiddenFilterInputs when filters change
            $('select[name^="filter"], input[name^="filter"]').on('change', function()
            {
                updateHiddenFilterInputs();
                updateHiddenFilterInputs2();
            });

            //update hidden inputs before form submission
            $('#bulkEmailForm').on('submit', function()
            {
                updateHiddenFilterInputs();
            });

            //update hidden inputs before form submission
            $('#bulkLearnerAction').on('submit', function()
            {
                updateHiddenFilterInputs2();
            });

            // Ensure the table is updated when the user types in the search box
            $('#example_filter input').on('keyup', function() {
                $('#example').DataTable().ajax.reload(); // Reload the table data
            });

            //show hide dob based on selection
            $("#filterDOB").change(function()
            {
                if ($(this).val() == "Before" || $(this).val() == "After") {
                    $("#filterDOBDateContainer").removeClass("hidden");
                } else {
                    $("#filterDOBDateContainer").addClass("hidden");
                    $("#filterDOBDate").val('');
                }
                //update hidden inputs if DOB filter changes
                updateHiddenFilterInputs();
                updateHiddenFilterInputs2();
            });

             $('#postcodeSelect').select2({
                placeholder: 'Type a postcode',
                allowClear: true,
                minimumInputLength: 1,
                width: '100%',
                ajax: {
                    url: 'fetch_learner_postcodes.php',
                    dataType: 'json',
                    delay: 250,
                    data: function(params)
                    {
                        return
                        {
                            searchTerm: params.term
                        };
                    },
                    processResults: function(data)
                    {
                        return
                        {
                            results: data
                        };
                    },
                    cache: true
                }
            });

            <?php if (!empty($selectedPostcode)): ?>
                var selectedPostcode = <?php echo json_encode($selectedPostcode); ?>;
                var displayText = selectedPostcode;

                if (selectedPostcode.endsWith('*NUM'))
                {
                    var prefix = selectedPostcode.slice(0, -4);
                    displayText = 'All postcodes starting with "' + prefix + '" followed by a number';
                }
                else if (selectedPostcode.endsWith('*'))
                {
                    var prefix = selectedPostcode.slice(0, -1);
                    displayText = 'All postcodes starting with "' + prefix + '"';
                }

                var option = new Option(displayText, selectedPostcode, true, true);
                $('#postcodeSelect').append(option).trigger('change');
            <?php endif; ?>


            //clear filters button functionality
            $("#clearFilters").click(function()
            {
                //reset all select elements to "All"
                $('select').each(function() {
                    $(this).val('All');
                });

                // Specifically reset the postcode select to empty (which means "All" in this context)
                $('#postcodeSelect').val('All').trigger('change');
                console.log($('#postcodeSelect').val());

                //reset date inputs
                $("input[type=date]").val('');

                //redraw the table
                table.draw();

                //update hidden inputs
                updateHiddenFilterInputs();
                updateHiddenFilterInputs2();
            });
        });
    </script>


</body>

</html>