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


$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-criminal-convictions.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;
$pageTitle = $_SESSION['onboardingID'] == "New" ? "Onboarding Form" : "Edit " . $learner->firstName . " " . $learner->lastName;
$convictions = $scdb->get_row("SELECT * FROM onboarding_criminal_convictions WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    //var_dump($_POST);
    $offences = isset($_POST['offences']) ? addslashes($_POST['offences']) : "";
    $spent = isset($_POST['spent']) ? addslashes($_POST['spent']) : "";
    $nature = isset($_POST['nature']) ? addslashes($_POST['nature']) : "";


    $hasConvctions = !!$_POST['offences'];

    $isDifferent = !$convictions ||
        $convictions['hasConvictions'] != $offences ||
        $convictions['spent'] != $spent ||
        $convictions['nature'] != $nature;

    if ($isDifferent) {
        $scdb->insert(
            'learner_history',
            [
                'leadID' =>  $_POST['leadID'],
                'action' => "Updated Criminal Convictions",
                'userID' => $auid
            ]
        );
    }

    if ($convictions) {
        $hasConvctions = (int)$hasConvctions;
        $scdb->query(
            "UPDATE onboarding_criminal_convictions SET 
            hasConvictions = '" . $hasConvctions . "', 
			spent = '" . $spent . "', 
            nature = '" . $nature . "'
            WHERE leadID = '" .  $_POST['leadID'] . "'"
        );
    } else {
        $scdb->insert(
            'onboarding_criminal_convictions',
            [
                'leadID' =>  $_POST['leadID'],
                'hasConvictions' => $offences,
                'spent' => $spent,
                'nature' => $nature

            ]
        );
    }

    $_SESSION['onboardingID'] = $_POST['leadID'];
    header("Location: " . $next);
}
get_header_top();
?>

<link rel="stylesheet" href="/dist/css/assessment-modern.css">

<?php
get_header_end('assessment');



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
            <input type="hidden" name="leadID" value="<?php echo $_SESSION['onboardingID'] ?>">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title"><?php echo $page->title ?></h2>
                    <hr>



                    <div class="form-group row mb-3">
                        <div class="col-sm-12">
                            <label class="control-label">Do you have any criminal convictions, are you being investigated for a criminal offence, or are you the subject of a pending court case?</label>
                            <div class="row col-sm-12">
                                <label class="row col-sm-6 mt-2">
                                    <input type="radio" class="jp-tick offences" name="offences" id="offencesYes" value="1" <?php echo $convictions['hasConvictions'] ? 'checked' : ''; ?>>
                                    <span class="ml-1 control-label">Yes</span>
                                </label>
                                <label class="row col-sm-6 mt-2">
                                    <input type="radio" class="jp-tick offences" name="offences" id="offencesNo" value="0" <?php echo !$convictions['hasConvictions'] ? 'checked' : ''; ?>>
                                    <span class="ml-1 control-label">No</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div id="offencesQuestions" class="<?php echo $convictions['hasConvictions'] == 0 ? 'hidden' : null; ?>">

                        <div class="form-group row mt-4">
                            <label class="col-12">What is the nature of the offence?</label>
                            <div class="col-12">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-info-circle"></i></span>
                                    </div>
                                    <input type="text" name="nature" class="form-control" placeholder="Describe the nature of the offence" value="<?php echo $convictions['nature']; ?>">
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <div class="col-sm-12">
                                <label class="control-label">Are the convictions Spent or Unspent?</label>
                                <div class="row col-sm-12">
                                    <label class="row col-sm-6 mt-2">
                                        <input type="radio" class="jp-tick offences" name="spent" id="spent" value="1" <?php echo $convictions['spent'] ? 'checked' : ''; ?>>
                                        <span class="ml-1 control-label">Spent</span>
                                    </label>
                                    <label class="row col-sm-6 mt-2">
                                        <input type="radio" class="jp-tick offences" name="spent" id="unspent" value="0" <?php echo !$convictions['spent'] ? 'checked' : ''; ?>>
                                        <span class="ml-1 control-label">Unspent</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <script>
                        //    let updateFn =  function () {
                        //        if(!!parseInt($('[name=offences]').val())) {
                        //            $('#offences').removeClass('hidden');
                        //        } else {
                        //            $('#offences').addClass('hidden');
                        //        }
                        //    };
                        //    $('[name=offences]').on('change', updateFn);
                        //    $(document).ready(updateFn);

                        $("#offencesYes").change(function() {
                            if ($(this).val() == 1) {
                                $("#offencesQuestions").removeClass('hidden');
                            }
                        });
                        $("#offencesNo").change(function() {
                            if ($(this).val() == 0) {
                                $("#offencesQuestions").addClass('hidden');
                            }
                        });
                    </script>

                    <div>

                    </div>

                </div>
            </div>
            <button class="btn btn-md btn-auto bg-blue text-white block">Submit</button>
        </form>
    </div>
    <div class="assessment-detail">
        <h3>Information</h3>
        <p>Fill in all fields possible. Pressing submit will move you onto the next section.</p>
        <p>All fields marked with a * are mandatory</p>
    </div>
</div>
</div>
<style>
    label.row {
        flex-wrap: nowrap !important;
    }
</style>
<?php get_footer(); ?>