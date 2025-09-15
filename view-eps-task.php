<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$tid = isset($_GET['tid']) ? $_GET['tid'] : 0;
$task = $scdb->get_row("SELECT * FROM eps_tasks WHERE ID = '" . $tid . "';");
$type = "";
switch ($task->type) 
{
    case '1':
        $type = "Worksheet Upload";
        break;
    case '2':
        $type = "Watch Video";
        break;
    case '3':
        $type = "Witness Testimony";
        break;
    case '4':
        $type = "Observation";
        break;
    case '5':
        $type = "Professional Discussion";
        break;
    case '6':
        $type = "Reflective Account";
        break;
    case '7':
        $type = "Resources Actioned";
        break;
    case '8':
        $type = "Certificate Upload";
        break;
    default:
        break;
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_document'] == 'add_document') 
{
	if ($_FILES['fileToUpload']['size'] > 0)
    {
        $filePath = uploadFile($_FILES["fileToUpload"], "/task_materials/");
		$doc_title = isset($_POST['doc_name']) ? $_POST['doc_name'] : '';

        $inserted = $scdb->insert("task_materials", 
        [
            "taskID" => $tid,
            "taskType" => 0,
            "name" => $doc_title,
            "path" => $filePath
        ]);
	}
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_tag'] == 'add_tag') 
{
	$tag = isset($_POST['tag']) ? addslashes($_POST['tag']) : "";

    $inserted = $scdb->insert("task_tags",
    [
        "taskID" => $tid,
        "tagID" => $tag
    ]);
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['removeMaterial']) 
{
	$deleted = $scdb->query("DELETE FROM task_materials WHERE ID = '" . $_POST['removeMaterial'] . "';");
}

$tags = $scdb->get_col("SELECT tagID FROM task_tags WHERE taskID = '" . $tid . "' ORDER BY ID ASC");

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<body class="horizontal-nav skin-megna fixed-layout">
<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css"/>
<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<link href="dist/css/custom.css" rel="stylesheet" type="text/css"/>
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>
<div class="preloader">
    <div class="loader">
        <div class="loader__figure"></div>
        <p class="loader__label">Module Details</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Task");
                close_breadcrumbs();
            ?>

            <!--- PAGE CONTENT --->
            <div class="row">
                <div class="col-12 col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="row section_title align-items-centre justify-content-md-between">
                                <h4 class="card-title mb-0"><div>Task Details</div></h4> <a href="edit-eps-task.php?tid=<?php echo $tid; ?>" title="Edit Task" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>
                            </div>
							<p class="mt-2"><strong>Task Name: </strong> <?php echo $task->name;?></p>
							<p class="mt-2"><strong>Task Type: </strong> <?php echo $type;?></p>
							<p class="mt-2"><strong>Task Time: </strong> <?php echo $task->time . " Hours";?></p>
                            <?php
                                if ($task->type == "2" && $task->videoType == "1")
                                {
                            ?>
                                    <iframe src="https://www.youtube.com/embed/<?php echo $task->vimeoID; ?>" style="width: 100%; aspect-ratio: 16/9;" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
                            <?php
                                }
                                else if ($task->type == "2" && $task->videoType == "2")
                                {
                            ?>
                                    <iframe src="https://player.vimeo.com/video/<?php echo $task->vimeoID; ?>?quality=720p" style="width: 100%; aspect-ratio: 16/9;" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
                            <?php
                                }
                            ?>
						</div>
					</div>

                    <div class="card">
                        <div class="card-body">
                            <div class="row section_title align-items-centre justify-content-md-between">
                                <h4 class="card-title mb-0"><div>Knowledge Check</div></h4> <a href="edit-eps-knowledge-check.php?tid=<?php echo $tid; ?>" title="Edit Knowledge Check" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>
                            </div>
                            <?php
                                $knowledgeCheck = $scdb->get_var("SELECT ID FROM eps_knowledge_checks WHERE taskID = '" . $tid . "' AND active = 1;");
                                if ($knowledgeCheck >= 1)
                                {
                                    $questionCount = $scdb->get_var("SELECT COUNT(*) FROM eps_knowledge_questions WHERE checkID = '" . $knowledgeCheck . "' AND active = '1';");
                            ?>
							        <p class="mt-2 mb-0">The knowledge check for this task has <?php echo $questionCount; ?> questions</p>
                            <?php
                                }
                                else
                                {
                            ?>
							        <p class="mt-2 mb-0">This task does not have a knowledge check.</p>
                            <?php
                                }
                            ?>
						</div>
					</div>

                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Task Tags</h4>
                            <form method="POST">
                                <div class="form-group row mb-0">
                                    <div class="col-sm-6">
                                        <label for="tag" class="col-sm-12 control-label">Select a Tag</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                            <select name="tag" class="form-control">
                                                <option value="" selected>--- Please Select ---</option>
                                                <?php
                                                    $allTags = $scdb->get_results("SELECT * FROM tags WHERE active = 1;");
                                                    foreach ($allTags as $tag)
                                                    {
                                                        if (!in_array($tag->ID, $tags))
                                                        {
                                                    ?>
                                                            <option value="<?php echo $tag->ID; ?>"><?php echo $tag->name; ?></option>
                                                    <?php
                                                        }
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mt-2">
                                    <div class="col-12">
                                        <button type="submit" name="add_tag" value="add_tag" class="btn btn-md btn-info">Add Tag</button>
                                    </div>
                                </div>
                            </form>
                            <div class="table-responsive mt-40">
                                <table id="example" class="table display table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Tag</th>
                                            <th>Tools</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $tags = $scdb->get_results("SELECT ID, tagID FROM task_tags WHERE taskID = '" . $tid . "' ORDER BY ID ASC");
                                            foreach($tags as $tagID)
                                            {
                                                $tag = $scdb->get_row("SELECT * FROM tags WHERE ID = '" . $tagID->tagID . "';");
                                        ?>											
                                                <tr>
                                                    <td><?php echo $tag->name;?></td>
                                                    <td><a href="remove-tag-from-task.php?tid=<?php echo $tid; ?>&id=<?php echo $tagID->ID;?>"><i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a></td>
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
                            <h4 class="card-title section_title">Task Materials</h4>
                            <?php 
                                $materials = $scdb->get_results("SELECT * FROM task_materials WHERE taskID = '" . $tid . "';");
                                foreach ($materials as $material)
                                {
                            ?>
                                    <a href="#" class="viewFile" data-path="<?php echo $material->path; ?>">
                                        <div class="notification d-flex justify-content-between mt-2">
                                            <div class="moduleTitle"><?php echo $material->name; ?></div>
                                            <form method="post" class="d-flex">
                                                <button type="submit" class="btn px-2 moduleStatus rejected ml-1 d-flex align-items-center" name="removeMaterial" value="<?php echo $material->ID; ?>" title="Remove Material"> &nbsp;<i class='fas fa-trash'></i>&nbsp; </button>
                                            </form>
                                        </div>
                                    </a>
                            <?php
                                }
                            ?>
						</div>
					</div>
					
					<div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Upload Task Material</h4>
							<form method="post" enctype="multipart/form-data">
                                <input type="file" name="fileToUpload" class="dropify">
                                <div class="form-group mt-2 mb-0">
                                    <label class="form-label mb-0">Document Name</label>
                                    <input type="text" name="doc_name" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-md btn-success mt-3" name="add_document" value="add_document">Upload Material</button>
                            </form>
						</div>
					</div>
                </div>
                <div class="col-12 col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Task Description</h4>
                            <textarea name="taskDescription" id="taskDescription"><?php echo $task->taskDescription; ?></textarea>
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
<script src="assets/node_modules/tinymce/tinymce.min.js"></script>

<script>
    $(document).ready(function() 
    {
        tinymce.init(
        {
            selector: "textarea#taskDescription",
            theme: "modern",
            readonly: 1,
            menubar: false,         
            statusbar: false,
            toolbar: false,
            plugins: ["autoresize"],
            autoresize_bottom_margin: 5
        });
    });
</script>

<script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
<script>
    $(function () {
        $('.dropify').dropify();

    });
</script>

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
</body>

</html>