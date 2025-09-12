<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include('load-learner.php');

$checkID = isset($_GET['cid']) ? $_GET['cid'] : 0;
$learnerCourseID = isset($_GET['lcid']) ? $_GET['lcid'] : 0;

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $learnerCourseID . "';");
$check         = $scdb->get_row("SELECT * FROM eps_knowledge_checks WHERE ID = '" . $checkID . "';");

$totalQuestions = $scdb->get_var("
    SELECT COUNT(*)
    FROM eps_knowledge_questions
    WHERE checkID = '" . $checkID . "'
      AND active = '1'
");

$answeredQuestions = $scdb->get_var("
    SELECT COUNT(*)
    FROM eps_knowledge_questions q
    LEFT JOIN learner_eps_knowledge_answers a
           ON a.questionID = q.ID
          AND a.learnerID = '" . $learnerCourse->learnerID . "'
    WHERE q.checkID = '" . $checkID . "'
      AND q.active = '1'
      AND a.ID IS NOT NULL
");

get_header_top();
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
    <script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>

    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Knowledge Check Results</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php get_topbar(); ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php 
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Knowledge Check Results");
                    close_breadcrumbs();
                ?>

                <div class="row mt-2">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title d-flex justify-content-between">
                                    Knowledge Check
                                </h4>
                                <div class="table-responsive mt-40">
                                    <table id="knowledgeChecksTable"
                                        class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Question</th>
                                                <th>Answer</th>
                                                <th>Result</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $questions = $scdb->get_results("
                                                    SELECT *
                                                    FROM eps_knowledge_questions
                                                    WHERE checkID = '" . $check->ID . "'
                                                    AND active = '1'
                                                ");

                                                foreach ($questions as $question) 
                                                {
                                                    $answers = $scdb->get_results("
                                                        SELECT *
                                                        FROM learner_eps_knowledge_answers
                                                        WHERE questionID = '" . $question->ID . "'
                                                        AND learnerID = '" . $learnerCourse->learnerID . "'
                                                    ");

                                                    $answerText = "";
                                                    $resultText = "Not Answered";

                                                    if (is_array($answers))
                                                    {
                                                        $resultText = "Wrong";

                                                        foreach ($answers as $key => $answer) 
                                                        {
                                                            if ($key >= 1) 
                                                            {
                                                                $answerText .= "<br>";
                                                            }

                                                            if ($question->type == 0)
                                                            {
                                                                $option = $scdb->get_row("
                                                                    SELECT ID, name, correct, optionType
                                                                    FROM eps_knowledge_options
                                                                    WHERE ID = '" . $answer->optionID . "'
                                                                ");

                                                                if ($option) 
                                                                {
                                                                    $answerText .= $option->name;

                                                                    if ($option->correct == 1)
                                                                    {
                                                                        $resultText = "Correct";
                                                                    } 
                                                                    elseif ($option->correct == 0) 
                                                                    {
                                                                        $resultText = "Unmarked";
                                                                    } 
                                                                    else 
                                                                    {
                                                                        $resultText = "Wrong";
                                                                    }
                                                                }
                                                            }
                                                            else
                                                            {
                                                                $answerText .= nl2br($answer->typedAnswer);

                                                                if ($answer->mark == 0) 
                                                                {
                                                                    $resultText = "Unmarked";
                                                                }
                                                                else if ($answer->mark == 1) 
                                                                {
                                                                    $resultText = "Correct";
                                                                }
                                                                else 
                                                                {
                                                                    $resultText = "Wrong";
                                                                }
                                                            }
                                                        }
                                                    }

                                                    if ($answerText == "") 
                                                    {
                                                        $answerText = "Not Answered";
                                                        $resultText = "No Result";
                                                    }
                                            ?>
                                                    <tr>
                                                        <td><?php echo $question->title; ?></td>
                                                        <td><?php echo $answerText; ?></td>
                                                        <td><?php echo $resultText; ?></td>
                                                    </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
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
                    <!-- DataTables scripts -->
                    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
                    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>

                    <script>
                        $(document).ready(function() var table = $('#knowledgeChecksTable').DataTable({
                            "order": [
                                [0, 'asc']
                            ],
                            "displayLength": 25
                        });
                        });
                    </script>
                </div> <!-- end row -->
            </div> <!-- end container-fluid -->
        </div> <!-- end page-wrapper -->

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div> <!-- end main-wrapper -->
</body>

</html>