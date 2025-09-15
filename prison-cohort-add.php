<!--- PAGE CONTENT --->
<div class="row mt-2">
    <div class="col-12 col-md-8">    
        <form method="POST">
            <div class="card mb-2">
                <div class="card-body">
                    <h4 class="card-title section_title">Add New learner</h4>
                    <?php 
                        if ($newFailMessage)
                        {
                    ?>
                            <p style="color: #993333;"><?php echo $newFailMessage; ?></p>
                    <?php
                        }
                    ?>
                    <div class="form-group row mt-1">
                        <div class="col-sm-6">
                            <label for="firstName" class="control-label mb-0"><strong>First Name</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                <input type="text" class="form-control" name="firstName" placeholder="First Name...">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="lastName" class="control-label mb-0"><strong>Last Name</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                <input type="text" class="form-control" name="lastName" placeholder="Last Name...">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mt-1">
                        <div class="col-sm-6">
                            <label for="prison" class="control-label mb-0"><strong>Prison</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                <select name="prison" class="form-control">
                                    <option value="">--- Please Select ---</option>
                                    <?php 
                                        $prisons = $scdb->get_results("SELECT * FROM prisons WHERE active = 1;");
                                        foreach ($prisons as $prison)
                                        {
                                    ?>
                                            <option value="<?php $prison->ID ?>"><?php echo $prison->prisonName; ?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="address1" class="control-label mb-0"><strong>Address Line 1</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                <input type="text" class="form-control" name="address1" placeholder="Address Line 1...">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="address2" class="control-label mb-0"><strong>Address Line 2</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                <input type="text" class="form-control" name="address2" placeholder="Address Line 2...">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="address3" class="control-label mb-0"><strong>Address Line 3</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                <input type="text" class="form-control" name="address3" placeholder="Address Line 3...">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="postcode" class="control-label mb-0"><strong>Postcode</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                <input type="text" class="form-control" name="postcode" placeholder="Postcode...">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="email" class="control-label mb-0"><strong>Email Address</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                <input type="text" class="form-control" name="email" placeholder="Email Address...">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="tel" class="control-label mb-0"><strong>Phone Number</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                <input type="text" class="form-control" name="tel" placeholder="Phone Number...">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="gender" class="control-label mb-0"><strong>Gender</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-venus-mars"></i></span></div>
                                <select name="gender" class="form-control">
                                    <option value="">--- Please Select ---</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="dob" class="control-label mb-0"><strong>DOB</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                <input type="date" class="form-control" name="dob">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="ni" class="control-label mb-0"><strong>National Insurance Number</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-hashtag"></i></span></div>
                                <input type="text" class="form-control" name="ni" placeholder="National Insurance Number...">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="license" class="control-label mb-0"><strong>Full Driving License?</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clipboard-list"></i></span></div>
                                <select name="license" class="form-control">
                                    <option value="">--- Please Select ---</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="vehicle" class="control-label mb-0"><strong>Access to a vehicle?</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-car"></i></span></div>
                                <select name="vehicle" class="form-control">
                                    <option value="">--- Please Select ---</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="served" class="control-label mb-0"><strong>Have you served in the armed forces?</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-peace"></i></span></div>
                                <select name="served" class="form-control">
                                    <option value="">--- Please Select ---</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="cv" class="control-label mb-0"><strong>Do you have a CV?</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clipboard-list"></i></span></div>
                                <select name="cv" class="form-control">
                                    <option value="">--- Please Select ---</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="unable" class="control-label mb-0"><strong>Any days you are unable to work?</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                <select name="unable" class="form-control" id="unable">
                                    <option value="">--- Please Select ---</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row hidden" id="unableInfo">
                        <div class="col-sm-12">
                            <label for="unableInfo" class="control-label mb-0"><strong>What days can you not work?</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                <textarea name="unableInfo" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label for="health" class="control-label mb-0"><strong>Health conditions / Disabilities</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-briefcase-medical"></i></span></div>
                                <textarea name="health" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="releaseDate" class="control-label mb-0"><strong>Release Date</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                <input type="date" class="form-control" name="releaseDate">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="releaseArea" class="control-label mb-0"><strong>Release Area</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                <input type="text" class="form-control" name="releaseArea" placeholder="Release Area...">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <label for="releaseType" class="control-label mb-0"><strong>Release into AP or Home?</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                <select name="releaseType" class="form-control">
                                    <option value="">--- Please Select ---</option>
                                    <option value="AP">AP</option>
                                    <option value="Home">Home</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="workDelay" class="control-label mb-0"><strong>How long after release to start work?</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                <input type="text" class="form-control" name="workDelay" placeholder="Delay before starting work...">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label for="licenseRestrictions" class="control-label mb-0"><strong>Any License Restrictions?</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-id-card"></i></span></div>
                                <textarea name="licenseRestrictions" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label for="otherQuals" class="control-label mb-0"><strong>Other Quals completed</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-graduation-cap"></i></span></div>
                                <textarea name="otherQuals" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label for="careerGoals" class="control-label mb-0"><strong>What are your career goals?</strong></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-briefcase"></i></span></div>
                                <textarea name="careerGoals" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                            </div>
                        </div>
                    </div>
                    <script>
                        $("#unable").change(function ()
                        {
                            if ($("#unable").val() == "Yes")
                            {
                                $("#unableInfo").removeClass("hidden");
                            }
                            else
                            {
                                $("#unableInfo").addClass("hidden");
                            }
                        });
                    </script>
                </div>
            </div>
            <button type="submit" name="addNewLearner" value="addNewLearner" class="btn btn-md btn-success">Add Learner</button>
        </form>
    </div>
    <div class="col-12 col-md-4">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title">Add Existing learner</h4>
                <form action="add-learner-to-prison-cohort.php">
                    <input type="text" name="search" placeholder="Search learners..." class="form-control">
                    <button type="submit" class="btn btn-md btn-success mt-2">Search Learners</button>
                    <input type="hidden" name="cohortID" value="<?php echo $ccid;?>">
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title">Upload Learner CSV</h4>
                <div class="policy_side">
                    <?php
                        if (count((array)$existingLearners) > 0)
                        {
                    ?>
                            <p style="color: #993333;">
                                <?php 
                                    $csvExistingMessage = "The following uploaded learners already existed in the system and were added to this cohort if not already: ";
                                    foreach ($existingLearners as $key => $existingLearner)
                                    {
                                        if ($key > 0)
                                        {
                                            $csvExistingMessage .= ", ";
                                        }
                                        $csvExistingMessage .= $existingLearner;
                                    } 
                                    echo $csvExistingMessage;
                                ?>
                            </p>
                    <?php
                        }
                    ?>
                    <p class="mt-3">Upload a CSV to create new learners and add them to this cohort:</p>
                    <form method="post" enctype="multipart/form-data">
                        <input type="file" name="fileToUpload" class="dropify">
                        <button type="submit" class="btn btn-md btn-success mt-3" name="upload_learners" value="upload_learners">Upload Learners</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>