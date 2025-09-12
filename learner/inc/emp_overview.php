<div class="row mt-4">
    <div class="col-4">
        <div class="card">
            <div class="card-body">
                <div class="row section_title align-items-centre justify-content-md-between">
                    <h4 class="card-title mb-0">
                        <div><i class="fas fa-id-badge mr-3"></i> Company Details</div>
                    </h4> <a href="edit-employer.php?eid=<?php echo $eid;?>" title="Edit Company" class="white"><i
                            class="fas fa-pencil-alt fa-md"></i></a>
                </div>
                <h4 class="mt-3"><strong><?php echo $emp['companyName'];?></strong></h4>

                <p class="mt-3">
                    <i class="fas fa-phone mr-3"></i> +<?php echo $emp['companyTel'];?><br>
                    <i class="fas fa-envelope mr-3"></i> <a
                        href="mailto:<?php echo $emp['companyEmail'];?>"><?php echo $emp['companyEmail'];?></a><br>
                    <i class="fas fa-globe mr-3"></i> <?php echo $emp['website'];?>
                </p>
                <p class="mt-3">
                    <?php  
                        $sector = $scdb->get_row("SELECT name FROM sectors WHERE ID = " . $emp['sector'] . ";")->name;
                        $location = $scdb->get_row("SELECT location FROM locations WHERE ID = " . $emp['location'] . ";")->location;
                    ?>
                    <i class="fas fa-map mr-3"></i> <?php echo $sector;?><br>
                    <i class="fas fa-map mr-3"></i> <?php echo $location;?>
                </p>
                <p class="mt-3">
                    <i class="fas fa-home"></i> <strong>Address</strong><br>
                    <?php 
                      if($emp['address2'] != ''){ $add2 = ',<br>'.$emp['address2']; } else { $add2 = ''; }
                      if($emp['address3'] != ''){ $add3 = ',<br>'.$emp['address3']; } else { $add3 = ''; }
                      if($emp['postcode'] != ''){ $postcode = ',<br>'.$emp['postcode']; } else { $postcode = ''; }
                      echo $emp['address1'].$add2.$add3.$postcode;?>
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title"><i class="fas fa-id-badge mr-3"></i> Contact</h4>
                <?php
                
                    $contacts = $scdb->get_results("SELECT * FROM employer_contacts WHERE contactEmployer = " . $eid . " ORDER BY contactName ASC");
                    foreach ($contacts as $contact) {
                ?>
                <h4 class="mt-3"><strong><?php echo $contact->contactName . " - " . $contact->contactRole;?></strong>
                </h4>

                <p class="mt-3">
                    <i class="fas fa-phone mr-3"></i> <?php echo $contact->contactTel;?> <br>
                    <i class="fas fa-envelope mr-3"></i> <a
                        href="mailto:<?php echo $contact->contactEmail;?>"><?php echo $contact->contactEmail;?></a>
                </p>
                <?php } ?>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title"><i class="fas fa-pound-sign mr-3"></i> Coverage Area</h4>
                <h4 class="mt-3"><strong><?php echo $coverage['name'];?></strong></h4>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title"><i class="fas fa-user mr-3"></i> Internal Owner</h4>
                <?php $user = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '".$emp['intID']."'", ARRAY_A)[0];?>
                <h4 class="mt-3"><strong><?php echo $user['firstName']." ".$user['lastName'];?></strong></h4>
            </div>
        </div>

    </div>
    <div class="col-8">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title"><i class="fas fa-users mr-3"></i> Placed Learners</h4>


                <table id="example" class="table display table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Learner Name</th>
                            <th>Interview Date</th>
                            <th>Start Date</th>
                            <th>Still Employed?</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $empws = $scdb->get_results("SELECT * FROM employed WHERE empID = '".$eid."'");
                        foreach($empws as $empw){?>
                        <tr>
                            <td><?php echo date('jS M Y',strtotime($empw->start_date));?></td>
                            <td><?php echo date('jS M Y',strtotime($empw->end_date));?></td>
                            <td>&pound;<?php echo number_format($empw->window_value,2);?></td>
                            <td><a href="edit-funding-window.php?id=<?php echo $empw->ID;?>"
                                    title="Edit Funding Window"><i class="fas fa-pencil-alt fa-lg"></i></a></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>