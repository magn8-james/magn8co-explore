<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';

$cid = isset($_GET['cid']) ? $_GET['cid'] : 0;

$user = $scdb->get_row("SELECT tel FROM admin_users WHERE userID = " . $_SESSION['auid']);
$user->tel = formatNumber($user->tel);

$conversation = $scdb->get_row("SELECT *, 
    CASE 
        WHEN contact1 = '" . $user->tel . "' THEN status1 
        ELSE status2 
    END AS status,  
    CASE 
        WHEN contact1 = '" . $user->tel . "' THEN 'status1' 
        ELSE 'status2' 
    END AS statusVar
    FROM sms_conversations 
    WHERE ID = '" . $cid . "'
;");

if ($conversation->status == "Received")
{
    $updated = $scdb->query("UPDATE sms_conversations SET
        " . $conversation->statusVar . " = 'Read'
        WHERE ID = '" . $conversation->ID . "';"
    );
}

$otherContact = $user->tel == $conversation->contact1 ? $conversation->contact2 : $conversation->contact1;
$unformattedContact = legaliseNumber($otherContact);
$contact = $scdb->get_row("SELECT ID, name FROM sms_contacts WHERE tel = '" . $otherContact . "';");

if (!$contact || $contact->name == "")
{
    $learner = $scdb->get_row("SELECT * FROM leads WHERE tel = '" . $otherContact . "' OR tel = '" . $unformattedContact . "';");

    if ($learner)
    {
        if (!$contact)
        {
            $inserted = $scdb->insert("sms_contacts",
            [
                "tel" => $otherContact,
                "name" => $learner->firstName . " " . $learner->lastName,
                "email" => $learner->emailAddress
            ]);
        }
        else
        {
            $updated = $scdb->query("UPDATE sms_contacts SET name = '" . $learner->firstName . " " . $learner->lastName . "' WHERE ID = '" . $contact->ID . "';");
        }
    }

    $contactName = $learner->firstName . " " . $learner->lastName;
}

$lastResponse = $scdb->get_var("SELECT MAX(timeSent) FROM sms_messages WHERE conversationID = '" . $cid . "' AND fromContact = '" . $otherContact . "';");

get_header_top(); 

?>

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">My Conversation</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $contactName);
                    close_breadcrumbs();
                ?>

                <div class="row mt-2">
                    <div class="col-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Conversation</h4>
                                <div class="messageArea">
                                    <?php 
                                        $user->tel = formatNumber($user->tel);
                                        $messages = $scdb->get_results("SELECT * FROM sms_messages WHERE conversationID = '" . $cid . "' ORDER BY timeSent DESC;");
                                        foreach ($messages as $key => $message)
                                        {
                                            $outbound = $message->fromContact == $user->tel ? "outbound" : "";

                                            $nextOutbound = $messages[$key + 1]->fromContact == $user->tel ? "outbound" : "";
                                            $nextTime = $messages[$key + 1]->timeSent;

                                            if ($message->timeSent >= strtotime("today")) 
                                            {
                                                $datetimeFormat = "H:i";
                                            } 
                                            elseif ($message->timeSent >= strtotime("yesterday")) 
                                            {
                                                $datetimeFormat = "\Y\\e\s\\t\\e\\r\d\a\y \A\\t H:i";
                                            } 
                                            elseif ($message->timeSent >= strtotime("-6 days")) 
                                            {
                                                $datetimeFormat = "l \A\\t H:i";
                                            } 
                                            elseif ($message->timeSent >= strtotime("1 January " . date("Y"))) 
                                            {
                                                $datetimeFormat = "jS F \A\\t H:i";
                                            } 
                                            else 
                                            {
                                                $datetimeFormat = "jS F Y \A\\t H:i";
                                            }
                                            $datetime = Date($datetimeFormat, $message->timeSent);

                                            $split = $nextOutbound != $outbound || ($message->timeSent - $nextTime) > 600;
                                            if (!$split)
                                            {
                                                $radius = $outbound == "outbound" ? "border-radius: 10px 0px 0px 10px;" : "border-radius: 0px 10px 10px 0px;";
                                            }
                                            else
                                            {
                                                $radius = "";
                                            }
                                    ?>
                                            <div class="smsMessageRow <?php echo $outbound; ?>">
                                                <div class="smsMessageContainer">
                                                    <?php 
                                                        if ($split)
                                                        {
                                                    ?>
                                                            <div class="smsMessageTime"><?php echo $datetime; ?></div>
                                                    <?php
                                                        }
                                                        else
                                                        {
                                                    ?>
                                                            <div style="margin-top: 1px;"></div>
                                                    <?php
                                                        }
                                                    ?>
                                                    <div class="smsMessage" style="<?php echo $radius; ?>"><?php echo stripslashes($message->body); ?></div>
                                                </div>
                                            </div>
                                    <?php
                                        }
                                    ?>
                                </div>
                                <hr class="mt-1 mb-2">
                                <div class="d-flex"><div id="characterCount" class="ml-1">0</div>&nbsp;Characters (<div id="messageCount">0</div>&nbsp;SMS)</div>
                                <div class="d-flex flex-nowrap">
                                    <input type="text" class="form-control" id="learnerSMSContent" placeholder="Send Message..." maxLength="800" required>
                                    <div class="d-flex justify-content-center align-items-center pl-4 pr-2">
                                        <div id="learnerSMSSend"><i class="fas fa-paper-plane fa-lg"></i></div>
                                    </div>
                                </div>
                                <div id="sendSMSNotification" class="mt-1" style="color: #339933;"></div>
                            </div>
                        </div>
                        <script>
                            $(document).on("input", "#learnerSMSContent", function () 
                            {
                                $("#characterCount").text($(this).val().length);
                                let messageCount = Math.ceil($(this).val().length / 160);
                                $("#messageCount").text(messageCount);
                            });

                            $(document).on("click", "#learnerSMSSend", function () 
                            {
                                let content = $("#learnerSMSContent").val();

                                if (content != "")
                                {
                                    $.ajax(
                                    {
                                        type: 'POST',
                                        url: 'send-learner-sms.php',
                                        data: 
                                        {
                                            content: content,
                                            sender: <?php echo $user->tel; ?>,
                                            learner: <?php echo $otherContact; ?>,
                                            conversationID: <?php echo $conversation->ID; ?>
                                        },
                                        success: function(response) 
                                        {
                                            $("#learnerSMSContent").val("");
                                            $("#characterCount").text("0");
                                            $("#sendSMSNotification").text("Message Sent. It may take up to a minute to appear.");
                                        }
                                    });
                                }
                            });

                            $(".messageArea").on('mouseenter', '.smsMessage', function() 
                            {
                                let nearestTime = $(this).closest(".smsMessageRow").find(".smsMessageTime").first();

                                if (nearestTime.length == 0) 
                                {
                                    nearestTime = $(this).closest(".smsMessageRow").nextAll(".smsMessageRow").find(".smsMessageTime").first();
                                }

                                $(nearestTime).css("color", "black");
                            });

                            $(".messageArea").on('mouseleave', '.smsMessage', function() 
                            {
                                let nearestTime = $(this).closest(".smsMessageRow").find(".smsMessageTime").first();
                                console.log(nearestTime);

                                if (nearestTime.length == 0) 
                                {
                                    nearestTime = $(this).closest(".smsMessageRow").nextAll(".smsMessageRow").find(".smsMessageTime").first();
                                }

                                $(nearestTime).css("color", "white");
                            });
                        </script>
                    </div>
                    <div class="col-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Details</h4>
                                <hr class="my-0">
                                <?php  
                                    $adminUser = $scdb->get_row("SELECT * FROM admin_users WHERE tel = '" . $otherContact . "' OR tel = '" . $unformattedContact . "';");
                                    $portalUser = $scdb->get_row("SELECT * FROM accounts WHERE telephone = '" . $otherContact . "' OR telephone = '" . $unformattedContact . "';");
                                    $learner = $scdb->get_row("SELECT * FROM leads WHERE tel = '" . $otherContact . "' OR tel = '" . $unformattedContact . "';");

                                    if ($adminUser)
                                    {
                                ?>
                                        <div class="row py-2 align-items-center">
                                            <div class="col-4"><strong>Admin User:</strong></div>
                                            <div class="col-8 d-flex justify-content-end"><a href="edit-user.php?uid=<?php echo $adminUser->userID; ?>"><?php echo $adminUser->firstName . " " . $adminUser->lastName; ?></a></div>
                                        </div>
                                <?php
                                    }
                                    else if ($portalUser)
                                    {
                                ?>
                                        <div class="row py-2 align-items-center">
                                            <div class="col-4"><strong>Portal User:</strong></div>
                                            <div class="col-8 d-flex justify-content-end"><a href="edit-account.php?id=<?php echo $portalUser->userID; ?>"><?php echo $portalUser->firstName . " " . $portalUser->lastName; ?></a></div>
                                        </div>
                                <?php
                                    }
                                    else if ($learner)
                                    {
                                ?>
                                        <div class="row py-2 align-items-center">
                                            <div class="col-4"><strong>Learner:</strong></div>
                                            <div class="col-8 d-flex justify-content-end"><a href="get-learner.php?id=<?php echo $learner->ID; ?>"><?php echo $learner->firstName . " " . $learner->lastName; ?></a></div>
                                        </div>
                                <?php
                                    }
                                    else
                                    {
                                ?>
                                        <div class="row py-2 align-items-center">
                                            <div class="col-4"><strong>Contact:</strong></div>
                                            <div class="col-8 d-flex justify-content-end">No Contact Associated with number.</div>
                                        </div>
                                <?php
                                    }
                                ?>
                                <hr class="my-0">
                                <div class="row py-2 align-items-center">
                                    <div class="col-4"><strong>Last Response:</strong></div>
                                    <div class="col-8 d-flex justify-content-end"><?php echo $lastResponse >= 1 ? date("jS M Y \a\\t H:i", $lastResponse) : "No Response"; ?></div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2 align-items-center">
                                    <div class="col-4"><strong>Number Status:</strong></div>
                                    <div class="col-8 d-flex justify-content-end">
                                        <?php
                                            $isBlocked = $scdb->get_var("SELECT COUNT(*) FROM sms_blocked_numbers WHERE number = '" . $otherContact . "';");
                                            $isOptout = $scdb->get_var("SELECT COUNT(*) FROM sms_optout_list WHERE number = '" . $otherContact . "';");
                                            $isDead = $scdb->get_var("SELECT COUNT(*) FROM sms_dead_list WHERE number = '" . $otherContact . "';");
                                            if ($isBlocked >= 1)
                                            {
                                                echo "blocked";
                                            }
                                            else if ($isDead >= 1)
                                            {
                                                echo "Dead";
                                            }
                                            else if ($isOptout >= 1)
                                            {
                                                echo "Opted Out";
                                            }
                                            else 
                                            {
                                                echo "Live";
                                            }
                                        ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Use Template</h4>
                                <hr class="my-0">
                                <div class="row py-2 align-items-center">
                                    <div class="col-4"><strong>Template:</strong></div>
                                    <div class="col-8">
                                        <select class="form-control" id="messageTemplate">
                                            <option value="">--- Select Template ---</option>
                                            <?php
                                                $templates = $scdb->get_results("SELECT ID, name FROM sms_templates WHERE active = '1' ORDER BY name ASC;");
                                                foreach ($templates as $template) 
                                                {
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
                        </div>
                        <script>
                            $(document).on("change", "#messageTemplate", function () 
                            {
                                let id = $(this).val();

                                $.ajax(
                                {
                                    type: 'POST',
                                    url: 'get-sms-template.php',
                                    data: 
                                    {
                                        templateID: id
                                    },
                                    success: function(content) 
                                    {
                                        $("#learnerSMSContent").val(content);
                                        $("#messageTemplate").val("");
                                        $("#characterCount").text($("#learnerSMSContent").val().length);
                                    }
                                });
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>

    <style>
        .messageArea
        {
            width: 100%;
            height: 55dvh;
            padding-bottom: 5px;
            display: flex;
            flex-direction: column-reverse;
            overflow-y: scroll;
            overflow-x: hidden;
            scrollbar-width: 2px;
        }
    </style>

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