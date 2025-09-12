<div class="row mt-4">
    <div class="col-4">
		<div class="card">
    		<div class="card-body">
                <h4 class="card-title section_title">Candidate Details</h4>
				<div class="row align-items-centre col-12 justify-content-md-between">
                    <h4 class="mt-3"><strong> 
                        <?php 
                        echo stripslashes($cus['firstName'])." ".stripslashes($cus['lastName']);?>
                        </strong>
                    </h4>

				</div>
				
				<p class="mt-3">
					<i class="fas fa-phone mr-3"></i> <?php echo $cus['tel'];?><br>
					<i class="fas fa-envelope mr-3"></i> <a href="mailto:<?php echo $cus['emailAddress'];?>"><?php echo $cus['emailAddress'];?></a>
				</p>
				<p class="mt-3">
					<i class="fas fa-home"></i> <strong>Address</strong><br>
					<?php 
                    if($cus['address2'] != ''){ $add2 = ',<br>'.$cus['address2']; } else { $add2 = ''; }
                    if($cus['address3'] != ''){ $add3 = ',<br>'.$cus['address3']; } else { $add3 = ''; }
                    if($cus['postcode'] != ''){ $postcode = ',<br>'.$cus['postcode']; } else { $postcode = ''; }
                    echo $cus['address1'].$add2.$add3.$postcode;?>
				</p>

				
				
				
				<h4 class="card-title section_title mt-5">Roles Interested In</h4>
				<?php 
				$trades = $scdb->get_results("SELECT * FROM trades WHERE active = 1 ORDER BY trade ASC;", ARRAY_A);
                $trade_types = unserialize(stripslashes($cus['interestedIn']));
                foreach ($trades as $i => $trade) { ?>
				<label class="row align-items-center mt-4">
                    <div class="col-2 text-center">
                        <input type="checkbox" name="type[]" class="jp-tick" value="<?php echo $trade['ID']; ?>" <?php echo in_array($trade['ID'], $trade_types) ? 'checked' : '';?>>
                    </div>
                    <div class="col-9">
                        <span class="control-label"><?php echo $trade['trade']; ?></span>
                    </div>
                </label>
				<?php } ?>
            </div>
		</div>
		
    </div>
    <div class="col-4">
		<div class="card">
    		<div class="card-body">
				<h4 class="card-title section_title">Candidate Status</h4>
                <div class="row mt-3 align-items-center">
                    <div class="col-12">
                        <b>Current status: </b>
                    </div>
                </div>
                <form method="post">
                    <select name="status" class="form-control" id="status">
                        <?php $statuses = $scdb->get_results("SELECT * FROM status WHERE active = '1' ORDER BY ordering ASC");
                        foreach ($statuses as $stat){?>
                        <option value="<?php echo $stat->ID;?>" <?php if($stat->ID == $cus['status']){?>selected<?php } ?>><?php echo $stat->status;?></option>
                        <?php } ?>
                    </select>
                    

                    <div class="form-group row mt-3">
                        <div class="col-sm-9">
                            <button type="submit" name="updateStatus" value="updateStatus" class="btn btn-success btn-md waves-effect waves-light">Update Status</button>
                        </div>
                    </div>
                </form>
				
				<h4 class="card-title section_title mt-5">Advanced Candidate</h4>
				<div class="row align-items-centre col-12 justify-content-md-between">
					<p class="mt-4">Mark as an advanced candidate based on higher than usual CV / ability.</p>
                    
					<label class="row align-items-center mt-4 col-12">
                        <div class="col-2 text-center">
                            <input type="checkbox" name="type[]" class="jp-tick" value="1">
                        </div>
                        <div class="col-9">
                            <span class="control-label">Advanced Candidate</span>
                        </div>
                    </label>
				</div>
				


			</div>
		</div>
    </div>
    <div class="col-4">
        <div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Online Application</div></h4> 
				</div>
                <p class="mt-4">The below steps of the application have already been completed by the candidate via the online form</p>
				
				<?php
				$pos_icon = "<i class='fas fa-check-circle mr-3' style='color:green;'></i>";
				$neg_icon = "<i class='fas fa-times-circle mr-3' style='color:red;'></i>";
				$pos_background = "style='background:#d4f7cb61;padding:4px 6px;width:100%;margin-bottom:2px;color:#00760f;font-weight:400;'";
				$neg_background = "style='background:#ffbebe66;padding:4px 6px;width:100%;margin-bottom:2px;color:#ff0000;font-weight:400;'";
				
				$contact_deets = $scdb->get_var("SELECT COUNT(*) FROM onboarding_contact_details WHERE leadID = '".$cus['ID']."'");
				if($contact_deets){ echo "<div class='mt-4' $pos_background>$pos_icon Personal Details</div>"; } else { echo "<div $neg_background>$neg_icon Personal Details</div>"; }
				$address = $scdb->get_var("SELECT COUNT(*) FROM onboarding_address WHERE leadID = '".$cus['ID']."'");
				if($address){ echo "<div class='mt-4' $pos_background>$pos_icon Address Details</div>"; } else { echo "<div $neg_background>$neg_icon Address Details</div>"; }
				$res = $scdb->get_var("SELECT COUNT(*) FROM onboarding_residence_eligibility WHERE leadID = '".$cus['ID']."'");
				if($res){ echo "<div class='mt-4' $pos_background>$pos_icon Residence Eligibility</div>"; } else { echo "<div $neg_background>$neg_icon Residence Eligibility</div>"; }
				$emp = $scdb->get_var("SELECT COUNT(*) FROM onboarding_employment WHERE leadID = '".$cus['ID']."'");
				if($emp){ echo "<div class='mt-4' $pos_background>$pos_icon Employment Details</div>"; } else { echo "<div $neg_background>$neg_icon Employment Details</div>"; }
				$pa = $scdb->get_var("SELECT COUNT(*) FROM onboarding_prior_attainments WHERE leadID = '".$cus['ID']."'");
				if($pa){ echo "<div class='mt-4' $pos_background>$pos_icon Prior Attainments</div>"; } else { echo "<div $neg_background>$neg_icon Prior Attainments</div>"; }
				$eth = $scdb->get_var("SELECT COUNT(*) FROM onboarding_equal_opportunities WHERE leadID = '".$cus['ID']."'");
				if($eth){ echo "<div class='mt-4' $pos_background>$pos_icon Ethinicity</div>"; } else { echo "<div $neg_background>$neg_icon Ethnicity</div>"; }
				$lldd = $scdb->get_var("SELECT COUNT(*) FROM onboarding_lldd_health WHERE leadID = '".$cus['ID']."'");
				if($lldd){ echo "<div class='mt-4' $pos_background>$pos_icon LLDD &amp; Health Concerns</div>"; } else { echo "<div $neg_background>$neg_icon LLDD &amp; Health Concerns</div>"; }
				?>
				<p class="mt-4">
					<a href="get-learner.php?id=<?php echo $cus['ID'];?>">
						<button type="button" class="btn btn-md btn-info">View Learner Record</button>
					</a>
				</p>
			</div>
		</div>

    </div>
</div>