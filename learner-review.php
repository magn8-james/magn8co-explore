<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;
$lcid = isset($_GET['lcid']) ? $_GET['lcid'] : 0;
$type = isset($_GET['type']) ? $_GET['type'] : 0;
$cid = isset($_GET['cid']) ? $_GET['cid'] : 0;
$reviewID = isset($_GET['reviewID']) ? $_GET['reviewID'] : 0;
$edit = isset($_GET['edit']);

$review = $scdb->get_row("SELECT * FROM learner_eps_reviews WHERE ID = '" . $reviewID . "';");
$questions = $scdb->get_results("SELECT * FROM course_review_questions WHERE courseID = '" . $ccid . "' AND review = '" . $type . "' AND active = '1' ORDER BY questionOrder ASC;");

$reviewDetails = $scdb->get_row("SELECT * FROM eps_course_reviews WHERE ID = '" . $type . "';");

$learnerCourse = $scdb->get_row("SELECT ID, start_date, end_date, otjHours FROM learner_eps_courses WHERE ID = '" . $lcid . "';");
$expectedOTJ = round($learnerCourse->otjHours * ((time() - $learnerCourse->start_date) / ($learnerCourse->end_date - $learnerCourse->start_date)), 2);
$completeOTJ = $scdb->get_var("SELECT SUM(numberOfHours) FROM off_the_job_learner_answers WHERE leadID = '" . $id . "' AND courseID = '" . $ccid . "';");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addReview'] == 'addReview')
{
    $signature = $scdb->get_var("SELECT signature FROM admin_users WHERE userID = '" . $auid . "';");
    $takenAt = isset($_POST['takenAt']) ? strtotime($_POST['takenAt']) : 0;
    $employerPresent = isset($_POST['employerPresent']) ? addslashes($_POST['employerPresent']) : 0;
    if ($review)
    {
        $updated = $scdb->query("UPDATE learner_eps_reviews SET takenAt = '" . $takenAt . "', employerPresent = '" . $employerPresent . "' WHERE ID = '" . $review->ID . "';");
    }
    else
    {
        $inserted = $scdb->insert('learner_eps_reviews', 
        [
            'courseID' => $ccid,
            'learnerID' => $id,
            'reviewType' => $type,
            'takenAt' => $takenAt,
            'employerPresent' => $employerPresent,
            'tutorSignature' => $signature
        ]);

        $reviewID = $scdb->getInsert_Id();
        $review = $scdb->get_row("SELECT * FROM learner_eps_reviews WHERE ID = '" . $reviewID . "';");
    }

    foreach ($questions as $question)
    {
        if ($question->inputType != "Header")
        {
            $answer = isset($_POST['question_' . $question->ID]) ? $_POST['question_' . $question->ID] : '';
    
            $answered = $scdb->get_row("SELECT ID, answer FROM learner_review_questions WHERE learnerCourseID = '" . $lcid . "' reviewID = '" . $review->ID . "' AND title = '" . $question->title . "';");
    
            if ($answered)
            {
                $updated = $scdb->query("UPDATE learner_review_questions SET answer = '" . $answer . "' WHERE ID = '" . $answered->ID . "';");
            }
            else
            {
                $inserted = $scdb->insert('learner_review_questions', 
                [
                    'courseID' => $ccid,
                    'learnerCourseID' => $lcid,
                    'questionID' => $question->ID,
                    'reviewType' => $type,
                    'reviewID' => $review->ID,
                    'title' => $question->title,
                    'answer' => $answer
                ]);
            }
        }
    }

    header('Location: view-learner-overview.php?cid=' . $cid . '&tab=reviews');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addTask'] == 'addTask')
{
    $name = isset($_POST['name']) ? addslashes($_POST['name']) : '';
    $deadline = isset($_POST['deadline']) ? strtotime($_POST['deadline']) : 0;
    $inserted = $scdb->insert('learner_review_tasks', 
    [
        'courseID' => $ccid,
        'learnerID' => $id,
        'review' => $type,
        'name' => $name,
        'deadline' => $deadline
    ]);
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
        <p class="loader__label">Learner Review</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $reviewDetails->name);
                bread_button("Export", "view-learner.php", "fa-share");
                close_breadcrumbs();
            ?>

            <div class="row">
                <div class="col-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="section_title"><strong><?= $reviewDetails->name; ?></strong></div>
                            <form method="post">
                                <div class="row mt-2">
                                    <div class="col-6"><strong>Question</strong></div>
                                    <div class="col-6"><strong>Answers</strong></div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-sm-6 questionContainer d-flex align-items-center">
                                        <label for="question" class="control-label">Review Date</label>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                            <input type="date" name="takenAt" class="form-control" value="<?= $review ? date("Y-m-d", $review->takenAt) : date("Y-m-d"); ?>" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row my-2">
                                    <div class="col-sm-6 questionContainer d-flex align-items-center">
                                        <label for="question" class="control-label">Employer Present</label>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user-tie"></i></span></div>
                                            <select name="employerPresent" class="form-control" required>
                                                <option value="">--- Please Select ---</option>
                                                <?php
                                                    $statuses = $scdb->get_results("SELECT * FROM employer_review_statuses WHERE active = 1;");
                                                    foreach ($statuses as $status)
                                                    {
                                                ?>
                                                        <option value="<?= $status->ID; ?>" <?= $review->employerPresent == $status->ID ? "selected" : null; ?>><?= $status->status; ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <?php
                                    foreach ($questions as $question)
                                    {
                                        $previousAnswer = $scdb->get_var("SELECT answer FROM learner_review_questions WHERE reviewID = '" . $review->ID . "' AND title = '" . $question->title . "';");
                                ?>
                                        <div class="row mt-2">
                                            <div class="col-sm-6 questionContainer d-flex align-items-center">
                                                <?php
                                                    if ($question->inputType == "Header")
                                                    {
                                                ?>
                                                        <label for="question" class="control-label"><strong><?php echo $question->title; ?></strong></label>
                                                <?php
                                                    }
                                                    else
                                                    {
                                                ?>
                                                        <label for="question" class="control-label"><?php echo $question->title; ?></label>
                                                <?php
                                                    }
                                                ?>
                                            </div>
                                            <?php
                                                if ($question->inputType == "Free Text")
                                                {
                                            ?>
                                                    <div class="col-sm-6">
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
                                                    <div class="col-sm-6">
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
                                                    <div class="col-sm-6">
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-question"></i></span></div>
                                                            <select class="form-control" name="question_<?php echo $question->ID; ?>" required>
                                                                <option value="" selected>--- please select ---</option>
                                                                <?php 
                                                                    for ($i = 1; $i <= 10; $i++)
                                                                    {
                                                                ?>
                                                                        <option value="<?php echo $i; ?>" <?= $edit && $previousAnswer == $i ? "selected" : null; ?>><?php echo $i; ?></option>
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
                                ?>
                                <button type="submit" class="btn btn-info btn-md mt-3" name="addReview" value="addReview">Sign & Submit</button> 
                                <a href="view-learner-reviews.php?id=<?php echo $id;?>&ccid=<?php echo $ccid;?>"><button type="button" class="btn btn-danger btn-md mt-3 ml-1">Cancel</button></a>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="section_title"><strong>Review Details</strong></div>
                            <hr class="my-0 mt-2">
                            <div class="row py-2">
                                <div class="col-6 d-flex align-items-center"><strong>Completed OTJ Hours</strong></div>
                                <div class="col-6 text-right">
                                    <?= $completeOTJ; ?>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-6 d-flex align-items-center"><strong>Expected OTJ Hours</strong></div>
                                <div class="col-6 text-right">
                                    <?= $expectedOTJ; ?>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-6 d-flex align-items-center"><strong>Course OTJ Hours</strong></div>
                                <div class="col-6 text-right">
                                    <?= $learnerCourse->otjHours; ?>
                                </div>
                            </div>
                            <hr class="my-0">
                        </div>
                    </div>
                    <?php
                        if ($reviewID != 0)
                        {
                    ?>
                            <div class="card mt-2">
                                <div class="card-body">
                                    <div class="section_title"><strong>Signatures</strong></div>
                                    <hr class="my-0 mt-2">
                                    <div class="row py-2">
                                        <div class="col-6 d-flex align-items-center"><strong>Tutor</strong></div>
                                        <div class="col-6 text-right">
                                            <?= $review->tutorSignature != "" ? "Signed" : "Awaiting Signature"; ?>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                    <div class="row py-2">
                                        <div class="col-6 d-flex align-items-center"><strong>Learner</strong></div>
                                        <div class="col-6 text-right">
                                        <?= $review->learnerSignature != "" ? "Signed" : "Awaiting Signature"; ?>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                    <div class="row py-2">
                                        <div class="col-6 d-flex align-items-center"><strong>Employer</strong></div>
                                        <div class="col-6 text-right">
                                        <?= $review->employerSignature != "" ? "Signed" : "Awaiting Signature"; ?>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                </div>
                            </div>
                    <?php
                        }
                    ?>
                    <div class="card">
                        <div class="card-body">
                            <div class="section_title"><strong>Create Task</strong></div>
                            <form method="post">
                                <hr class="my-0 mt-2">
                                <?php
                                    if ($reviewDetails->taskText != "")
                                    {
                                ?>
                                        <p class="my-2"><?= $reviewDetails->taskText; ?></p>
                                        <hr class="my-0">
                                <?php
                                    }
                                ?>
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Task</strong></div>
                                    <div class="col-8">
                                        <textarea name="name" class="form-control" placeholder="Task Details..." rows="3"></textarea>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Deadline</strong></div>
                                    <div class="col-8">
                                        <input type="date" name="deadline" class="form-control">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <button type="submit" class="btn btn-info btn-md mt-2" name="addTask" value="addTask">Create Task</button> 
                            </form>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="section_title"><strong>Current Tasks</strong></div>
                            <hr class="my-0 mt-2">
                            <?php 
                                $tasks = $scdb->get_results("SELECT * FROM learner_review_tasks WHERE courseID = '" . $ccid . "' AND learnerID = '" . $id . "' AND review = '" . $type . "';");
                                foreach ($tasks as $task)
                                {
                            ?>
                                    <div class="row py-2">
                                        <div class="col-8 d-flex align-items-center"><strong><?= $task->name; ?></strong>&nbsp;- <?= date("jS M Y", $task->deadline); ?></div>
                                        <div class="col-4 text-right"><?= $task->status == "1" ? "Complete" : "Pending"; ?></div>
                                    </div>
                                    <hr class="my-0">
                            <?php
                                }
                            ?>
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
</body>

</html>