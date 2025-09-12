<div class="page-wrapper">
    <div class="row desktop">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title">Transactional SMS Queue</h4>
                    <div class="table-responsive">
                        <table id="example" class="table display table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Sender</th>
                                    <th>Recipient</th>
                                    <th>Content</th>
                                    <th>Scheduled For</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $messages = $scdb->get_results("SELECT * FROM sms_queue ORDER BY ID ASC");
                                    foreach($messages as $message)
                                    {
                                        $content = strlen($message->content) > 100 ? substr($message->content, 0, 98) . "..." : $message->content;
                                        switch ($message->processing)
                                        {
                                            case "0":
                                                $status = "Pending";
                                                break;
                                            case "1":
                                                $status = "Preparing";
                                                break;
                                            case "2":
                                                $status = "Prepared";
                                                break;
                                            case "3":
                                                $status = "Sending";
                                                break;
                                        }
                                ?>
                                        <tr>
                                            <td><?php echo $message->fromContact; ?></td>
                                            <td><?php echo $message->toContact; ?></td>
                                            <td><?php echo $content; ?></td>
                                            <td><?php echo date("jS F Y", $message->schedule); ?></td>
                                            <td><?php echo $status; ?></td>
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
    </div>
</div>