<?php
include 'load.php';
$cus = getCustomer();
if(!$cus)
{
    $_SESSION['onboardingID'] = "New";
	header('Location: assessment-contact-details.php?addlearner=1');
}
$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-unemployed.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

$unemployment = $scdb->get_row("SELECT * FROM onboarding_unemployed WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    $benefits = isset($_POST['benefits']) ? addslashes($_POST['benefits']) : "";
    $unemploy_length = isset($_POST['unemploy_length']) ? addslashes($_POST['unemploy_length']) : "";
    $benefitsType = $benefits == '6' ? addslashes($_POST['ben_type']) : '';
    $support = isset($_POST['support']) ? addslashes($_POST['support']) : '';

    if ($unemployment) 
    {
        $scdb->query(
            "UPDATE onboarding_unemployed SET 
            unemploymentLength = '" . $unemploy_length . "', 
            benefits = '" . $benefits . "', 
            benefitsType = '" . $benefitsType . "', 
            support = '" . $support . "'
            WHERE leadID = '" . $_SESSION['onboardingID'] . "'"
        );
    } 
    else 
    {
        $scdb->insert('onboarding_unemployed', 
        [
            'leadID' => $_SESSION['onboardingID'],
            'unemploymentLength' => $unemploy_length,
            'benefits' => $benefits,
            'benefitsType' => $benefitsType,
            'support' => $support
        ]);
    }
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
                        <h2 class="card-title"><?php echo $page->title ?></h2>
                        <hr>
                        <label class="control-label">How long have you been unemployed for?</label>
                        <div class="form-group mt-2">
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                <select class="form-control" name="unemploy_length">
                                    <option value="" selected>--- please select ---</option>
                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_ESMType_LOU ORDER BY code ASC");
                                    foreach ($statuses as $stat) { ?>
                                        <option value="<?php echo $stat->code; ?>" <?php echo $unemployment['unemploymentLength'] == $stat->code ? 'selected' : ''; ?>><?php echo $stat->be_display; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group mt-2">
                            <label class="control-label">Are you claiming any benefits?</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                <select class="form-control" name="benefits" id="benefits">
                                    <option value="NULL" selected>--- please select ---</option>
                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_ESMType_BSI ORDER BY code ASC");
                                    foreach ($statuses as $stat) {
                                        ?>
                                        <option value="<?php echo $stat->code; ?>" <?php echo $unemployment['benefits'] == $stat->code ? 'selected' : ''; ?>><?php echo $stat->be_display; ?></option>
                                    <?php } ?>
                                </select>
                                <script>
                                    $("#benefits").change(function () {
                                        if ($(this).val() == 4) {
                                            $("#uc_type").removeClass('hidden');
                                        } else {
                                            $("#uc_type").addClass('hidden');
                                        }
                                        if ($(this).val() == 6) {
                                            $("#ben_other").removeClass('hidden');
                                        } else {
                                            $("#ben_other").addClass('hidden');
                                        }
                                    });
                                </script>
                            </div>

                            <div id="ben_other" <?php echo $unemployment['benefits'] == 6 ? '' : 'class="hidden"'; ?>>
                                <label class="pl-2 mt-4">What benefits are you receiving?</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                    <textarea name="ben_type" class="form-control" rows="4" placeholder="Type of benefit"><?php echo $unemployment['benefitsType']; ?></textarea>
                                </div>
                            </div>

                            <div class="form-group mt-2">
                                <label class="pl-2 mt-4">If you are unemployed and not claiming a benefit, please tell us how you are supporting yourself in the box below</label>
                                <div class="input-group">
                                    <textarea name="support" rows="5" class="form-control"><?php echo $unemployment['support'];?></textarea>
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
