<div class="row mt-4">
	<div class="col-12">
		<div class="card">
            <div class="card-body">
                <h4 class="card-title section_title"><i class="fas fa-users mr-3"></i> Active Placements</h4>
                <div class="table-responsive">
                    <table class="table display table-bordered table-striped examples">
                        <thead>
                            <tr>
                                <th>Job Title</th>
                                <th>Skillset</th>
                                <th>Contract Type</th>
								<th>Contract Length</th>
                                <th>Revenue</th>
								<th>Salary</th>
								<th>Profit</th>
								<th>Candidate</th>
								<th>Tools</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $jobs = $scdb->get_results("SELECT * FROM jobs WHERE empID = '".$eid."' AND status = '3'");
                            foreach($jobs as $job){
								$trade = $scdb->get_results("SELECT * FROM trades WHERE ID = '".$job->skillset."'", ARRAY_A)[0];
								$place = $scdb->get_results("SELECT * FROM jobs_placed WHERE jobID = '".$job->ID."'", ARRAY_A)[0];
								$cus = getCandidate($place['candID']);
								$hours = $job->contractLength * $job->hpd;
								$rev = $hours*$job->cph;
								$sal = $hours*$job->salary;
								$profit = $rev-$sal;
								$status = getJobStatus($job->status);
                            ?>											
                            <tr>
                                <td><?php echo $job->jobTitle;?></td>
								<td><?php echo $trade['trade'];?></td>
                                <td><?php echo $job->contractType;?></td>
                                <td><?php echo $job->contractLength;?></td>
								<td>&pound;<?php echo $rev;?></td>
                                <td>&pound;<?php echo $sal;?></td>
								<td>&pound;<?php echo number_format($profit,2);?></td>
								<td><?php echo $cus['firstName']." ".$cus['lastName'];?></td>
                                <td><a href="view-job.php?eid=<?php echo $eid;?>&jid=<?php echo $job->ID;?>"><i class="fas fa-search fa-lg"></i></a></td>
                            </tr>
                            <?php } ?>

                        </tbody>
                    </table>
                </div>        
            </div>
        </div>
	</div>    
</div>
<div class="row mt-4">
	<div class="col-12">
		<div class="card">
            <div class="card-body">
                <h4 class="card-title section_title"><i class="fas fa-users mr-3"></i> Past Placements</h4>
                <div class="table-responsive">
                    <table class="table display table-bordered table-striped examples">
                        <thead>
                            <tr>
                                <th>Job Title</th>
                                <th>Skillset</th>
                                <th>Contract Type</th>
								<th>Contract Length</th>
                                <th>Revenue</th>
								<th>Salary</th>
								<th>Profit</th>
								<th>Candidate</th>
								<th>Tools</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $jobs = $scdb->get_results("SELECT * FROM jobs WHERE empID = '".$eid."' AND status = '4'");
                            foreach($jobs as $job){
								$trade = $scdb->get_results("SELECT * FROM trades WHERE ID = '".$job->skillset."'", ARRAY_A)[0];
								$place = $scdb->get_results("SELECT * FROM jobs_placed WHERE jobID = '".$job->ID."'", ARRAY_A)[0];
								$cus = getCandidate($place['candID']);
								$hours = $job->contractLength * $job->hpd;
								$rev = $hours*$job->cph;
								$sal = $hours*$job->salary;
								$profit = $rev-$sal;
								$status = getJobStatus($job->status);
                            ?>											
                            <tr>
                                <td><?php echo $job->jobTitle;?></td>
								<td><?php echo $trade['trade'];?></td>
                                <td><?php echo $job->contractType;?></td>
                                <td><?php echo $job->contractLength;?></td>
								<td>&pound;<?php echo $rev;?></td>
                                <td>&pound;<?php echo $sal;?></td>
								<td>&pound;<?php echo number_format($profit,2);?></td>
								<td><?php echo $cus['firstName']." ".$cus['lastName'];?></td>
                                <td><a href="view-job.php?eid=<?php echo $eid;?>&jid=<?php echo $job->ID;?>"><i class="fas fa-search fa-lg"></i></a></td>
                            </tr>
                            <?php } ?>

                        </tbody>
                    </table>
                </div>               
            </div>
        </div>
	</div>    
</div>