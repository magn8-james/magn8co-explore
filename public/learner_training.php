<?php
$courseCheck = $scdb->get_results("SELECT * FROM learner_courses WHERE learnerID = '" . $cus['ID'] . "' AND active = 1", ARRAY_A)[0];
if ($courseCheck) { ?>

    <div class="row mt-4">
        <div class="col">


            <div class="row">
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Courses</h4>
                            <?php
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 text-center">
                    <div class="card">
                        <div class="card-body">
                            <a href="learner-add-course.php">
                                <button type="button" class="btn btn-info waves-effect ml-3">Add Another Course</button>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
<?php } else { ?>
    <div class="row mt-4">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title">Courses</h4>
                    <p class="mt-3">This learner has yet be be assigned a training course. Add one now to proceed.</p>
                    <a href="learner-add-course.php">
                        <button type="button" class="btn btn-info waves-effect ml-3 mt-4">Choose Course</button>
                    </a>
                </div>
                <div class="col">&nbsp;</div>
            </div>
        </div>
    </div>
<?php } ?>