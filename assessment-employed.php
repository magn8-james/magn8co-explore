<?php
include 'load.php';
$cus = getCustomer();
if (!$cus) 
{
    $_SESSION['onboardingID'] = "New";
    header('Location: assessment-contact-details.php?addlearner=1');
}
$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-employed.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[1]->url;

$employed = $scdb->get_row("SELECT * FROM onboarding_employed WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    $loe = isset($_POST['loe']) ? addslashes($_POST['loe']) : "";
    $hpw = isset($_POST['hpw']) ? addslashes($_POST['hpw']) : "";
    $redundancy = isset($_POST['redundancy']) ? addslashes($_POST['redundancy']) : "";
    $selfEmployed = isset($_POST['selfEmployed']) ? addslashes($_POST['selfEmployed']) : "";
    $smallMedium = isset($_POST['smallMedium']) ? addslashes($_POST['smallMedium']) : "";

    $isDifferent = !$employed ||
        $employed['employmentLength'] != $loe ||
        $employed['hoursWorked'] != $hpw ||
        $employed['redundancy'] != $redundancy ||
        $employed['selfEmployed'] != $selfEmployed ||
        $employed['smallMedium'] != $smallMedium;

    if ($isDifferent) 
    {
        $scdb->insert('learner_history', 
        [
            'leadID' => $cus['ID'], 
            'action' => "Updated Employment Details", 
            'userID' => $auid
        ]);
    }

    if ($employed) 
    {
        $scdb->query(
            "UPDATE onboarding_employed SET
            employmentLength = '" . $loe . "',
            hoursWorked = '" . $hpw . "',
            redundancy = '" . $redundancy . "',
            selfEmployed = '" . $selfEmployed . "',
            smallMedium = '" . $smallMedium . "'
            WHERE leadID = '" . $_SESSION['onboardingID'] . "';"
        );
    } 
    else 
    {
        $scdb->insert('onboarding_employed',
        [
            'leadID' => $_SESSION['onboardingID'],
            'hoursWorked' => $hpw,
            'employmentLength' => $loe,
            'redundancy' => $redundancy,
            'selfEmployed' => $selfEmployed,
            'smallMedium' => $smallMedium
        ]);
    }
    header("Location: " . $next);
}

get_header_top(); ?>
<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="/dist/css/dropify.min.css">
<?php get_header_end('assessment'); ?>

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
                    <div class="form-group mt-2">
                        <label for="first_name" class="col-sm-12 control-label">How many hours do you work per week?</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                            <select class="form-control" name="hpw" required>
                                <option value="1" <?php echo $employed['hoursWorked'] == 1 ? 'selected' : ''; ?>>0 - 10 hours per week</option>
                                <option value="2" <?php echo $employed['hoursWorked'] == 2 ? 'selected' : ''; ?>>11 - 20 hours per week</option>
                                <option value="3" <?php echo $employed['hoursWorked'] == 3 ? 'selected' : ''; ?>>21 - 30 hours per week</option>
                                <option value="4" <?php echo $employed['hoursWorked'] == 4 ? 'selected' : ''; ?>>31 hours or more per week</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group mt-4">
                        <label for="last_name" class="col-sm-12 control-label">How long have you been employed for?</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                            <select class="form-control" name="loe">
                                <option value="5" <?php echo $employed['employmentLength'] == 5 ? 'selected' : ''; ?>>Up to 3 months</option>
                                <option value="6" <?php echo $employed['employmentLength'] == 6 ? 'selected' : ''; ?>>4 - 6 months</option>
                                <option value="7" <?php echo $employed['employmentLength'] == 7 ? 'selected' : ''; ?>>7 - 12 months</option>
                                <option value="8" <?php echo $employed['employmentLength'] == 8 ? 'selected' : ''; ?>>12+ months</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group mt-4">
                        <label for="selfEmployed" class="col-sm-12 control-label">Are you self employed?*</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                            <select class="form-control" name="selfEmployed" required>
                                <option value="" selected>--- please select ---</option>
                                <option value="1" <?php echo $employed['selfEmployed'] == 1 ? 'selected' : ''; ?>>No</option>
                                <option value="2" <?php echo $employed['selfEmployed'] == 2 ? 'selected' : ''; ?>>Yes</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group mt-4">
                        <label for="smallMedium" class="col-sm-12 control-label">Is the company classed as a small or medium company?*</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                            <select class="form-control" name="smallMedium" required>
                                <option value="" selected>--- please select ---</option>
                                <option value="1" <?php echo $employed['smallMedium'] == 1 ? 'selected' : ''; ?>>No</option>
                                <option value="2" <?php echo $employed['smallMedium'] == 2 ? 'selected' : ''; ?>>Yes</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label class="control-label">Are you at risk of being made redundant?</label>
                            <div class="row col-sm-12">
                                <label class="row col-sm-6 mt-2">
                                    <input type="radio" class="jp-tick" value="1" name="redundancy" <?php echo $employed['redundancy'] == 1 ? 'checked' : ''; ?>>
                                    <span class="ml-1 control-label">Yes</span>
                                </label>
                                <label class="row col-sm-6 mt-2">
                                    <input type="radio" class="jp-tick" value="0" name="redundancy" <?php echo $employed['redundancy'] == 0 ? 'checked' : ''; ?>>
                                    <span class="ml-1 control-label">No</span>
                                </label>
                            </div>
                        </div>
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

<?php get_footer(); ?>

<script src="/dist/js/pca.js"></script>
<script src="/dist/js/pca_2.js"></script>
<script src="/dist/js/pca_3.js"></script>
<script src="/dist/js/pca_4.js"></script>
<script src="/static/scripts/dropify.min.js"></script>
<script>
    $(function() {
        $('.dropify').dropify();
    });
</script>