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

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-emergency-contact.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;
$pageTitle = $_SESSION['onboardingID'] == "New" ? "Onboarding Form" : "Edit " . $learner->firstName . " " . $learner->lastName;

$contact = $scdb->get_row("SELECT * FROM onboarding_emergency_contact WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	if ($_POST['useAddress'] == "Same") {
		$addressResult = $scdb->get_row("SELECT * FROM onboarding_address WHERE leadID = " . $_SESSION['onboardingID']);
		$address1 = isset($addressResult->line1) ? $addressResult->line1 : "";
		$address2 = isset($addressResult->line2) ? $addressResult->line2 : "";
		$address3 = isset($addressResult->line3) ? $addressResult->line3 : "";
		$addressPostcode = isset($addressResult->postcode) ? $addressResult->postcode : "";
	} else {
		$address1 = isset($_POST['address1_3']) ? addslashes($_POST['address1_3']) : "";
		$address2 = isset($_POST['address2_3']) ? addslashes($_POST['address2_3']) : "";
		$address3 = isset($_POST['address3_3']) ? addslashes($_POST['address3_3']) : "";
		$addressPostcode = isset($_POST['postcode_3']) ? addslashes($_POST['postcode_3']) : "";
	}

	$ec_first_name = isset($_POST['ec_first_name']) ? addslashes($_POST['ec_first_name']) : "";
	$ec_last_name = isset($_POST['ec_last_name']) ? addslashes($_POST['ec_last_name']) : "";
	$ec_tel = isset($_POST['ec_tel']) ? addslashes($_POST['ec_tel']) : "";
	$ec_status = isset($_POST['ec_status']) ? addslashes($_POST['ec_status']) : "";

	$isDifferent = $contact['firstName'] != $ec_first_name || $contact['lastName'] != $ec_last_name || $contact['line1'] != $address1 || $contact['line2'] != $address2 || $contact['line3'] != $address3 || $contact['postcode'] != $addressPostcode || $contact['tel'] != $ec_tel || $contact['relationship'] != $ec_status;

	if ($isDifferent) {
		$inserted = $scdb->insert(
			'learner_history',
			[
				'leadID' => $cus['ID'],
				'action' => "Updated Emergency Contact Details",
				'userID' => $auid
			]
		);
	}

	if ($contact) {
		$scdb->query(
			"UPDATE onboarding_emergency_contact SET 
			firstName = '" . $ec_first_name . "', 
			lastName = '" . $ec_last_name . "', 
			line1 = '" . $address1 . "', 
			line2 = '" . $address2 . "', 
			line3 = '" . $address3 . "', 
			postcode = '" . $addressPostcode . "', 
			tel = '" . $ec_tel . "', 
			relationship = '" . $ec_status . "' 
			WHERE leadID = '" . $_SESSION['onboardingID'] . "';"
		);
	} else {
		$scdb->insert(
			'onboarding_emergency_contact',
			[
				'leadID' => $_SESSION['onboardingID'],
				'firstName' => $ec_first_name,
				'lastName' => $ec_last_name,
				'line1' => $address1,
				'line2' => $address2,
				'line3' => $address3,
				'postcode' => $addressPostcode,
				'tel' => $ec_tel,
				'relationship' => $ec_status
			]
		);
	}
	header("Location: " . $next);
}

get_header_top(); ?>
<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>

