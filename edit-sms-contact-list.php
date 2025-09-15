<?php
include 'load.php';

$listID = isset($_GET['id']) ? $_GET['id'] : 0;

if ($listID == 0)
{
    $inserted = $scdb->insert("sms_campaign_lists",
    [
        "title" => "",
        "createdBy" => $auid,
        "createdAt" => time()
    ]);

    $listID = $scdb->getInsert_Id();

    $updated = $scdb->query("UPDATE sms_campaign_lists SET
        title = 'Contact List " . $listID . "'
        WHERE ID = '" . $listID . "';"
    );
}

$list = $scdb->get_row("SELECT * FROM sms_campaign_lists WHERE ID = '" . $listID . "';");
$totalNumbers = $scdb->get_var("SELECT COUNT(8) FROM sms_campaign_list_contacts WHERE listID = '" . $listID . "';");

$filters = array(
    'Gender' => 'All',
    'Ethnicity' => 'All',
    'DOB' => 'All',
    'DOBDate' => '',
    'Employment' => 'All',
    'Disability' => 'All',
    'Status' => 'All',
    'ResourceID' => 'All',
    'CourseType' => 'All',
    'Area' => 'All',
    'License' => 'All',
    'Vehicle' => 'All',
    'Release' => 'All',
    'ReleaseDate' => '',
    'Served' => 'All',
    'CV' => 'All',
);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['updateFilters'])) 
{
    $filters = array(
        'Gender' => isset($_POST['filterGender']) ? $_POST['filterGender'] : 'All',
        'Ethnicity' => isset($_POST['filterEthnicity']) ? $_POST['filterEthnicity'] : 'All',
        'DOB' => isset($_POST['filterDOB']) ? $_POST['filterDOB'] : 'All',
        'DOBDate' => isset($_POST['filterDOBDate']) ? $_POST['filterDOBDate'] : '',
        'Employment' => isset($_POST['filterEmployment']) ? $_POST['filterEmployment'] : 'All',
        'Disability' => isset($_POST['filterDisability']) ? $_POST['filterDisability'] : 'All',
        'Status' => isset($_POST['filterStatus']) ? $_POST['filterStatus'] : 'All',
        'ResourceID' => isset($_POST['filterResourceID']) ? $_POST['filterResourceID'] : 'All',
        'CourseType' => isset($_POST['courseType']) ? $_POST['courseType'] : 'All',
        'Area' => isset($_POST['area']) ? $_POST['area'] : 'All',
        'License' => isset($_POST['filterLicense']) ? $_POST['filterLicense'] : 'All',
        'Vehicle' => isset($_POST['filterVehicle']) ? $_POST['filterVehicle'] : 'All',
        'Release' => isset($_POST['filterRelease']) ? $_POST['filterRelease'] : 'All',
        'ReleaseDate' => isset($_POST['filterReleaseDate']) ? $_POST['filterReleaseDate'] : '',
        'Served' => isset($_POST['filterServed']) ? $_POST['filterServed'] : 'All',
        'CV' => isset($_POST['filterCV']) ? $_POST['filterCV'] : 'All',
    );
}

