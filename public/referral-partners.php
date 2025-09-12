<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';
get_header_top(); ?>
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
            <p class="loader__label">Referral Partners</p>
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
                        <h2 class="text-themecolor w600"><b>Referral Partners</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Referral Partners</li>
                            </ol>
                            <a href="add-referral-partner.php"><button type="button" class="btn btn-info d-none d-lg-block m-l-15 branding-button"><i class="fas fa-plus-circle"></i> Add Referral Partner</button></a>
                        </div>
                    </div>
                </div>

                <?php include "delete-modal.php"; ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive mt-40">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Referral Partner</th>
                                                <th>Organisation Type</th>
                                                <th>Address</th>
                                                <th>Postcode</th>
                                                <th>Partner Tel</th>
                                                <th>Partner Email</th>
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $partners = $scdb->get_results("SELECT * FROM referral_partners WHERE active = '1' ORDER BY partnerName ASC");
                                            foreach ($partners as $partner) {
                                            ?>
                                                <tr>
                                                    <td><?php echo $partner->partnerName; ?></td>
                                                    <td><?php
                                                        $type = $scdb->get_var("SELECT typeName FROM referral_types WHERE active = 1 AND ID = '" . $partner->partnerType . "';");
                                                        if ($type == "") {
                                                            $type = $scdb->get_var("SELECT otherTypeName FROM referral_types WHERE active = 1 AND ID = '" . $partner->partnerType . "';");
                                                            $type = isset($type) ? $type : "Not Specified";
                                                        } else {
                                                            $type = isset($type) ? $type : "Not Specified";
                                                        }
                                                        echo $type;
                                                        ?></td>
                                                    <td><?php echo $partner->address1; ?></td>
                                                    <td><?php echo $partner->postcode; ?></td>
                                                    <td><?php echo $partner->partnerTel; ?></td>
                                                    <td><?php echo $partner->partnerEmail; ?></td>
                                                    <td>
                                                        <a href="view-referral-partner.php?pid=<?php echo $partner->ID; ?>"><i class="fas fa-search fa-lg"></i>
                                                        </a>
                                                        &nbsp;
                                                        <a href="edit-referral-partner.php?pid=<?php echo $partner->ID; ?>"><i class="fas fa-pencil-alt fa-lg"></i>
                                                        </a>
                                                        &nbsp;
                                                        <?php
                                                            if ($aul == 1)
                                                            {
                                                        ?>
                                                                <a href="del-referral-partner.php?pid=<?php echo $partner->ID; ?>"><i class="fas fa-trash fa-lg delete-confirm" style="color: red"></i></a>
                                                        <?php
                                                            }
                                                        ?>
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
        $(function() {
            $('#example').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>

    <?php areYouSureAboutThat("Referral Partner"); ?>
</body>

</html>