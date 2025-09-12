<div class="row p-20">
    <div class="col-sm-4">
        <div class="card">
            <div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Referral Code</h4>
                    <div class="row">
                        <div class="col-6">
                            <label class="mb-0">Referral Code:</label>
                            <h4><?php echo $cus['ID']; ?></h4>
                        </div>
                    </div>
                    <form method="post">
                        <button type="submit" class="btn btn-md btn-success mt-2" name="sendReferralCode" value="sendReferralCode">Send Referral Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-8">
        <div class="card">
            <div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Referred Learners</h4>
                    <table id="documents-table" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Learner</th>
                                <th>Course</th>
                                <th>Days Attended</th>
                                <th>Voucher</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $referredLearners = $scdb->get_results("SELECT * FROM leads WHERE referredBy = '" . $cus['ID'] . "';");
                                if (is_array($referredLearners) && !empty($referredLearners)) {
                                    foreach ($referredLearners as $referredLearner) 
                                    { 
                                        $courseName = $scdb->get_var("SELECT c.courseName as courseName FROM learner_courses lc LEFT JOIN courses c ON lc.courseID = c.ID WHERE lc.learnerID = " . $referredLearner->ID . " ORDER BY lc.ID ASC LIMIT 1;");
                                        $daysAttended = $scdb->get_var("SELECT COUNT(DISTINCT regDate) AS count FROM cohort_aim_register WHERE learnerID = '" . $referredLearner->ID . "';");
                                ?>
                                        <tr>
                                            <td><?php echo $referredLearner->firstName . " " . $referredLearner->lastName; ?></td>
                                            <td><?php echo isset($courseName) ? $courseName : "Not booked on course"; ?></td>
                                            <td><?php echo $daysAttended; ?></td>
                                            <td>
                                                <?php 
                                                    if ($referredLearner->referredVoucher == 0) 
                                                    { 
                                                ?>
                                                        <a href="toggle-sent-voucher.php?id=<?php echo $referredLearner->ID; ?>" style="cursor: pointer; color:green;" class="delete" title="Mark as Sent"><i class="fas fa-lg fa-share"></i></a>
                                                <?php 
                                                    } 
                                                    else
                                                    {
                                                ?>
                                                        Sent
                                                <?php
                                                    }
                                                ?>
                                            </td>
                                        </tr>
                                <?php 
                                    } 
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>