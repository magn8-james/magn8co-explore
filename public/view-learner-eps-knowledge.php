<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $_GET['cid'] . "';");

// Fetch each knowledge check that belongs to the tasks for this learner/course
$checks = $scdb->get_results("
    SELECT DISTINCT c.*, t.name AS taskName, lt.status AS taskStatus
    FROM learner_tasks lt
    LEFT JOIN eps_tasks t
           ON lt.taskID = t.ID
    LEFT JOIN eps_knowledge_checks c
           ON t.ID = c.taskID
    WHERE lt.courseID   = '" . $learnerCourse->courseID . "'
      AND lt.learnerID  = '" . $learnerCourse->learnerID . "'
      AND c.ID IS NOT NULL
      AND c.active = 1
");

?>

<div class="row mt-2">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title d-flex justify-content-between">Knowledge Checks</h4>
                <div class="table-responsive mt-40">
                    <table id="knowledgeChecksTable" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Task</th>
                                <th>Status</th>
                                <th>Result</th>
                                <th>View</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($checks as $check) {
                                // How many questions in this check?
                                $questionCount = $scdb->get_var("
                                    SELECT COUNT(*)
                                    FROM eps_knowledge_questions
                                    WHERE checkID = '" . $check->ID . "'
                                      AND active = '1'
                                ");

                                // How many questions have *any* answer from this learner?
                                $answeredCount = $scdb->get_var("
                                    SELECT COUNT(DISTINCT q.ID)
                                    FROM eps_knowledge_questions q
                                    LEFT JOIN learner_eps_knowledge_answers a
                                           ON a.questionID = q.ID
                                          AND a.learnerID = '" . $learnerCourse->learnerID . "'
                                    WHERE q.checkID = '" . $check->ID . "'
                                      AND q.active = '1'
                                      AND a.ID IS NOT NULL
                                ");

                                // How many are correct ( correct=1 )?
                                $correctCount = $scdb->get_var("
                                    SELECT COUNT(DISTINCT q.ID)
                                    FROM eps_knowledge_questions q
                                    LEFT JOIN learner_eps_knowledge_answers a
                                           ON a.questionID = q.ID
                                          AND a.learnerID = '" . $learnerCourse->learnerID . "'
                                    LEFT JOIN eps_knowledge_options o
                                           ON a.optionID = o.ID
                                    WHERE q.checkID = '" . $check->ID . "'
                                      AND q.active = '1'
                                      AND a.ID IS NOT NULL
                                      AND (o.correct = 1 OR a.mark = 1)
                                ");

                                // How many are unmarked ( correct=0 )?
                                $unmarkedCount = $scdb->get_var("
                                    SELECT COUNT(DISTINCT q.ID)
                                    FROM eps_knowledge_questions q
                                    LEFT JOIN learner_eps_knowledge_answers a
                                           ON a.questionID = q.ID
                                          AND a.learnerID = '" . $learnerCourse->learnerID . "'
                                    LEFT JOIN eps_knowledge_options o
                                           ON a.optionID = o.ID
                                    WHERE q.checkID = '" . $check->ID . "'
                                        AND q.active = '1'
                                        AND a.ID IS NOT NULL
                                        AND (
                                            (q.type = '0' AND o.correct = 0) OR 
                                            (q.type != '0' AND a.mark = 0)
                                        );
                                ");

                                // Wrong = answered but not correct or unmarked
                                $wrongCount = $answeredCount - $correctCount - $unmarkedCount;

                                // Determine status text
                                //  - If no questions => "No Questions"
                                //  - If task status != 3 => "Pending Task Completion"
                                //  - If answeredCount=0 => "Not Started"
                                //  - If answeredCount < questionCount => "In Progress"
                                //  - Otherwise => "Complete"
                                $status = "Complete";
                                if ($questionCount == 0) {
                                    $status = "No Questions";
                                } else if ($check->taskStatus != 3) {
                                    $status = "Pending Task Completion";
                                } else if ($answeredCount == 0) {
                                    $status = "Not Started";
                                } else if ($answeredCount != $questionCount) {
                                    $status = "In Progress";
                                }

                                // Build up a short summary of correct/unmarked/wrong vs total
                                // e.g. "Correct: X, Unmarked: U, Wrong: W (out of N)"
                                // Or show a simpler style as you prefer
                                // We'll show a short "X / N correct" plus percentage, 
                                // but also show unmarked + wrong as you requested:
                                $percentCorrect = ($questionCount > 0)
                                    ? floor(($correctCount / $questionCount) * 100)
                                    : 0;

                                // Format the results in a single cell
                                $resultSummary = "
                                    Correct: {$correctCount}<br>
                                    Unmarked: {$unmarkedCount}<br>
                                    Wrong: {$wrongCount}<br>
                                    Total: {$questionCount}<br>
                                    <strong>{$percentCorrect}% Correct</strong>
                                ";
                            ?>
                                <tr>
                                    <td><?php echo $check->taskName; ?></td>
                                    <td><?php echo $status; ?></td>
                                    <td><?php echo $resultSummary; ?></td>
                                    <td>
                                        <a href="view-learner-eps-knowledge-results.php?cid=<?php echo $check->ID; ?>&lcid=<?php echo $learnerCourse->ID; ?>">
                                            <i class="fas fa-lg fa-search"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php
                            } // end foreach $checks
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() $('#knowledgeChecksTable').DataTable({
        "order": [
            [0, 'asc']
        ],
        "displayLength": 25
    });
    });
</script>