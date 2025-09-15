<?php

$learnerID = isset($_GET['id']) ? $_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['save_plan'] == 'save_plan') {



    $weeks = [];
    // capture the posted data for weeks and outcomes
    for ($x = 1; $x <= 9; $x++) {
        if (isset($_POST["week_" . $x])) {
            //filter out empty values for the weeks
            $weeks[$x] = array_filter($_POST["week_" . $x], function ($value) {
                return $value !== '' && $value !== null;
            });
        } else {
            $weeks[$x] = [];
        }
    }

    //check if outcomes is set and filter out any empty values
    $outcomes = isset($_POST['outcome']) ? array_filter($_POST['outcome'], function ($value) {
        return $value !== '' && $value !== null;
    }) : [];

    //serialize the data for the weeks and outcomes
    for ($x = 1; $x <= 9; $x++) {
        $weeks[$x] = serialize($weeks[$x]);
    }
    $outcomes = serialize($outcomes);

    //check for existing plan
    $existingPlan = $scdb->get_var("SELECT COUNT(*) FROM learner_plan WHERE learnerID =" . $learnerID);

    if ($existingPlan) {
        // Update existing record
        $scdb->query("
               UPDATE learner_plan
               SET
                   w1 = '{$weeks[1]}',
                   w2 = '{$weeks[2]}',
                   w3 = '{$weeks[3]}',
                   w4 = '{$weeks[4]}',
                   w5 = '{$weeks[5]}',
                   w6 = '{$weeks[6]}',
                   w7 = '{$weeks[7]}',
                   w8 = '{$weeks[8]}',
                   w9 = '{$weeks[9]}',
                   outcomes = '$outcomes'
               WHERE learnerID = $learnerID
           ");
    } else {
        //insert new record
        $scdb->insert(
            'learner_plan',
            [
                'learnerID' => $learnerID,
                'w1' => $weeks[1],
                'w2' => $weeks[2],
                'w3' => $weeks[3],
                'w4' => $weeks[4],
                'w5' => $weeks[5],
                'w6' => $weeks[6],
                'w7' => $weeks[7],
                'w8' => $weeks[8],
                'w9' => $weeks[9],
                'outcomes' => $outcomes
            ]
        );
    }
}

$learnerPlan = $scdb->get_row("SELECT * FROM learner_plan WHERE learnerID =" . $learnerID, ARRAY_A);

//unserialize the learner plan data
if ($learnerPlan) {
    for ($x = 1; $x <= 9; $x++) {
        $learnerPlan["w{$x}"] = unserialize($learnerPlan["w{$x}"]);
    }
    $learnerPlan['outcomes'] = unserialize($learnerPlan['outcomes']);
}

//convert the unserialized learner plan to JSON
$learnerPlanJson = json_encode($learnerPlan);
$contentBlocks = $scdb->get_results("SELECT * FROM content_blocks WHERE active = 1");
$outcomes = $scdb->get_results("SELECT * FROM outcomes WHERE active = 1");
$getNotes = $scdb->get_results("SELECT * FROM learner_activities WHERE leadID = '" . $learnerID . "' ORDER BY ID DESC");
$activities = $scdb->get_results("SELECT * FROM learner_activities WHERE leadID=" . $learnerID);

//get total milestones
$totalMilestones = $scdb->get_var("SELECT COUNT(*) FROM milestones WHERE active = 1;");

//get completed milestones for the learner
$completedMilestones = $scdb->get_var("SELECT COUNT(DISTINCT milestoneID) FROM learner_activities WHERE leadID = $learnerID AND milestoneID IS NOT NULL;");

//calculate the percentage of milestones completed
$timeWidth = ($totalMilestones > 0) ? ($completedMilestones / $totalMilestones) * 100 : 0;
?>

<div class="progress-container">
    <div class="progress-label"><?php echo $completedMilestones . '/' . $totalMilestones; ?> milestones have been achieved</div>
    <div class="timeBar">
        <div class="timePercent" style="width: <?php echo $timeWidth; ?>%;"></div>
    </div>
</div>

<div class="row mt-2">
    <div class="col-4">
        <div class="card">
            <div class="card-body">
                <div class="">
                    <h4 class="card-title section_title">Learner Plans</h4>
                    <form method="post">
                        <div id="learner-plan-content"></div>
                        <div id="outcomes-section" class="mt-4">
                            <h4 class="card-title section_title">Outcomes</h4>
                            <div id="outcomes-content"></div>
                        </div>
                        <div class="text-right mt-4">
                            <button value="save_plan" name="save_plan" class="btn btn-primary">Save Plan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="col-8">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title">Activity History</h4>
                <div class="table-responsive">
                    <table class="table table-bordered ">
                        <thead>
                            <tr>
                                <th>Activity Note</th>
                                <th>Activity</th>
                                <th>Written By</th>
                                <th>Activity Date</th>
                                <th>Related Milestone</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!$activities) {
                                echo "<tr><td colspan='5'>There are no activities added against this learner record</td></tr>";
                            } else {
                                foreach ($activities as $activity) {
                                    $users = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '" . $activity->userID . "'", ARRAY_A)[0];
                                    $username = $users['firstName'] . " " . $users['lastName'];
                                    $activityType = $scdb->get_var("SELECT name FROM activity_types WHERE ID = " . $activity->activityID);
                                    $milestone = $scdb->get_var("SELECT name FROM milestones WHERE ID = " . $activity->milestoneID);
                                    echo "<tr>
                                            <td>{$activity->note}</td>
                                            <td>{$activityType}</td>
                                            <td>{$username}</td>
                                            <td>" . date('jS M Y, h:ia', strtotime($activity->dateAdded)) . "</td>
                                            <td>{$milestone}</td>
                                        </tr>";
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

<style>
    .section_title {
        font-weight: bold;
        font-size: 1.5rem;
    }

    .card {
        margin-bottom: 20px;
    }

    .week-title {
        font-size: 1.2rem;
        font-weight: bold;
    }

    .content-block-select {
        margin-bottom: 0.5rem;
    }

    .custom-hr {
        margin-top: 20px;
        margin-bottom: 20px;
    }

    .table-bordered th {
        background-color: <?php echo header_colour(); ?>;
    }

    .progress-container {
        width: 80%;
        margin: 20px auto;
    }

    .progress-label {
        text-align: center;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .timeBar {
        width: 100%;
        height: 20px;
        border: none;
        border-radius: 5px;
        background-color: #BBBBBB;
        overflow: hidden;
    }

    .timePercent {
        height: 100%;
        background-color: #339933;
        transition: width 0.5s;
    }
</style>

<script>
    $(document).ready(function() {
        const contentBlocks = <?php echo json_encode($contentBlocks); ?>;
        const outcomes = <?php echo json_encode($outcomes); ?>;
        const weeks = 9;
        const learnerPlanContent = $('#learner-plan-content');
        const outcomesContent = $('#outcomes-content');
        const learnerPlan = <?php echo $learnerPlanJson; ?>;

        console.log(learnerPlan);

        // Function to create a new content block select element
        function createContentBlockSelect(week, index, selectedValue = '') {
            const select = $('<select>', {
                class: 'form-control mb-2 content-block-select',
                'data-week': week,
                'data-index': index,
                name: `week_${week}[]`
            }).append('<option value="">--Please Select--</option>');

            contentBlocks.forEach(block => {
                const isSelected = block.ID == selectedValue ? 'selected' : '';
                select.append(`<option value="${block.ID}" ${isSelected}>${block.title}</option>`);
            });

            return select;
        }

        // Function to initialize content block selects for each week
        function initializeWeek(week, weekData) {
            const weekRow = $('<div>', {
                class: 'row mt-3 align-items-center'
            });

            const weekCol = $('<div>', {
                class: 'col-3'
            }).html(`<h3 class="week-title">Week ${week}:</h3>`);
            const contentBlocksCol = $('<div>', {
                class: 'col-8',
                id: `content_blocks_col_week_${week}`
            });

            // Add the existing select boxes for content blocks
            if (weekData) {
                weekData.forEach((blockID, index) => {
                    contentBlocksCol.append(createContentBlockSelect(week, index, blockID));
                });
            }

            // Always add an empty select box at the end
            const nextIndex = weekData ? weekData.length : 0;
            contentBlocksCol.append(createContentBlockSelect(week, nextIndex));

            weekRow.append(weekCol, contentBlocksCol);
            learnerPlanContent.append(weekRow);

            // Add the custom hr after each week
            learnerPlanContent.append('<hr class="custom-hr">');
        }

        // Initialize selects for all weeks
        for (let week = 1; week <= weeks; week++) {
            const weekData = learnerPlan && learnerPlan[`w${week}`] ? learnerPlan[`w${week}`] : null;
            initializeWeek(week, weekData);
        }

        // Event handler to add new select box when a content block is selected
        $(document).on('change', '.content-block-select', function() {
            const week = $(this).data('week');
            const index = $(this).data('index');
            const selectedValue = $(this).val();

            // Check if this is the last select box in the week
            const lastSelect = $(`#content_blocks_col_week_${week} .content-block-select`).last();

            // If the selected value isn't empty and this is the last select then create a new select
            if (selectedValue !== "" && $(this).is(lastSelect)) {
                const nextIndex = index + 1;
                const nextSelect = createContentBlockSelect(week, nextIndex);
                $(`#content_blocks_col_week_${week}`).append(nextSelect);
            }
        });

        function createOutcomeSelect(index, selectedValue = '') {
            const row = $('<div>', {
                class: 'row align-items-center mt-3'
            });

            const colLabel = $('<div>', {
                class: 'col-3'
            }).html(index === 0 ? '<b>Outcomes: </b>' : '');

            const colSelect = $('<div>', {
                class: 'col-8'
            });

            const select = $('<select>', {
                class: 'form-control mb-2 outcome-select',
                'data-index': index,
                name: `outcome[]`
            }).append('<option value="">--Please Select--</option>');

            outcomes.forEach(outcome => {
                const isSelected = outcome.ID == selectedValue ? 'selected' : '';
                select.append(`<option value="${outcome.ID}" ${isSelected}>${outcome.outcome}</option>`);
            });

            colSelect.append(select);
            row.append(colLabel, colSelect);

            return row;
        }

        // Initialize the outcome selects
        if (learnerPlan && learnerPlan['outcomes']) {
            const outcomeData = learnerPlan['outcomes'];
            outcomeData.forEach((outcomeID, index) => {
                outcomesContent.append(createOutcomeSelect(index, outcomeID));
            });
            // Always add an empty select box at the end
            outcomesContent.append(createOutcomeSelect(outcomeData.length));
        } else {
            outcomesContent.append(createOutcomeSelect(0));
        }

        // Event handler to add new select box when an outcome is selected
        $(document).on('change', '.outcome-select', function() {
            const index = $(this).data('index');
            const selectedValue = $(this).val();

            // Check if this is the last select box in the outcomes section
            const lastSelect = $('.outcome-select').last();

            // If the selected value isn't empty and this is the last select then create a new select
            if (selectedValue !== "" && $(this).is(lastSelect)) {
                const nextIndex = index + 1;
                const nextSelect = createOutcomeSelect(nextIndex);
                outcomesContent.append(nextSelect);
            }
        });
    });
</script>