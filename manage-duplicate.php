<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$lid = isset($_GET['lid']) ? $_GET['lid'] : 0;

$duplicate = $scdb->get_row("SELECT l.firstName, l.lastName, l.emailAddress, l.tel, l.dateAdded, l.dob, l.potentialDuplicateOf, a.line1, a.line2, a.line3, CONCAT(a.line1, ', ', a.line3) AS address, a.postcode FROM leads l LEFT JOIN onboarding_address a ON l.ID = a.leadID WHERE l.ID = '" . $lid . "';");
$original = $scdb->get_row("SELECT l.firstName, l.lastName, l.emailAddress, l.tel, l.dateAdded, l.dob, CONCAT(a.line1, ', ', a.line3) AS address, a.postcode FROM leads l LEFT JOIN onboarding_address a ON l.ID = a.leadID WHERE l.ID = '" . $duplicate->potentialDuplicateOf . "';");

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['merge'] == "merge") 
{
    $insertArgs =
    [
        'firstName' => $duplicate->firstName,
        'lastName' => $duplicate->lastName,
        'emailAddress' => $duplicate->emailAddress,
        'tel' => $duplicate->tel,
        'dob' => $duplicate->dob
    ];
    
    $conditions =
    [
        'ID' => $duplicate->potentialDuplicateOf
    ];
    
    $updated = simpleUpdate("leads", $insertArgs, $conditions);

    $insertArgs =
    [
        'line1' => $duplicate->line1,
        'line2' => $duplicate->line2,
        'line3' => $duplicate->line3,
        'postcode' => $duplicate->postcode
    ];
    
    $conditions =
    [
        'leadID' => $duplicate->potentialDuplicateOf
    ];
    
    $updated = simpleUpdate("onboarding_address", $insertArgs, $conditions);

    $conditions =
    [
        'ID' => $lid
    ];
    
    $deleted = simpleDelete('leads', $conditions);
    header("Location: duplicate-report.php");
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['new'] == "new") 
{
    $insertArgs =
    [
        'potentialDuplicateOf' => 0,
        'active' => 1
    ];
    
    $conditions =
    [
        'ID' => $lid
    ];
    
    $updated = simpleUpdate("leads", $insertArgs, $conditions);
    header("Location: duplicate-report.php");
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['discard'] == "discard") 
{
    $conditions =
    [
        'ID' => $lid
    ];
    
    $deleted = simpleDelete('leads', $conditions);
    header("Location: duplicate-report.php");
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
            <p class="loader__label">Manage Duplicate</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php 
		    get_topbar();
            get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php 
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Manage Duplicate");
                    close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Potential Duplicate</h4>
                                <div class="row py-2" style="background-color: <?php echo $original->firstName . " " . $original->lastName == $duplicate->firstName . " " . $duplicate->lastName ? "#339933AA" : "white"; ?>">
                                    <div class="col-4"><strong>Full Name:</strong></div>
                                    <div class="col-8 text-end" style="text-align: right;"><?php echo $duplicate->firstName . " " . $duplicate->lastName; ?></div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2" style="background-color: <?php echo $original->emailAddress == $duplicate->emailAddress ? "#339933AA" : "white"; ?>">
                                    <div class="col-4"><strong>Email Address:</strong></div>
                                    <div class="col-8 text-end" style="text-align: right;"><?php echo $duplicate->emailAddress; ?></div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2" style="background-color: <?php echo $original->tel == $duplicate->tel ? "#339933AA" : "white"; ?>">
                                    <div class="col-4"><strong>Phone Number:</strong></div>
                                    <div class="col-8 text-end" style="text-align: right;"><?php echo $duplicate->tel; ?></div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2" style="background-color: <?php echo  date("jS F Y", strtotime($original->dob)) == date("jS F Y", strtotime($duplicate->dob)) ? "#339933AA" : "white"; ?>">
                                    <div class="col-4"><strong>DOB:</strong></div>
                                    <div class="col-8 text-end" style="text-align: right;"><?php echo date("jS F Y", strtotime($duplicate->dob)); ?></div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2" style="background-color: <?php echo $original->address == $duplicate->address ? "#339933AA" : "white"; ?>">
                                    <div class="col-4"><strong>Address:</strong></div>
                                    <div class="col-8 text-end" style="text-align: right;"><?php echo $duplicate->address; ?></div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2" style="background-color: <?php echo $original->postcode == $duplicate->postcode ? "#339933AA" : "white"; ?>">
                                    <div class="col-4"><strong>Postcode:</strong></div>
                                    <div class="col-8 text-end" style="text-align: right;"><?php echo $duplicate->postcode; ?></div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2" style="background-color: <?php echo date("jS F Y", $original->dateAdded) == date("jS F Y", $duplicate->dateAdded) ? "#339933AA" : "white"; ?>">
                                    <div class="col-4"><strong>Date Added:</strong></div>
                                    <div class="col-8 text-end" style="text-align: right;"><?php echo date("jS F Y", $duplicate->dateAdded); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Original Learner</h4>
                                <div class="row py-2" style="background-color: <?php echo $original->firstName . " " . $original->lastName == $duplicate->firstName . " " . $duplicate->lastName ? "#339333AA" : "white"; ?>">
                                    <div class="col-4"><strong>Full Name:</strong></div>
                                    <div class="col-8 text-end" style="text-align: right;"><?php echo $original->firstName . " " . $original->lastName; ?></div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2" style="background-color: <?php echo $original->emailAddress == $duplicate->emailAddress ? "#339933AA" : "white"; ?>">
                                    <div class="col-4"><strong>Email Address:</strong></div>
                                    <div class="col-8 text-end" style="text-align: right;"><?php echo $original->emailAddress; ?></div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2" style="background-color: <?php echo $original->tel == $duplicate->tel ? "#339933AA" : "white"; ?>">
                                    <div class="col-4"><strong>Phone Number:</strong></div>
                                    <div class="col-8 text-end" style="text-align: right;"><?php echo $original->tel; ?></div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2" style="background-color: <?php echo  date("jS F Y", strtotime($original->dob)) == date("jS F Y", strtotime($duplicate->dob)) ? "#339933AA" : "white"; ?>">
                                    <div class="col-4"><strong>DOB:</strong></div>
                                    <div class="col-8 text-end" style="text-align: right;"><?php echo date("jS F Y", strtotime($original->dob)); ?></div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2" style="background-color: <?php echo $original->address == $duplicate->address ? "#339933AA" : "white"; ?>">
                                    <div class="col-4"><strong>Address:</strong></div>
                                    <div class="col-8 text-end" style="text-align: right;"><?php echo $original->address; ?></div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2" style="background-color: <?php echo $original->postcode == $duplicate->postcode ? "#339933AA" : "white"; ?>">
                                    <div class="col-4"><strong>Postcode:</strong></div>
                                    <div class="col-8 text-end" style="text-align: right;"><?php echo $original->postcode; ?></div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2" style="background-color: <?php echo date("jS F Y", $original->dateAdded) == date("jS F Y", $duplicate->dateAdded) ? "#339933AA" : "white"; ?>">
                                    <div class="col-4"><strong>Date Added:</strong></div>
                                    <div class="col-8 text-end" style="text-align: right;"><?php echo date("jS F Y", $original->dateAdded); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Actions</h4>
                                <form method="POST">
                                    <h5><strong>Merge Learners</strong></h5>
                                    <p>Merging learners will update the original learner with any changes in the duplicate learner and then delete the duplicate learner.</p>
                                    <button type="submit" name="merge" value="merge" class="btn btn-block btn-info">Merge Learners</button>
                                    <hr class="my-2">
                                    <h5><strong>Create New Learner</strong></h5>
                                    <p>Creating a new record will add the duplicate learner as an individual learner with no relation to the original.</p>
                                    <button type="submit" name="new" value="new" class="btn btn-block btn-info">Create New Learner</button>
                                    <hr class="my-2">
                                    <h5><strong>Discard Duplicate</strong></h5>
                                    <p>Discarding the duplicate will delete the duplicate record without making changes to the original.</p>
                                    <button type="submit" name="discard" value="discard" class="btn btn-block btn-danger">Discard Duplicate</button>
                                </form>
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
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
</body>

</html>