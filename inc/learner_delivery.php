<?php
	$chts = $scdb->get_results("SELECT * FROM learner_courses WHERE learnerID = '".$cus['ID']."'");
	$allAims = array();
	foreach($chts as $cht)
	{
		$aims = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '".$cht->cohortID."'");
		foreach($aims as $aim)
		{
			array_push($allAims, $aim);
		}
	}
?>
<div class="row mt-4">
	<div class="col-12">
		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Register Sessions</div></h4>			
				</div>

				<?php
					foreach ($allAims as $aim)
					{
				?>
					<div class="col-12">
						<strong>
						<?php 
							$cohortNum = $scdb->get_results("SELECT cohortNumber FROM course_cohorts WHERE ID = '".$aim->cohortID."'", ARRAY_A)[0];
							$aglh = $scdb->get_var("SELECT SUM(sessionLength) FROM cohort_aim_register WHERE cohortAimID = '".$aim->ID."' AND learnerID = '".$cus['ID']."'");
						?>
						</strong>
					</div>
					<div class="row">
						<div class="table-responsive mt-3 col-8">
							<table id="examples" class="table table-striped table-bordered nowrap" cellspacing="0" width="100%">
								<thead>
									<tr>
										<th colspan="3" style="background:white;color:black;border:none;"><?php echo "Cohort Number: " . $cohortNum['cohortNumber']; ?></th>
									</tr>
									<tr>
										<th style="min-width:100px;text-align:center;background:black;">Date</th>
										<th style="min-width:100px;text-align:center;background:black;">Morning</th>
										<th style="min-width:100px;text-align:center;background:black;">Afternoon</th>
										<th style="min-width:100px;text-align:center;background:black;">Evening</th>
										<?php
											
										?>
									</tr>
								</thead>
								<tbody>
									<?php 
										$dateCheck = $scdb->get_var("SELECT COUNT(DISTINCT(regDate)) FROM cohort_aim_register WHERE cohortAimID = '".$aim->ID."'");
										if($dateCheck)
										{
											$fds = $scdb->get_results("SELECT DISTINCT(regDate) FROM cohort_aim_register WHERE cohortAimID = '".$aim->ID."' ORDER BY regDate ASC");
											foreach($fds as $fd)
											{
												$types = $scdb->get_results("SELECT DISTINCT(sessionType) FROM " . $aimRegister . " WHERE cohortAimID = '" . $id . "' AND regDate = '" . $fd->regDate . "';");
												$stCnt = $scdb->get_var("SELECT COUNT(DISTINCT(sessionType)) FROM cohort_aim_register WHERE cohortAimID = '".$aim->ID."' AND regDate = '".$fd->regDate."'");
												if($stCnt == 1)
												{ 
													$stCnt = 2; 
												}
												foreach ($types as $type) {
													if ($type->sessionType == 'Evening' || $type->sessionType == 'Full Day') {
														$stCnt += 1;
													}
												}
										?>
											<tr>
												<td><?php echo date('d/m/Y',strtotime($fd->regDate)); ?></td>
											<?php 
												$pu_am = 'N';
												$pu_pm = 'N';
												$pu_ev = 'N';

												$morning = $scdb->get_results("SELECT * FROM cohort_aim_register WHERE cohortAimID = '".$aim->ID."' AND learnerID = '".$cus['ID']."' AND sessionType = 'morning' AND regDate = '".$fd->regDate."'", ARRAY_A)[0];
												if(!$morning)
												{
													$morn_style = '';
													$att_am = 'n/a';
												} 
												else 
												{
													if($morning['attended'] == 'Authorised'){ $morn_style = 'style="background:#fceba6;text-align:center;"'; $att_am = 'Absent'; $pu_am = 'Y'; }
													if($morning['attended'] == 'Unauthorised'){ $morn_style = 'style="background:#f6c9ce;text-align:center;"'; $att_am = 'Absent'; $pu_am = 'Y'; }
													if($morning['attended'] == 'Partial Session'){ $morn_style = 'style="background:#a2c1e2;text-align:center;"'; $att_am = 'Partial Session'; $pu_am = 'Y'; }
													if($morning['attended'] == 'Present'){ $morn_style = 'style="background:#ceedd0;text-align:center;"'; $att_am = 'Present'; $pu_am = 'N'; }
												}
											
												$afternoon = $scdb->get_results("SELECT * FROM cohort_aim_register WHERE cohortAimID = '".$aim->ID."' AND learnerID = '".$cus['ID']."' AND sessionType = 'afternoon' AND regDate = '".$fd->regDate."'", ARRAY_A)[0];
												if(!$afternoon)
												{
													$aft_style = '';
													$att_pm = 'n/a';
												} 
												else 
												{
													if($afternoon['attended'] == 'Authorised'){ $aft_style = 'style="background:#fceba6;text-align:center;"'; $att_pm = 'Absent'; $pu_pm = 'Y'; }
													if($afternoon['attended'] == 'Unauthorised'){ $aft_style = 'style="background:#f6c9ce;text-align:center;"'; $att_pm = 'Absent'; $pu_pm = 'Y'; }
													if($afternoon['attended'] == 'Partial Session'){ $aft_style = 'style="background:#a2c1e2;text-align:center;"'; $att_pm = 'Partial Session'; $pu_pm = 'Y'; }
													if($afternoon['attended'] == 'Present'){ $aft_style = 'style="background:#ceedd0;text-align:center;"'; $att_pm = 'Present'; $pu_pm = 'N'; }
												}
												$evening = $scdb->get_results("SELECT * FROM cohort_aim_register WHERE cohortAimID = '".$aim->ID."' AND learnerID = '".$cus['ID']."' AND sessionType = 'evening' AND regDate = '".$fd->regDate."'", ARRAY_A)[0];
												if(!$evening)
												{
													$even_style = '';
													$att_ev = 'n/a';
												} 
												else 
												{
													if($evening['attended'] == 'Authorised'){ $even_style = 'style="background:#fceba6;text-align:center;"'; $att_ev = 'Absent'; $pu_ev = 'Y'; }
													if($evening['attended'] == 'Unauthorised'){ $even_style = 'style="background:#f6c9ce;text-align:center;"'; $att_ev = 'Absent'; $pu_ev = 'Y'; }
													if($evening['attended'] == 'Partial Session'){ $even_style = 'style="background:#a2c1e2;text-align:center;"'; $att_ev = 'Partial Session'; $pu_ev = 'Y'; }
													if($evening['attended'] == 'Present'){ $even_style = 'style="background:#ceedd0;text-align:center;"'; $att_ev = 'Present'; $pu_ev = 'N'; }
												}
											?>
												<td <?php echo $morn_style;?>>
													<?php 
														if($pu_am == 'Y')
														{
													?>
															<a href="#" class="morningBtn<?php echo $morning['ID'];?>"><?php echo $att_am;?></a>
													<?php 
														} 
														else 
														{ 
															echo $att_am; 
														} 
													?>
												</td>
												
												<td <?php echo $aft_style;?>>
													<?php 
														if($pu_pm == 'Y')
														{
													?>
															<a href="#" class="afternoonBtn<?php echo $afternoon['ID'];?>"><?php echo $att_pm;?></a>
													<?php 
														} 
														else 
														{ 
															echo $att_pm; 
														} 
													?>
												</td>

												<td <?php echo $even_style;?>>
													<?php 
														if($pu_ev == 'Y')
														{
													?>
															<a href="#" class="eveningBtn<?php echo $evening['ID'];?>"><?php echo $att_ev; ?></a>
													<?php 
														} 
														else 
														{ 
															echo $att_ev; 
														} 
													?>
												</td>
											</tr>
											<script>
												$('.morningBtn<?php echo $morning['ID']; ?>').on('click', function() {
													$('.modal-body').load('registerDetails.php?id=<?php echo $morning['ID']; ?>', function() {
														$('#regModal').modal({
															show: true
														});
														// $('#regModal').css("display", "block");
													});
												});
												$('.afternoonBtn<?php echo $afternoon['ID']; ?>').on('click', function() {
													$('.modal-body').load('registerDetails.php?id=<?php echo $afternoon['ID']; ?>', function() {
														$('#regModal').modal({
															show: true
														});
														// $('#myModal').css("display", "block");
													});
												});
												$('.eveningBtn<?php echo $evening['ID']; ?>').on('click', function() {
													$('.modal-body').load('registerDetails.php?id=<?php echo $evening['ID']; ?>', function() {
														$('#regModal').modal({
															show: true
														});
														// $('#myModal').css("display", "block");
													});
												});
												$('.seshBtn<?php echo $sesh['ID']; ?>').on('click', function() {
													$('.modal-body').load('registerDetails.php?id=<?php echo $sesh['ID']; ?>', function() {
														$('#regModal').modal({
															show: true
														});
														// $('#myModal').css("display", "block");
													});
												});
											</script>
										<?php
											} 
										}
									?>
								</tbody>
							</table>
						</div>
						<div class="table-responsive mt-3 col-4">
							<table id="examples" class="table table-striped table-bordered nowrap" cellspacing="0" width="100%">
								<thead>
									<tr>
										<th colspan="3" style="background:white;border:none;">.</th>
									</tr>
									<tr>
										<th style="min-width:100px;text-align:center;background:black;">Planned GLH</th>
										<th style="min-width:100px;text-align:center;background:black;">Actual GLH</th>
										<th style="min-width:100px;text-align:center;background:black;">Remaining GLH</th>
										<?php
											
										?>
									</tr>
								</thead>
								<tbody>
									<td><?php echo $aim->plh ?></td>
									<td><?php echo $aglh ?></td>
									<td><?php echo number_format($aim->plh - $aglh,2) ?></td>
								</tbody>
							</table>
						</div>
					</div>
				<?php 
					}
				?>
			</div>
		</div>
    </div>
