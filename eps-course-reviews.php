<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
include 'load.php';
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;

// if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_question'] == 'add_question') 
// {
//     $questionTitle = isset($_POST['questionTitle']) ? addslashes($_POST['questionTitle']) : "";
//     $review = isset($_POST['review']) ? addslashes($_POST['review']) : '';
//    	$inserted = $scdb->insert('course_review_questions', 
//     [
//         'courseID' => $ccid,
//         'title' => $questionTitle,
//         'inputType' => 'Rating',
//         'review' => $review
//     ]);
// }

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateQuestions']) 
{
    $questionIDs = isset($_POST['questionIDs']) ? $_POST['questionIDs'] : [];
    $questionTitles = isset($_POST['questionTitles']) ? $_POST['questionTitles'] : [];
    $contentTypes = isset($_POST['contentTypes']) ? $_POST['contentTypes'] : [];
    $questionTypes = isset($_POST['questionTypes']) ? $_POST['questionTypes'] : [];
    $optionIDs = isset($_POST['optionIDs']) ? $_POST['optionIDs'] : [];
    $optionNames = isset($_POST['optionNames']) ? $_POST['optionNames'] : [];

    foreach ($questionIDs as $key => $questionID)
    {
        $title = addslashes($questionTitles[$key]);
        $type = addslashes($questionTypes[$key]);
        $updated = $scdb->query("UPDATE course_review_questions SET title = '" . $title . "', inputType = '" . $type . "', questionOrder = '" . $key . "' WHERE ID = '" . $questionID . "';");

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

$cc = getComCourse($ccid);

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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Forms");
                bread_button("Create Form", "eps-course-review.php?ccid=" . $ccid . "", "fa-clipboard-list");
                bread_button("Copy Form", "eps-course-review.php?ccid=" . $ccid . "&copy=true", "fa-clipboard-list");
                close_breadcrumbs();
            ?>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Course Forms</h4>
                            <table id="example" class="table display table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Type</th>
                                        <th>Questions</th>
                                        <th>Created By</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $reviews = $scdb->get_results("SELECT * FROM eps_course_reviews WHERE courseID = '" . $ccid . "';");
                                        foreach ($reviews as $review)
                                        {
                                            $type = $scdb->get_var("SELECT name FROM eps_course_review_types WHERE ID = '" . $review->type . "';");
                                            $questionCount = $scdb->get_var("SELECT COUNT(*) FROM course_review_questions WHERE courseID = '" . $ccid . "' AND review = '" . $review->ID . "' AND active = 1;");
                                            $user = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $review->createdBy . "';");
                                    ?>
                                            <tr>
                                                <td><a href="eps-course-review.php?ccid=<?= $ccid; ?>&id=<?= $review->ID; ?>"><?= $review->name; ?></a></td>
                                                <td><?= $type; ?></td>
                                                <td><?= $questionCount; ?></td>
                                                <td><?= $user->firstName . " " . $user->lastName; ?></td>
                                                <td><?= date("jS M Y", $review->createdAt); ?></td>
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