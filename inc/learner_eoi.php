<div class="row mt-4">
    <div class="col">
		<div class="card">
    		<div class="card-body">
        <h4 class="card-title section_title">EOI Details</h4>
        
        <div class="row mt-3 align-items-center">
            <div class="col-4">
                <b>Older than 19 on 31st Aug: </b>
            </div>
            <div class="col-8">
                <?php echo $cus['older19'];?>
            </div>
        </div>
        <hr>
        
        <div class="row mt-3 align-items-center">
            <div class="col-4">
                <b>UK Resident: </b>
            </div>
            <div class="col-8">
                <?php echo $cus['ukRes'];?>
            </div>
        </div>
        <hr>
        <div class="row mt-3 align-items-center">
            <div class="col-4">
                <b>Claiming Benefits: </b>
            </div>
            <div class="col-8">
                <?php echo $cus['benefits'];?>
            </div>
        </div>
        <hr>
        <div class="row mt-3 align-items-center">
            <div class="col-4">
                <b>Employment Status: </b>
            </div>
            <div class="col-8">
                <?php echo $cus['empStatus'];?>
            </div>
        </div>
        <hr>
        <div class="row mt-3 align-items-center">
            <div class="col-4">
                <b>Unspent Criminal Convictions: </b>
            </div>
            <div class="col-8">
                <?php echo $cus['criminal'];?>
            </div>
        </div>
        <hr>
        <div class="row mt-3 align-items-center">
            <div class="col-4">
                <b>Interested In: </b>
            </div>
            <div class="col-8">
                <?php $iis = $scdb->get_results("SELECT * FROM programmes WHERE active = 1 ORDER BY programme ASC;", ARRAY_A);
                    $programmes = unserialize($cus['interestedIn']) ?: [];
                    foreach ($iis as $i => $ii) { 														
                        $show_ii = in_array($ii['ID'], $programmes) ? $ii['programme']."<br>" : '';
                        echo $show_ii;
                    } ?>
            </div>
        </div>
        <hr>
        <div class="row mt-3 align-items-center">
            <div class="col-4">
                <b>Training Centre: </b>
            </div>
            <div class="col-8">
                <?php 
                $location = $scdb->get_results("SELECT * FROM locations WHERE ID = '".$cus['location']."'", ARRAY_A)[0];
                echo $location['location'];?>
            </div>
        </div>
        <hr>
        <div class="row mt-3 align-items-center">
            <div class="col-4">
                <b>Date Added: </b>
            </div>
            <div class="col-8">
                <?php echo date('jS M Y',strtotime($cus['dateAdded']));?>
            </div>
        </div>
        <hr>
        <div class="row mt-3 align-items-center">
            <div class="col-4">
                <b>Referral Email: </b>
            </div>
            <div class="col-8">
                <?php echo $cus['referralEmail'];?>
            </div>
        </div>
        <hr>
        <div class="row mt-3 align-items-center">
            <div class="col-4">
                <b>Referral Location: </b>
            </div>
            <div class="col-8">
                <?php echo $cus['referralLocation'];?>
            </div>
        </div>
        <hr>
			</div>
		</div>
    </div>
    <div class="col">
		<div class="card">
    		<div class="card-body">
        <h4 class="card-title section_title">Learner EOI Status</h4>
        <div class="row mt-3 align-items-center">
            <div class="col-12">
                <b>Current status: </b>
            </div>
        </div>
        <form method="post">
            <select name="status" class="form-control" id="eoi_status">
                <?php $statuses = $scdb->get_results("SELECT * FROM eoi_status ORDER BY ID ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->ID;?>" <?php if($stat->ID == $cus['eoi_status']){?>selected<?php } ?>><?php echo $stat->status;?></option>
                <?php } ?>
            </select>
            <script>
            $("#eoi_status").change(function() {
                if ($(this).val() == 10) {
                    $("#eoi_course_deets").removeClass('hidden');
                } else {
                    $("#eoi_course_deets").addClass('hidden');
                }  
                if ($(this).val() == 11) {
                    $("#eoi_archive_reason").removeClass('hidden');
                } else {
                    $("#eoi_archive_reason").addClass('hidden');
                }  
            });
            </script>
            <div id="eoi_course_deets" <?php if($cus['status'] != 10){?>class="hidden"<?php } ?>>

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
                    if ($(this).val() == 1) {
                        $("#ass_date_1").removeClass('hidden');
                    } else {
                        $("#ass_date_1").addClass('hidden');
                    }  
                    if ($(this).val() == 2) {
                        $("#ass_date_2").removeClass('hidden');
                    } else {
                        $("#ass_date_2").addClass('hidden');
                    } 
					if ($(this).val() == 3) {
                        $("#ass_date_3").removeClass('hidden');
                    } else {
                        $("#ass_date_3").addClass('hidden');
                    }
					if ($(this).val() == 4) {
                        $("#ass_date_4").removeClass('hidden');
                    } else {
                        $("#ass_date_4").addClass('hidden');
                    }
                });
                </script>
				
				<?php for($a = 1; $a<5; $a++){?>
				<div id="ass_date_<?php echo $a;?>" class="hidden">
					<label for="tel" class="control-label mt-3"><b>Assessment Date:</b></label>  
					<select name="ass_date_<?php echo $a;?>" class="form-control">
                        <option value="" selected>--- please select ---</option>
                        <?php 
                        $assesses = $scdb->get_results("SELECT * FROM assessments WHERE centreID = '".$a."' ORDER BY assessmentDate ASC");
                        foreach($assesses as $ass){?>
                        <option value="<?php echo $ass->ID;?>"><?php echo date('jS M Y h:ia',strtotime($ass->assessmentDate));?></option>
                        <?php } ?>
                    </select>
				</div>
				<?php } ?>
				
				<label for="tel" class="control-label mt-3"><b>Note to Assessor:</b></label>                                                  
                <textarea name="ass_note" class="form-control" rows="5" placeholder="Leave note to assessor here if required."></textarea>
				
            </div>

            <div id="eoi_archive_reason" <?php if($cus['status'] != 11){?>class="hidden"<?php } ?>>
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
                    <button type="submit" name="eoi_updateStatus" value="eoi_updateStatus" class="btn btn-info btn-lg waves-effect waves-light">Update Status</button>
                </div>
            </div>
        </form>
		
		<?php if($cus['eoi_status'] == 10){
		$assess = $scdb->get_results("SELECT * FROM assessments WHERE ID = '".$cus['assessmentID']."'", ARRAY_A)[0];
        $ad = date('jS M Y',strtotime($assess['assessmentDate']));
        $at = date('h:ia',strtotime($assess['assessmentDate']));

        $acs = $scdb->get_results("SELECT * FROM assessment_centres WHERE ID = '".$assess['centreID']."'", ARRAY_A)[0];
        $acn = $acs['name'];
        $aca = $acs['address'];?>
        <h4 class="card-title section_title mt-5">Assessment Day</h4>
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

		<?php } ?>
       
    </div>
		</div>
	</div>
</div>