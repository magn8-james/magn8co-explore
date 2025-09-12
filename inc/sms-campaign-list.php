<div class="page-wrapper">
    <div class="row desktop">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title">SMS Campaigns</h4>
                    <div class="table-responsive">
                        <table id="example" class="table display table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Campaign</th>
                                    <th>Content</th>
                                    <th>Sent From</th>
                                    <th>Sent By</th>
                                    <th>Scheduled</th>
                                    <th>Status</th>
                                    <th>Cost</th>
                                    <th>Total Numbers</th>
                                    <th>Sent To</th>
                                    <th>Blocked</th>
                                    <th>Dead</th>
                                    <th>Optouts</th>
                                    <th>Invalid</th>
                                    <th>Cancelled</th>
                                    <th>Responses</th>
                                    <th>New Optouts</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $campaigns = $scdb->get_results("SELECT * FROM sms_campaign_content ORDER BY ID DESC;");
                                    foreach ($campaigns as $campaign)
                                    {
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

                                        if ($campaign->status == 2 || $campaign->status == 3)
                                        {
                                            $sent = $scdb->get_var("SELECT COUNT(*) FROM sms_campaign_sent WHERE campaignID = '" . $campaign->ID . "';");
                                            $responses = $scdb->get_var("SELECT COUNT(DISTINCT scs.conversationID)
                                                FROM sms_campaign_sent scs
                                                LEFT JOIN sms_messages sm ON scs.conversationID = sm.conversationID
                                                WHERE scs.campaignID = '" . $campaign->ID . "'
                                                AND sm.fromContact = scs.number
                                                AND sm.timeSent > scs.sentAt
                                            ;");

                                            $newOptouts = $scdb->get_var("SELECT COUNT(DISTINCT scs.conversationID)
                                                FROM sms_campaign_sent scs
                                                LEFT JOIN sms_messages sm ON scs.conversationID = sm.conversationID
                                                WHERE scs.campaignID = '" . $campaign->ID . "'
                                                AND sm.fromContact = scs.number
                                                AND sm.timeSent > scs.sentAt
                                                AND (sm.body = 'STOP' OR sm.body = 'stop' OR sm.body = 'Stop')
                                                AND (
                                                    sm.timeSent < (
                                                        SELECT MIN(scs2.sentAt)
                                                        FROM sms_campaign_sent scs2
                                                        WHERE scs2.conversationID = scs.conversationID
                                                        AND scs2.sentAt > scs.sentAt
                                                    )
                                                    OR NOT EXISTS (
                                                        SELECT 1
                                                        FROM sms_campaign_sent scs2
                                                        WHERE scs2.conversationID = scs.conversationID
                                                        AND scs2.sentAt > scs.sentAt
                                                    )
                              )
                                            ;");
                                        }
                                        else
                                        {
                                            $sent = $scdb->get_var("SELECT COUNT(*) FROM sms_campaign_queue WHERE campaignID = '" . $campaign->ID . "';");
                                            $responses = 0;
                                            $newOptouts = 0;
                                        }

                                        $userName = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $campaign->userID . "';");
                                ?>
                                        <tr>
                                            <td><a href="view-sms-campaign.php?id=<?php echo $campaign->ID; ?>"><?php echo $campaign->title; ?></a></td>
                                            <td><?php echo $content; ?></td>
                                            <td><?php echo $campaign->sender; ?></td>
                                            <td><?php echo $userName ? $userName->firstName . " " . $userName->lastName : "Unknown"; ?></td>
                                            <td><?php echo date("jS M Y", $campaign->scheduled); ?></td>
                                            <td><?php echo $status; ?></td>
                                            <td><?php echo $campaign->cost; ?></td>
                                            <td><?php echo $campaign->totalNumbers; ?></td>
                                            <td><?php echo $sent; ?></td>
                                            <td><?php echo $campaign->blockedNumbers; ?></td>
                                            <td><?php echo $campaign->deadNumbers; ?></td>
                                            <td><?php echo $campaign->optoutNumbers; ?></td>
                                            <td><?php echo $campaign->invalidNumbers; ?></td>
                                            <td><?php echo $campaign->cancelledNumbers; ?></td>
                                            <td><?php echo $responses; ?></td>
                                            <td><?php echo $newOptouts; ?></td>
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