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
            <p class="loader__label">Job Board</p>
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
                        <h2 class="text-themecolor w600"><b>Job Board</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Job Board</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body" id="activeJobs">
                                <button class="btn btn-primary mb-2" name="showArchived" id="showArchived">Show Archived Jobs</button>
                                <div class="table-responsive mt-40">
                                    <table id="activeJobTable" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Employer</th>
                                                <th>Job Title</th>
                                                <th>Position Type</th>
                                                <th>Salary Rate</th>
                                                <th>Salary</th>
                                                <th>Hours</th>
                                                <th>Start Date</th>
                                                <th>Close Date</th>
                                                <th>Positions</th>
                                                <th>Interviews Set</th>
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $today = date('Y-m-d');
                                            $jobs = $scdb->get_results("SELECT * FROM jobs WHERE active = '1' AND closeDate >= '" . $today . "';");
                                            foreach ($jobs as $job) {
                                                $emp = $scdb->get_results("SELECT * FROM employers WHERE ID = '" . $job->empID . "'", ARRAY_A)[0];
                                                $interviews = $scdb->get_var("SELECT COUNT(*) FROM interviews WHERE jobID = '" . $job->ID . "'");
                                            ?>
                                                <tr>
                                                    <td><?php echo $emp['companyName']; ?></td>
                                                    <td><?php echo $job->jobTitle; ?></td>
                                                    <td><?php echo $job->positionType; ?></td>
                                                    <td><?php echo $job->salaryRate; ?></td>
                                                    <td><?php echo $job->salary; ?></td>
                                                    <td><?php echo $job->hpw; ?></td>
                                                    <td><?php echo date('d/m/Y',strtotime($job->startDate)); ?></td>
                                                    <td><?php echo date('d/m/Y',strtotime($job->closeDate)); ?></td>
                                                    <td><?php echo $job->positions; ?></td>
                                                    <td><?php echo $interviews; ?></td>
                                                    <td>
                                                        <a href="view-job.php?jid=<?php echo $job->ID; ?>"><i class="fas fa-search fa-lg"></i></a> &nbsp;
                                                        <!-- <a href="edit-job.php?eid=<?php echo $job->empID; ?>&jid=<?php echo $job->ID; ?>"><i class="fas fa-pencil-alt fa-lg"></i></a>&nbsp; -->
                                                        <?php
                                                            if ($aul == 1)
                                                            {
                                                        ?>
                                                                <!-- <a href="del-job.php?jid=<?php echo $job->ID; ?>"><i class="fas fa-trash-alt fa-lg" style="color: red;"></i></a> -->
                                                        <?php
                                                            }
                                                        ?>
                                                    </td>
                                                </tr>
                                            <?php } ?>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="card-body hidden" id="archivedJobs">
                                <button class="btn btn-primary mb-2" name="showActive" id="showActive">Show Active Jobs</button>
                                <div class="table-responsive mt-40">
                                    <table id="archivedJobTable" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Employer</th>
                                                <th>Job Title</th>
                                                <th>Position Type</th>
                                                <th>Salary Rate</th>
                                                <th>Salary</th>
                                                <th>Hours</th>
                                                <th>Start Date</th>
                                                <th>Close Date</th>
                                                <th>Positions</th>
                                                <th>Interviews Set</th>
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $today = date('Y-m-d');
                                            $jobs = $scdb->get_results("SELECT * FROM jobs WHERE active = '1' AND closeDate < '" . $today . "';");
                                            foreach ($jobs as $job) {
                                                $emp = $scdb->get_results("SELECT * FROM employers WHERE ID = '" . $job->empID . "'", ARRAY_A)[0];
                                                $interviews = $scdb->get_var("SELECT COUNT(*) FROM interviews WHERE jobID = '" . $job->ID . "'");
                                            ?>
                                                <tr>
                                                    <td><?php echo $emp['companyName']; ?></td>
                                                    <td><?php echo $job->jobTitle; ?></td>
                                                    <td><?php echo $job->positionType; ?></td>
                                                    <td><?php echo $job->salaryRate; ?></td>
                                                    <td><?php echo $job->salary; ?></td>
                                                    <td><?php echo $job->hpw; ?></td>
                                                    <td><?php echo date('d/m/Y',strtotime($job->startDate)); ?></td>
                                                    <td><?php echo date('d/m/Y',strtotime($job->closeDate)); ?></td>
                                                    <td><?php echo $job->positions; ?></td>
                                                    <td><?php echo $interviews; ?></td>
                                                    <td>
                                                        <a href="view-job.php?jid=<?php echo $job->ID; ?>"><i class="fas fa-search fa-lg"></i></a>
                                                    </td>
                                                </tr>
                                            <?php } ?>

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <script>
                                $(document).ready(function()
                                {
                                    $('#showArchived').on('click', function()
                                    {
                                        $('#archivedJobs').removeClass('hidden');
                                        $('#activeJobs').addClass('hidden');

                                        if ($('#archivedJobTable_wrapper').length == 0)
                                        {
                                            $(function()
                                            {
                                                $('#archivedJobTable').DataTable({
                                                    "order": [
                                                        [0, 'asc']
                                                    ],
                                                    "displayLength": 25,
                                                });
                                            });
                                        }
                                    });

                                    $('#showActive').on('click', function()
                                    {
                                        $('#archivedJobs').addClass('hidden');
                                        $('#activeJobs').removeClass('hidden');
                                    });
                                });
                            </script>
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
            $('#activeJobTable').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>
</body>

</html>