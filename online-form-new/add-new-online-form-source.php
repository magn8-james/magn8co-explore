<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include '../load.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_user'] == 'add_user') {
    // Get form values with proper validation
    $eoiOrOnline = isset($_POST['eoiOrOnline']) ? $_POST['eoiOrOnline'] : '';
    $catID = isset($_POST['category']) ? intval($_POST['category']) : 0;
    $userID = $auid;
    $campaign = isset($_POST['campaign']) ? intval($_POST['campaign']) : 0;
    $date = time();

    // Get the EOI ID if the EOI option was selected
    $eoiID = ($eoiOrOnline == "EOI" && isset($_POST['EOISelect'])) ? intval($_POST['EOISelect']) : null;

    // Prepare data for insertion
    $sourceData = [
        'source' => $_POST['source_name'],
        'categoryID' => $catID,
        'userID' => $userID,
        'campaignID' => $campaign,
        'eoiOrOnline' => $eoiOrOnline,
        'dateCreated' => $date,
        'eoiID' => $eoiID,
        'active' => 1
    ];

    // Insert new source record and get the ID
    $sourceID = simpleInsert('lead_sources', $sourceData);

    if ($sourceID) {
        // Generate appropriate weblink based on source type
        $weblink = "";
        $sourceIDValue = is_object($sourceID) ? $sourceID->ID : $sourceID;

        if ($eoiOrOnline == "EOI") {
            // Changed to point to eoi-templater.php instead of index.php
            $weblink = site_url() . "online-form-new/eoi-form/eoi-templater.php?ls=" . $sourceIDValue;
        } else if ($eoiOrOnline == "ONLINE") {
            // Keep this part unchanged as it's working correctly
            $weblink = site_url() . "online-form-new/online-form/online-contact-details.php?ls=" . $sourceIDValue;
        }

        // Update record with weblink
        $updateData = [
            'weblink' => $weblink
        ];

        $updateWhere = [
            'ID' => $sourceIDValue
        ];

        simpleUpdate('lead_sources', $updateData, $updateWhere);

        // Redirect to the settings page
        header('Location: online-form-settings.php');
        exit();
    }
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Add Source</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Add New Source");
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->

                <div class="row">
                    <div class="col-12 col-md-8">


                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title text-white">Source Details</h2>
                            </div>
                            <div class="card-body">
                                <form class="form-horizontal" method="post">
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="source_name" class="control-label">Source Name*</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <input type="text" name="source_name" class="form-control" id="source_name" placeholder="eg. Facebook" required>
                                            </div>
                                        </div>


                                        <div class="col-sm-6">
                                            <label for="eoiOrOnline" class="control-label">EOI / Online</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <select name="eoiOrOnline" id="eoiOrOnline" class="form-control" required>
                                                    <option value="" selected>--- Please Select ---</option>
                                                    <option value="EOI">EOI</option>
                                                    <option value="ONLINE">Online</option>

                                                </select>
                                            </div>

                                        </div>

                                    </div>

                                    <div class="form-group row" id="EOISelect">

                                        <div class="col-sm-6">
                                            <label for="EOISelect" class="col-sm-12 control-label">EOI To Send</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <select name="EOISelect" class="form-control">
                                                    <option value="" selected>--- Please Select ---</option>
                                                    <?php
                                                    $list = $scdb->get_results("SELECT * FROM eoi WHERE active = 1;");
                                                    foreach ($list as $record) {
                                                    ?>
                                                        <option value="<?php echo $record->ID; ?>"><?php echo $record->name; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>



                                    <script>
                                        $(document).ready(function() {
                                            // Hide the EOI Select form group initially
                                            $("#EOISelect").hide();

                                            // Add change event listener to the eoiOrOnline dropdown
                                            $("#eoiOrOnline").change(function() {
                                                // Get the selected value
                                                var selectedValue = $(this).val();

                                                // Show or hide the EOI Select form group based on the selection
                                                if (selectedValue === "EOI") {
                                                    $("#EOISelect").show();
                                                } else {
                                                    $("#EOISelect").hide();
                                                    // Optional: Clear the EOI selection when not visible
                                                    $("select[name='EOISelect']").val("");
                                                }
                                            });

                                            // Trigger the change event on page load in case the form is pre-filled
                                            $("#eoiOrOnline").trigger("change");
                                        });
                                    </script>








                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="campaign" class="control-label">Campaign</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <select name="campaign" class="form-control">
                                                    <option value="" selected>please select...</option>
                                                    <?php
                                                    $campaigns = $scdb->get_results("SELECT * FROM recruiting_campaigns ORDER BY ID ASC");
                                                    foreach ($campaigns as $campaign) {
                                                    ?>
                                                        <option value="<?php echo $campaign->ID; ?>"><?php echo $campaign->name; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <label for="userlevel" class="control-label">Source Category*</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <select name="category" id="category" class="form-control" required>
                                                    <option value="" selected>--- Please Select ---</option>
                                                    <?php
                                                    $cats = $scdb->get_results("SELECT * FROM source_types ORDER BY source_type ASC");
                                                    foreach ($cats as $cat) {
                                                    ?>
                                                        <option value="<?php echo $cat->ID; ?>"><?php echo $cat->source_type; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                        </div>
                                    </div>




                                    <div class="form-group row mb-5">
                                        <div class="col-sm-12 text-right">
                                            <a href="/online-form-new/online-form-settings.php" class="btn btn-secondary btn-lg">Cancel</a>
                                            <button type="submit" name="add_user" value="add_user" class="btn btn-info btn-lg waves-effect waves-light">Add Source</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h3>Information</h3>
                                <p>To add a new source to the system, fill in the source name to the left, the system will then generate a new weblink to use for that source.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <style>
            .card-title {
                margin-top: 15px;
                margin-bottom: 15px;
                font-weight: 600;
                padding-bottom: 15px;
            }


            .card-header {
                background-color: var(--secondaryColour) !important;
                color: white !important;
            }


            .form-group {
                margin-bottom: 20px;
            }

            .form-group .input-group {
                margin-top: 5px;
            }


            .form-control,
            .input-group-prepend,
            .input-group-text {
                height: 38px;
            }


            .form-group.row.mb-5 {
                display: flex;
                justify-content: flex-end;
                margin-top: 30px;
            }


            .btn {
                margin-left: 10px;
            }


            .control-label {
                margin-bottom: 5px;
                display: block;
            }


            .card-body {
                padding: 1.25rem 2rem;
            }
        </style>




        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->

        <!-- ============================================================== -->
        <!-- End Wrapper -->
        <!-- ============================================================== -->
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
</body>

</html>