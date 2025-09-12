<div class="row mt-4">
    <div class="col-4">
		<div class="card">
    		<div class="card-body">
                <h4 class="card-title section_title">Learner EOI Status</h4>
                <div class="row mt-3 align-items-center">
                    <div class="col-12">
                        <b>Current status: </b>
                    </div>
                </div>
                <form method="post">
                    <select name="status" class="form-control" id="status">
                        <?php $statuses = $scdb->get_results("SELECT * FROM status ORDER BY ID ASC");
                        foreach ($statuses as $stat){?>
                        <option value="<?php echo $stat->ID;?>" <?php if($stat->ID == $cus['status']){?>selected<?php } ?>><?php echo $stat->status;?></option>
                        <?php } ?>
                    </select>
                    <script>
                    $("#status").change(function() {
                        if ($(this).val() == 5) {
                            $("#course_deets").removeClass('hidden');
                        } else {
                            $("#course_deets").addClass('hidden');
                        }  
                        if ($(this).val() == 6) {
                            $("#archive_reason").removeClass('hidden');
                        } else {
                            $("#archive_reason").addClass('hidden');
                        }  
                    });
                    </script>
                    <div id="course_deets" class="hidden">

                        <label for="tel" class="control-label mt-3 mb-2"><b>Assessment Location:</b></label>                                                  
                        <select name="ass_location" class="form-control" id="ass_location">
                            <option value="" selected>--- please select ---</option>
                            <?php 
                            $locs = $scdb->get_results("SELECT * FROM assessment_centres WHERE active = '1'");
                            foreach($locs as $loc){?>
                            <option value="<?php echo $loc->ID;?>"><?php echo $loc->name;?></option>
                            <?php } ?>
                        </select>
                        <script>
                        $("#ass_location").change(function() {
                            if ($(this).val() == 11) {
                                $("#ass_date_11").removeClass('hidden');
                            } else {
                                $("#ass_date_11").addClass('hidden');
                            }  
                            if ($(this).val() == 12) {
                                $("#ass_date_12").removeClass('hidden');
                            } else {
                                $("#ass_date_12").addClass('hidden');
                            } 
                            if ($(this).val() == 13) {
                                $("#ass_date_13").removeClass('hidden');
                            } else {
                                $("#ass_date_13").addClass('hidden');
                            }
                            if ($(this).val() == 14) {
                                $("#ass_date_14").removeClass('hidden');
                            } else {
                                $("#ass_date_14").addClass('hidden');
                            }
							if ($(this).val() == 15) {
                                $("#ass_date_15").removeClass('hidden');
                            } else {
                                $("#ass_date_15").addClass('hidden');
                            }
							if ($(this).val() == 16) {
                                $("#ass_date_16").removeClass('hidden');
                            } else {
                                $("#ass_date_16").addClass('hidden');
                            }
							if ($(this).val() == 17) {
                                $("#ass_date_17").removeClass('hidden');
                            } else {
                                $("#ass_date_17").addClass('hidden');
                            }
                        });
                        </script>

                        <?php for($a = 11; $a<18; $a++){?>
                        <div id="ass_date_<?php echo $a;?>" class="hidden">
                            <label for="tel" class="control-label mt-3"><b>Assessment Date:</b></label>  
                            <select name="ass_date_<?php echo $a;?>" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php 
                                $assesses = $scdb->get_results("SELECT * FROM classes WHERE centreID = '".$a."' ORDER BY assessmentDate ASC");
                                foreach($assesses as $ass){?>
                                <option value="<?php echo $ass->ID;?>"><?php echo date('jS M Y h:ia',strtotime($ass->assessmentDate));?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <?php } ?>

                        <label for="tel" class="control-label mt-3"><b>Note to Assessor:</b></label>                                                  
                        <textarea name="ass_note" class="form-control" rows="5" placeholder="Leave note to assessor here if required."></textarea>

                    </div>

                    <div id="archive_reason" <?php if($cus['status'] != 11){?>class="hidden"<?php } ?>>
                        <label for="tel" class="control-label mt-3"><b>Archive Reason:</b></label>                                                  
                        <div class="input-group mb-4">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map-signs"></i></span></div>
                            <select name="archive_reason" class="form-control" id="arc_reason">
                                <option value="" selected>please select...</option>
                                <?php $reasons = $scdb->get_results("SELECT * FROM archive_reasons ORDER BY ID ASC");
                                foreach ($reasons as $reason){?>
                                <option value="<?php echo $reason->ID;?>" <?php if($reason->ID == $cus['archiveReason']){?>selected<?php } ?>><?php echo $reason->reason;?></option>
                                <?php } ?>
                            </select>
                        </div>

                    </div>

                    <div class="form-group row mt-3">
                        <div class="col-sm-9">
                            <button type="submit" name="updateStatus" value="updateStatus" class="btn btn-info btn-lg waves-effect waves-light">Update Status</button>
                        </div>
                    </div>
                </form>
            </div>
		</div>
		
    </div>
    <div class="col-4">
		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Assessment Booking</div></h4> 
				</div>
                <?php 
				$assCheck = $scdb->get_var("SELECT * FROM status_history WHERE leadID = '".$cus['ID']."' AND status = '5'");
				if($assCheck){
                $assess = $scdb->get_results("SELECT * FROM classes WHERE ID = '".$cus['assessmentID']."'", ARRAY_A)[0];
                $ad = date('jS M Y',strtotime($assess['assessmentDate']));
                $at = date('h:ia',strtotime($assess['assessmentDate']));

                $acs = $scdb->get_results("SELECT * FROM assessment_centres WHERE ID = '".$assess['centreID']."'", ARRAY_A)[0];
                $acn = $acs['name'];
                $aca = $acs['address'];?>
                <div class="row mt-3 align-items-center">
                    <div class="col-4">
                        <b>Assessment Location: </b>
                    </div>
                    <div class="col-8">
                        <?php echo $acn;?>
                    </div>
                </div>
                <hr>
                <div class="row mt-3 align-items-center">
                    <div class="col-4">
                        <b>Assessment date: </b>
                    </div>
                    <div class="col-8">
                        <?php echo $ad." ".$at;?>
                    </div>
                </div>
                <hr>
                <div class="row mt-3 align-items-center">
                    <div class="col-4">
                        <b>Assessment Attended: </b>
                    </div>
                    <div class="col-8">
                        <?php if($cus['attended']=='Y'){ $attended = 'Yes'; } elseif($cus['attended']=='N'){ $attended = 'No'; } else { $attended = ''; } echo $attended; ?>
                    </div>
                </div>
                <hr>
                <div class="row mt-3 align-items-center">
                    <div class="col-4">
                        <b>Assessment Note: </b>
                    </div>
                    <div class="col-8">
                        <?php echo $cus['assNote'];?>
                    </div>
                </div>

                <?php } else { echo "<p class='mt-3'>There isn't any Assessment information recorded against this learner."; } ?>
			</div>
		</div>

		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Courses</div></h4>	
				</div>
                <?php 
                echo "<p class='mt-3'>There isn't any Course information recorded against this learner.";  ?>
			</div>
		</div>
    </div>
    <div class="col-4">
        <div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Latest Notes</div></h4> 
				</div>
                <?php
                $getNotes = $scdb->get_results("SELECT * FROM customer_notes WHERE leadID = '".$cus['ID']."' ORDER BY ID DESC LIMIT 3");
                if (!$getNotes) {
                    echo "<hr><p>There are no notes added against this learner record</p>";
                } else {
                    foreach ($getNotes as $note) {
                        ?>
                        <hr>
                        
							<p><?php echo $note->note; ?></p>
                            
                                 <?php 
                                $users = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '".$note->userID."'", ARRAY_A)[0];
                                $username = $users['firstName']." ".$users['lastName'];	
                                echo '<p><strong>'.$username.'</strong>';?>
				- <?php echo date('jS M Y, h:ia', strtotime($note->dateAdded)); ?></p>


                    <?php }
                } ?>

			</div>
		</div>

    </div>
</div>