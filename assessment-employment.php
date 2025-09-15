<?php
include 'load.php';
$cus = getCustomer();
if (!$cus) 
{
    $_SESSION['onboardingID'] = "New";
    header('Location: assessment-contact-details.php?addlearner=1');
}
$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-employment.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$employment = $scdb->get_row("SELECT * FROM onboarding_employment WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    $status = explode("|", $_POST['emp_status']);
    $employmentStatus = isset($status[0]) ? $status[0] : '0';
    $key = isset($status[1]) ? $status[1] : '0';
    $wasReferred = isset($_POST['referral']) ? addslashes($_POST['referral']) : '0';
    $referralType = $wasReferred == "1";
    
    if ($referralType == "1") 
    {
        $centreID = isset($_POST['job_centre']) ? $_POST['job_centre'] : '0';
    } 
    else 
    {
        $centreID = '0';
    }

    $isDifferent = !$employment ||
        $employment['employmentCode'] != $employmentStatus ||
        $employment['codeID'] != $key ||
        $employment['centreID'] != $centreID ||
        $employment['wasReferred'] != $wasReferred;

    if ($isDifferent) 
    {
        $scdb->insert('learner_history', 
        [
            'leadID' => $cus['ID'], 
            'action' => "Updated Employment Information", 
            'userID' => $auid
        ]);
    }

    if ($employment) 
    {
        $scdb->query("UPDATE onboarding_employment SET 
            employmentCode = '" . $employmentStatus . "', 
            codeID = '" . $key . "', 
            centreID = '" . $centreID . "', 
            wasReferred = '" . $wasReferred . "' 
            WHERE leadID = '" . $_SESSION['onboardingID'] . "'"
        );
    } 
    else 
    {
        $scdb->insert("onboarding_employment", 
        [
            'leadID' => $_SESSION['onboardingID'],
            'employmentCode' => $employmentStatus,
            'codeID' => $key,
            'centreID' => $centreID,
            'wasReferred' => $wasReferred
        ]);
    }

    switch ($employmentStatus) 
    {
        case 10:
            redirect("assessment-employed.php");
            die;
        case 11:
        case 12:
            redirect("assessment-unemployed.php");
            die;
        case 98:
            header("Location: " . $next);
            die;
    }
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
                    <h2 class="card-title"><?php echo $page->title ?></h2>
                    <hr>
                    <div class="form-group row mt-2">
                        <div class="col-sm-12">
                            <label for="emp_status" class="col-sm-12 control-label">What is your employment status?</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                <select class="form-control" name="emp_status" id="emp_status" required>
                                    <option value="" selected>--- please select ---</option>
                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_EmpStat ORDER BY code ASC");
                                    foreach ($statuses as $id => $stat) {
                                    ?>
                                        <option value="<?php echo $stat->code; ?>|<?php echo $id + 1; ?>" <?php echo $employment->codeID == $id + 1 ? 'selected' : ''; ?>><?php echo $stat->be_display; ?></option>
                                    <?php } ?>
                                    <option value="11|5" <?php echo $employment->codeID == 5 ? 'selected' : ''; ?>>11 - Economically Inactive</option>
                                    <option value="11|6" <?php echo $employment->codeID == 6 ? 'selected' : ''; ?>>11 - Released on temporary licence, studying outside a prison environment, and not funded by the Ministry of Justice</option>
                                </select>
                                <script>
                                    $("#emp_status").change(function() {
                                        if ($(this).val() == 10) {
                                            $("#employed").removeClass('hidden');
                                        } else {
                                            $("#employed").addClass('hidden');
                                        }
                                        if ($(this).val() == 11 || $(this).val() == 12) {
                                            $("#unemployed").removeClass('hidden');
                                        } else {
                                            $("#unemployed").addClass('hidden');
                                        }
                                    });
                                </script>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mt-2">
                        <div class="col-sm-12">
                            <label for="referral" class="col-sm-12 control-label">Were you referred by a Job Centre?</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                <select class="form-control" name="referral" id="jcReferral">
                                    <option value="">--- Please Select ---</option>
                                    <option value="1" <?php echo $employment->wasReferred == 1 ? "selected" : null; ?>>Yes</option>
                                    <option value="2" <?php echo $employment->wasReferred == 2 ? "selected" : null; ?>>No</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div id="selectJobCentre" class="<?php echo $employment->wasReferred == "1" ? NULL : 'hidden'; ?>">
                        <div class="form-group row mt-2">
                            <div class="col-sm-12">
                                <label for="job_centre" class="col-sm-12 control-label">Which job centre referred you?</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                    <select class="form-control" name="job_centre" id="job_centre">
                                        <?php
                                        $centre = $scdb->get_row("SELECT ID, companyName FROM job_centres WHERE ID = $employment->centreID");
                                        if ($centre) { ?>
                                            <option value="<?php echo $centre->ID ?>"><?php echo $centre->companyName;
                                                                                    } else { ?>
                                            <option value="" selected>--- please select ---</option>
                                        <?php } ?>

                                        <?php $job_centres = $scdb->get_results("SELECT * FROM job_centres ORDER BY companyName ASC");
                                        foreach ($job_centres as $jc) {
                                        ?>
                                            <option value="<?php echo $jc->ID; ?>"><?php echo $jc->companyName; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <script>
                        $("#jcReferral").change(function() {
                            if ($(this).val() == 1) {
                                $("#selectJobCentre").removeClass('hidden');
                            } else {
                                $("#selectJobCentre").addClass('hidden');
                            }
                        });
                    </script>
                </div>
            </div>
            <button class="btn btn-md btn-auto bg-blue text-white block">Submit</button>
        </form>
    </div>
    <div class="assessment-detail">
        <h3>Note</h3>
        <p>Jobless people who have not been looking for work within the last four weeks or who are unable to start work within the next two weeks are classed as economically inactive.</p>
    </div>
</div>
</div>

<?php get_footer(); ?>