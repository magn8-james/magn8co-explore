<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $_GET['cid'] . "';");
$scans = $scdb->get_results("SELECT l.ID, r.name, l.requestedAt
    FROM learner_eps_reviews l
    LEFT JOIN eps_course_reviews r ON l.reviewType = r.ID
    WHERE 
        r.courseID = '" . $learnerCourse->courseID . "' 
        AND r.type = '2'
        AND l.learnerID = '" . $learnerCourse->learnerID . "'
        AND l.requested = 1
    ORDER BY l.requestedAt ASC
;");

$reviews = $scdb->get_results("SELECT l.ID, r.name, l.requestedAt, l.learnerSignature, l.takenAt
    FROM learner_eps_reviews l
    LEFT JOIN eps_course_reviews r ON l.reviewType = r.ID
    WHERE 
        r.courseID = '" . $learnerCourse->courseID . "' 
        AND r.type = '1'
        AND l.learnerID = '" . $learnerCourse->learnerID . "'
    ORDER BY l.takenAt ASC
;");

$signature = $scdb->get_var("SELECT learnerSignature FROM onboarding_signature WHERE leadID = '" . $learnerCourse->learnerID . "';");

?>

<div class="row mt-2">
    <div class="col-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title d-flex justify-content-between">Skills Scans</h4>
                <div class="table-responsive mt-40">
                    <table id="learnerSkillsScansTable" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Requested At</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($scans) && is_array($scans)) : ?>
    <?php foreach ($scans as $scan) : ?>
        <tr>
            <td><a href="take-review.php?cid=<?= $_GET['cid']; ?>&id=<?= $scan->ID; ?>"><?= $scan->name; ?></a></td>
            <td><?= date("jS M Y", $scan->requestedAt); ?></td>
        </tr>
    <?php endforeach; ?>
<?php else : ?>
    <tr>
        <td colspan="2" class="text-center">You have no outstanding Skills Scans to complete.</td>
    </tr>
<?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title d-flex justify-content-between">Reviews</h4>
                <div class="table-responsive mt-40">
                    <table id="learnerSkillsScansTable" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Completed At</th>
                                <th>Sign</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                foreach ($reviews as $review)
                                {
                            ?>
                                    <tr>
                                        <td><a href="view-review.php?cid=<?= $_GET['cid']; ?>&id=<?= $review->ID; ?>"><?= $review->name; ?></a></td>
                                        <td><?= date("jS M Y", $review->takenAt); ?></td>
                                        <td>
                                            <?php
                                                if ($review->learnerSignature == "")
                                                {
                                                    if (!$signature)
                                                    {
                                            ?>
                                                        <a href="profile.php">Create your signature</a>
                                            <?php
                                                    }
                                                    else
                                                    {
                                            ?>
                                                        <a href="sign-review.php?id=<?= $review->ID; ?>&cid=<?= $learnerCourse->ID; ?>"><i class="fas fa-edit fa-lg"></i></a>
                                            <?php
                                                    }
                                                }
                                                else
                                                {
                                            ?>
                                                    Signed
                                            <?php
                                                }
                                            ?>
                                        </td>
                                    </tr>
                            <?php
                                }
                                if (!is_array($reviews))
                                {
                            ?>
                                    <tr>
                                        <td colspan="3" class="text-center">You have not had any reviews so far.</td>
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
</body>
</html>