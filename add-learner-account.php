<?php
include 'load.php';

$_lead = $_GET['lead'];
if($_lead) {
	$_SESSION['leadID'] = $_lead;
	header('Location: add-learner-account.php');
} elseif($_SESSION['leadID']) {
	$lead = $scdb->get_row("SELECT * FROM leads WHERE ID = $_SESSION[leadID]", ARRAY_A);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_user'] == 'add_user') {

    $firstName = clean($_POST['first_name']);
    $lastName = clean($_POST['last_name']);
    $email = clean($_POST['email_address']);

    $createAccount = !!$_POST['start_assessment'];

	$password = generatePassword();

	if($scdb->insert('accounts', [
		'firstName' => $firstName,
		'lastName' => $lastName,
		'emailAddress' => $email,
		'password' => password_hash($password, PASSWORD_BCRYPT),
		'roleID' => 1,
		'active' => 1
	])) {
		$ID = $scdb->getInsert_Id();

        $mailer = include 'inc/mailer.php';

		$mailer->AddAddress($email, "$firstName $lastName");
		$mailer->Subject = "Welcome to VSS!";
		$mailer->Body = "<p>Here is your password for VSS: $password</p>";

		if($mailer->send()) {
			if($createAccount) {
				header('Location: init-assessment.php?id=' . $ID . "&lead=" . $lead['ID']);
			} else {
				header("Location: view-learners.php");
			}
		}
	}
}
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<body class="horizontal-nav skin-megna fixed-layout">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>
<div class="preloader">
	<div class="loader">
		<div class="loader__figure"></div>
		<p class="loader__label">Add Learner</p>
	</div>
</div>

<div id="main-wrapper">
    <?php
    get_topbar();
    get_leftbar();
    ?>
	<div class="page-wrapper">
		<div class="container-fluid">
			<div class="row page-titles">
				<!--- BREADCUMBS --->
				<div class="col-md-5 align-self-center">
					<h2 class="text-themecolor w600">Add Learner Account</h2>
				</div>
				<div class="col-md-7 align-self-center text-right">
					<div class="d-flex justify-content-end align-items-center">
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="index.php">Home</a></li>
							<li class="breadcrumb-item"><a href="all-learners.php">View Learners</a></li>
							<li class="breadcrumb-item active">Add New Learner</li>
						</ol>
					</div>
				</div>
			</div>

			<!--- PAGE CONTENT --->
			<div class="row">
				<div class="col-12 col-md-8">
					<div class="card">
						<div class="card-body">
							<h4 class="card-title section_title">Learner Details</h4>
							<form class="form-horizontal p-t-20" method="post">
								<div class="form-group row">
									<div class="col-sm-6">
										<label for="first_name" class="col-sm-12 control-label">First Name*</label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
											<input type="text" name="first_name" class="form-control" id="first_name" placeholder="First Name" required value="<?php echo $lead['firstName'];?>">
										</div>
									</div>
									<div class="col-sm-6">
										<label for="last_name" class="col-sm-12 control-label">Last Name*</label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
											<input type="text" name="last_name" class="form-control" id="last_name" placeholder="Last Name" required value="<?php echo $lead['lastName'];?>">
										</div>
									</div>
								</div>

								<div class="form-group row">
									<div class="col-sm-6">
										<label for="email_address" class="col-sm-12 control-label">Email</label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="icon-envelope"></i></span></div>
											<input type="email" name="email_address" class="form-control" id="Email Address" placeholder="Email Address" required value="<?php echo $lead['emailAddress'];?>">
										</div>
									</div>
								</div>


								<div class="form-group mb-5">
									<label class="mt-3">
										Do you want to go through the full assessment with this new account?
										<span class="d-block bold">NOTE: This will still send the user an email about their new account!</span>
									</label>
									<div class="ml-2 col-sm-12 col-md-6 mt-3">
										<div>
											<input type="radio" class="jp-tick" value="1" name="start_assessment"> <span class="control-label ml-2">Yes</span>
										</div>
										<div>
											<input type="radio" class="jp-tick" value="0" name="start_assessment"> <span class="control-label ml-2">No</span>

										</div>
									</div>
								</div>

								<div class="form-group row mb-5">
									<div class="col-sm-9">
										<button type="submit" name="add_user" value="add_user" class="btn btn-info btn-lg waves-effect waves-light">Add Account</button>
										<a href="view-users.php">
											<button type="button" class="btn btn-danger btn-lg">Cancel</button>
										</a>
									</div>
								</div>


							</form>
						</div>
					</div>
				</div>
				<div class="col-12 col-md-4">
					<div class="card bg-dark">
						<div class="card-body">
							<h3>Information</h3>
							<p>To add a new learner account to the system, fill in the form to the left.</p>
							<p>You will also be able to select whether to take this learner through the full onboarding process or not at the bottom of the form.</p>
							<p>This will automatically send the email address provided with a login link and password for the learner portal.</p>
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
<script src="dist/js/pca_2.js"></script>
<script src="dist/js/pca_3.js"></script>
<script src="dist/js/pca_4.js"></script>
<script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
<script>
    $(function () {
        $('.dropify').dropify();

    });
</script>
<!-- ============================================================== -->
<!-- This page plugins -->
<!-- ============================================================== -->
</body>

</html>