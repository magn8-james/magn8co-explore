<?php
include 'load.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$user = $scdb->get_row("SELECT * FROM admin_users WHERE userID = '" . $_SESSION['auid'] . "';");
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['send_sms'] == 'send_sms') {
    $recipient = formatNumber($_POST['messageContact']);
    $content = $_POST['messageInput'];

    $learner = $scdb->get_row("SELECT * FROM sms_contacts WHERE tel = '" . $recipient . "';");
    if ($learner) {
        $firstName = explode(" ", $learner->Name, 2)[0];
        $lastName = explode(" ", $learner->Name, 2)[1];
        $content = str_replace("%firstName%", $firstName, $content);
        $content = str_replace("%lastName%", $lastName, $content);
    }
    $content = str_replace("%agentName%", $user->firstName . " " . $user->lastName, $content);
    $content = str_replace("%agentWildix%", $user->personalTel, $content);
    $content = str_replace("%agentEmail%", $user->emailAddress, $content);

    $isBlocked = $scdb->get_var("SELECT COUNT(ID) FROM sms_blocked_numbers WHERE number = '" . $recipient . "';");
    if ($isBlocked == 0) {
        if ($_POST['from'] == "my") {
            $sender = formatNumber($user->tel);

            if ($sender == "" || $sender == "+44") {
                $sender = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clicksendNumber';");
            }
        } else {
            $sender = $scdb->get_row("SELECT title FROM sms_alpha_tags WHERE ID = '" . $_POST['from'] . "';")->title;
        }

        // $config = ClickSend\Configuration::getDefaultConfiguration()
        //     ->setUsername(clicksend_username())
        //     ->setPassword(clicksend_password());

        // $apiInstance = new ClickSend\Api\SMSApi(new GuzzleHttp\Client(), $config);
        // $msg = new \ClickSend\Model\SmsMessage();
        // $msg->setBody($content);
        // $msg->setTo($recipient);
        // $msg->setFrom($sender);
        // $msg->setSource("sdk");

        $schedule = $_POST['sendWhen'] == "schedule" ? strtotime($_POST['schedule']) : time();
        // $msg->setSchedule($schedule);

        // $sms_messages = new \ClickSend\Model\SmsMessageCollection();
        // $sms_messages->setMessages([$msg]);

        // try 
        // {
        //     $result = $apiInstance->smsSendPost($sms_messages);
        // } 
        // catch (Exception $e) 
        // {
        //     echo 'Exception when calling SMSApi->smsSendPost: ', $e->getMessage(), PHP_EOL;
        // }

        $recipientExists = $scdb->get_row("SELECT * FROM sms_contacts WHERE tel = '" . $recipient . "';");
        if (!$recipientExists) {
            $learnerRecipient = $scdb->get_row("SELECT * FROM leads WHERE tel = '" . $recipient . "' OR tel = '" . $_POST['messageContact'] . "';");

            $newName = $learnerRecipient ? $learnerRecipient->firstName . " " . $learnerRecipient->lastName : "";
            $newEmail = $learnerRecipient ? $learnerRecipient->emailAddress : "";

            $inserted = $scdb->insert(
                'sms_contacts',
                [
                    'tel' => $recipient,
                    'Name' => $newName,
                    'email' => $newEmail
                ]
            );
        }

        // $learnerRecipient = $scdb->get_row("SELECT * FROM leads WHERE tel = '" . $recipient . "' OR tel = '" . $_POST['messageContact'] . "';");
        // if ($learnerRecipient)
        // {
        //     $inserted = $scdb->insert('learner_history', 
        //     [
        //         'leadID' => $learnerRecipient->ID, 
        //         'action' => "Message Sent: '" . $content . "'", 
        //         'userID' => $user->userID,
        //         'createDate' => date("Y-m-d H:i:s")
        //     ]);
        // }

        $existingConversation = $scdb->get_row("SELECT * FROM sms_conversations WHERE (contact1 = '" . $recipient . "' AND contact2 = '" . $sender . "') OR (contact1 = '" . $sender . "' AND contact2 = '" . $recipient . "')");
        if ($existingConversation) {
            //add message to messages and link to this conversation
            // if ($sender == $existingConversation->contact1) 
            // {
            //     $status1 = "Sent";
            //     $status2 = "Received";
            // } 
            // else 
            // {
            //     $status1 = "Received";
            //     $status2 = "Sent";
            // }

            // $inserted = $scdb->insert('messages',
            // [
            //     'conversationID' => $existingConversation->ID,
            //     'fromContact' => $sender,
            //     'toContact' => $recipient,
            //     'timeSent' => $schedule,
            //     'rawTime' => time(),
            //     'body' => addSlashes($content),
            //     'scheduledFor' => isset($schedule) ? $schedule : 0
            // ]);

            // $updated = $scdb->query("UPDATE conversations SET 
            //     status1 = '" . $status1 . "', 
            //     status2 = '" . $status2 . "', 
            //     lastMessage = '" . addSlashes($content) . "', 
            //     lastTime = '" . $schedule . "', 
            //     type = 'Standard'
            //     WHERE ID = '" . $existingConversation->ID . "'"
            // );
            $conversationID = $existingConversation->ID;
        } else {
            $messageContent = addslashes($content);
            //add message to messages and create new conversation
            $newConversation = $scdb->insert(
                'sms_conversations',
                [
                    'contact1' => $sender,
                    'contact2' => $recipient,
                    'status1' => 'Sent',
                    'status2' => 'Received',
                    'type' => 'Standard',
                    'lastMessage' => "",
                    'lastTime' => 0
                ]
            );

            $conversationID = $scdb->getInsert_Id();
            // $inserted = $scdb->insert('messages',
            // [
            //     'conversationID' => $scdb->getInsert_Id(),
            //     'fromContact' => $sender,
            //     'toContact' => $recipient,
            //     'timeSent' => $schedule,
            //     'rawTime' => time(),
            //     'body' => addslashes($content),
            //     'scheduledFor' => $schedule
            // ]);
        }

        $inserted = $scdb->insert(
            "sms_queue",
            [
                "conversationID" => $conversationID,
                "fromContact" => $sender,
                "toContact" => $recipient,
                "content" => $content,
                "schedule" => $schedule,
                "processing" => 0
            ]
        );

        header('Location: view-conversation.php?cid=' . $conversationID);
    } else {
        $error = "This Number has been blocked by your organisation. The message has not been sent.";
    }
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
<link href="dist/css/custom.css" rel="stylesheet" type="text/css" />

<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>

<body class="horizontal-nav skin-megna fixed-layout">
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Send SMS</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Send SMS");
                close_breadcrumbs();
                ?>

                <form class="row mt-4" method="post">
                    <div class="col-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">SMS Content</h4>
                                <?php
                                if ($error != "") {
                                ?>
                                    <p class="mb-0" style="color: red;">
                                        <?php echo $error; ?>
                                    </p>
                                <?php
                                }
                                ?>
                                <div class="d-flex">
                                    <div id="characterCount" class="ml-3">0</div>&nbsp;Characters (<div id="messageCount">0</div>&nbsp;SMS)
                                </div>
                                <textarea class="form-control" rows="7" name="messageInput" id="messageInput" placeholder="Send Message..." maxLength="800" autofocus="autofocus" required></textarea>
                                <button type="submit" class="btn btn-success btn-md mt-2" name="send_sms" value="send_sms">Send Message</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">SMS Options</h4>
                                <hr class="my-0">
                                <div class="row py-2 align-items-center">
                                    <div class="col-4"><strong>Send From:</strong></div>
                                    <div class="col-8">
                                        <select name="from" class="form-control" required>
                                            <option value="">--- Please Select ---</option>
                                            <option value="my">My Number</option>
                                            <?php
                                            $tags = $scdb->get_results("SELECT * FROM sms_alpha_tags WHERE active = 1;");
                                            foreach ($tags as $tag) {
                                            ?>
                                                <option value="<?php echo $tag->ID; ?>">
                                                    <?php echo $tag->title; ?>
                                                </option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2 align-items-center">
                                    <div class="col-4"><strong>Send To:</strong></div>
                                    <div class="col-8">
                                        <input type="tel" class="form-control" maxlength="12" name="messageContact" placeholder="+44" required></input>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2 align-items-center">
                                    <div class="col-4"><strong>When:</strong></div>
                                    <div class="col-8">
                                        <select name="sendWhen" class="form-control" id="sendWhen">
                                            <option value="now">Now</option>
                                            <option value="schedule">Schedule</option>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div id="scheduleContainer" class="hidden">
                                    <div class="row py-2 align-items-center">
                                        <div class="col-4"><strong>Schedule For:</strong></div>
                                        <div class="col-8">
                                            <input type="datetime-local" name="scheduleDate" class="form-control" value="<?php echo date("Y-m-d H:i", time()); ?>">
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                </div>
                                <div class="row py-2 align-items-center">
                                    <div class="col-4"><strong>Content:</strong></div>
                                    <div class="col-8">
                                        <select name="content" class="form-control" id="content">
                                            <option value="custom">Custom</option>
                                            <option value="template">Template</option>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div id="templateContainer" class="hidden">
                                    <div class="row py-2 align-items-center">
                                        <div class="col-4"><strong>Template:</strong></div>
                                        <div class="col-8">
                                            <select class="form-control" id="messageTemplate">
                                                <option value="">--- Select Template ---</option>
                                                <?php
                                                $templates = $scdb->get_results("SELECT ID, name FROM sms_templates WHERE active = '1' ORDER BY name ASC;");
                                                foreach ($templates as $template) {
                                                ?>
                                                    <option value="<?php echo $template->ID; ?>"><?php echo $template->name; ?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                </div>

                                <?php
                                if ($user->tel == "") {
                                ?>
                                    <p class="mx-0 mt-4 mb-2 col-3">Your account does not have a dedicated clickSend number. Any messages being sent using "My Number" will be sent from your organisation's shared ClickSend Number.</p>
                                <?php
                                }
                                ?>

                                <script>
                                    $("#sendWhen").change(function() {
                                        $("#scheduleContainer").addClass("hidden");
                                        if ($("#sendWhen").find(":selected").val() == "schedule") {
                                            $("#scheduleContainer").removeClass("hidden");
                                        }
                                    });

                                    $("#content").change(function() {
                                        if ($(this).val() == "custom") {
                                            $("#templateContainer").addClass("hidden");
                                        } else {
                                            $("#templateContainer").removeClass("hidden");
                                        }
                                    });

                                    $(document).on("input", "#messageInput", function() {
                                        $("#characterCount").text($(this).val().length);
                                        let messageCount = Math.ceil($(this).val().length / 160);
                                        $("#messageCount").text(messageCount);
                                    });

                                    $(document).on("change", "#messageTemplate", function() {
                                        let id = $(this).val();

                                        $.ajax({
                                            type: 'POST',
                                            url: 'get-sms-template.php',
                                            data: {
                                                templateID: id
                                            },
                                            success: function(content) {
                                                $("#messageInput").val(content);
                                                $("#messageTemplate").val("");
                                                $("#characterCount").text($("#messageInput").val().length);
                                            }
                                        });
                                    });
                                </script>
                            </div>
                        </div>
                    </div>
                </form>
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