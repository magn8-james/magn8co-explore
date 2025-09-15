<?php
include 'load.php';

$courseID = isset($_GET['id']) ? addslashes($_GET['id']) : 0;

$course = $scdb->get_row("SELECT * FROM ia_courses WHERE ID = '" . $courseID . "';");
$assessment = $scdb->get_row("SELECT * FROM ia_assessments WHERE ID = '" . $course->assessmentID . "';");

$createdBy = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) FROM admin_users WHERE userID = '" . $course->createdBy . "';");
$questionCount = $scdb->get_var("SELECT COUNT(*) FROM ia_questions WHERE courseID = '" . $course->ID . "';");

get_header_top();
?>
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<link href="dist/css/custom.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="/dist/css/dropify.min.css">

<body class="horizontal-nav skin-megna fixed-layout">
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Initial Assessment Group</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $course->name);
                    close_breadcrumbs();
                ?>
                <div class="row mt-1" style="height: 75svh;">
                    <div class="col-4">
                        <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#details" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Details</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#questions" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Questions</span></a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane active mt-2" id="details" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Course Details</h4>
                                        <form method="post">
                                            <hr class="mt-2 mb-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Title</strong></div>
                                                <div class="col-8 d-flex justify-content-end">
                                                    <input type="text" class="form-control" name="title" value="<?= $course->title; ?>" placeholder="Name..." required>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Description</strong></div>
                                                <div class="col-8 d-flex justify-content-end">
                                                    <textarea rows="4" class="form-control" name="description" placeholder="Description..."><?= $course->description; ?></textarea>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Banner Image</strong></div>
                                                <div class="col-8 d-flex justify-content-end">
                                                    <div class="profilePicture w-100" id="displayPFP">
                                                        <?php
                                                            $code = $course->bannerPath ? generateFilePointer($course->bannerPath) : generateFilePointer("/ia_banners/magn8_background.png");
                                                        ?>
                                                        <img class="w-100" src="file-viewer.php?id=<?= $code; ?>" alt="Banner Image">
                                                        <div class="editPFP"><i class="fas fa-pencil-alt"></i></div>
                                                    </div>
                                                    <div class="profilePicture w-100 hidden" id="editPFP">
                                                        <input type="file" name="banner" class="dropify">
                                                        <div class="editPFP"><i class="fas fa-times"></i></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Questions</strong></div>
                                                <div class="col-8 d-flex justify-content-end"><?= $questionCount; ?></div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Created By</strong></div>
                                                <div class="col-8 d-flex justify-content-end"><?= $createdBy; ?></div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Created At</strong></div>
                                                <div class="col-8 d-flex justify-content-end"><?= date("jS M Y", $course->createdAt); ?></div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Update</strong></div>
                                                <div class="col-8 d-flex justify-content-end">
                                                    <button type="submit" class="btn btn-block btn-info" name="updateDetails" value="updateDetails">Update Course</button>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane mt-2" id="questions" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Questions</h4>
                                        <hr class="mt-2 mb-0">
                                        <?php
                                            $questions = $scdb->get_results("SELECT * FROM ia_questions WHERE courseID = '" . $course->ID . "';");
                                            foreach ($questions as $question)
                                            {
                                                $type = $scdb->get_var("SELECT name FROM ia_question_types WHERE ID = '" . $question->typeID . "';");
                                        ?>
                                                <div class="sortableQuestion">
                                                    <div class="row py-2">
                                                        <div class="col-8 d-flex align-items-center overflow-ellipsis"><strong><?= $question->title; ?></strong></div>
                                                        <div class="col-3 overflow-ellipsis"><?= $type; ?></div>
                                                        <div class="col-1 d-flex align-items-center"><i class="fas fa-lg fa-grip-lines"></i></div>
                                                    </div>
                                                    <hr class="my-0">
                                                </div>
                                        <?php
                                            }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-8">
                        
                    </div>
                </div>
            </div>
        </div>

        <script>
            $(document).on("click", ".editPFP", function (event)
            {
                event.stopPropagation();
                $("#displayPFP").toggleClass("hidden");
                $("#editPFP").toggleClass("hidden");
            });
        </script>

        <style>
            #editPFP .dropify-wrapper
            {
                height: 100%;
                border-radius: 15px;
            }

            .overflow-ellipsis
            {
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .fa-grip-lines:hover
            {
                cursor: grab;
            }

            .fa-grip-lines:active
            {
                cursor: grabbing;
            }
        </style>

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>
<!-- ============================================================== -->
<!-- All Jquery -->
<!-- ============================================================== -->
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

<script src="/dist/js/dropify.min.js"></script>
<script>
    $(function() {
        $('.dropify').dropify();
    });
</script>
</body>

</html>