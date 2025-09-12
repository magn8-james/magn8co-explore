<?php
$course = $scdb->get_results("SELECT * FROM learner_courses WHERE learnerID = '".$cus['ID']."'", ARRAY_A)[0];
$ccourse = $scdb->get_results("SELECT * FROM learner_commercial_courses WHERE learnerID = '".$cus['ID']."'", ARRAY_A)[0];
if($course && $ccourse){
    $tc = $scdb->get_results("SELECT * FROM courses WHERE ID = '" . $course['courseID'] . "'");
    $tcc = $scdb->get_results("SELECT * FROM commercial_courses WHERE ID = '" . $ccourse['courseID'] . "'"); 
    foreach($tc as $c) { ?>
    <div class="row mt-4">
        <div class="col"> 
            <h4 class="mt-3"><strong><?php echo $c->courseName; ?></strong></h4>
            <p class="mt-3"><strong>The following Learning Aims are covered in this course:</strong></p>
            
            <div class="row">
                
                <?php
                $aims = $scdb->get_results("SELECT * FROM course_aims WHERE courseID = '" . $course['courseID'] . "'");
                $i = 1;
                foreach ($aims as $aim) {
                    $caim = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $aim->aimID . "'", ARRAY_A)[0];
                    $aimRes = $scdb->get_results("SELECT * FROM cohort_aims_results WHERE learnerID = '".$cus['ID']."' AND cohortID = '".$course['cohortID']."' AND aimID = '".$aim->aimID."'", ARRAY_A)[0];
                    $ad = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '".$course['cohortID']."' AND aimID = '".$aim->aimID."'", ARRAY_A)[0];
                    ?>
                <div class="col-md-6">
                <form method="post">
                
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Learning Aim <?php echo $i; ?></h4>
                            <p class="mt-2" style="border-bottom:1px dashed"><strong>Aim Reference: </strong> <span class="ml-4"><?php echo $caim['aimRef'];?></span></p>
                            <p class="mt-2" style="border-bottom:1px dashed"><strong>Aim Name: </strong> <span class="ml-4"><?php echo $caim['aimName'];?></span></p>
                            <p class="mt-2" style="border-bottom:1px dashed"><strong>GLH: </strong> <span class="ml-4"><?php echo $caim['glh'];?></span></p>
                            <p class="mt-2" style="border-bottom:1px dashed"><strong>Start Date: </strong> <span class="ml-4"><?php  echo date('d-m-Y',strtotime($ad['start_date'])); ?></span></p>
                            <p class="mt-2" style="border-bottom:1px dashed"><strong>End Date: </strong> <span class="ml-4"><?php  echo date('d-m-Y',strtotime($ad['end_date'])); ?></span></p>
                                    

                                    <div class="form-group row mt-4">
                                        <div class="col-sm-12">
                                            <label for="tel" class="control-label">Completion Status:</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                <select class="form-control" name="completionStatus" id="cs_<?php echo $i;?>">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_CompStatus ORDER BY code ASC");
                                                    foreach ($statuses as $stat){?>
                                                    <option value="<?php echo $stat->code;?>" <?php if($stat->code == $aimRes['compStatus']){?>selected<?php } ?>><?php echo $stat->be_display;?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <script>
                                            $("#cs_<?php echo $i;?>").change(function () {
                                                if ($(this).val() == 3) {
                                                    $("#wd_<?php echo $i;?>").removeClass('hidden');
                                                } else {
                                                    $("#wd_<?php echo $i;?>").addClass('hidden');
                                                }
                                                if ($(this).val() == 2) {
                                                    $("#comp_<?php echo $i;?>").removeClass('hidden');
                                                } else {
                                                    $("#comp_<?php echo $i;?>").addClass('hidden');
                                                }

                                            });
                                        </script>
                                    </div>
                                    <input type="hidden" name="aimID" value="<?php echo $aim->aimID;?>"> 
                                    <div id="comp_<?php echo $i;?>" class="<?php if($aimRes['compStatus'] != 2){?>hidden<?php } ?>">
                                        <div class="form-group row">
                                            <div class="col-sm-6">
                                                <label for="tel" class="control-label">Outcome:</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                    <select class="form-control" name="outcome">
                                                        <option value="" selected>--- please select ---</option>
                                                        <?php $statuses = $scdb->get_results("SELECT * FROM ilr_Outcome ORDER BY code ASC");
                                                        foreach ($statuses as $stat){?>
                                                        <option value="<?php echo $stat->code;?>" <?php if($stat->code == $aimRes['outcome']){?>selected<?php } ?>><?php echo $stat->be_display;?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="tel" class="control-label">Date Acheived:</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                    <input type="date" name="dateAcheived" value="<?php echo $aimRes['dateAcheived'];?>" class="form-control"> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="wd_<?php echo $i;?>" class="<?php if($aimRes['compStatus'] != 3){?>hidden<?php } ?>">
                                        <div class="form-group row">
                                            <div class="col-sm-12">
                                                <label for="tel" class="control-label">Withdrawal Reason:</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                    <select class="form-control" name="withdrawalReason">
                                                        <option value="" selected>--- please select ---</option>
                                                        <?php $statuses = $scdb->get_results("SELECT * FROM ilr_WithdrawReason ORDER BY code ASC");
                                                        foreach ($statuses as $stat){?>
                                                        <option value="<?php echo $stat->code;?>" <?php if($stat->code == $aimRes['withdrawalReason']){?>selected<?php } ?>><?php echo $stat->fe_display;?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-sm-6">
                                                <label for="tel" class="control-label">Date Withdrawn:</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                    <input type="date" name="dateWithdrawn" value="<?php echo $aimRes['dateWithdrawn'];?>" class="form-control"> 
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                &nbsp;
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" name="updateAim_<?php echo $aim->aimID;?>" class="btn-md btn btn-success mt-4" value="updateAim_<?php echo $aim->aimID;?>">Update Aim</button>

                        </div>
                    </div>
                    </form>
                </div>
                    
            <?php $i++; } ?>
            </div> 
        </div>
    </div>
    <?php    }
    foreach($tcc as $cc){?>
        <div class="row mt-4">
            <div class="col"> 
                <h4 class="mt-3"><strong><?php echo $cc->courseName; ?></strong></h4>
                <p class="mt-3"><strong>The following Learning Aims are covered in this course:</strong></p>
                
                <div class="row">
                    
                    <?php
                    $aims = $scdb->get_results("SELECT * FROM commercial_course_aims WHERE courseID = '" . $ccourse['courseID'] . "'");
                    $i = 1;
                    foreach ($aims as $aim) {
                        $caim = $scdb->get_results("SELECT * FROM commercial_aims WHERE ID = '" . $aim->aimID . "'", ARRAY_A)[0];
                        $aimRes = $scdb->get_results("SELECT * FROM commercial_cohort_aims_results WHERE learnerID = '".$cus['ID']."' AND cohortID = '".$ccourse['cohortID']."' AND aimID = '".$aim->aimID."'", ARRAY_A)[0];
                        $ad = $scdb->get_results("SELECT * FROM commercial_cohort_aims WHERE cohortID = '".$ccourse['cohortID']."' AND aimID = '".$aim->aimID."'", ARRAY_A)[0];
                        ?>
                    <div class="col-md-6">
                    <form method="post">
                    
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Learning Aim <?php echo $i; ?></h4>
                                <p class="mt-2" style="border-bottom:1px dashed"><strong>Aim Reference: </strong> <span class="ml-4"><?php echo $caim['aimRef'];?></span></p>
                                <p class="mt-2" style="border-bottom:1px dashed"><strong>Aim Name: </strong> <span class="ml-4"><?php echo $caim['aimName'];?></span></p>
                                <p class="mt-2" style="border-bottom:1px dashed"><strong>GLH: </strong> <span class="ml-4"><?php echo $caim['glh'];?></span></p>
                                <p class="mt-2" style="border-bottom:1px dashed"><strong>Start Date: </strong> <span class="ml-4"><?php  echo date('d-m-Y',strtotime($ad['start_date'])); ?></span></p>
                                <p class="mt-2" style="border-bottom:1px dashed"><strong>End Date: </strong> <span class="ml-4"><?php  echo date('d-m-Y',strtotime($ad['end_date'])); ?></span></p>
                                        

                                        <div class="form-group row mt-4">
                                            <div class="col-sm-12">
                                                <label for="tel" class="control-label">Completion Status:</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                    <select class="form-control" name="completionStatus" id="cs_<?php echo $i;?>">
                                                        <option value="" selected>--- please select ---</option>
                                                        <?php $statuses = $scdb->get_results("SELECT * FROM ilr_CompStatus ORDER BY code ASC");
                                                        foreach ($statuses as $stat){?>
                                                        <option value="<?php echo $stat->code;?>" <?php if($stat->code == $aimRes['compStatus']){?>selected<?php } ?>><?php echo $stat->be_display;?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <script>
                                                $("#cs_<?php echo $i;?>").change(function () {
                                                    if ($(this).val() == 3) {
                                                        $("#wd_<?php echo $i;?>").removeClass('hidden');
                                                    } else {
                                                        $("#wd_<?php echo $i;?>").addClass('hidden');
                                                    }
                                                    if ($(this).val() == 2) {
                                                        $("#comp_<?php echo $i;?>").removeClass('hidden');
                                                    } else {
                                                        $("#comp_<?php echo $i;?>").addClass('hidden');
                                                    }

                                                });
                                            </script>
                                        </div>
                                        <input type="hidden" name="aimID" value="<?php echo $aim->aimID;?>"> 
                                        <div id="comp_<?php echo $i;?>" class="<?php if($aimRes['compStatus'] != 2){?>hidden<?php } ?>">
                                            <div class="form-group row">
                                                <div class="col-sm-6">
                                                    <label for="tel" class="control-label">Outcome:</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                        <select class="form-control" name="outcome">
                                                            <option value="" selected>--- please select ---</option>
                                                            <?php $statuses = $scdb->get_results("SELECT * FROM ilr_Outcome ORDER BY code ASC");
                                                            foreach ($statuses as $stat){?>
                                                            <option value="<?php echo $stat->code;?>" <?php if($stat->code == $aimRes['outcome']){?>selected<?php } ?>><?php echo $stat->be_display;?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <label for="tel" class="control-label">Date Acheived:</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                        <input type="date" name="dateAcheived" value="<?php echo $aimRes['dateAcheived'];?>" class="form-control"> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="wd_<?php echo $i;?>" class="<?php if($aimRes['compStatus'] != 3){?>hidden<?php } ?>">
                                            <div class="form-group row">
                                                <div class="col-sm-12">
                                                    <label for="tel" class="control-label">Withdrawal Reason:</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                        <select class="form-control" name="withdrawalReason">
                                                            <option value="" selected>--- please select ---</option>
                                                            <?php $statuses = $scdb->get_results("SELECT * FROM ilr_WithdrawReason ORDER BY code ASC");
                                                            foreach ($statuses as $stat){?>
                                                            <option value="<?php echo $stat->code;?>" <?php if($stat->code == $aimRes['withdrawalReason']){?>selected<?php } ?>><?php echo $stat->fe_display;?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                            <div class="form-group row">
                                                <div class="col-sm-6">
                                                    <label for="tel" class="control-label">Date Withdrawn:</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                        <input type="date" name="dateWithdrawn" value="<?php echo $aimRes['dateWithdrawn'];?>" class="form-control"> 
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    &nbsp;
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" name="updateAim_<?php echo $aim->aimID;?>" class="btn-md btn btn-success mt-4" value="updateAim_<?php echo $aim->aimID;?>">Update Aim</button>

                            </div>
                        </div>
                        </form>
                    </div>
                        
                <?php $i++; } ?>
                    </div> 
                
                    
            </div>
        </div>
    <?php }
} elseif ($course) {
    $tc = $scdb->get_results("SELECT * FROM courses WHERE ID = '" . $course['courseID'] . "'");
    foreach($tc as $c) { ?>
        <div class="row mt-4">
            <div class="col"> 
                <h4 class="mt-3"><strong><?php echo $c->courseName; ?></strong></h4>
                <p class="mt-3"><strong>The following Learning Aims are covered in this course:</strong></p>
                
                <div class="row">
                    
                    <?php
                    $aims = $scdb->get_results("SELECT * FROM course_aims WHERE courseID = '" . $course['courseID'] . "'");
                    $i = 1;
                    foreach ($aims as $aim) {
                        $caim = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $aim->aimID . "'", ARRAY_A)[0];
                        $aimRes = $scdb->get_results("SELECT * FROM cohort_aims_results WHERE learnerID = '".$cus['ID']."' AND cohortID = '".$course['cohortID']."' AND aimID = '".$aim->aimID."'", ARRAY_A)[0];
                        $ad = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '".$course['cohortID']."' AND aimID = '".$aim->aimID."'", ARRAY_A)[0];
                        ?>
                    <div class="col-md-6">
                    <form method="post">
                    
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Learning Aim <?php echo $i; ?></h4>
                                <p class="mt-2" style="border-bottom:1px dashed"><strong>Aim Reference: </strong> <span class="ml-4"><?php echo $caim['aimRef'];?></span></p>
                                <p class="mt-2" style="border-bottom:1px dashed"><strong>Aim Name: </strong> <span class="ml-4"><?php echo $caim['aimName'];?></span></p>
                                <p class="mt-2" style="border-bottom:1px dashed"><strong>GLH: </strong> <span class="ml-4"><?php echo $caim['glh'];?></span></p>
                                <p class="mt-2" style="border-bottom:1px dashed"><strong>Start Date: </strong> <span class="ml-4"><?php  echo date('d-m-Y',strtotime($ad['start_date'])); ?></span></p>
                                <p class="mt-2" style="border-bottom:1px dashed"><strong>End Date: </strong> <span class="ml-4"><?php  echo date('d-m-Y',strtotime($ad['end_date'])); ?></span></p>
                                        
    
                                        <div class="form-group row mt-4">
                                            <div class="col-sm-12">
                                                <label for="tel" class="control-label">Completion Status:</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                    <select class="form-control" name="completionStatus" id="cs_<?php echo $i;?>">
                                                        <option value="" selected>--- please select ---</option>
                                                        <?php $statuses = $scdb->get_results("SELECT * FROM ilr_CompStatus ORDER BY code ASC");
                                                        foreach ($statuses as $stat){?>
                                                        <option value="<?php echo $stat->code;?>" <?php if($stat->code == $aimRes['compStatus']){?>selected<?php } ?>><?php echo $stat->be_display;?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <script>
                                                $("#cs_<?php echo $i;?>").change(function () {
                                                    if ($(this).val() == 3) {
                                                        $("#wd_<?php echo $i;?>").removeClass('hidden');
                                                    } else {
                                                        $("#wd_<?php echo $i;?>").addClass('hidden');
                                                    }
                                                    if ($(this).val() == 2) {
                                                        $("#comp_<?php echo $i;?>").removeClass('hidden');
                                                    } else {
                                                        $("#comp_<?php echo $i;?>").addClass('hidden');
                                                    }
    
                                                });
                                            </script>
                                        </div>
                                        <input type="hidden" name="aimID" value="<?php echo $aim->aimID;?>"> 
                                        <div id="comp_<?php echo $i;?>" class="<?php if($aimRes['compStatus'] != 2){?>hidden<?php } ?>">
                                            <div class="form-group row">
                                                <div class="col-sm-6">
                                                    <label for="tel" class="control-label">Outcome:</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                        <select class="form-control" name="outcome">
                                                            <option value="" selected>--- please select ---</option>
                                                            <?php $statuses = $scdb->get_results("SELECT * FROM ilr_Outcome ORDER BY code ASC");
                                                            foreach ($statuses as $stat){?>
                                                            <option value="<?php echo $stat->code;?>" <?php if($stat->code == $aimRes['outcome']){?>selected<?php } ?>><?php echo $stat->be_display;?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <label for="tel" class="control-label">Date Acheived:</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                        <input type="date" name="dateAcheived" value="<?php echo $aimRes['dateAcheived'];?>" class="form-control"> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="wd_<?php echo $i;?>" class="<?php if($aimRes['compStatus'] != 3){?>hidden<?php } ?>">
                                            <div class="form-group row">
                                                <div class="col-sm-12">
                                                    <label for="tel" class="control-label">Withdrawal Reason:</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                        <select class="form-control" name="withdrawalReason">
                                                            <option value="" selected>--- please select ---</option>
                                                            <?php $statuses = $scdb->get_results("SELECT * FROM ilr_WithdrawReason ORDER BY code ASC");
                                                            foreach ($statuses as $stat){?>
                                                            <option value="<?php echo $stat->code;?>" <?php if($stat->code == $aimRes['withdrawalReason']){?>selected<?php } ?>><?php echo $stat->fe_display;?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                            <div class="form-group row">
                                                <div class="col-sm-6">
                                                    <label for="tel" class="control-label">Date Withdrawn:</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                        <input type="date" name="dateWithdrawn" value="<?php echo $aimRes['dateWithdrawn'];?>" class="form-control"> 
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    &nbsp;
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" name="updateAim_<?php echo $aim->aimID;?>" class="btn-md btn btn-success mt-4" value="updateAim_<?php echo $aim->aimID;?>">Update Aim</button>
    
                            </div>
                        </div>
                        </form>
                    </div>
                        
                <?php $i++; } ?>
                    </div> 
                
                    
            </div>
        </div>
        <?php }
} elseif($ccourse) {
    $tcc = $scdb->get_results("SELECT * FROM commercial_courses WHERE ID = '" . $ccourse['courseID'] . "'"); 
    foreach($tcc as $cc){?>
        <div class="row mt-4">
            <div class="col"> 
                <h4 class="mt-3"><strong><?php echo $cc->courseName; ?></strong></h4>
                <p class="mt-3"><strong>The following Learning Aims are covered in this course:</strong></p>
                
                <div class="row">
                    
                    <?php
                    $aims = $scdb->get_results("SELECT * FROM commercial_course_aims WHERE courseID = '" . $ccourse['courseID'] . "'");
                    $i = 1;
                    foreach ($aims as $aim) {
                        $caim = $scdb->get_results("SELECT * FROM commercial_aims WHERE ID = '" . $aim->aimID . "'", ARRAY_A)[0];
                        $aimRes = $scdb->get_results("SELECT * FROM commercial_cohort_aims_results WHERE learnerID = '".$cus['ID']."' AND cohortID = '".$ccourse['cohortID']."' AND aimID = '".$aim->aimID."'", ARRAY_A)[0];
                        $ad = $scdb->get_results("SELECT * FROM commercial_cohort_aims WHERE cohortID = '".$ccourse['cohortID']."' AND aimID = '".$aim->aimID."'", ARRAY_A)[0];
                        ?>
                    <div class="col-md-6">
                    <form method="post">
                    
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Learning Aim <?php echo $i; ?></h4>
                                <p class="mt-2" style="border-bottom:1px dashed"><strong>Aim Reference: </strong> <span class="ml-4"><?php echo $caim['aimRef'];?></span></p>
                                <p class="mt-2" style="border-bottom:1px dashed"><strong>Aim Name: </strong> <span class="ml-4"><?php echo $caim['aimName'];?></span></p>
                                <p class="mt-2" style="border-bottom:1px dashed"><strong>GLH: </strong> <span class="ml-4"><?php echo $caim['glh'];?></span></p>
                                <p class="mt-2" style="border-bottom:1px dashed"><strong>Start Date: </strong> <span class="ml-4"><?php  echo date('d-m-Y',strtotime($ad['start_date'])); ?></span></p>
                                <p class="mt-2" style="border-bottom:1px dashed"><strong>End Date: </strong> <span class="ml-4"><?php  echo date('d-m-Y',strtotime($ad['end_date'])); ?></span></p>
                                        

                                        <div class="form-group row mt-4">
                                            <div class="col-sm-12">
                                                <label for="tel" class="control-label">Completion Status:</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                    <select class="form-control" name="completionStatus" id="cs_<?php echo $i;?>">
                                                        <option value="" selected>--- please select ---</option>
                                                        <?php $statuses = $scdb->get_results("SELECT * FROM ilr_CompStatus ORDER BY code ASC");
                                                        foreach ($statuses as $stat){?>
                                                        <option value="<?php echo $stat->code;?>" <?php if($stat->code == $aimRes['compStatus']){?>selected<?php } ?>><?php echo $stat->be_display;?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <script>
                                                $("#cs_<?php echo $i;?>").change(function () {
                                                    if ($(this).val() == 3) {
                                                        $("#wd_<?php echo $i;?>").removeClass('hidden');
                                                    } else {
                                                        $("#wd_<?php echo $i;?>").addClass('hidden');
                                                    }
                                                    if ($(this).val() == 2) {
                                                        $("#comp_<?php echo $i;?>").removeClass('hidden');
                                                    } else {
                                                        $("#comp_<?php echo $i;?>").addClass('hidden');
                                                    }

                                                });
                                            </script>
                                        </div>
                                        <input type="hidden" name="aimID" value="<?php echo $aim->aimID;?>"> 
                                        <div id="comp_<?php echo $i;?>" class="<?php if($aimRes['compStatus'] != 2){?>hidden<?php } ?>">
                                            <div class="form-group row">
                                                <div class="col-sm-6">
                                                    <label for="tel" class="control-label">Outcome:</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                        <select class="form-control" name="outcome">
                                                            <option value="" selected>--- please select ---</option>
                                                            <?php $statuses = $scdb->get_results("SELECT * FROM ilr_Outcome ORDER BY code ASC");
                                                            foreach ($statuses as $stat){?>
                                                            <option value="<?php echo $stat->code;?>" <?php if($stat->code == $aimRes['outcome']){?>selected<?php } ?>><?php echo $stat->be_display;?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <label for="tel" class="control-label">Date Acheived:</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                        <input type="date" name="dateAcheived" value="<?php echo $aimRes['dateAcheived'];?>" class="form-control"> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="wd_<?php echo $i;?>" class="<?php if($aimRes['compStatus'] != 3){?>hidden<?php } ?>">
                                            <div class="form-group row">
                                                <div class="col-sm-12">
                                                    <label for="tel" class="control-label">Withdrawal Reason:</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                        <select class="form-control" name="withdrawalReason">
                                                            <option value="" selected>--- please select ---</option>
                                                            <?php $statuses = $scdb->get_results("SELECT * FROM ilr_WithdrawReason ORDER BY code ASC");
                                                            foreach ($statuses as $stat){?>
                                                            <option value="<?php echo $stat->code;?>" <?php if($stat->code == $aimRes['withdrawalReason']){?>selected<?php } ?>><?php echo $stat->fe_display;?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                            <div class="form-group row">
                                                <div class="col-sm-6">
                                                    <label for="tel" class="control-label">Date Withdrawn:</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                        <input type="date" name="dateWithdrawn" value="<?php echo $aimRes['dateWithdrawn'];?>" class="form-control"> 
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    &nbsp;
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" name="updateAim_<?php echo $aim->aimID;?>" class="btn-md btn btn-success mt-4" value="updateAim_<?php echo $aim->aimID;?>">Update Aim</button>

                            </div>
                        </div>
                        </form>
                    </div>
                        
                <?php $i++; } ?>
                    </div> 
                
                    
            </div>
        </div>
    <?php }
} else {?>
<div class="row mt-4">
    <div class="col">
		<div class="card">
    		<div class="card-body">
                <h4 class="card-title section_title">Courses</h4>
                <p class="mt-3">This learner has yet be be assigned a training course.  Add one now to proceed.</p>
                <a href="learner-add-course.php">
                    <button type="button" class="btn btn-info waves-effect ml-3 mt-4">Choose Course</button>
                </a>
            </div>
            <div class="col">&nbsp;</div>
		</div>
	</div>
</div>
<?php }?>