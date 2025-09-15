<div class="row mt-4">
    <div class="col-4">
		<div class="card">
    		<div class="card-body">
                <h4 class="card-title section_title"><i class="fas fa-id-badge mr-3"></i> Learner Details</h4>
				<?php 
				$asc = $scdb->get_results("SELECT * FROM assessment_contacts WHERE assessmentID = '".$aid."'", ARRAY_A)[0];
				$title = getTitle($asc['titleID']);
				?>
				<h4 class="mt-3"><strong><?php echo $title['title']." ".$asc['firstName']." ".$asc['lastName'];?></strong></h4>
				
				<p class="mt-3">
					<i class="fas fa-phone mr-3"></i> home:  +<?php echo $asc['telephoneHome'];?><br>
					<i class="fas fa-phone mr-3"></i> mob: +<?php echo $asc['telephoneMobile'];?><br>
					<i class="fas fa-envelope mr-3"></i> <a href="mailto:<?php echo $asc['emailAddress'];?>"><?php echo $asc['emailAddress'];?></a>
				</p>
				<p class="mt-3">
					<i class="fas fa-home"></i> <strong>Address</strong><br>
					<?php 
					$add = $scdb->get_results("SELECT * FROM assessment_addresses WHERE assessmentID = '".$aid."' AND previous = '0'", ARRAY_A)[0];
                    if($add['line_2'] != ''){ $add2 = ',<br>'.$add['line_2']; } else { $add2 = ''; }
                    if($add['line_3'] != ''){ $add3 = ',<br>'.$add['line_3']; } else { $add3 = ''; }
                    if($add['postcode'] != ''){ $postcode = ',<br>'.$add['postcode']; } else { $postcode = ''; }
                    echo $add['line_1'].$add2.$add3.$postcode;?>
				</p
				<p class="mt-3">
					<a href="#">
						<button type="button" class="btn-sm btn-info waves-effect waves-light mt-3">Edit Funder</button>
					</a>
				</p>
			</div>
		</div>
    </div>
    <div class="col-4">
		<div class="card">
    		<div class="card-body">
                <h4 class="card-title section_title">EOI Status</h4>
                <div class="row mt-3 align-items-center">
                    <div class="col-12">
                        <b>Current status: </b>
                    </div>
                </div>
                <form method="post">
                    <select name="status" class="form-control" id="status">
                        <?php $statuses = $scdb->get_results("SELECT * FROM eoi_status ORDER BY ID ASC");
                        foreach ($statuses as $stat){?>
                        <option value="<?php echo $stat->ID;?>" <?php if($stat->ID == $cus['eoi_status']){?>selected<?php } ?>><?php echo $stat->status;?></option>
                        <?php } ?>
                    </select>

                </form>

                <h4 class="card-title section_title mt-5">Course Status</h4>
                <div class="row mt-3 align-items-center">
                    <div class="col-12">
                        <b>Current status: </b>
                    </div>
                </div>
                <form method="post">
                    <select name="status" class="form-control" id="status">
                        <option value="" selected>Training Course Not Started</option>
                        <?php $statuses = $scdb->get_results("SELECT * FROM training_status ORDER BY ID ASC");
                        foreach ($statuses as $stat){?>
                        <option value="<?php echo $stat->ID;?>"><?php echo $stat->status;?></option>
                        <?php } ?>
                    </select>

                </form>

                <h4 class="card-title section_title mt-5">Destination Tracking Status</h4>
                <div class="row mt-3 align-items-center">
                    <div class="col-12">
                        <b>Current status: </b>
                    </div>
                </div>
                <form method="post">
                    <select name="status" class="form-control" id="status">
                        <option value="" selected>No Course Completed</option>
                        <?php $statuses = $scdb->get_results("SELECT * FROM destination_status ORDER BY ID ASC");
                        foreach ($statuses as $stat){?>
                        <option value="<?php echo $stat->ID;?>"><?php echo $stat->status;?></option>
                        <?php } ?>
                    </select>

                </form>
			</div>
		</div>
    </div>
    <div class="col-4">
        <div class="card">
    		<div class="card-body">
                <h4 class="card-title section_title">Latest Customer Notes</h4>
                <?php $notes = $scdb->get_results("SELECT * FROM customer_notes WHERE leadID = '".$cus['ID']."' ORDER BY ID DESC LIMIT 3");
                foreach($notes as $note){?>

                <div class="col-12">
                    <?php echo $note->note;?>
                </div>
                <div class="row mt-3 align-items-center">
                    <div class="col-12 text-right">
                        <?php 
                        $users = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '".$note->userID."'", ARRAY_A)[0];
                        $username = $users['firstName']." ".$users['lastName'];	
                        echo $username;?> - <?php echo date('d/m/Y', strtotime($note->dateAdded));?>																
                    </div>
                </div>
                <hr>
                <?php } ?>
			</div>
		</div>
    </div>
</div>