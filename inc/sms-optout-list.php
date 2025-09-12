<div class="page-wrapper">
    <div class="row desktop">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title">Bulk Optout List</h4>
                    <div class="table-responsive">
                        <table id="example" class="table display table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Contact</th>
                                    <th>Opted Out From</th>
                                    <th>Opted Out At</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $optouts = $scdb->get_results("SELECT * FROM sms_optout_list ORDER BY time DESC;");
                                    foreach ($optouts as $optout)
                                    {
                                        $campaign = $scdb->get_var("SELECT title FROM sms_campaign_content WHERE ID = '" . $optout->campaignID . "';");
                                        $campaign = $campaign ?: "No Campaign";
                                ?>
                                        <tr>
                                            <td><?php echo $optout->number; ?></td>
                                            <td><?php echo $campaign; ?></td>
                                            <td><?php echo date("jS F Y", $optout->time); ?></td>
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