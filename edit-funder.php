<?php
include 'load.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
$fid = getFID();
$fun = getFunder();
$topups = $scdb->get_results("SELECT * FROM funding_topups WHERE funderID = $fid");
$total_topups = 0;
if ($topups) {
    foreach ($topups as $topup) {
        $total_topups += $topup->topup_value;
    }
}
$total_contract_value = $fun['contract_value'] + $total_topups;


if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['edit_funder'] == 'edit_funder') {
    $esf = isset($_POST['include_esf']) ? 1 : 0;
    $name = isset($_POST['funderName']) ? addslashes($_POST['funderName']) : "";
    $locs = isset($_POST['sofLocs']) ? serialize($_POST['sofLocs']) : "";
    $sof = isset($_POST['sof']) ? addslashes($_POST['sof']) : "";
    $intID = isset($_POST['intID']) ? (string) addslashes($_POST['intID']) : "";
    $start_date = isset($_POST['start_date']) ? (string) addslashes($_POST['start_date']) : "";
    $contract_value = isset($_POST['contract_value']) ? (string) addslashes($_POST['contract_value']) : "";
    $length = isset($_POST['length']) ? (string) addslashes($_POST['length']) : "";
    $low_wage_threshold = isset($_POST['low_wage_threshold']) ? (string) addslashes($_POST['low_wage_threshold']) : "";
    $benefit_single = isset($_POST['benefit_single']) ? (string) addslashes($_POST['benefit_single']) : "";
    $benefit_joint = isset($_POST['benefit_joint']) ? (string) addslashes($_POST['benefit_joint']) : "";
    $deliveryType = isset($_POST['deliveryType']) ? (string) addslashes($_POST['deliveryType']) : "";

    $updated = $scdb->query(
        "UPDATE funders SET 
        sofCode = '" . $sof . "', 
        sofName = '" . $name . "', 
        sofLocations = '" . $locs . "',
        start_date = '" . $start_date . "', 
        contract_value = '" . $contract_value . "', 
        contract_length = '" . $length . "', 
        low_wage_threshold = '" . $low_wage_threshold . "', 
        benefit_amount_single = '" . $benefit_single . "', 
        benefit_amount_joint = '" . $benefit_joint . "', 
        include_esf = '" . $esf . "', 
        intID = '" . $intID . "', 
        deliveryType = '" . $deliveryType . "'
        WHERE ID = '" . $fid . "';"
    );

    // Handle top-ups
    $topups = isset($_POST['topups']) ? $_POST['topups'] : [];

    // Delete existing top-ups
    $scdb->query("DELETE FROM funding_topups WHERE funderID = '$fid'");

    // Insert new top-ups
    foreach ($topups as $topup) {
        if (!empty($topup['value']) && !empty($topup['date'])) {
            $topup_value = (float) $topup['value'];
            $topup_date = addslashes($topup['date']);
            $scdb->query(
                "INSERT INTO funding_topups (funderID, topup_value, topup_date) 
                VALUES ('$fid', '$topup_value', '$topup_date')"
            );
        }
    }

    header('Location: view-funder.php');
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES. -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<link href="dist/css/slim.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
    <script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Edit Funder</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
                    <!--- BREADCUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600">Edit Funder</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="funders.php">Funders</a></li>
                                <li class="breadcrumb-item active">Edit Funder</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <form class="form-horizontal p-t-20" method="post" enctype="multipart/form-data">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Funder Details</h4>
                                    <div class="form-group row mt-3">
                                        <div class="col-sm-12">
                                            <label for="userlevel" class="col-sm-12 control-label">Please select the source of funding: </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                                                <select class="form-control" name="sof" required>
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php
                                                    $sofs = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_SOF ORDER BY code ASC");
                                                    foreach ($sofs as $sof) {
                                                    ?>
                                                        <option value="<?php echo $sof->code; ?>" <?php if ($fun['sofCode'] == $sof->code) { ?>selected<?php } ?>><?php echo $sof->be_display; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row mt-3" id="funder_deets">
                                        <div class="col-sm-12">
                                            <label for="tel" class="col-sm-12 control-label">Funder Name</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="funderName" placeholder="Funder Name" value="<?php echo $fun['sofName']; ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="row align-items-center mt-4">
                                            <div class="col-2 text-center">
                                                <input type="checkbox" name="include_esf" class="jp-tick" value="1" <?php echo $fun['include_esf'] ? 'checked' : ''; ?>>
                                            </div>
                                            <div class="col-9">
                                                <span class="control-label">Include ESF (European Social Fund) Statement?</span>
                                            </div>
                                        </label>
                                    </div>
                                    <div id="funder_locs">
                                        <?php
                                        $funders = unserialize($fun['sofLocations']);
                                        if (is_array($funders)) {
                                            foreach ($funders as $index => $funder) {
                                        ?>
                                                <div class="form-group row align-items-center funder_name">
                                                    <div class="col-sm-6">
                                                        <input type="text" class="form-control funder_input" placeholder="Location Name" name="sofLocs[<?php echo $index; ?>]" value="<?php echo $funder; ?>">
                                                    </div>
                                                    <div class="col-sm-1">
                                                        <i class="delete fa fa-trash" style="color: red;"></i>
                                                    </div>
                                                </div>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </div>
                                    <button type="button" id="add_loc" class="btn btn-md btn-info">Add Location</button>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Contract Details</h4>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Initial Contract Value</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pound-sign"></i></span></div>
                                                <input type="number" step="0.01" class="form-control" name="contract_value" value="<?php echo $fun['contract_value']; ?>" placeholder="1000000.00" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="total_contract_value" class="control-label">Total Contract Value</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pound-sign"></i></span></div>
                                                <input type="number" step="0.01" class="form-control" id="total_contract_value" value="<?php echo $total_contract_value; ?>" placeholder="1000000.00" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Contract Start Date</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                                                <input type="date" class="form-control" value="<?php echo $fun['start_date']; ?>" name="start_date">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Contract Length (months)</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <select name="length" class="form-control">
                                                    <option value="">--- please select ---</option>
                                                    <?php
                                                    for ($i = 1; $i < 49; $i++) {
                                                    ?>
                                                        <option value="<?php echo $i; ?>" <?php if ($fun['contract_length'] == $i) { ?>selected<?php } ?>><?php echo $i; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="deliveryType" class="col-sm-12 control-label">Delivery Type: </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <select class="form-control" name="deliveryType">
                                                    <option value="" selected>--- please select ---</option>
                                                    <option value="Bootcamp" <?php echo $fun['deliveryType'] == "Bootcamp" ? "selected" : null ?>>Bootcamp</option>
                                                    <option value="ASF" <?php echo $fun['deliveryType'] == "ASF" ? "selected" : null ?>>ASF</option>
                                                    <option value="Multiply" <?php echo $fun['deliveryType'] == "Multiply" ? "selected" : null ?>>Multiply</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Funding Top-ups</h4>
                                    <div id="funding_topups">
                                        <?php
                                        $topups = $scdb->get_results("SELECT * FROM funding_topups WHERE funderID = $fid");
                                        if ($topups) {
                                            foreach ($topups as $index => $topup) {
                                        ?>
                                                <div class="form-group row">
                                                    <div class="col-4">
                                                        <input type="number" step="0.01" class="form-control" placeholder="Top-up Value" name="topups[<?php echo $index; ?>][value]" value="<?php echo $topup->topup_value; ?>">
                                                    </div>
                                                    <div class="col-4">
                                                        <input type="date" class="form-control" placeholder="Top-up Date" name="topups[<?php echo $index; ?>][date]" value="<?php echo $topup->topup_date; ?>">
                                                    </div>
                                                    <div class="col-4">
                                                        <i class="delete fa-lg fa-trash" style="color: red;"></i>
                                                    </div>
                                                </div>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </div>
                                    <button type="button" id="add_topup" class="btn btn-md btn-info">Add Top-up</button>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Funding Limits</h4>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Low Wage Threshold</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                <input type="number" step="0.01" class="form-control" name="low_wage_threshold" value="<?php echo $fun['low_wage_threshold']; ?>" placeholder="1000000.00" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Benefit Amount (Single)</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pound-sign"></i></span></div>
                                                <input type="number" step="0.01" class="form-control" name="benefit_single" value="<?php echo $fun['benefit_amount_single']; ?>" placeholder="1000000.00" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Benefit Amount (Joint)</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pound-sign"></i></span></div>
                                                <input type="number" step="0.01" class="form-control" value="<?php echo $fun['benefit_amount_joint']; ?>" name="benefit_joint" placeholder="1000000.00" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Internal Owner</h4>
                                    <p>The member of staff who is the owner for this employer relationship.</p>
                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <label for="userlevel" class="col-sm-12 control-label">Please select the owner: </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <select class="form-control" name="intID">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php
                                                    $users = $scdb->get_results("SELECT * FROM admin_users ORDER BY firstName ASC");
                                                    foreach ($users as $user) {
                                                    ?>
                                                        <option value="<?php echo $user->userID; ?>" <?php echo $fun['intID'] == $user->userID ? 'selected' : ''; ?>><?php echo $user->firstName . " " . $user->lastName; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row mb-5">
                                <div class="col-sm-9">
                                    <button type="submit" name="edit_funder" value="edit_funder" class="btn btn-info btn-lg waves-effect waves-light">Edit Funder</button>
                                    <a href="view-funder.php">
                                        <button type="button" class="btn btn-danger btn-lg">Cancel</button>
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h3>Information</h3>
                                <p>Edit the pre-populated data to what is required</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <template id="new_funder">
            <div class="form-group row align-items-center funder_name">
                <div class="col-sm-6">
                    <input type="text" class="form-control funder_input" placeholder="Location Name">
                </div>
                <div class="col-sm-1">
                    <i class="delete fa fa-trash" style="color: red;"></i>
                </div>
            </div>
        </template>

        <template id="new_topup">
            <div class="form-group row align-items-center topup_name">
                <div class="col-4">
                    <input type="number" step="0.01" class="form-control topup_input" placeholder="Top-up Value" name="topups[][value]">
                </div>
                <div class="col-4">
                    <input type="date" class="form-control topup_input" placeholder="Top-up Date" name="topups[][date]">
                </div>
                <div class="col-4">
                    <i class="delete fa fa-trash" style="color: red;"></i>
                </div>
            </div>
        </template>

        <script>
            const addLocBtn = document.getElementById("add_loc");

            // Add click event listener
            addLocBtn.addEventListener("click", function(e) {
                e.preventDefault();

                // Get the template element
                const template = document.getElementById("new_funder");
                // Clone the template element
                const clone = template.content.cloneNode(true);
                // Find the number of existing "availability-row" elements
                const availabilityRows = document.getElementsByClassName("funder_name");
                const count = availabilityRows.length;
                // Update the names of inputs and selects in the clone
                const input = clone.querySelectorAll(".funder_input");
                input[0].name = `sofLocs[${count}]`;
                // Append the clone to the "availabilities" element
                const funders = document.getElementById("funder_locs");
                funders.appendChild(clone);
            });

            const addTopupBtn = document.getElementById("add_topup");

            addTopupBtn.addEventListener("click", function(e) {
                e.preventDefault();

                const template = document.getElementById("new_topup");
                const clone = template.content.cloneNode(true);
                const topups = document.getElementById("funding_topups");
                topups.appendChild(clone);

                updateInputNames();
            });

            function updateInputNames() {
                const rows = document.querySelectorAll('.funder_name, .topup_name');
                rows.forEach((row, index) => {
                    const inputs = row.querySelectorAll('.funder_input, .topup_input');
                    inputs.forEach((input) => {
                        const name = input.name;
                        input.name = name.replace(/\[\d*\]/, `[${index}]`);
                    });
                });
            }

            function deleteRow(event) {
                const target = event.target;
                // Check if the clicked element has the .delete class
                if (target.classList.contains('delete')) {
                    // Find the closest .funder_name or .topup_name element and remove it
                    const row = target.closest('.funder_name, .topup_name');
                    if (row) {
                        row.remove();
                        updateInputNames();
                    }
                }
            }

            // Register the delegated click event listener on the document
            document.addEventListener('click', deleteRow);
        </script>

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->
    </div>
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
    <script src="dist/js/pca.js"></script>

    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <script src="dist/js/slim.jquery.js"></script>
    <script src="assets/node_modules/tinymce/tinymce.min.js"></script>
    <script>
        $(document).ready(function() {
            if ($("#mymce").length > 0) {
                tinymce.init({
                    selector: "textarea#mymce",
                    theme: "modern",
                    height: 200,
                    plugins: [
                        "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                        "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                        "save table contextmenu directionality emoticons template paste textcolor"
                    ],
                    toolbar: "insertfile undo redo | styleselect | bold italic forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent ",
                });
            }
        });
    </script>
</body>

</html>