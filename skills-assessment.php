<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$cus = getCustomer();

$currentQuestion = [];
$questionSet = [];
$questionError = false;
$assessmentType = $scdb->get_results("SELECT * FROM questionnaire_settings", ARRAY_A)[0];

$test = 3;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['submit_answer'] == 'submit_answer') {
    $submittedQuestion = unserialize($_POST['currentQuestion']);
    $questionSet = unserialize($_POST['questionSet']);
    if (isset($_POST['options'])) {
        $inserted = $scdb->insert('learner_answered_questions', [
            'learnerID' => $cus['ID'],
            'questionTitle' => $submittedQuestion['title'],
            'questionDifficulty' => $submittedQuestion['difficulty'],
            'correctAnswer' => $submittedQuestion['answer' . $submittedQuestion['correctAnswer']],
            'learnerAnswer' => $submittedQuestion['answer' . $_POST['options']]
        ]);
        $questionNum = $_POST['questionNum'] + 1;
        if ($questionNum >= count($questionSet[$_POST['questionDifficulty'] - 1])) {
            if ($_POST['questionDifficulty'] == 5) {
                // Update learner history upon completion of the assessment
                $scdb->insert('learner_history', [
                    'leadID' => $cus['ID'],
                    'action' => "Completed skills assessment",
                    'userID' => $auid
                ]);
                header('Location: view-learner.php');
                exit;
            } else if ($assessmentType['type'] == "weighted") {
                $answeredQuestions = $scdb->get_results("SELECT * FROM learner_answered_questions WHERE learnerID = '" . $cus['ID'] . "' AND questionDifficulty = '" . $_POST['questionDifficulty'] . "';", ARRAY_A);
                $correct = 0;
                foreach ($answeredQuestions as $answeredQuestion) {
                    if ($answeredQuestion['correctAnswer'] == $answeredQuestion['learnerAnswer']) {
                        $correct += 1;
                    }
                }
                $percentage = $correct / count($answeredQuestions);
                if ($percentage >= $assessmentType['passThreshold'] / 100) {
                    $questionNum = 0;
                    $currentQuestion = $questionSet[$_POST['questionDifficulty']][$questionNum];
                } else {
                    // Update learner history upon completion of the assessment
                    $scdb->insert('learner_history', [
                        'leadID' => $cus['ID'],
                        'action' => "Completed skills assessment",
                        'userID' => $auid
                    ]);
                    header('Location: view-learner.php');
                    exit;
                }
            } else {
                $questionNum = 0;
                $currentQuestion = $questionSet[$_POST['questionDifficulty']][$questionNum];
            }
        } else {
            $currentQuestion = $questionSet[$_POST['questionDifficulty'] - 1][$questionNum];
        }
    } else {
        $currentQuestion = $submittedQuestion;
        $questionNum = $_POST['questionNum'];
    }
} else {
    $questionNum = 0;
    $test = 2;
    $lid = isset($_GET['id']) ? $_GET['id'] : 0;
    $security = isset($_GET['security']) ? $_GET['security'] : 0;
    $subjects = isset($_GET['subjects']) ? $_GET['subjects'] : null;
    $subjectCheck = " AND (";
    $subjects = explode("_", $subjects);
    for ($i = 0; $i < count($subjects); $i++) {
        if ($i > 0) {
            $subjectCheck .= " OR questionSubject = " . $subjects[$i];
        } else {
            $subjectCheck .= "questionSubject = " . $subjects[$i];
        }
    }
    $subjectCheck .= ")";
    $securityCheck = $scdb->get_results("SELECT * FROM leads WHERE ID = " . $lid . " AND assessmentSecurity = " . $security . ";", ARRAY_A)[0];

    if (isset($securityCheck)) {
        //create assessment
        $test = 4;
        $questionSet = [];
        $assessmentType = $scdb->get_results("SELECT * FROM questionnaire_settings", ARRAY_A)[0];

        for ($difficulty = 1; $difficulty <= 5; $difficulty++) {
            $test = 5;
            $availableQuestions = $scdb->get_results("SELECT * FROM questions WHERE difficulty = " . $difficulty . $subjectCheck . ";", ARRAY_A);
            if (count($availableQuestions) < 5) {
                $questionError = true;
            }
            shuffle($availableQuestions);
            for ($questionLimit = 0; $questionLimit < $assessmentType['difficulty' . $difficulty]; $questionLimit++) {
                $questionSet[$difficulty - 1][$questionLimit] = $availableQuestions[$questionLimit];
            }
        }

        $currentQuestion = $questionSet[0][0];
    } else {
        //display security message
        header('Location: view-learner.php?errorMessage=securityError');
        die();
    }
}
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <!-- <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">View Questionnaire</p>
        </div>
    </div> -->

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                $crumbs = array("Home=index.php", "View Learners=latest-learners.php", "View Learner=view-learner.php", "Skills Assessment");
                if (isset($currentQuestion)) {
                    echo get_breadcrumbs("Assessment - Level " . $currentQuestion["difficulty"] . ": Question " . ($questionNum + 1), $crumbs);
                } else {
                    echo get_breadcrumbs("Assessment", $crumbs);
                }
                ?>

                <?php
                if ($questionError) {
                ?>
                    <!--- PAGE CONTENT --->
                    <div class="row">
                        <div class="col-12 col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">There was an error creating the assessment.</h4>
                                    <p>Make sure the questionnaire settings have been set and that you have enough questions available for this assessment.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                } else {
                ?>
                    <!--- PAGE CONTENT --->
                    <div class="row">
                        <div class="col-12 col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title"><?php echo $currentQuestion["title"] ?></h4>
                                    <form class="form-horizontal p-t-20" method="post">
                                        <div class="form-group row">
                                            <div class="col-3">
                                                <label class="row align-items-center mt-4">
                                                    <div class="col-2 text-center">
                                                        <input type="checkbox" name="options" class="jp-tick" value="1">
                                                    </div>
                                                    <div class="col-9">
                                                        <span class="control-label"><?php echo $currentQuestion["answer1"] ?></span>
                                                    </div>
                                                </label>
                                            </div>
                                            <div class="col-3">
                                                <label class="row align-items-center mt-4">
                                                    <div class="col-2 text-center">
                                                        <input type="checkbox" name="options" class="jp-tick" value="2">
                                                    </div>
                                                    <div class="col-9">
                                                        <span class="control-label"><?php echo $currentQuestion["answer2"] ?></span>
                                                    </div>
                                                </label>
                                            </div>
                                            <div class="col-3">
                                                <label class="row align-items-center mt-4">
                                                    <div class="col-2 text-center">
                                                        <input type="checkbox" name="options" class="jp-tick" value="3">
                                                    </div>
                                                    <div class="col-9">
                                                        <span class="control-label"><?php echo $currentQuestion["answer3"] ?></span>
                                                    </div>
                                                </label>
                                            </div>
                                            <div class="col-3">
                                                <label class="row align-items-center mt-4">
                                                    <div class="col-2 text-center">
                                                        <input type="checkbox" name="options" class="jp-tick" value="4">
                                                    </div>
                                                    <div class="col-9">
                                                        <span class="control-label"><?php echo $currentQuestion["answer4"] ?></span>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-sm-9">
                                                <input type="number" name="questionNum" hidden value="<?php echo $questionNum; ?>">
                                                <input type="number" name="questionDifficulty" hidden value="<?php echo $currentQuestion["difficulty"]; ?>">
                                                <input type='hidden' name='questionSet' value='<?php echo serialize($questionSet); ?>' />
                                                <input type='hidden' name='currentQuestion' value='<?php echo serialize($currentQuestion); ?>' />
                                                <button type="submit" name="submit_answer" value="submit_answer" class="btn btn-info btn-lg waves-effect waves-light">Submit</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>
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