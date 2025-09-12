<div class="row mt-4">
    <div class="col">
        <h4 class="card-title section_title">Term Time Accommodation</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_TTACCOM ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Financial Support Type</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_FINTYPE ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		
		
    </div>
	<div class="col">
		&nbsp;
	</div>

</div>