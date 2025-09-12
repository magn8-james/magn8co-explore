<div class="row mt-4">
    <div class="col-12 col-md-12">
        <div class="card">
            <div class="card-body">								
				<div class="justify-content-right mt-4"><a href="add-job.php?eid=<?php echo $eid;?>" ><button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fas fa-user-plus"></i> Add Job</button></a></div>
                <div class="table-responsive mt-40">
                    <table id="example2" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Job Title</th>
                                <th>Sector</th>
                                <th>Contract Type</th>
                                <th>Hours per Week</th>
								<th>Salary</th>
                                <th>Open Positions</th>
								<th>Interviews Booked</th>
								<th>Tools</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $jobs = $scdb->get_results("SELECT * FROM jobs WHERE empID = '".$eid."'");
                            foreach($jobs as $job){
								$interviews = $scdb->get_var("SELECT COUNT(*) FROM interviews WHERE jobID = '".$job->ID."'");
                            ?>											
                            <tr>
                                <td><?php echo $job->jobTitle;?></td>
								<td>
									<?php 
													
                                    $sectors = $scdb->get_results("SELECT * FROM programmes WHERE active = 1 AND ((programme != 'Maths') AND (programme != 'English'))", ARRAY_A);
										$programmes = unserialize($job->sector);
                                        foreach ($sectors as $i => $prog) {													
                                        $show_sec = in_array($prog['ID'], $programmes) ? $prog['programme']."<br>" : '';
                                        echo $show_sec;
                                    } ?>
								</td>
                                <td><?php echo $job->contractType;?></td>
                                <td><?php echo $job->hpw;?></td>
								<td><?php echo $job->salary;?></td>
                                <td><?php echo $job->positions;?></td>
								<td><?php echo $interviews;?></td>
                                <td><a href="view-job.php?eid=<?php echo $employer->ID;?>&jid=<?php echo $job->ID;?>"><i class="fas fa-search fa-lg"></i></a></td>
                            </tr>
                            <?php } ?>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>