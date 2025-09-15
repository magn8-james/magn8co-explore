<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);


$utid = $_GET['utid'];
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['edit_access'] == 'edit_access') {

    $featuresTabAccess = [
        (object) ["name" => "Dashboard", "value" => isset($_POST['Dashboard']) ? 1 : 0],
        (object) ["name" => "Reports", "value" => isset($_POST['Reports']) ? 1 : 0],
        (object) ["name" => "Funders", "value" => isset($_POST['Funders']) ? 1 : 0],
        (object) ["name" => "Courses", "value" => isset($_POST['Courses']) ? 1 : 0],
        (object) ["name" => "Employers", "value" => isset($_POST['Employers']) ? 1 : 0],
        (object) ["name" => "Job_Centres", "value" => isset($_POST['Job_Centres']) ? 1 : 0],
        (object) ["name" => "Learners", "value" => isset($_POST['Learners']) ? 1 : 0],
        (object) ["name" => "ILR", "value" => isset($_POST['ILR']) ? 1 : 0],
        (object) ["name" => "Bookings", "value" => isset($_POST['Bookings']) ? 1 : 0],
        (object) ["name" => "Marketing", "value" => isset($_POST['Marketing']) ? 1 : 0],
        (object) ["name" => "Tools", "value" => isset($_POST['Tools']) ? 1 : 0],
        (object) ["name" => "Paperwork", "value" => isset($_POST['Paperwork']) ? 1 : 0]
    ];

    $newAccess = serialize($featuresTabAccess);

    $userTypeName = isset($_POST['userType']) ? $scdb->escape($_POST['userType']) : '';

    $updated = $scdb->query("UPDATE user_levels SET access = '{$newAccess}', userType = '{$userTypeName}' WHERE ID = " . intval($utid));
}



$ut = $scdb->get_row("SELECT * FROM user_levels WHERE ID = " . $utid);
$onboardingPages = $scdb->get_results("SELECT * FROM onboardingPages ORDER BY step ASC;");
$access = unserialize($ut->access);

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
    <script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Edit Privileges</p>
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
                        <h2 class="text-themecolor w600">Edit Privileges</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Edit Privileges</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Editing User Type</h4>
                                <form class="form-horizontal" method="post">
                                        <div class="form-group row mt-3">
                                        <label class="col-sm-3 col-form-label">User Type Name</label>
                                        <div class="col-sm-9">
                                            <input type="text" name="userType" class="form-control" value="<?php echo htmlspecialchars($ut->userType); ?>" required>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="d-flex flex-wrap">
                                                <?php
                                                foreach ($access as $tab) { ?>
                                                    <div class="col-4">
                                                        <label class="row align-items-center mt-4">
                                                            <div class="col-2 text-center">
                                                                <input type="checkbox" name="<?php echo $tab->name; ?>" class="jp-tick" value="<?php echo $tab->name; ?>" <?php echo $tab->value == 1 ? 'checked' : ''; ?>>
                                                            </div>
                                                            <div class="col-9">
                                                                <span class="control-label"><?php echo $tab->name; ?></span>
                                                            </div>
                                                        </label>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                        </div>

                        <div class="form-group row mb-5">
                            <div class="col-sm-9">
                                <button type="submit" name="edit_access" value="edit_access" class="btn btn-info btn-lg waves-effect waves-light">Edit Privileges</button> <a href="system-settings.php"><button type="button" class="btn btn-danger btn-lg">Cancel</button></a>
                            </div>
                        </div>
                        </form>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h4 class="card-title section_title">Information</h4>
                                <p>Modify which tabs this user type has access too.</p>
                                <p>This group will be able to see all tabs that are checked below.</p>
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