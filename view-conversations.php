<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';
include 'inc/simple-table.php';

$user = $scdb->get_row("SELECT tel FROM admin_users WHERE userID = " . $_SESSION['auid']);
$user->tel = formatNumber($user->tel);

get_header_top(); 

?>
<link href="dist/css/simple-table.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">My Conversations</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "My Conversations");
                    bread_button("New SMS", "send-sms.php", "fa-paper-plane");
                    if ($auid == 1001 || $auid == 1355 || $auid == 1357 || $auid == 1358)
                    {
                        bread_button("New Campaign", "send-sms-campaign.php", "fa-paper-plane");
                    }
                    close_breadcrumbs();
                ?>

                <div class="row mt-2 mb-5">
                    <div class="col-12">
                        <?php
                            $table = new simpleTable("conversationList");

                            $table->setHeaders(["Contact", "Last Message", "Time"]);
                            $table->setQuery("SELECT ID, 
                                    CASE 
                                        WHEN contact1 = '" . $user->tel . "' THEN contact2 
                                        ELSE contact1 
                                    END AS contact, 
                                    CASE 
                                        WHEN contact1 = '" . $user->tel . "' THEN status1 
                                        ELSE status2 
                                    END AS status, 
                                    lastMessage, 
                                    lastTime 
                                FROM sms_conversations 
                                WHERE (contact1 = '" . $user->tel . "' 
                                OR contact2 = '" . $user->tel . "') 
                                AND type = 'Standard'
                                AND lastMessage != ''
                                LIMIT 2000
                            ;");

                            $table->setPageControl();
                            $table->setLengthControl();
                            $table->setSearchable();
                            $table->setFullSort();
                            $table->setSort(2, "DESC");
                            $table->setEmptyText("There are no conversations that match your criteria");
                            $table->setLengthControlText("Conversation");
                            $table->setLengthOptions([0, 10, 25, 50, 100]);
                            $table->setRowSelect();
                            $table->setRowSelectButtons(
                            [
                                (object)
                                [
                                    "title" => "Mark Read",
                                    "style" => "info",
                                    "filePath" => "/inc/sms-mark-read.js"
                                ],
                                (object)
                                [
                                    "title" => "Mark Unread",
                                    "style" => "info",
                                    "filePath" => "/inc/sms-mark-unread.js"
                                ]
                            ]);

                            $table->setMappings(function ($record) use ($scdb)
                            {
                                $contactName = $scdb->get_var("SELECT name FROM sms_contacts WHERE tel = '" . $record->contact . "';");

                                if (!$contactName || $contactName == "")
                                {
                                    $contactName = $record->contact;
                                }

                                $unread = $record->status == "Received" ? "unreadRow" : "";

                                $contact = "<a href='view-conversation.php?cid=" . $record->ID . "' class='" . $unread . "'>" . $contactName . "</a>";
                                $message = stripslashes(strlen($record->lastMessage) > 140 ? rtrim(substr($record->lastMessage, 0, 138)) . '...' : $record->lastMessage);
                                $datetimeFormat = $row->lastTime < strtotime("1/1/" . date("Y")) ? "jS M Y H:i" : "jS M H:i";
                                $datetime = Date($datetimeFormat, $record->lastTime);
                                return [
                                    [$contact, $message, $datetime],
                                    [$contactName, $message, $record->lastTime]
                                ];
                            });

                            $table->buildTable();
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <style>
            tr:has(td .unreadRow) 
            {
                background-color: #CCCCFF!important;
            }
        </style>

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