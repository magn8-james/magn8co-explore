<?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['completeTask'] == 'completeTask')
    {
        $taskID = isset($_POST['taskID']) ? intval($_POST['taskID']) : 0; 
        $updated = $scdb->query("UPDATE user_tasks SET status = 1 WHERE ID = '" . $taskID . "';");
        
        header("Location: " . $_SERVER['PHP_SELF']);
    }
?>
<div class="p-20 row">
    <div class="col-sm-4">
		<div class="card">
    		<div class="card-body">
        <div class="policy_side">
            <h4 class="card-title section_title">Add a Note</h4>
            <p class="mt-3">Use the text field below to add a note against this policy application:</p>
            <form method="post">
                <textarea name="note" class="form-control" rows="5" placeholder="add a note"></textarea>
                <button type="submit" class="btn btn-md btn-success mt-4" name="add_note" value="add_note">Add the Note</button>
            </form>
        </div>
			</div>
		</div>
        <div class="card">
            <div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title row mx-0 justify-content-between">
                        <div>
                            Outstanding Tasks
                        </div>
                        <i class="fas fa-level-down-alt align-items-right px-2" id="displayTasks" style="cursor: pointer;"></i>
                    </h4>
                    <div class="hidden" id="tasks">
                        <?php
                            $tasks = $scdb->get_results("SELECT * FROM user_tasks WHERE learnerID = '" . $cus['ID'] . "' AND status = 0 ORDER BY time ASC;");
                            if ($tasks)
                            {
                                foreach ($tasks as $task)
                                {
                                    $agent = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS `fullName` FROM admin_users WHERE userID = '" . $task->userID . "';");
                        ?>
                                    <div class="card">
                                        <h4 class="card-title section_title row mx-0 justify-content-between">
                                            <?php echo stripslashes($task->title); ?>
                                        </h4>
                                        <div class="row row_border">
                                            <div class="col-3 ml-2"><strong>Action By: </strong></div>
                                            <div class="col-8"><?php echo date('d/m/Y \a\t H:i', strtotime($task->time)); ?></div>
                                        </div>
                                        <div class="row row_border">
                                            <div class="col-3 ml-2"><strong>Notes: </strong></div>
                                            <div class="col-8"><?php echo stripslashes($task->notes); ?></div>
                                        </div>
                                        <div class="row row_border">
                                            <div class="col-3 ml-2"><strong>Created: </strong></div>
                                            <div class="col-8"><?php echo date('d/m/Y \a\t H:i', strtotime($task->created)); ?></div>
                                        </div>
                                        <div class="row row_border">
                                            <div class="col-3 ml-2"><strong>Created By: </strong></div>
                                            <div class="col-8"><?php echo $agent; ?></div>
                                        </div>
                                        <?php
                                            if ($task->userID == $auid)
                                            {
                                        ?>
                                                <div class="row mt-0">
                                                    <div class="col-8"></div>
                                                    <form method="POST" class="col-4">
                                                        <input type="text" name="taskID" value="<?php echo $task->ID; ?>" class="hidden">
                                                        <button type="submit" name="completeTask" value="completeTask" class="btn btn-success btn-md mb-2">Mark Complete</button>
                                                    </form>
                                                </div>
                                        <?php
                                            }
                                        ?>
                                    </div>
                        <?php
                                }
                            } 
                            else 
                            {
                        ?>
                                <p>This learner has no tasks attached.</p>
                        <?php
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-8">
		<div class="card">
    		<div class="card-body">
        <div class="policy_side">
            <h4 class="card-title section_title">Note History</h4>
            <div class="row">
                <div class="col-sm-6 text-left">
                    <p>Note:</p>
                </div>
                <div class="col-sm-3">
                    <p>Written By:</p>
                </div>
                <div class="col-sm-3">
                    <p>Date:</p>
                </div>
            </div>

            <?php
                $getNotes = $scdb->get_results("SELECT * FROM customer_notes WHERE leadID = '".$cus['ID']."' ORDER BY ID DESC");
                if (!$getNotes) 
                {
                    echo "<hr><p>There are no notes added against this learner record</p>";
                } 
                else 
                {
                    foreach ($getNotes as $note) 
                    {
            ?>
                        <hr>
                        <div class="row">
                            <div class="col-sm-6 text-left">
                                <p><?php echo $note->note; ?></p>
                            </div>
                            <div class="col-sm-3">
                                <?php 
                                    if ($note->userType == 0)
                                    {
                                        $user = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $note->userID . "';");
                                    }
                                    else
                                    {
                                        $user = $scdb->get_row("SELECT firstName, lastName FROM accounts WHERE ID = '" . $note->userID . "';");
                                    }
                                    $username = $user->firstName . " " . $user->lastName;	
                                    echo '<p>' . $username . '</p>';
                                ?>
                            </div>
                            <div class="col-sm-3">
                                <p><?php echo date('jS M Y, h:ia', strtotime($note->dateAdded)); ?>:</p>
                            </div>
                        </div>
            <?php 
                    }
                } 
            ?>
        </div>
    </div>
		</div>
	</div>
</div>
<script>
    $('#displayTasks').on('click', function () {
        if ($('#tasks').hasClass('hidden')) {
            $('#tasks').removeClass('hidden');
        }
        else {
            $('#tasks').addClass('hidden');
        }
    });
</script>