<link rel="stylesheet" href="/dist/css/assessment-modern.css">
<?php get_header_end('assessment');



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
				<div class="card-body">
					<h2 class="card-title"><?php echo $page->title ?></h2>
					<hr>
					<div class="form-group row mt-2">
						<div class="col-sm-6">
							<label for="first_name" class="col-sm-12 control-label">First Name*</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
								<input type="text" name="ec_first_name" class="form-control" id="ec_first_name" value="<?php echo $contact['firstName']; ?>" placeholder="First Name" required>
							</div>
						</div>
						<div class="col-sm-6">
							<label for="last_name" class="col-sm-12 control-label">Last Name*</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
								<input type="text" name="ec_last_name" class="form-control" id="ec_last_name" value="<?php echo $contact['lastName']; ?>" placeholder="Last Name" required>
							</div>
						</div>
					</div>

					<div class="form-group row">
						<div class="col-sm-6">
							<label for="useAddress" class="col-sm-12 control-label">Which address do you want to use?</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
								<select class="form-control" name="useAddress" id="useAddress">
									<option value="Same" selected>Use Same Address</option>
									<option value="Different">Use Different Address</option>
								</select>
							</div>
						</div>
					</div>
					<script>
						$('[name=useAddress]').on('change', function() {
							if ($(this).val() == "Same") {
								$('#addressArea').addClass('hidden');
							} else {
								$('#addressArea').removeClass('hidden');
							}
						});
					</script>

					<div id="addressArea" class="hidden">
						<div class="form-group mt-4">
							<label for="tel" class="control-label"><strong>Address Search</strong></label>
							<p>Please type in your current address or current postcode in the field below to find your address details.</p>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
								<input type="text" class="form-control" id="txtAddressSearchSeparateField_3" class="finder-field" onfocus="hideHintSeparateField();" onblur="showHintSeparateField()" autocomplete="off" placeholder="Search Address Here...">
							</div>
						</div>

						<div class="form-group row">
							<div class="col-sm-6">
								<label for="tel" class="control-label">Address Line 1</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
									<input type="text" class="form-control" name="address1_3" value="<?php echo $contact['line1']; ?>" id="txtLine1SeparateField_3" placeholder="Address Line 1">
								</div>
							</div>
							<div class="col-sm-6">
								<label for="tel" class="control-label">Address Line 2</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
									<input type="text" class="form-control" name="address2_3" value="<?php echo $contact['line2']; ?>" id="txtTownSeparateField_3" placeholder="Address Line 2">
								</div>
							</div>
						</div>
						<div class="form-group row">
							<div class="col-sm-6">
								<label for="tel" class="control-label">Address Line 3</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
									<input type="text" class="form-control" name="address3_3" value="<?php echo $contact['line3']; ?>" id="txtCountySeparateField_3" placeholder="Address Line 3">
								</div>
							</div>
							<div class="col-sm-6">
								<label for="tel" class="control-label">Postcode *</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
									<input type="text" class="form-control" name="postcode_3" value="<?php echo $contact['postcode']; ?>" id="txtPostcodeSeparateField_3" placeholder="Postcode">
								</div>
							</div>
						</div>
					</div>

					<div class="form-group row">
						<div class="col-sm-6">
							<label for="email_address" class="col-sm-12 control-label">Contact Tel</label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
								<input type="tel" name="ec_tel" class="form-control" id="ec_tel" value="<?php echo $contact['tel']; ?>" placeholder="Contact Tel">
							</div>
						</div>
						<div class="col-sm-6">
							<div class="col-sm-12 p-0">
								<label for="userlevel" class="col-sm-12 control-label">Relationship to you</label>
								<div class="input-group">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
									<select class="form-control" name="ec_status" id="ec_status">
										<option value="" selected>--- please select ---</option>
										<?php $ec_statuses = $scdb->get_results("SELECT * FROM relationship_statuses ORDER BY ID ASC");
										foreach ($ec_statuses as $ec_status) {
										?>
											<option value="<?php echo $ec_status->ID; ?>" <?php echo $ec_status->ID == $contact['relationship'] ? 'selected' : ''; ?>><?php echo $ec_status->status; ?></option>
										<?php } ?>
									</select>
								</div>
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
		<p>Please provide the contact details of one person we may contact on your behalf in an emergency.</p>
		<p>All fields marked with a * are mandatory</p>
	</div>
</div>
</div>

<?php get_footer(); ?>

<script src="/dist/js/pca.js"></script>
<script src="/dist/js/pca_2.js"></script>
<script src="/dist/js/pca_3.js"></script>
<script src="/dist/js/pca_4.js"></script>