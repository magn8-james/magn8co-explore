<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$fid = isset($_GET['fid']) ? $_GET['fid'] : 0;
if ($fid != 0)
{
    $folder = $scdb->get_row("SELECT * FROM resource_folders WHERE ID = '" . $fid . "';");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_folder'] == 'add_folder') 
{
    $folderName = isset($_POST['folderName']) ? addslashes($_POST['folderName']) : "";
    $folderAccess = isset($_POST['folderAccess']) ? addslashes($_POST['folderAccess']) : "";
    $inserted = $scdb->insert("resource_folders",
    [
        "name" => $folderName,
        "private" => $folderAccess
    ]);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['del_folder'] == 'del_folder') 
{
    $deleted = $scdb->query("DELETE FROM resource_folders WHERE ID = '" . $fid . "';");
    header("Location: resource-center.php");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_access'] == 'add_access') 
{
    $course = isset($_POST['course']) ? addslashes($_POST['course']) : "";
    if ($course != "")
    {
        $access = unserialize($scdb->get_row("SELECT accessTo FROM eps_courses WHERE ID = '" . $course . "';")->accessTo);
        if (!isset($access) || !$access)
        {
            $access = [];
        }
    
        if (!in_array($fid, $access))
        {
            array_push($access, $fid);
        }

        $updated = $scdb->query("UPDATE eps_courses SET
            accessTo = '" . serialize($access) . "'
            WHERE ID = '" . $course . "';"
        );
    }

    $iqa = isset($_POST['iqa']) ? addslashes($_POST['iqa']) : "";
    $updated = $scdb->query("UPDATE resource_folders SET
        iqa = '" . $iqa . "'
        WHERE ID = '" . $fid . "';"
    );
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_file'] == 'add_file') 
{
    if ($_FILES['fileToUpload']['size'] > 0)
    {
		$rand = rand(10001,99999);
        $fileName = isset($_POST['fileName']) ? addslashes($_POST['fileName']) : "";
        move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], "uploaded_docs/" . $rand . "_" . $fid."_" . $_FILES["fileToUpload"]["name"]);

        $inserted = $scdb->insert("resource_files",
        [
            "folderID" => $fid,
            "name" => $fileName,
            "time" => time(),
            "filePath" => $rand . "_" . $fid . "_" . $_FILES["fileToUpload"]["name"]
        ]);
	}
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Resource Center");
                close_breadcrumbs();
            ?>

            <!--- PAGE CONTENT --->
            <div class="row">
                <div class="col-12 col-md-8">
                    <form class="form-horizontal" method="post">
                        <div class="card">
                            <div class="card-body">
                                <?php 
                                    if ($fid == 0)
                                    {
                                ?>
                                        <h4 class="card-title section_title">Resource Center</h4>
                                        <table id="active_cohorts" class="table display table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Folder</th>
                                                    <th>Access</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    if ($aul == 6)
                                                    {
                                                        $folders = $scdb->get_results("SELECT * FROM resource_folders WHERE iqa = 1;");
                                                    }
                                                    else
                                                    {
                                                        $folders = $scdb->get_results("SELECT * FROM resource_folders;");
                                                    }
                                                    foreach ($folders as $folder) 
                                                    {
                                                        if ($folder->private == 1)
                                                        {
                                                            //only show folders user has access to
                                                            if ($aul != 1)
                                                            {
                                                                $found = false;
                                                                $myCourses = $scdb->get_results("SELECT cc.accessTo FROM learner_eps_courses lc LEFT JOIN eps_courses cc ON lc.courseID = cc.ID WHERE lc.staffID = '" . $auid . "';");
                                                                foreach ($myCourses as $course)
                                                                {
                                                                    $access = unserialize($course->accessTo);
                                                                    if (in_array($folder->ID, $access))
                                                                    {
                                                                        $found = true;
                                                                        break;
                                                                    }
                                                                }
                                                                if (!$found)
                                                                {
                                                                    continue;
                                                                }
                                                            }

                                                            //count number of courses with access to folder
                                                            $courseNum = 0;
                                                            $courses = $scdb->get_col("SELECT accessTo FROM eps_courses WHERE active = 1;");
                                                            foreach ($courses as $course)
                                                            {
                                                                $access = unserialize($course);
                                                                if (in_array($folder->ID, $access))
                                                                {
                                                                    $courseNum += 1;
                                                                }
                                                            }
                                                            $s = $courseNum != 1 ? "s." : ".";
                                                            $privateText = "Accessed By " . $courseNum . " Course" . $s;
                                                        }
                                                        else
                                                        {
                                                            $privateText = "Public";
                                                        }
                                                ?>
                                                        <tr>
                                                            <td>
                                                                <a href="resource-center.php?fid=<?php echo $folder->ID; ?>"><?php echo $folder->name; ?></a>
                                                            </td>
                                                            <td><?php echo $privateText; ?></td>
                                                        </tr>
                                                <?php
                                                    } 
                                                ?>
                                            </tbody>
                                        </table>
                                <?php
                                    }
                                    else
                                    {
                                ?>
                                        <h4 class="card-title section_title d-flex justify-content-between">
                                            <span><?php echo $folder->name; ?></span>
                                            <a href="resource-center.php">
                                                <i class="fas fa-hand-point-up fa-lg" title="Exit Folder" style="color: white;"></i>
                                            </a>
                                        </h4>
                                        <table id="active_cohorts" class="table display table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Files</th>
                                                    <th>Added</th>
                                                    <th>Tools</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $files = $scdb->get_results("SELECT * FROM resource_files WHERE folderID = '" . $fid . "' AND active = 1;");
                                                    $canDelete = count($files) == 0;
                                                    foreach ($files as $file) 
                                                    {
                                                ?>
                                                        <tr>
                                                            <td>
                                                                <a href="uploaded_docs/<?php echo $file->filePath; ?>"><?php echo $file->name; ?></a>
                                                            </td>
                                                            <td><?php echo date("jS F Y", $file->time); ?></td>
                                                            <td><a href="del-resource-center-file.php?fid=<?php echo $fid; ?>&id=<?php echo $file->ID; ?>" title="Delete File"><i class="fas fa-trash-alt ml-2 fa-lg" style="color: red;"></i></a></td>
                                                        </tr>
                                                <?php
                                                    } 
                                                ?>
                                            </tbody>
                                        </table>
                                <?php
                                    }
                                ?>
                            </div>
                        </div>
                    </form>	
                </div>
                <div class="col-12 col-md-4">
                    <?php 
                        if ($canDelete)
                        {
                    ?>
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Delete Folder</h4>
                                    <form method="POST">
                                        <button type="submit" class="btn btn-md btn-info mt-2" name="del_folder" value="del_folder">Delete Folder</button>
                                    </form>
                                </div>
                            </div>
                    <?php
                        }
                    ?>
                    <div class="card">
                        <div class="card-body">
                            <?php
                                if ($fid == 0)
                                {
                            ?>
                                    <h4 class="card-title section_title">Create New Folder</h4>
                                    <form method="POST">
                                        <div class="form-group row mb-0">
                                            <div class="col-sm-12">
                                                <label for="folderName" class="col-sm-12 control-label mb-0">Folder Name</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-folder"></i></span></div>
                                                    <input type="text" name="folderName" class="form-control" placeholder="Folder Name...">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-0 mt-2">
                                            <div class="col-sm-12">
                                                <label for="folderAccess" class="col-sm-12 control-label mb-0">Folder Access</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                    <select name="folderAccess" class="form-control" required>
                                                        <option value="" selected>--- Please Select ---</option>
                                                        <option value="1">Private</option>
                                                        <option value="2">Public</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-md btn-info mt-2" name="add_folder" value="add_folder">Create Folder</button>
                                    </form>
                            <?php
                                }
                                else
                                {
                            ?>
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
                            <?php
                                }
                            ?>
                        </div>
                    </div>
                    <?php 
                        if($fid != 0)
                        {
                    ?>
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Grant Access</h4>
                                    <form method="POST">
                                    <?php
                                        if ($aul == 1 && $folder->private == 1)
                                        {
                                    ?>
                                            <div class="form-group row mb-0">
                                                <div class="col-sm-12">
                                                    <label for="course" class="col-sm-12 control-label mb-0">Course</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-users"></i></span></div>
                                                        <select name="course" class="form-control">
                                                            <option value="" selected>--- Please Select ---</option>
                                                            <?php
                                                                $courses = $scdb->get_results("SELECT * FROM eps_courses WHERE active = 1;");
                                                                foreach ($courses as $course)
                                                                {
                                                            ?>
                                                                    <option value="<?php echo $course->ID; ?>"><?php echo $course->courseName; ?></option>
                                                            <?php
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php
                                        }
                                        ?>

                                        <div class="form-group row mb-0 mt-2">
                                            <div class="col-sm-12">
                                                <label for="iqa" class="col-sm-12 control-label mb-0">IQA</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-users"></i></span></div>
                                                    <select name="iqa" class="form-control">
                                                        <option value="0" <?php echo $folder->iqa == "0" ? "selected" : null; ?>>No</option>
                                                        <option value="1" <?php echo $folder->iqa == "1" ? "selected" : null; ?>>Yes</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-md btn-info mt-2" name="add_access" value="add_access">Grant Access</button>
                                        <?php
                                        if ($aul == 1 && $folder->private == 1)
                                        {
                                        ?>
                                            <h4 class="mt-2 mb-0"><strong>Accessed By:</strong></h4>
                                        <?php
                                            $courses = $scdb->get_results("SELECT accessTo, courseName FROM eps_courses WHERE active = 1;");
                                            $found = false;
                                            foreach ($courses as $course)
                                            {
                                                $access = unserialize($course->accessTo);
                                                if (in_array($folder->ID, $access))
                                                {
                                                    $found = true;
                                        ?>
                                                    <p class="mt-2 mb-0"><?php echo $course->courseName; ?></p>
                                        <?php
                                                }
                                            }
                                            if (!$found)
                                            {
                                        ?>
                                                <p class="mt-2 mb-0">No courses have access to this folder.</p>
                                        <?php
                                            }
                                        }
                                        ?>
                                        </form>
                                    </div>
                                </div>	
                    <?php
                        }
                    ?>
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
<script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
<script>
    $(function () {
        $('.dropify').dropify();

    });
</script>
</body>

</html>