</div>
<div class="row mt-4">
	<div class="col-12">
		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Marking Matrices</div></h4>
				</div>

				<?php
					foreach ($allAims as $aim)
					{
				?>
					<div class="col-12 mt-4">
						<strong>
						<?php 
							$cohortNum = $scdb->get_results("SELECT cohortNumber FROM course_cohorts WHERE ID = '".$aim->cohortID."'", ARRAY_A)[0];
							echo "Cohort Number: " . $cohortNum['cohortNumber'];
							$aglh = $scdb->get_var("SELECT SUM(sessionLength) FROM cohort_aim_register WHERE cohortAimID = '".$aim->ID."' AND learnerID = '".$cus['ID']."'");
						?>
						</strong>
					</div>
					<div class="table-responsive mt-2">
						<table id="examples" class="table table-striped table-bordered nowrap" cellspacing="0" width="100%">
							<thead>
								<tr>
									<th style="max-width:280px;text-align:center;text-wrap:wrap;">First Day of Learning Question</th>
									<?php
										$i = 1;
										$fds = $scdb->get_results("SELECT * FROM aim_titles WHERE aimID = '".$aim->aimID."' ORDER BY position_order ASC");
										foreach($fds as $fd)
										{ ?>
											<th style="max-width:280px;text-align:center;text-wrap:wrap;">Unit <?php echo $i;?> - <?php echo $fd->aimTitle;?></th>
										<?php 
											$i++; 
										}
									?>
								</tr>
							</thead>
							<tbody>
								<tr>
								<?php
									$fdol = $scdb->get_var("SELECT COUNT(*) FROM cohort_marking_matrix WHERE cohortAimID = '".$aim->ID."' AND learnerID = '".$cus['ID']."' AND fdol = '1'");
									$note = $scdb->get_results("SELECT * FROM cohort_marking_matrix WHERE cohortAimID = '".$aim->ID."' AND learnerID = '".$cus['ID']."' AND fdol = '1' AND note != ''", ARRAY_A)[0];
									if($fdol)
									{
										$fdol_style = 'style="background:#ceedd0;text-align:center;padding:5px 10px;min-width:150px;"';
										$fdol_prog = 'Completed';
									} 
									else 
									{
										$fdol_style = 'style="background:#f6c9ce;text-align:center;padding:5px 10px;min-width:150px;"';
										$fdol_prog = 'Not Started';
									}
									?>
                                        <td <?php echo $fdol_style;?>><?php echo $fdol_prog;?><?php if($note){?><a href="#" class="noteBtn<?php echo $note['ID'];?>"><i class="fas fa-envelope ml-2"></i></a><?php } ?></td>
                                	<?php
										$i = 1;
										$fds = $scdb->get_results("SELECT * FROM aim_titles WHERE aimID = '".$aim->aimID."' ORDER BY position_order ASC");
										foreach($fds as $fd)
										{
											$unit = $scdb->get_results("SELECT * FROM cohort_marking_matrix WHERE cohortAimID = '".$aim->ID."' AND learnerID = '".$cus['ID']."' AND aimTitleID = '".$fd->ID."'", ARRAY_A)[0];
											$note = $scdb->get_results("SELECT * FROM cohort_marking_matrix WHERE cohortAimID = '".$aim->ID."' AND learnerID = '".$cus['ID']."' AND aimTitleID = '".$fd->ID."' AND note != ''", ARRAY_A)[0];
											if($unit['progress'] == 'Completed')
											{
												$unit_style = 'style="background:#ceedd0;text-align:center;padding:5px 10px;min-width:150px;"';
												$unit_prog = 'Completed';
											} 
											if($unit['progress'] == 'In Progress')
											{
												$unit_style = 'style="background:#fceba6;text-align:center;padding:5px 10px;min-width:150px;"';
												$unit_prog = 'In Progress';
											} 
											if(!$unit || $unit['progress'] == 'Not Started')
											{
												$unit_style = 'style="background:#f6c9ce;text-align:center;padding:5px 10px;min-width:150px;"';
												$unit_prog = 'Not Started';
											}
										?>
											<td <?php echo $unit_style;?>><?php echo $unit_prog;?><?php if($note){?><a href="#" class="noteBtn<?php echo $note['ID'];?>"><i class="fas fa-envelope ml-2"></i><?php } ?></a></td>
									<?php 
										} 
									?>
                                    </tr>
								</tr>
							</tbody>
						</table>
					</div>
				<?php 
					}
				?>
			</div>
		</div>
    </div>
