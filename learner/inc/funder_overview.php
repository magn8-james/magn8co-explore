<div class="row mt-4">
    <div class="col-4">
		<div class="card">
        	<div class="card-body">
       			<h4 class="card-title section_title"><i class="fas fa-id-badge mr-3"></i> Contact Details</h4>
				<h4 class="mt-3"><strong><?php echo $funderName;?></strong></h4>
				<h4 class="mt-3"><strong><?php echo $fun['sofIdentification'];?></strong></h4>
				<?php 
					if($fun['sofLocations'] != '')
					{
				?>
						<p class="mt-3">
							<i class="fas fa-home"></i> <strong>Funding Locations</strong><br><br>
				<?php 
							$locs = unserialize($fun['sofLocations']);
							for($i=0; $i<20; $i++)
							{
								if($locs[$i] != '')
								{
									echo $locs[$i].", ";	
								}
							}
				?>
						</p>
				<?php
					}
				?>
				
				<p class="mt-3">
					<i class="fas fa-phone mr-3"></i> +<?php echo $fun['contact_tel'];?><br>
					<i class="fas fa-envelope mr-3"></i> <a href="mailto:<?php echo $fun['contact_email'];?>"><?php echo $fun['contact_email'];?></a>
				</p>
			</div>
		</div>

		<div class="card">
        	<div class="card-body">
       			<h4 class="card-title section_title"><i class="fas fa-pound-sign mr-3"></i> Contract Details</h4>
				<strong class="mr-3">Contract Value: </strong> &pound;<?php echo number_format($fun['contract_value']);?><br>
				<strong class="mr-3">Contract Length: </strong> <?php echo $fun['contract_length'];?> months<br>
				<strong class="mr-3">Contract Start Date: </strong> <?php echo date('jS M Y',strtotime($fun['start_date']));?><br>
				<strong class="mr-3">Low Wage Threshold: </strong> &pound;<?php echo number_format($fun['low_wage_threshold']);?><br>
				<strong class="mr-3">Benefit Amount (single): </strong> &pound;<?php echo number_format($fun['benefit_amount_single']);?><br>
				<strong class="mr-3">Benefit Amount (joint): </strong> &pound;<?php echo number_format($fun['benefit_amount_joint']);?><br>
				<strong class="mr-3">Delivery Type: </strong><?php echo $fun['deliveryType'];?><br>
				<a href="edit-funder.php">
                    <button type="button" class="btn btn-info waves-effect waves-light mt-3 mr-3">Edit Funder</button>
                </a>
				<?php 
					$docCheck = $scdb->get_results("SELECT * FROM funder_contract WHERE fid = '".$fid."'", ARRAY_A)[0];
					if(!$docCheck)
					{
				?>
						<a href="add-funding-contract.php">
							<button type="button" class="btn btn-info waves-effect waves-light mt-3">Upload Contract</button>
						</a>
				<?php 
					} 
					else 
					{ 
				?>
					<a href="uploaded_docs/<?php echo $docCheck['docName'];?>" target="_blank">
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
				<?php $user = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '".$fun['intID']."'", ARRAY_A)[0];?>
                <h4 class="mt-3"><strong><?php echo $user['firstName']." ".$user['lastName'];?></strong></h4>
            </div>
        </div>
		
		<div class="card">
            <div class="card-body">
                <h4 class="card-title section_title"><i class="fas fa-user mr-3"></i> Privacy Statement</h4>
				<small class="mt-3">Below is the extra privacy statement added to the learner enrollment forms for this funding region.</small>
				<p class="mt-3"><?php echo $fun['privacy_policy'];?></p>
            </div>
        </div>
    </div>
    <div class="col-8">
		<div class="card">
        	<div class="card-body">
        		<h4 class="card-title section_title"><i class="fas fa-pound-sign mr-3"></i> Funding Windows</h4>
				<?php 
					$fwcnt = $scdb->get_var("SELECT SUM(window_value) FROM funding_windows WHERE fid = '".$fid."'");
					$available = $fun['contract_value'] - $fwcnt;
					if($available > 0)
					{ 
				?>
						<div class="row col-12 align-items-center">
							<div class="col-9 fail_bg">
								You have &pound;<?php echo number_format($available,2);?> remaining that needs to be assigned to a funding window.
							</div>
							<div class="col-3 text-right">
								<a href="add-new-funding-window.php">
									<button type="button" class="btn btn-info waves-effect waves-light">Add Window</button>
								</a>
							</div>
						</div>
				<?php 
					} 
					else 
					{ 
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
							$funws = $scdb->get_results("SELECT * FROM funding_windows WHERE fid = '".$fid."'");
							foreach($funws as $funw)
							{
						?>
							<tr>
								<td><?php echo date('jS M Y',strtotime($funw->start_date));?></td>
								<td><?php echo date('jS M Y',strtotime($funw->end_date));?></td>
								<td>&pound;<?php echo number_format($funw->window_value,2);?></td>
								<td><a href="edit-funding-window.php?id=<?php echo $funw->ID;?>" title="Edit Funding Window"><i class="fas fa-pencil-alt fa-lg"></i></a></td>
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