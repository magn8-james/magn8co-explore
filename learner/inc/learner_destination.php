<div class="row mt-4">
	<div class="col-md-6">
		<div class="card">
			<div class="card-body">
				<div class="col-12">
					<h4 class="card-title section_title">Add Destination Record</h4>
					
					<form method="post">
						<label class="mt-3">What is the Outcome Type?</label>
						<select name="OutType" class="form-control" id="OutType">
							<option value="" selected>--- please select ---</option>
							<?php
							$ots = $scdb->get_results("SELECT * FROM ilr_OutType");
							foreach($ots as $ot){?>
							<option value="<?php echo $ot->code;?>"><?php echo $ot->be_display;?></option>
							<?php } ?>
						</select>
						<script>
                            $("#OutType").change(function () {
                                if ($(this).val() == 'EDU') {
                                    $("#edu").removeClass('hidden');
                                } else {
                                    $("#edu").addClass('hidden');
                                }
								if ($(this).val() == 'EMP') {
                                    $("#emp").removeClass('hidden');
                                } else {
                                    $("#emp").addClass('hidden');
                                }
								if ($(this).val() == 'GAP') {
                                    $("#gap").removeClass('hidden');
                                } else {
                                    $("#gap").addClass('hidden');
                                }
								if ($(this).val() == 'NPE') {
                                    $("#npe").removeClass('hidden');
                                } else {
                                    $("#npe").addClass('hidden');
                                }
								if ($(this).val() == 'OTH') {
                                    $("#oth").removeClass('hidden');
                                } else {
                                    $("#oth").addClass('hidden');
                                }
								if ($(this).val() == 'SDE') {
                                    $("#sde").removeClass('hidden');
                                } else {
                                    $("#sde").addClass('hidden');
                                }
								if ($(this).val() == 'VOL') {
                                    $("#vol").removeClass('hidden');
                                } else {
                                    $("#vol").addClass('hidden');
                                }
                            });
                        </script>
						
						<div id="edu" class="hidden">
							<label class="mt-3">Select an option:</label>
                            <select name="OutType_EDU" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_EDU");
                                foreach($ots as $ot){?>
                                <option value="<?php echo $ot->code;?>"><?php echo $ot->be_display;?></option>
                                <?php } ?>
                            </select>
						</div>
						<div id="emp" class="hidden">
							<label class="mt-3">Select an option:</label>
                            <select name="OutType_EMP" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_EMP");
                                foreach($ots as $ot){?>
                                <option value="<?php echo $ot->code;?>"><?php echo $ot->be_display;?></option>
                                <?php } ?>
                            </select>
						</div>
						<div id="gap" class="hidden">
							<label class="mt-3">Select an option:</label>
                            <select name="OutType_GAP" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_GAP");
                                foreach($ots as $ot){?>
                                <option value="<?php echo $ot->code;?>"><?php echo $ot->be_display;?></option>
                                <?php } ?>
                            </select>
						</div>
						<div id="npe" class="hidden">
							<label class="mt-3">Select an option:</label>
                            <select name="OutType_NPE" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_NPE");
                                foreach($ots as $ot){?>
                                <option value="<?php echo $ot->code;?>"><?php echo $ot->be_display;?></option>
                                <?php } ?>
                            </select>
						</div>
						<div id="oth" class="hidden">
							<label class="mt-3">Select an option:</label>
                            <select name="OutType_OTH" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_OTH");
                                foreach($ots as $ot){?>
                                <option value="<?php echo $ot->code;?>"><?php echo $ot->be_display;?></option>
                                <?php } ?>
                            </select>
						</div>
						<div id="sde" class="hidden">
							<label class="mt-3">Select an option:</label>
                            <select name="OutType_SDE" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_SDE");
                                foreach($ots as $ot){?>
                                <option value="<?php echo $ot->code;?>"><?php echo $ot->be_display;?></option>
                                <?php } ?>
                            </select>
						</div>
						<div id="vol" class="hidden">
							<label class="mt-3">Select an option:</label>
                            <select name="OutType_VOL" class="form-control">
                                <option value="" selected>--- please select ---</option>
                                <?php
                                $ots = $scdb->get_results("SELECT * FROM ilr_OutType_VOL");
                                foreach($ots as $ot){?>
                                <option value="<?php echo $ot->code;?>"><?php echo $ot->be_display;?></option>
                                <?php } ?>
                            </select>
						</div>
						<label class="mt-3">Start Date:</label>
						<input name="OutStartDate" type="date" class="form-control">
						
						<button type="submit" class="btn btn-md btn-success mt-4" name="addDestination" value="addDestination">Add Destination</button>
					</form>
				</div>
			</div>
		</div>
	</div>
	<div class="col-md-6">
		<div class="card">
			<div class="card-body">
				<div class="col-12">
					<h4 class="card-title section_title">Destination Records</h4>
					
					<?php $drs = $scdb->get_results("SELECT * FROM destination WHERE learnerID = '".$cus['ID']."' ORDER BY ID ASC");
					foreach($drs as $dr){ 
						$outType = $scdb->get_results("SELECT * FROM ilr_OutType WHERE code = '".$dr->OutType."'", ARRAY_A)[0];
						$outCode = $scdb->get_results("SELECT * FROM ilr_OutType_".$dr->OutType." WHERE code = '".$dr->OutCode."'", ARRAY_A)[0];
						?>
					<div class="ilr_aim_bg mb-4">	
                        <p style="border-bottom:1px dashed"><strong>Outcome Type: </strong> <span class="ml-4"><?php echo $outType['be_display'];?></span></p>
                        <p class="mt-1" style="border-bottom:1px dashed"><strong>Option: </strong> <span class="ml-4"><?php echo $outCode['be_display'];?></span></p>
                        <p class="mt-1" style="border-bottom:1px dashed"><strong>Start Date: </strong> <span class="ml-4"><?php echo $dr->OutStartDate;?></span></p>
                        <p class="mt-1" style="border-bottom:1px dashed"><strong>Collected Date: </strong> <span class="ml-4"><?php echo $dr->OutCollDate;?></span></p>
					</div>
					<?php } ?>
				</div>			
			</div>
		</div>
	</div>
</div>