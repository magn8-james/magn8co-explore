<div class="row">
    <div class="col-12 col-md-8">
        <div class="card">
            <div class="card-body">
                <?php if ($message) { ?>
                    <div class="more_bg">
                        <?php echo $message; ?>
                    </div>
                <?php } ?>
                <div class="row" style="background: #edf1f5;padding: 10px; margin-top: 15px;">
                    <div class="col-12 col-md-4">
                        <h3><strong><?php echo $cohort['courseName'];?></strong></h3>
                        <p><?php echo $cohort['aimName'] . " - " . $cohort['aimRef']; ?><br><?php echo $cohort['firstName'] . " " . $cohort['lastName']; ?><br><?php echo date('jS F Y', strtotime($cohort['start_date'])) . " - " . date('jS F Y', strtotime($cohort['end_date'])); ?></p>
                    </div>
                </div>
                <div class="table-responsive mt-40">
                    <table id="example" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Learner Name</th>
                                <th>Tel</th>
                                <th>Email</th>
                                <th>Documents</th>
                                <th>Tools</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            foreach($learners as $learner)
                            {
                                $ln = $scdb->get_results("SELECT * FROM leads WHERE ID = '".$learner->learnerID."'", ARRAY_A)[0];
                                $assessmentID = $scdb->get_row("SELECT * FROM assessments WHERE leadID = " . $ln['ID'] . ";")->ID;
                                $IDStatusID = $scdb->get_row("SELECT status FROM assessment_identification WHERE assessmentID = " . $assessmentID . ";")->status;
                                if ($IDStatusID == 2)
                                {
                                    $IDStatus = "Complete";
                                }
                                else if ($IDStatusID == 1)
                                {
                                    $IDStatus = "pending Review";
                                }
                                else
                                {
                                    $IDStatus = "Not Submitted";
                                }
                                ?>
                                <tr>
                                    <td><?php echo $ln['firstName']." ".$ln['lastName'];?></td>
                                    <td><?php echo $ln['tel'];?></td>
                                    <td><?php echo $ln['emailAddress'];?></td>
                                    <td class="IDStatus_<?php echo $IDStatusID ? $IDStatusID : "0"; ?>"><?php echo $IDStatus; ?></td>
                                    <td align="center"><a href="get-learner.php?id=<?php echo $ln['ID'];?>" title="view profile"><i class="fas fa-search fa-lg"></i></a> <a href="remove-learner.php?id=<?php echo $ln['ID'];?>&cid=<?php echo $id;?>" title="remove learner"><i class="fas fa-trash-alt fa-lg ml-3" style="color:red;"></i></a></td>
                                </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Send Email to all Learners</h4>
                    <p class="mt-3">Choose an email template from below:</p>
                    <?php if (isset($errorMessage) && strlen($errorMessage) >= 1) { ?>
                        <p class="mt-2" style="color: red;"><?php echo $errorMessage; ?></p>
                    <?php } ?>
                    <form method="post">
                        <select name="email_type" class="form-control">
                            <option value="" selected>--- please select ---</option>
                            <?php $emails = $scdb->get_results("SELECT * FROM emails WHERE active = 1 AND emType = '1'");
                            foreach($emails as $email){?>
                                <option value="<?php echo $email->ID;?>"><?php echo $email->subject;?></option>
                            <?php } ?>
                        </select>
                        <button type="submit" class="btn btn-md btn-success mt-4">Send Email</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Add Learner To Cohort</h4>
                    <form action="add-learner-to-cohort.php">
                        <input type="text" name="search" placeholder="Search learners..." class="form-control">
                        <button type="submit" class="btn btn-md btn-success mt-4">Search</button>
                        <input type="hidden" name="cohortID" value="<?php echo $id;?>">
                    </form>
                </div>
            </div>
        </div>
        <?php if($cohort['online']) { ?>
        <div class="card">
            <div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Update Teams Link</h4>
                    <p>NOTE: Updating the Teams link will send out an email and SMS to all learners on the cohort!</p>
                    <form method="post">
                        <input type="text" name="teamsLink" placeholder="https://teams.microsoft.com/abc123" class="form-control" value="<?php echo $cohort['meetingLink'];?>">
                        <button type="submit" class="btn btn-md btn-success mt-4">Update</button>
                        <input type="hidden" name="cohortID" value="<?php echo $id;?>">
                    </form>
                </div>
            </div>
        </div>
        <?php }?>
    </div>
</div>