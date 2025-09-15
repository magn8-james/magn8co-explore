<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $_GET['cid'] . "';");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['sendScan'] == "sendScan")
{
    $reviewID = isset($_POST['reviewID']) ? addslashes($_POST['reviewID']) : 0;

    $inserted = $scdb->insert("learner_eps_reviews",
    [
        "courseID" => $learnerCourse->courseID,
        "reviewType" => $reviewID,
        "learnerID" => $learnerCourse->learnerID,
        "requested" => 1,
        "requestedAt" => time()
    ]);
}

$reviewTypes = $scdb->get_results("SELECT * FROM eps_course_reviews WHERE courseID = '" . $learnerCourse->courseID . "' AND type = 2;");

$reviewRatingTotals = 
[
    "Knowledge" => [],
    "Skills" => [],
    "Behaviours" => []
];
$reviewRatingCounts = 
[
    "Knowledge" => [],
    "Skills" => [],
    "Behaviours" => []
];
$reviewDates = [];

/*
    Loop through all review types for the course
    loop through all taken reviews for each type
    loop through all questions and display answers in each review
*/

?>

<div class="row mt-2">
    <div class="col-8">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title d-flex justify-content-between">Skills Scans</h4>
                <?php 
                    foreach ($reviewTypes as $key => $reviewType)
                    {
                        $reviews = $scdb->get_results("SELECT DISTINCT r.ID, r.takenAt 
                            FROM learner_eps_reviews r
                            INNER JOIN learner_review_questions q ON r.ID = q.reviewID
                            WHERE 
                                r.courseID = '" . $learnerCourse->courseID . "' 
                                AND r.learnerID = '" . $learnerCourse->learnerID . "' 
                                AND r.reviewType = '" . $reviewType->ID . "'
                            ORDER BY r.takenAt ASC
                        ;");

                        if (!is_array($reviews))
                        {
                            unset($reviewTypes[$key]);
                            continue;
                        }

                        $questions = $scdb->get_results("SELECT *
                            FROM course_review_questions
                            WHERE 
                                review = '" . $reviewType->ID . "'
                                AND active = '1' 
                            ORDER BY questionOrder ASC
                        ;");
                ?>
                        <h4><strong><?= $reviewType->name; ?></strong></h4>
                        <div class="table-responsive">
                            <table class="table display table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Question</th>
                                        <?php 
                                            foreach ($reviews as $review)
                                            {
                                        ?>
                                                <th><strong><?= date("jS M Y", $review->takenAt); ?></strong></th>
                                        <?php
                                            }
                                        ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        foreach ($questions as $question)
                                        {
                                    ?>
                                            <tr>
                                                <td>
                                                    <?php
                                                        if ($question->inputType == "Header")
                                                        {
                                                    ?>
                                                            <strong><?= $question->title; ?></strong>
                                                    <?php
                                                        }
                                                        else
                                                        {
                                                    ?>
                                                            <?= $question->title; ?>
                                                    <?php
                                                        }
                                                    ?>
                                                </td>
                                                <?php
                                                    foreach ($reviews as $key => $review)
                                                    {
                                                        if ($question->inputType == "Header")
                                                        {
                                                ?>
                                                            <td></td>
                                                <?php
                                                            continue;
                                                        }
                                                        else if ($question->inputType == "Multiple Choice")
                                                        {
                                                            $answer = $scdb->get_var("SELECT o.name FROM learner_review_questions q LEFT JOIN eps_course_review_options o ON q.answer = o.ID WHERE q.courseID = '" . $learnerCourse->courseID . "' AND q.learnerID = '" . $learnerCourse->learnerID . "' AND q.title = '" . $question->title . "' AND q.reviewType = '" . $reviewType->ID . "' AND reviewID = '" . $review->ID . "';");
                                                        }
                                                        else if ($question->inputType == "Rating")
                                                        {
                                                            $answer = $scdb->get_var("SELECT answer FROM learner_review_questions WHERE courseID = '" . $learnerCourse->courseID . "' AND learnerID = '" . $learnerCourse->learnerID . "' AND title = '" . $question->title . "' AND reviewType = '" . $reviewType->ID . "' AND reviewID = '" . $review->ID . "';");
                                                            $reviewDates[$review->ID] = $review->takenAt;
                                                        }
                                                        else
                                                        {
                                                            $answer = $scdb->get_var("SELECT answer FROM learner_review_questions WHERE courseID = '" . $learnerCourse->courseID . "' AND learnerID = '" . $learnerCourse->learnerID . "' AND title = '" . $question->title . "' AND reviewType = '" . $reviewType->ID . "' AND reviewID = '" . $review->ID . "';");
                                                        }
                                                ?>
                                                        <td><?= $answer !== "" ? $answer : "No Answer"; ?></td>
                                                <?php
                                                    }
                                                ?>
                                            </tr>
                                    <?php
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                <?php
                    }
                    if (!is_array($reviewTypes) || count($reviewTypes) == 0)
                    {
                ?>
                        <div class="w-100 text-center">This learner has not answered any current Skills Scans for this course.</div>
                <?php
                    }
                ?>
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
                        <h4 class="card-title section_title d-flex justify-content-between">Request Skills Scan</h4>
                        <hr class="mt-2 mb-0">
                        <form method="POST">
                            <div class="row py-2">
                                <div class="col-4 d-flex align-items-center"><strong>Skills Scan</strong></div>
                                <div class="col-8">
                                    <select name="reviewID" class="form-control">
                                        <option value="">--- Please Select ---</option>
                                        <?php
                                            $reviewTypes = $scdb->get_results("SELECT * FROM eps_course_reviews WHERE courseID = '" . $learnerCourse->courseID . "' AND type = 2;");
                                            foreach ($reviewTypes as $review)
                                            {
                                        ?>
                                                <option value="<?= $review->ID; ?>"><?= $review->name; ?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4 d-flex align-items-center"><strong>Request</strong></div>
                                <div class="col-8">
                                    <button type="submit" class="btn btn-success btn-block" name="sendScan" value="sendScan">Request Skills Scan</button>
                                </div>
                            </div>
                            <hr class="my-0">
                        </form>
                    </div>
                </div>
        <?php
            }
        ?>
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title d-flex justify-content-between">Skills Progress</h4>
                <hr class="mt-2 mb-0">
                <div>
                    <canvas id="skillsProgress"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

    <script>
        $(document).ready(function() 
        {
            var table = $('#learnerSkillsScansTable').DataTable(
            {
                "order": 
                [
                    [0, 'asc']
                ],
                "displayLength": 25
            });
        });
    </script>
    <?php
        $knowledgeTotals = $scdb->get_results("SELECT 
                COALESCE(SUM(CASE WHEN crq.ratingType = 'Knowledge' THEN lrq.answer END), 0) AS answerTotal, 
                CASE 
                    WHEN COUNT(CASE WHEN crq.ratingType = 'Knowledge' THEN lrq.answer END) = 0 THEN 1 
                    ELSE COUNT(CASE WHEN crq.ratingType = 'Knowledge' THEN lrq.answer END) 
                END AS answerCount
            FROM learner_eps_reviews ler
            LEFT JOIN learner_review_questions lrq ON ler.ID = lrq.reviewID
            LEFT JOIN course_review_questions crq ON lrq.questionID = crq.ID
            WHERE crq.inputType = 'Rating'
            AND ler.courseID = '" . $learnerCourse->courseID . "'
            AND ler.learnerID = '" . $learnerCourse->learnerID . "'
            GROUP BY ler.ID
            ORDER BY ler.takenAt ASC
        ;");

        $knowledgeAverages = "";
        foreach ($knowledgeTotals as $key => $knowledgeTotal)
        {
            $average = round($knowledgeTotal->answerTotal / max($knowledgeTotal->answerCount, 1), 2);
            if ($knowledgeAverages != "")
            {
                $knowledgeAverages .= ", ";
            }
            $knowledgeAverages .= $average == 0 ? "null" : $average;
        }
        
        $skillsTotals = $scdb->get_results("SELECT 
                COALESCE(SUM(CASE WHEN crq.ratingType = 'Skill' THEN lrq.answer END), 0) AS answerTotal, 
                CASE 
                    WHEN COUNT(CASE WHEN crq.ratingType = 'Skill' THEN lrq.answer END) = 0 THEN 1 
                    ELSE COUNT(CASE WHEN crq.ratingType = 'Skill' THEN lrq.answer END) 
                END AS answerCount
            FROM learner_eps_reviews ler
            LEFT JOIN learner_review_questions lrq ON ler.ID = lrq.reviewID
            LEFT JOIN course_review_questions crq ON lrq.questionID = crq.ID
            WHERE crq.inputType = 'Rating'
            AND ler.courseID = '" . $learnerCourse->courseID . "'
            AND ler.learnerID = '" . $learnerCourse->learnerID . "'
            GROUP BY ler.ID
            ORDER BY ler.takenAt ASC
        ;");

        $skillsAverages = "";
        foreach ($skillsTotals as $key => $skillsTotal)
        {
            $average = round($skillsTotal->answerTotal / max($skillsTotal->answerCount, 1), 2);
            if ($skillsAverages != "")
            {
                $skillsAverages .= ", ";
            }
            $skillsAverages .= $average == 0 ? "null" : $average;
        }
        
        $behaviourTotals = $scdb->get_results("SELECT 
                COALESCE(SUM(CASE WHEN crq.ratingType = 'Behaviour' THEN lrq.answer END), 0) AS answerTotal, 
                CASE 
                    WHEN COUNT(CASE WHEN crq.ratingType = 'Behaviour' THEN lrq.answer END) = 0 THEN 1 
                    ELSE COUNT(CASE WHEN crq.ratingType = 'Behaviour' THEN lrq.answer END) 
                END AS answerCount
            FROM learner_eps_reviews ler
            LEFT JOIN learner_review_questions lrq ON ler.ID = lrq.reviewID
            LEFT JOIN course_review_questions crq ON lrq.questionID = crq.ID
            WHERE crq.inputType = 'Rating'
            AND ler.courseID = '" . $learnerCourse->courseID . "'
            AND ler.learnerID = '" . $learnerCourse->learnerID . "'
            GROUP BY ler.ID
            ORDER BY ler.takenAt ASC
        ;");

        $behaviourAverages = "";
        foreach ($behaviourTotals as $key => $behaviourTotal)
        {
            $average = round($behaviourTotal->answerTotal / max($behaviourTotal->answerCount, 1), 2);
            if ($behaviourAverages != "")
            {
                $behaviourAverages .= ", ";
            }
            $behaviourAverages .= $average == 0 ? "null" : $average;
        }

        $naTotals = $scdb->get_results("SELECT 
                COALESCE(SUM(CASE WHEN crq.ratingType = 'N/A' THEN lrq.answer END), 0) AS answerTotal, 
                CASE 
                    WHEN COUNT(CASE WHEN crq.ratingType = 'N/A' THEN lrq.answer END) = 0 THEN 1 
                    ELSE COUNT(CASE WHEN crq.ratingType = 'N/A' THEN lrq.answer END) 
                END AS answerCount
            FROM learner_eps_reviews ler
            LEFT JOIN learner_review_questions lrq ON ler.ID = lrq.reviewID
            LEFT JOIN course_review_questions crq ON lrq.questionID = crq.ID
            WHERE crq.inputType = 'Rating'
            AND ler.courseID = '" . $learnerCourse->courseID . "'
            AND ler.learnerID = '" . $learnerCourse->learnerID . "'
            GROUP BY ler.ID
            ORDER BY ler.takenAt ASC
        ;");

        $naAverages = "";
        foreach ($naTotals as $key => $naTotal)
        {
            $average = round($naTotal->answerTotal / max($naTotal->answerCount, 1), 2);
            if ($naAverages != "")
            {
                $naAverages .= ", ";
            }
            $naAverages .= $average == 0 ? "null" : $average;
        }

        $ratingLabels = "";
        foreach ($reviewDates as $key => $date)
        {
            if ($ratingLabels != "")
            {
                $ratingLabels .= ", ";
            }
            $ratingLabels .= "'" . date("jS M Y", $date) . "'";
        }
    ?>
    <script>
        new Chart(document.getElementById("skillsProgress"), 
        {
            "type": "line",
            "data": 
            {
                "labels": [<?= $ratingLabels; ?>],
                "datasets": 
                [
                    {
                        "label": "Knowledge Average",
                        "data": [<?= $knowledgeAverages; ?>],
                        "fill": false,
                        "borderColor": 'rgb(23, 170, 55)',
                        "borderWidth": 1,
                        "tension": 0.1
                    },
                    {
                        "label": "Skills Average",
                        "data": [<?= $skillsAverages; ?>],
                        "fill": false,
                        "borderColor": 'rgb(177, 27, 52)',
                        "borderWidth": 1,
                        "tension": 0.1
                    },
                    {
                        "label": "Behaviours Average",
                        "data": [<?= $behaviourAverages; ?>],
                        "fill": false,
                        "borderColor": 'rgb(42, 33, 165)',
                        "borderWidth": 1,
                        "tension": 0.1
                    },
                    {
                        "label": "Other Average",
                        "data": [<?= $naAverages; ?>],
                        "fill": false,
                        "borderColor": 'rgb(182, 45, 187)',
                        "borderWidth": 1,
                        "tension": 0.1
                    }
                ]
            },
            options: 
            {
                maintainAspectRatio: true,
                legend: 
                {
                    display: false
                }
            }
        });
    </script>