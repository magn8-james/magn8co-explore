<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$id = $_GET['id'];
$depts = $scdb->get_results("SELECT * FROM user_department WHERE active = 1 ORDER BY department ASC;");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['edit_teams'] == 'edit_teams') 
{
    $departments = [];

    foreach ($depts as $dept) {
        if (isset($_POST[$dept->ID]) && $_POST[$dept->ID] == 1) {
            $departments[] = $dept->ID;
        }
    }

    $newDepts = serialize($departments);
    $statusName = $scdb->escape($_POST['status_name']); 

    $updated = $scdb->query("UPDATE status SET depts = '" . $newDepts . "', status = '" . $statusName . "' WHERE ID = " . intval($id));

    header('Location: system-status.php');
    exit;
}


$status = $scdb->get_row("SELECT * FROM status WHERE ID = " . $id);
$access = unserialize($status->depts);

get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <body class="horizontal-nav skin-megna fixed-layout">
	<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
	<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Edit Status</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php 
		get_topbar();get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
					<!--- BREADCUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600">Edit Status</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Edit Status</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
                            <form class="form-horizontal" method="post">
                                <h4 class="card-title section_title">Edit Status Name</h4>
                                <div class="form-group">
                                    <input type="text" name="status_name" class="form-control form-control-lg" value="<?php echo htmlspecialchars($status->status); ?>" required>
                                </div>

									<div class="form-group row mt-3">
                                        <div class="col-sm-12">
											<div class="d-flex flex-wrap">
                                                <?php 
                                                foreach ($depts as $dept)
                                                { ?>
                                                    <div class="col-4">
                                                        <label class="row align-items-center mt-4">
                                                            <div class="col-2 text-center">
                                                                <input type="checkbox" name="<?php echo $dept->ID; ?>" class="jp-tick" value="1" <?php echo in_array($dept->ID, $access) ? 'checked' : '';?>>
                                                            </div>
                                                            <div class="col-9">
                                                                <span class="control-label"><?php echo $dept->department; ?></span>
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
                                    <button type="submit" name="edit_teams" value="edit_teams" class="btn btn-info btn-lg waves-effect waves-light">Edit Status</button> <a href="system-status.php"><button type="button" class="btn btn-danger btn-lg">Cancel</button></a>
                                </div>
                            </div>
                        </form>
                    </div>
					<div class="col-12 col-md-4">
						<div class="card bg-dark">
							<div class="card-body">
								<h4 class="card-title section_title">Information</h4>
								<p>Modify which teams this status is assigned too.</p>
							</div>
						</div>
					</div>
                </div>
            </div>
        </div>
		
		

        <footer class="footer">
            <?php include("inc/footer-text.php");?>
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