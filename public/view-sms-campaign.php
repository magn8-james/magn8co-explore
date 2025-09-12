<?php
include 'load.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$campaign = $scdb->get_row("SELECT * FROM sms_campaign_content WHERE ID = '" . $_GET['id'] . "';");

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
<link href="dist/css/custom.css" rel="stylesheet" type="text/css" />

<body class="horizontal-nav skin-megna fixed-layout">
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">SMS Campaign</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
            get_topbar();
            get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "SMS Campaign");
                    close_breadcrumbs();
                ?>

                <div class="row">
                    <div class="col-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">SMS Campaign Numbers</h4>
                                <div class="table-responsive">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Number</th>
                                                <th>Scheduled For</th>
                                                <th>Status</th>
                                                <th>Response</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                if ($campaign->status == 2)
                                                {
                                                    $messages = $scdb->get_results("SELECT * FROM sms_campaign_sent WHERE campaignID = '" . $campaign->ID . "';");
                                                }
                                                else
                                                {
                                                    $messages = $scdb->get_results("SELECT * FROM sms_campaign_queue WHERE campaignID = '" . $campaign->ID . "';");
                                                }

                                                foreach ($messages as $message)
                                                {
                                                    $response = $scdb->get_var("SELECT COUNT(DISTINCT sm.ID)
                                                        FROM sms_campaign_sent scs
                                                        LEFT JOIN sms_messages sm ON scs.conversationID = sm.conversationID
                                                        WHERE scs.ID = '" . $message->ID . "'
                                                        AND sm.fromContact = scs.number
                                                        AND sm.timeSent > scs.sentAt
                                                    ;");

                                                    $contact = $scdb->get_row("SELECT * FROM sms_contacts WHERE tel = '" . $message->number . "';");
                                                    $contactName = $contact && $contact->name != "" ? $contact->name : $message->number;
                                                    $legalNumber = legaliseNumber($message->number);

                                                    $learner = $scdb->get_var("SELECT ID FROM leads WHERE tel = '" . $message->number . "' OR tel = '" . $legalNumber . "';");

                                                    if ($learner >= 1)
                                                    {
                                                        $title = "<a href='get-learner.php?id=" . $learner . "'>" . $contactName . "</a>";
                                                    }
                                                    else 
                                                    {
                                                        $title = $contactName;
                                                    }
                                            ?>
                                                    <tr>
                                                        <td><?php echo $title; ?></td>
                                                        <td><?php echo date("jS M Y", $campaign->scheduled); ?></td>
                                                        <td><?php echo "Sent"; ?></td>
                                                        <td><?php echo $response >= 1 ? "Responded" : "No Response"; ?></td>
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
                                <h4 class="card-title section_title">SMS Campaign Details</h4>
                                <hr class="mt-2 mb-0">
                                <?php
                                    $userName = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $campaign->userID . "';");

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
                                    }
                                ?>
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center">
                                        <strong>Title</strong>
                                    </div>
                                    <div class="col-8 d-flex justify-content-end">
                                        <?php echo $campaign->title; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center">
                                        <strong>Content</strong>
                                    </div>
                                    <div class="col-8 d-flex justify-content-end text-right">
                                        <?php echo $campaign->content; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center">
                                        <strong>Sent From</strong>
                                    </div>
                                    <div class="col-8 d-flex justify-content-end">
                                        <?php echo $campaign->sender; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center">
                                        <strong>Sent By</strong>
                                    </div>
                                    <div class="col-8 d-flex justify-content-end">
                                        <?php echo $userName ? $userName->firstName . " " . $userName->lastName : "Unknown"; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center">
                                        <strong>Scheduled</strong>
                                    </div>
                                    <div class="col-8 d-flex justify-content-end">
                                        <?php echo date("jS M Y", $campaign->scheduled); ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center">
                                        <strong>Status</strong>
                                    </div>
                                    <div class="col-8 d-flex justify-content-end">
                                        <?php echo $status; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center">
                                        <strong>Cost</strong>
                                    </div>
                                    <div class="col-8 d-flex justify-content-end">
                                        <?php echo $campaign->cost; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center">
                                        <strong>Total Numbers</strong>
                                    </div>
                                    <div class="col-8 d-flex justify-content-end">
                                        <?php echo $campaign->totalNumbers; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center">
                                        <strong>Blocked Numbers</strong>
                                    </div>
                                    <div class="col-8 d-flex justify-content-end">
                                        <?php echo $campaign->blockedNumbers; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center">
                                        <strong>Dead Numbers</strong>
                                    </div>
                                    <div class="col-8 d-flex justify-content-end">
                                        <?php echo $campaign->deadNumbers; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center">
                                        <strong>Optout Numbers</strong>
                                    </div>
                                    <div class="col-8 d-flex justify-content-end">
                                        <?php echo $campaign->optoutNumbers; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center">
                                        <strong>Invalid Numbers</strong>
                                    </div>
                                    <div class="col-8 d-flex justify-content-end">
                                        <?php echo $campaign->invalidNumbers; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center">
                                        <strong>Responses</strong>
                                    </div>
                                    <div class="col-8 d-flex justify-content-end">
                                        <?php echo $campaign->invalidNumbers; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center">
                                        <strong>New Optouts</strong>
                                    </div>
                                    <div class="col-8 d-flex justify-content-end">
                                        <?php echo $campaign->invalidNumbers; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>

    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <!--Wave Effects -->
    <script src="dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="dist/js/custom.min.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <!--morris JavaScript -->
</body>

</html>