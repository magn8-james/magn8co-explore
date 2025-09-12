<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
include 'load.php';
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;
$reviewID = isset($_GET['id']) ? $_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateQuestions']) 
{
    $questionIDs = isset($_POST['questionIDs']) ? $_POST['questionIDs'] : [];
    $questionTitles = isset($_POST['questionTitles']) ? $_POST['questionTitles'] : [];
    $contentTypes = isset($_POST['contentTypes']) ? $_POST['contentTypes'] : [];
    $questionTypes = isset($_POST['questionTypes']) ? $_POST['questionTypes'] : [];
    $ratingTypes = isset($_POST['questionRatingTypes']) ? $_POST['questionRatingTypes'] : [];
    $optionIDs = isset($_POST['optionIDs']) ? $_POST['optionIDs'] : [];
    $optionNames = isset($_POST['optionNames']) ? $_POST['optionNames'] : [];
    
    $reviewName = isset($_POST['reviewName']) ? $_POST['reviewName'] : "";
    $reviewType = isset($_POST['reviewType']) ? $_POST['reviewType'] : 1;
    $reviewTaskText = isset($_POST['reviewTaskText']) ? $_POST['reviewTaskText'] : "";
    $reviewCopy = isset($_POST['reviewCopy']) ? $_POST['reviewCopy'] : 1;

    if ($reviewID != 0)
    {
        $updated = $scdb->query("UPDATE eps_course_reviews SET name = '" . $reviewName . "', type = '" . $reviewType . "', taskText = '" . $reviewTaskText . "' WHERE ID = '" . $reviewID . "';");

        foreach ($questionIDs as $key => $questionID)
        {
            $title = addslashes($questionTitles[$key]);
            $type = addslashes($questionTypes[$key]);
            $ratingType = addslashes($ratingTypes[$key]);
            $updated = $scdb->query("UPDATE course_review_questions SET title = '" . $title . "', inputType = '" . $type . "', ratingType = '" . $ratingType . "', questionOrder = '" . $key . "' WHERE ID = '" . $questionID . "';");
    
            if ($type == "Free Text")
            {
                $updated = $scdb->query("UPDATE eps_course_review_options SET active = '0' WHERE questionID = '" . $questionID . "';");
            }
        }
    
        foreach ($optionIDs as $key => $optionID)
        {
            $name = addslashes($optionNames[$key]);
            $correct = addslashes($optionCorrects[$key]);
            $updated = $scdb->query("UPDATE eps_course_review_options SET name = '" . $name . "' WHERE ID = '" . $optionID . "';");
        }
    }
    else
    {
        if ($_GET['copy'] == "true")
        {
            $template = $scdb->get_row("SELECT * FROM eps_course_reviews WHERE ID = '" . $reviewCopy . "';");
            $inserted = $scdb->insert("eps_course_reviews",
            [
                "courseID" => $ccid,
                "name" => $reviewName,
                "type" => $template->type,
                "taskText" => $template->taskText,
                "createdBy" => $auid,
                "createdAt" => time()
            ]);

            $reviewID = $scdb->getInsert_Id();

            $templateQuestions = $scdb->get_results("SELECT * FROM course_review_questions WHERE review = '" . $reviewCopy . "' AND active = 1;");
            foreach ($templateQuestions as $key => $question) 
            {
                $inserted = $scdb->insert("course_review_questions",
                [
                    "courseID" => $ccid,
                    "title" => $question->title,
                    "inputType" => $question->inputType,
                    "review" => $reviewID,
                    "questionOrder" => $question->questionOrder,
                ]);

                $questionID = $scdb->getInsert_Id();
                
                $options = $scdb->get_results("SELECT * FROM eps_course_review_options WHERE questionID = '" . $question->ID . "' AND active = 1;");

                foreach ($options as $key => $option) 
                {
                    $inserted = $scdb->insert("eps_course_review_options",
                    [
                        "questionID" => $questionID,
                        "name" => $option->name
                    ]);
                }
            }
        }
        else
        {
            $inserted = $scdb->insert("eps_course_reviews",
            [
                "courseID" => $ccid,
                "name" => $reviewName,
                "type" => $reviewType,
                "taskText" => $reviewTaskText,
                "createdBy" => $auid,
                "createdAt" => time()
            ]);
            $reviewID = $scdb->getInsert_Id();
        }

        header("Location: eps-course-review.php?ccid=" . $ccid . "&id=" . $reviewID);
    }
}

