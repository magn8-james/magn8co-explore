<div class="row mt-4">
    <div class="col">
        <h4 class="card-title section_title">Learner Employment Status</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_EmpStat ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Employment Status Monitoring Type</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_ESMType ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Self employment indicator</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_ESMType_SEI ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Employment intensity indicator</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_ESMType_EII ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Length of unemployment</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_ESMType_LOU ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
    </div>
	<div class="col">
		<h4 class="card-title section_title">Length of employment</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_ESMType_LOE ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Benefit Status Indicator</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_ESMType_BSI ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Previous Education Indicator</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_ESMType_PEI ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Small Employer</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_ESMType_SEM ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Other Employment Typer</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_ESMType_OET ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
	</div>

</div>