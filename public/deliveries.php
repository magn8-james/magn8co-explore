<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />

<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Deliveries</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Deliveries");
                if ($aul == 1 || $aul == 2 || $aul == 13) {
                    bread_button("Create Delivery", "add-delivery.php", "fas fa-plus");
                }
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Deliveries</h4>
                                <table id="deliveriesTable" class="table display table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Delivery</th>
                                            <th>Cohort Count</th>
                                            <th>Tools</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $deliveries = $scdb->get_results("SELECT * FROM deliveries WHERE active = 1;");
                                        foreach ($deliveries as $delivery) {
                                            if ($delivery->cohortList != '') {
                                                $cohortArray = explode(',', $delivery->cohortList);
                                                $cohortCount = count($cohortArray);
                                            } else {
                                                $cohortCount = 0;
                                            }
                                        ?>
                                            <tr>
                                                <td><a href="view-delivery.php?did=<?php echo $delivery->ID; ?>" title="View Delivery"><?php echo stripslashes($delivery->deliveryName); ?></a></td>
                                                <td><?php echo $cohortCount; ?></td>
                                                <td>
                                                    <a href="add-delivery.php?did=<?php echo $delivery->ID; ?>" title="Update Delivery"><i class="fas fa-pencil-alt fa-lg"></i></a>&nbsp;|&nbsp;
                                                    <a href="#" class="delDelivery" data-did="<?php echo $delivery->ID; ?>" title="Delete Delivery"><i class="fas fa-trash-alt fa-lg" style="color: red;"></i></a>
                                                </td>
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
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script src="assets/node_modules/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            $('.delDelivery').on('click', function() {
                const clickedElement = this;

                $.ajax({
                    url: <?php echo json_encode(site_url() . 'ajax/deliveries/del-delivery.php'); ?>,
                    type: 'POST',
                    data: {
                        did: $(clickedElement).data('did')
                    },
                    success: function(response) {
                        let deliveryRow = $(clickedElement).closest('tr');

                        if (response.icon == "success") {
                            Swal.fire({
                                icon: response.icon,
                                text: response.text,
                                showConfirmButton: false,
                                timer: 1500
                            });

                            deliveryRow.fadeOut(500, function() {
                                deliveryRow.remove();
                            });
                        } else {
                            Swal.fire({
                                icon: response.icon,
                                text: response.text,
                                showConfirmButton: false,
                                timer: 3000
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log("Error: " + error);
                        Swal.fire({
                            icon: 'error',
                            text: 'An error occurred when deleting the delivery, please try again or contact support.',
                            showConfirmButton: true
                        });
                    }
                });
            });
        });
    </script>
</body>

</html>