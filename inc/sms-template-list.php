<div class="page-wrapper">
    <div class="row desktop">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title">Template List</h4>
                    <a href="edit-sms-template.php"><button type="button" class="btn btn-md btn-success">Create Template</button></a>
                    <div class="table-responsive mt-2">
                        <table id="example" class="table display table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Created By</th>
                                    <th>Created On</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $templates = $scdb->get_results("SELECT * FROM sms_templates ORDER BY name ASC;");
                                    foreach ($templates as $template)
                                    {
                                        $title = "<a href='edit-sms-template.php?id=" . $template->ID . "'>" . $template->name . "</a>";
                                        $user = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $template->createdBy . "';");
                                ?>
                                        <tr>
                                            <td><?php echo $title; ?></td>
                                            <td><?php echo $user->firstName . " " . $user->lastName; ?></td>
                                            <td><?php echo date("jS M Y", $template->createdAt); ?></td>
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