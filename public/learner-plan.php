<?php
$learnerID = isset($_GET['id']) ? $_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['save_plan'] == 'save_plan') {

    $weeks = [];
    $weekCount = 0;

    //capture the posted data for weeks and outcomes
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'week_') === 0) {
            $weekNum = (int) str_replace('week_', '', $key);
            $weeks[$weekNum] = array_values(array_filter($value, function ($v) {
                return $v !== '' && $v !== null;
            }));
            $weekCount = max($weekCount, $weekNum);
        }
    }

    //serialize the data for the weeks
    $planData = [];
    for ($x = 1; $x <= $weekCount; $x++) {
        if (!empty($weeks[$x])) {
            $planData["week_$x"] = $weeks[$x];
        }
    }
    $serializedPlan = serialize($planData);

    //check if outcomes is set and filter out any empty values
    $outcomes = isset($_POST['outcome']) ? array_values(array_filter($_POST['outcome'], function ($value) {
        return $value !== '' && $value !== null;
    })) : [];
    $outcomes = serialize($outcomes);

    //check for existing plan
    $existingPlan = $scdb->get_var("SELECT COUNT(*) FROM learner_plan WHERE learnerID = $learnerID");

    if ($existingPlan) {
        //update existing record
        $scdb->query("
            UPDATE learner_plan
            SET plan = '$serializedPlan', outcomes = '$outcomes'
            WHERE learnerID = $learnerID
        ");
    } else {
        // Insert new record
        $scdb->insert(
            'learner_plan',
            [
                'learnerID' => $learnerID,
                'plan' => $serializedPlan,
                'outcomes' => $outcomes
            ]
        );
    }
}

$learnerPlan = $scdb->get_row("SELECT * FROM learner_plan WHERE learnerID = $learnerID", ARRAY_A);

//unserialize the learner plan data
if ($learnerPlan) {
    $learnerPlan['plan'] = unserialize($learnerPlan['plan']);
    $learnerPlan['outcomes'] = unserialize($learnerPlan['outcomes']);
}

//convert the unserialized learner plan to JSON
$learnerPlanJson = json_encode($learnerPlan);
$contentBlocks = $scdb->get_results("SELECT * FROM content_blocks WHERE active = 1");
$outcomes = $scdb->get_results("SELECT * FROM outcomes WHERE active = 1");
$getNotes = $scdb->get_results("SELECT * FROM learner_activities WHERE leadID = '$learnerID' ORDER BY ID DESC");
$activities = $scdb->get_results("SELECT * FROM learner_activities WHERE leadID = $learnerID");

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
    <div class="col-6">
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

    <div class="col-6">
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
        const learnerPlanContent = $('#learner-plan-content');
        const outcomesContent = $('#outcomes-content');
        const learnerPlan = <?php echo $learnerPlanJson; ?>;
        let weekCount = learnerPlan && learnerPlan.plan ? Object.keys(learnerPlan.plan).length : 1;

        console.log(learnerPlan);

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

        function initializeWeek(week, weekData = []) {
            const weekRow = $('<div>', {
                class: 'row mt-3 align-items-center',
                id: `week_${week}`
            });

            const weekCol = $('<div>', {
                class: 'col-3'
            }).html(`<h3 class="week-title">Week ${week}:</h3>`);
            const contentBlocksCol = $('<div>', {
                class: 'col-8',
                id: `content_blocks_col_week_${week}`
            });

            if (Array.isArray(weekData) && weekData.length > 0) {
                weekData.forEach((blockID, index) => {
                    contentBlocksCol.append(createContentBlockSelect(week, index, blockID));
                });
            }

            // Always append an empty select box at the end
            contentBlocksCol.append(createContentBlockSelect(week, weekData.length));

            weekRow.append(weekCol, contentBlocksCol);
            learnerPlanContent.append(weekRow);
            learnerPlanContent.append('<hr class="custom-hr">');
        }

        function addNewWeek(event) {
            event.preventDefault();
            weekCount++;
            initializeWeek(weekCount);
        }

        // Initialize with the existing plan or just week 1
        if (learnerPlan && learnerPlan.plan) {
            Object.keys(learnerPlan.plan).forEach(week => {
                const weekData = learnerPlan.plan[week] || [];
                initializeWeek(week.replace('week_', ''), weekData);
            });
        } else {
            initializeWeek(1);
        }

        learnerPlanContent.after('<div class="text-right mt-3"><button id="add-week" class="btn btn-success">Add Week</button></div>');

        $('#add-week').on('click', addNewWeek);

        $(document).on('change', '.content-block-select', function() {
            const week = $(this).data('week');
            const index = $(this).data('index');
            const selectedValue = $(this).val();
            const lastSelect = $(`#content_blocks_col_week_${week} .content-block-select`).last();

            if (selectedValue !== "" && $(this).is(lastSelect)) {
                const nextIndex = index + 1;
                const nextSelect = createContentBlockSelect(week, nextIndex);
                $(`#content_blocks_col_week_${week}`).append(nextSelect);
            }
        });

        // Outcomes section modification
        function createOutcomeInput(index, value = '') {
            const row = $('<div>', {
                class: 'row align-items-center mt-3'
            });

            const colLabel = $('<div>', {
                class: 'col-3'
            }).html(index === 0 ? '<b>Outcomes: </b>' : '');

            const colInput = $('<div>', {
                class: 'col-8'
            });

            const input = $('<input>', {
                type: 'text',
                class: 'form-control mb-2 outcome-input',
                'data-index': index,
                name: `outcome[]`,
                value: value,
                placeholder: 'Type An Outcome...'
            });

            colInput.append(input);
            row.append(colLabel, colInput);

            return row;
        }

        if (learnerPlan && learnerPlan.outcomes) {
            const outcomeData = learnerPlan.outcomes;
            outcomeData.forEach((outcome, index) => {
                outcomesContent.append(createOutcomeInput(index, outcome));
            });
            outcomesContent.append(createOutcomeInput(outcomeData.length));
        } else {
            outcomesContent.append(createOutcomeInput(0));
        }

        $(document).on('input', '.outcome-input', function() {
            const index = $(this).data('index');
            const value = $(this).val();
            const lastInput = $('.outcome-input').last();

            //add a new input box if this is the last one and it has some value
            if (value !== "" && $(this).is(lastInput)) {
                const nextIndex = index + 1;
                const nextInput = createOutcomeInput(nextIndex);
                outcomesContent.append(nextInput);
            }

            //remove the input box if it is empty and not the last one
            if (value === "" && !$(this).is(lastInput) && $('.outcome-input').length > 1) {
                $(this).closest('.row').remove();

                //update data-index attributes of remaining input boxes
                $('.outcome-input').each(function(i) {
                    $(this).data('index', i);
                    $(this).attr('data-index', i);
                });
            }
        });
    });
</script>