<?php
include 'load.php';
$cus = getCustomer();
if (!$cus) {
    $_SESSION['onboardingID'] = "New";
    header('Location: assessment-contact-details.php?addlearner=1');
}


$conditions =
    [
        'ID' => $_SESSION['onboardingID']
    ];

$learner = simpleRow('leads', $conditions);

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-qualification-plan.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;
$pageTitle = $_SESSION['onboardingID'] == "New" ? "Onboarding Form" : "Edit " . $learner->firstName . " " . $learner->lastName;
$conditions =
    [
        'ID' => $_SESSION['onboardingID']
    ];

$learner = simpleRow('leads', $conditions);

$rdConditions =
    [
        'leadID' => $_SESSION['onboardingID']
    ];

$learnerCourseDetailsData = simpleRow('onboarding_qualification_plan', $rdConditions);


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $data = [
        'leadID' => $_POST['leadID'],
        'courseID' => $_POST['courseID'],
        'attendanceMode' => $_POST['attendanceMode'],
        'cohortID' => $_POST['cohortID'],
        'startDate' => strtotime($_POST['startDate']),
        'endDate' => strtotime($_POST['endDate']),

    ];

    if (!$learnerCourseDetailsData) {
        $result = simpleInsert('onboarding_qualification_plan', $data);
    } else {
        unset($data['leadID']);
        $conditions = [
            'leadID' => $_SESSION['onboardingID']
        ];
        $result = simpleUpdate('onboarding_qualification_plan', $data, $conditions);
    }

    $_SESSION['onboardingID'] = $_POST['leadID'];

    header("Location: " . $next);
}


get_header_top(); ?>


<link rel="stylesheet" href="/dist/css/assessment-modern.css">


<?php
get_header_end('assessment');



// Convert Unix timestamps to date format
$startDate = $learnerCourseDetailsData ? date('Y-m-d', $learnerCourseDetailsData->startDate) : '';
$endDate = $learnerCourseDetailsData ? date('Y-m-d', $learnerCourseDetailsData->endDate) : '';
?>
<?php

echo '<div class="page-header-container mt-2">
    <h2 class="text-themecolor w600"><b>' . $pageTitle . '</b></h2>
    <a href="get-learner.php?id=' . $learner->ID . '">
        <button type="button" class="btn btn-info back-to-learner-btn">
            <i class="fas fa-user mr-2"></i> Back To Learner
        </button>
    </a>
</div>';
?>

<div class="row mt-2" id="assessment">
    <div class="assessment-nav">
        <?php include 'templates/partial/process.php'; ?>
    </div>
    <div class="col-12 col-md-6">
        <form class="form-horizontal" method="post">
            <div class="card">
                <input type="hidden" name="leadID" value="<?php echo $_SESSION['onboardingID'] ?>">
                <div class="card-body">
                    <h2 class="card-title"><?php echo $page->title ?></h2>
                    <hr class="mb-2">

                    <div class="form-group row mt-2">
                        <div class="col-sm-6">
                            <label for="courseID" class="col-sm-12 control-label">Select Course</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i
                                            class="fas fa-user"></i></span></div>
                                <select name="courseID" class="form-control">
                                    <option value="" selected>--- Please Select ---</option>
                                    <?php
                                    $courses = $scdb->get_results("SELECT * FROM courses;");
                                    foreach ($courses as $course) {
                                        if ($course->courseName != "") {
                                            $selected = ($learnerCourseDetailsData && $learnerCourseDetailsData->courseID == $course->ID) ? 'selected' : '';
                                    ?>
                                            <option value="<?php echo $course->ID; ?>" <?php echo $selected; ?>>
                                                <?php echo $course->courseName; ?></option>
                                    <?php
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="attendanceMode" class="col-sm-12 control-label">Attendance Mode</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i
                                            class="fas fa-user"></i></span></div>
                                <select name="attendanceMode" class="form-control" required>
                                    <option value="" selected>--- Please Select ---</option>
                                    <option value="Morning" <?php echo ($learnerCourseDetailsData && $learnerCourseDetailsData->attendanceMode == 'Morning') ? 'selected' : ''; ?>>
                                        Morning</option>
                                    <option value="Afternoon" <?php echo ($learnerCourseDetailsData && $learnerCourseDetailsData->attendanceMode == 'Afternoon') ? 'selected' : ''; ?>>
                                        Afternoon</option>
                                    <option value="Evening" <?php echo ($learnerCourseDetailsData && $learnerCourseDetailsData->attendanceMode == 'Evening') ? 'selected' : ''; ?>>
                                        Evening</option>
                                    <option value="Day" <?php echo ($learnerCourseDetailsData && $learnerCourseDetailsData->attendanceMode == 'Day') ? 'selected' : ''; ?>>Day
                                    </option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="startDate" class="col-sm-12 control-label">Start Date</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i
                                            class="fas fa-calendar-alt"></i></span></div>
                                <input type="date" name="startDate" class="form-control" id="startDate"
                                    value="<?php echo $startDate; ?>">
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <label for="endDate" class="col-sm-12 control-label">Planned End Date</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i
                                            class="fas fa-calendar-alt"></i></span></div>
                                <input type="date" name="endDate" class="form-control" id="endDate"
                                    value="<?php echo $endDate; ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-12"></label>
                        <div class="col-12">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-info-circle"></i></span>
                                </div>
                                <input type="text" name="cohortID" class="form-control" placeholder="Cohort ID"
                                    value="<?php echo $learnerCourseDetailsData->cohortID ?>" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="btn btn-md btn-auto bg-blue text-white block">Submit</button>
        </form>
    </div>
    <div class="col-12 col-md-3">
        <div class="assessment-detail mb-3" style="max-width: 100% !important">
            <h3><strong>Information</strong></h3>
            <p>Fill in all fields possible. Pressing submit will move you onto the next section.</p>
            <p>All fields marked with a * are mandatory</p>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {

    });
</script>

<?php get_footer(); ?>