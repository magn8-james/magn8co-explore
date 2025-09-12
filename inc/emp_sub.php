<div class="row mt-4">
    <div class="col-12 col-md-12">
        <div class="card">
            <div class="card-body">								
				<div class="justify-content-right mt-4"><a href="add-employer.php?sub=<?php echo $eid; ?>" ><button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fas fa-user-plus"></i> Add Sub Employer</button></a></div>
                <div class="table-responsive mt-40">
                    <table id="example3" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Employer Name</th>
                                <th>Contact Name</th>
                                <th>Contact Tel</th>
                                <th>Funding Area</th>
								<th>Tools</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $employers = $scdb->get_results("SELECT * FROM employers WHERE active > 0 AND parentID = " . $eid . " ORDER BY companyName ASC");
                                foreach($employers as $employer)
                                {
                                    $sof = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_SOF WHERE code = '".$employer->sof."'", ARRAY_A)[0];
                            ?>											
                                    <tr>
                                        <td><?php echo $employer->companyName;?></td>
                                        <td><?php echo $employer->contactName;?></td>
                                        <td><?php echo $employer->contactTel;?></td>
                                        <td><?php echo $sof['be_display'];?></td>
                                        <td><a href="view-employer.php?eid=<?php echo $employer->ID;?>"><i class="fas fa-search fa-lg"></i></a> &nbsp; <a href="del-employer.php?eid=<?php echo $employer->ID;?>"><i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a></td>
                                    </tr>
                            <?php 
                                } 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>