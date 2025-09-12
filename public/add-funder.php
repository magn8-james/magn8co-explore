<?php
include 'load.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_funder'] == 'add_funder') {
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


    $inserted = $scdb->insert(
        "funders",
        [
            'sofCode' => $sof,
            'sofName' => $name,
            'sofLocations' => $locs,
            'intID' => $intID,
            'start_date' => $start_date,
            'contract_value' => $contract_value,
            'contract_length' => $length,
            'low_wage_threshold' => $low_wage_threshold,
            'benefit_amount_single' => $benefit_single,
            'benefit_amount_joint' => $benefit_joint,
            'include_esf' => $esf,
            'deliveryType' => $deliveryType,

        ]
    );

    $temp = $scdb->getInsert_Id();

    $f_id = $scdb->get_results("SELECT * FROM funders WHERE ID = '" . $temp . "' ORDER BY ID DESC", ARRAY_A)[0];
    session_start();
    $_SESSION['fid'] = $f_id['ID'];
    header('Location: add-funding-window.php');
}
get_header_top();
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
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
            <p class="loader__label">Add Funder</p>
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
                        <h2 class="text-themecolor w600">Add a New Funder</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="funders.php">Funders</a></li>
                                <li class="breadcrumb-item active">Add New Funder</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <form class="form-horizontal" method="post" enctype="multipart/form-data">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Funder Details</h4>
                                    <div class="form-group row mt-3">
                                        <div class="col-sm-12">
                                            <label for="userlevel" class="col-sm-12 control-label">Please select the source of funding: </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pound-sign"></i></span></div>
                                                <select class="form-control" name="sof" required>
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php
                                                    $sofs = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_SOF ORDER BY code ASC");
                                                    foreach ($sofs as $sof) {
                                                    ?>
                                                        <option value="<?php echo $sof->code; ?>"><?php echo $sof->be_display; ?></option>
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
                                    <div class="form-group row mt-3">
                                        <div class="col-sm-12">
                                            <label for="userlevel" class="col-sm-12 control-label">Please select the contract manager: </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <select class="form-control" name="intID">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php
                                                    $users = $scdb->get_results("SELECT * FROM admin_users WHERE active = '1' ORDER BY firstName ASC");
                                                    foreach ($users as $user) {
                                                    ?>
                                                        <option value="<?php echo $user->userID; ?>"><?php echo $user->firstName . " " . $user->lastName; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Contract Details</h4>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Contract Value</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pound-sign"></i></span></div>
                                                <input type="number" step="0.01" class="form-control" name="contract_value" placeholder="1000000.00" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Contract Start Date</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <input type="date" class="form-control" name="start_date">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Contract Length (months)</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                <select name="length" class="form-control">
                                                    <option value="">--- please select ---</option>
                                                    <?php
                                                    for ($i = 1; $i < 49; $i++) {
                                                    ?>
                                                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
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
                                                    <option value="Bootcamp">Bootcamp</option>
                                                    <option value="ASF">ASF</option>
                                                    <option value="Multiply">Multiply</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Funding Limits</h4>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Low Wage Threshold</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pound-sign"></i></span></div>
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



                            <div class="form-group row mb-5">
                                <div class="col-sm-9">
                                    <button type="submit" name="add_funder" value="add_funder" class="btn btn-info btn-lg waves-effect waves-light">Add Funder</button>
                                    <a href="funders.php"><button type="button" class="btn btn-danger btn-lg">Cancel</button></a>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h3>Information</h3>
                                <p>When adding a new funder, first select the Source of Funding from the ILR list and then complete the following questions.</p>
                                <p>Once the funder is setup, you will be forwarded to another page where you will be asked to add the funding windows. This will be the foundations of your funding reports.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <template id="new_funder">
            <div class="form-group row align-items-center funder_name">
                <div class="col-sm-6">
                    <div class="input-group">
                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span></div>
                        <input type="text" name="sofLocs" class="form-control funder_input" placeholder="Location Name">
                    </div>

                </div>
                <div class="col-sm-1">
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

            function updateInputNames() {
                const rows = document.querySelectorAll('.funder_name');

                rows.forEach((row, index) => {
                    const inputs = row.querySelectorAll('input');
                    inputs.forEach((input) => {
                        const currentName = input.name;
                        const updatedName = currentName.replace(/\[\d+\]/, `[${index}]`);
                        input.name = updatedName;
                    });
                });
            }

            function deleteRow(event) {
                const target = event.target;
                // Check if the clicked element has the .delete class
                if (target.classList.contains('delete')) {
                    // Find the closest .prior-learning-row element and remove it
                    const row = target.closest('.funder_name');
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
    <script src="dist/js/slim.jquery.js"></script>
    <!--Custom JavaScript -->
    <script src="dist/js/custom.min.js"></script>
    <script src="dist/js/pca.js"></script>
    <script>
        $('.image').slim({
            didRemove: function(data) {
                data.removed = true;
                $('#image_delete').val(1);
                return data;
            },
            didSave: function(data) {
                data.removed = false;
                $('#image_delete').val(0);
                return data;
            }
        });
    </script>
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
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
</body>

</html>