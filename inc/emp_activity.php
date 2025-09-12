<div class="row mt-4">
    <div class="col-8">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title"><i class="fas fa-users mr-3"></i> Activity Log</h4>
                <?php 
                    $activity = $scdb->get_results("SELECT e.*, ea.* FROM employers e LEFT JOIN employer_activity ea ON e.ID = ea.employerID WHERE (e.ID = " . $eid . " OR e.parentID = " . $eid . ") AND ea.employerID IS NOT NULL ORDER BY ea.created DESC;");
                    
                    if (!$activity || !is_array($activity)) {
                        $activity = array();
                    }
                    
                    if (empty($activity)) {
                        echo "<div class='col-12'><p class='text-muted'>No activities found for this employer.</p></div>";
                    } else {
                        foreach ($activity AS $item) {
                            $typeResult = $scdb->get_row("SELECT name FROM activity_types WHERE ID = " . intval($item->typeID) . ";");
                            $type = $typeResult ? $typeResult->name : 'Unknown Activity Type';
                            
                            $userResult = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = " . intval($item->userID) . ";");
                            
                            if (!$userResult) {
                                continue; 
                            }
                            
                            $date = date("jS F Y", $item->created);
                            $childMessage = "";
                            
                            if ($item->parentID != 0 && $employer->parentID == 0) { 
                                $childMessage = " [FROM " . htmlspecialchars($item->companyName) . "]";
                            }
                ?>
                            <div class="col-12 mb-2">
                                <h4><strong><?php echo htmlspecialchars($type); ?></strong><?php echo " - " . htmlspecialchars($userResult->firstName . " " . $userResult->lastName) . " on " . $date . $childMessage; ?></h4>
                                <div class="col-12 pl-0">
                                    <textarea class="form-control" rows="3" disabled><?php echo htmlspecialchars($item->details); ?></textarea>
                                </div>
                            </div>
                <?php
                        }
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
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-list"></i></span></div>
                                <select name="type" class="form-control" required>
                                    <option value="">--- Please Select ---</option>
                                    <?php 
                                        $types = $scdb->get_results("SELECT * FROM activity_types WHERE active = 1 ORDER BY name;");
                                        if ($types && is_array($types)) {
                                            foreach ($types AS $type) {
                                    ?>
                                                <option value="<?php echo $type->ID; ?>"><?php echo htmlspecialchars($type->name); ?></option>
                                    <?php 
                                            }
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
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                <select name="user" class="form-control" required>
                                    <option value="">--- Please Select ---</option>
                                    <?php 
                                        $users = $scdb->get_results("SELECT * FROM admin_users ORDER BY firstName, lastName;");
                                        if ($users && is_array($users)) {
                                            foreach ($users AS $user) {
                                    ?>
                                                <option value="<?php echo $user->userID; ?>"><?php echo htmlspecialchars($user->firstName . " " . $user->lastName); ?></option>
                                    <?php 
                                            }
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-12">
                            <label for="details" class="control-label mb-0">Activity Details</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-edit"></i></span></div>
                                <textarea name="details" class="form-control" rows="3" placeholder="Enter activity details..." required></textarea>
                            </div>
                        </div>
                    </div>
                    <button type="submit" name="add_activity" value="add_activity" class="btn btn-md btn-info">Add Activity</button>
                </form>
            </div>
        </div>
    </div>
</div>