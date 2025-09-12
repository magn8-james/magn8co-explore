<div class="row">
    <div class="col-12 col-md-12">
        <div class="row">
            <div class="col-4">
                <div class="card">
                    <div class="card-body">
                        <div class="row section_title align-items-centre justify-content-md-between">
                            <h4 class="card-title mb-0">
                                <div><i class="fas fa-id-badge mr-3"></i> Prison Details
                                </div>
                            </h4> <a href="edit-prison.php?pid=<?php echo $pid;?>" title="Edit Centre" class="white"><i
                                    class="fas fa-pencil-alt fa-md"></i></a>
                        </div>


                        <p class="mt-3">
                            <i class="fas fa-phone mr-3"></i>
                            <?php echo $p['prisonTel'];?><br>
                            <i class="fas fa-envelope mr-3"></i> <a
                                href="mailto:<?php echo $p['prisonEmail'];?>"><?php echo $p['prisonEmail'];?></a><br>

                        </p>
                        <p class="mt-3">
                            <i class="fas fa-home"></i> <strong>Address</strong><br>
                            <?php 
                                                      if($p['address2'] != ''){ $add2 = ',<br>'.$p['address2']; } else { $add2 = ''; }
                                                      if($p['address3'] != ''){ $add3 = ',<br>'.$p['address3']; } else { $add3 = ''; }
                                                      if($p['postcode'] != ''){ $postcode = ',<br>'.$p['postcode']; } else { $postcode = ''; }
                                                      echo $p['address1'].$add2.$add3.$postcode;?>
                        </p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title section_title"><i class="fas fa-id-badge mr-3"></i> Contacts</h4>
                        <?php
                            
                            $contacts = $scdb->get_results("SELECT * FROM prison_contacts WHERE contactPrison = " . $pid . " ORDER BY contactName ASC");
                            
                            foreach ($contacts as $contact) {
                        ?>
                        <h4 class="mt-3">
                            <strong><?php echo $contact->contactName . " - " . $contact->contactRole;?></strong>
                        </h4>

                        <p class="mt-3">
                            <i class="fas fa-phone mr-3"></i> <?php echo $contact->contactTel;?> <br>
                            <i class="fas fa-envelope mr-3"></i> <a
                                href="mailto:<?php echo $contact->contactEmail;?>"><?php echo $contact->contactEmail;?></a>
                        </p>
                        <?php } ?>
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
                                    <th>Tools</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $leads = $scdb->get_results("SELECT * FROM prison_leads WHERE prison = '" . $pid ."'");
                                    foreach($leads as $lead){
                                        ?>
                                <tr>
                                    <td><?php echo $lead->firstName . " " . $lead->lastName;?></td>
                                    <td><?php echo $lead->emailAddress;?></td>
                                    <td><?php echo $lead->tel;?></td>
                                    <td align="center"><a
                                            href="view-hmp-learner.php?pid=<?php echo $pid; ?>&id=<?php echo $lead->ID;?>"
                                            title="view profile"><i class="fas fa-search fa-lg"></i></a></td>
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