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
                        $getNotes = $scdb->get_results("SELECT * FROM hmp_learner_notes WHERE leadID = '" . $id . "' ORDER BY ID DESC");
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
                                        $users = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '".$note->userID."'", ARRAY_A)[0];
                                        $username = $users['firstName']." ".$users['lastName'];	
                                        echo '<p>'.$username.'</p>';?>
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