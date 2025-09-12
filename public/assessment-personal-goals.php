<?php
include 'load.php';
$cus = getCustomer();
if (!$cus) {
    $_SESSION['onboardingID'] = "New";
    header('Location: assessment-contact-details.php?addlearner=1');
}
$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-personal-goals.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$goals = $scdb->get_row("SELECT * FROM assessment_personal_goals WHERE assessmentID = " . $_SESSION['onboardingID'] . "", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newGoals = isset($_POST['goals']) ? addslashes($_POST['goals']) : "";

    $isDifferent = !$goals || $goals['personalGoals'] != $newGoals;

    if ($isDifferent) {
        $scdb->insert(
            'learner_history',
            [
                'leadID' => $cus['ID'],
                'action' => "Updated Personal Goals",
                'userID' => $auid
            ]
        );
    }

    if ($goals) {
        $scdb->query(
            "UPDATE assessment_personal_goals SET 
            personalGoals = '" . $newGoals . "' 
            WHERE assessmentID = " . $_SESSION['onboardingID'] . ""
        );
    } else {
        $scdb->insert(
            "assessment_personal_goals",
            [
                'assessmentID' => $_SESSION['onboardingID'],
                'personalGoals' => $newGoals,
            ]
        );
    }

    $scdb->query("UPDATE assessments SET status = $step WHERE ID = " . $_SESSION['onboardingID'] . " AND status < $step", ARRAY_A);

    header("Location: " . $next);
}

get_header_top();
get_header_end('assessment'); ?>

<?php
calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Edit " . $cus['firstName'] . " " . $cus['lastName']);
bread_button("Back To Learner", "view-learner.php", "fa-user");
close_breadcrumbs();
?>

<div class="row mt-2" id="assessment">
    <div class="assessment-nav">
        <?php include 'templates/partial/process.php'; ?>
    </div>
    <div class="col-12 col-md-6">
        <form class="form-horizontal" method="post">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title">Personal Goals</h2>
                    <hr>
                    <div class="form-group row mt-2">
                        <div class="col-sm-12">
                            <label for="goals" class="col-sm-12 control-label">Please list any personal goals you hope
                                to achieve throughout this programme of learning</label>
                            <textarea name="goals" class="form-control" rows="3"><?php echo $goals['personalGoals']; ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <button class="btn btn-md btn-auto bg-blue text-white block">Submit</button>
        </form>
    </div>
    <div class="assessment-detail">
        <h3>Description</h3>
        <p>
            Fill in all fields possible. Pressing submit will move you onto the next section. <br>
            All fields marked with a * are mandatory</p>
    </div>
</div>
</div>

<?php get_footer(); ?>