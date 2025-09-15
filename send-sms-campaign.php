<?php
include 'load.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$user = $scdb->get_row("SELECT * FROM admin_users WHERE userID = '" . $_SESSION['auid'] . "';");
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['send_campaign'] == 'send_campaign') 
{
    if ($_POST['from'] == "my") 
    {
        $sender = formatNumber($user->tel);
        if ($sender == "")
        {
            $sender = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clicksendNumber';");
        }
    }  
    else if ($_POST['from'] == "owner")
    {
        $sender = "Owners";
    }
    else 
    {
        $sender = $scdb->get_row("SELECT title FROM sms_alpha_tags WHERE ID = '" . $_POST['from'] . "';")->title;
    }

    $numbers = [];
    $content = $_POST['messageInput'];

    $fileMimes = array(
        'text/x-comma-separated-values',
        'text/comma-separated-values',
        'application/octet-stream',
        'application/vnd.ms-excel',
        'application/x-csv',
        'text/x-csv',
        'text/csv',
        'application/csv',
        'application/excel',
        'application/vnd.msexcel',
        'text/plain'
    );

    if ($_POST['sendToType'] == "csv")
    {
        if (!empty($_FILES['csvNumbers']['name']) && in_array($_FILES['csvNumbers']['type'], $fileMimes)) 
        {
            $csvFile = fopen($_FILES['csvNumbers']['tmp_name'], 'r');
            $resourceIndex = 0;
            while (($getData = fgetcsv($csvFile, 10000, ",")) !== FALSE) 
            {
                if ($getData[0] == "")
                {
                    continue;
                }
                array_push($numbers, $getData[0]);
            }
        }
        else
        {
            $error = "The file you uploaded is not a CSV. Convert the file to CSV before uploading.";
        }
    }
    else if ($_POST['sendToType'] == "manual")
    {
        if (isset($_POST['manualNumbers']) && $_POST['manualNumbers'] != "")
        {
            $numbers = explode(",", $_POST['manualNumbers']);
        }
        else
        {
            $error = "You must select some numbers to send the campaign to.";
        }
    }
    else
    {
        if (isset($_POST['customNumbers']) && $_POST['customNumbers'] != "")
        {
            $numbers = $scdb->get_col("SELECT number FROM sms_campaign_list_contacts WHERE listID = '" . $_POST['customNumbers'] . "';");
            $updated = $scdb->query("UPDATE sms_campaign_lists SET
                used = used + 1
                WHERE ID = '" . $_POST['customNumbers'] . "';"
            );
        }
        else
        {
            $error = "You must select a list to send the campaign to.";
        }
    }

    if (!$error)
    {
        $schedule = $_POST['sendWhen'] == "schedule" ? strtotime($_POST['schedule']) : time();

        $inserted = $scdb->insert("sms_campaign_content",
        [
            "title" => addslashes($_POST['title']),
            "content" => $content,
            "sender" => $sender,
            "userID" => $auid,
            "scheduled" => $schedule
        ]);

        $campaignID = $scdb->getInsert_Id();
        
        $successCount = 0;
        $blockCount = 0;
        $optoutCount = 0;
        $inactiveCount = 0;
        $invalidCount = 0;

        foreach ($numbers as $number) 
        {
            error_log("---Number---");
            error_log($number);
            $number = formatNumber($number);
            $originalNumber = legaliseNumber($number);
            error_log($number);

            if (strlen($number) != 13 || substr($number, 0, 4) != "+447")
            {
                $invalidCount += 1;
                continue;
            }

            if ($sender == "Owners")
            {
                var_dump("SELECT resourceID FROM leads WHERE tel = '" . $originalNumber . "' OR tel = '" . $number . "';");
                $owner = $scdb->get_var("SELECT resourceID FROM leads WHERE tel = '" . $originalNumber . "' OR tel = '" . $number . "';");
                $ownerNum = $scdb->get_var("SELECT tel FROM admin_users WHERE userID = '" . $owner . "';");
                $ownerNum = formatNumber($ownerNum);
                $validNumber = $scdb->get_var("SELECT COUNT(*) FROM sms_dedicated_numbers WHERE tel = '" . $ownerNum . "';");

                var_dump($owner, $ownerNum, $validNumber);

                if ($owner === false || $owner == 0 || $validNumber === false || $validNumber == 0)
                {
                    $invalidCount += 1;
                    continue;
                }
            }

            $isBlocked = $scdb->get_var("SELECT COUNT(ID) FROM sms_blocked_numbers WHERE number = '" . $number . "';");
            $isOptout = $scdb->get_var("SELECT COUNT(ID) FROM sms_optout_list WHERE number = '" . $number . "';");
            if ($isBlocked == 0) 
            {
                if ($isOptout == 0) 
                {
                    $inserted = $scdb->insert("sms_campaign_queue",
                    [
                        "campaignID" => $campaignID,
                        "number" => $number
                    ]);
                    $successCount += 1;
                } 
                else
                {
                    $optoutCount += 1;
                }
            } 
            else 
            {
                $blockCount += 1;
            }
        }

        $total = count($numbers);
        $cost = "£" . number_format((float)(min(ceil(strlen($content) / 160), 5) * 0.03 * $total), 2, ".", ",");

        if ($successCount >= 1)
        {
            $updated = $scdb->query("UPDATE sms_campaign_content SET 
                cost = '" . $cost . "',
                totalNumbers = '" . $total . "',
                blockedNumbers = '" . $blockCount . "',
                optoutNumbers = '" . $optoutCount . "',
                deadNumbers = '" . $inactiveCount . "',
                invalidNumbers = '" . $invalidCount . "'
                WHERE ID = '" . $campaignID . "'
            ;");
        }
        else
        {
            $deleted = $scdb->query("DELETE FROM sms_campaign_content WHERE ID = '" . $campaignID . "';");
        }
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
            <p class="loader__label">Send Campaign</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Send Campaign");
                    close_breadcrumbs();
                ?>

                <form class="row mt-4" method="post" enctype="multipart/form-data">
                    <div class="col-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">SMS Campaign Content</h4>
                                <?php
                                    if ($successCount >= 1)
                                    {
                                ?>
                                        <div style="width: 100%; border-radius: 5px; background-color: #339933; color: #FFFFFF; padding: 5px 10px; text-align: center;">
                                            Your message has been sent to <?php echo $successCount; ?> <?php echo $successCount != 1 ? "people" : "person"; ?>.
                                        </div>
                                <?php
                                    }
                                    if ($blockCount >= 1)
                                    {
                                ?>
                                        <div style="width: 100%; border-radius: 5px; background-color: #993333; color: #FFFFFF; padding: 5px 10px; text-align: center;" class="mt-2">
                                            <?php echo $blockCount; ?> number<?php echo $blockCount != 1 ? "s" : null; ?> in this list <?php echo $blockCount != 1 ? "were" : "was"; ?> blocked. These numbers have not received your message.
                                        </div>
                                <?php
                                    }
                                    if ($optoutCount >= 1)
                                    {
                                ?>
                                        <div style="width: 100%; border-radius: 5px; background-color: #993333; color: #FFFFFF; padding: 5px 10px; text-align: center;" class="mt-2">
                                            <?php echo $optoutCount; ?> number<?php echo $optoutCount != 1 ? "s" : null; ?> in this list <?php echo $optoutCount != 1 ? "have" : "has"; ?> opted out. These numbers have not received your message.
                                        </div>
                                <?php
                                    }
                                    if ($inactiveCount >= 1)
                                    {
                                ?>
                                        <div style="width: 100%; border-radius: 5px; background-color: #993333; color: #FFFFFF; padding: 5px 10px; text-align: center;" class="mt-2">
                                            <?php echo $inactiveCount; ?> number<?php echo $inactiveCount != 1 ? "s" : null; ?> in this list <?php echo $inactiveCount != 1 ? "were" : "was"; ?> dead. These numbers have not received your message.
                                        </div>
                                <?php
                                    }
                                    if ($invalidCount >= 1)
                                    {
                                ?>
                                        <div style="width: 100%; border-radius: 5px; background-color: #993333; color: #FFFFFF; padding: 5px 10px; text-align: center;" class="mt-2">
                                            <?php echo $invalidCount; ?> number<?php echo $invalidCount != 1 ? "s" : null; ?> in this list <?php echo $invalidCount != 1 ? "were" : "was"; ?> invalid. These numbers have not received your message.
                                        </div>
                                <?php
                                    }
                                    if ($error)
                                    {
                                ?>
                                        <div style="width: 100%; border-radius: 5px; background-color: #993333; color: #FFFFFF; padding: 5px 10px; text-align: center;" class="mt-2">
                                            <?php echo $error; ?>
                                        </div>
                                <?php
                                    }
                                ?>
                                <div class="d-flex mt-2"><div id="characterCount" class="ml-3">0</div>&nbsp;Characters (<div id="messageCount">0</div>&nbsp;SMS)</div>
                                <textarea class="form-control" rows="7" name="messageInput" id="messageInput" placeholder="Send Message..." autofocus="autofocus" maxlength="800" required></textarea>
                                <button type="submit" class="btn btn-success btn-md mt-2" name="send_campaign" value="send_campaign" id="send_campaign">Send Message</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Campaign Options</h4>
                                <hr class="my-0">
                                <div class="row py-2 align-items-center">
                                    <div class="col-4"><strong>Campaign Title:</strong></div>
                                    <div class="col-8">
                                        <input type="text" name="title" class="form-control" placeholder="Title...">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2 align-items-center">
                                    <div class="col-4"><strong>Send From:</strong></div>
                                    <div class="col-8">
                                        <select name="from" class="form-control" id="sendFrom" required>
                                            <option value="">--- Please Select ---</option>
                                            <option value="my">My Number</option>
                                            <!-- <option value="owner">Learner Owners</option> -->
                                            <?php
                                                $tags = $scdb->get_results("SELECT * FROM sms_alpha_tags WHERE active = 1;");
                                                foreach ($tags as $tag) 
                                                {
                                            ?>
                                                    <option value="<?php echo $tag->ID; ?>">
                                                        <?php echo $tag->title; ?>
                                                    </option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <div id="ownerText" class="col-12 mt-1 text-center hidden" style="color: red;">Any numbers not associated with a learner will not be sent a message.</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2 align-items-center">
                                    <div class="col-4"><strong>List Type:</strong></div>
                                    <div class="col-8">
                                        <select name="sendToType" class="form-control" id="sendToType">
                                            <option value="manual">Manual Input</option>
                                            <option value="csv">CSV Upload</option>
                                            <option value="custom">Custom List</option>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div id="manualContainer">
                                    <div class="row py-2 align-items-center">
                                        <div class="col-4"><strong>Send To Numbers:</strong></div>
                                        <div class="col-8">
                                            <input type="text" name="manualNumbers" class="form-control" placeholder="Comma-separated numbers...">
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                </div>
                                <div id="csvContainer" class="hidden">
                                    <div class="row py-2 align-items-center">
                                        <div class="col-4"><strong>Upload CSV:</strong></div>
                                        <div class="col-8">
                                            <input type="file" class="dropify" name="csvNumbers">
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                </div>
                                <div id="customContainer" class="hidden">
                                    <div class="row py-2 align-items-center">
                                        <div class="col-4"><strong>Custom List:</strong></div>
                                        <div class="col-8">
                                            <select name="customNumbers" class="form-control" id="customNumbers">
                                                <option value="">--- Please Select ---</option>
                                                <?php
                                                    $lists = $scdb->get_results("SELECT * FROM sms_campaign_lists WHERE active = 1 ORDER BY title ASC;");
                                                    foreach ($lists as $list)
                                                    {
                                                ?>
                                                        <option value="<?php echo $list->ID; ?>"><?php echo $list->title; ?></option>
                                                <?php
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <hr class="my-0">
                                </div>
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
                                            <input type="datetime-local" name="schedule" class="form-control" value="<?php echo date("Y-m-d H:i", time()); ?>">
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

                                <?php
                                    if ($user->tel == "") 
                                    {
                                ?>
                                        <p class="mx-0 mt-4 mb-2 col-3">Your account does not have a dedicated clickSend number. Any messages being sent using "My Number" will be sent from your organisation's shared ClickSend Number.</p>
                                <?php
                                    }
                                ?>

                                <script>
                                    $("#sendFrom").change(function () 
                                    {
                                        $("#ownerText").addClass("hidden");
                                        if ($(this).val() == "owner") 
                                        {
                                            $("#ownerText").removeClass("hidden");
                                        }
                                    });

                                    $("#sendWhen").change(function () 
                                    {
                                        $("#scheduleContainer").addClass("hidden");
                                        if ($("#sendWhen").find(":selected").val() == "schedule") 
                                        {
                                            $("#scheduleContainer").removeClass("hidden");
                                        }
                                    });

                                    $("#sendToType").change(function () 
                                    {
                                        if ($(this).val() == "manual") 
                                        {
                                            $("#manualContainer").removeClass("hidden");
                                            $("#csvContainer").addClass("hidden");
                                            $("#customContainer").addClass("hidden");
                                        }
                                        else if ($(this).val() == "csv") 
                                        {
                                            $("#manualContainer").addClass("hidden");
                                            $("#csvContainer").removeClass("hidden");
                                            $("#customContainer").addClass("hidden");
                                        }
                                        else
                                        {
                                            $("#manualContainer").addClass("hidden");
                                            $("#csvContainer").addClass("hidden");
                                            $("#customContainer").removeClass("hidden");
                                        }
                                    });

                                    $("#content").change(function () 
                                    {
                                        if ($(this).val() == "custom") 
                                        {
                                            $("#templateContainer").addClass("hidden");
                                        }
                                        else
                                        {
                                            $("#templateContainer").removeClass("hidden");
                                        }
                                    });

                                    $(document).on("input", "#messageInput", function () 
                                    {
                                        $("#characterCount").text($(this).val().length);
                                        let messageCount = Math.ceil($(this).val().length / 160);
                                        $("#messageCount").text(messageCount);
                                    });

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
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>

    <script>
        $(function () 
        {
            $('.dropify').dropify();
        });
    </script>
</body>

</html>