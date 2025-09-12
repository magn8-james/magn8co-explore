<div class="row mt-2">
    <div class="col-12 col-md-12">

        <div class="row">
            <div class="col-12 col-md-12">
                <div class="row">
                    <div class="col-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="row section_title align-items-centre justify-content-md-between">
                                    <h4 class="card-title mb-0">
                                        <div><i class="fas fa-id-badge mr-3"></i> Job Centre Details
                                        </div>
                                    </h4> <a href="edit-job-centre.php?jcid=<?php echo $jcid;?>" title="Edit Centre"
                                        class="white"><i class="fas fa-pencil-alt fa-md"></i></a>
                                </div>
                                <h4 class="mt-3"><strong><?php echo $jc['companyName'];?></strong></h4>

                                <p class="mt-3">
                                    <i class="fas fa-phone mr-3"></i>
                                    <?php echo $jc['companyTel'];?><br>
                                    <i class="fas fa-envelope mr-3"></i> <a
                                        href="mailto:<?php echo $jc['companyEmail'];?>"><?php echo $jc['companyEmail'];?></a><br>
                                    <i class="fas fa-globe mr-3"></i> <?php echo $jc['website'];?>
                                </p>
                                <p class="mt-3">
                                    <i class="fas fa-home"></i> <strong>Address</strong><br>
                                    <?php 
                                                      if($jc['address2'] != ''){ $add2 = ',<br>'.$jc['address2']; } else { $add2 = ''; }
                                                      if($jc['address3'] != ''){ $add3 = ',<br>'.$jc['address3']; } else { $add3 = ''; }
                                                      if($jc['postcode'] != ''){ $postcode = ',<br>'.$jc['postcode']; } else { $postcode = ''; }
                                                      echo $jc['address1'].$add2.$add3.$postcode;?>
                                </p>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title"><i class="fas fa-id-badge mr-3"></i> Contact</h4>
                                <h4 class="mt-3"><strong><?php echo $jc['contactName'];?></strong></h4>

                                <p class="mt-3">
                                    <i class="fas fa-phone mr-3"></i>
                                    <?php echo $jc['contactTel'];?><br>
                                    <i class="fas fa-envelope mr-3"></i> <a
                                        href="mailto:<?php echo $jc['contactEmail'];?>"><?php echo $jc['contactEmail'];?></a>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title"><i class="fas fa-users mr-3"></i>
                                    Supplied Learners</h4>


                                <table id="example" class="table display table-bordered table-striped">
                                    <thead>
                                    <tr>
                                        <th>Learner Name</th>
                                        <th>Email Address</th>
                                        <th>Telephone</th>
                                        <th>Employed?</th>
                                        <th>Tools</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $leads = $scdb->get_results("SELECT leadID, employmentCode FROM onboarding_employment WHERE centreID = '" . $jcid ."' AND centreType = '1'");
                                        foreach($leads as $lead){
                                            $learners = $scdb->get_row("SELECT firstName, lastName, emailAddress, tel FROM leads WHERE ID = '" . $lead->leadID . "'");
                                            ?>
                                            <tr>
                                                <td><?php echo $learners->firstName . " " . $learners->lastName;?></td>
                                                <td><?php echo $learners->emailAddress;?></td>
                                                <td><?php echo $learners->tel;?></td>
                                                <td><?php echo $lead->employmentCode == "10" ? 'Employed' : 'Not Employed' ;?></td>
                                                <td align="center"><a href="get-learner.php?id=<?php echo $lead->leadID;?>" title="view profile"><i class="fas fa-search fa-lg"></i></a></td>
                                            </tr>
                                        <?php }
                                    ?>
                                </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>