<div class="row mt-4">
    <div class="col">
        <h4 class="card-title section_title">Funding and Monitoring type</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnFAMType ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">High Needs Students</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnFAMType_HNS ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Education Health Care plan</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnFAMType_EHC ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Disabled students allowance</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnFAMType_DLA ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Learner support reason</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnFAMType_LSR ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Special educational needs</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnFAMType_SEN ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
    </div>
	<div class="col">
		<h4 class="card-title section_title">National learner monitoring</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnFAMType_NLM ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Eligibility for 16-19 (ex. Apprent) disadvantage funding</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnFAMType_EDF ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">GCSE Maths condition of funding</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnFAMType_MCF ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">GCSE English condition of funding</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnFAMType_ECF ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Free Meals Eligibility</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnFAMType_FME ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
		
		<h4 class="card-title section_title mt-5">Learner Provider Specified Monitoring</h4>
        <div class="row mt-3 align-items-center p-3">
			<p><strong>Options Available:</strong></p>
			<select class="form-control">
				<option value="" selected>--- please select ---</option>
				<?php $statuses = $scdb->get_results("SELECT * FROM ilr_ProvSpecLearnMonOccur ORDER BY code ASC");
                foreach ($statuses as $stat){?>
                <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                <?php } ?>
			</select>
		</div>
	</div>

</div>