<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
session_start();
$did = isset($_GET['did']) ? $_GET['did'] : 0;

$isUpdate = !empty($did);

if ($isUpdate) {
    $cdid = $scdb->get_row("SELECT * FROM deliveries WHERE ID = '" . $did . "';", ARRAY_A);
    if (!$cdid) {
        header('Location: deliveries.php');
    }
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
    <script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>

    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Create Delivery</p>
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
                if ($isUpdate) {
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Update Delivery");
                } else {
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Create Delivery");
                }
                close_breadcrumbs();
                ?>

                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <form class="form-horizontal p-t-20" method="post">
                                    <h4 class="card-title section_title"><?php echo $isUpdate ? 'Update' : 'Create'; ?> Delivery</h4>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="deliveryName" class="control-label">Delivery Name <span class="required">*</span></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                                                </div>
                                                <input type="text" name="deliveryName" class="form-control" id="deliveryName" placeholder="Delivery name..." value="<?php echo $isUpdate ? htmlspecialchars($cdid['deliveryName']) : ''; ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="cohortList" class="control-label">Current Cohorts:</label>
                                            <table id="cohortListTable" class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Cohort</th>
                                                        <th>Tools</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $cohortList = explode(",", $cdid['cohortList']);

                                                    if ($cohortList) {
                                                        foreach ($cohortList as $cohortID) {
                                                            if ($cohortID != "") {
                                                                $cohortNumber = $scdb->get_var("SELECT cohortNumber FROM course_cohorts WHERE ID = '" . $cohortID . "';");
                                                    ?>
                                                                <tr>
                                                                    <td><a href='view-cohort.php?cid=<?php echo $cohortID; ?>' title='View Cohort' target='_blank'><?php echo stripslashes($cohortNumber); ?></a></td>
                                                                    <td><a href='#' class="removeCohort" data-cohortid="<?php echo $cohortID; ?>" title="Remove Cohort"><i class="fas fa-trash-alt fa-lg" style="color: red;"></i></a></td>
                                                                </tr>
                                                        <?php
                                                            }
                                                        }
                                                    } else {
                                                        ?>
                                                        <tr>
                                                            <td colspan="2">No cohorts found.</td>
                                                        </tr>
                                                    <?php
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                            <input type="text" class="hidden" name="cohortList" id="cohortList" value="<?php echo $cdid['cohortList']; ?>">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="addcohort" class="control-label">Add Cohort:</label>
                                            <br>
                                            <select name="cohortSelect" id="cohortSelect" class="form-control">
                                                <option value="" selected disabled> --- Please Select --- </option>
                                                <?php
                                                $cohortOptions = $scdb->get_results("SELECT ID, cohortNumber FROM course_cohorts WHERE active = 1 ORDER BY cohortNumber ASC;");
                                                foreach ($cohortOptions as $cohortOption) {
                                                    if (!in_array($cohortOption, $cohortList)) {
                                                ?>
                                                        <option value="<?php echo $cohortOption->ID; ?>"><?php echo stripslashes($cohortOption->cohortNumber); ?></option>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </select>
                                            <button type="button" class="btn btn-success mt-2" id="addCohort">Add Cohort</button>
                                        </div>
                                    </div>
                                    <div class="form-group row mt-4">
                                        <div class="col-sm-9">
                                            <button type="button" name="addDelivery" id="addDelivery" value="addDelivery" class="btn btn-info btn-lg waves-effect waves-light">
                                                <?php echo $isUpdate ? 'Update' : 'Create'; ?> Delivery
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h4 class="card-title section_title">Information</h4>
                                <p>To group cohorts together, you need to add them to a delivery.<br>Provide the delivery with a name and then add the cohorts you want to group into this delivery.</p>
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
</body>

</html>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $('#addCohort').on('click', function() {
            $.ajax({
                url: <?php echo json_encode(site_url() . 'ajax/deliveries/add-cohort.php'); ?>,
                type: 'POST',
                data: {
                    isUpdate: <?php echo json_encode($isUpdate); ?>,
                    did: <?php echo json_encode($did); ?>,
                    newCohortID: $('#cohortSelect :selected').val(),
                    cohortList: $('#cohortList').val()
                },
                success: function(response) {
                    if (response.success) {
                        $('#cohortList').val(response.cohortList);
                        $('#cohortListTable').append('<tr><td><a href="view-cohort.php?cid=' + response.cohortID + '" title="View Cohort" target="_blank">' + response.cohortNumber + '</a></td><td><a href="#" class="removeCohort" data-cohortid="' + response.cohortID + '" title="Remove Cohort"><i class="fas fa-trash-alt fa-lg" style="color: red;"></i></a></td></tr>');

                        Swal.fire({
                            icon: "success",
                            title: response.title,
                            showConfirmButton: false,
                            timer: 1500
                        });
                    } else {
                        if (response.alreadyAssigned) {
                            Swal.fire({
                                icon: "error",
                                text: response.title,
                                footer: "Cohorts must not be already be assigned to a delivery.",
                                showConfirmButton: true
                            });
                        } else {
                            Swal.fire({
                                icon: "error",
                                text: "An error occurred, please try again or contact support.",
                                showConfirmButton: true
                            });
                        }
                    }
                },
                error: function(xhr, status, error) {
                    console.log("Error: " + error);
                    Swal.fire({
                        icon: "error",
                        text: "An error occurred, please try again or contact support.",
                        showConfirmButton: true
                    });
                }
            });
        });

        $(document).on('click', '.removeCohort', function(e) {
            e.preventDefault();
            const clickedElement = this;

            $.ajax({
                url: <?php echo json_encode(site_url() . 'ajax/deliveries/remove-cohort.php'); ?>,
                type: 'POST',
                data: {
                    isUpdate: <?php echo json_encode($isUpdate); ?>,
                    did: <?php echo json_encode($did); ?>,
                    cohortID: $(clickedElement).data('cohortid'),
                    cohortList: $('#cohortList').val()
                },
                success: function(response) {
                    if (response.success) {
                        $('#cohortList').val(response.cohortList);
                        let cohortRow = $(clickedElement).closest('tr');

                        Swal.fire({
                            icon: "success",
                            title: response.title,
                            showConfirmButton: false,
                            timer: 1500
                        });

                        cohortRow.fadeOut(500, function() {
                            cohortRow.remove();
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            text: "An error occurred, please try again or contact support.",
                            showConfirmButton: true
                        });
                    }
                }
            });
        });

        $('#addDelivery').on('click', function() {
            $.ajax({
                url: <?php echo json_encode(site_url() . 'ajax/deliveries/update-delivery.php'); ?>,
                type: 'POST',
                data: {
                    isUpdate: <?php echo json_encode($isUpdate); ?>,
                    did: <?php echo json_encode($did); ?>,
                    deliveryName: $('#deliveryName').val(),
                    cohortList: $('#cohortList').val()
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: "success",
                            title: response.title,
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            window.location.href = <?php echo json_encode(site_url() . 'view-delivery.php?did='); ?> + response.did;
                        });
                    } else {
                        console.log("Response: " + response);
                        Swal.fire({
                            icon: "error",
                            text: "An error occurred, please try again or contact support.",
                            showConfirmButton: true
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.log("Error: " + error);
                    Swal.fire({
                        icon: "error",
                        text: "An error occurred, please try again or contact support.",
                        showConfirmButton: true
                    });
                }
            });
        });
    });
</script>