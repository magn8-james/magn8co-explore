<div class="p-20 row">
    <div class="col-sm-4">
		<div class="card">
    		<div class="card-body">
        <div class="policy_side">
            <h4 class="card-title section_title">Email Templates</h4>
            <p class="mt-3">Choose an email template from below:</p>
            <form method="post" action="send-email.php">
                <select name="email_type" class="form-control">
                    <option value="" selected>--- please select ---</option>
                    <?php $emails = $scdb->get_results("SELECT * FROM emails WHERE emType = '1'");
					foreach($emails as $email){?>
					<option value="<?php echo $email->ID;?>"><?php echo $email->subject;?></option>
					<?php } ?>
                </select>
                <button type="submit" class="btn btn-md btn-success mt-4">Send Email</button>
            </form>
        </div>
			</div>
		</div>
    </div>
    <div class="col-sm-8">
		<div class="card">
    		<div class="card-body">
        <div class="policy_side">
            <h4 class="card-title section_title">Email Send History</h4>
            <div class="row">
                <div class="col-sm-6">
                    <p>Email Template:</p>
                </div>
                <div class="col-sm-3">
                    <p>Sent By:</p>
                </div>
                <div class="col-sm-3">
                    <p>Sent Date:</p>
                </div>
            </div>
            <hr>
			<?php $ess = $scdb->get_results("SELECT * FROM email_send WHERE leadID = '".$cus['ID']."'");
			foreach($ess as $es){
				$email = $scdb->get_results("SELECT * FROM emails WHERE ID = '".$es->emailID."'", ARRAY_A)[0];
				$users = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '".$es->agentID."'", ARRAY_A)[0];
                $username = $users['firstName']." ".$users['lastName'];	
			?>
			<div class="row">
                <div class="col-sm-6">
                    <p><?php echo $email['subject'];?></p>
                </div>
                <div class="col-sm-3">
                    <p><?php echo $username;?></p>
                </div>
                <div class="col-sm-3">
                    <p><?php echo date('jS M Y h:ia',strtotime($es->sendDate));?></p>
                </div>
            </div>
			<?php } ?>
        </div>
    </div>
		</div>
	</div>
</div>