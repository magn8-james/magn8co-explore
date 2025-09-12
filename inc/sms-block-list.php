<?php
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['block_number'] == 'block_number') 
{
    $number = formatNumber($_POST['tel']);
   	$inserted = $scdb->insert('sms_blocked_numbers', 
    [
        'number' => $number, 
        'blockDate' => time()
    ]);
}
?>

<div class="page-wrapper">
    <div class="row desktop">
        <div class="col-8">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title">Blocked Numbers</h4>
                    <div class="table-responsive">
                        <table id="example" class="table display table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Number</th>
                                    <th>Block Date</th>
                                    <th>Last Message</th>
                                    <th>Tools</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $blockedNumbers = $scdb->get_results("SELECT * FROM sms_blocked_numbers ORDER BY blockDate DESC");
                                    foreach($blockedNumbers as $number)
                                    {
                                        $lastMessage = $scdb->get_var("SELECT MAX(timeSent) FROM messages WHERE toContact = '" . $number->number . "';");
                                ?>
                                        <tr>
                                            <td><?php echo $number->number; ?></td>
                                            <td><?php echo date('jS F Y \a\\t G:i', $number->blockDate); ?></td>
                                            <td><?php echo $lastMessage >= 1 ? date('jS F Y \a\\t G:i', $lastMessage) : "No Messages"; ?></td>
                                            <td><a href="sms-unblock-number.php?bid=<?php echo $number->ID; ?>" title="Unblock Number"><i class="fas fa-trash fa-lg" style="color: red;"></i></a></td>
                                        </tr>
                                <?php 
                                    } 
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title">Block Number</h4>
                    <form class="form-horizontal" method="post">
                        <label for="first_name" class="control-label">Number*</label>                                        
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                            <input type="text" name="tel" class="form-control" placeholder="Phone Number" required>
                        </div>
                        <button type="submit" name="block_number" value="block_number" class="btn btn-info btn-md waves-effect waves-light mt-2">Block Number</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>