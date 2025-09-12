<div class="p-20 row">
    <div class="col-12">
		<div class="card">
    		<div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Candidate History</h4>
                     <div class="row mt-3 align-items-center">
                        <div class="col-3">
                            <b>Date: </b>
                        </div>
                        <div class="col-6">
                            <b>Status: </b>
                        </div>
                        <div class="col-3">
                            <b>User: </b>
                        </div>
                    </div>
                    <hr>
                    <?php $stat_h = $scdb->get_results("SELECT * FROM candidate_history WHERE candID = '".$cus['ID']."' ORDER BY ID DESC");
                    foreach($stat_h as $sh){?>
                    <div class="row mt-3 align-items-center">
                        <div class="col-3">
                            <?php echo date('d/m/Y h:i a',strtotime($sh->createDate));?>
                        </div>
                        <div class="col-6">
                            <?php echo $sh->action;?>
                        </div>
                        <div class="col-3">
                            <?php 
                            if($sh->userID == 0){ $username = "Initial Insert"; } else {
                            $users = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '".$sh->userID."'", ARRAY_A)[0];
                            $username = $users['firstName']." ".$users['lastName'];	
                            }
                            echo $username;?>																
                        </div>
                    </div>
                    <hr>
                    <?php } ?>

                </div>
			</div>
		</div>
    </div>
</div>