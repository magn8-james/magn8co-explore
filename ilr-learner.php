<div class="row mt-4">
    <div class="col">
        <h4 class="card-title section_title">Ethnicity</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_ethnicity ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Gender</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_sex ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">LLDD and health problem</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LLDDHealthProb ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
    </div>
	<div class="col">
		
	</div>

</div>