<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_user'] == 'add_user') {
    $inserted = $scdb->insert('admin_users', ['username' => preg_replace('/\s+/', '', addslashes($_POST['username'])), 'password' => password_hash($_POST['password'], PASSWORD_BCRYPT), 'userLevel' => $_POST['user_level'], 'firstName' => preg_replace('/\s+/', '', addslashes($_POST['first_name'])), 'lastName' => preg_replace('/\s+/', '', addslashes($_POST['last_name'])), 'emailAddress' => preg_replace('/\s+/', '', addslashes($_POST['email_address'])), 'tel' => $_POST['tel'], 'personalTel' => $_POST['personalTel'], 'departments' => serialize($_POST['type'])]);
    header('Location: view-users.php');
}
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Add User</p>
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
                        <h2 class="text-themecolor w600">Add a New User</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="view-users.php">View Users</a></li>
                                <li class="breadcrumb-item active">Add New User</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">User Details</h4>
                                <form class="form-horizontal p-t-20" method="post">
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="first_name" class="col-sm-3 control-label">First Name*</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <input type="text" name="first_name" class="form-control" id="first_name" placeholder="First Name" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="last_name" class="col-sm-3 control-label">Last Name*</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <input type="text" name="last_name" class="form-control" id="last_name" placeholder="Last Name" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="email_address" class="col-sm-3 control-label">Email</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                                <input type="email" name="email_address" class="form-control" id="Email Address" placeholder=" Email Address">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="col-sm-3 control-label">Tel</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                                <input type="text" name="tel" class="form-control" id="tel" placeholder=" Telephone Number">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Dedicated Telephone Number</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                                <input type="text" name="personalTel" class="form-control" id="personalTel" placeholder="Dedicated Telephone Number">
                                            </div>
                                        </div>
                                    </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Username &amp; Type</h4>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label for="username" class="col-sm-3 control-label">Username*</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                            <input type="text" name="username" class="form-control" id="username" value="<?php echo $user['username']; ?>" placeholder="Username">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="userlevel" class="col-sm-3 control-label">Password*</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-lock"></i></span></div>
                                            <input type="password" name="password" class="form-control" id="password" placeholder="password">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <label for="userlevel" class="col-sm-3 control-label">User Level*</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                            <select name="user_level" id="userlevel" class="form-control" required>
                                                <option value="" selected>please select...</option>
                                                <?php
                                                $levels = $scdb->get_results("SELECT * FROM user_levels WHERE active = '1' ORDER BY ID ASC");
                                                foreach ($levels as $level) { ?>
                                                    <option value="<?php echo $level->ID; ?>" <?php if ($level->ID == $user['userLevel']) { ?>selected<?php } ?>><?php echo $level->userType; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        &nbsp;
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Departmental Access</h4>
                                <h6 class="card-subtitle">Choose which departments the user can access. You can select multiples or All Departments.</h6>
                                <div class="d-flex flex-wrap">
                                    <?php
                                    $departments = $scdb->get_results("SELECT * FROM user_department WHERE active = 1 ORDER BY department ASC;", ARRAY_A);
                                    $dep_types = unserialize($user['departments']);
                                    foreach ($departments as $i => $dep) { ?>
                                        <div class="col-4">
                                            <label class="row align-items-center mt-4">
                                                <div class="col-2 text-center">
                                                    <input type="checkbox" name="type[]" class="jp-tick" value="<?php echo $dep['ID']; ?>" <?php echo in_array($dep['ID'], $dep_types) ? 'checked' : ''; ?>>
                                                </div>
                                                <div class="col-9">
                                                    <span class="control-label"><?php echo $dep['department']; ?></span>
                                                </div>
                                            </label>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row mb-5">
                            <div class="col-sm-9">
                                <button type="submit" name="add_user" value="add_user" class="btn btn-info btn-lg waves-effect waves-light">Add User</button> <a href="view-users.php"><button type="button" class="btn btn-danger btn-lg">Cancel</button></a>
                            </div>
                        </div>
                        </form>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h3>Information</h3>
                                <p>To add a new user to the system, fill in the details to the left, choose their respective user level and which department tools they can access.</p>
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
    <script>
        $(document).ready(function() {
            function setupPhoneValidation(inputId) {
                $(inputId).on('keypress', function(e) {
                    var regex = new RegExp("^[0-9+]$");
                    var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);

                    if (!regex.test(str)) {
                        e.preventDefault();
                        $(this).css('border-color', 'red');

                        if (!$(this).next('.error-msg').length) {
                            $(this).after('<div class="error-msg" style="color: red;">&emsp;Invalid character</div>');
                        }

                        setTimeout(() => {
                            $(this).css('border-color', '');
                            $('.error-msg').remove();
                        }, 2000);
                    }
                });
            }

            setupPhoneValidation('#tel');
            setupPhoneValidation('#personalTel');
        });
    </script>
</body>

</html>