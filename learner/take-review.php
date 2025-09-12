<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load-learner.php';

$reviewID = isset($_GET['id']) ? $_GET['id'] : 0;
$learnerCourseID = isset($_GET['cid']) ? $_GET['cid'] : 0;
// $type = isset($_GET['type']) ? $_GET['type'] : 0;
// $reviewID = isset($_GET['reviewID']) ? $_GET['reviewID'] : 0;
// $edit = isset($_GET['edit']);
$edit = false;

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $learnerCourseID . "';");

$review = $scdb->get_row("SELECT * FROM learner_eps_reviews WHERE ID = '" . $reviewID . "';");
$questions = $scdb->get_results("SELECT * FROM course_review_questions WHERE courseID = '" . $learnerCourse->courseID . "' AND review = '" . $review->reviewType . "' AND active = '1' ORDER BY questionOrder ASC;");

$reviewTitle = $scdb->get_var("SELECT name FROM eps_course_reviews WHERE ID = '" . $review->reviewType . "';");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addReview'] == 'addReview')
{
    $updated = $scdb->query("UPDATE learner_eps_reviews SET takenAt = '" . time() . "', requested = 0 WHERE ID = '" . $review->ID . "';");

    foreach ($questions as $question)
    {
        if ($question->inputType != "Header")
        {
            $answer = isset($_POST['question_' . $question->ID]) ? $_POST['question_' . $question->ID] : '';
    
            $answered = $scdb->get_row("SELECT ID, answer FROM learner_review_questions WHERE reviewID = '" . $review->ID . "' AND title = '" . $question->title . "';");
    
            if ($answered)
            {
                $updated = $scdb->query("UPDATE learner_review_questions SET answer = '" . $answer . "' WHERE ID = '" . $answered->ID . "';");
            }
            else
            {
                $inserted = $scdb->insert('learner_review_questions', 
                [
                    'courseID' => $learnerCourse->courseID,
                    'learnerID' => $learnerCourse->learnerID,
                    'questionID' => $question->ID,
                    'reviewType' => $review->reviewType,
                    'reviewID' => $review->ID,
                    'title' => $question->title,
                    'answer' => $answer
                ]);
            }
        }
    }

    header('Location: learner-overview.php?cid=' . $learnerCourseID);
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="/dist/css/custom.css" rel="stylesheet">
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
        <p class="loader__label">Take Skills Scan</p>
    </div>
</div>

<div id="main-wrapper">
    <?php
        get_topbar();
    ?>
    <div class="page-wrapper">
        <div class="container-fluid">
            <?php 
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Take Skills Scan");
                close_breadcrumbs();
            ?>

            <div class="row">
                <div class="col-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="section_title"><strong><?= $reviewTitle; ?></strong></div>
                            <form method="post">
                                <div class="row mt-2">
                                    <div class="col-6"><strong>Question</strong></div>
                                    <div class="col-6"><strong>Answers</strong></div>
                                </div>
                                <hr class="my-0">
                                <?php
                                    foreach ($questions as $question)
                                    {
                                        $previousAnswer = $scdb->get_var("SELECT answer FROM learner_review_questions WHERE reviewID = '" . $review->ID . "' AND title = '" . $question->title . "';");
                                ?>
                                        <div class="row mt-2">
                                            <div class="col-6 questionContainer d-flex align-items-center">
                                                <?php
                                                    if ($question->inputType == "Header")
                                                    {
                                                ?>
                                                        <label for="question" class="control-label mb-0"><strong><?php echo $question->title; ?></strong></label>
                                                <?php
                                                    }
                                                    else
                                                    {
                                                ?>
                                                        <label for="question" class="control-label mb-0"><?php echo $question->title; ?></label>
                                                <?php
                                                    }
                                                ?>
                                            </div>
                                            <?php
                                                if ($question->inputType == "Free Text")
                                                {
                                            ?>
                                                    <div class="col-6">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                                            <textarea name="question_<?php echo $question->ID; ?>" class="form-control" rows="3" placeholder="Insert Your Comments..." required><?= $edit ? $previousAnswer : null; ?></textarea>
                                                        </div>
                                                    </div>
                                            <?php 
                                                }
                                                if ($question->inputType == "Multiple Choice")
                                                {
                                            ?>
                                                    <div class="col-6">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                                            <select class="form-control" name="question_<?php echo $question->ID; ?>" required>
                                                                <option value="" selected>--- please select ---</option>
                                                                <?php
                                                                    $options = $scdb->get_results("SELECT * FROM eps_course_review_options WHERE questionID = '" . $question->ID . "';");
                                                                    foreach ($options as $option) 
                                                                    {
                                                                ?>
                                                                        <option value="<?= $option->ID ?>" <?= $edit && $previousAnswer == $option->ID ? "selected" : null; ?>><?= $option->name; ?></option>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                            <?php 
                                                }
                                                if ($question->inputType == "Rating")
                                                {
                                            ?>
                                                    <div class="col-6">
                                                        <div class="ratingOptions">
                                                            <div class="ratingOption ratingRed <?= $edit && $previousAnswer == 0 ? "ratingSelected" : null; ?>" data-question="<?= $question->ID ?>">0</div>
                                                            <div class="ratingOption ratingRed <?= $edit && $previousAnswer == 1 ? "ratingSelected" : null; ?>" data-question="<?= $question->ID ?>">1</div>
                                                            <div class="ratingOption ratingRed <?= $edit && $previousAnswer == 2 ? "ratingSelected" : null; ?>" data-question="<?= $question->ID ?>">2</div>
                                                            <div class="ratingOption ratingOrange <?= $edit && $previousAnswer == 3 ? "ratingSelected" : null; ?>" data-question="<?= $question->ID ?>">3</div>
                                                            <div class="ratingOption ratingOrange <?= $edit && $previousAnswer == 4 ? "ratingSelected" : null; ?>" data-question="<?= $question->ID ?>">4</div>
                                                            <div class="ratingOption ratingOrange <?= $edit && $previousAnswer == 5 ? "ratingSelected" : null; ?>" data-question="<?= $question->ID ?>">5</div>
                                                            <div class="ratingOption ratingOrange <?= $edit && $previousAnswer == 6 ? "ratingSelected" : null; ?>" data-question="<?= $question->ID ?>">6</div>
                                                            <div class="ratingOption ratingOrange <?= $edit && $previousAnswer == 7 ? "ratingSelected" : null; ?>" data-question="<?= $question->ID ?>">7</div>
                                                            <div class="ratingOption ratingGreen <?= $edit && $previousAnswer == 8 ? "ratingSelected" : null; ?>" data-question="<?= $question->ID ?>">8</div>
                                                            <div class="ratingOption ratingGreen <?= $edit && $previousAnswer == 9 ? "ratingSelected" : null; ?>" data-question="<?= $question->ID ?>">9</div>
                                                            <div class="ratingOption ratingGreen <?= $edit && $previousAnswer == 10 ? "ratingSelected" : null; ?>" data-question="<?= $question->ID ?>">10</div>
                                                            <input type="hidden" name="question_<?php echo $question->ID; ?>" required>
                                                        </div>
                                                    </div>
                                            <?php 
                                                }
                                            ?>
                                        </div>
                                <?php
                                    }
                                ?>
                                <button type="submit" class="btn btn-info btn-md mt-3" name="addReview" value="addReview">Submit Review</button> 
                                <a href="learner-overview.php?cid=<?php echo $learnerCourse->courseID;?>"><button type="button" class="btn btn-danger btn-md mt-3 ml-1">Cancel</button></a>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card bg-dark">
                        <div class="card-body">
                            <h4 class="section_title"><strong>Information</strong></h4>
                            <p class="mt-2 mb-0">Complete the Skills Scan by answering all the questions and pressing submit.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).on("click", ".ratingOption", function ()
        {
            let question = $(this).data("question");
            $(".ratingOption[data-question='" + question + "']").removeClass("ratingSelected");
            $("input[name='question_" + question + "']").val($(this).text());
            $(this).addClass("ratingSelected");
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
</body>

</html>