<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$reviewTypes = $scdb->get_results("SELECT * FROM eps_course_reviews WHERE courseID = '" . $course->ID . "' AND type = '1';");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['completeTask'])
{
    $taskID = addslashes($_POST['completeTask']);
    $updated = $scdb->query("UPDATE learner_review_tasks SET status = '1' WHERE ID = '" . $taskID . "';");
}

?>

<div class="row mb-2">
    <div class="col-12">
        <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
            <?php 
                foreach($reviewTypes as $key => $reviewType)
                {
                    $active = $key == 0 ? "active" : "";
            ?>
                    <li class="nav-item"><a class="nav-link <?= $active; ?> reviewTab" data-toggle="tab" href="#review_<?= $reviewType->ID; ?>" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down"><?= $reviewType->name; ?></span></a></li>
            <?php
                }
            ?>
        </ul>
    </div>
</div>
<?php 
    foreach($reviewTypes as $key => $reviewType)
    {
        $hidden = $key != 0 ? "hidden" : "";
        $questions = $scdb->get_results("SELECT * FROM course_review_questions WHERE courseID = '" . $course->ID . "' AND review = '" . $reviewType->ID . "' AND active = '1' ORDER BY questionOrder ASC;");
        $reviews = $scdb->get_results("SELECT * FROM learner_eps_reviews WHERE courseID = '" . $course->ID . "' AND reviewType = '" . $reviewType->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "' ORDER BY ID ASC;");
?>
        <div class="tab-pane <?= $hidden; ?> reviewPane" id="review_<?= $reviewType->ID; ?>" role="tabpanel">
            <div class="row">
                <div class="col-8">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title"><?= $reviewType->name; ?> - <?= $course->courseName; ?></h4>
                            <div class="row">
                                <div class="col-6"><strong>Question</strong></div>
                                <div class="col-6 row">
                                    <?php 
                                        foreach ($reviews as $review)
                                        {
                                            if ($aul == 22)
                                            {
                                    ?>
                                                <strong><?= date("jS M Y", $review->takenAt); ?></strong>
                                    <?php
                                            }
                                            else
                                            {
                                    ?>
                                                <a href="learner-review.php?id=<?= $learnerCourse->learnerID; ?>&ccid=<?= $learnerCourse->courseID; ?>&lcid=<?= $learnerCourse->ID; ?>&type=<?= $reviewType->ID; ?>&reviewID=<?= $review->ID; ?>&cid=<?= $cid; ?>&edit=true" class="col"><strong><?= date("jS M Y", $review->takenAt); ?></strong></a>
                                    <?php
                                            }
                                        }
                                    ?>
                                </div>
                            </div>
                            <?php
                                foreach ($questions as $question) 
                                {
                            ?>
                                    <hr class="my-0">
                                    <div class="row py-2">
                                        <?php 
                                            if ($question->inputType != "Header")
                                            {
                                        ?>
                                                <div class="col-6"><?php echo $question->title; ?></div>
                                                <div class="col-6 row">
                                                    <?php
                                                        foreach ($reviews as $review)
                                                        {
                                                            if ($question->inputType == "Multiple Choice")
                                                            {
                                                                $answer = $scdb->get_var("SELECT o.name FROM learner_review_questions q LEFT JOIN eps_course_review_options o ON q.answer = o.ID WHERE q.learnerCourseID = '" . $learnerCourse->ID . "' AND q.title = '" . $question->title . "' AND q.reviewType = '" . $reviewType->ID . "' AND reviewID = '" . $review->ID . "';");
                                                            }
                                                            else
                                                            {
                                                                $answer = $scdb->get_var("SELECT answer FROM learner_review_questions WHERE learnerCourseID = '" . $learnerCourse->ID . "' AND title = '" . $question->title . "' AND reviewType = '" . $reviewType->ID . "' AND reviewID = '" . $review->ID . "';");
                                                            }
                                                    ?>
                                                            <div class="col"><?= $answer ? $answer : "No Answer"; ?></div>
                                                    <?php
                                                        }
                                                    ?>
                                                </div>
                                        <?php
                                            }
                                            else
                                            {
                                        ?>
                                                <div class="col-6"><strong><?php echo $question->title; ?></strong></div>
                                                <div class="col-6 row">

                                                </div>
                                        <?php
                                            }
                                        ?>
                                    </div>
                            <?php
                                }
                            ?>
                            <hr class="my-0">
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <?php 
                        if ($aul != 22)
                        {
                    ?>
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Take <?= $reviewType->name; ?></h4>
                                    <?php
                                        $signature = $scdb->get_var("SELECT signature FROM admin_users WHERE userID = '" . $auid . "';");
                                        if ($signature != "")
                                        {
                                    ?>
                                            <p>Click below to take a new <?= $reviewType->name; ?> for <?= $course->courseName; ?>.</p>
                                            <a href="learner-review.php?id=<?= $learnerCourse->learnerID; ?>&ccid=<?= $learnerCourse->courseID; ?>&type=<?= $reviewType->ID; ?>&cid=<?= $cid; ?>&lcid=<?= $learnerCourse->ID; ?>"><button type="button" class="btn btn-md btn-success">New Review</button></a>
                                    <?php
                                        }
                                        else
                                        {
                                    ?>
                                            <p>To take a review, you must first create a signature for your account. Click the "Signature" button in the top right to create your signature.</p>
                                    <?php
                                        }
                                    ?>
                                </div>
                            </div>
                    <?php
                        }
                    ?>
                    <div class="card">
                        <div class="card-body">
                            <h4 class="section_title"><strong>Outstanding Tasks</strong></h4>
                            <hr class="my-0 mt-2">
                            <?php 
                                $tasks = $scdb->get_results("SELECT * FROM learner_review_tasks WHERE courseID = '" . $course->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "' AND review = '" . $reviewType->ID . "' AND status = '0';");
                                foreach ($tasks as $task)
                                {
                            ?>
                                    <form class="row py-2" method="POST">
                                        <div class="col-8 d-flex align-items-center"><strong><?= $task->name; ?></strong>&nbsp;- <?= date("jS M Y", $task->deadline); ?></div>
                                        <div class="col-4 d-flex justify-content-end">
                                            <?php
                                                if ($aul != 22)
                                                {
                                            ?>
                                                    <button type="submit" class="btn btn-md btn-success" name="completeTask" value="<?= $task->ID; ?>">Complete</button>
                                            <?php
                                                }
                                            ?>
                                        </div>
                                    </form>
                                    <hr class="my-0">
                            <?php
                                }

                                if (!is_array($tasks))
                                {
                            ?>
                                    <div class="text-center py-2">There are no outstanding tasks from the <?= $reviewType->name; ?>.</div>
                                    <hr class="my-0">
                            <?php
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
?>

<script>
    $(document).on("click", ".reviewTab", function ()
    {
        let id = $(this).attr("href");
        $(".reviewPane").addClass("hidden");
        $(id).removeClass("hidden");
    });
</script>