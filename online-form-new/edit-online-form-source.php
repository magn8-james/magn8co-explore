<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include '../load.php';

// Get the ID from the URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Redirect if no valid ID provided
if ($id <= 0) {
    header('Location: online-form-settings.php');
    exit;
}

// Fetch the source data
$source = $scdb->get_row("SELECT * FROM lead_sources WHERE ID = '" . $id . "'");

// Redirect if source doesn't exist
if (!$source) {
    header('Location: online-form-settings.php');
    exit;
}

// Get source category
$sourceCategory = $scdb->get_var("SELECT source_type FROM source_types WHERE ID = '" . $source->categoryID . "'");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_source'])) {
    // Get form values with proper validation
    $eoiOrOnline = isset($_POST['eoiOrOnline']) ? $_POST['eoiOrOnline'] : '';
    $catID = isset($_POST['category']) ? intval($_POST['category']) : 0;
    $campaign = isset($_POST['campaign']) ? intval($_POST['campaign']) : 0;
    $source_name = isset($_POST['source_name']) ? trim($_POST['source_name']) : "";

    // Get EOI ID if applicable
    $eoiID = ($eoiOrOnline == "EOI" && isset($_POST['EOISelect'])) ? intval($_POST['EOISelect']) : null;

    // Manually sanitize strings to avoid SQL injection
    $eoiOrOnline = str_replace("'", "''", $eoiOrOnline);
    $source_name = str_replace("'", "''", $source_name);

    $dateUpdated = time();

    //check if EOI/Online has changed - we'll need to update the weblink if so
    $updateWeblink = $eoiOrOnline !== $source->eoiOrOnline;

    //update the source record using direct query for reliability
    $update_query = "UPDATE lead_sources SET 
                    source = '" . $source_name . "',
                    categoryID = '" . $catID . "',
                    campaignID = '" . $campaign . "',
                    eoiOrOnline = '" . $eoiOrOnline . "',
                    eoiID = " . ($eoiID !== null ? "'" . $eoiID . "'" : "NULL") . ",
                    dateUpdated = '" . $dateUpdated . "'
                    WHERE ID = '" . $id . "'";

    $updated = $scdb->query($update_query);

    //update the weblink if EOI/Online changed
    if ($updateWeblink) {
        if ($eoiOrOnline == "EOI") {
            $weblink = site_url() . "online-form-new/eoi-form/index.php?ls=" . $id;
        } else if ($eoiOrOnline == "ONLINE") {
            $weblink = site_url() . "online-form-new/online-form/online-contact-details.php?ls=" . $id;
        }

        $scdb->query("UPDATE lead_sources SET weblink = '" . $weblink . "' WHERE ID = '" . $id . "'");
    }

    header('Location: online-form-settings.php');
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="../dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="../assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="../assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Edit Source</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "");
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title text-white">Edit Source: <?php echo htmlspecialchars($source->source); ?></h2>
                            </div>
                            <div class="card-body">
                                <?php if (isset($update_success)): ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        Source updated successfully!
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                <?php endif; ?>

                                <form class="form-horizontal" method="post">
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="source_name" class="control-label">Source Name*</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <input type="text" name="source_name" class="form-control" id="source_name"
                                                    value="<?php echo htmlspecialchars($source->source); ?>" placeholder="eg. Facebook" required>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <label for="eoiOrOnline" class="control-label">EOI / Online</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <select name="eoiOrOnline" id="eoiOrOnline" class="form-control" required>
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="EOI" <?php echo ($source->eoiOrOnline == 'EOI') ? 'selected' : ''; ?>>EOI</option>
                                                    <option value="ONLINE" <?php echo ($source->eoiOrOnline == 'ONLINE') ? 'selected' : ''; ?>>Online</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- EOI Select Form Group - Will be shown/hidden with JavaScript -->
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
                                                        $selected = (isset($source->eoiID) && $source->eoiID == $record->ID) ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo $record->ID; ?>" <?php echo $selected; ?>><?php echo $record->name; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="campaign" class="control-label">Campaign</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <select name="campaign" id="campaign" class="form-control">
                                                    <option value="">please select...</option>
                                                    <?php
                                                    $campaigns = $scdb->get_results("SELECT * FROM recruiting_campaigns ORDER BY ID ASC");
                                                    foreach ($campaigns as $campaign) {
                                                        $selected = ($campaign->ID == $source->campaignID) ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo $campaign->ID; ?>" <?php echo $selected; ?>><?php echo $campaign->name; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <label for="category" class="control-label">Source Category*</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <select name="category" id="category" class="form-control" required>
                                                    <option value="">--- Please Select ---</option>
                                                    <?php
                                                    $cats = $scdb->get_results("SELECT * FROM source_types ORDER BY source_type ASC");
                                                    foreach ($cats as $cat) {
                                                        $selected = ($cat->ID == $source->categoryID) ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo $cat->ID; ?>" <?php echo $selected; ?>><?php echo $cat->source_type; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <label for="weblink" class="control-label">Form Link</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-link"></i></span></div>
                                                <input type="text" class="form-control" id="weblink" value="<?php echo $source->weblink; ?>" readonly>
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-outline-secondary copy-link-btn" data-weblink="<?php echo $source->weblink; ?>">
                                                        <i class="fas fa-copy"></i> Copy
                                                    </button>
                                                </div>
                                            </div>
                                            <small class="form-text text-muted">This link will be automatically updated if you change EOI/Online selection.</small>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-5">
                                        <div class="col-sm-12 text-right">
                                            <a href="/online-form-new/online-form-settings.php" class="btn btn-secondary btn-lg">Cancel</a>
                                            <button type="submit" name="update_source" value="update_source" class="btn btn-info btn-lg waves-effect waves-light">Update Source</button>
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
                                <p>You can edit the source details on this page. If you change the EOI/Online selection, the form link will be automatically updated.</p>
                                <p><strong>Created:</strong> <?php echo date('d/m/Y H:i:s', $source->dateCreated); ?></p>
                                <?php if (isset($source->dateUpdated) && $source->dateUpdated > 0): ?>
                                    <p><strong>Last Updated:</strong> <?php echo date('d/m/Y H:i:s', $source->dateUpdated); ?></p>
                                <?php endif; ?>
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

        <footer class="footer">
            <?php include("../inc/footer-text.php"); ?>
        </footer>

        <!-- All Jquery -->
        <script src="../assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
        <!-- Bootstrap popper Core JavaScript -->
        <script src="../assets/node_modules/popper/popper.min.js"></script>
        <script src="../assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
        <!-- slimscrollbar scrollbar JavaScript -->
        <script src="../dist/js/perfect-scrollbar.jquery.min.js"></script>
        <!--Wave Effects -->
        <script src="../dist/js/waves.js"></script>
        <!--Menu sidebar -->
        <script src="../dist/js/sidebarmenu.js"></script>
        <!--Custom JavaScript -->
        <script src="../dist/js/custom.min.js"></script>
        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

        <script>
            $(document).ready(function() {
                // Hide or show the EOI Select form group based on the selected EOI/Online value
                function toggleEOISelect() {
                    var selectedValue = $("#eoiOrOnline").val();
                    if (selectedValue === "EOI") {
                        $("#EOISelect").show();
                    } else {
                        $("#EOISelect").hide();
                        // Optional: Clear the EOI selection when not visible
                        $("select[name='EOISelect']").val("");
                    }
                }

                // Run on page load to set initial state
                toggleEOISelect();

                // Add change event listener to the eoiOrOnline dropdown
                $("#eoiOrOnline").change(function() {
                    toggleEOISelect();
                });

                //copy link functionality
                $('.copy-link-btn').on('click', function() {
                    const weblink = $(this).data('weblink');

                    //create temporary input element
                    const tempInput = document.createElement('input');
                    tempInput.value = weblink;
                    document.body.appendChild(tempInput);

                    //select and copy the text
                    tempInput.select();
                    document.execCommand('copy');

                    //remove the temporary element
                    document.body.removeChild(tempInput);

                    //show success toast
                    Swal.fire({
                        icon: 'success',
                        title: 'Copied!',
                        text: 'The form link has been copied to clipboard',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });

                    //change button text temporarily
                    $(this).html('<i class="fas fa-check"></i> Copied!');
                    setTimeout(() => {
                        $(this).html('<i class="fas fa-copy"></i> Copy');
                    }, 2000);
                });

                //warn user if changing EOI/Online will update the link
                $('#eoiOrOnline').on('change', function() {
                    const originalValue = '<?php echo $source->eoiOrOnline; ?>';
                    const newValue = $(this).val();

                    if (originalValue && newValue && originalValue !== newValue) {
                        Swal.fire({
                            title: 'Notice',
                            text: 'Changing the EOI/Online setting will update the form link. Any existing links shared will no longer work.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Continue',
                            cancelButtonText: 'Revert'
                        }).then((result) => {
                            if (!result.isConfirmed) {
                                $(this).val(originalValue);
                                toggleEOISelect(); // Re-run toggle function if reverted
                            }
                        });
                    }
                });
            });
        </script>
</body>

</html>