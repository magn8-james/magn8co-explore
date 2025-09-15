<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$courseID = isset($_GET['ccid']) ? $_GET['ccid'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addLink'] == 'addLink') 
{
    $name = isset($_POST['name']) ? $_POST['name'] : "";
    $url = isset($_POST['url']) ? $_POST['url'] : "";
    $type = isset($_POST['type']) ? $_POST['type'] : "";
    
    $fileName = $_FILES['linkLogo']['size'] > 0 ? uploadFile($_FILES["linkLogo"], "/course_link_docs/") : "";

    $inserted = $scdb->insert("eps_course_links",
    [
        "name" => $name,
        "url" => $url,
        "courseID" => $courseID,
        "type" => $type,
        "filePath" => $fileName,
        "addedAt" => time(),
        "addedBy" => $auid
    ]);
}

$links = $scdb->get_results("SELECT * FROM eps_course_links WHERE courseID = '" . $courseID . "';");

get_header_top(); 
?>
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="dist/css/custom.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<body class="horizontal-nav skin-megna fixed-layout">
<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css"/>
<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<?php 
    get_header_end(); 
?>
<div class="preloader">
    <div class="loader">
        <div class="loader__figure"></div>
        <p class="loader__label">Course Links</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Course Links");
                close_breadcrumbs();
            ?>

            <div class="row">
                <div class="col-12 col-md-8">
                    <form class="form-horizontal" method="post">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Course Links</h4>
                                <table id="active_cohorts" class="table display table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>URL</th>
                                            <th>Type</th>
                                            <th>Added At</th>
                                            <th>Added By</th>
                                            <th>Tools</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            foreach ($links as $link)
                                            {
                                                $user = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $link->addedBy . "';");
                                        ?>
                                                <tr>
                                                    <td><?= $link->name; ?></td>
                                                    <td><?= $link->url; ?></td>
                                                    <td><?= $link->type; ?></td>
                                                    <td><?= date("jS F Y", $link->addedAt); ?></td>
                                                    <td><?= $user->firstName . " " . $user->lastName; ?></td>
                                                    <td class="d-flex">
                                                        <a href="del-eps-course-link.php?id=<?php echo $link->ID; ?>&ccid=<?php echo $courseID; ?>" title="Delete Link"><i class="fas fa-trash-alt ml-1 fa-lg" style="color: red;"></i></a>
                                                    </td>
                                                </tr>
                                        <?php
                                            } 

                                            if (!is_array($links))
                                            {
                                        ?>
                                                <tr>
                                                    <td colspan="5" class="text-center">There are currently no links for this course.</td>
                                                </tr>
                                        <?php
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </form>	
                </div>
                <div class="col-12 col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Create Link</h4>
                            <form method="POST" enctype="multipart/form-data">
                                <hr class="mt-2 mb-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Name:</strong></div>
                                    <div class="col-8">
                                        <input type="text" name="name" class="form-control" placeholder="Link Name" required>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>URL:</strong></div>
                                    <div class="col-8">
                                        <input type="text" name="url" class="form-control" placeholder="Link URL" required>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Type:</strong></div>
                                    <div class="col-8">
                                        <select name="type" class="form-control" id="linkType" required>
                                            <option value="">--- Please Select ---</option>
                                            <option value="Resource">Resource</option>
                                            <option value="Dashboard">Dashboard</option>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div id="linkLogo" class="hidden">
                                    <div class="row py-2">
                                        <div class="col-4 d-flex align-items-center"><strong>Logo:</strong></div>
                                        <div class="col-8">
                                            <input type="file" name="linkLogo" class="dropify">
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                </div>
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Create:</strong></div>
                                    <div class="col-8">
                                        <button type="submit" class="btn btn-block btn-success" name="addLink" value="addLink">Create Link</button>
                                    </div>
                                </div>
                                <hr class="my-0">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $("#linkType").on("change", function ()
        {
            $("#linkLogo").addClass("hidden");

            if ($(this).val() == "Dashboard")
            {
                
                $("#linkLogo").removeClass("hidden");
            }
        });
    </script>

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
<script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
<script>
    $(function () {
        $('.dropify').dropify();
    });
</script>
</body>

</html>