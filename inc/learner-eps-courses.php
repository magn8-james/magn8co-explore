<?php
$courses = $scdb->get_results("SELECT * FROM learner_eps_courses WHERE learnerID = '" . $cus['ID'] . "';");

?>

<div class="row">
    <div class="col-12">
        <div class="card mt-2">
            <div class="card-body">
                <h4 class="card-title section_title">Learner Courses</h4>
                <table class="table display table-bordered table-striped mt-2" id="coursesTable">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Cohort</th>
                            <th>Start Date</th>
                            <th>Estimate End Date</th>
                            <th>Tutor</th>
                            <th>Criteria Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            foreach($courses as $learnerCourse)
                            {
                                $course = $scdb->get_row("SELECT * FROM eps_courses WHERE ID = '" . $learnerCourse->courseID . "';");
                                $cohortName = $scdb->get_var("SELECT name FROM eps_course_cohorts WHERE ID = '" . $learnerCourse->cohortID . "';");
                                $tutor = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $learnerCourse->staffID . "';");

                                $criteriaMetCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_criteria WHERE courseID = '" . $course->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "' AND status = '1';");
                                $criteriaTotalCount = $scdb->get_var("SELECT COUNT(ID) FROM learner_criteria WHERE courseID = '" . $course->ID . "' AND learnerID = '" . $learnerCourse->learnerID . "';");
                                $metWidth = floor(($criteriaMetCount / $criteriaTotalCount) * 100);

                                $progress = "
                                    <div class='taskBar' title='" . (100 - $metWidth) . "% of Criteria Remaining.'>
                                        <div class='taskPercent' style='width: " . $metWidth . "%;' title='" . $metWidth . "% of Criteria Met.'></div>
                                    </div>
                                ";
                        ?>
                                <tr>
                                    <td><a href="view-learner-overview.php?cid=<?= $learnerCourse->ID; ?>&tab=course"><?= $course->courseName; ?></a></td>
                                    <td><?= $cohortName; ?></td>
                                    <td><?= date("jS F Y", $learnerCourse->start_date); ?></td>
                                    <td><?= date("jS F Y", $learnerCourse->end_date); ?></td>
                                    <td><?= $tutor->firstName . " " . $tutor->lastName; ?></td>
                                    <td><?= $progress; ?></td>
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