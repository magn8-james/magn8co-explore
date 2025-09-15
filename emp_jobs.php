<div class="row mt-4">
    <div class="col-12 col-md-12">
        <div class="card">
            <div class="card-body">								

                <div class="table-responsive mt-40">
                    <table id="example" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Employer</th>
                                <th>Contact Name</th>
                                <th>Contact Tel</th>
                                <th>Funding Area</th>
                                <th>Tools</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $employers = $scdb->get_results("SELECT * FROM employers ORDER BY companyName ASC");
                            foreach($employers as $employer){
                                $sof = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_SOF WHERE code = '".$employer->sof."'", ARRAY_A)[0];

                            ?>											
                            <tr>
                                <td><?php echo $employer->companyName;?></td>
                                <td><?php echo $employer->contactName;?></td>
                                <td><?php echo $employer->contactTel;?></td>
                                <td><?php echo $sof['be_display'];?></td>
                                <td><a href="view-employer.php?eid=<?php echo $employer->ID;?>"><i class="fas fa-search fa-lg"></i></a></td>
                            </tr>
                            <?php } ?>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>