</div>
<div class="row mt-4">
	<div class="col-12">
		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Group Profiles</div></h4>			
				</div>

				<?php
					foreach ($allAims as $aim)
					{
				?>
					<div class="col-12 mt-4">
						<strong>
						<?php 
							$cohortNum = $scdb->get_results("SELECT cohortNumber FROM course_cohorts WHERE ID = '".$aim->cohortID."'", ARRAY_A)[0];
							echo "Cohort Number: " . $cohortNum['cohortNumber'];
							$aglh = $scdb->get_var("SELECT SUM(sessionLength) FROM cohort_aim_register WHERE cohortAimID = '".$aim->ID."' AND learnerID = '".$cus['ID']."'");
						?>
						</strong>
					</div>
					<div class="table-responsive mt-2">
						<table id="examples" class="table table-striped table-bordered nowrap" cellspacing="0" width="100%">
							<thead>
								<tr>
									<th>Date</th>
									<td>Date Added</td>
									<th>User</th>
									<th>View</th>
								</tr>
							</thead>
							<tbody>
								<?php
									$chs = $scdb->get_results("SELECT * FROM cohort_group_profile WHERE cohortAimID = '".$aim->ID."' AND learnerID = '".$cus['ID']."' ORDER BY regDate ASC");
									foreach($chs as $ch)
									{ ?>
										<tr>
											<td><?php echo date('d/m/Y',strtotime($ch->regDate));?></td>
											<td><?php echo date('d/m/Y h:ia',strtotime($ch->createDate));?></td>
											<td><?php
												$users = $scdb->get_results("SELECT * FROM accounts WHERE ID = '".$ch->userID."'", ARRAY_A)[0];
												$username = $users['firstName']." ".$users['lastName'];	
												echo $username;?></td>
											<td><button type="button" class="btn btn-info" data-toggle="modal" data-target="#profileModal<?php echo $ch->ID ?>"><i class="fas fa-search fa-lg"></i></button></td>
										</tr>
								<?php 
									} 
								?>
							</tbody>
						</table>
					</div>
					<?php
						$chs = $scdb->get_results("SELECT * FROM cohort_group_profile WHERE cohortAimID = '".$aim->ID."' AND learnerID = '".$cus['ID']."' ORDER BY regDate ASC");
						foreach($chs as $ch)
						{ 
					?>
							<div id="profileModal<?php echo $ch->ID ?>" class="modal fade" role="dialog">
								<div class="modal-dialog">
									<div class="modal-content">
										<div class="modal-header">
											<h4><strong><?php echo "Cohort Number: " . $cohortNum['cohortNumber'] . " - " . date('d/m/Y',strtotime($ch->regDate)); ?></strong></h4>
											<button type="button" class="close" data-dismiss="modal">&times;</button>
										</div>
										<div class="modal-body">
											<div class="form-group row">
												<div class="col-8">
													<label for="first_name" class="control-label"><strong>Additional Learning Needs</strong></label>                                        
													<div class="input-group">
														<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
														<div class="form-control"><?php echo $ch->aln;?></div>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-8">
													<label for="first_name" class="control-label"><strong>IT Issues</strong></label>                                        
													<div class="input-group">
														<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-desktop"></i></span></div>
														<div class="form-control"><?php echo $ch->itIssues;?></div>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-8">
													<label for="first_name" class="control-label"><strong>Strengths</strong></label>                                        
													<div class="input-group">
														<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
														<div class="form-control"><?php echo $ch->strengths;?></div>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-8">
													<label for="first_name" class="control-label"><strong>Areas For Development</strong></label>                                        
													<div class="input-group">
														<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
														<div class="form-control"><?php echo $ch->afd;?></div>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-8">
													<label for="first_name" class="control-label"><strong>Aid Progress Strategies</strong></label>                                        
													<div class="input-group">
														<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
														<div class="form-control"><?php echo $ch->pad;?></div>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-8">
													<label for="first_name" class="control-label"><strong>User</strong></label>                                        
													<div class="input-group">
														<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
														<div class="form-control">
															<?php
																$users = $scdb->get_results("SELECT * FROM accounts WHERE ID = '".$ch->userID."'", ARRAY_A)[0];
																$username = $users['firstName']." ".$users['lastName'];	
																echo $username;
															?>
														</div>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-8">
													<label for="first_name" class="control-label"><strong>Date Added</strong></label>                                        
													<div class="input-group">
														<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
														<div class="form-control"><td><?php echo date('d/m/Y h:ia',strtotime($ch->createDate));?></td></div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
					<?php 
						} 
					?>
				<?php 
					}
				?>
			</div>
		</div>
    </div>
