<?php
include 'load.php'; 

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['resetPassword'] == 'resetPassword') {
    $updated = $scdb->query("UPDATE admin_users SET password = '".password_hash($_POST['password'], PASSWORD_BCRYPT)."' WHERE userID = '".$auid."'");
	header('Location: index.php');
}
get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Reset Password</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php 
		    get_topbar();
		?>
        <div class="row mt-5">
            <div class="col-12 col-md-6 offset-md-3">
                <div class="card mt-5">
                    <div class="card-body">
                        <div class="esign_section_title">
                            <h4 class="card-title mb-0">Reset Your Password</h4>
                        </div>
                        <p class="mt-4">Create a new password for the user below.</p>
                        <form class="form-horizontal p-t-20" method="post">
                            <div class="form-group row">
                                <label for="password" class="col-sm-3 control-label">New Password*</label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="ti-lock"></i></span></div>
                                        <input type="password" name="password" class="form-control" id="password" placeholder="Enter Password">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row m-b-0">
                                <div class="offset-sm-3 col-sm-9">
                                    <button type="submit" name="resetPassword" value="resetPassword" class="btn btn-info btn-lg waves-effect waves-light">Reset Password</button> <a href="index.php"><button type="button" class="btn btn-danger btn-lg">Cancel</button></a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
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
</body>

</html>