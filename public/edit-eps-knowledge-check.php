<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
include 'load.php';

$tid = isset($_GET['tid']) ? $_GET['tid'] : 0;

$task  = $scdb->get_row("SELECT * FROM eps_tasks WHERE ID = '" . $tid . "';");
$check = $scdb->get_row("SELECT * FROM eps_knowledge_checks WHERE taskID = '" . $task->ID . "';");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateQuestions'] == 'updateQuestions') 
{
    $questionIDs    = $_POST['questionIDs']    ?? [];
    $questionTitles = $_POST['questionTitles'] ?? [];
    $questionTypes  = $_POST['questionTypes']  ?? [];

    $optionIDs      = $_POST['optionIDs']      ?? [];
    $optionNames    = $_POST['optionNames']    ?? [];
    $optionCorrects = $_POST['optionCorrects'] ?? [];
    $optionTypes    = $_POST['optionTypes']    ?? [];

    foreach ($optionIDs as $key => $optionID) 
    {
        $name    = addslashes($optionNames[$key]);
        $correct = addslashes($optionCorrects[$key]);
        $optType = addslashes($optionTypes[$key]);

        $updated = $scdb->query("
            UPDATE eps_knowledge_options
            SET 
                name = '" . $name . "', 
                correct = '" . $correct . "', 
                optionType = '" . $optType . "'
            WHERE 
                ID = '" . $optionID . "'
        ");
    }

    foreach ($questionIDs as $key => $questionID) 
    {
        $title   = addslashes($questionTitles[$key]);
        $type    = addslashes($questionTypes[$key]);
        $updated = $scdb->query("
            UPDATE 
                eps_knowledge_questions
            SET 
                title = '" . $title . "',
                type = '" . $type . "'
            WHERE 
                ID = '" . $questionID . "'
        ");

        if ($type != 0)
        {
            $updated = $scdb->query("
                UPDATE 
                    eps_knowledge_options
                SET 
                    active = '0'
                WHERE 
                    questionID = '" . $questionID . "'
            ");
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['updateDetails'] ?? '') === 'updateDetails') 
{
    $name = isset($_POST['name']) ? addslashes($_POST['name']) : "";

    if ($check) 
    {
        $updated = $scdb->query("
            UPDATE eps_knowledge_checks
            SET name = '" . $name . "'
            WHERE ID = '" . $check->ID . "'
        ");
    } 
    else 
    {
        $inserted = $scdb->insert("eps_knowledge_checks", 
        [
            "taskID"    => $tid,
            "name"      => $name,
            "createdAt" => time(),
            "createdBy" => $auid
        ]);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['deleteCheck'] ?? '') === 'deleteCheck') 
{
    if ($check) 
    {
        $updated = $scdb->query("
            UPDATE eps_knowledge_checks
            SET active = '0'
            WHERE ID = '" . $check->ID . "'
        ");
    }
}

$check = $scdb->get_row("SELECT * FROM eps_knowledge_checks WHERE taskID = '" . $task->ID . "' AND active = 1;");

$createdByData = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $check->createdBy . "';");
$createdBy = $createdByData->firstName . " " . $createdByData->lastName;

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
            <p class="loader__label">Edit Knowledge Check</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Edit Knowledge Check");
                    close_breadcrumbs();
                ?>

                <div class="row">
                    <form method="POST" class="col-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Questions</h4>
                                <hr class="my-0">
                                <div id="questions">
                                    <?php
                                        if ($check) 
                                        {
                                            $questions = $scdb->get_results("
                                                SELECT *
                                                FROM eps_knowledge_questions
                                                WHERE checkID = '$check->ID'
                                                    AND active = '1'
                                                ORDER BY questionOrder ASC
                                            ");

                                            if ($questions && count($questions) >= 1) 
                                            {
                                                foreach ($questions as $question) 
                                                {
                                                    if ($question->type == 0)
                                                    {
                                                        $options = $scdb->get_results("
                                                            SELECT *
                                                            FROM eps_knowledge_options
                                                            WHERE questionID = '" . $question->ID . "'
                                                                AND active = '1'
                                                            ORDER BY ID ASC
                                                        ");
                                                        
                                                        $correctOptions = $scdb->get_results("
                                                            SELECT *
                                                            FROM eps_knowledge_options
                                                            WHERE questionID = '" . $question->ID . "'
                                                                AND correct = '1'
                                                                AND active = '1'
                                                            ORDER BY ID ASC
                                                        ");
                                                    }
                                                    else
                                                    {
                                                        $options = [];
                                                        $correctOptions = [];
                                                    }
                                    ?>
                                                    <div class="row py-2">
                                                        <div class="col-<?= $question->type == 0 ? "6" : "8"; ?>">
                                                            <input type="text" class="form-control" name="questionTitles[]" id="<?php echo $question->ID; ?>_title" value="<?php echo $question->title; ?>" placeholder="Question Title...">
                                                            <input type="hidden" name="questionIDs[]" value="<?php echo $question->ID; ?>" hidden>
                                                        </div>

                                                        <div class="col-2">
                                                            <select class="form-control selectQuestionType" name="questionTypes[]" id="<?php echo $question->ID; ?>_selectQuestionType">
                                                                <option value="0" <?= $question->type == 0 ? "selected" : null; ?>>Multiple Choice</option>
                                                                <option value="1" <?= $question->type == 1 ? "selected" : null; ?>>Free Text</option>
                                                            </select>
                                                        </div>

                                                        <div class="col-2 <?= $question->type == 0 ? null : "hidden"; ?>">
                                                            <button type="button" class="btn btn-block btn-success addOptionButton" id="<?php echo $question->ID; ?>_addOption">Add Option</button>
                                                        </div>

                                                        <div class="col-2">
                                                            <button type="button" class="btn btn-block btn-danger delQuestion" id="<?php echo $question->ID; ?>_removeQuestion">Remove</button>
                                                        </div>
                                                    </div>

                                                    <div class="pl-3 pr-2 py-2 mb-2 optionList <?= $question->type != 0 ? "hidden" : null; ?>" style="border-left: 1px solid #CCCCCC; background-color: <?php echo (count($correctOptions) >= 1) ? "#F5F5F5" : "#F5D5D5"; ?>;">
                                                        <?php
                                                            foreach ($options as $key => $option) 
                                                            {
                                                                $margin = $key >= 1 ? "2" : "0";
                                                        ?>
                                                                <div class="row mt-<?php echo $margin; ?>">
                                                                    <?php
                                                                        if ($option->optionType == "multiple") 
                                                                        {
                                                                    ?>
                                                                            <div class="col-6">
                                                                                <input type="text" class="form-control" name="optionNames[]" id="<?php echo $option->ID; ?>_name" value="<?php echo $option->name; ?>" placeholder="Option Name...">
                                                                                <input type="hidden" name="optionIDs[]" value="<?php echo $option->ID; ?>" hidden>
                                                                            </div>
                                                                            <div class="col-3">
                                                                                <select name="optionCorrects[]" id="<?php echo $option->ID; ?>_correct" class="form-control optionCorrect">
                                                                                    <option value="2" <?php echo ($option->correct == "2") ? "selected" : ""; ?>>Wrong</option>
                                                                                    <option value="1" <?php echo ($option->correct == "1") ? "selected" : ""; ?>>Correct</option>
                                                                                </select>
                                                                                <input type="hidden" name="optionTypes[]" value="multiple">
                                                                            </div>
                                                                            <div class="col-3">
                                                                                <button type="button" class="btn btn-block btn-danger delOption" id="<?php echo $option->ID; ?>_removeOption">Remove</button>
                                                                            </div>
                                                                    <?php 
                                                                        }
                                                                    ?>
                                                                </div>
                                                        <?php
                                                            }
                                                        ?>
                                                    </div>
                                                    <hr class="my-0">
                                    <?php
                                                }
                                            } 
                                            else 
                                            {
                                    ?>
                                                <hr class="my-0">
                                                <div class="row justify-content-center py-2">
                                                    <strong>This knowledge check does not have any questions.</strong>
                                                </div>
                                                <hr class="my-0">
                                    <?php
                                            }
                                        } 
                                        else 
                                        {
                                    ?>
                                            <hr class="my-0">
                                            <div class="row justify-content-center py-2">
                                                <strong>Create the knowledge check before adding questions.</strong>
                                            </div>
                                            <hr class="my-0">
                                    <?php
                                        }
                                    ?>
                                </div>

                                <?php 
                                    if ($check) 
                                    {
                                ?>
                                        <button type="button" class="btn btn-md btn-success mt-2" id="addQuestion">Add Question</button>
                                <?php 
                                    } 
                                ?>
                            </div>

                            <script>
                                $("#addQuestion").click(function() 
                                {
                                    $.ajax(
                                    {
                                        type: 'POST',
                                        url: 'add-eps-check-question.php',
                                        data: 
                                        {
                                            checkID: <?php echo $check ? $check->ID : '0'; ?>
                                            // Optionally pass questionType: 'multiple' or 'freetype' if you like
                                        },

                                        success: function(questionID) 
                                        {
                                            $("#questions").append(`
                                                <div class="row py-2">
                                                    <div class="col-6">
                                                        <input type="text" class="form-control" name="questionTitles[]" id="${questionID}_title" value="" placeholder="Question Title...">
                                                        <input type="hidden" name="questionIDs[]" value="${questionID}" hidden>
                                                    </div>

                                                    <div class="col-2">
                                                        <select class="form-control selectQuestionType" name="questionTypes[]" id="${questionID}_selectQuestionType">
                                                            <option value="0" selected>Multiple Choice</option>
                                                            <option value="1">Free Text</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-2">
                                                        <button type="button" class="btn btn-block btn-success addOptionButton" id="${questionID}_addOption">Add Option</button>
                                                    </div>
                                                    
                                                    <div class="col-2">
                                                        <button type="button" class="btn btn-block btn-danger delQuestion" id="${questionID}_removeQuestion">Remove</button>
                                                    </div>
                                                </div>
                                                <div class="pl-3 pr-2 py-2 optionList" style="border-left: 1px solid #CCCCCC; background-color: #F5D5D5;"></div>
                                                <hr class="mb-0 mt-2">
                                            `);
                                        }
                                    });
                                });

                                $(document).on("click", ".delQuestion", function() 
                                {
                                    let questionID = $(this).attr("id").split("_")[0];
                                    let question = $(this).closest(".row");
                                    $.ajax(
                                    {
                                        type: 'POST',
                                        url: 'del-eps-check-question.php',
                                        data: 
                                        {
                                            ID: questionID
                                        },
                                        success: function() 
                                        {
                                            question.next(".optionList").remove();
                                            question.next("hr").remove();
                                            question.remove();
                                        }
                                    });
                                });

                                $(document).on("change", ".selectQuestionType", function() 
                                {
                                    let questionID = $(this).attr("id").split("_")[0];
                                    let question = $(this).closest(".row");
                                    let addOptionButton = $(this).parent();

                                    if ($(this).val() == 0)
                                    {
                                        $(question).next().removeClass("hidden");
                                        $(addOptionButton).prev().removeClass("col-8");
                                        $(addOptionButton).prev().addClass("col-6");
                                        $(addOptionButton).next().removeClass("hidden");
                                    }
                                    else
                                    {
                                        $(question).next().addClass("hidden");
                                        $(addOptionButton).prev().addClass("col-8");
                                        $(addOptionButton).prev().removeClass("col-6");
                                        $(addOptionButton).next().addClass("hidden");
                                    }
                                });

                                $(document).on("click", ".delOption", function() 
                                {
                                    let optionID = $(this).attr("id").split("_")[0];
                                    let option = $(this).closest(".row");
                                    $.ajax(
                                    {
                                        type: 'POST',
                                        url: 'del-eps-question-option.php',
                                        data: 
                                        {
                                            ID: optionID
                                        },
                                        success: function() 
                                        {
                                            option.remove();
                                        }
                                    });
                                });

                                $(document).on("click", ".addOptionButton", function() 
                                {
                                    let questionID = $(this).attr("id").split("_")[0];
                                    let questionRow = $(this).closest(".row");
                                    let optionList = questionRow.next(".optionList");

                                    $.ajax(
                                    {
                                        type: 'POST',
                                        url: 'add-eps-question-option.php',
                                        data: 
                                        {
                                            ID: questionID
                                        },
                                        success: function(optionID) 
                                        {
                                            let margin = optionList.children().length >= 1 ? "2" : "0";
                                            optionList.append(`
                                                <div class="row mt-${margin}">
                                                    <div class="col-6">
                                                        <input type="text" class="form-control" name="optionNames[]" id="${optionID}_name" placeholder="Option Name...">
                                                        <input type="hidden" name="optionIDs[]" value="${optionID}">
                                                    </div>
                                                    <div class="col-3">
                                                        <select name="optionCorrects[]" id="${optionID}_correct" class="form-control optionCorrect">
                                                            <option value="2" selected>Wrong</option>
                                                            <option value="1">Correct</option>
                                                        </select>
                                                        <input type="hidden" name="optionTypes[]" value="multiple">
                                                    </div>
                                                    <div class="col-3">
                                                        <button type="button" class="btn btn-block btn-danger delOption" id="${optionID}_removeOption">
                                                            Remove
                                                        </button>
                                                    </div>
                                                </div>
                                            `);
                                        }
                                    });
                                });

                                $(document).on("change", ".optionCorrect", function() 
                                {
                                    let optionList = $(this).closest(".optionList");
                                    let hasCorrect = optionList.find(".optionCorrect").filter(function() 
                                    {
                                        return $(this).val() === '1';
                                    }).length > 0;

                                    optionList.css("background-color", hasCorrect ? "#F5F5F5" : "#F5D5D5");
                                });
                            </script>

                        </div>

                        <div class="form-group row mb-5">
                            <div class="col-sm-9">
                                <button type="submit" class="btn btn-success btn-md" name="updateQuestions" value="updateQuestions">Update Questions</button>
                                <a href="view-eps-task.php?tid=<?php echo $tid; ?>">
                                    <button type="button" class="btn btn-secondary btn-md ml-1">Cancel</button>
                                </a>
                            </div>
                        </div>
                    </form>

                    <div class="col-12 col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Knowledge Check Details</h4>
                                <form method="POST">
                                    <div class="row py-2">
                                        <div class="col-6 d-flex align-items-center">
                                            <strong>Check Name:</strong>
                                        </div>
                                        <div class="col-6 text-right">
                                            <input type="text" name="name" class="form-control" placeholder="Check Name..." value="<?php echo $check ? $check->name : ''; ?>" required>
                                        </div>
                                    </div>
                                    <hr class="my-0">

                                    <?php 
                                        if ($check) 
                                        { 
                                    ?>
                                            <div class="row py-2">
                                                <div class="col-4">
                                                    <strong>Created By:</strong>
                                                </div>
                                                <div class="col-8 text-right">
                                                    <?php echo $createdBy; ?>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-4">
                                                    <strong>Created At:</strong>
                                                </div>
                                                <div class="col-8 text-right">
                                                    <?php echo date("jS F Y", $check->createdAt); ?>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                    <?php 
                                        } 
                                    ?>

                                    <div class="row py-2">
                                        <div class="col-6 d-flex align-items-center">
                                            <strong>Update Check:</strong>
                                        </div>
                                        <div class="col-6 text-right">
                                            <button type="submit" class="btn btn-block btn-success" name="updateDetails" value="updateDetails"><?php echo $check ? "Update" : "Create"; ?></button>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                </form>
                                <form method="POST">
                                    <?php 
                                        if ($check) 
                                        { 
                                    ?>
                                            <div class="row py-2">
                                                <div class="col-6 d-flex align-items-center">
                                                    <strong>Delete Check:</strong>
                                                </div>
                                                <div class="col-6 text-right">
                                                    <button type="submit" class="btn btn-block btn-danger" name="deleteCheck" value="deleteCheck">Delete</button>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                    <?php 
                                        } 
                                    ?>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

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