</div>
<div class="row mt-4">
	<div class="col-12">
		<div class="card">
    		<div class="card-body">
				<div class="row section_title align-items-centre justify-content-md-between">
					<h4 class="card-title mb-0"><div>Learner Reflection</div></h4>			
				</div>

				<?php
					foreach ($allAims as $aim)
					{
				?>
					<div class="col-12 mt-4">
						<strong>
						<?php 
							$cohortNum = $scdb->get_results("SELECT cohortNumber FROM course_cohorts WHERE ID = '".$aim->cohortID."'", ARRAY_A)[0];
							echo "Cohort Number: " . $cohortNum['cohortNumber'];
							$aglh = $scdb->get_var("SELECT SUM(sessionLength) FROM cohort_aim_register WHERE cohortAimID = '".$aim->ID."' AND learnerID = '".$cus['ID']."'");
						?>
						</strong>
					</div>
					<div class="table-responsive mt-2">
						<table id="examples" class="table table-striped table-bordered nowrap" cellspacing="0" width="100%">
							<thead>
								<tr>
									<th>Date</th>
									<td>Date Added</td>
									<th>User</th>
									<th>View</th>
								</tr>
							</thead>
							<tbody>
								<?php
									$chs = $scdb->get_results("SELECT * FROM cohort_learner_reflection WHERE cohortAimID = '".$aim->ID."' AND learnerID = '".$cus['ID']."' ORDER BY regDate ASC");
									foreach($chs as $ch)
									{ ?>
										<tr>
											<td><?php echo date('d/m/Y',strtotime($ch->regDate));?></td>
											<td><?php echo date('d/m/Y h:ia',strtotime($ch->createDate));?></td>
											<td><?php
												$users = $scdb->get_results("SELECT * FROM accounts WHERE ID = '".$ch->userID."'", ARRAY_A)[0];
												$username = $users['firstName']." ".$users['lastName'];	
												echo $username;?></td>
											<td><button type="button" class="btn btn-info" data-toggle="modal" data-target="#feedbackModal<?php echo $ch->ID ?>"><i class="fas fa-search fa-lg"></i></button></td>
										</tr>
								<?php 
									} 
								?>
							</tbody>
						</table>
					</div>
					<?php
						$chs = $scdb->get_results("SELECT * FROM cohort_learner_reflection WHERE cohortAimID = '".$aim->ID."' AND learnerID = '".$cus['ID']."' ORDER BY regDate ASC");
						foreach($chs as $ch)
						{ 
					?>
							<div id="feedbackModal<?php echo $ch->ID ?>" class="modal fade" role="dialog">
								<div class="modal-dialog">
									<div class="modal-content">
										<div class="modal-header">
											<h4><strong><?php echo "Cohort Number: " . $cohortNum['cohortNumber'] . " - " . date('d/m/Y',strtotime($ch->regDate)); ?></strong></h4>
											<button type="button" class="close" data-dismiss="modal">&times;</button>
										</div>
										<div class="modal-body">
											<div class="form-group row">
												<div class="col-8">
													<label for="first_name" class="control-label"><strong>What you have learnt?</strong></label>                                        
													<div class="input-group">
														<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
														<div class="form-control"><?php echo $ch->whil;?></div>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-8">
													<label for="first_name" class="control-label"><strong>Maths and English Skills</strong></label>                                        
													<div class="input-group">
														<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-desktop"></i></span></div>
														<div class="form-control"><?php echo $ch->mae;?></div>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-8">
													<label for="first_name" class="control-label"><strong>Wider Skills</strong></label>                                        
													<div class="input-group">
														<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
														<div class="form-control"><?php echo $ch->ws;?></div>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-8">
													<label for="first_name" class="control-label"><strong>Personal Skills</strong></label>                                        
													<div class="input-group">
														<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
														<div class="form-control"><?php echo $ch->ps;?></div>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-8">
													<label for="first_name" class="control-label"><strong>Employment Skills</strong></label>                                        
													<div class="input-group">
														<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
														<div class="form-control"><?php echo $ch->employment;?></div>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-8">
													<label for="first_name" class="control-label"><strong>Tutor Feedback</strong></label>                                        
													<div class="input-group">
														<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
														<div class="form-control"><?php echo $ch->tutorFeedback;?></div>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-8">
													<label for="first_name" class="control-label"><strong>User</strong></label>                                        
													<div class="input-group">
														<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
														<div class="form-control">
															<?php
																$users = $scdb->get_results("SELECT * FROM accounts WHERE ID = '".$ch->userID."'", ARRAY_A)[0];
																$username = $users['firstName']." ".$users['lastName'];	
																echo $username;
															?>
														</div>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-8">
													<label for="first_name" class="control-label"><strong>Date Added</strong></label>                                        
													<div class="input-group">
														<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
														<div class="form-control"><td><?php echo date('d/m/Y h:ia',strtotime($ch->createDate));?></td></div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
					<?php 
						} 
					?>
				<?php 
					}
				?>
			</div>
		</div>
    </div>
</div>
<div class="modal fade" id="regModal" role="dialog">
	<div class="modal-dialog modal-dialog-centered">
		<!-- Modal content-->
		<div class="modal-content" style="max-width:70%;margin:auto;">
			<div class="modal-header">
				<h4 class="modal-title">Registration Notes</h4>
				<button type="button" class="close ml-3" data-dismiss="modal">&times;</button>

			</div>
			<div class="modal-body modal-back">

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>