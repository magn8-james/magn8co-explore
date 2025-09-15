<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$courseID = isset($_GET['cid']) ? $_GET['cid'] : 0;
$course = $scdb->get_row("SELECT * FROM courses WHERE ID = '" . $courseID . "';");

$ratingQuestions = $scdb->get_results("SELECT * FROM course_ilp WHERE courseID = '" . $courseID . "' AND questionType = 'rating' AND active = 1;");
$startQuestions = $scdb->get_results("SELECT * FROM course_ilp WHERE courseID = '" . $courseID . "' AND questionType = 'start' AND active = 1;");
$middleQuestions = $scdb->get_results("SELECT * FROM course_ilp WHERE courseID = '" . $courseID . "' AND questionType = 'middle' AND active = 1;");
$endQuestions = $scdb->get_results("SELECT * FROM course_ilp WHERE courseID = '" . $courseID . "' AND questionType = 'end' AND active = 1;");

$ratingHeaders = $scdb->get_results("SELECT * FROM course_ilp_headers WHERE courseID = '" . $courseID . "' AND type = 'rating' AND active = 1;");
$startHeaders = $scdb->get_results("SELECT * FROM course_ilp_headers WHERE courseID = '" . $courseID . "' AND type = 'start' AND active = 1;");
$middleHeaders = $scdb->get_results("SELECT * FROM course_ilp_headers WHERE courseID = '" . $courseID . "' AND type = 'middle' AND active = 1;");
$endHeaders = $scdb->get_results("SELECT * FROM course_ilp_headers WHERE courseID = '" . $courseID . "' AND type = 'end' AND active = 1;");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateILP'] == 'updateILP')
{
    $newRatingHeaders = isset($_POST['ratingHeaders']) ? $_POST['ratingHeaders'] : [];
    $newStartHeaders = isset($_POST['startHeaders']) ? $_POST['startHeaders'] : [];
    $newMiddleHeaders = isset($_POST['middleHeaders']) ? $_POST['middleHeaders'] : [];
    $newEndHeaders = isset($_POST['endHeaders']) ? $_POST['endHeaders'] : [];

    $newKnowledge = isset($_POST['knowledge']) ? $_POST['knowledge'] : "";
    $newSkills = isset($_POST['skills']) ? $_POST['skills'] : "";
    $newBehaviours = isset($_POST['behaviours']) ? $_POST['behaviours'] : "";

    $updated = $scdb->query("UPDATE courses SET 
                            knowledge = '" . addslashes($newKnowledge) . "',
                            skills = '" . addslashes($newSkills) . "',
                            behaviours = '" . addslashes($newBehaviours) . "'
                            WHERE ID = '" . $courseID . "'
                            ");
    
    $newRatingHeadersID = isset($_POST['ratingHeadersID']) ? $_POST['ratingHeadersID'] : [];
    $newStartHeadersID = isset($_POST['startHeadersID']) ? $_POST['startHeadersID'] : [];
    $newMiddleHeadersID = isset($_POST['middleHeadersID']) ? $_POST['middleHeadersID'] : [];
    $newEndHeadersID = isset($_POST['endHeadersID']) ? $_POST['endHeadersID'] : [];

    $ratings = isset($_POST['ratings']) ? $_POST['ratings'] : [];
    $ratingsHeaders = isset($_POST['ratingsChildOf']) ? $_POST['ratingsChildOf'] : [];
    $ratingsID = isset($_POST['ratingsID']) ? $_POST['ratingsID'] : [];
    $starts = isset($_POST['starts']) ? $_POST['starts'] : [];
    $startsHeaders = isset($_POST['startsChildOf']) ? $_POST['startsChildOf'] : [];
    $startsID = isset($_POST['startsID']) ? $_POST['startsID'] : [];
    $middles = isset($_POST['middles']) ? $_POST['middles'] : [];
    $middlesHeaders = isset($_POST['middlesChildOf']) ? $_POST['middlesChildOf'] : [];
    $middlesID = isset($_POST['middlesID']) ? $_POST['middlesID'] : [];
    $ends = isset($_POST['ends']) ? $_POST['ends'] : [];
    $endsHeaders = isset($_POST['endsChildOf']) ? $_POST['endsChildOf'] : [];
    $endsID = isset($_POST['endsID']) ? $_POST['endsID'] : [];

    $headerPairs = [];

    foreach ($ratingHeaders as $key => $header)
    {
        $position = array_search($header->ID, $newRatingHeadersID);
        if ($position !== false)
        {
            $updated = $scdb->query("UPDATE course_ilp_headers SET title = '" . addslashes($newRatingHeaders[$position]) . "' WHERE ID = '" . $header->ID . "';");
            $headerPairs[$header->ID] = $header->ID;
        }
        else
        {
            $updated = $scdb->query("UPDATE course_ilp_headers SET active = 0 WHERE ID = '" . $header->ID . "';");
        }
        unset($newRatingHeaders[$position]);
        unset($newRatingHeadersID[$position]);
    }

    foreach ($startHeaders as $key => $header)
    {
        $position = array_search($header->ID, $newStartHeadersID);
        if ($position !== false)
        {
            $updated = $scdb->query("UPDATE course_ilp_headers SET title = '" . addslashes($newStartHeaders[$position]) . "' WHERE ID = '" . $header->ID . "';");
            $headerPairs[$header->ID] = $header->ID;
        }
        else
        {
            $updated = $scdb->query("UPDATE course_ilp_headers SET active = 0 WHERE ID = '" . $header->ID . "';");
        }
        unset($newStartHeaders[$position]);
        unset($newStartHeadersID[$position]);
    }
    
    foreach ($middleHeaders as $key => $header)
    {
        $position = array_search($header->ID, $newMiddleHeadersID);
        if ($position !== false)
        {
            $updated = $scdb->query("UPDATE course_ilp_headers SET title = '" . addslashes($newMiddleHeaders[$position]) . "' WHERE ID = '" . $header->ID . "';");
            $headerPairs[$header->ID] = $header->ID;
        }
        else
        {
            $updated = $scdb->query("UPDATE course_ilp SET active = 0 WHERE ID = '" . $header->ID . "';");
        }
        unset($newMiddleHeaders[$position]);
        unset($newMiddleHeadersID[$position]);
    }
    
    foreach ($endHeaders as $key => $header)
    {
        $position = array_search($header->ID, $newEndHeadersID);
        if ($position !== false)
        {
            $updated = $scdb->query("UPDATE course_ilp_headers SET title = '" . addslashes($newEndHeaders[$position]) . "' WHERE ID = '" . $header->ID . "';");
            $headerPairs[$header->ID] = $header->ID;
        }
        else
        {
            $updated = $scdb->query("UPDATE course_ilp SET active = 0 WHERE ID = '" . $header->ID . "';");
        }
        unset($newEndHeaders[$position]);
        unset($newEndHeadersID[$position]);
    }

    foreach ($newRatingHeaders as $key => $header)
    {
        $inserted = $scdb->insert("course_ilp_headers",
        [
            "title" => addslashes($header),
            "courseID" => $courseID,
            "type" => "rating"
        ]);
        $headerPairs[$newRatingHeadersID[$key]] = $scdb->getInsert_Id();
    }
    
    foreach ($newStartHeaders as $key => $header)
    {
        $inserted = $scdb->insert("course_ilp_headers",
        [
            "title" => addslashes($header),
            "courseID" => $courseID,
            "type" => "start"
        ]);
        $headerPairs[$newStartHeadersID[$key]] = $scdb->getInsert_Id();
    }
    
    foreach ($newMiddleHeaders as $key => $header)
    {
        $inserted = $scdb->insert("course_ilp_headers",
        [
            "title" => addslashes($header),
            "courseID" => $courseID,
            "type" => "middle"
        ]);
        $headerPairs[$newMiddleHeadersID[$key]] = $scdb->getInsert_Id();
    }
    
    foreach ($newEndHeaders as $key => $header)
    {
        $inserted = $scdb->insert("course_ilp_headers",
        [
            "title" => addslashes($header),
            "courseID" => $courseID,
            "type" => "end"
        ]);
        $headerPairs[$newEndHeadersID[$key]] = $scdb->getInsert_Id();
    }

    //QUESTIONS

    foreach ($ratingQuestions as $key => $question)
    {
        $position = array_search($question->ID, $ratingsID);
        if ($position !== false)
        {
            $updated = $scdb->query("UPDATE course_ilp SET title = '" . addslashes($ratings[$position]) . "' WHERE ID = '" . $question->ID . "';");
        }
        else
        {
            $updated = $scdb->query("UPDATE course_ilp SET active = 0 WHERE ID = '" . $question->ID . "';");
        }
        unset($ratings[$position]);
        unset($ratingsHeaders[$position]);
        unset($ratingsID[$position]);
    }

    foreach ($startQuestions as $key => $question)
    {
        $position = array_search($question->ID, $startsID);
        if ($position !== false)
        {
            $updated = $scdb->query("UPDATE course_ilp SET title = '" . addslashes($starts[$position]) . "' WHERE ID = '" . $question->ID . "';");
        }
        else
        {
            $updated = $scdb->query("UPDATE course_ilp SET active = 0 WHERE ID = '" . $question->ID . "';");
        }
        unset($starts[$position]);
        unset($startsHeaders[$position]);
        unset($startsID[$position]);
    }

    foreach ($middleQuestions as $key => $question)
    {
        $position = array_search($question->ID, $middlesID);
        if ($position !== false)
        {
            $updated = $scdb->query("UPDATE course_ilp SET title = '" . addslashes($middles[$position]) . "' WHERE ID = '" . $question->ID . "';");
        }
        else
        {
            $updated = $scdb->query("UPDATE course_ilp SET active = 0 WHERE ID = '" . $question->ID . "';");
        }
        unset($middles[$position]);
        unset($middlesHeaders[$position]);
        unset($middlesID[$position]);
    }

    foreach ($endQuestions as $key => $question)
    {
        $position = array_search($question->ID, $endsID);
        if ($position !== false)
        {
            $updated = $scdb->query("UPDATE course_ilp SET title = '" . addslashes($ends[$position]) . "' WHERE ID = '" . $question->ID . "';");
        }
        else
        {
            $updated = $scdb->query("UPDATE course_ilp SET active = 0 WHERE ID = '" . $question->ID . "';");
        }
        unset($ends[$position]);
        unset($endsHeaders[$position]);
        unset($endsID[$position]);
    }

    foreach ($ratings as $key => $newQuestion)
    {
        $inserted = $scdb->insert("course_ilp",
        [
            "title" => addslashes($newQuestion),
            "courseID" => $courseID,
            "questionType" => "rating",
            "headerID" => $headerPairs[$ratingsHeaders[$key]]
        ]);
    }
    
    foreach ($starts as $key => $newQuestion)
    {
        $inserted = $scdb->insert("course_ilp",
        [
            "title" => addslashes($newQuestion),
            "courseID" => $courseID,
            "questionType" => "start",
            "headerID" => $headerPairs[$startsHeaders[$key]]
        ]);
    }
    
    foreach ($middles as $key => $newQuestion)
    {
        $inserted = $scdb->insert("course_ilp",
        [
            "title" => addslashes($newQuestion),
            "courseID" => $courseID,
            "questionType" => "middle",
            "headerID" => $headerPairs[$middlesHeaders[$key]]
        ]);
    }
    
    foreach ($ends as $key => $newQuestion)
    {
        $inserted = $scdb->insert("course_ilp",
        [
            "title" => addslashes($newQuestion),
            "courseID" => $courseID,
            "questionType" => "end",
            "headerID" => $headerPairs[$endsHeaders[$key]]
        ]);
    }
    header("Location: course-progress-form.php?cid=" . $courseID);
}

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
            <p class="loader__label">Edit Course</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
            get_topbar();
            get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <form class="form-horizontal" method="post">
                    <div class="row page-titles">
                        <div class="col-md-5 align-self-center">
                            <h2 class="text-themecolor w600">Progress Form</h2>
                        </div>
                        <!--- BREADCUMBS --->
                        <div class="col-md-7 align-self-center text-right">
                            <div class="d-flex justify-content-end align-items-center">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item"><a href="view-course.php?tcid=<?php echo $courseID; ?>">View Course</a></li>
                                    <li class="breadcrumb-item active">Progress Form</li>
                                </ol>
                                <button type="submit" name="updateILP" value="updateILP" class="btn btn-md btn-success ml-2">Save Changes</button>
                            </div>
                        </div>
                    </div>

                <!--- PAGE CONTENT --->
                    <div class="row">
                        <div class="col-12 row">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Knowledge</h4>
                                        <p class="mb-2">Please add expected planned knowledge development.</p>
                                        <textarea name="knowledge" rows="3" class="form-control mt-2" placeholder="Planned knowledge development..."><?php echo stripslashes($course->knowledge); ?></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Skills</h4>
                                        <p class="mb-2">Please add expected planned skills development.</p>
                                        <textarea name="skills" rows="3" class="form-control mt-2" placeholder="Planned skills development..."><?php echo stripslashes($course->skills); ?></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Behaviours</h4>
                                        <p class="mb-2">Please add expected planned behaviours development.</p>
                                        <textarea name="behaviours" rows="3" class="form-control mt-2" placeholder="Planned behaviours development..."><?php echo stripslashes($course->behaviours); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Start of course Questions</h4>
                                    <p class="mb-2">These questions will be asked at the start of the course and will receive free text answers.</p>
                                    <div id="startQuestions">
                                        <?php
                                            foreach ($startHeaders as $header)
                                            {
                                        ?>
                                                <hr class="my-0">
                                                <div class="row pt-2 align-items-center">
                                                    <div class="col-7">
                                                        <input type="text" name="startHeaders[]" class="form-control" placeholder="Header Title..." value="<?php echo stripslashes($header->title); ?>">
                                                        <input type="text" name="startHeadersID[]" class="form-control" value="<?php echo $header->ID; ?>" hidden>
                                                    </div>
                                                    <div class="col-5 text-right">
                                                        <button type="button" class="btn btn-md btn-info addStartQuestion mr-2">Add Question</button>
                                                        <button type="button" class="btn btn-md btn-danger delHeader">Remove Header</button>
                                                    </div>
                                                </div>
                                                <div class="questions mb-2 pl-3" style="border-left: 1px solid #CCCCCC;">
                                        <?php
                                                    foreach ($startQuestions as $question)
                                                    {
                                                        if ($question->headerID == $header->ID)
                                                        {
                                        ?>
                                                            <div class="row mt-2 align-items-center">
                                                                <div class="col-8">
                                                                    <input type="text" name="starts[]" class="form-control" placeholder="Question Title..." value="<?php echo stripslashes($question->title); ?>">
                                                                    <input type="text" name="startsChildOf[]" value="<?php echo $question->headerID ?>" class="hidden" hidden>
                                                                    <input type="text" name="startsID[]" value="<?php echo $question->ID ?>" class="hidden" hidden>
                                                                </div>
                                                                <div class="col-4 text-right">
                                                                    <button type="button" class="btn btn-md btn-danger delQuestion">Remove Question</button>
                                                                </div>
                                                            </div>
                                        <?php
                                                        }
                                                    }
                                        ?>
                                                </div>
                                        <?php
                                            }
                                        ?>
                                    </div>
                                    <hr class="my-0">
                                    <button type="button" class="btn btn-md btn-info mt-2" id="addStartHeader">Add Header</button>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Middle of course Questions</h4>
                                    <p class="mb-2">These questions will be asked in the middle of the course and will receive free text answers.</p>
                                    <div id="middleQuestions">
                                        <?php
                                            foreach ($middleHeaders as $header)
                                            {
                                        ?>
                                                <hr class="my-0">
                                                <div class="row pt-2 align-items-center">
                                                    <div class="col-7">
                                                        <input type="text" name="middleHeaders[]" class="form-control" placeholder="Header Title..." value="<?php echo stripslashes($header->title); ?>">
                                                        <input type="text" name="middleHeadersID[]" class="form-control" value="<?php echo $header->ID; ?>" hidden>
                                                    </div>
                                                    <div class="col-5 text-right">
                                                        <button type="button" class="btn btn-md btn-info addMiddleQuestion mr-2">Add Question</button>
                                                        <button type="button" class="btn btn-md btn-danger delHeader">Remove Header</button>
                                                    </div>
                                                </div>
                                                <div class="questions mb-2 pl-3" style="border-left: 1px solid #CCCCCC;">
                                        <?php
                                                    foreach ($middleQuestions as $question)
                                                    {
                                                        if ($question->headerID == $header->ID)
                                                        {
                                        ?>
                                                            <div class="row mt-2 align-items-center">
                                                                <div class="col-8">
                                                                    <input type="text" name="middles[]" class="form-control" placeholder="Question Title..." value="<?php echo stripslashes($question->title); ?>">
                                                                    <input type="text" name="middlesChildOf[]" value="<?php echo $question->headerID ?>" class="hidden" hidden>
                                                                    <input type="text" name="middlesID[]" value="<?php echo $question->ID ?>" class="hidden" hidden>
                                                                </div>
                                                                <div class="col-4 text-right">
                                                                    <button type="button" class="btn btn-md btn-danger delQuestion">Remove Question</button>
                                                                </div>
                                                            </div>
                                        <?php
                                                        }
                                                    }
                                        ?>
                                                </div>
                                        <?php
                                            }
                                        ?>
                                    </div>
                                    <hr class="my-0">
                                    <button type="button" class="btn btn-md btn-info mt-2" id="addMiddleHeader">Add Header</button>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">End of course Questions</h4>
                                    <p class="mb-2">These questions will be asked at the end of the course and will receive free text answers.</p>
                                    <div id="endQuestions">
                                        <?php
                                            foreach ($endHeaders as $header)
                                            {
                                        ?>
                                                <hr class="my-0">
                                                <div class="row pt-2 align-items-center">
                                                    <div class="col-7">
                                                        <input type="text" name="endHeaders[]" class="form-control" placeholder="Header Title..." value="<?php echo stripslashes($header->title); ?>">
                                                        <input type="text" name="endHeadersID[]" class="form-control" value="<?php echo $header->ID; ?>" hidden>
                                                    </div>
                                                    <div class="col-5 text-right">
                                                        <button type="button" class="btn btn-md btn-info addEndQuestion mr-2">Add Question</button>
                                                        <button type="button" class="btn btn-md btn-danger delHeader">Remove Header</button>
                                                    </div>
                                                </div>
                                                <div class="questions mb-2 pl-3" style="border-left: 1px solid #CCCCCC;">
                                        <?php
                                                    foreach ($endQuestions as $question)
                                                    {
                                                        if ($question->headerID == $header->ID)
                                                        {
                                        ?>
                                                            <div class="row mt-2 align-items-center">
                                                                <div class="col-8">
                                                                    <input type="text" name="ends[]" class="form-control" placeholder="Question Title..." value="<?php echo stripslashes($question->title); ?>">
                                                                    <input type="text" name="endsChildOf[]" value="<?php echo $question->headerID ?>" class="hidden" hidden>
                                                                    <input type="text" name="endsID[]" value="<?php echo $question->ID ?>" class="hidden" hidden>
                                                                </div>
                                                                <div class="col-4 text-right">
                                                                    <button type="button" class="btn btn-md btn-danger delQuestion">Remove Question</button>
                                                                </div>
                                                            </div>
                                        <?php
                                                        }
                                                    }
                                        ?>
                                                </div>
                                        <?php
                                            }
                                        ?>
                                    </div>
                                    <hr class="my-0">
                                    <button type="button" class="btn btn-md btn-info mt-2" id="addEndHeader">Add Header</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Course Rating Questions</h4>
                                    <p class="mb-2">These questions will be asked at every stage of the ILP and will be scored between 1 and 10.</p>
                                    <div id="ratingQuestions">
                                        <?php
                                            foreach ($ratingHeaders as $header)
                                            {
                                        ?>
                                                <hr class="my-0">
                                                <div class="row pt-2 align-items-center">
                                                    <div class="col-7">
                                                        <input type="text" name="ratingHeaders[]" class="form-control" placeholder="Header Title..." value="<?php echo stripslashes($header->title); ?>">
                                                        <input type="text" name="ratingHeadersID[]" class="form-control" value="<?php echo $header->ID; ?>" hidden>
                                                    </div>
                                                    <div class="col-5 text-right">
                                                        <button type="button" class="btn btn-md btn-info addRatingQuestion mr-2">Add Question</button>
                                                        <button type="button" class="btn btn-md btn-danger delHeader">Remove Header</button>
                                                    </div>
                                                </div>
                                                <div class="questions mb-2 pl-3" style="border-left: 1px solid #CCCCCC;">
                                        <?php
                                                    foreach ($ratingQuestions as $question)
                                                    {
                                                        if ($question->headerID == $header->ID)
                                                        {
                                        ?>
                                                            <div class="row mt-2 align-items-center">
                                                                <div class="col-8">
                                                                    <input type="text" name="ratings[]" class="form-control" placeholder="Question Title..." value="<?php echo stripslashes($question->title); ?>">
                                                                    <input type="text" name="ratingsChildOf[]" value="<?php echo $question->headerID ?>" class="hidden" hidden>
                                                                    <input type="text" name="ratingsID[]" value="<?php echo $question->ID ?>" class="hidden" hidden>
                                                                </div>
                                                                <div class="col-4 text-right">
                                                                    <button type="button" class="btn btn-md btn-danger delQuestion">Remove Question</button>
                                                                </div>
                                                            </div>
                                        <?php
                                                        }
                                                    }
                                        ?>
                                                </div>
                                        <?php
                                            }
                                        ?>
                                    </div>
                                    <hr class="my-0">
                                    <button type="button" class="btn btn-md btn-info mt-2" id="addRatingHeader">Add Header</button>
                                </div>
                            </div>
                        </div>
                        <script>
                            $("body").on("click", "#addRatingHeader", function ()
                            {
                                let characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
                                let newID = "";
                                for (let i = 0; i < 15; i++) 
                                {
                                    newID += characters.charAt(Math.floor(Math.random() * characters.length));
                                }
                                $(this).prev().prev().append(`
                                    <hr class="my-0">
                                    <div class="row pt-2 align-items-center">
                                        <div class="col-7">
                                            <input type="text" name="ratingHeaders[]" class="form-control" placeholder="Header Title...">
                                            <input type="text" name="ratingHeadersID[]" class="form-control" value="${newID}" hidden>
                                        </div>
                                        <div class="col-5 text-right">
                                            <button type="button" class="btn btn-md btn-info addRatingQuestion mr-2">Add Question</button>
                                            <button type="button" class="btn btn-md btn-danger delHeader">Remove Header</button>
                                        </div>
                                    </div>
                                    <div class="questions mb-2 pl-3" style="border-left: 1px solid #CCCCCC;">
                                    </div>
                                `);
                            });

                            $("body").on("click", "#addStartHeader", function ()
                            {
                                let characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
                                let newID = "";
                                for (let i = 0; i < 15; i++) 
                                {
                                    newID += characters.charAt(Math.floor(Math.random() * characters.length));
                                }
                                $(this).prev().prev().append(`
                                    <hr class="my-0">
                                    <div class="row pt-2 align-items-center">
                                        <div class="col-7">
                                            <input type="text" name="startHeaders[]" class="form-control" placeholder="Header Title...">
                                            <input type="text" name="startHeadersID[]" class="form-control" value="${newID}" hidden>
                                        </div>
                                        <div class="col-5 text-right">
                                            <button type="button" class="btn btn-md btn-info addStartQuestion mr-2">Add Question</button>
                                            <button type="button" class="btn btn-md btn-danger delHeader">Remove Header</button>
                                        </div>
                                    </div>
                                    <div class="questions mb-2 pl-3" style="border-left: 1px solid #CCCCCC;">
                                    </div>
                                `);
                            });
                            
                            $("body").on("click", "#addMiddleHeader", function ()
                            {
                                let characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
                                let newID = "";
                                for (let i = 0; i < 15; i++) 
                                {
                                    newID += characters.charAt(Math.floor(Math.random() * characters.length));
                                }
                                $(this).prev().prev().append(`
                                    <hr class="my-0">
                                    <div class="row pt-2 align-items-center">
                                        <div class="col-7">
                                            <input type="text" name="middleHeaders[]" class="form-control" placeholder="Header Title...">
                                            <input type="text" name="middleHeadersID[]" class="form-control" value="${newID}" hidden>
                                        </div>
                                        <div class="col-5 text-right">
                                            <button type="button" class="btn btn-md btn-info addMiddleQuestion mr-2">Add Question</button>
                                            <button type="button" class="btn btn-md btn-danger delHeader">Remove Header</button>
                                        </div>
                                    </div>
                                    <div class="questions mb-2 pl-3" style="border-left: 1px solid #CCCCCC;">
                                    </div>
                                `);
                            });
                            
                            $("body").on("click", "#addEndHeader", function ()
                            {
                                let characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
                                let newID = "";
                                for (let i = 0; i < 15; i++) 
                                {
                                    newID += characters.charAt(Math.floor(Math.random() * characters.length));
                                }
                                $(this).prev().prev().append(`
                                    <hr class="my-0">
                                    <div class="row pt-2 align-items-center">
                                        <div class="col-7">
                                            <input type="text" name="endHeaders[]" class="form-control" placeholder="Header Title...">
                                            <input type="text" name="endHeadersID[]" class="form-control" value="${newID}" hidden>
                                        </div>
                                        <div class="col-5 text-right">
                                            <button type="button" class="btn btn-md btn-info addEndQuestion mr-2">Add Question</button>
                                            <button type="button" class="btn btn-md btn-danger delHeader">Remove Header</button>
                                        </div>
                                    </div>
                                    <div class="questions mb-2 pl-3" style="border-left: 1px solid #CCCCCC;">
                                    </div>
                                `);
                            });

                            $("body").on("click", ".delHeader", function ()
                            {
                                $(this).parent().parent().prev().remove();
                                $(this).parent().parent().next().remove();
                                $(this).parent().parent().remove();
                            });

                            $("body").on("click", ".addRatingQuestion", function ()
                            {
                                let headerID = $(this).parent().prev().children().last().val();
                                $(this).parent().parent().next().append(`
                                    <div class="row mt-2 align-items-center">
                                        <div class="col-8">
                                            <input type="text" name="ratings[]" class="form-control" placeholder="Question Title...">
                                            <input type="text" name="ratingsChildOf[]" value="${headerID}" class="hidden" hidden>
                                            <input type="text" name="ratingsID[]" value="New" class="hidden" hidden>
                                        </div>
                                        <div class="col-4 text-right">
                                            <button type="button" class="btn btn-md btn-danger delQuestion">Remove Question</button>
                                        </div>
                                    </div>
                                `);
                            });
                            
                            $("body").on("click", ".addStartQuestion", function ()
                            {
                                let headerID = $(this).parent().prev().children().last().val();
                                $(this).parent().parent().next().append(`
                                    <div class="row mt-2 align-items-center">
                                        <div class="col-8">
                                            <input type="text" name="starts[]" class="form-control" placeholder="Question Title...">
                                            <input type="text" name="startsChildOf[]" value="${headerID}" class="hidden" hidden>
                                            <input type="text" name="startsID[]" value="New" class="hidden" hidden>
                                        </div>
                                        <div class="col-4 text-right">
                                            <button type="button" class="btn btn-md btn-danger delQuestion">Remove Question</button>
                                        </div>
                                    </div>
                                `);
                            });

                            $("body").on("click", ".addMiddleQuestion", function ()
                            {
                                let headerID = $(this).parent().prev().children().last().val();
                                $(this).parent().parent().next().append(`
                                    <div class="row mt-2 align-items-center">
                                        <div class="col-8">
                                            <input type="text" name="middles[]" class="form-control" placeholder="Question Title...">
                                            <input type="text" name="middlesChildOf[]" value="${headerID}" class="hidden" hidden>
                                            <input type="text" name="middlesID[]" value="New" class="hidden" hidden>
                                        </div>
                                        <div class="col-4 text-right">
                                            <button type="button" class="btn btn-md btn-danger delQuestion">Remove Question</button>
                                        </div>
                                    </div>
                                `);
                            });
                            
                            $("body").on("click", ".addEndQuestion", function ()
                            {
                                let headerID = $(this).parent().prev().children().last().val();
                                $(this).parent().parent().next().append(`
                                    <div class="row mt-2 align-items-center">
                                        <div class="col-8">
                                            <input type="text" name="ends[]" class="form-control" placeholder="Question Title...">
                                            <input type="text" name="endsChildOf[]" value="${headerID}" class="hidden" hidden>
                                            <input type="text" name="endsID[]" value="New" class="hidden" hidden>
                                        </div>
                                        <div class="col-4 text-right">
                                            <button type="button" class="btn btn-md btn-danger delQuestion">Remove Question</button>
                                        </div>
                                    </div>
                                `);
                            });

                            $("body").on("click", ".delQuestion", function ()
                            {
                                $(this).parent().parent().remove();
                            });
                        </script>
                    </div>
                </form>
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