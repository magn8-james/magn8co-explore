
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
						<h4><strong><?php echo "Cohort Number: " . $cohort['cohortNumber'];?></strong></h4>
                        <p><?php echo $cohort['firstName'] . " " . $cohort['lastName']; ?><br><?php echo date('jS F Y', strtotime($cohort['start_date'])) . " - " . date('jS F Y', strtotime($cohort['end_date'])); ?></p>
                    </div>
                </div>

                <div class="table-responsive mt-40">
                    <table id="example" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Learner Name</th>
                                <th>Tel</th>
                                <th>Email</th>
                                <th>Attended</th>
                                <th>Tools</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $learners = $scdb->get_results("SELECT * FROM learner_prison_courses WHERE cohortID = '".$ccid."'");
                                foreach($learners as $learner)
                                {
                                    $ln = $scdb->get_results("SELECT * FROM prison_leads WHERE ID = '".$learner->learnerID."'", ARRAY_A)[0];
                            ?>
                                    <tr>
                                        <td><?php echo $ln['firstName']." ".$ln['lastName'];?></td>
                                        <td><?php echo $ln['tel'];?></td>
                                        <td><?php echo $ln['emailAddress'];?></td>
                                        <td></td>
                                        <td align="center"><a href="view-hmp-learner.php?cid=<?php echo $id; ?>&ccid=<?php echo $ccid; ?>&id=<?php echo $ln['ID'];?>" title="view profile"><i class="fas fa-search fa-lg"></i></a> &nbsp; <a href="remove-learner-from-prison-cohort.php?cid=<?php echo $id; ?>&ccid=<?php echo $ccid; ?>&id=<?php echo $ln['ID'];?>" title="Remove from cohort"><i class="fas fa-trash fa-lg"></i></a></td>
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
                <div class="policy_side">
                    <h4 class="card-title section_title">Download</h4>
                    <p class="mt-3">Choose a file type from below:</p>
                    <form method="post" action="create-register-csv.php">
                        <select name="file_type" class="form-control" id="fileSelect">
                            <option value="" selected>--- please select ---</option>
                            <option value="1">Register Template</option>
                            <option value="2">Learner onboarding Form</option>
                        </select>
                        <select name="cohortAimID" class="form-control mt-2 hidden" id="aimSelect">
                            <option value="" selected>--- please select ---</option>
                            <?php 
                                $aims = $scdb->get_results("SELECT aimID, aimName FROM prison_cohort_aims pca LEFT JOIN prison_aims pa ON pca.aimID = pa.ID WHERE cohortID = " . $ccid . ";");
                                foreach ($aims AS $aim)
                                {
                            ?>
                                    <option value="<?php echo $aim->aimID; ?>"><?php echo $aim->aimName; ?></option>
                            <?php
                                }
                            ?>
                        </select>
                        <script>
                            $("#fileSelect").change(function ()
                            {
                                $("#aimSelect").addClass("hidden");
                                if ($("#fileSelect").val() === "1")
                                {
                                    $("#aimSelect").removeClass("hidden");
                                }
                            });
                        </script>
                        <input type="text" name="ccid" value="<?php echo $ccid; ?>" hidden>
                        <input type="text" name="cid" value="<?php echo $id; ?>" hidden>
                        <button type="submit" name="download_file" value="download_file" class="btn btn-md btn-success mt-4">Download File</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>