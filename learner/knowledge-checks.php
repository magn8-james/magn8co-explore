<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $_GET['cid'] . "';");

$checks = $scdb->get_results("SELECT 
        DISTINCT c.*, 
        t.name AS taskName, 
        lt.status AS taskStatus 
    FROM learner_tasks lt 
    LEFT JOIN eps_tasks t ON lt.taskID = t.ID 
    LEFT JOIN eps_knowledge_checks c ON t.ID = c.taskID 
    WHERE 
        lt.courseID = '" . $learnerCourse->courseID . "' 
        AND lt.learnerID = '" . $learnerCourse->learnerID . "' 
        AND c.ID IS NOT NULL
;");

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
                                foreach ($checks as $check) 
                                {
                                    $questionCount = $scdb->get_var("SELECT COUNT(*) FROM eps_knowledge_questions WHERE checkID = '" . $check->ID . "' AND active = '1';");
                                    $answerCount = $scdb->get_var("SELECT COUNT(*) 
                                        FROM eps_knowledge_questions q 
                                        LEFT JOIN learner_eps_knowledge_answers a ON a.questionID = q.ID
                                        WHERE q.checkID = '" . $check->ID . "' 
                                        AND q.active = '1' 
                                        AND a.learnerID = '" . $learnerCourse->learnerID . "' 
                                        AND a.ID IS NOT NULL
                                    ;");

                                    $correctCount = $scdb->get_var("SELECT COUNT(*) 
                                        FROM eps_knowledge_questions q 
                                        LEFT JOIN learner_eps_knowledge_answers a ON a.questionID = q.ID 
                                        LEFT JOIN eps_knowledge_options o ON a.optionID = o.ID
                                        WHERE q.checkID = '" . $check->ID . "' 
                                        AND q.active = '1' 
                                        AND a.learnerID = '" . $learnerCourse->learnerID . "' 
                                        AND a.ID IS NOT NULL
                                        AND (o.correct = 1 OR a.mark = 1)
                                    ;");

                                    $status = "Complete";
                                    if ($questionCount == 0)
                                    {
                                        $status = "No Questions";
                                    }
                                    else if ($check->taskStatus != 3)
                                    {
                                        $status = "Pending Task Completion";
                                    }
                                    else if ($answerCount == 0)
                                    {
                                        $status = "Not started";
                                    }
                                    else if ($answerCount != $questionCount)
                                    {
                                        $status = "In Progress";
                                    }
                            ?>
                                    <tr>
                                        <td><?php echo $check->taskName; ?></td>
                                        <td><?php echo $status; ?></td>
                                        <td>
    <?php
        if ($questionCount > 0) {
            echo $correctCount . " / " . $questionCount . " (" . floor(($correctCount / $questionCount) * 100) . "%)";
        } else {
            echo "0 / 0 (N/A)";
        }
    ?>
</td>
                                        <td><a href="knowledge-check-results.php?cid=<?php echo $check->ID; ?>&lcid=<?php echo $learnerCourse->ID; ?>"><i class="fas fa-lg fa-search"></i></a></td>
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
        $(document).ready(function()
            var table = $('#knowledgeChecksTable').DataTable(
            {
                "order": 
                [
                    [0, 'asc']
                ],
                "displayLength": 25
            });
        });
    </script>
</body>
</html>