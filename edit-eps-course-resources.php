<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$courseID = isset($_GET['ccid']) ? $_GET['ccid'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_file'] == 'add_file') 
{
    if ($_FILES['fileToUpload']['size'] > 0)
    {
        $filePath = uploadFile($_FILES["fileToUpload"], "/resource_files/");
        $fileName = isset($_POST['fileName']) ? addslashes($_POST['fileName']) : "";

        $inserted = $scdb->insert("eps_course_resources",
        [
            "name" => $fileName,
            "courseID" => $courseID,
            "time" => time(),
            "filePath" => $filePath
        ]);
	}
}

$resources = $scdb->get_results("SELECT * FROM eps_course_resources WHERE courseID = '" . $courseID . "' AND active = 1;");

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="dist/css/custom.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<body class="horizontal-nav skin-megna fixed-layout">
<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css"/>
<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>
<div class="preloader">
    <div class="loader">
        <div class="loader__figure"></div>
        <p class="loader__label">Build a Course</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Course Resources");
                close_breadcrumbs();
            ?>

            <div class="row">
                <div class="col-12 col-md-8">
                    <form class="form-horizontal" method="post">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Resource List</h4>
                                <table id="active_cohorts" class="table display table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Files</th>
                                            <th>Tags</th>
                                            <th>Added</th>
                                            <th>Tools</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            foreach ($resources as $resource) 
                                            {
                                                $tags = unserialize($resource->tags);
                                                $tagList = "";
                                                foreach ($tags as $key => $tag)
                                                {
                                                    if ($key >= 1)
                                                    {
                                                        $tagList .= ", ";
                                                    }
                                                    $tagName = $scdb->get_var("SELECT name FROM resource_tags WHERE ID = '" . $tag . "';");
                                                    $tagList .= $tagName;
                                                }
                                        ?>
                                                <tr>
                                                    <td>
                                                        <a href="#" class="viewFile" data-path="<?= $resource->filePath; ?>"><?php echo $resource->name; ?></a>
                                                    </td>
                                                    <td><?php echo $tagList != "" ? $tagList : "No Tags"; ?></td>
                                                    <td><?php echo date("jS F Y", $resource->time); ?></td>
                                                    <td class="d-flex">
                                                        <a href="del-course-resource.php?cid=<?= $courseID; ?>&id=<?= $resource->ID; ?>" title="Delete File"><i class="fas fa-trash-alt ml-1 fa-lg" style="color: red;"></i></a>
                                                    </td>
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
                            <h4 class="card-title section_title">Upload File</h4>
                            <form method="POST" enctype="multipart/form-data">
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <input type="file" name="fileToUpload" class="dropify">
                                        <label for="fileName" class="col-sm-12 control-label mb-0 mt-2">File Name</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-file"></i></span></div>
                                            <input type="text" name="fileName" class="form-control" placeholder="File Name...">
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-md btn-info" name="add_file" value="add_file">Upload File</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).on("click", ".viewFile", function() 
        {
            let filepath = $(this).data("path");

            $.ajax(
            {
                type: 'POST',
                url: 'create-file-pointer.php',
                data: 
                {
                    filepath: filepath
                },
                success: function(code) 
                {
                    $(location).attr('href', "file-viewer.php?id=" + code);
                }
            });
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