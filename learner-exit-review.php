<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;

$questions = $scdb->get_results("SELECT * FROM course_review_questions WHERE courseID = '" . $ccid . "';");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addReview'] == 'addReview'){
    foreach ($questions as $question){
        if ($question->review == 0 || $question->review == 1){
            $answer = isset($_POST['question_' . $question->ID]) ? $_POST['question_' . $question->ID] : '';
            $inserted = $scdb->insert('learner_review_questions', [
                'courseID' => $ccid,
                'learnerID' => $id,
                'reviewType' => "Exit",
                'title' => $question->title,
                'answer' => $answer
            ]);
        }
    }

    header('Location: view-learner-reviews.php?id='.$id.'&ccid='.$ccid);
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<body class="horizontal-nav skin-megna fixed-layout">
<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css"/>
<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>
<div class="preloader">
    <div class="loader">
        <div class="loader__figure"></div>
        <p class="loader__label">Learner Exit Review</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Learner Exit Review");
                close_breadcrumbs();
            ?>

            <!--- PAGE CONTENT --->
            <div class="row">
            <div class="col-12 col-md-8">
                <div class="card">
                    <div class="card-body">
                        <div class="section_title"><strong>Learner Exit Review</strong></div>
                        <form method="post">
                            <div class="row mt-2">
                                <div class="col-6"><strong>Question</strong></div>
                                <div class="col-6"><strong>Comments</strong></div>
                            </div>
                            <?php
                                foreach ($questions as $question){
                                    if ($question->review == 0 || $question->review == 1){
                            ?>
                                        <div class="form-group row mt-4">
                                            <div class="col-sm-6 questionContainer">
                                                <label for="question" class="control-label"><?php echo $question->title; ?></label>
                                            </div>
                                            <?php
                                                if ($question->inputType == "Free Text"){
                                            ?>
                                                    <div class="col-sm-6">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                                            <textarea name="question_<?php echo $question->ID; ?>" class="form-control" rows="3" placeholder="Insert Your Comments..." required></textarea>
                                                        </div>
                                                    </div>
                                            <?php 
                                                }
                                                if ($question->inputType == "Dropdown"){
                                            ?>
                                                    <div class="col-sm-6">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                                            <select class="form-control" name="question_<?php echo $question->ID; ?>" required>
                                                                <option value="" selected>--- please select ---</option>
                                                                <option value="Going into Employment">Going into Employment</option>
                                                                <option value="Continuing Employment">Continuing Employment</option>
                                                                <option value="Doing another Course">Doing another Course</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                            <?php 
                                                }
                                                if ($question->inputType == "Rating"){
                                            ?>
                                                    <div class="col-sm-6">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                                            <select class="form-control" name="question_<?php echo $question->ID; ?>" required>
                                                                <option value="" selected>--- please select ---</option>
                                                                <?php 
                                                                    for ($i = 1; $i < 11; $i++){?>
                                                                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                                                <?php 
                                                                    } 
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                            <?php 
                                                }
                                            ?>
                                        </div>
                            <?php 
                                    }
                                }
                            ?>
                            <button type="submit" class="btn btn-info btn-md mt-3" name="addReview" value="addReview">Submit Review</button> 
                            <a href="view-learner-reviews.php?id=<?php echo $id;?>&ccid=<?php echo $ccid;?>"><button type="button" class="btn btn-danger btn-md mt-3 ml-1">Cancel</button></a>
                        </form>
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
</body>

</html>