if ($reviewID != 0)
{
    $reviewDetails = $scdb->get_row("SELECT * FROM eps_course_reviews WHERE ID = '" . $reviewID . "';");
    $reviewName = $reviewDetails->name;
    $questions = $scdb->get_results("SELECT * FROM course_review_questions WHERE courseID = '" . $ccid . "' AND review = '" . $reviewID . "' AND active = '1' ORDER BY questionOrder ASC;");
}
else
{
    $reviewName = "Create Form";
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
  <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>
<div class="preloader">
    <div class="loader">
        <div class="loader__figure"></div>
        <p class="loader__label">Edit Course Forms</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $reviewName);
                close_breadcrumbs();
            ?>

            <form method="POST" class="row">
                <div class="col-8">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title"><?= isset($reviewDetails) ? $reviewDetails->name : "Create Form"; ?></h4>
                            <hr class="my-0">
                            <div id="questions">
                                <?php
                                    foreach ($questions as $question)
                                    {
                                ?>
                                        <div style="background-color: #FFFFFF;">
                                            <div class="row py-2">
                                                <div class="col-6">
                                                    <input type="text" class="form-control" name="questionTitles[]" id="<?php echo $question->ID; ?>_title" value="<?php echo $question->title; ?>" placeholder="Question Title...">
                                                    <input type="hidden" name="questionIDs[]" value="<?php echo $question->ID; ?>" hidden>
                                                </div>
                                                <div class="col-<?php echo $question->inputType == "Multiple Choice" || $question->inputType == "Rating" ? "2" : "4"; ?>">
                                                    <select name="questionTypes[]" id="<?php echo $question->ID; ?>_type" class="form-control questionType">
                                                        <option value="Free Text" <?php echo $question->inputType == "Free Text" ? "selected" : null; ?>>Free Text</option>
                                                        <option value="Multiple Choice" <?php echo $question->inputType == "Multiple Choice" ? "selected" : null; ?>>Multiple Choice</option>
                                                        <option value="Rating" <?php echo $question->inputType == "Rating" ? "selected" : null; ?>>Rating</option>
                                                        <option value="Header" <?php echo $question->inputType == "Header" ? "selected" : null; ?>>Header</option>
                                                    </select>
                                                </div>
                                                <div class="col-2 <?php echo $question->inputType == "Multiple Choice" ? null : "hidden"; ?>">
                                                    <button type="button" class="btn btn-block btn-success addOption" id="<?php echo $question->ID; ?>_addOption">Add Option</button>
                                                </div>
                                                <div class="col-2 <?php echo $question->inputType == "Rating" ? null : "hidden"; ?>">
                                                    <select name="questionRatingTypes[]" id="<?php echo $question->ID; ?>_type" class="form-control">
                                                        <option value="N/A" <?php echo $question->ratingType == "N/A" ? "selected" : null; ?>>N/A</option>
                                                        <option value="Knowledge" <?php echo $question->ratingType == "Knowledge" ? "selected" : null; ?>>Knowledge</option>
                                                        <option value="Skill" <?php echo $question->ratingType == "Skill" ? "selected" : null; ?>>Skill</option>
                                                        <option value="Behaviour" <?php echo $question->ratingType == "Behaviour" ? "selected" : null; ?>>Behaviour</option>
                                                    </select>
                                                </div>
                                                <div class="col-2 row">
                                                    <div class="col-9">
                                                        <button type="button" class="btn btn-block btn-danger delQuestion" id="<?php echo $question->ID; ?>_removeQuestion">Remove</button>
                                                    </div>
                                                    <div class="col-3 d-flex justify-content-end align-items-center dragIcon">
                                                        <i class="fas fa-lg fa-grip-lines"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pl-3 pr-2 py-2 mb-2 optionList <?php echo $question->inputType == "Multiple Choice" ? null : "hidden"; ?>" style="border-left: 1px solid #CCCCCC; background-color: #F5F5F5;">
                                                <?php 
                                                    $options = $scdb->get_results("SELECT * FROM eps_course_review_options WHERE questionID = '" . $question->ID . "' AND active = '1' ORDER BY ID ASC;");
                                                    
                                                    foreach ($options as $key => $option)
                                                    {
                                                        $margin = $key >= 1 ? "2" : "0";
                                                ?>
                                                        <div class="row mt-<?php echo $margin ?>">
                                                            <div class="col-6">
                                                                <input type="text" class="form-control" name="optionNames[]" id="<?php echo $option->ID; ?>_name" value="<?php echo $option->name; ?>" placeholder="Option Name...">
                                                                <input type="hidden" name="optionIDs[]" value="<?php echo $option->ID; ?>" hidden>
                                                            </div>
                                                            <div class="col-4">
                                                                
                                                            </div>
                                                            <div class="col-2">
                                                                <button type="button" class="btn btn-block btn-danger delOption" id="<?php echo $option->ID; ?>_removeOption">Remove</button>
                                                            </div>
                                                        </div>
                                                <?php
                                                    }
                                                    if (count($options) == 0)
                                                    {
                                                ?>
                                                        <span>This question has no options.</span>
                                                <?php
                                                    }
                                                ?>
                                            </div>
                                            <hr class="my-0">
                                        </div>
                                <?php
                                    }

                                    if (!isset($reviewDetails))
                                    {
                                ?>
                                        <div class="row justify-content-center py-2">
                                            <strong>Create the form before adding any questions.</strong>
                                        </div>
                                        <hr class="my-0">
                                <?php
                                    }
                                    else if (!is_array($questions))
                                    {
                                ?>
                                        <div class="row justify-content-center py-2">
                                            <strong>This form does not have any questions.</strong>
                                        </div>
                                        <hr class="my-0">
                                <?php
                                    }
                                ?>
                            </div>
                            <div class="d-flex mt-2 my-0">
                                <?php
                                    if (isset($reviewDetails))
                                    {
                                ?>
                                        <button type="button" class="btn btn-md btn-success addQuestion" value="<?= $reviewID; ?>">Add Question</button>
                                <?php
                                    }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    $("#questions").sortable(
                    {
                        handle: ".dragIcon",
                        containment: "parent",
                        start: function(event, ui) 
                        {
                            ui.item.css(
                            {
                                "box-shadow": "0px 10px 15px rgba(0, 0, 0, 0.2)",
                                "z-index": "1000",
                                "background-color": "#FFFFFF",
                                "border-radius": "5px"
                            });
                        },
                        stop: function(event, ui) 
                        {
                            ui.item.css(
                            {
                                "box-shadow": "none",
                                "z-index": "1"
                            });
                        }
                    });

                    $(".addQuestion").click(function ()
                    {
                        let review = $(this).val();
                        $.ajax(
                        {
                            type: 'POST',
                            url: 'add-eps-course-review-question.php',
                            data: 
                            {
                                courseID: <?php echo $ccid; ?>,
                                review: review
                            },
                            success: function(questionID) 
                            {
                                $("#questions").append(`
                                    <div>
                                        <div class="row py-2">
                                            <div class="col-6">
                                                <input type="text" class="form-control" name="questionTitles[]" id="${questionID}_title" value="" placeholder="Question Title...">
                                                <input type="hidden" name="questionIDs[]" value="${questionID}" hidden>
                                            </div>
                                            <div class="col-4">
                                                <select name="questionTypes[]" id="${questionID}_type" class="form-control questionType">
                                                    <option value="Free Text" selected>Free Text</option>
                                                    <option value="Multiple Choice">Multiple Choice</option>
                                                    <option value="Rating">Rating</option>
                                                    <option value="Header">Header</option>
                                                </select>
                                            </div>
                                            <div class="col-2 hidden">
                                                <button type="button" class="btn btn-block btn-success addOption" id="${questionID}_addOption">Add Option</button>
                                            </div>
                                            <div class="col-2 row">
                                                <div class="col-9">
                                                    <button type="button" class="btn btn-block btn-danger delQuestion" id="${questionID}_removeQuestion">Remove</button>
                                                </div>
                                                <div class="col-3 d-flex justify-content-end align-items-center dragIcon">
                                                    <i class="fas fa-lg fa-grip-lines"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pl-3 pr-2 py-2 optionList hidden" style="border-left: 1px solid #CCCCCC; background-color: #F5F5F5;">
                                            <span>This question has no options.</span>
                                        </div>
                                        <hr class="my-0">
                                    </div>
                                `);
                            }
                        });
                    });

                    $(".addHeader").click(function ()
                    {
                        let review = $(this).val();
                        $.ajax(
                        {
                            type: 'POST',
                            url: 'add-eps-course-review-header.php',
                            data: 
                            {
                                courseID: <?php echo $ccid; ?>,
                                review: review
                            },
                            success: function(headerID) 
                            {
                                $("#questions").append(`
                                    <div>
                                        <div class="row py-2">
                                            <div class="col-6">
                                                <input type="text" class="form-control" name="questionTitles[]" id="${headerID}_title" value="" placeholder="Question Title...">
                                                <input type="hidden" name="questionIDs[]" value="${headerID}" hidden>
                                                <input type="hidden" name="contentTypes[]" value="header" hidden>
                                            </div>
                                            <div class="col-4">

                                            </div>
                                            <div class="col-2 row">
                                                <div class="col-9">
                                                    <button type="button" class="btn btn-block btn-danger delQuestion" id="${headerID}_removeQuestion">Remove</button>
                                                </div>
                                                <div class="col-3 d-flex justify-content-end align-items-center dragIcon">
                                                    <i class="fas fa-lg fa-grip-lines"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                    </div>
                                `);
                            }
                        });
                    });

                    $(document).on("click", ".delQuestion", function ()
                    {
                        let questionID = $(this).attr("id").split("_")[0];
                        let question = $(this).parent().parent().parent().parent();
                        $.ajax(
                        {
                            type: 'POST',
                            url: 'del-eps-course-review-question.php',
                            data: 
                            {
                                ID: questionID
                            },
                            success: function(data) 
                            {
                                $(question).remove();
                            }
                        });
                    });

                    $(document).on("change", ".questionType", function ()
                    {
                        let value = $(this).val();
                        if (value == "Multiple Choice")
                        {
                            $(this).parent().next().removeClass("hidden");
                            $(this).parent().removeClass("col-4");
                            $(this).parent().addClass("col-2");
                            $(this).parent().parent().next().removeClass("hidden");
                        }
                        else
                        {
                            $(this).parent().next().addClass("hidden");
                            $(this).parent().addClass("col-4");
                            $(this).parent().removeClass("col-2");
                            $(this).parent().parent().next().addClass("hidden");
                        }
                    });

                    $(document).on("click", ".delOption", function ()
                    {
                        let optionID = $(this).attr("id").split("_")[0];
                        let option = $(this).parent().parent();
                        $.ajax(
                        {
                            type: 'POST',
                            url: 'del-eps-course-review-option.php',
                            data: 
                            {
                                ID: optionID
                            },
                            success: function(data) 
                            {
                                if($(option).parent().children().length == 1)
                                {
                                    $(option).parent().append("<span>This question has no options.</span>");
                                }
                                $(option).remove();
                            }
                        });
                    });

                    $(document).on("click", ".addOption", function ()
                    {
                        let questionID = $(this).attr("id").split("_")[0];
                        let question = $(this).parent().parent();
                        $.ajax(
                        {
                            type: 'POST',
                            url: 'add-eps-course-review-option.php',
                            data: 
                            {
                                ID: questionID
                            },
                            success: function(optionID) 
                            {
                                console.log($(question).next().children().not("span").length);
                                let margin = $(question).next().children().not("span").length >= 1 ? "2" : "0";
                                $(question).next().find("span").remove();

                                $(question).next().append(`
                                    <div class="row mt-${margin}">
                                        <div class="col-6">
                                            <input type="text" class="form-control" name="optionNames[]" id="${optionID}_name" value="" placeholder="Option Name...">
                                            <input type="hidden" name="optionIDs[]" value="${optionID}" hidden>
                                        </div>
                                        <div class="col-4">
                                        
                                        </div>
                                        <div class="col-2">
                                            <button type="button" class="btn btn-block btn-danger delOption" id="${optionID}_removeOption">Remove</button>
                                        </div>
                                    </div>
                                `);
                            }
                        });
                    });
                </script>

                <div class="col-12 col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Form Details</h4>
                            <hr class="my-0">
                            <div class="row align-items-center py-2">
                                <div class="col-4 d-flex align-items-center"><strong>Form Name</strong></div>
                                <div class="col-8">
                                    <input type="text" name="reviewName" class="form-control" placeholder="Form Name..." value="<?= $reviewDetails->name; ?>">
                                </div>
                            </div>
                            <hr class="my-0">
                            <?php
                                if ($_GET['copy'] != "true")
                                {
                            ?>
                                    <div class="row align-items-center py-2">
                                        <div class="col-4 d-flex align-items-center"><strong>Form Type</strong></div>
                                        <div class="col-8">
                                            <select name="reviewType" class="form-control">
                                                <option value="" selected>--- Please Select ---</option>
                                                <?php
                                                    $reviewTypes = $scdb->get_results("SELECT * FROM eps_course_review_types;");
                                                    foreach ($reviewTypes as $reviewType)
                                                    {
                                                ?>
                                                        <option value="<?= $reviewType->ID; ?>" <?= $reviewDetails->type == $reviewType->ID ? "selected" : null; ?>><?= $reviewType->name; ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                    <div class="row align-items-center py-2">
                                        <div class="col-4 d-flex align-items-center"><strong>New Task Prompt</strong></div>
                                        <div class="col-8">
                                            <textarea rows="3" name="reviewTaskText" class="form-control" placeholder="New Task Prompt..."><?= $reviewDetails->taskText; ?></textarea>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                            <?php
                                }
                                else
                                {
                            ?>
                                    <div class="row align-items-center py-2">
                                        <div class="col-4 d-flex align-items-center"><strong>Copy Form</strong></div>
                                        <div class="col-8">
                                            <select name="reviewCopy" class="form-control">
                                                <?php
                                                    $reviews = $scdb->get_results("SELECT ecr.*, c.courseName FROM eps_course_reviews ecr LEFT JOIN eps_courses c ON ecr.courseID = c.ID ORDER BY c.courseName ASC, name ASC;");
                                                    foreach ($reviews as $review)
                                                    {
                                                ?>
                                                        <option value="<?= $review->ID; ?>"><?= $review->courseName . ": " . $review->name; ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                            <?php
                                }
                            ?>
                            <div class="row align-items-center py-2">
                                <div class="col-4 d-flex align-items-center"><strong>Update Form</strong></div>
                                <div class="col-8">
                                    <button type="submit" class="btn btn-success btn-block" name="updateQuestions" value="<?= $reviewID != 0 ? $reviewID : "new"; ?>">Update Form</button>
                                </div>
                            </div>
                            <hr class="my-0">
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <footer class="footer">
        <?php include("inc/footer-text.php"); ?>
    </footer>
</div>
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<script src="assets/node_modules/popper/popper.min.js"></script>
<script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
<script src="dist/js/waves.js"></script>
<script src="dist/js/sidebarmenu.js"></script>
<script src="dist/js/custom.min.js"></script>
</body>

</html>