<div class="page-wrapper">
    <div class="row desktop">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title">Bulk SMS Queue</h4>
                    <div class="table-responsive">
                        <table id="example" class="table display table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Campaign</th>
                                    <th>Content</th>
                                    <th>Sender</th>
                                    <th>Scheduled For</th>
                                    <th>Pending Numbers</th>
                                    <th>Prepared Numbers</th>
                                    <th>Sent Numbers</th>
                                    <th>Campaign Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $campaigns = $scdb->get_results("SELECT * FROM sms_campaign_content WHERE status < 2;");
                                    foreach ($campaigns as $campaign)
                                    {
                                        $pending = $scdb->get_var("SELECT COUNT(*) FROM sms_campaign_queue WHERE campaignID = '" . $campaign->ID . "' AND processing = 0 OR processing = 1 ORDER BY ID ASC");
                                        $prepared = $scdb->get_var("SELECT COUNT(*) FROM sms_campaign_queue WHERE campaignID = '" . $campaign->ID . "' AND processing = 2 OR processing = 3 ORDER BY ID ASC");
                                        $sent = $scdb->get_var("SELECT COUNT(*) FROM sms_campaign_sent WHERE campaignID = '" . $campaign->ID . "' ORDER BY ID ASC");
                                        $content = strlen($campaign->content) > 100 ? substr($campaign->content, 0, 98) . "..." : $campaign->content;
                                        switch ($campaign->status)
                                        {
                                            case "0":
                                                $status = "Pending";
                                                break;
                                            case "1":
                                                $status = "Sending";
                                                break;
                                            case "2":
                                                $status = "Sent";
                                                break;
                                            case "3":
                                                $status = "Cancelled";
                                                break;
                                        }
                                ?>
                                        <tr>
                                            <td><?php echo $campaign->title; ?></td>
                                            <td><?php echo $content; ?></td>
                                            <td><?php echo $campaign->sender; ?></td>
                                            <td><?php echo date("jS F Y \a\\t H:i", $campaign->scheduled); ?></td>
                                            <td><?php echo $pending; ?></td>
                                            <td><?php echo $prepared; ?></td>
                                            <td><?php echo $sent; ?></td>
                                            <td><?php echo $status; ?></td>
                                            <td><i class="fas fa-lg fa-ban cancelCampaign" style="color: #993333;" id="<?php echo $campaign->ID; ?>"></i></td>
                                        </tr>
                                <?php
                                    } 
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <script>
                $(document).on("click", ".cancelCampaign", function ()
                {
                    let row = $(this);
                    let id = $(row).attr("id");
                    $.ajax(
                    {
                        type: 'POST',
                        url: 'cancel-sms-campaign.php',
                        data: 
                        {
                            campaignID: id
                        },
                        success: function(response) 
                        {
                            row.closest("tr").remove();
                        }
                    });
                });
            </script>
            <style>
                .cancelCampaign:hover
                {
                    cursor: pointer;
                }
            </style>
        </div>
    </div>
</div>