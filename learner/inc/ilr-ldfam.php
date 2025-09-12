<div class="row mt-4">
    <div class="col">
        <h4 class="card-title section_title">Learning Delivery FAM Type</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Source of funding</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_SOF ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Full or Co-funding indicator</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_FFI ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Eligibility for Enhanced Apprenticeship Funding</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_EEF ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Restart indicator</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_reS ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Learning Support Funding</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_LSF ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Advanced Learner Loans Indicator</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_ADL ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
    </div>
	<div class="col">
		<h4 class="card-title section_title">Advanced Learner Loans Bursary funding</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_ALB ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Community Learning provision type</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_ASL ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Family English, Maths and Language</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_FLN ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Learning Delivery Monitoring</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_LDM ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->code;?> - <?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Devolved Area Monitoring</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_DAM ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->code;?> - <?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Household Situation</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_HHS ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Apprenticeship Contract Type</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_ACT ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
	</div>

</div>