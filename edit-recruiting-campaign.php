<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$cid = isset($_GET['cid']) ? $_GET['cid'] : null;

// Redirect if no campaign ID provided
if (!$cid) {
    header('Location: recruiting.php');
    exit;
}

// Get campaign data
$campaign = $scdb->get_row("SELECT * FROM recruiting_campaigns WHERE ID = '" . $cid . "';");
if (!$campaign) {
    header('Location: recruiting.php');
    exit;
}

// Unserialize users array
$currentUsers = unserialize($campaign->allUsers);
$campaignDetails = isset($campaign->campaignDetails) ? $campaign->campaignDetails : "";

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['edit_campaign'] == 'edit_campaign') {
    // Check if users array exists and is not empty
    if (isset($_POST['users']) && !empty($_POST['users'])) {
        $name = isset($_POST['name']) ? addslashes($_POST['name']) : "";
        $users = serialize($_POST['users']);
        $campaignDetails = isset($_POST['campaignDetails']) ? addslashes($_POST['campaignDetails']) : "";
        $lastUser = max($_POST['users']);

        // Update database
        $updated = $scdb->query("UPDATE recruiting_campaigns SET 
            name = '" . $name . "',
            allUsers = '" . $users . "',
            lastUser = '" . $lastUser . "',
            campaignDetails = '" . $campaignDetails . "'
            WHERE ID = '" . $cid . "'
        ;");

        header('Location: recruiting.php');
        exit;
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
            <p class="loader__label">Edit Campaign</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Edit Campaign");
                bread_button("Delete Campaign", "del-recruiting-campaign.php?id=" . $cid, "fa-user-minus");
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Campaign Information</h4>

                                <!-- Display error message if exists -->
                                <?php if (isset($error_message)): ?>
                                    <div class="alert alert-danger">
                                        <?php echo $error_message; ?>
                                    </div>
                                <?php endif; ?>

                                <form class="form-horizontal" method="post">
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="name" class="col-sm-12 control-label">Campaign Name</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-id-badge"></i></span></div>
                                                <input type="text" name="name" class="form-control" placeholder="Campaign Name" value="<?php echo htmlspecialchars($campaign->name); ?>" required>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <label class="col-sm-12 control-label mb-2">Select Users</label>
                                            <?php
                                            $users = $scdb->get_results("SELECT userID, firstName, lastName, availableRecruiter FROM admin_users");
                                            if (!empty($users)):
                                                foreach ($users as $user):
                                                    $isChecked = is_array($currentUsers) && in_array($user->userID, $currentUsers);
                                            ?>
                                                    <label class="row align-items-center mt-2">
                                                        <div class="col-1 text-center">
                                                            <input type="checkbox" name="users[]" value="<?php echo $user->userID; ?>" class="jp-tick" <?php echo $isChecked ? "checked" : ""; ?> />
                                                        </div>
                                                        <div class="col-11">
                                                            <span class="control-label">
                                                                <?php echo $user->firstName . " " . $user->lastName; ?>
                                                            </span>
                                                        </div>
                                                    </label>
                                                <?php
                                                endforeach;
                                            else:
                                                ?>
                                                <p>No users available</p>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="form-group mt-2">
                                        <div class="col-sm-12">
                                            <!--input field (text area) for campaign details-->
                                            <label for="campaignDetails" class="col-sm-12 control-label">Campaign Details</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-id-badge"></i></span></div>
                                                <textarea name="campaignDetails" class="form-control" placeholder="Campaign Details"><?php echo htmlspecialchars($campaignDetails); ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Add Campaign and Cancel buttons - positioned to the right -->
                                    <div class="form-group row mt-4">
                                        <div class="col-sm-12 text-right">
                                            <a href="recruiting.php" class="btn btn-secondary btn-lg mr-2">Cancel</a>
                                            <button type="submit" name="edit_campaign" value="edit_campaign" class="btn btn-info btn-lg waves-effect waves-light">Update Campaign</button>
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
                                <p class="text-warning mt-3"><strong>Note:</strong> At least one user must be selected for the campaign.</p>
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

    <!-- Additional margin for footer -->
    <style>
        .page-wrapper {
            padding-bottom: 60px;
            /* Add space for the footer */
        }

        .text-right .btn {
            margin-left: 10px;
        }

        /* Make Cancel button and Update button properly aligned */
        .text-right {
            padding-right: 15px;
        }
    </style>
</body>

</html>