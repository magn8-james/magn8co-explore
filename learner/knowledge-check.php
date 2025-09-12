<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include('load-learner.php');

$ltid = isset($_GET['ltid']) ? $_GET['ltid'] : 0;
$cid = isset($_GET['cid']) ? $_GET['cid'] : 0;
$type = isset($_GET['type']) ? $_GET['type'] : 0;

// Grab the learner-task link and relevant knowledge check
$learnerTask = $scdb->get_row("SELECT * FROM learner_tasks WHERE ID = '" . $ltid . "';");
$task = $scdb->get_row("SELECT * FROM eps_tasks WHERE ID = '" . $learnerTask->taskID . "';");
$check = $scdb->get_row("SELECT * FROM eps_knowledge_checks WHERE taskID = '" . $task->ID . "';");

$totalQuestions = $scdb->get_var("
    SELECT COUNT(*)
    FROM eps_knowledge_questions
    WHERE checkID = '" . $check->ID . "'
      AND active = '1'
");
$answeredQuestions = $scdb->get_var("
    SELECT COUNT(*)
    FROM eps_knowledge_questions q
    LEFT JOIN learner_eps_knowledge_answers a
           ON a.questionID = q.ID
          AND a.learnerID = '" . $learnerTask->learnerID . "'
    WHERE q.checkID = '" . $check->ID . "'
      AND q.active = '1'
      AND a.ID IS NOT NULL
");

get_header_top(); ?>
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
            <p class="loader__label">Take Knowledge Check</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php get_topbar(); ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php 
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Knowledge Check");
                    close_breadcrumbs();
                ?>

                <div class="row">
                    <div class="col-8">
                        <div class="card mb-2">
                            <div class="card-body">
                                <h4 class="card-title section_title">Questions</h4>
                                <hr class="my-0">
                                <?php
                                    $questions = $scdb->get_results("
                                        SELECT q.*
                                        FROM eps_knowledge_questions q
                                        WHERE q.checkID = '" . $check->ID . "'
                                        AND q.active = '1'
                                        AND NOT EXISTS (
                                            SELECT 1
                                            FROM learner_eps_knowledge_answers a
                                            WHERE a.questionID = q.ID
                                                AND a.learnerID = '" . $learnerTask->learnerID . "'
                                        )
                                        ORDER BY q.questionOrder ASC
                                    ");

                                    if ($questions && count($questions) >= 1) 
                                    {
                                        $question = $questions[0];
                                        if ($question->type == 0)
                                        {
                                            $options = $scdb->get_results("
                                                SELECT *
                                                FROM eps_knowledge_options
                                                WHERE questionID = '" . $question->ID . "'
                                                AND active = '1'
                                                ORDER BY ID ASC
                                            ");
                                        }
                                ?>
                                        <div class="row pt-3">
                                            <div class="col-8">
                                                <h4><strong><?php echo $question->title; ?></strong></h4>
                                            </div>
                                        </div>

                                        <div class="row py-2">
                                            <div class="col-12 col-md-8">
                                                <?php
                                                    if ($question->type == 0)
                                                    {
                                                        foreach ($options as $option) 
                                                        {
                                                ?>
                                                            <button class="btn btn-block btn-secondary knowledgeOption mb-2" id="option_<?php echo $option->ID; ?>">
                                                                <?php echo $option->name; ?>
                                                            </button>
                                                <?php
                                                        } 
                                                    }
                                                    else 
                                                    {
                                                ?>
                                                        <textarea id="learnerText" rows="4" class="form-control" placeholder="Type your answer..."></textarea>
                                                        <button type="button" class="btn btn-success btn-md mt-2 knowledgeSaveText">Save</button>
                                                <?php
                                                    }
                                                ?>
                                            </div>
                                        </div>
                                <?php
                                    } 
                                    else 
                                    {
                                ?>
                                        <div class="row justify-content-center py-2">
                                            <strong>This knowledge check is complete. You can view all completed knowledge checks from your course overview.</strong>
                                        </div>
                                        <hr class="my-0">
                                <?php
                                    }
                                ?>
                            </div>

                            <script>
                                $(document).on("click", ".knowledgeOption", function() 
                                {
                                    $(".knowledgeOption").prop("disabled", true);
                                    let option = $(this);
                                    let optionID = $(option).attr("id").split("_")[1];

                                    $.ajax(
                                    {
                                        type: 'POST',
                                        url: 'check-knowledge-option.php',
                                        dataType: 'json',
                                        data: 
                                        {
                                            optionID: optionID,
                                            learnerID: <?php echo $learnerTask->learnerID; ?>
                                        },
                                        success: function(data) 
                                        {
                                            if (data.correct) 
                                            {
                                                $(option).css("background-color", "#44AA44");
                                                $(option).css("color", "#FFFFFF");
                                            } 
                                            else 
                                            {
                                                $(option).css("background-color", "#AA4444");
                                                $(option).css("color", "#FFFFFF");
                                            }

                                            doProgressButton(data.final);
                                        }
                                    });
                                });

                                $(document).on("click", ".knowledgeSaveText", function() 
                                {
                                    let button = $(this);
                                    let text = $("#learnerText").val();

                                    $.ajax(
                                    {
                                        type: 'POST',
                                        url: 'update-knowledge-text.php',
                                        dataType: 'json',
                                        data: 
                                        {
                                            questionID: <?php echo $question->ID; ?>,
                                            learnerID: <?php echo $learnerTask->learnerID; ?>,
                                            text: text
                                        },
                                        success: function(data) 
                                        {
                                            $("#learnerText").prop("disabled", true);
                                            $(button).prop("disabled", true);
                                            $(button).text("Saved");
                                            doProgressButton(data.final);
                                        }
                                    });
                                });

                                function doProgressButton (final)
                                {
                                    if (final) 
                                    {
                                        $("#buttonRow").append(`
                                            <a href="task.php?tid=<?php echo $ltid; ?>&cid=<?= $cid; ?>&type=<?= $type; ?>">
                                                <button type="button" class="btn btn-success btn-md ml-2">Finish</button>
                                            </a>
                                        `);
                                    } 
                                    else 
                                    {
                                        $("#buttonRow").append(`
                                            <a href="knowledge-check.php?ltid=<?php echo $ltid; ?>&cid=<?= $cid; ?>&type=<?= $type; ?>">
                                                <button type="button" class="btn btn-success btn-md ml-2">Next Question</button>
                                            </a>
                                        `);
                                    }
                                }
                            </script>
                        </div>

                        <div class="row">
                            <div class="col-12" id="buttonRow">
                                <a href="task.php?tid=<?php echo $ltid; ?>&cid=<?= $cid; ?>&type=<?= $type; ?>">
                                    <button type="button" class="btn btn-secondary btn-md"><?= !$questions || count($questions) == 0 ? "Finish" : "Quit"; ?></button>
                                </a>
                            </div>
                        </div>
                        <div class="mb-5"></div>
                    </div>

                    <!-- Right side: Knowledge Check Details -->
                    <div class="col-12 col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Knowledge Check Details</h4>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4">
                                        <strong>Progress</strong>
                                    </div>
                                    <div class="col-8 text-right">
                                        <?php echo $answeredQuestions . " / " . $totalQuestions; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container-fluid -->
        </div> <!-- end page-wrapper -->

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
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
        $(document).ready(function() {
            tinymce.init({
                selector: "textarea#taskDescription",
                theme: "modern",
                statusbar: false,
                height: 250,
                plugins: [
                    "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                    "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                    "save table contextmenu directionality emoticons template paste textcolor"
                ],
                toolbar: "insertfile undo redo | styleselect | bold italic forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent "
            });
        });
    </script>
</body>

</html>