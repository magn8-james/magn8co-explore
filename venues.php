<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_centre'] == 'add_centre') {

    $inserted = $scdb->insert('assessment_centres', ['name' => $_POST['centre_name'], 'address' => $_POST['address'], 'postcode' => $_POST['postcode'], 'tel' => $_POST['tel']]);
}
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script>
    $(document).ready(function() {
        $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
            localStorage.setItem('activeTab', $(e.target).attr('href'));
        });
        var activeTab = localStorage.getItem('activeTab');
        if (activeTab) {
            $('#myTab a[href="' + activeTab + '"]').tab('show');
        }
    });
</script>
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Venues</p>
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
                        <h2 class="text-themecolor w600"><b>Added Venues</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Venues</li>
                            </ol>
                            <a href="add-venue.php"><button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fas fa-building"></i> Add Venue</button></a>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive mt-40">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Venue Name</th>
                                                <th>Address</th>
                                                <th>Facilities</th>
                                                <th>Venue Contact</th>
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $venues = $scdb->get_results("SELECT * FROM venues WHERE active = '1'");
                                            foreach ($venues as $venue) {
                                                if ($venue->address2 != '') {
                                                    $add2 = ',<br>' . $venue->address2;
                                                } else {
                                                    $add2 = '';
                                                }
                                                if ($venue->address3 != '') {
                                                    $add3 = ',<br>' . $venue->address3;
                                                } else {
                                                    $add3 = '';
                                                }
                                                if ($venue->postcode != '') {
                                                    $postcode = ',<br>' . $venue->postcode;
                                                } else {
                                                    $postcode = '';
                                                }
                                                if ($venue->contactName != '') {
                                                    $contactName = $venue->contactName . "<br>";
                                                } else {
                                                    $contactName = '';
                                                }
                                                if ($venue->contactEmail != '') {
                                                    $contactEmail = $venue->contactEmail . "<br>";
                                                } else {
                                                    $contactEmail = '';
                                                }
                                                if ($venue->contactTel != '') {
                                                    $contactTel = $venue->contactTel;
                                                } else {
                                                    $contactTel = '';
                                                }

                                            ?>
                                                <tr>
                                                    <td><?php echo $venue->venueName; ?></td>
                                                    <td><?php echo $venue->address1 . $add2 . $add3 . $postcode; ?></td>
                                                    <td><?php echo nl2br($venue->facilities); ?></td>
                                                    <td><?php echo $contactName . $contactEmail . $contactTel; ?></td>
                                                    <td>
                                                        <a href="get-venue.php?id=<?php echo $venue->ID; ?>"><i class="fas fa-search fa-lg mr-2"></i></a>
                                                        <a href="edit-venue.php?vid=<?php echo $venue->ID; ?>"><i class="fa fa-pencil-alt fa-lg mr-2"></i></a>
                                                        <?php if ($venue->active == 1) { ?>
                                                            <a href="deactivate-venue.php?id=<?php echo $venue->ID; ?>" style="color: forestgreen;cursor: pointer;" title="Turn off Venue">
                                                                <i class="fas fa-trash-alt fa-lg" style="color:red;"></i>
                                                            </a>
                                                        <?php } else { ?>
                                                            <a href="activate-venue.php?id=<?php echo $venue->ID; ?>" style="color: red;" title="Turn On Venue"><i class="fas fa-ban fa-lg"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php } ?>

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
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <!--morris JavaScript -->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script>
        $(function() {
            $('#example').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>
</body>

</html>