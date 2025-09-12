<div class="row mt-4">
    <div class="col-8">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title"><i class="fas fa-users mr-3"></i> Activity Log</h4>
                <?php 
                    // $activity = $scdb->get_results("SELECT * FROM employer_activity WHERE employerID = " . $emp['ID'] . ";");
                    $activity = $scdb->get_results("SELECT * FROM employers e LEFT JOIN employer_activity ea ON e.ID = ea.employerID WHERE (e.ID = " . $emp['ID'] . " OR e.parentID = " . $emp['ID'] . ") AND employerID > 0 ORDER BY created DESC;");
                    foreach ($activity AS $item)
                    {
                        $type = $scdb->get_row("SELECT name FROM activity_types WHERE ID = " . $item->typeID . ";")->name;
                        $user = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = " . $item->userID . ";");
                        $date = date("jS F", $item->created);
                        $childMessage = "";
                        if ($item->parentID != 0 && $emp['parentID'] == 0)
                        {
                            $childMessage = " [FROM " . $item->companyName . "]";
                        }
                ?>
                        <div class="col-8 mb-2">
                            <h4><strong><?php echo $type ?></strong><?php echo " - " . $user->firstName . " " . $user->lastName . " on " . $date . $childMessage; ?></h4>
                            <div class="col-12 pl-0">
                                <textarea class="form-control" rows="3" disabled><?php echo $item->details; ?></textarea>
                            </div>
                        </div>
                <?php
                    }
                ?>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="card bg-dark">
            <div class="card-body">
                <h4 class="card-title section_title"><i class="fas fa-users mr-3"></i> Add Activity</h4>
                <form method="post">
                    <div class="form-group row">
                        <div class="col-12">
                            <label for="type" class="control-label mb-0 mt-2">Activity Type</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                <select name="type" class="form-control">
                                    <option value="">--- Please Select ---</option>
                                    <?php 
                                        $types = $scdb->get_results("SELECT * FROM activity_types WHERE active = 1;");
                                        foreach ($types AS $type)
                                        {
                                    ?>
                                            <option value="<?php echo $type->ID; ?>"><?php echo $type->name; ?></option>
                                    <?php 
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-12">
                            <label for="user" class="control-label mb-0">User Involved</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                <select name="user" class="form-control">
                                    <option value="">--- Please Select ---</option>
                                    <?php 
                                        $users = $scdb->get_results("SELECT * FROM admin_users;");
                                        foreach ($users AS $user)
                                        {
                                    ?>
                                            <option value="<?php echo $user->userID; ?>"><?php echo $user->firstName . " " . $user->lastName; ?></option>
                                    <?php 
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-12">
                            <label for="email_address" class="control-label mb-0">Activity Details</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                <textarea name="details" class="form-control" rows="3" placeholder="Enter activity details..."></textarea>
                            </div>
                        </div>
                    </div>
                    <button type="submit" name="add_activity" value="add_activity" class="btn btn-md btn-info">Add Activity</button>
                </form>
            </div>
        </div>
    </div>
</div>