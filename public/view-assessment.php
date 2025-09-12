<?php
include 'load.php';

$assessmentID = isset($_GET['id']) ? addslashes($_GET['id']) : 0;

$assessment = $scdb->get_row("SELECT * FROM ia_assessments WHERE ID = '" . $assessmentID . "';");

$createdBy = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) FROM admin_users WHERE userID = '" . $assessment->createdBy . "';");
$courseCount = $scdb->get_var("SELECT COUNT(*) FROM ia_courses WHERE assessmentID = '" . $group->ID . "';");

$bannerCode = $assessment->bannerPath ? generateFilePointer($assessment->bannerPath) : generateFilePointer("/ia_banners/magn8_background.png");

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
            <p class="loader__label">Assessment</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
            get_topbar();
            get_leftbar();
        ?>

        <div class="page-wrapper d-flex" style="padding-top: 0px;">
            <div class="courseSidebar">
                <img src="file-viewer.php?id=<?= $bannerCode; ?>" alt="Course Banner" class="courseItemImage">
                <div class="cardTitle px-2 my-2" id="assessmentTitle"><?= $assessment->title; ?></div>
                <hr class="my-0 mx-2">
                <div class="courseLessonList">
                    <?php
                        $courses = $scdb->get_results("SELECT * FROM ia_courses WHERE assessmentID = '" . $assessment->ID . "' ORDER BY ordering ASC;");
                        foreach ($courses as $key => $course) 
                        {
                    ?>
                            <div class="courseLessonItem" data-id="<?= $course->ID; ?>">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-lg fa-grip-lines pl-2 pr-3"></i>
                                    <div class="courseLessonItemName"><?= $course->title; ?></div>
                                </div>
                                <div class="courseLessonItemOptionButton mr-2"><i class="fas fa-ellipsis-h"></i></div>
                            </div>
                    <?php
                        }
                    ?>
                </div>
                <hr class="my-0 mx-2">
                <div class="addNewLesson courseLessonCardButton mx-2">New Course</div>
                <a class="courseLessonEditorButton editCourseButton"><i class="fas fa-lg fa-cog"></i></a>
            </div>
            <div class="courseLessonEditor">
                <div class="courseLessonEditorHeader">
                    <div class="courseLessonEditorTitle d-flex align-items-center"></div>
                    <div class="courseLessonEditorToolbar d-flex align-items-center justify-content-end gap-2 pr-2">
                        <a href="view-interactive-courses.php" class="courseLessonEditorButton"><i class="far fa-lg fa-eye mr-2"></i>Preview</a>
                        <a href="view-interactive-courses.php" class="courseLessonEditorButton"><i class="far fa-lg fa-save mr-2"></i>Finish</a>
                    </div>
                </div>
                <div class="editCourseEditor hidden">
                    <div class="courseCard px-2">
                        <div class="cardTitle my-2">Edit Assessment Details</div>
                        <hr class="mt-2 mb-0">
                        <div class="row py-2">
                            <div class="col-6"><strong>Title</strong></div>
                            <div class="col-6">
                                <input type="text" class="sectionCardTextarea assessmentTitle" placeholder="Enter the title of the assessment..." value="<?= $assessment->title; ?>">
                            </div>
                        </div>
                        <hr class="my-0"></hr>
                        <div class="row py-2">
                            <div class="col-6"><strong>Banner Image</strong></div>
                            <div class="col-6">
                                <div class="sectionCardImageContainer">
                                    <div class="sectionCardImageDisplay">
                                        <img src="file-viewer.php?id=<?= $bannerCode; ?>" class="courseItemImage" alt="Missing Image">
                                        <div class="editImage"><i class="fas fa-pencil-alt"></i></div>
                                    </div>
                                    <div class="sectionCardImageEdit hidden">
                                        <input type="file" class="sectionCardImageInput dropify">
                                        <div class="editImage"><i class="fas fa-times"></i></div>
                                        <button type="button" class="submitImage submitCourseImage"><i class="fas fa-check"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr class="my-0"></hr>
                        <div class="row py-2">
                            <div class="col-6"><strong>Description</strong></div>
                            <div class="col-6">
                                <textarea class="sectionCardTextarea assessmentDescription" placeholder="Enter your assessment description..."><?= $assessment->description; ?></textarea>
                            </div>
                        </div>
                        <hr class="my-0"></hr>
                        <div class="row py-2">
                            <div class="col-6 d-flex align-items-center"><strong>Courses</strong></div>
                            <div class="col-6 d-flex justify-content-end"><?= $courseCount; ?></div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-2">
                            <div class="col-6 d-flex align-items-center"><strong>Created By</strong></div>
                            <div class="col-6 d-flex justify-content-end"><?= $createdBy; ?></div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-2">
                            <div class="col-6 d-flex align-items-center"><strong>Created At</strong></div>
                            <div class="col-6 d-flex justify-content-end"><?= date("jS M Y", $assessment->createdAt); ?></div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-2">
                            <div class="col-6 d-flex align-items-center"><strong>Update</strong></div>
                            <div class="col-6 d-flex justify-content-end">
                                <button type="submit" class="courseLessonCardButton updateAssessmentDetails btn-block mt-0">Update Assessment</button>
                            </div>
                        </div>
                        <hr class="my-0">
                    </div>
                </div>
                <div class="emptyCourseLessonEditor">
                    <span>Choose a lesson or add a <span class="emptyAddNewLesson">new lesson</span> to begin editing.</span>
                </div>
                <div class="courseLessonEditorContent p-2 hidden"></div>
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
        
        let courseID = 0;
        $(document).on("click", ".courseLessonItem", function ()
        {
            $(".editCourseButton").removeClass("editing");
            $(".emptyCourseLessonEditor").removeClass("hidden");
            $(".courseLessonEditorContent").removeClass("hidden");
            $(".editCourseEditor").addClass("hidden");

            if ($(this).find("#newLesson").length >= 1) return;

            $("#newLesson").parent().remove();

            courseID = $(this).attr("data-id");
            $(".courseLessonItem").removeClass("open");
            $(this).addClass("open");

            $.ajax(
            {
                type: 'POST',
                url: 'get-ia-assessment-editor.php',
                dataType: 'json',
                data: 
                {
                    courseID: courseID
                },
                success: function(course) 
                {
                    $(".courseLessonEditorTitle").empty().append(`
                        <input type="text" class="courseLessonEditorTitleInput ml-2" value="${course.title}" placeholder="Lesson Title...">
                    `);
                    $(".emptyCourseLessonEditor").addClass("hidden");
                    $(".courseLessonEditorContent").empty().removeClass("hidden").append(course.questions);
                    $('.dropify').dropify();

                    $(".questionOptionList").sortable(
                    {
                        containment: "parent",
                        handle: ".fa-grip-lines",
                        tolerance: "pointer",
                        helper: "original",
                        axis: "y",
                        start: function(event, ui) 
                        {
                            ui.item.addClass("sortableDragging");
                        },
                        stop: function(event, ui) 
                        {
                            ui.item.removeClass("sortableDragging");
                        },
                        update: function (event, ui)
                        {
                            let questionID = $(this).closest(".sectionCard").attr("data-id");

                            const order = $(this).sortable('toArray', 
                            {
                                attribute: 'data-id'
                            });

                            $.ajax(
                            {
                                url: 'update-question-option-order.php',
                                method: 'POST',
                                data: 
                                {
                                    questionID: questionID,
                                    order: order 
                                },
                                success: function(response) 
                                {
                                    console.log('Order updated');
                                }
                            });
                        }
                    });
                }
            });
        });

        $(document).on("click", ".addNewLesson", function ()
        {
            addNewLesson();
        });

        $(document).on("click", ".editCourseButton", function ()
        {
            $(".courseLessonItem").removeClass("open");
            if (!$(this).hasClass("editing"))
            {
                $(this).addClass("editing");
                $(".emptyCourseLessonEditor").addClass("hidden");
                $(".courseLessonEditorContent").addClass("hidden");
                $(".editCourseEditor").removeClass("hidden");
            }
            else
            {
                $(this).removeClass("editing");
                $(".emptyCourseLessonEditor").removeClass("hidden");
                $(".courseLessonEditorContent").removeClass("hidden");
                $(".editCourseEditor").addClass("hidden");
            }

            $(".dropify").dropify();
        });

        $(document).on("click", ".submitCourseImage", function ()
        {
            let button = $(this);
            let assessmentID = <?= $assessment->ID; ?>;
            
            let fileInput = $(this).parent().find(".sectionCardImageInput")[0];
            if (!fileInput || !fileInput.files.length) return;

            let image = fileInput.files[0];

            let formData = new FormData();
            formData.append('assessmentID', assessmentID);
            formData.append('image', image);

            $.ajax(
            {
                url: 'update-ia-assessment.php',
                method: 'POST',
                dataType: 'json',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) 
                {
                    $(".courseItemImage").prop("src", response.source);
                    $(button).parent().prev().removeClass("hidden");
                    $(button).parent().addClass("hidden");
                }
            });
        });

        $(document).on("click", ".updateAssessmentDetails", function ()
        {
            let button = $(this);
            let assessmentID = <?= $assessment->ID; ?>;
            let title = $(".assessmentTitle").val();
            let description = $(".assessmentDescription").val();

            let formData = new FormData();
            formData.append('assessmentID', assessmentID);
            formData.append('title', title);
            formData.append('description', description);

            $.ajax(
            {
                url: 'update-ia-assessment.php',
                method: 'POST',
                dataType: 'json',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) 
                {
                    $("#assessmentTitle").text(title);
                }
            });
        });

        $(document).on("click", ".emptyAddNewLesson", function ()
        {
            addNewLesson();
        });

        $(document).on("keydown", "#newLesson", function (e)
        {
            if (e.which == 13)
            {
                let title = $(this).val();
                if (title == "") return;
                $.ajax(
                {
                    type: 'POST',
                    url: 'create-ia-course.php',
                    dataType: 'json',
                    data: 
                    {
                        assessmentID: "<?= $assessment->ID; ?>",
                        title: title
                    },
                    success: function(response) 
                    {
                        console.log(response);
                        $(".courseLessonList").append(`
                            <div class="courseLessonItem" data-id="${response.ID}">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-lg fa-grip-lines pl-2 pr-3"></i>
                                    <div class="courseLessonItemName">${response.title}</div>
                                </div>
                                <div class="courseLessonItemOptionButton mr-2"><i class="fas fa-ellipsis-h"></i></div>
                            </div>
                        `);

                        $(".courseLessonList").children().last().click();
                    }
                });

                $(this).parent().remove();
            }
        });

        $(document).on("keydown", ".courseLessonEditorTitleInput", function (e)
        {
            if (e.which == 13)
            {
                let courseID = $(".courseLessonItem.open").attr("data-id");
                let title = $(this).val();
                if (title == "") return;
                $(this).blur();

                $.ajax(
                {
                    type: 'POST',
                    url: 'update-ia-course.php',
                    dataType: 'json',
                    data: 
                    {
                        courseID: courseID,
                        title: title
                    },
                    success: function(response) 
                    {
                        $(".courseLessonItem.open").find(".courseLessonItemName").text(title);
                    }
                });
            }
        });

        $(document).on("click", ".fa-grip-lines", function (e)
        {
            e.stopPropagation();
        });

        $(document).on("click", ".courseLessonItemOptionButton", function (e)
        {
            e.stopPropagation();
        });

        $(document).on("click", ".moveSectionUp", function ()
        {
            let section = $(this).closest(".sectionCard");
            let sectionID = $(section).attr("data-id");
            let position = $(section).index(".sectionCard");

            if (position != 0)
            {
                moveSection(section, sectionID, "up"); 
            }
        });

        $(document).on("click", ".moveSectionDown", function ()
        {
            let section = $(this).closest(".sectionCard");
            let sectionID = $(section).attr("data-id");
            let position = $(section).index(".sectionCard");
            let sectionCount = $(".sectionCard").length;

            if (position < sectionCount - 1)
            {
                moveSection(section, sectionID, "down"); 
            }
        });

        $(document).on("click", ".toggleMinimised", function ()
        {
            if ($(this).find(".fas").hasClass("fa-minus"))
            {
                $(this).prop("title", "Maximise");
                $(this).find(".fas").removeClass("fa-minus");
                $(this).find(".fas").addClass("fa-plus");
                $(this).parent().parent().next().find(".sectionCardNoContent").addClass("hidden");
                $(this).parent().parent().next().find(".sectionCardShowContent").addClass("hidden");
                $(this).parent().parent().next().find(".sectionCardMinContent").removeClass("hidden");
            }
            else
            {
                $(this).prop("title", "Minimise");
                $(this).find(".fas").addClass("fa-minus");
                $(this).find(".fas").removeClass("fa-plus");

                if ($(this).parent().parent().next().find(".sectionCardShowContent:empty").length >= 1)
                {
                    $(this).parent().parent().next().find(".sectionCardNoContent").removeClass("hidden");
                }
                else
                {
                    $(this).parent().parent().next().find(".sectionCardShowContent").removeClass("hidden");
                }
                $(this).parent().parent().next().find(".sectionCardMinContent").addClass("hidden");
            }
        });

        $(document).on("click", ".duplicateSection", function ()
        {
            let question = $(this).closest(".sectionCard");
            let questionID = $(question).attr("data-id");
            let courseID = $(".courseLessonItem.open").attr("data-id");

            $.ajax(
            {
                type: 'POST',
                url: 'create-ia-question.php',
                dataType: 'json',
                data: 
                {
                    courseID: courseID,
                    questionID: questionID
                },
                success: function(response) 
                {
                    console.log(response);
                    $(".courseLessonEditorContent").append(response.question);
                }
            });
        });

        $(document).on("click", ".deleteSection", function ()
        {
            let question = $(this).closest(".sectionCard");
            let questionID = $(question).attr("data-id");

            $.ajax(
            {
                url: 'delete-ia-question.php',
                method: 'POST',
                data: 
                {
                    questionID: questionID
                },
                success: function(response) 
                {
                    $(question).next().remove();
                    $(question).remove();
                }
            });
        });

        $(document).on("change", ".sectionCardRequired", function ()
        {
            let question = $(this).closest(".sectionCard");
            let questionID = $(question).attr("data-id");
            let required = $(this).is(":checked");

            $.ajax(
            {
                url: 'update-ia-question.php',
                method: 'POST',
                dataType: 'json',
                data: 
                {
                    questionID: questionID,
                    required: required
                },
                success: function(response) 
                {
                    console.log(response);
                }
            });
        });

        $(document).on("change", ".sectionTypeSelector", function ()
        {
            let question = $(this).closest(".sectionCard");
            let questionID = $(question).attr("data-id");
            let typeID = $(this).val();

            $.ajax(
            {
                url: 'update-ia-question.php',
                method: 'POST',
                dataType: 'json',
                data: 
                {
                    questionID: questionID,
                    typeID: typeID
                },
                success: function(response) 
                {
                    $(question).replaceWith(response.question);
                }
            });
        });

        $(document).on("change", ".sectionCategorySelector", function ()
        {
            let question = $(this).closest(".sectionCard");
            let questionID = $(question).attr("data-id");
            let categoryID = $(this).val();

            $.ajax(
            {
                url: 'update-ia-question.php',
                method: 'POST',
                dataType: 'json',
                data: 
                {
                    questionID: questionID,
                    categoryID: categoryID
                },
                success: function(response) 
                {
                    console.log("UPDATED");
                }
            });
        });

        $(document).on("change", "[data-field='title']", function ()
        {
            let question = $(this).closest(".sectionCard");
            let questionID = $(question).attr("data-id");
            let title = $(this).val();

            $.ajax(
            {
                url: 'update-ia-question.php',
                method: 'POST',
                dataType: 'json',
                data: 
                {
                    questionID: questionID,
                    title: title
                },
                success: function(response) 
                {
                    $(question).find(".sectionCardTitle").text(title);
                }
            });
        });

        $(document).on("change", "[data-field='points']", function ()
        {
            let question = $(this).closest(".sectionCard");
            let questionID = $(question).attr("data-id");
            let points = $(this).val();

            $.ajax(
            {
                url: 'update-ia-question.php',
                method: 'POST',
                dataType: 'json',
                data: 
                {
                    questionID: questionID,
                    points: points
                },
                success: function(response) 
                {
                    console.log(response);
                }
            });
        });

        $(document).on("change", "[data-field='optionCount']", function ()
        {
            let question = $(this).closest(".sectionCard");
            let questionID = $(question).attr("data-id");
            let optionCount = $(this).val();

            $.ajax(
            {
                url: 'update-ia-question.php',
                method: 'POST',
                dataType: 'json',
                data: 
                {
                    questionID: questionID,
                    optionCount: optionCount
                },
                success: function(response) 
                {
                    console.log(response);
                }
            });
        });

        // options

        $(document).on("change", "[data-field='optionName']", function ()
        {
            let option = $(this).closest(".sectionCardOptionRow");
            let optionID = $(option).attr("data-id");
            let title = $(this).val();

            $.ajax(
            {
                url: 'update-ia-question-option.php',
                method: 'POST',
                dataType: 'json',
                data: 
                {
                    optionID: optionID,
                    title: title
                },
                success: function(response) 
                {
                    console.log("UPDATED");
                }
            });
        });

        $(document).on("change", "[data-field='optionPairName']", function ()
        {
            let option = $(this).closest(".sectionCardOptionRow");
            let optionID = $(option).attr("data-id");
            let pairTitle = $(this).val();

            $.ajax(
            {
                url: 'update-ia-question-option.php',
                method: 'POST',
                dataType: 'json',
                data: 
                {
                    optionID: optionID,
                    pairTitle: pairTitle
                },
                success: function(response) 
                {
                    console.log("UPDATED");
                }
            });
        });

        $(document).on("change", "[data-field='optionCorrectOrder']", function ()
        {
            let option = $(this).closest(".sectionCardOptionRow");
            let optionID = $(option).attr("data-id");
            let correctOrder = $(this).val();

            $.ajax(
            {
                url: 'update-ia-question-option.php',
                method: 'POST',
                dataType: 'json',
                data: 
                {
                    optionID: optionID,
                    correctOrder: correctOrder
                },
                success: function(response) 
                {
                    console.log("UPDATED");
                }
            });
        });

        $(document).on("change", "[data-field='optionCorrect']", function ()
        {
            let option = $(this).closest(".sectionCardOptionRow");
            let optionID = $(option).attr("data-id");
            let correct = $(this).val();

            $.ajax(
            {
                url: 'update-ia-question-option.php',
                method: 'POST',
                dataType: 'json',
                data: 
                {
                    optionID: optionID,
                    correct: correct
                },
                success: function(response) 
                {
                    console.log("UPDATED");
                }
            });
        });

        $(document).on("click", ".sectionCardOption", function ()
        {
            let question = $(this).closest(".sectionCard");
            let questionID = $(question).attr("data-id");
            let field = $(this).parent().attr("data-field");
            let value = $(this).attr("data-value");

            $.ajax(
            {
                url: 'update-ia-question.php',
                method: 'POST',
                dataType: 'json',
                data: 
                {
                    questionID: questionID,
                    [field]: value
                },
                success: function(response) 
                {
                    console.log(response);
                }
            });
        });

        $(document).on("click", ".submitSectionImage", function ()
        {
            let question = $(this).closest(".sectionCard");
            let questionID = $(question).attr("data-id");
            
            let fileInput = $(question).find(".sectionCardImageInput")[0];
            if (!fileInput || !fileInput.files.length) return;

            let image = fileInput.files[0];

            let formData = new FormData();
            formData.append('questionID', questionID);
            formData.append('image', image);

            $.ajax(
            {
                url: 'update-ia-question.php',
                method: 'POST',
                dataType: 'json',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) 
                {
                    $(question).replaceWith(response.question);
                }
            });
        });

        $(document).on("click", ".addQuestionOption", function ()
        {
            let question = $(this).closest(".sectionCard");
            let optionList = $(question).find(".questionOptionList");
            let questionID = $(question).attr("data-id");

            $.ajax(
            {
                url: 'create-ia-question-option.php',
                method: 'POST',
                dataType: 'json',
                data: 
                {
                    questionID: questionID
                },
                success: function(response) 
                {
                    $(question).replaceWith(response.question);
                }
            });
        });

        $(document).on("click", ".delQuestionOption", function ()
        {
            let option = $(this).closest(".sectionCardOptionRow");
            let optionID = $(this).attr("data-id");

            $.ajax(
            {
                url: 'delete-ia-question-option.php',
                method: 'POST',
                data: 
                {
                    optionID: optionID
                },
                success: function(response) 
                {
                    $(option).remove();
                }
            });
        });

        // Fragments

        $(document).on("click", ".addQuestionFragment", function ()
        {
            let question = $(this).closest(".sectionCard");
            let questionID = $(question).attr("data-id");
            let fragmentType = $(question).find(".fragmentTypeSelector").val();

            $.ajax(
            {
                url: 'create-ia-question-fragment.php',
                method: 'POST',
                dataType: 'json',
                data: 
                {
                    questionID: questionID,
                    fragmentType: fragmentType
                },
                success: function(response) 
                {
                    $(question).replaceWith(response.question);
                }
            });
        });

        $(document).on("mouseenter", ".fragment", function ()
        {
            let question = $(this).closest(".sectionCard");
            let deleteIcon = $(question).find(".deleteFragment");
            let fragmentID = $(this).attr("data-id");

            let offset = $(this).offset();
            let width = $(this).outerWidth();

            $(deleteIcon).css(
            {
                "top": (offset.top - 10) + "px",
                "left": (offset.left + width - $(deleteIcon).outerWidth() + 10) + "px"
            });
            $(deleteIcon).attr("data-id", fragmentID);
            $(deleteIcon).removeClass("hidden");
        });

        $(document).on("mouseleave", ".fragment", function ()
        {
            let question = $(this).closest(".sectionCard");
            let deleteIcon = $(question).find(".deleteFragment");

            $(deleteIcon).addClass("hidden");
        });

        // Cards

        $(document).on("click", ".switchContainer", function ()
        {
            let text = $(this).find(".sectionCardRequired").prop("checked") ? "Required" : "Optional";

            $(this).next().text(text);
        });

        $(document).on("click", ".editImage", function (event)
        {
            event.stopPropagation();
            $(this).closest(".sectionCardImageContainer").children().toggleClass("hidden");
        });

        $(document).on("click", ".sectionDividerContainer", function ()
        {
            let divider = $(this);
            let position = $(divider).index(".sectionDividerContainer");
            $.ajax(
            {
                type: 'POST',
                url: 'create-ia-question.php',
                dataType: 'json',
                data: 
                {
                    courseID: courseID,
                    position: position
                },
                success: function(response) 
                {
                    console.log(response);
                    $(response.question).insertAfter($(divider));
                }
            });
        });

        $(document).on("click", ".sectionCardOption", function ()
        {
            $(this).parent().children().removeClass("activeOption");
            $(this).addClass("activeOption");
        });

        function addNewLesson ()
        {
            if ($("#newLesson").length != 0) return;

            $(".courseLessonList").append(`
                <div class="courseLessonItem open px-2">
                    <input type="text" id="newLesson" class="sectionCardInput" style="background-color: #FFFFFF; border-left: none; font-size: 13px; font-weight: 300;" placeholder="Enter to submit...">
                </div>
            `);

            $("#newLesson").focus();
        }

        function moveSection (question, questionID, direction)
        {
            $.ajax(
            {
                url: 'move-ia-question.php',
                method: 'POST',
                data: 
                {
                    questionID: questionID,
                    direction: direction
                },
                success: function(response) 
                {
                    let sibling = direction == "up" ? $(question).prev().prev() : $(question).next().next();

                    let temp = $('<span>').insertBefore(question);

                    $(question).insertBefore(sibling);
                    $(sibling).insertBefore(temp);

                    temp.remove();
                }
            });   
        }
    </script>

    <style>
        #main-wrapper
        {
            min-height: 0px;
        }

        .footer
        {
            padding: 17px 15px;
        }

        #editPFP .dropify-wrapper
        {
            height: 100%;
            border-radius: 15px;
        }
        
        .page-wrapper
        {
            min-height: 0px !important;
        }
        
        .courseSidebar
        {
            position: relative;
            width: 240px;
            height: calc(100dvh - 195px);
            background-color: #FFFFFF;
            box-shadow: 0px -3px 5px 0px #55555511;
        }

        .courseItemImage
        {
            width: 100%;
            aspect-ratio: 16/9;
        }

        .cardTitle
        {
            font-weight: 500;
            text-wrap: pretty;
        }

        .courseLessonList
        {
            height: calc(100% - 220px);
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .courseLessonItem
        {
            display: flex;
            justify-content: space-between;
            width: 100%;
            height: 40px;
            align-items: center;
            border-left: 4px solid transparent;
            border-radius: 0px 5px 5px 0px;
            /* transition-duration: 0.1s; */
        }

        .courseLessonItem.open,
        .courseLessonItem:hover
        {
            border-left: 4px solid #0fa0da;
            background-color: #EEEEFF;
        }

        .fa-grip-lines
        {
            line-height: 40px;
        }

        .fa-grip-lines:hover
        {
            cursor: grab;
        }

        .fa-grip-lines:active
        {
            cursor: grabbing;
        }

        .courseLessonItemName
        {
            line-height: 40px;
            font-size: 13px;
            max-width: 170px;

            -webkit-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
        
        .sectionCardTitle
        {
            max-width: 50%;
            font-weight: 500;
        }

        .courseLessonItemName,
        .sectionCardTitle
        {
            text-overflow: ellipsis;
            text-wrap: nowrap;
            overflow: hidden;
        }

        .courseLessonItem.open .courseLessonItemName,
        .courseLessonItem:hover .courseLessonItemName
        {
            max-width: 135px;
        }

        .courseLessonItemOptionButton
        {
            display: none;
            height: 30px;
            width: 30px;
            border-radius: 5px;
            align-items: center;
            justify-content: center;
        }
        
        .courseLessonItemOptionButton:hover
        {
            cursor: pointer;
            background-color: #FFFFFF99;
            color: #0fa0da;
        }

        .courseLessonItem:hover .courseLessonItemOptionButton,
        .courseLessonItem.open .courseLessonItemOptionButton
        {
            display: flex;
        }

        .courseLessonCardButton
        {
            height: 40px;
            margin-top: 6px;
            display: flex;
            justify-content: center;
            align-items: center;
            border: none;
            border-radius: 5px;
            background-color: #EEEEFF;
            font-weight: 500;
        }

        .courseLessonCardButton:hover
        {
            cursor: pointer;
            background-color: #E5E5FF;
        }

        .courseLessonEditor
        {
            background-image: url("assets/images/editorBackground.png");
            width: calc(100% - 160px);
            height: calc(100dvh - 195px);
            overflow-y: scroll;
        }

        .courseLessonEditorHeader
        {
            width: 100%;
            height: 40px;
            display: flex;
            justify-content: space-between;
        }

        .courseLessonEditorTitle
        {
            width: 50%;
            height: 100%;
        }

        .courseLessonEditorTitleInput
        {
            width: 100%;
            height: 30px;
            padding: 0px 5px;
            background-color: transparent;
            border: 2px solid transparent;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 500;
            transition-duration: 0.2s;
        }

        .courseLessonEditorTitleInput:hover,
        .courseLessonEditorTitleInput:focus
        {
            /* border: 2px solid #0fa0da; */
            /* box-shadow: 0px 0px 6px 0px #0fa0da77; */
            box-shadow: 0px 0px 4px 0px #0fa0da55;
        }
        
        .courseLessonEditorTitleInput:focus
        {
            background-color: #FFFFFF;
        }

        .courseLessonEditorToolbar
        {
            width: 50%;
            height: 100%;
        }

        .courseLessonEditorButton
        {
            display: flex;
            align-items: center;
            height: 30px;
            padding: 5px 10px;
            border-radius: 5px;
            background-color: #FFFFFF;
            color: #333333;
            line-height: 20px;
            font-weight: 500;
            box-shadow: 0px 0px 1px 0px #77777755;
            transition-duration: 0.1s;
        }

        .courseLessonEditorButton i
        {
            color: #0fa0da;
        }

        .courseLessonEditorButton:hover
        {
            cursor: pointer;
            color: #0fa0da;
            box-shadow: 0px 0px 4px 0px #0fa0da55;
        }

        .emptyCourseLessonEditor
        {
            width: 100%;
            height: calc(100% - 40px);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            text-wrap: pretty;
            font-weight: 500;
        }

        .emptyCourseLessonEditor span
        {
            max-width: 50%;
        }

        .emptyAddNewLesson
        {
            color: #0fa0da;
            font-weight: 600;
        }

        .emptyAddNewLesson:hover
        {
            cursor: pointer;
            color: #3fb0FF;
        }

        .courseLessonEditorContent
        {
            margin: auto;
            width: 50%;
            height: fit-content;
            min-width: 440px;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            overflow: hidden;
        }

        .sectionCard,
        .courseCard
        {
            width: 100%;
            height: fit-content;
            background-color: #FFFFFF;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0px 0px 5px 0px #55555555
        }

        .sectionCardToolbar
        {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 40px;
            width: 100%;
            background-color: #DDDDDD;
        }

        .sectionCardToolbarButton
        {
            width: 30px;
            height: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 5px;
        }

        .sectionCardToolbarButton:hover
        {
            cursor: pointer;
            background-color: #FFFFFF99;
            color: #0fa0da;
        }

        .sectionCardNoContent,
        .sectionCardMinContent
        {
            width: 100%;
            height: 40px;
            line-height: 40px;
            display: flex; 
            justify-content: center;
            align-items: center;
            text-wrap: pretty;
        }

        .sectionCardMinContent
        {
            justify-content: start;
            font-weight: 500;
        }

        .sectionCardFooter
        {
            width: 100%;
            height: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .sectionCardSelect,
        .sectionCardInput,
        .sectionCardTextarea
        {
            padding: 4px 8px;
            background-color: #EEEEEE;
            border-radius: 5px;
            border: none;
            border-left: 2px solid #EEEEEE;
            transition-duration: 0.2s;
        }

        .sectionCardSelect:focus,
        .sectionCardInput:focus,
        .sectionCardTextarea:focus
        {
            background-color: #EEEEFF;
            border-radius: 0px 5px 5px 0px;
            border-left: 2px solid #0fa0da;
        }

        .sectionCardInput,
        .sectionCardTextarea
        {
            width: 100%;
        }

        .sectionCardOptionGroup
        {
            display: flex;
            background-color: #EEEEEE;
            border-radius: 5px;
            min-width: fit-content;
            padding: 5px;
            gap: 5px;
        }

        .sectionCardOption
        {
            padding: 3px 5px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 5px;
        }

        .sectionCardOption:hover
        {
            cursor: pointer;
            background-color: #FFFFFF77;
        }

        .sectionCardOption.activeOption
        {
            background-color: #FFFFFF;
        }

        .sectionCardLabel
        {
            font-weight: 500;
            color: #444444;
        }

        .buttonFakeBackground
        {
            background-color: #DDDDDD;
            border-radius: 5px;
        }

        .questionFragmentContent
        {
            background-color: #EEEEEE;
            padding: 5px;
            border-radius: 5px;
            word-wrap: break-word;
            white-space: normal;
        }
        
        .fragment
        {
            border-radius: 5px;
            height: 30px;
            line-height: 35px;
            padding: 5px;
            transition-duration: 0.2s;
            background-color: transparent;
            border: none;
            overflow: hidden;
            display: inline;
            white-space: pre-wrap;
            position: relative;
        }

        .fragment:hover,
        .fragment:focus
        {
            box-shadow: 0px 0px 4px 0px #0fa0da55;
        }

        .fragment:focus
        {
            background-color: #FFFFFF;
        }

        .fragment:empty:before 
        {
            content: "Insert Text...";
            color: #aaa;
            pointer-events: none;
        }

        .interactiveFragment
        {
            padding: 0px;
            box-shadow: 0px 0px 4px 0px #0fa0da55;
            background-color: #FFFFFF;
            display: inline-flex;
        }

        .interactiveFragmentNumber
        {
            width: 30px;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 500;
            margin-right: 0.5rem;
            background-color: #EEEEFF;
        }

        .interactiveFragmentText
        {
            height: 30px;
            line-height: 30px;
        }

        .deleteFragment
        {
            position: fixed;
            background-color: #FFAAAA;
            width: 20px;
            height: 20px;
            z-index: 10;
            display: none;
            align-items: center;
            justify-content: center;
            color: #000000;
            border-radius: 50%;
            line-height: 20px;
            display: flex;
        }
        
        .dropify-wrapper
        {
            height: 100%;
            border-radius: 5px;
        }

        .sectionCardImageContainer 
        {
            height: calc(100% - 4px);
            border: 2px solid #EEEEEE;
            border-radius: 5px;
            position: relative;
        }

        .sectionCardImageContainer .sectionCardImageDisplay
        {
            width: 100%;
            height: 100%;
        }

        .sectionCardImageContainer img 
        {
            width: 100%;
            height: 100%;
            border-radius: 5px;
            overflow: hidden;
        }

        .sectionCardImageContainer .editImage 
        {
            width: 25px;
            height: 25px;
            border-radius: 5px 0% 5px 0%;
            background-color: var(--primaryColour);
            color: #ffffff;
            position: absolute;
            bottom: 0px;
            right: 0px;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .sectionCardImageContainer .editImage:hover 
        {
            cursor: pointer;
        }

        .sectionCardImageContainer .submitImage 
        {
            width: 25px;
            height: 25px;
            border-radius: 0% 5px 0% 5px;
            background-color: #44aa44;
            color: #ffffff;
            position: absolute;
            bottom: 0px;
            left: 0px;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            border: none;
        }

        .sectionCardImageContainer .submitImage:hover 
        {
            cursor: pointer;
        }

        .sectionDividerContainer
        {
            width: 100%;
            height: 22px;
            position: relative;
        }

        .sectionDividerLine
        {
            width: calc(100% - 10px);
            height: 0px;
            position: absolute;
            top: 10px;
            left: 5px;
            z-index: 1;
            border-top: 1px solid #777777;
        }

        .sectionDividerIcon
        {
            display: none;
            width: 22px;
            height: 22px;
            line-height: 22px;
            background-color: #edf1f5;
            color: #0fa0da;
            padding-right: 5px;
            position: absolute;
            justify-content: center;
            align-items: center;
            left: 5px;
            z-index: 2;
        }

        .sectionDividerText
        {
            display: none;
            height: 22px;
            line-height: 22px;
            background-color: #edf1f5;
            border-radius: 5px;
            color: #0fa0da;
            font-weight: 500;
            padding: 0px 10px;
            position: absolute;
            left: 50%;
            translate: -50% 0%;
            z-index: 2;
        }

        .sectionDividerContainer:hover
        {
            cursor: pointer;
        }

        .sectionDividerContainer:hover .sectionDividerLine
        {
            border-top: 2px solid #0fa0da;
        }

        .sectionDividerContainer:hover .sectionDividerIcon
        {
            display: flex;
        }

        .sectionDividerContainer:hover .sectionDividerText
        {
            display: block;
        }

        .page-titles
        {
            padding: 0px 10px !important;
        }

        .sortableDragging
        {
            box-shadow: 0px 4px 8px #00000077;
        }

        .sectionCardCardList .sortableDragging,
        .questionOptionList .sortableDragging
        {
            background-color: #FFFFFF;
            border-radius: 5px;
        }

        .questionOptionList:empty
        {
            display: none;
        }

        .editCourseButton
        {
            position: absolute;
            top: 5px;
            right: 5px;
            z-index: 2;
            background-color: #EEEEFF55;
            padding: 5px;
            box-shadow: none;
        }

        .editCourseButton i
        {
            color: #000000!important;
        }

        .editCourseButton:hover,
        .editCourseButton.editing
        {
            background-color: #EEEEFFAA;
        }

        .editCourseButton:hover i,
        .editCourseButton.editing i
        {
            color: #0fa0da!important;
        }

        .editCourseEditor
        {
            margin: auto;
            width: 60%;
            min-width: 400px;
        }

        .assessmentDescription
        {
            height: fit-content;
            min-height: 100px;
            field-sizing: content;
        }
    </style>

    <footer class="footer">
        <?php include("inc/footer-text.php"); ?>
    </footer>
</div>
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
<!-- <div class="card">
    <div class="card-body">
        <h4 class="card-title section_title">Assessment Details</h4>
        <form method="post">
            <hr class="mt-2 mb-0">
            <div class="row py-2">
                <div class="col-4 d-flex align-items-center"><strong>Title</strong></div>
                <div class="col-8 d-flex justify-content-end">
                    <input type="text" class="form-control" name="title" value="<?= $assessment->title; ?>" placeholder="Name..." required>
                </div>
            </div>
            <hr class="my-0">
            <div class="row py-2">
                <div class="col-4 d-flex align-items-center"><strong>Description</strong></div>
                <div class="col-8 d-flex justify-content-end">
                    <textarea rows="4" class="form-control" name="description" placeholder="Description..."><?= $assessment->description; ?></textarea>
                </div>
            </div>
            <hr class="my-0">
            <div class="row py-2">
                <div class="col-4 d-flex align-items-center"><strong>Banner Image</strong></div>
                <div class="col-8 d-flex justify-content-end">
                    <div class="profilePicture w-100" id="displayPFP">
                        <?php
                            $code = $assessment->bannerPath ? generateFilePointer($assessment->bannerPath) : generateFilePointer("/ia_banners/magn8_background.png");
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
                <div class="col-4 d-flex align-items-center"><strong>Courses</strong></div>
                <div class="col-8 d-flex justify-content-end"><?= $courseCount; ?></div>
            </div>
            <hr class="my-0">
            <div class="row py-2">
                <div class="col-4 d-flex align-items-center"><strong>Created By</strong></div>
                <div class="col-8 d-flex justify-content-end"><?= $createdBy; ?></div>
            </div>
            <hr class="my-0">
            <div class="row py-2">
                <div class="col-4 d-flex align-items-center"><strong>Created At</strong></div>
                <div class="col-8 d-flex justify-content-end"><?= date("jS M Y", $assessment->createdAt); ?></div>
            </div>
            <hr class="my-0">
            <div class="row py-2">
                <div class="col-4 d-flex align-items-center"><strong>Update</strong></div>
                <div class="col-8 d-flex justify-content-end">
                    <button type="submit" class="btn btn-block btn-info" name="updateDetails" value="updateDetails">Update Assessment</button>
                </div>
            </div>
            <hr class="my-0">
        </form>
    </div>
</div> -->