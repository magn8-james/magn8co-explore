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

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-address.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;
$pageTitle = $_SESSION['onboardingID'] == "New" ? "Onboarding Form" : "Edit " . $learner->firstName . " " . $learner->lastName;
$add = $scdb->get_row("SELECT * FROM onboarding_address WHERE leadID = '" . $_SESSION['onboardingID'] . "'", ARRAY_A);
$primary = $add;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $line_1 = isset($_POST['address1']) && !$_POST['homeless'] ? addslashes($_POST['address1']) : "";
    $line_2 = isset($_POST['address2']) && !$_POST['homeless'] ? addslashes($_POST['address2']) : "";
    $line_3 = isset($_POST['address3']) && !$_POST['homeless'] ? addslashes($_POST['address3']) : "";
    $postcode = isset($_POST['postcode']) && !$_POST['homeless'] ? $_POST['postcode'] : "";
    $lengthMonths = isset($_POST['lengthMonths']) && !$_POST['homeless'] ? $_POST['lengthMonths'] : "";
    $lengthYears = isset($_POST['lengthYears']) && !$_POST['homeless'] ? $_POST['lengthYears'] : "";
    // $homeless = isset($_POST['homeless']) ? $_POST['homeless'] : 0;

    $isDifferent = $primary['line1'] != $line_1 || $primary['line2'] != $line_2 || $primary['line3'] != $line_3 || $primary['postcode'] != $postcode || $primary['month'] != $lengthMonths || $primary['year'] != $lengthYears;

    if ($isDifferent) {
        $inserted = $scdb->insert(
            'learner_history',
            [
                'leadID' => $_POST['leadID'],
                'action' => "Updated contact address details",
                'userID' => $auid
            ]
        );
    }

    if ($primary) {
        $scdb->query(
            "UPDATE onboarding_address SET 
            line1 = '" . $line_1 . "', 
            line2 = '" . $line_2 . "', 
            line3 = '" . $line_3 . "', 
            postcode = '" . $postcode . "', 
            month = '" . $lengthMonths . "', 
            year = '" . $lengthYears . "'
            WHERE leadID = '" . $_POST['leadID'] . "'"
        );
    } else {
        $scdb->insert(
            "onboarding_address",
            [
                'leadID' => $_POST['leadID'],
                'line1' => $line_1,
                'line2' => $line_2,
                'line3' => $line_3,
                'postcode' => $postcode,
                'month' => $lengthMonths,
                'year' => $lengthYears
            ]
        );
    }

    $_SESSION['onboardingID'] = $_POST['leadID'];
    $_SESSION['cid'] = $_POST['leadID'];

    header("Location: " . $next);
}

get_header_top(); ?>

<link rel="stylesheet" href="/dist/css/assessment-modern.css">
<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<script src="https://cdn.getaddress.io/scripts/getaddress-autocomplete-1.1.3.min.js"></script>
<?php get_header_end('assessment'); ?>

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
            <input type="hidden" name="leadID" value="<?php echo $_SESSION['onboardingID'] ?>">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title"><?php echo $page->title ?></h2>
                    <hr>
                    <div class="form-group row mt-2">
                        <div class="col-sm-12">
                            <label for="tel" class="control-label"><strong>Address Search</strong></label>
                            <p>Please type in your current address or current postcode in the field below to find your
                                address details.</p>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                <input type="text" class="form-control finder-field" id="findAddress" autocomplete="off" placeholder="Search Address Here...">
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="tel" class="control-label">Address Line 1</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                <input type="text" class="form-control" name="address1" value="<?php echo stripslashes($primary['line1']); ?>" id="formatted_address_0" placeholder="Address Line 1">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="tel" class="control-label">Town</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                <input type="text" class="form-control" name="address2" value="<?php echo stripslashes($primary['line2']); ?>" id="formatted_address_1" placeholder="Address Line 2">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="tel" class="control-label">County</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                <input type="text" class="form-control" name="address3" value="<?php echo stripslashes($primary['line3']); ?>" id="formatted_address_2" placeholder="Address Line 3">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="tel" class="control-label">Postcode *</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                <input type="text" class="form-control" name="postcode" value="<?php echo $primary['postcode']; ?>" id="postcode" placeholder="Postcode" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label class="control-label">When did you move into this address?</label>
                        </div>
                        <div class="col-sm-6">
                            <label for="tel" class="control-label">Month</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                <select class="form-control" name="lengthMonths" id="lengthMonths">
                                    <option value="" selected>--- please select ---</option>
                                    <?php for ($i = 1; $i <= 12; $i++) { ?>
                                        <option value="<?php echo $i; ?>" <?php echo $i == $primary['month'] ? 'selected' : ''; ?>>
                                            <?php echo date("F", strtotime("2023-$i-01")); ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="tel" class="control-label">Year</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                <select class="form-control" name="lengthYears" id="lengthYears">
                                    <option value="" selected>--- please select ---</option>
                                    <?php for ($i = date("Y"); $i >= date("Y", strtotime("-80 years")); $i--) { ?>
                                        <option value="<?php echo $i; ?>" <?php echo $i == $primary['year'] ? 'selected' : ''; ?>><?php echo $i; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="form-group row">
                        <div class="col-sm-12">
                            <label class="control-label">Do you consider yourself to be homeless or affected by housing exclusion?</label>
                            <div class="row col-sm-12">
                                <label class="row col-sm-6 mt-2">
                                    <input type="radio" class="jp-tick" value="1" name="homeless" <?php echo $primary['homeless'] ? 'checked' : ''; ?>>
                                    <span class="ml-1 control-label">Yes</span>
                                </label>
                                <label class="row col-sm-6 mt-2">
                                    <input type="radio" class="jp-tick" value="0" name="homeless" <?php echo !$primary['homeless'] ? 'checked' : ''; ?>>
                                    <span class="ml-1 control-label">No</span>
                                </label>
                            </div>
                        </div>
                    </div> -->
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

<script>
    document.addEventListener("getaddress-autocomplete-address-selected", function(e) {
        console.log(e.address.county);
        $("#formatted_address_2").val(e.address.county);
        $("#findAddress").val("");
    })
    getAddress.autocomplete(
        'findAddress',
        'dtoken_hEDzcyiWMr10upUnneq6u8TdVbjhcjXFa6eqNECF0mWMiIVFSCaxbY1eyhADhPZyvAn5L8YMvvU9H24HKAa8DYra2ZWtLwk9sL_kAdBlERCcAcOwLh9HdJC7lXMr-kmwuNDmScS5mnoKJwAUGooTCfT63avurJC5E21_fnX80wrbEARER566QUZRj2BB1lwYWYSsd2neHs0vMetEJarCYg',
        /*options*/
        {
            output_fields: {
                line_1: 'formatted_address_0',
                town_or_city: 'formatted_address_1',
                county: 'formatted_address_2',
                postcode: 'postcode'
            },
            minimum_characters: 4
        }
    );
    $("#getAddress-autocomplete-container").width("80%")
</script>