get_header_top();
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">SMS Contact List</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
            get_topbar();
            get_leftbar();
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Contact List");
                    bread_button("Delete List", "del-sms-contact-list.php?id=" . $listID, "fa-trash");
                    close_breadcrumbs();
                ?>
                <div class="row mt-1">
                        <div class="col-8">
                            <div class="card custom-card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="example" class="table display table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Owner</th>
                                                    <th>Number</th>
                                                    <th>Postcode</th>
                                                    <th>Area</th>
                                                    <th>Course Type</th>
                                                    <th>Status</th>
                                                    <th>Creation</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <style>
                            .addLearner:hover
                            {
                                cursor: pointer;
                                color: #339933;
                            }
                            
                            .removeLearner:hover
                            {
                                cursor: pointer;
                                color: #993333;
                            }
                        </style>

                        <div class="col-4">
                            <div class="card custom-card">
                                <div class="card-body">
                                    <h4 class="card-title section_title text-white">Filter Learners</h4>
                                    <form method="POST">
                                        <div class="form-group row mb-2">
                                            <div class="col-sm-6">
                                                <label for="filterStatus" class="control-label mb-0">Status</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                    <select name="filterStatus" id="filterStatus" class="form-control">
                                                        <option value="All" selected>All</option>
                                                        <optgroup label="Learner Statuses">
                                                            <?php
                                                                $statuses = $scdb->get_results("SELECT * FROM status WHERE active = 1 ORDER BY ordering ASC;");
                                                                foreach ($statuses as $status) 
                                                                {
                                                            ?>
                                                                    <option value="learner_<?php echo $status->ID; ?>" <?php echo $filters['Status'] == $status->ID ? "selected" : null; ?>> <?php echo $status->status; ?></option>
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
                                                                    <option value="course_<?php echo $status->ID; ?>" <?php echo $filters['Status'] == $status->ID ? "selected" : null; ?>> <?php echo $status->status; ?></option>
                                                            <?php
                                                                }
                                                            ?>
                                                        </optgroup>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="filterResourceID" class="control-label mb-0">Learner Owner</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                    <select name="filterResourceID" id="filterResourceID" class="form-control">
                                                        <option value="All" selected>All</option>
                                                        <option value="Unassigned">Unassigned</option>
                                                        <?php
                                                            $users = $scdb->get_results("SELECT * FROM admin_users WHERE userLevel = 10 OR userLevel = 5;");
                                                            foreach ($users as $user) 
                                                            {
                                                        ?>
                                                                <option value="<?php echo $user->userID; ?>" <?php echo $filters['ResourceID'] == $user->userID ? "selected" : null; ?>>
                                                                    <?php echo stripslashes($user->firstName) . " " . stripslashes($user->lastName); ?>
                                                                </option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
                                            <div class="col-sm-6">
                                                <label for="filterGender" class="control-label mb-0">Gender</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                    <select name="filterGender" class="form-control">
                                                        <option value="All" selected>All</option>
                                                        <option value="M" <?php echo $filters['Gender'] == "M" ? "selected" : null; ?>>Male</option>
                                                        <option value="F" <?php echo $filters['Gender'] == "F" ? "selected" : null; ?>>Female</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="filterEthnicity" class="control-label mb-0">Ethnicity</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                    <select name="filterEthnicity" class="form-control">
                                                        <option value="All" selected>All</option>
                                                        <?php
                                                            $ethnicities = $scdb->get_results("SELECT * FROM ilr_ethnicity;");
                                                            foreach ($ethnicities as $ethnicity) 
                                                            {
                                                        ?>
                                                                <option value="<?php echo $ethnicity->code; ?>" <?php echo $filters['Ethnicity'] == $ethnicity->code ? "selected" : null; ?>><?php echo $ethnicity->fe_display; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-2">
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
                                        </div>
                                        <div class="form-group row mb-2">
                                            <div class="col-sm-6">
                                                <label for="filterEmployment"
                                                    class="control-label mb-0">Employment</label>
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
                                                <label for="filterDisability" class="control-label mb-0">Disabilities</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                    <select name="filterDisability" class="form-control">
                                                        <option value="All" selected>All</option>
                                                        <?php
                                                            $disabilities = $scdb->get_results("SELECT * FROM ilr_LDDCat;");
                                                            foreach ($disabilities as $disability) 
                                                            {
                                                        ?>
                                                                <option value="<?php echo $disability->code; ?>" <?php echo $filters['Disability'] == $disability->code ? "selected" : null; ?>><?php echo $disability->fe_display; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row mb-2">
                                            <div class="col-sm-6">
                                                <label for="area" class="control-label mb-0">Area</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                    <select name="area" class="form-control">
                                                        <option value="All" selected>All</option>
                                                        <?php
                                                            $areas = $scdb->get_col("SELECT DISTINCT(learnerLocation) FROM leads WHERE gravityFormLead = 1");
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
                                                <label for="courseType" class="control-label mb-0">Course Type</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                    <select name="courseType" class="form-control">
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
                                        </div>

                                        <div class="form-group row">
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
                                        </div>

                                        <div class="d-flex justify-content-between">
                                            <div class="d-flex">
                                                <button type="button" id="applyFilters" class="btn btn-md btn-info">Filter Learners</button>
                                                <button type="button" id="clearFilters" class="btn btn-md btn-danger ml-2">Clear Filters</button>
                                            </div>
                                            <button type="button" id="addAllLearners" class="btn btn-md btn-success">Add Filtered Learners</button>
                                        </div>
                                    </form>
                                </div>
                                <script>
                                    $(document).ready(function() 
                                    {
                                        $("#filterDOB").change(function() 
                                        {
                                            if ($(this).val() == "Before" || $(this).val() == "After") 
                                            {
                                                $("#filterDOBDateContainer").removeClass("hidden");
                                            } 
                                            else
                                            {
                                                $("#filterDOBDateContainer").addClass("hidden");
                                                $("#filterDOBDate").val('');
                                            }
                                        });

                                        $("#applyFilters").click(function() 
                                        {
                                            $('#example').DataTable().draw();
                                        });
                                    });

                                    $(document).on("click", "#saveExit", function() 
                                    {
                                        let newTitle = $("#listTitle").val();
                                        $.ajax(
                                        {
                                            type: 'POST',
                                            url: 'update-contact-list-title.php',
                                            dataType: 'json',
                                            data: 
                                            {
                                                title: newTitle,
                                                listID: '<?php echo $listID; ?>'
                                            },
                                            success: function(response) 
                                            {
                                                window.location.href = "sms-overview.php";
                                            }
                                        });
                                    });

                                    $(document).on("click", "#addAllLearners", function() 
                                    {
                                        $.ajax(
                                        {
                                            type: 'POST',
                                            url: 'add-all-learners-to-contact-list.php',
                                            dataType: 'json',
                                            data: 
                                            {
                                                Gender: $('select[name="filterGender"]').val(),
                                                Ethnicity: $('select[name="filterEthnicity"]').val(),
                                                DOB: $('select[name="filterDOB"]').val(),
                                                DOBDate: $('input[name="filterDOBDate"]').val(),
                                                Employment: $('select[name="filterEmployment"]').val(),
                                                Disability: $('select[name="filterDisability"]').val(),
                                                Status: $('select[name="filterStatus"]').val(),
                                                ResourceID: $('select[name="filterResourceID"]').val(),
                                                CourseType: $('select[name="courseType"]').val(),
                                                Area: $('select[name="area"]').val(),
                                                License: $('select[name="filterLicense"]').val(),
                                                Vehicle: $('select[name="filterVehicle"]').val(),
                                                Release: $('select[name="filterRelease"]').val(),
                                                ReleaseDate: $('input[name="filterReleaseDate"]').val(),
                                                Served: $('select[name="filterServed"]').val(),
                                                CV: $('select[name="filterCV"]').val(),
                                                CohortNumber: $('select[name="filterCohortNumber"]').val(),
                                                CareersCoach: $('select[name="filterCareersCoach"]').val(),
                                                listID: '<?php echo $listID; ?>'
                                            },
                                            success: function(response) 
                                            {
                                                response.forEach((item) => 
                                                {
                                                    $("#addedLearners").append(`
                                                        <tr>
                                                            <td>${item.name}</td>
                                                            <td>${item.number}</td>
                                                            <td><i class="fas fa-lg fa-user-minus removeLearner" title='Remove Learner from list' id="addedLearner_${item.ID}"></i></td>
                                                        </tr>
                                                    `);
                                                });
                                                
                                                $("#totalNumbers").text(parseInt($("#totalNumbers").text()) + response.length);
                                            }
                                        });
                                    });

                                    $(document).on("click", ".addLearner", function() 
                                    {
                                        let learner = $(this);
                                        let learnerID = $(learner).attr("id").split("_")[1];

                                        console.log(learnerID);
                                        console.log('<?php echo $listID; ?>');

                                        $.ajax(
                                        {
                                            type: 'POST',
                                            url: 'add-learner-to-contact-list.php',
                                            dataType: 'json',
                                            data: 
                                            {
                                                learnerID: learnerID,
                                                listID: '<?php echo $listID; ?>'
                                            },
                                            success: function(response) 
                                            {
                                                console.log(response);
                                                $(learner).removeClass("fa-user-plus");
                                                $(learner).removeClass("addLearner");
                                                $(learner).addClass("fa-user-minus");
                                                $(learner).addClass("removeLearner");
                                                $("#totalNumbers").text(parseInt($("#totalNumbers").text()) + 1);
                                                $("#addedLearners").append(`
                                                    <tr>
                                                        <td>${response.name}</td>
                                                        <td>${response.number}</td>
                                                        <td><i class="fas fa-lg fa-user-minus removeLearner" title='Remove Learner from list' id="addedLearner_${learnerID}"></i></td>
                                                    </tr>
                                                `);
                                            }
                                        });
                                    });

                                    $(document).on("click", ".removeLearner", function() 
                                    {
                                        let learner = $(this);
                                        let learnerID = $(learner).attr("id").split("_")[1];
                                        let type = $(learner).attr("id").split("_")[0];

                                        console.log(learnerID);
                                        console.log('<?php echo $listID; ?>');

                                        $.ajax(
                                        {
                                            type: 'POST',
                                            url: 'remove-learner-from-contact-list.php',
                                            data: 
                                            {
                                                learnerID: learnerID,
                                                listID: '<?php echo $listID; ?>'
                                            },
                                            success: function(response) 
                                            {
                                                if (type == "addedLearner")
                                                {
                                                    $(learner).closest("tr").remove();
                                                }
                                                else
                                                {
                                                    $(learner).addClass("fa-user-plus");
                                                    $(learner).addClass("addLearner");
                                                    $(learner).removeClass("fa-user-minus");
                                                    $(learner).removeClass("removeLearner");
                                                    console.log("#addedLearner_" + learnerID);
                                                    $("#addedLearner_" + learnerID).closest("tr").remove();
                                                }
                                                $("#totalNumbers").text(parseInt($("#totalNumbers").text()) - 1);
                                            }
                                        });
                                    });
                                </script>
                            </div>
                            <div class="card custom-card">
                                <div class="card-body">
                                    <h4 class="card-title section_title text-white">List Details</h4>
                                    <hr class="mt-2 mb-0">
                                    <div class="row py-2">
                                        <div class="col-4 d-flex align-items-center"><strong>Title</strong></div>
                                        <div class="col-8 d-flex justify-content-end">
                                            <input type="text" class="form-control" name="title" id="listTitle" placeholder="Title..." value="<?php echo $list->title; ?>">
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                    <div class="row py-2">
                                        <div class="col-4 d-flex align-items-center"><strong>Total Numbers</strong></div>
                                        <div class="col-8 d-flex justify-content-end" id="totalNumbers"><?php echo $totalNumbers; ?></div>
                                    </div>
                                    <hr class="my-0">
                                    <div class="row py-2">
                                        <div class="col-4 d-flex align-items-center"><strong>Save</strong></div>
                                        <div class="col-8 d-flex justify-content-end">
                                            <button type="button" class="btn btn-block btn-success" id="saveExit">Save & Exit</button>
                                        </div>
                                    </div>
                                    <hr class="mt-0 mb-2">
                                    <table id="addedLearners" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Number</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                $addedLearners = $scdb->get_results("SELECT * FROM sms_campaign_list_contacts WHERE listID = '" . $listID . "';");
                                                foreach ($addedLearners as $learner)
                                                {
                                                    $learnerName = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = '" . $learner->learnerID . "';");
                                            ?>
                                                    <tr>
                                                        <td><?php echo $learnerName->firstName . " " . $learnerName->lastName; ?></td>
                                                        <td><?php echo $learner->number; ?></td>
                                                        <td><i class="fas fa-lg fa-user-minus removeLearner" title='Remove Learner from list' id="addedLearner_<?php echo $learner->learnerID; ?>"></i></td>
                                                    </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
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
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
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
            var table = $('#example').DataTable(
            {
                "processing": true,
                "serverSide": true,
                "ajax": 
                {
                    "url": "get_all_learners_data_sms.php",
                    "type": "POST",
                    "data": function(d) 
                    {
                        d.filters = 
                        {
                            'Gender': $('select[name="filterGender"]').val(),
                            'Ethnicity': $('select[name="filterEthnicity"]').val(),
                            'DOB': $('select[name="filterDOB"]').val(),
                            'DOBDate': $('input[name="filterDOBDate"]').val(),
                            'Employment': $('select[name="filterEmployment"]').val(),
                            'Disability': $('select[name="filterDisability"]').val(),
                            'Status': $('select[name="filterStatus"]').val(),
                            'ResourceID': $('select[name="filterResourceID"]').val(),
                            'CourseType': $('select[name="courseType"]').val(),
                            'Area': $('select[name="area"]').val(),
                            'License': $('select[name="filterLicense"]').val(),
                            'Vehicle': $('select[name="filterVehicle"]').val(),
                            'Release': $('select[name="filterRelease"]').val(),
                            'ReleaseDate': $('input[name="filterReleaseDate"]').val(),
                            'Served': $('select[name="filterServed"]').val(),
                            'CV': $('select[name="filterCV"]').val(),
                            'CohortNumber': $('select[name="filterCohortNumber"]').val(),
                            'CareersCoach': $('select[name="filterCareersCoach"]').val(),
                            'listID': '<?php echo $listID; ?>'
                        };
                    },
                    "error": function(xhr, error, code) 
                    {
                        console.log("DataTables error:", error);
                        console.log("Response:", xhr.responseText);
                    },
                },
                "columns": 
                [
                    {
                        "data": "name"
                    },
                    {
                        "data": "owner"
                    },
                    {
                        "data": "tel"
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
                        "data": "status"
                    },
                    {
                        "data": "creation"
                    },
                    {
                        "data": "add"
                    }
                ],
                "order": 
                [
                    [0, 'asc']
                ],
                "displayLength": 25,
            });

            //function to update hidden inputs with current filter values
            function updateHiddenFilterInputs() 
            {
                $('input[name="filterGender"]').val($('select[name="filterGender"]').val());
                $('input[name="filterEthnicity"]').val($('select[name="filterEthnicity"]').val());
                $('input[name="filterDOB"]').val($('select[name="filterDOB"]').val());
                $('input[name="filterDOBDate"]').val($('input[name="filterDOBDate"]').val());
                $('input[name="filterEmployment"]').val($('select[name="filterEmployment"]').val());
                $('input[name="filterDisability"]').val($('select[name="filterDisability"]').val());
                $('input[name="filterStatus"]').val($('select[name="filterStatus"]').val());
                $('input[name="courseType"]').val($('select[name="courseType"]').val());
                $('input[name="area"]').val($('select[name="area"]').val());
                $('input[name="filterResourceID"]').val($('select[name="filterResourceID"]').val());
                $('input[name="filterCareersCoach"]').val($('select[name="filterCareersCoach"]').val());
            }

            //call updateHiddenFilterInputs when filters change
            $('select[name^="filter"], input[name^="filter"]').on('change', function() 
            {
                table.draw();
                updateHiddenFilterInputs();
            });

            //update hidden inputs before form submission
            $('#bulkEmailForm').on('submit', function() 
            {
                updateHiddenFilterInputs();
            });

            //update the hidden search input whenever the user searches
            table.on('search.dt', function() 
            {
                var searchValue = table.search();
                $('input[name="searchValue"]').val(searchValue);
            });

            //show hide dob based on selection
            $("#filterDOB").change(function() 
            {
                if ($(this).val() == "Before" || $(this).val() == "After") 
                {
                    $("#filterDOBDateContainer").removeClass("hidden");
                } 
                else 
                {
                    $("#filterDOBDateContainer").addClass("hidden");
                    $("#filterDOBDate").val('');
                }
                //update hidden inputs if DOB filter changes
                updateHiddenFilterInputs();
            });

            //clear filters button functionality
            $("#clearFilters").click(function() {
                //reset all select elements to "All"
                $('select').each(function() {
                    $(this).val('All');
                });

                //reset date inputs
                $("input[type=date]").val('');

                //redraw the table
                table.draw();

                //update hidden inputs
                updateHiddenFilterInputs();
            });
        });
    </script>
</body>

</html>