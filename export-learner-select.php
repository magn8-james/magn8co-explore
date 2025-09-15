<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$cus = getCustomer();
?>

<body style="background:#a2c1e2;">

	<h3 class="text-center">Select Documents to Export with: <?php echo $cus['firstName'] . ' ' . $cus['lastName']; ?></h3>
	<h4 class="text-center">Make sure the Documents are PDFs</h4>
	<form method="post" action="export-learner.php?id=<?php echo $id; ?>">
		<div class="row mt-4">
			<form method="post" action="export-learner.php?id=<?php echo $id; ?>">
				<table id="documents-table" class="table table-striped">
					<thead>
						<tr>
							<th>Export</th>
							<th>Document</th>
							<th>Type</th>
							<th>Uploaded By</th>
							<th>Date</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$docs = $scdb->get_results("SELECT * FROM learner_docs WHERE leadID = '" . $cus['ID'] . "' AND active = 1;");
						foreach ($docs as $doc) {
							$fileType = $scdb->get_row("SELECT type FROM file_types WHERE ID = " . $doc->fileType . ";")->type;
						?>
							<tr>
								<td><input type="checkbox" class="jp-tick" name="document_<?php echo $doc->ID; ?>" value="1" /></td>
								<td><?php echo $doc->displayName; ?></td>
								<td><?php echo $fileType; ?></td>
								<td><?php
									$users = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '" . $doc->agentID . "'", ARRAY_A)[0];
									if ($users) {
										$username = $users['firstName'] . " " . $users['lastName'];
										echo $username;
									} else {
										echo $cus['firstName'] . " " . $cus['lastName'];
									} ?>
								</td>
								<td><?php echo date('d/m/Y', strtotime($doc->uploadDate)); ?></td>
							</tr>
						<?php } ?>
					</tbody>
				</table>
				<div class="col-5"></div>
				<button type="submit" name="exportLearner" class="mt-4 btn-primary btn-md btn" value="exportLearner">Export Learner</button>
			</form>
		</div>
	</form>


	<script src="assets/node_modules/popper/popper.min.js"></script>
	<script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
	<script>
		$("[data-toggle=tooltip").tooltip();
	</script>
</body>