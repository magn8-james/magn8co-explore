<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_cohort_status'] == 'add_status') {
    $cnt = $scdb->get_var("SELECT COUNT(*) FROM compliance_status WHERE type = 0;");
    $po = $cnt + 1;
    $inserted = $scdb->insert('compliance_status', ['status' => $_POST['new_status'], 'type' => 0, 'ordering' => $po, 'active' => 1]);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_learner_status'] == 'add_status') {
    $cnt = $scdb->get_var("SELECT COUNT(*) FROM compliance_status WHERE type = 1;");
    $po = $cnt + 1;
    $inserted = $scdb->insert('compliance_status', ['status' => $_POST['new_status'], 'type' => 1, 'ordering' => $po, 'active' => 1]);
}
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<link href="assets/node_modules/typeahead.js-master/dist/typehead-min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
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
            <p class="loader__label">Compliance Journey</p>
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
                        <h2 class="text-themecolor w600"><b>Compliance Journey</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Compliance Journey</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Cohort Statuses</h4>
                                <div class="table-responsive mt-2">
                                    <table class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Status</th>
                                                <th>Cases in Status</th>
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody class="eoi_row_position">
                                            <?php
                                            $statuses = $scdb->get_results("SELECT * FROM compliance_status WHERE type = 0 ORDER BY ordering ASC");
                                            foreach ($statuses as $status) {
                                                $st_count = $scdb->get_var("SELECT COUNT(*) FROM course_cohorts WHERE complianceStatus = '" . $status->ID . "'");
                                            ?>
                                                <tr id="<?php echo $status->ID; ?>">
                                                    <td><?php echo $status->ordering; ?></td>
                                                    <td><?php echo $status->status; ?></td>
                                                    <td><?php echo $st_count; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($st_count == 0) {
                                                            if ($status->active == 1) {
                                                        ?>
                                                                <form action="toggle-item.php" method="POST" style="display:inline;">
                                                                    <input type="hidden" name="table" value="compliance_status">
                                                                    <input type="hidden" name="id" value="<?= $status->ID; ?>">
                                                                    <input type="hidden" name="origin" value="compliance-status">
                                                                    <button type="submit" title="Turn off Cases" style="border:none; background:none; color:forestgreen; cursor:pointer;">
                                                                        <i class="fas fa-check-circle fa-lg"></i>
                                                                    </button>
                                                                </form>
                                                            <?php
                                                            } else {
                                                            ?>
                                                                <form action="toggle-item.php" method="POST" style="display:inline;">
                                                                    <input type="hidden" name="table" value="compliance_status">
                                                                    <input type="hidden" name="id" value="<?= $status->ID; ?>">
                                                                    <input type="hidden" name="origin" value="compliance-status">
                                                                    <button type="submit" title="Turn On Cases" style="border:none; background:none; color:red; cursor:pointer;">
                                                                        <i class="fas fa-ban fa-lg"></i>
                                                                    </button>
                                                                </form>
                                                        <?php
                                                            }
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
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Learner Statuses</h4>
                                <div class="table-responsive mt-2">
                                    <table class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Status</th>
                                                <th>Cases in Status</th>
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody class="eoi_row_position_2">
                                            <?php
                                            $statuses = $scdb->get_results("SELECT * FROM compliance_status WHERE type = 1 ORDER BY ordering ASC");
                                            foreach ($statuses as $status) {
                                                $st_count = $scdb->get_var("SELECT COUNT(*) FROM leads WHERE complianceStatus = '" . $status->ID . "'");
                                            ?>
                                                <tr id="<?php echo $status->ID; ?>">
                                                    <td><?php echo $status->ordering; ?></td>
                                                    <td><?php echo $status->status; ?></td>
                                                    <td><?php echo $st_count; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($st_count == 0) {
                                                            if ($status->active == 1) {
                                                        ?>
                                                                <form action="toggle-item.php" method="POST" style="display:inline;">
                                                                    <input type="hidden" name="table" value="compliance_status">
                                                                    <input type="hidden" name="id" value="<?= $status->ID; ?>">
                                                                    <input type="hidden" name="origin" value="compliance-status">
                                                                    <button type="submit" title="Turn off Cases" style="border:none; background:none; color:forestgreen; cursor:pointer;">
                                                                        <i class="fas fa-check-circle fa-lg"></i>
                                                                    </button>
                                                                </form>
                                                            <?php
                                                            } else {
                                                            ?>
                                                                <form action="toggle-item.php" method="POST" style="display:inline;">
                                                                    <input type="hidden" name="table" value="compliance_status">
                                                                    <input type="hidden" name="id" value="<?= $status->ID; ?>">
                                                                    <input type="hidden" name="origin" value="compliance-status">
                                                                    <button type="submit" title="Turn On Cases" style="border:none; background:none; color:red; cursor:pointer;">
                                                                        <i class="fas fa-ban fa-lg"></i>
                                                                    </button>
                                                                </form>
                                                        <?php
                                                            }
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

                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h3>Add a New Status</h3>
                                <p>Use the form below to add a new status to your system. Once you have added the status to your preferred journey, you can then Drag / Drop the new status into the correct order.</p>
                                <form method="post">
                                    <h4 class="mt-3">New Cohort Status</h4>
                                    <p>Give the cohort status a name to be used.</p>
                                    <input type="text" name="new_status" class="form-control" placeholder="new status name..." required>
                                    <button type="submit" name="add_cohort_status" value="add_status" class="btn btn-info mt-3"><i class="fa fa-plus-circle"></i> Add Cohort Status</button>
                                </form>
                                <form method="post">
                                    <h4 class="mt-3">New Learner Status</h4>
                                    <p>Give the learner status a name to be used.</p>
                                    <input type="text" name="new_status" class="form-control" placeholder="new status name..." required>
                                    <button type="submit" name="add_learner_status" value="add_status" class="btn btn-info mt-3"><i class="fa fa-plus-circle"></i> Add Learner Status</button>
                                </form>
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
    <script src="assets/node_modules/typeahead.js-master/dist/typeahead.bundle.min.js"></script>
    <script src="assets/node_modules/typeahead.js-master/typeahead.init.js"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

    <script type="text/javascript">
        $(".eoi_row_position").sortable({
            delay: 150,
            stop: function() {
                var selectedData = new Array();
                $('.eoi_row_position>tr').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        });
        $(".eoi_row_position_2").sortable({
            delay: 150,
            stop: function() {
                var selectedData = new Array();
                $('.eoi_row_position_2>tr').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        });

        function updateOrder(data) {
            $.ajax({
                url: "compliance-status-position.php",
                type: 'post',
                data: {
                    position: data
                },
                success: function(data) {
                    //toastr.success('Your Change Successfully Saved.');
                }
            })
        }
    </script>
</body>

</html>