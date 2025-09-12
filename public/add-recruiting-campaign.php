<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_campaign'] == 'add_campaign') {
    $name = isset($_POST['name']) ? addslashes($_POST['name']) : "";
    $campaignDetails = isset($_POST['campaignDetails']) ? addslashes($_POST['campaignDetails']) : "";

    // Check if users array exists and is not empty
    if (isset($_POST['users']) && !empty($_POST['users'])) {
        $users = serialize($_POST['users']);
        $lastUser = max($_POST['users']);

        // Insert into database with proper validation
        $inserted = $scdb->insert(
            'recruiting_campaigns',
            [
                'name' => $name,
                'allUsers' => $users,
                'campaignDetails' => $campaignDetails,
                'lastUser' => $lastUser
            ]
        );
        header('Location: recruiting.php');
    } else {
        // Set an error message if no users selected
        $error_message = "Please select at least one user for the campaign.";
    }
}
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
    <script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
    <script src="https://cdn.getaddress.io/scripts/getaddress-autocomplete-1.1.3.min.js"></script>

    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Add Campaign</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Add Campaign");
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">


                            <div class="card-body">
                                <h4 class="card-title section_title">Campaign Information</h4>

                                <!-- Display error message if exists -->
                                <?php if (isset($error_message)) { ?>
                                    <div class="alert alert-danger">
                                        <?php echo $error_message; ?>
                                    </div>
                                <?php } ?>


                                <form class="form-horizontal" method="post">
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="name" class="col-sm-12 control-label">Campaign Name</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-id-badge"></i></span></div>
                                                <input type="text" name="name" class="form-control" placeholder="Campaign Name">
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <?php
                                            // $users = $scdb->get_results("SELECT userID, firstName, lastName, availableRecruiter FROM admin_users WHERE (departments LIKE '%27%' OR departments LIKE '%28%');");
                                            $users = $scdb->get_results("SELECT userID, firstName, lastName, availableRecruiter FROM admin_users");
                                            foreach ($users as $user) {
                                                // $extension = $user->availableRecruiter == 1 ? "" : " (Unavailable)";
                                            ?>
                                                <label class="row align-items-center mt-2">
                                                    <div class="col-1 text-center">
                                                        <input type="checkbox" name="users[]" value="<?php echo $user->userID; ?>" class="jp-tick" />
                                                    </div>
                                                    <div class="col-11">
                                                        <span class="control-label">
                                                            <?php echo $user->firstName . " " . $user->lastName ?>
                                                        </span>
                                                    </div>
                                                </label>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>

                                    <div class="form-group mt-2">
                                        <div class="col-sm-12">
                                            <!--input field (text area) for campaign details-->
                                            <label for="campaignDetails" class="col-sm-12 control-label">Campaign Details</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-id-badge"></i></span></div>
                                                <textarea name="campaignDetails" class="form-control" placeholder="Campaign Details"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Add Campaign and Cancel buttons - positioned to the right -->
                                    <div class="form-group row mt-4">
                                        <div class="col-sm-12 text-right">
                                            <button type="submit" name="add_campaign" value="add_campaign" class="btn btn-info btn-lg waves-effect waves-light mr-2">Add Campaign</button>
                                            <a href="recruiting.php"><button type="button" class="btn btn-secondary btn-lg">Cancel</button></a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Information box on the right -->
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h4 class="card-title section_title">Information</h4>
                                <p>Give the campaign an appropriate name.</p>
                                <p>Select all the staff that are attached to this campaign, any new learners that are
                                    added through this campaign will be assigned to the available member of staff that
                                    are selected in a round-robin system.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer fixed at the bottom -->
            <footer class="footer" style="position: fixed; bottom: 0; width: 100%; left: 0;">
                <?php include("inc/footer-text.php"); ?>
            </footer>
        </div>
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
    <script src="dist/js/pca.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <script>
        document.addEventListener("getaddress-autocomplete-address-selected", function(e) {
            $("#findAddress").val("");
        })
        getAddress.autocomplete(
            'findAddress',
            'dtoken_hEDzcyiWMr10upUnneq6u8TdVbjhcjXFa6eqNECF0mWMiIVFSCaxbY1eyhADhPZy_ikFubF4KWle08cKZbDKephKWn04VfxYtrP_Vqv9YpB9ihTWp3W9b6xipuPXEcB2oyzCj0iRL_G0YlCW7f1O28evTgqnlqQyOITCekcKHZ2wW2Pn9ugvUZauGBMp2OFxWUkDab0A-mE',
            /*options*/
            {
                output_fields: {
                    line_1: 'formatted_address_0',
                    line_2: 'formatted_address_1',
                    town_or_city: 'formatted_address_2',
                    postcode: 'postcode'
                },
                minimum_characters: 4
            }
        );
        $("#getAddress-autocomplete-container").width("80%")
    </script>


    <style>
        .page-wrapper {
            padding-bottom: 60px;

        }

        .form-group.row.mt-4 {
            margin-right: 0;

        }


        .text-right .btn {
            margin-left: 10px;
        }


        .text-right .btn:first-child {
            margin-left: 0;
        }
    </style>
</body>

</html>