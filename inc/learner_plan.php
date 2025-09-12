<div class="p-20 row">
    <div class="col-sm-6">
        <div class="card">
            <div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Initial Assessment Results</h4>
                    <p class="mt-3">Update learner's initial assessment results here.</p>
                    <form method="post" id="initial-assessment-form">
                        <?php
                        $results = $scdb->get_results("SELECT * FROM learner_initial_assessments WHERE leadID = $cus[ID]", ARRAY_A);

                        $results = array_column_custom($results, 'subject');
                        foreach (['english' => 'English', 'maths' => 'Maths', 'ict' => 'ICT'] as $key => $label) {
                            if ($results[$key]) {
                                $value = $results[$key];
                            } else {
                                $value = ['result' => '', 'date' => '', 'comment' => ''];
                            }
                        ?>
                            <div class="row">
                                <div class="col-3">
                                    <div class="form-group">
                                        <label><?php echo $label; ?> IA Results</label>
                                        <input type="text" class="form-control" name="initial_assessment[<?php echo $key; ?>][result]" value="<?php echo $value['result']; ?>">
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group">
                                        <label>Date Taken</label>
                                        <input type="date" class="form-control" name="initial_assessment[<?php echo $key; ?>][date]" value="<?php echo $value['date']; ?>">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Comment</label>
                                        <textarea name="initial_assessment[<?php echo $key; ?>][comment]" class="form-control"><?php echo $value['comment']; ?></textarea>
                                    </div>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                        <?php
                        if (is_array($IAError) && !empty($IAError)) {
                            foreach ($IAError as $error) {
                            ?>
                                <p class="mb-1" style="color: red;"><?php echo $error; ?></p>
                            <?php
                            }
                        }
                        ?>
                        <button type="submit" name="updateIA" value="updateIA" class="btn btn-md btn-success mt-2">Update</button>
                        <input type="hidden" name="leadID" value="<?php echo $cus['ID']; ?>">
                    </form>
                    <form action="">
                        <input type="hidden" name="leadID" value="<?php echo $cus['ID']; ?>">
                        <button type="submit" name="pullIA" value="pullIA" class="btn btn-md btn-info mt-2">Pull Results</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="policy_side">
                    <?php $prog = $scdb->get_row("SELECT * FROM learner_programme_justification WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A); ?>
                    <h4 class="card-title section_title">Programme Justification</h4>
                    <form id="programme-justification-form" method="post">


                        <div class="form-group">
                            <label>Summary of all initial assessment including IAG</label>
                            <textarea name="summary" class="form-control" rows="5"><?php echo $prog['summary']; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Support requirements - include anything that may cause the learner any difficulty or limit their time during learning</label>
                            <textarea name="support" class="form-control" rows="5"><?php echo $prog['support']; ?></textarea>
                        </div>


                        <button type="submit" class="btn btn-md btn-success mt-4">Update</button>

                        <input type="hidden" name="leadID" value="<?php echo $cus['ID']; ?>">
                    </form>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">

                <div class="policy_side">
                    <h4 class="card-title section_title">Prior Learning</h4>
                    <p class="mt-3">What has the Learner done with us before?</p>
                    <form id="prior-learning-form" method="post">
                        <div class="row">
                            <div class="col-3">Unit Number</div>
                            <div class="col-3">Unit Title</div>
                            <div class="col-2">Start Date</div>
                            <div class="col-2">End Date</div>
                            <div class="col-1">%RPL</div>
                        </div>
                        <div id="prior-learnings">
                            <?php
                            $learnings = $scdb->get_results("SELECT * FROM learner_prior_learning WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A);
                            if (is_array($learnings) && !empty($learnings)) {
                                foreach ($learnings as $i => $learning) {
                                ?>
                                    <div class="row prior-learning-row">
                                        <div class="col-3">
                                            <div class="form-group">
                                                <input type="text" class="unitNumber form-control" name="prior_learning[<?php echo $i; ?>][unitNumber]" value="<?php echo $learning['unitNumber']; ?>">
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group">
                                                <input type="text" class="unitTitle form-control" name="prior_learning[<?php echo $i; ?>][unitTitle]" value="<?php echo $learning['unitTitle']; ?>">
                                            </div>
                                        </div>
                                        <div class="col-2">
                                            <div class="form-group">
                                                <input type="date" class="startDate form-control" name="prior_learning[<?php echo $i; ?>][startDate]" value="<?php echo $learning['startDate']; ?>">
                                            </div>
                                        </div>
                                        <div class="col-2">
                                            <div class="form-group">
                                                <input type="date" class="endDate form-control" name="prior_learning[<?php echo $i; ?>][endDate]" value="<?php echo $learning['endDate']; ?>">
                                            </div>
                                        </div>
                                        <div class="col-1">
                                            <div class="form-group">
                                                <input type="number" class="RPL form-control" name="prior_learning[<?php echo $i; ?>][RPL]" value="<?php echo $learning['RPL']; ?>">
                                            </div>
                                        </div>
                                        <div class="col-1">
                                            <i class="fa fa-trash delete" style="color: red; cursor: pointer;"></i>
                                        </div>
                                    </div>
                            <?php
                                } 
                            }
                            ?>
                        </div>
                        <div class="row justify-content-end">
                            <button type="submit" class="btn btn-md btn-success mt-4" id="add_prior_learning">Add</button>
                        </div>
                        <button type="submit" class="btn btn-md btn-success mt-4">Update</button>

                        <input type="hidden" name="leadID" value="<?php echo $cus['ID']; ?>">
                    </form>
                </div>


            </div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="card">
            <div class="card-body">
                <div class="policy_side">
                    <?php $row = $scdb->get_row("SELECT * FROM learner_about WHERE leadID = '" . $cus['ID'] . "'", ARRAY_A); ?>
                    <h4 class="card-title section_title">About the Learner</h4>
                    <p class="mt-3">What is the learner hoping to gain from this course?</p>
                    <form id="about-learner-form" method="post">

                        <div class="form-group">
                            <label>What are you hoping to gain when you complete this course? (Gain employment, skills / knowledge etc.)</label>
                            <textarea name="hope_to_gain" class="form-control" rows="5"><?php echo $row['hopeToGain']; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>What are your career aspirations?</label>
                            <textarea name="career_aspirations" class="form-control" rows="5"><?php echo $row['careerAspirations']; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Please tell us about your employment history and what sectors you’ve worked in:</label>
                            <textarea name="emp_history" class="form-control" rows="5"><?php echo $row['empHistory']; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>What skills &amp; knowledge did you learn in your previous employment?</label>
                            <textarea name="skills" class="form-control" rows="5"><?php echo $row['skills']; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>What do you think are your areas for development, and what do you need support with or need to develop further?</label>
                            <textarea name="areas_for_development" class="form-control" rows="5"><?php echo $row['areasForDevelopment']; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Are you currently enrolled on other programmes / courses?</label>
                            <textarea name="other_courses" class="form-control" rows="5"><?php echo $row['otherCourses']; ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-md btn-success mt-4">Update</button>

                        <input type="hidden" name="leadID" value="<?php echo $cus['ID']; ?>">
                    </form>
                </div>
            </div>
        </div>
    </div>


</div>
<template id="learning_template">
    <div class="row prior-learning-row">
        <div class="col-3">
            <div class="form-group">
                <input type="text" class="unitNumber form-control">
            </div>
        </div>
        <div class="col-3">
            <div class="form-group">
                <input type="text" class="unitTitle form-control">
            </div>
        </div>
        <div class="col-2">
            <div class="form-group">
                <input type="date" class="startDate form-control">
            </div>
        </div>
        <div class="col-2">
            <div class="form-group">
                <input type="date" class="endDate form-control">
            </div>
        </div>
        <div class="col-1">
            <div class="form-group">
                <input type="number" class="RPL form-control">
            </div>
        </div>
        <div class="col-1">
            <i class="fa fa-trash delete" style="color: red; cursor: pointer;"></i>
        </div>
    </div>
</template>
<script>
    $(document).ready(function() {

        $('#initial-assessment-form').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: 'update-initial-assessment.php',
                type: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        alert('Initial Assessment updated successfully!');
                    } else {
                        alert('Error updating Initial Assessment: ' + response.message.join(', '));
                    }
                },
                error: function() {
                    //alert('Error updating Initial Assessment.');
                }
            });
        });

        //handle Programme Justification form submission
        $('#programme-justification-form').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: 'update-programme-justification.php',
                type: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        alert('Programme Justification updated successfully!');
                    } else {
                        alert('Error updating Programme Justification: ' + response.message);
                    }
                },
                error: function() {
                    alert('Error updating Programme Justification.');
                }
            });
        });

        $('#prior-learning-form').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: 'update-prior-learning.php',
                type: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        alert('Prior Learning updated successfully!');
                    } else {
                        alert('Error updating Prior Learning: ' + response.message.join(', '));
                    }
                },
                error: function() {
                    //alert('Error updating Prior Learning.');
                }
            });
        });

        //handle About the Learner form submission
        $('#about-learner-form').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: 'update-about-learner.php',
                type: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        alert('About the Learner updated successfully!');
                    } else {
                        alert('Error updating About the Learner: ' + response.message);
                    }
                },
                error: function() {
                    //alert('Error updating About the Learner.');
                }
            });
        });

    });



    const addPriorLearningBtn = document.getElementById("add_prior_learning");

    // Add click event listener
    addPriorLearningBtn.addEventListener("click", function(e) {

        e.preventDefault();

        // Get the template element
        const template = document.getElementById("learning_template");

        // Clone the template element
        const clone = template.content.cloneNode(true);

        // Find the number of existing "prior-learning-row" elements
        const priorLearningRows = document.getElementsByClassName("prior-learning-row");
        const count = priorLearningRows.length;

        // Update the names of inputs in the clone
        const unitNumberInput = clone.querySelector(".unitNumber");
        unitNumberInput.name = `prior_learning[${count}][unitNumber]`;

        const unitTitleInput = clone.querySelector(".unitTitle");
        unitTitleInput.name = `prior_learning[${count}][unitTitle]`;

        const startDateInput = clone.querySelector(".startDate");
        startDateInput.name = `prior_learning[${count}][startDate]`;

        const endDateInput = clone.querySelector(".endDate");
        endDateInput.name = `prior_learning[${count}][endDate]`;

        const rplInput = clone.querySelector(".RPL");
        rplInput.name = `prior_learning[${count}][RPL]`;

        // Append the clone to the "prior-learnings" element
        const priorLearnings = document.getElementById("prior-learnings");
        priorLearnings.appendChild(clone);

        updateInputNames();
    });

    function deletePriorLearning(event) {
        const target = event.target;
        // Check if the clicked element has the .delete class
        if (target.classList.contains('delete')) {
            // Find the closest .prior-learning-row element and remove it
            const priorLearningRow = target.closest('.prior-learning-row');
            if (priorLearningRow) {
                priorLearningRow.remove();

                updateInputNames();
            }
        }
    }

    // Register the delegated click event listener on the document
    document.addEventListener('click', deletePriorLearning);

    function updateInputNames() {
        const priorLearningRows = document.querySelectorAll('.prior-learning-row');

        priorLearningRows.forEach((row, index) => {
            const inputs = row.querySelectorAll('input');

            inputs.forEach((input) => {
                const currentName = input.name;
                const updatedName = currentName.replace(/\[\d+\]/, `[${index}]`);
                input.name = updatedName;
            });
        });
    }
</script>