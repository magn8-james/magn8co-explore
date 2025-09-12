<div class="row mt-4">
	<div class="col-4">
		<div class="card">
			<div class="card-body">
				<h4 class="card-title section_title"><i class="fas fa-id-badge mr-3"></i> Contact Details</h4>
				<h4 class="mt-3"><strong><?php echo $funderName; ?></strong></h4>
				<h4 class="mt-3"><strong><?php echo $fun['sofIdentification']; ?></strong></h4>
				<?php
				if ($fun['sofLocations'] != '') {
				?>
					<p class="mt-3">
						<i class="fas fa-home"></i> <strong>Funding Locations</strong> <br>
						<?php
						$locs = unserialize($fun['sofLocations']);
						for ($i = 0; $i < count($locs); $i++) {
							if ($i > 0) {
								echo ", <br>";
							}
							echo $locs[$i];
						}
						?>
					</p>
				<?php
				}
				?>
			</div>
		</div>

		<div class="card">
			<div class="card-body">
				<h4 class="card-title section_title"><i class="fas fa-pound-sign mr-3"></i> Contract Details</h4>
				<strong class="mr-3">Initial Contract Value: </strong> &pound;<?php echo number_format($fun['contract_value']); ?><br>
				<strong class="mr-3">Total Contract Value: </strong> &pound;<?php echo number_format($total_contract_value); ?><br>
				<strong class="mr-3">Contract Length: </strong> <?php echo $fun['contract_length']; ?> months<br>
				<strong class="mr-3">Contract Start Date: </strong> <?php echo strtotime($fun['start_date']) > 0 ? date('jS M Y', strtotime($fun['start_date'])) : 'N/A'; ?><br>

				<strong class="mr-3">Low Wage Threshold: </strong> &pound;<?php echo number_format($fun['low_wage_threshold']); ?><br>
				<strong class="mr-3">Benefit Amount (single): </strong> &pound;<?php echo number_format($fun['benefit_amount_single']); ?><br>
				<strong class="mr-3">Benefit Amount (joint): </strong> &pound;<?php echo number_format($fun['benefit_amount_joint']); ?><br>
				<strong class="mr-3">Delivery Type: </strong><?php echo $fun['deliveryType']; ?><br>
				<a href="get-funder.php?id=<?php echo $fid; ?>&target=edit" title="Edit Funder">
					<button type="button" class="btn btn-info waves-effect waves-light mt-3 mr-3">Edit Funder</button>
				</a>
				<?php
				$docCheck = $scdb->get_results("SELECT * FROM funder_contract WHERE fid = '" . $fid . "'", ARRAY_A)[0];
				if (!$docCheck) {
				?>
					<a href="add-funding-contract.php">
						<button type="button" class="btn btn-info waves-effect waves-light mt-3">Upload Contract</button>
					</a>
				<?php
				} else {
				?>
					<a href="uploaded_docs/<?php echo $docCheck['docName']; ?>" target="_blank">
						<button type="button" class="btn btn-info waves-effect waves-light mt-3">View Contract</button>
					</a>
				<?php
				}
				?>
			</div>
		</div>

		<div class="card">
			<div class="card-body">
				<h4 class="card-title section_title"><i class="fas fa-user mr-3"></i> Contract Manager</h4>
				<small class="mt-3">Below is the internal employee tasked with the management of this funding region.</small>
				<?php $user = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '" . $fun['intID'] . "'", ARRAY_A)[0]; ?>
				<h4 class="mt-3"><strong><?php echo $user['firstName'] . " " . $user['lastName']; ?></strong></h4>
			</div>
		</div>

		<div class="card">
			<div class="card-body">
				<h4 class="card-title section_title"><i class="fas fa-user mr-3"></i> Privacy Statement</h4>
				<small class="mt-3">Below is the extra privacy statement added to the learner enrollment forms for this funding region.</small>
				<p class="mt-3"><?php echo $fun['privacy_policy']; ?></p>
			</div>
		</div>
	</div>

	<div class="col-8">
		<div class="card">
			<div class="card-body">
				<h4 class="card-title section_title"><i class="fas fa-pound-sign mr-3"></i> Funding Windows</h4>
				<?php
				$fwcnt = $scdb->get_var("SELECT SUM(window_value) FROM funding_windows WHERE fid = '" . $fid . "'");
				$available = $fun['contract_value'] - $fwcnt;
				if ($available > 0) {
				?>
					<div class="row col-12 align-items-center">
						<div class="col-9 fail_bg">
							You have &pound;<?php echo number_format($total_contract_value, 2); ?> remaining that needs to be assigned to a funding window.
						</div>
						<div class="col-3 text-right">
							<a href="add-new-funding-window.php">
								<button type="button" class="btn btn-info waves-effect waves-light">Add Window</button>
							</a>
						</div>
					</div>
				<?php
				} else {
				?>
					<div class="more_bg">
						All funding is assigned to a funding window.
					</div>
				<?php
				}
				?>

				<table id="example" class="table display table-bordered table-striped">
					<thead>
						<tr>
							<th>Start Date</th>
							<th>End Date</th>
							<th>Assigned Funding Amount</th>
							<th>Tools</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$funws = $scdb->get_results("SELECT * FROM funding_windows WHERE fid = '" . $fid . "'");
						foreach ($funws as $funw) {
						?>
							<tr>
								<td><?php echo date('jS M Y', strtotime($funw->start_date)); ?></td>
								<td><?php echo date('jS M Y', strtotime($funw->end_date)); ?></td>
								<td>&pound;<?php echo number_format($funw->window_value, 2); ?></td>
								<td><a href="edit-funding-window.php?id=<?php echo $funw->ID; ?>" title="Edit Funding Window"><i class="fas fa-pencil-alt fa-lg"></i></a></td>
							</tr>
						<?php
						}
						?>
					</tbody>
				</table>
			</div>
		</div>


		<div class="col-13">
			<div class="card">
				<div class="card-body">
					<h4 class="card-title section_title"><i class="fas fa-pound-sign mr-3"></i> Funding Sub-Categories</h4>
					<?php
					$fwcnt = $scdb->get_var("SELECT SUM(window_value) FROM funding_windows WHERE fid = '" . $fid . "'");
					$total_assigned = $scdb->get_var("SELECT SUM(value) FROM funding_categories WHERE fid = '" . $fid . "'");
					$available = $total_contract_value - $total_assigned;
					$categories = $scdb->get_results("SELECT * FROM funder_categories fc WHERE active = 1 AND NOT EXISTS (SELECT 1 FROM funding_categories fcat WHERE fcat.catID = fc.ID AND fcat.fid = '$fid')");

					if ($available > 0) { ?>
						<div class="row col-12 align-items-center">
							<div class="col-12 fail_bg">
								You have &pound;<?php echo number_format($available, 2); ?> remaining that can be assigned to a funding sub-category.
							</div>
						</div>
						<?php if (count($categories) > 0) {
						?>
							<form method="POST" action="">
								<div class="form-row align-items-center">
									<div class="form-group col-md-5 mt-2 mb-1">
										<label for="subCategory">Select Sub-Category</label>
										<select id="subCategory" name="subCategory" class="form-control">
											<?php
											foreach ($categories as $category) {
												echo "<option value='{$category->ID}'>{$category->status}</option>";
											}
											?>
										</select>
									</div>
									<div class="form-group col-md-5 mt-2 mb-1">
										<label for="amount">Assign Amount</label>
										<input type="number" id="amount" name="amount" class="form-control" required max="<?php echo $available; ?>">
									</div>
									<input type="hidden" name="fid" value="<?php echo $fid; ?>">
									<div class="form-group col-md-2 mt-2 mb-1">
										<label>&nbsp;</label>
										<button type="submit" class="btn btn-info btn-block" name="assign_subcategory">Assign</button>
									</div>
								</div>
							</form>

						<?php
						}
					} else {
						?>
						<div class="more_bg">
							All funding is assigned to a funding window or sub-category.
						</div>
					<?php
					}
					?>

					<table id="examples" class="table display table-bordered table-striped">
						<thead>
							<tr>
								<th>Date assigned</th>
								<th>Sub-Category</th>
								<th>Assigned Funding Amount</th>
								<th>Tools</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$funCats = $scdb->get_results("SELECT fcat.*, fc.status as category_name, fcat.value as assigned_value, fcat.catID FROM funding_categories fcat 
										JOIN funder_categories fc ON fcat.catID = fc.ID WHERE fcat.fid = '" . $fid . "'");
							foreach ($funCats as $funCat) {
								$dateAssigned = date('jS M Y', strtotime($funCat->date));
							?>
								<tr>
									<td><?php echo $dateAssigned; ?></td>
									<td><?php echo $funCat->category_name; ?></td>
									<td>&pound;<?php echo number_format($funCat->assigned_value, 2); ?></td>
									<td>
										<a href="#" data-toggle="modal" data-target="#editSubCategoryModal" data-id="<?php echo $funCat->ID; ?>" data-value="<?php echo $funCat->assigned_value; ?>" title="Edit Funding Category">
											<i class="fas fa-pencil-alt fa-lg"></i>
										</a>
										<?php
										if ($aul == 1) {
										?>
											<a href="#" data-toggle="modal" data-target="#deleteSubCategoryModal" data-id="<?php echo $funCat->ID; ?>" data-value="<?php echo $funCat->assigned_value; ?>" data-catid="<?php echo $funCat->catID; ?>" title="Delete Funding Category"><i class="fas fa-trash-alt fa-lg" style="color: red;"></i></a>
										<?php
										}
										?>
									</td>
								</tr>
							<?php
							}
							?>
						</tbody>
					</table>


				</div>
			</div>
		</div>


	</div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editSubCategoryModal" tabindex="-1" role="dialog" aria-labelledby="editSubCategoryModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="editSubCategoryModalLabel">Edit Assigned Value</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form method="POST" action="">
				<div class="modal-body">
					<div class="form-group">
						<label for="editAmount">Assign Amount</label>
						<input type="number" id="editAmount" name="edit_amount" class="form-control" required>
					</div>
					<input type="hidden" id="editSubCategoryId" name="edit_sub_category_id">
					<input type="hidden" id="editFid" name="edit_fid" value="<?php echo $fid; ?>">
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-info" name="update_subcategory">Save changes</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteSubCategoryModal" tabindex="-1" role="dialog" aria-labelledby="deleteSubCategoryModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="deleteSubCategoryModalLabel">Delete Assigned Value</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form method="POST" action="">
				<div class="modal-body">
					<div class="form-group">
						<label for="reassignSubCategory">Reassign Amount to another Sub-Category (optional)</label>
						<select id="reassignSubCategory" name="reassign_sub_category" class="form-control">
							<option value="">Select Sub-Category</option>
						</select>
					</div>
					<input type="hidden" id="deleteSubCategoryId" name="delete_sub_category_id">
					<input type="hidden" id="deleteAssignedValue" name="delete_assigned_value">
					<input type="hidden" id="deleteCatID" name="delete_cat_id">
					<input type="hidden" id="deleteFid" name="delete_fid" value="<?php echo $fid; ?>">
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-danger" name="delete_subcategory">Delete</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
	$(document).ready(function() {
		$('#editSubCategoryModal').on('show.bs.modal', function(event) {
			var button = $(event.relatedTarget);
			var subCategoryId = button.data('id');
			var assignedValue = button.data('value');
			var modal = $(this);
			modal.find('#editSubCategoryId').val(subCategoryId);
			modal.find('#editAmount').val(assignedValue);
		});

		$('#deleteSubCategoryModal').on('show.bs.modal', function(event) {
			var button = $(event.relatedTarget);
			var subCategoryId = button.data('id');
			var assignedValue = button.data('value');
			var catId = button.data('catid');
			var modal = $(this);
			modal.find('#deleteSubCategoryId').val(subCategoryId);
			modal.find('#deleteAssignedValue').val(assignedValue);
			modal.find('#deleteCatID').val(catId);

			// Clear previous options
			modal.find('#reassignSubCategory').empty();
			modal.find('#reassignSubCategory').append('<option value="">Select Sub-Category</option>');

			// Get assigned categories excluding the current one
			<?php
			$assignedCategories = $scdb->get_results("SELECT fc.ID, fc.status, fcat.catID FROM funder_categories fc JOIN funding_categories fcat ON fc.ID = fcat.catID WHERE fcat.fid = '$fid'");
			foreach ($assignedCategories as $category) {
			?>
				if (catId != '<?php echo $category->catID; ?>') {
					modal.find('#reassignSubCategory').append('<option value="<?php echo $category->ID; ?>"><?php echo $category->status; ?></option>');
				}
			<?php
			}
			?>
		});
	});
</script>