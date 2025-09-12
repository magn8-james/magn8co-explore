<div class="row mt-4">
    <div class="col-8">
        <div class="card">
            <div class="card-body correct-card-body">
                <h4 class="card-title section_title"><i class="fas fa-users mr-3"></i> Activity Log</h4>
                <?php
                $activity = $scdb->get_results("SELECT * FROM other_contacts_activity WHERE companyID = " . $ocid . ";");
                foreach ($activity as $item) {
                    $type = $scdb->get_row("SELECT name FROM activity_types WHERE ID = " . $item->typeID . ";")->name;
                    $user = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = " . $item->userID . ";");
                    $date = date("jS F", $item->created);
                ?>
                    <div class="col-8 mb-2">
                        <h4><strong><?php echo $type ?></strong><?php echo " - " . $user->firstName . " " . $user->lastName . " on " . $date; ?>
                        </h4>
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
                <form id="add_activity_form" method="post">
                    <input type="hidden" name="companyID" value="<?php echo $oc['ID']; ?>">
                    <div class="form-group row">
                        <div class="col-12">
                            <label for="type" class="control-label mb-0 mt-2">Activity Type</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i
                                            class="fas fa-envelope"></i></span></div>
                                <select name="type" class="form-control" required>
                                    <option value="">--- Please Select ---</option>
                                    <?php
                                    $types = $scdb->get_results("SELECT * FROM activity_types WHERE active = 1;");
                                    foreach ($types as $type) {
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
                                <div class="input-group-prepend"><span class="input-group-text"><i
                                            class="fas fa-envelope"></i></span></div>
                                <select name="user" class="form-control" required>
                                    <option value="">--- Please Select ---</option>
                                    <?php
                                    $users = $scdb->get_results("SELECT * FROM admin_users;");
                                    foreach ($users as $user) {
                                    ?>
                                        <option value="<?php echo $user->userID; ?>">
                                            <?php echo $user->firstName . " " . $user->lastName; ?></option>
                                    <?php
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
                                <div class="input-group-prepend"><span class="input-group-text"><i
                                            class="fas fa-envelope"></i></span></div>
                                <textarea name="details" class="form-control" rows="3"
                                    placeholder="Enter activity details..." required></textarea>
                            </div>
                        </div>
                    </div>
                    <button type="submit" name="add_activity" value="add_activity" class="btn btn-md btn-info">Add Activity</button>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    $(document).ready(function() {
        // Submit form with AJAX
        $("#add_activity_form").submit(function(e) {
            e.preventDefault(); //prevent default form submission

            //get form data
            var formData = $(this).serialize();

            //send AJAX request
            $.ajax({
                type: "POST",
                url: "../ajax/other-contacts/add_activity.php",
                data: formData,
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        //clear form
                        $("#add_activity_form")[0].reset();

                        //add new activity to the top of activity log
                        var newActivity = `
                    <div class="col-8 mb-2">
                        <h4><strong>${response.type}</strong> - ${response.user} on ${response.date}</h4>
                        <div class="col-12 pl-0">
                            <textarea class="form-control" rows="3" disabled>${response.details}</textarea>
                        </div>
                    </div>
                    `;

                        $(".correct-card-body").append(newActivity);

                        <?php showToast("Activity Added Successfully", 'success', 1500) ?>


                    } else {
                        //show error message
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Something went wrong!',
                        });
                    }
                },
                error: function(xhr, status, error) {
                    // Show error message
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'An error occurred: ' + error,
                    });
                }
            });
        });
    });
</script>