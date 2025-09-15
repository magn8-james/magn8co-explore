<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$pid = isset($_GET['pid']) ? $_GET['pid'] : 0;
$p = $scdb->get_results("SELECT * FROM referral_partners WHERE ID = '" . $pid . "'", ARRAY_A)[0];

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
            <p class="loader__label">View Referral Partners</p>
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
                        <h2 class="text-themecolor w600"><b><?php echo $p['partnerName']; ?></b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="referral-partners.php">Referral Partners</a></li>
                                <li class="breadcrumb-item active">Referral Partner View</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->

                <div class="row">
                    <div class="col-12 col-md-12">

                        <div class="row">
                            <div class="col-12 col-md-12">
                                <div class="row">
                                    <div class="col-4">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row section_title align-items-centre justify-content-md-between">
                                                    <h4 class="card-title mb-0">
                                                        <div><i class="fas fa-id-badge mr-3"></i> Referral Partner Details</div>
                                                    </h4> <a href="edit-referral-partner.php?pid=<?php echo $pid; ?>" title="Edit Referral Partner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>
                                                </div>
                                                <h4 class="mt-3"><strong><?php echo $p['partnerName']; ?></strong></h4>

                                                <p class="mt-3">
                                                    <i class="fas fa-phone mr-3"></i> <?php echo $p['partnerTel']; ?><br>
                                                    <i class="fas fa-envelope mr-3"></i> <a href="mailto:<?php echo $p['partnerEmail']; ?>"><?php echo $p['partnerEmail']; ?></a><br>
                                                </p>
                                                <p class="mt-3">
                                                    <i class="fas fa-home"></i> <strong>Address</strong><br>
                                                    <?php
                                                    if ($p['address2'] != '') {
                                                        $add2 = ',<br>' . $p['address2'];
                                                    } else {
                                                        $add2 = '';
                                                    }
                                                    if ($p['address3'] != '') {
                                                        $add3 = ',<br>' . $p['address3'];
                                                    } else {
                                                        $add3 = '';
                                                    }
                                                    if ($p['postcode'] != '') {
                                                        $postcode = ',<br>' . $p['postcode'];
                                                    } else {
                                                        $postcode = '';
                                                    }
                                                    echo $p['address1'] . $add2 . $add3 . $postcode; ?>
                                                </p>
                                            </div>
                                        </div>

                                        <div class="card">
                                            <div class="card-body">
                                                <h4 class="card-title section_title"><i class="fas fa-id-badge mr-3"></i> Contact</h4>
                                                <?php

                                                $contacts = $scdb->get_results("SELECT * FROM referral_contacts WHERE contactPartner = " . $pid . " ORDER BY contactName ASC");
                                                foreach ($contacts as $contact) {
                                                ?>
                                                    <h4 class="mt-3"><strong><?php echo $contact->contactName . " - " . $contact->contactRole; ?></strong>
                                                    </h4>

                                                    <p class="mt-3">
                                                        <i class="fas fa-phone mr-3"></i> <?php echo $contact->contactTel; ?> <br>
                                                        <i class="fas fa-envelope mr-3"></i> <a href="mailto:<?php echo $contact->contactEmail; ?>"><?php echo $contact->contactEmail; ?></a>
                                                    </p>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-8">
                                        <div class="card">
                                            <div class="card-body">
                                                <h4 class="card-title section_title"><i class="fas fa-users mr-3"></i> Supplied Learners</h4>


                                                <table id="example" class="table display table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Learner Name</th>
                                                            <th>Email Address</th>
                                                            <th>Telephone</th>
                                                            <th>Employed?</th>
                                                            <th>Tools</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $leads = $scdb->get_results("SELECT leadID, employmentCode FROM onboarding_employment WHERE partnerID = '" . $pid . "' AND refPartner = '1'");
                                                        foreach ($leads as $lead) {
                                                            $learners = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $lead->leadID . "'");
                                                        ?>
                                                            <tr>
                                                                <td><?php echo $learners->firstName . " " . $learners->lastName; ?></td>
                                                                <td><?php echo $learners->emailAddress; ?></td>
                                                                <td><?php echo $learners->tel; ?></td>
                                                                <td><?php echo $lead->employmentCode == "10" ? 'Employed' : 'Not Employed'; ?></td>
                                                                <td align="center"><a href="get-learner.php?id=<?php echo $lead->leadID; ?>" title="view profile"><i class="fas fa-search fa-lg"></i></a></td>
                                                            </tr>
                                                        <?php }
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

    <script>
        $(function() {
            // For select 2
            $(".select2").select2();
            $('.dropify').dropify();

        });
    </script>
    <script>
        $(function() {
            $('#example').DataTable({
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>
    <script>
        $(function() {
            $('#example2').DataTable({
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>
</body>

</html>