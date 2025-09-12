<div class="page-wrapper">
    <div class="row desktop">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title">Contact List</h4>
                    <a href="edit-sms-contact-list.php"><button type="button" class="btn btn-md btn-success">Create List</button></a>
                    <div class="table-responsive mt-2">
                        <table id="example" class="table display table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Created By</th>
                                    <th>Created At</th>
                                    <th>Total Numbers</th>
                                    <th>Times used</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $lists = $scdb->get_results("SELECT * FROM sms_campaign_lists WHERE active = 1 ORDER BY createdAt DESC;");
                                    foreach ($lists as $list)
                                    {
                                        $title = "<a href='edit-sms-contact-list.php?id=" . $list->ID . "'>" . $list->title . "</a>";
                                        $user = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $list->createdBy . "';");
                                        $numberTotal = $scdb->get_var("SELECT COUNT(*) FROM sms_campaign_list_contacts WHERE listID = '" . $list->ID . "';");
                                        $timesUsed = 0;
                                ?>
                                        <tr>
                                            <td><?php echo $title; ?></td>
                                            <td><?php echo $user->firstName . " " . $user->lastName; ?></td>
                                            <td><?php echo date("jS M Y", $list->createdAt); ?></td>
                                            <td><?php echo $numberTotal; ?></td>
                                            <td><?php echo $timesUsed; ?></td>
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