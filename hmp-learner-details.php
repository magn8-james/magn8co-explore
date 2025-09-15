<div class="row mt-2">
    <div class="col-4">
        <div class="card">
            <div class="card-body">
                <div class="row section_title align-items-centre justify-content-md-between">
                    <h4 class="card-title mb-0"><div><i class="fas fa-id-badge mr-3"></i> Learner Details</div></h4> <a href="edit-hmp-learner.php?pid=<?php echo $pid; ?>&cid=<?php echo $cid; ?>&ccid=<?php echo $ccid; ?>&id=<?php echo $id; ?>" title="Edit Learner" class="white"><i class="fas fa-pencil-alt fa-md"></i></a>				
                </div>

                <h4 class="mt-3"><strong><?php echo $learner->firstName . " " . $learner->lastName;?></strong></h4>
                
                <p class="mt-3 row_border">
                    <i class="fas fa-phone mr-3"></i>  <?php echo $learner->tel; ?><br>
                    <i class="fas fa-envelope mr-3"></i> <a href="mailto:<?php echo $learner->emailAddress; ?>"><?php echo $learner->emailAddress; ?></a>
                </p>
                <p class="mt-3 row_border">
                    <i class="fas fa-home"></i> <strong>Address</strong><br>
                    <?php
                        $line1 = $learner->address1 != "" ? $learner->address1 : "";
                        $line2 = $learner->address2 != "" ? "<br>" . $learner->address2 : "";
                        $line3 = $learner->address3 != "" ? "<br>" . $learner->address3 : "";
                        $postcode = $learner->postcode != "" ? "<br>" . $learner->postcode : "";
                        echo $line1 . $line2 . $line3 . $postcode;
                    ?>
                </p>
                
                <div class="row row_border mt-3">
                    <div class="col-4"><strong>Gender: </strong></div>
                    <div class="col-8"><?php echo $learner->gender;?></div>
                </div>
                <div class="row row_border">
                    <div class="col-4"><strong>DOB: </strong></div>
                    <div class="col-8"><?php echo $learner->dob ? date('d-m-Y',strtotime($learner->dob)) : ''; ?></div>
                </div>
                <div class="row row_border">
                    <div class="col-4"><strong>NI Number: </strong></div>
                    <div class="col-8"><?php echo $learner->ni; ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="card">
            <div class="card-body">
                <div class="row section_title align-items-centre justify-content-md-between">
                    <h4 class="card-title mb-0"><div><i class="fas fa-id-badge mr-3"></i> Learner Options</div></h4>
                </div>
                
                <div class="row row_border mt-3">
                    <div class="col-4"><strong>Driving License: </strong></div>
                    <div class="col-8"><?php echo $learner->license != "" ? $learner->license : "No Data";?></div>
                </div>
                <div class="row row_border">
                    <div class="col-4"><strong>Access to a vehicle: </strong></div>
                    <div class="col-8"><?php echo $learner->vehicle != "" ? $learner->vehicle : "No Data"; ?></div>
                </div>
                <div class="row row_border">
                    <div class="col-4"><strong>License Restrictions: </strong></div>
                    <div class="col-8"><?php echo $learner->licenseRestrictions != "" ? $learner->licenseRestrictions : "No Data"; ?></div>
                </div>
                <div class="row row_border">
                    <div class="col-4"><strong>Armed Forces: </strong></div>
                    <div class="col-8"><?php echo $learner->served != "" ? $learner->served : "No Data"; ?></div>
                </div>
                <div class="row row_border">
                    <div class="col-4"><strong>Has CV: </strong></div>
                    <div class="col-8"><?php echo $learner->cv != "" ? $learner->cv : "No Data"; ?></div>
                </div>
                <div class="row row_border">
                    <div class="col-4"><strong>Days unable to work: </strong></div>
                    <div class="col-8"><?php echo $learner->unableInfo != "" ? $learner->unableInfo : "No Data"; ?></div>
                </div>
                <div class="row row_border">
                    <div class="col-4"><strong>Delay until work: </strong></div>
                    <div class="col-8"><?php echo $learner->workDelay != "" ? $learner->workDelay : "No Data"; ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="card">
            <div class="card-body">
                <div class="row section_title align-items-centre justify-content-md-between">
                    <h4 class="card-title mb-0"><div><i class="fas fa-id-badge mr-3"></i> Release</div></h4>
                </div>
                
                <div class="row row_border mt-3">
                    <div class="col-4"><strong>Release Date: </strong></div>
                    <div class="col-8"><?php echo $learner->releaseDate != "" ? $learner->releaseDate : "No Data";?></div>
                </div>
                <div class="row row_border">
                    <div class="col-4"><strong>Relase Area: </strong></div>
                    <div class="col-8"><?php echo $learner->releaseArea != "" ? $learner->releaseArea : "No Data"; ?></div>
                </div>
                <div class="row row_border">
                    <div class="col-4"><strong>Release Type: </strong></div>
                    <div class="col-8"><?php echo $learner->releaseType != "" ? $learner->releaseType : "No Data"; ?></div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row section_title align-items-centre justify-content-md-between">
                    <h4 class="card-title mb-0"><div><i class="fas fa-id-badge mr-3"></i> Career</div></h4>
                </div>
                
                <div class="row row_border mt-3">
                    <div class="col-4"><strong>Other Qualifications: </strong></div>
                    <div class="col-8"><?php echo $learner->otherQuals != "" ? $learner->otherQuals : "No Data";?></div>
                </div>
                <div class="row row_border">
                    <div class="col-4"><strong>Career Goals: </strong></div>
                    <div class="col-8"><?php echo $learner->careerGoals != "" ? $learner->careerGoals : "No Data"; ?></div>
                </div>
            </div>
        </div>
    </div>
</div>