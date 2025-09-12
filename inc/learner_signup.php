<?php $su = $scdb->get_results("SELECT * FROM learner_signup WHERE leadID = '".$cus['ID']."'", ARRAY_A)[0];
if($su){?>
<div class="row mt-4">
    <div class="col-4">
		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Learner Aspirations &amp; Assessments</div></h4> <a href="learner-aspirations.php" title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>				
				</div>
                
				<div class="row row_border mt-4">
					<div class="col-12">
						<p><strong>Discussion about career steps and progression within the workplace relating to goals</strong><br>
						<?php echo $su['aspirations'];?></p>
					</div>
				</div>
				
				<div class="row row_border mt-3">
					<div class="col-8"><strong>English Initial Assessment Result: </strong></div>
					<div class="col-4"><?php echo $su['englishResult'];?></div>
				</div>
				<div class="row row_border mt-4">
					<div class="col-12">
						<p><strong>Areas identified for further development.</strong><br>
						<?php echo $su['englishDevelopment'];?></p>
					</div>
				</div>
				
				<div class="row row_border mt-3">
					<div class="col-8"><strong>Maths Initial Assessment Result: </strong></div>
					<div class="col-4"><?php echo $su['englishResult'];?></div>
				</div>
				<div class="row row_border mt-4">
					<div class="col-12">
						<p><strong>Areas identified for further development.</strong><br>
						<?php echo $su['mathsDevelopment'];?></p>
					</div>
				</div>

				<div class="row row_border mt-3">
					<div class="col-8"><strong>IT Initial Assessment Result: </strong></div>
					<div class="col-4"><?php echo $su['itResult'];?></div>
				</div>
				<div class="row row_border mt-4">
					<div class="col-12">
						<p><strong>Areas identified for further development.</strong><br>
						<?php echo $su['itImprovement'];?></p>
					</div>
				</div>
				
			</div>
		</div>
    </div>
    <div class="col-4">
		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Personal Skills</div></h4> <a href="learner-personal-skills.php" title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>	
				</div>
				
				<div class="row row_border mt-4">
					<div class="col-12">
						<p><strong>What personal skills does the learner need to be successful on the programme and in the workplace. Discussion</strong><br>
						<?php echo $su['personalSkills'];?></p>
					</div>
				</div>
				<div class="row row_border">
					<div class="col-12">
						<p><strong>List specific areas identified</strong><br>
                        <?php echo nl2br($su['psList']);?></p>
					</div>
				</div>
			</div>
		</div>
    </div>
    <div class="col-4">
        <div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Wider Skills</div></h4> <a href="learner-wider-skills.php" title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>	
				</div>
				
				<div class="row row_border mt-4">
					<div class="col-12">
						<p><strong>What wider skills does the learner need to be successful on the programme and in the workplace. Discussion</strong><br>
						<?php echo $su['widerSkills'];?></p>
					</div>
				</div>
				<div class="row row_border">
					<div class="col-12">
						<p><strong>List specific areas identified</strong><br>
                        <?php echo nl2br($su['wsList']);?></p>
					</div>
				</div>
			</div>
		</div>
    </div>
</div>
<?php } else {?>
<div class="row mt-4">
    <div class="col">
		<div class="card">
    		<div class="card-body">
                <h4 class="card-title section_title">Sign Up Questionnaire</h4>
                <p class="mt-3">The sign up questionnaire is yet to be started for this learner, start now by clicking the button below.</p>
                <a href="learner-aspirations.php">
                    <button type="button" class="btn btn-info btn-md waves-effect ml-3 mt-4">Start Sign Up Questionnaire</button>
                </a>
            </div>
            <div class="col">&nbsp;</div>
		</div>
	</div>
</div>
<?php }?>