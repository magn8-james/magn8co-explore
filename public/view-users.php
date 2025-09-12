<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';
$s = isset($_GET['s']) ? $_GET['s'] : 'all';
$u = isset($_GET['u']) ? $_GET['u'] : 'all';
$d = isset($_GET['d']) ? $_GET['d'] : 99;
$de = $d;
$de = '"' . $de . '"';
$all = 6;
$search_all = '"' . $all . '"';
if ($s == 'all') {
    $status = " AND active < '2'";
} elseif ($s == 'active') {
    $status = " AND active = '1'";
} else {
    $status = " AND active = '0'";
}
if ($u == 'all') {
    $utype = " AND userLevel > '0'";
} else {
    $utype = " AND userLevel = '$u'";
}
if ($d == 99) {
    $dept = " WHERE departments != ''";
} else {
    $dept = " WHERE (departments LIKE '%" . $de . "%' OR departments LIKE '%" . $search_all . "%')"; // This could have issues if someone is assigned more than 22 departments (but what are the chances)
}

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
            <p class="loader__label">View Users</p>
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
                        <h2 class="text-themecolor w600"><b>View Users</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="view-users.php">Home</a></li>
                                <li class="breadcrumb-item active">View Users</li>
                            </ol>
                            <a href="add-user.php"><button type="button"
                                    class="btn btn-info d-none d-lg-block m-l-15"><i class="fas fa-user-plus"></i> Add
                                    User</button></a>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row" style="background: #edf1f5;padding: 10px;">
                                    <div class="col-12 col-md-4">
                                        <select onchange="location = this.options[this.selectedIndex].value;"
                                            class="form-control">
                                            <option value="view-users.php?d=99&s=<?php echo $s; ?>&&u=<?php echo $u; ?>"
                                                <?php if ($u == 'all') { ?>selected
                                                <?php } ?>>All Departments
                                            </option>
                                            <?php
                                            $deps = $scdb->get_results("SELECT * FROM user_department WHERE active = '1' ORDER BY department ASC");
                                            foreach ($deps as $dep) { ?>
                                                <option
                                                    value="view-users.php?d=<?php echo $dep->ID; ?>&s=<?php echo $s; ?>&u=<?php echo $u; ?>"
                                                    <?php if ($d == $dep->ID) { ?>selected
                                                    <?php } ?>>
                                                    <?php echo $dep->department; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <select onchange="location = this.options[this.selectedIndex].value;"
                                            class="form-control">
                                            <option value="view-users.php?u=all&s=<?php echo $s; ?>&d=<?php echo $d; ?>"
                                                <?php if ($u == 'all') { ?>selected
                                                <?php } ?>>All User Types
                                            </option>
                                            <?php
                                            $uts = $scdb->get_results("SELECT * FROM user_levels WHERE active = '1' ORDER BY userType ASC");
                                            foreach ($uts as $ut) { ?>
                                                <option
                                                    value="view-users.php?u=<?php echo $ut->ID; ?>&s=<?php echo $s; ?>&d=<?php echo $d; ?>"
                                                    <?php if ($u == $ut->ID) { ?>selected
                                                    <?php } ?>>
                                                    <?php echo $ut->userType; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <select onchange="location = this.options[this.selectedIndex].value;"
                                            class="form-control">
                                            <option value="view-users.php?s=all&d=<?php echo $d; ?>&u=<?php echo $u; ?>"
                                                <?php if ($s == 'all') { ?>selected
                                                <?php } ?>>All User Status
                                            </option>
                                            <option
                                                value="view-users.php?s=active&d=<?php echo $d; ?>&u=<?php echo $u; ?>"
                                                <?php if ($s == 'active') { ?>selected
                                                <?php } ?>>Active Users
                                            </option>
                                            <option
                                                value="view-users.php?s=inactive&d=<?php echo $d; ?>&u=<?php echo $u; ?>"
                                                <?php if ($s == 'inactive') { ?>selected
                                                <?php } ?>>Deactivated Users
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 mt-4 pl-4">
                                    <h4 class="card-title">Your Users </h4>
                                    <h6 class="card-subtitle">View and Edit users</h6>
                                </div>

                                <div class="table-responsive mt-40">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Username</th>
                                                <th>Password</th>
                                                <th>User Type</th>
                                                <th>Email Address</th>
                                                <th>Dedicated Telephone Number</th>
                                                <th>Departments</th>
                                                <th>Active</th>
                                                <th>Create Date</th>
                                                <?php
                                                $allowedUsers = ['1', '2', '5', '19'];
                                                if (in_array($aul, $allowedUsers)) {
                                                ?>
                                                    <th>Last Login</th>
                                                <?php
                                                }
                                                ?>
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $users = $scdb->get_results("SELECT * FROM admin_users $dept $utype $status ORDER BY firstName ASC");
                                            foreach ($users as $user) {
                                                if ($user->truk == 1 && $user->flesh == 1) {
                                                    $businesses = "TRUK, Flesh";
                                                } elseif ($user->truk == 1 && $user->flesh == 0) {
                                                    $businesses = "TRUK";
                                                } elseif ($user->truk == 0 && $user->flesh == 1) {
                                                    $businesses = "Flesh";
                                                }
                                            ?>
                                                <tr>
                                                    <td>
                                                        <?php echo stripslashes($user->firstName) . " " . stripslashes($user->lastName); ?>
                                                    </td>
                                                    <td>
                                                        <?php echo stripslashes($user->username); ?>
                                                    </td>
                                                    <td><i class="fa fa-unlock-alt fa-lg"></i> <a
                                                            href="reset-password.php?uid=<?php echo $user->userID; ?>">reset
                                                            password</a></td>
                                                    <td>
                                                        <?php $usertype = $scdb->get_results("SELECT * FROM user_levels WHERE ID = '" . $user->userLevel . "'", ARRAY_A)[0];
                                                        echo $usertype['userType']; ?>
                                                    </td>
                                                    <td><a href="mailto:<?php echo stripslashes($user->emailAddress); ?>" target="_blank">
                                                            <?php echo stripslashes($user->emailAddress); ?>
                                                        </a></td>
                                                    <td>
                                                        <?php echo $user->tel; ?>
                                                    </td>
                                                    <td>
                                                        <?php

                                                        $departments = $scdb->get_results("SELECT * FROM user_department WHERE active = 1 ORDER BY department ASC;", ARRAY_A);
                                                        $dep_types = unserialize($user->departments) ?: [];
                                                        foreach ($departments as $i => $dep) {
                                                            $show_dep = in_array($dep['ID'], $dep_types) ? $dep['department'] . "<br>" : '';
                                                            echo $show_dep;
                                                        } ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($user->active == 1) {
                                                            $active = 'active';
                                                            $color = "color:green;";
                                                        } else {
                                                            $active = 'deactivated';
                                                            $color = "color:red;";
                                                        } ?>
                                                        <span style="<?php echo $color; ?>">
                                                            <?php echo $active; ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php echo date('d/m/Y', strtotime($user->createDate)); ?>
                                                    </td>
                                                    <?php
                                                    if (in_array($aul, $allowedUsers)) {
                                                    ?>
                                                        <td><?php echo date('d/m/Y \a\t H:i', $user->lastLogin); ?></td>
                                                    <?php
                                                    }
                                                    ?>
                                                    <td>
                                                        <a href="edit-user.php?uid=<?php echo $user->userID; ?>"
                                                            title="edit profile"><i class="fas fa-pencil-alt fa-lg"></i></a>
                                                        <?php
                                                        if ($aul == 1) {
                                                            if ($user->active == 1) {
                                                        ?>
                                                                |<form action="toggle-item.php" method="POST" style="display:inline;">
                                                                    <input type="hidden" name="table" value="admin_users">
                                                                    <input type="hidden" name="id" value="<?php echo $user->userID; ?>">
                                                                    <input type="hidden" name="origin" value="view-users">
                                                                    <button type="submit" title="Deactivate Account" style="border:none;background:none;color:#9fc51a;cursor:pointer;">
                                                                        <i class="fas fa-check-circle fa-lg"></i>
                                                                    </button>
                                                                </form>

                                                            <?php
                                                            } else {
                                                            ?>
                                                                <form action="toggle-item.php" method="POST" style="display:inline;">
                                                                    <input type="hidden" name="table" value="admin_users">
                                                                    <input type="hidden" name="id" value="<?php echo $user->userID; ?>">
                                                                    <input type="hidden" name="origin" value="view-users">
                                                                    <button type="submit" title="Activate Account" style="border:none;background:none;color:red;cursor:pointer;">
                                                                        <i class="fas fa-ban fa-lg"></i>
                                                                    </button>
                                                                </form>
                                                            <?php
                                                            }
                                                        }
                                                        $departments = unserialize($user->departments);
                                                        if (is_array($departments) && in_array(27, $departments)) {
                                                            if ($user->availableRecruiter == 0) {
                                                            ?>
                                                                |<a href="toggle-available.php?id=<?php echo $user->userID; ?>" title="Mark Available"><i class="fas fa-thumbs-up fa-lg"></i></a>
                                                            <?php
                                                            } else {
                                                            ?>
                                                                <a href="toggle-available.php?id=<?php echo $user->userID; ?>" title="Mark Unavailable"><i class="far fa-thumbs-up fa-lg"></i></a>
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
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>
</body>

</html>