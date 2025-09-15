<?php
include 'load.php';
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
	<!-- END OF PAGE HEAD FILES -->
	<?php get_header_end(); ?>
	<div class="preloader">
		<div class="loader">
			<div class="loader__figure"></div>
			<p class="loader__label">Portal Users</p>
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
						<h2 class="text-themecolor w600"><b>View Users</b></h2>
					</div>
					<div class="col-md-7 align-self-center text-right">
						<div class="d-flex justify-content-end align-items-center">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="view-users.php">Home</a></li>
								<li class="breadcrumb-item active">View Users</li>
							</ol>
							<a href="add-account.php">
								<button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fas fa-user-plus"></i> Add Account</button>
							</a>
						</div>
					</div>
				</div>

				<!--- PAGE CONTENT --->
				<div class="row">
					<div class="col-12 col-md-12">
						<div class="card">
							<div class="card-body">
								<div class="col-12 pl-4">
									<h4 class="card-title">Portal Users</h4>
									<h6 class="card-subtitle">View and Edit users</h6>
								</div>

								<div class="row" style="background: #edf1f5;padding: 10px;">
									<div class="col-12 col-md-4">
										<select onchange="location = this.options[this.selectedIndex].value;" class="form-control">
											<option value="view-accounts.php?role=all">All</option>
											<?php
											$deps = $scdb->get_results("SELECT * FROM roles WHERE ID != 1 ORDER BY displayName ASC");
											foreach ($deps as $dep) {
											?>
												<option value="view-accounts.php?role=<?php echo $dep->ID; ?>" <?php echo $_GET['role'] == $dep->ID ? 'selected' : ''; ?>>
													<?php echo $dep->displayName; ?>
												</option>
											<?php } ?>
										</select>
									</div>
								</div>

								<div class="table-responsive mt-40">
									<table id="example" class="table display table-bordered table-striped">
										<thead>
											<tr>
												<th>Name</th>
												<th>Password</th>
												<th>MFA</th>
												<th>User Type</th>
												<th>Email Address</th>
												<th>Active</th>
												<th>Create Date</th>
												<th>Tools</th>
											</tr>
										</thead>
										<tbody>
											<?php
											//$a = is_numeric($_GET['role']) ? "AND a.roleID = $_GET[role]" : '';

											$roleFilter = '';
											if (isset($_GET['role']) && $_GET['role'] !== 'all' && is_numeric($_GET['role'])) {
												$roleFilter = "WHERE ar.roleID = " . intval($_GET['role']);
											}

											$users = $scdb->get_results("
												SELECT DISTINCT a.* 
												FROM accounts a
												LEFT JOIN account_roles ar ON ar.accountID = a.ID
												$roleFilter
												ORDER BY a.firstName ASC
											", ARRAY_A);

											foreach ($users as $user) {
												$roles = $scdb->get_col("SELECT r.displayName FROM account_roles ar LEFT JOIN roles r ON r.ID = ar.roleID WHERE ar.accountID = $user[ID]");

												if (in_array("Learner", $roles))
													continue;
												if (!$roles) {
													$roles = [$scdb->get_var("SELECT displayName FROM roles WHERE ID = " . $user['roleID'])];
												}
											?>
												<tr>
													<td>
														<?php echo $user['firstName'] . " " . $user['lastName']; ?>
													</td>
													<td><i class="fa fa-unlock-alt fa-lg"></i> <a href="reset-account-password.php?uid=<?php echo $user['ID']; ?>">reset
															password</a></td>
													<td><i class="fa fa-unlock-alt fa-lg"></i> <a
															href="reset-mfa.php?puid=<?php echo $user['ID']; ?>">Reset
															MFA Selection</a>
													</td>
													<td>
														<?php echo join(",<br>", $roles); ?>
													</td>
													<td><a href="mailto:<?php echo $user['emailAddress']; ?>" target="_blank">
															<?php echo $user['emailAddress']; ?>
														</a></td>
													<td>
														<?php if ($user['active'] == 1) {
															$active = 'active';
															$color = "color:green;";
														} else {
															$active = 'deactivated';
															$color = "color:red;";
														} ?> <span style="<?php echo $color; ?>">
															<?php echo $active; ?>
														</span>
													</td>
													<td>
														<?php echo date('d-m-Y', strtotime($user['createdAt'])); ?>
													</td>
													<td>
														<a href="edit-account.php?id=<?php echo $user['ID']; ?>" title="edit profile">
															<i class="fas fa-pencil-alt fa-lg"></i>
														</a>
														&nbsp;&nbsp;
														<?php
														if ($aul == 1) {
														?>
															<a href="toggle-account.php?id=<?php echo $user['ID']; ?>" title="Toggle Account">
																<?php if ($user['active']) { ?>
																	<i class="fas fa-ban fa-lg" style="color: red;cursor: pointer;"></i>
																<?php } else { ?>
																	<i class="fas fa-check-circle fa-lg" style="color: #9fc51a;cursor: pointer;"></i>
																<?php } ?>
															</a>
															&nbsp;&nbsp;
														<?php
														}
														?>

														<a href="tutor-documents.php?id=<?php echo $user['ID']; ?>" title="upload document">
															<i class="fas fa-upload fa-lg"></i>
														</a>
													</td>
													<!--												<td></td>-->
												</tr>
											<?php } ?>

										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>


		<footer class="footer">
			<?php include("inc/footer-text.php"); ?>
		</footer>
	</div>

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
	<!--morris JavaScript -->
	<script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
	<script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
	<script>
		$(function() {
			$('#example').DataTable({
				"order": [
					[0, 'asc']
				],
				"displayLength": 25,
			});
		});
	</script>
</body>

</html>