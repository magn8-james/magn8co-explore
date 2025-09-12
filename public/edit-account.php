<?php
include 'load.php';

$account = $scdb->get_row("SELECT * FROM accounts WHERE ID = $_GET[id]", ARRAY_A);
$myCentres = $scdb->get_col("SELECT centreID FROM account_assessment_centres WHERE accountID = $_GET[id]");
$myRoles = $scdb->get_col("SELECT roleID FROM account_roles WHERE accountID = $_GET[id]");

$accountID = $account['ID'];
if (!$account) {
	die("Could nto ifnd account");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_user'] == 'add_user') {

	$scdb->query("UPDATE accounts SET firstName = '" . preg_replace('/\s+/', '', addslashes($_POST['first_name'])) . "', lastName = '" . preg_replace('/\s+/', '', addslashes($_POST['last_name'])) . "', emailAddress = '" . preg_replace('/\s+/', '', addslashes($_POST['email_address'])) . "', telephone = '" . preg_replace('/\s+/', '', addslashes($_POST['tel'])) . "', roleID = 0 WHERE ID = $accountID");

	$scdb->query("DELETE FROM account_assessment_centres WHERE accountID = $accountID");
	$scdb->query("DELETE FROM account_roles WHERE accountID = $accountID");

	foreach ($_POST['centres'] as $centre) {
		$scdb->insert('account_assessment_centres', [
			'accountID' => $accountID,
			'centreID' => $centre
		]);
	}

	foreach ($_POST['roles'] as $role) {
		$scdb->insert('account_roles', [
			'accountID' => $accountID,
			'roleID' => $role
		]);
	}


	header('Location: view-accounts.php');
}
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
	<!-- END OF PAGE HEAD FILES -->
	<?php get_header_end(); ?>
	<div class="preloader">
		<div class="loader">
			<div class="loader__figure"></div>
			<p class="loader__label">Add User</p>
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
						<h2 class="text-themecolor w600">Edit Account</h2>
					</div>
					<div class="col-md-7 align-self-center text-right">
						<div class="d-flex justify-content-end align-items-center">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item"><a href="view-accounts.php">View Accounts</a></li>
								<li class="breadcrumb-item active">Edit Account</li>
							</ol>
						</div>
					</div>
				</div>

				<!--- PAGE CONTENT --->
				<div class="row">
					<div class="col-12 col-md-8">
						<div class="card">
							<div class="card-body">
								<h4 class="card-title">Account Details</h4>
								<form class="form-horizontal p-t-20" method="post">
									<div class="form-group row">
										<div class="col-sm-6">
											<label for="first_name" class="col-sm-3 control-label">First Name*</label>
											<div class="input-group">
												<div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
												<input type="text" name="first_name" class="form-control" id="first_name" value="<?php echo $account['firstName']; ?>" placeholder="First Name" required>
											</div>
										</div>
										<div class="col-sm-6">
											<label for="last_name" class="col-sm-3 control-label">Last Name*</label>
											<div class="input-group">
												<div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
												<input type="text" name="last_name" class="form-control" id="last_name" value="<?php echo $account['lastName']; ?>" placeholder="Last Name" required>
											</div>
										</div>
									</div>

									<div class="form-group row">
										<div class="col-sm-6">
											<label for="email_address" class="col-sm-3 control-label">Email</label>
											<div class="input-group">
												<div class="input-group-prepend"><span class="input-group-text"><i class="icon-envelope"></i></span></div>
												<input type="email" name="email_address" class="form-control" id="Email Address" value="<?php echo $account['emailAddress']; ?>" placeholder="Email Address">
											</div>
										</div>
										<div class="col-sm-6">
											<label for="email_address" class="control-label">Telephone</label>
											<div class="input-group">
												<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
												<input type="tel" name="tel" class="form-control" id="tel" value="<?php echo $account['telephone']; ?>" placeholder="Telephone">
											</div>
										</div>
									</div>
							</div>
						</div>

						<div class="card">
							<div class="card-body">
								<h4 class="card-title">Roles</h4>
								<h6 class="card-subtitle">Choose which roles the user has</h6>
								<div class="d-flex flex-wrap">
									<?php
									$levels = $scdb->get_results("SELECT * FROM roles ORDER BY ID ASC", ARRAY_A);
									foreach ($levels as $level) { ?>
										<div class="col-4">
											<label class="row align-items-center mt-4">
												<div class="col-2 text-center">
													<input type="checkbox" name="roles[]" class="jp-tick" value="<?php echo $level['ID']; ?>" <?php echo in_array($level['ID'], $myRoles) || $level['ID'] == $account['roleID'] ? 'checked' : ''; ?>>
												</div>
												<div class="col-9">
													<span class="control-label"><?php echo $level['displayName']; ?></span>
												</div>
											</label>
										</div>
									<?php } ?>
								</div>
							</div>
						</div>

						<!-- <div class="card">
							<div class="card-body">
								<h4 class="card-title">Assessment Centres</h4>
								<h6 class="card-subtitle">Choose which centres the user can access. You can select multiples or single.</h6>
								<div class="d-flex flex-wrap">
									<?php
									$centres = $scdb->get_results("SELECT * FROM assessment_centres WHERE active = 1 ORDER BY name ASC;", ARRAY_A);
									foreach ($centres as $dep) { ?>
										<div class="col-4">
											<label class="row align-items-center mt-4">
												<div class="col-2 text-center">
													<input type="checkbox" name="centres[]" class="jp-tick" value="<?php echo $dep['ID']; ?>" <?php echo in_array($dep['ID'], $myCentres) ? 'checked' : ''; ?>>
												</div>
												<div class="col-9">
													<span class="control-label"><?php echo $dep['name']; ?></span>
												</div>
											</label>
										</div>
									<?php } ?>
								</div>
							</div>
						</div> -->
						<div class="form-group row mb-5">
							<div class="col-sm-9">
								<button type="submit" name="add_user" value="add_user" class="btn btn-info btn-lg waves-effect waves-light">Edit Account</button>
								<a href="view-accounts.php">
									<button type="button" class="btn btn-danger btn-lg">Cancel</button>
								</a>
							</div>
						</div>
						</form>
					</div>
					<div class="col-12 col-md-4">
						<div class="card bg-dark">
							<div class="card-body">
								<h3>Information</h3>
								<p>To edit an account on the front-end system, fill in the details to the left, choose their respective user level and which centres they can access.</p>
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
	<!-- ============================================================== -->
	<!-- This page plugins -->
	<!-- ============================================================== -->
	<script>
		$(document).ready(function() {
			function setupPhoneValidation(inputId) {
				$(inputId).on('keypress', function(e) {
					var regex = new RegExp("^[0-9+]$");
					var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);

					if (!regex.test(str)) {
						e.preventDefault();
						$(this).css('border-color', 'red');

						if (!$(this).next('.error-msg').length) {
							$(this).after('<div class="error-msg" style="color: red;">&emsp;Invalid character</div>');
						}

						setTimeout(() => {
							$(this).css('border-color', '');
							$('.error-msg').remove();
						}, 2000);
					}
				});
			}

			setupPhoneValidation('#tel');
		});
	</script>
</body>

</html>