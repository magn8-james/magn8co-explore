<!--- PAGE CONTENT --->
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
                    <div class="col-12 col-md-8">
                        <h3><strong><?php echo $cohort['courseName'];?></strong></h3>
                        <p><?php echo $cohort['firstName'] . " " . $cohort['lastName']; ?><br><?php echo date('jS F Y', strtotime($cohort['start_date'])) . " - " . date('jS F Y', strtotime($cohort['end_date'])); ?></p>
                    </div>
                </div>

                <div class="table-responsive mt-40">
                    <table id="example2" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th colspan="2"></th>
                                <?php 
                                    $days = $scdb->get_results("SELECT DISTINCT sessionDate FROM prison_aim_register par LEFT JOIN prison_cohort_aims pca ON par.cohortAimID = pca.ID WHERE pca.cohortID = " . $ccid . ";");
                                    foreach ($days AS $day)
                                    {
                                        $sessions = $scdb->get_var("SELECT COUNT(*) FROM (SELECT DISTINCT sessionStart, sessionEnd FROM prison_aim_register par LEFT JOIN prison_cohort_aims pca ON par.cohortAimID = pca.ID WHERE pca.cohortID = " . $ccid . " AND par.sessionDate = " . $day->sessionDate . ") AS uniqueSessions;");
                                ?>
                                        <th colspan="<?php echo $sessions; ?>"><?php echo date("jS F", $day->sessionDate); ?></th>
                                <?php
                                    }
                                ?>
                            </tr>
                            <tr>
                                <th>Learner</th>
                                <th>Attendance</th>
                                <?php 
                                    foreach ($days AS $day)
                                    {
                                        $sessions = $scdb->get_results("SELECT DISTINCT sessionStart, sessionEnd FROM prison_aim_register par LEFT JOIN prison_cohort_aims pca ON par.cohortAimID = pca.ID WHERE pca.cohortID = " . $ccid . " AND par.sessionDate = " . $day->sessionDate . ";");
                                        foreach ($sessions AS $session)
                                        {
                                ?>
                                            <th><?php echo date("G:i", $session->sessionStart) . " - " . date("G:i", $session->sessionEnd); ?></th>
                                <?php
                                        }
                                    }
                                ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $learners = $scdb->get_results("SELECT * FROM learner_prison_courses WHERE cohortID = '".$ccid."'");
                                foreach($learners as $learner)
                                {
                                    $sessions = $scdb->get_results("SELECT mark FROM prison_aim_register par LEFT JOIN prison_cohort_aims pca ON par.cohortAimID = pca.ID WHERE pca.cohortID = " . $ccid . " AND par.learnerID = " . $learner->learnerID . ";");
                                    $ln = $scdb->get_row("SELECT * FROM prison_leads WHERE ID = '".$learner->learnerID."';");
                            ?>
                                    <tr>
                                        <td><?php echo $ln->firstName . " " . $ln->lastName;?></td>
                                        <td><?php echo "100%";?></td>
                                        <?php 
                                            foreach ($sessions AS $session)
                                            {
                                        ?>  
                                                <td><?php echo $session->mark; ?></td>
                                        <?php
                                            }
                                        ?>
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
    <div class="col-12 col-md-4">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title">Upload Register</h4>
                <div class="policy_side">
                    <p class="mt-3">Upload a CSV to update the register for this cohort:</p>
                    <form method="post" enctype="multipart/form-data">
                        <input type="file" name="fileToUpload" class="dropify">
                        <button type="submit" class="btn btn-md btn-success mt-3" name="upload_register" value="upload_register">Upload Register</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>