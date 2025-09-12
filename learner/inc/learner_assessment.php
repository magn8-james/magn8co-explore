<?php 
	$aqs = $scdb->get_results("SELECT * FROM learner_answered_questions WHERE learnerID = '".$cus['ID']."'", ARRAY_A);
	if($aqs)
	{
?>
<div class="row mt-4">
    <div class="col-12">
		<div class="card">
    		<div class="card-body">
				<form class="form-horizontal" method="post">
					<div class="row section_title align-items-centre justify-content-md-between">
						<h2 class="card-title mb-0"><div>Previous Attempt:</div></h2>
						<button type="submit" name="redo_assessment" value="redo_assessment" class="btn btn-info btn-lg waves-effect waves-light"><i class='fas fa-redo-alt'></i></button>
					</div>
				</form>
<?php
		foreach ($aqs as $question) 
		{
?>
                <?php
					if ($question['correctAnswer'] == $question['learnerAnswer'])
					{
						$style = 'background-color: #00cc0055;padding: 7px;border-radius: 5px;width:fit-content;';
					}
					else
					{
						$style = 'background-color: #cc000055;padding: 7px;border-radius: 5px;width:fit-content;';
					}
				?>
				<div class="row row_border mt-4">
					<div class="col-12">
						<h3><?php echo "[Level " . $question['questionDifficulty'] . "] " ?><strong><?php echo $question['questionTitle']; ?></strong></h3>
						<p style="<?php echo $style ?>"><?php echo $question['learnerAnswer'] ?></p>
					</div>
				</div>
<?php 
		}
?>
			</div>
		</div>
    </div>
</div>
<?php 
	} 
	else 
	{ 
?>
<div class="row mt-4">
    <div class="col">
		<div class="card">
    		<div class="card-body">
				<h4 class="card-title">Skills Assessment</h4>
				<form class="form-horizontal p-t-20" method="post">
					<div class="form-group row">
						<div class="col-4">
							<label class="row align-items-center mt-4">
								<div class="col-2 text-center">
									<input type="checkbox" name="subjects[]" class="jp-tick" value="1" checked>
								</div>
								<div class="col-9">
									<span class="control-label">Maths</span>
								</div>
							</label>
						</div>
						<div class="col-4">
						<label class="row align-items-center mt-4">
								<div class="col-2 text-center">
									<input type="checkbox" name="subjects[]" class="jp-tick" value="2" checked>
								</div>
								<div class="col-9">
									<span class="control-label">English</span>
								</div>
							</label>
						</div>
						<div class="col-4">
						<label class="row align-items-center mt-4">
								<div class="col-2 text-center">
									<input type="checkbox" name="subjects[]" class="jp-tick" value="3">
								</div>
								<div class="col-9">
									<span class="control-label">ICT</span>
								</div>
							</label>
						</div>
					</div>
					<div class="form-group row">
						<div class="col-sm-9">
							<button type="submit" name="begin_assessment" value="begin_assessment" class="btn btn-info btn-lg waves-effect waves-light">Start Assessment</button>
						</div>
					</div>
				</form>		
			</div>
		</div>
	</div>
</div>
<?php 
		if (isset($errorMessage))
		{ 
?>
		<div class="row mt-4">
		    <div class="col-12">
				<div class="card">
    				<div class="card-body" style="background-color: #CC000088;">
						<h4 class="card-title">There was an error validating this link.</h4>
					</div>
				</div>
			</div>
		</div>
<?php
		}
	}
?>