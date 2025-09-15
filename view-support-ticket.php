<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
include 'load.php'; 

$tid = isset($_GET['id']) ? $_GET['id'] : 0;
$clientID = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clientID';");

$ticket = $demodb->get_row("SELECT * FROM magn8_tickets WHERE ID = '" . $tid . "';");

if (($clientID != $ticket->clientID || $ticket->public != 1) && $tid != 0)
{
    header("Location: support.php");
    exit;
}

function simpleTime ($unix)
{
    $today = strtotime("midnight");
    $week = strtotime('midnight -6 days');
    $month = strtotime('first day of this month midnight');
    $year = strtotime('first day of January this year midnight');

    if ($unix >= $today)
    {
        return "Today at " . date("H:i", $unix);
    }
    else if ($unix >= $week)
    {
        return date("l \a\\t H:i", $unix);
    }
    else if ($unix >= $month)
    {
        return date("l jS \a\\t H:i", $unix);
    }
    else if ($unix >= $year)
    {
        return date("jS M \a\\t H:i", $unix);
    }
    else
    {
        return date("jS M Y \a\\t H:i", $unix);
    }
}

function simpleCode ($length)
{
    $characters = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
    $charactersLength = strlen($characters);
    $randomString = "";

    for ($i = 0; $i < $length; $i++) 
    {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }

    return $randomString;
}

function uploadToHub ($file, $fileName, $messageID)
{
    global $demodb;

    $expectedToken = "staticToken";
    $folders = "/ticket_attachments/";

    $filePath = simpleCode(10) . "_" . str_replace(" ", "_", $file['name']);

    $postFields = 
    [
        'file' => new CURLFile($file['tmp_name'], $file['type'], $filePath),
        'folders' => $folders
    ];

    $ch = curl_init('https://newm8test.co.uk/hub/files/upload');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, 
    [
        'X-Api-Key: ' . $expectedToken
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) 
    {
        echo "cURL error: " . curl_error($ch);
    } 
    else if ($httpCode == 200) 
    {
        $inserted = $demodb->insert("magn8_ticket_message_attachments", 
        [
            "messageID" => $messageID,
            "docName" => $fileName,
            "docPath" => $filePath
        ]);
    } 
    else 
    {
        echo "Error uploading document.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['title']) 
{
    $title = isset($_POST['title']) ? addslashes($_POST['title']) : "";
    $type = isset($_POST['type']) ? addslashes($_POST['type']) : "";
    $priority = isset($_POST['priority']) ? addslashes($_POST['priority']) : "";

    if ($type == 1) //Issue
    {
        $ticketLocation = isset($_POST['ticketLocation']) ? $_POST['ticketLocation'] : "Not Provided";
        $ticketActions = isset($_POST['ticketActions']) ? $_POST['ticketActions'] : "Not Provided";
        $ticketOtherInfo = isset($_POST['ticketIssueOtherInfo']) ? $_POST['ticketIssueOtherInfo'] : "Not Provided";

        $content = <<<HTML
            <strong>Location: </strong>
            <br>
            {$ticketLocation}
            <br>
            <br>
            <strong>Steps to recreate: </strong>
            <br>
            {$ticketActions}
            <br>
            <br>
            <strong>Additional Information: </strong>
            <br>
            {$ticketOtherInfo}
        HTML;
    }
    else if ($type == 2)
    {
        $ticketLocation = isset($_POST['ticketChangeLocation']) ? $_POST['ticketChangeLocation'] : "Not Provided";
        $ticketChangeNow = isset($_POST['ticketChangeNow']) ? $_POST['ticketChangeNow'] : "Not Provided";
        $ticketChangeLater = isset($_POST['ticketChangeLater']) ? $_POST['ticketChangeLater'] : "Not Provided";
        $ticketOtherInfo = isset($_POST['ticketChangeOtherInfo']) ? $_POST['ticketChangeOtherInfo'] : "Not Provided";

        $content = <<<HTML
            <strong>Location: </strong>
            <br>
            {$ticketLocation}
            <br>
            <br>
            <strong>Current Behaviour: </strong>
            <br>
            {$ticketChangeNow}
            <br>
            <br>
            <strong>Desired Behaviour: </strong>
            <br>
            {$ticketChangeLater}
            <br>
            <br>
            <strong>Additional Information: </strong>
            <br>
            {$ticketOtherInfo}
        HTML;
    }
    else if ($type == 3)
    {
        $ticketFeatureSummary = isset($_POST['ticketFeatureSummary']) ? $_POST['ticketFeatureSummary'] : "Not Provided";

        $content = <<<HTML
            <strong>Summary of new feature: </strong>
            <br>
            {$ticketFeatureSummary}
        HTML;
    }

    $inserted = $demodb->insert("magn8_tickets", 
    [
        "title" => $title,
        "statusID" => 1,
        "priorityID" => $priority,
        "typeID" => $type,
        "clientID" => $clientID,
        "public" => 1,
        "requestedClient" => $clientID,
        "requestedBy" => $auid,
        "requestedAt" => time(),
        "lastUpdate" => time()
    ]);

    $tid = $demodb->getInsert_Id();
    
    $inserted = $demodb->insert("magn8_ticket_messages", 
    [
        "ticketID" => $tid,
        "public" => 1,
        "content" => addslashes($content),
        "clientID" => $clientID,
        "submittedBy" => $auid,
        "submittedAt" => time()
    ]);
    
    $messageID = $demodb->getInsert_Id();

    if (isset($_FILES['attachment']))
    {
        $attachmentTitle = isset($_POST['attachmentTitle']) ? addslashes($_POST['attachmentTitle']) : "Attachment";
        uploadToHub($_FILES['attachment'], $attachmentTitle, $messageID);
    }
}

$ticket = $demodb->get_row("SELECT * FROM magn8_tickets WHERE ID = '" . $tid . "';");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['ticketNewMessage']) 
{
    $attachmentNames = $_POST['attachment_names'] ?? [];
    $attachments = $_FILES['attachments'] ?? [];

    $inserted = $demodb->insert('magn8_ticket_messages',
    [
        'ticketID' => $ticket->ID,
        'public' => 1,
        'clientID' => $clientID,
        'submittedBy' => $auid,
        'content' => $_POST['ticketNewMessage'],
        'submittedAt' => time(),
        'active' => 1
    ]);

    $messageID = $demodb->getInsert_Id();
    
    $inserted = $demodb->insert('magn8_ticket_history', 
    [
        'ticketID' => $ticket->ID,
        'text' => $getuser->firstName . " " . $getuser->lastName . " sent a message.",
        'createdAt' => time(),
        'createdBy' => $auid,
        'internal' => 1
    ]);

    $updated = $demodb->query("UPDATE magn8_tickets SET lastUpdate = '" . time() . "' WHERE ID = '" . $ticket->ID . "';");

    if (!empty($attachments['name'])) 
    {
        foreach ($attachments['name'] as $key => $name) 
        {
            $attachment =
            [
                "name" => $name,
                "tmp_name" => $attachments['tmp_name'][$key],
                "type" => $attachments['type'][$key]
            ];

            uploadToHub($attachment, $attachmentNames[$key], $messageID);
        }
    }
}

$ticket = $demodb->get_row("SELECT * FROM magn8_tickets WHERE ID = '" . $tid . "';");

$pageTitle = $tid != 0 ? stripslashes($ticket->title) : "Create Ticket";

get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Support Ticket</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $pageTitle);
                    close_breadcrumbs();
                ?>
				
                <?php
                    if (!$tid)
                    {
                ?>
                        <form method="post" class="form-container" id="ticketForm" enctype="multipart/form-data">
                <?php
                    }
                ?>
                <div class="row">
                    <div class="col-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="section_title">
                                    <?php
                                        if ($tid != 0)
                                        {
                                    ?>
                                            <span class="textBlock mr-2">#<?= $ticket->ID; ?></span><?= $ticket->title; ?>
                                    <?php
                                        }
                                        else
                                        {
                                    ?>
                                            New Ticket
                                    <?php
                                        }
                                    ?>
                                </h4>
                                <?php
                                    if ($tid != 0)
                                    {
                                        $messages = $demodb->get_results("SELECT * FROM magn8_ticket_messages WHERE ticketID = '" . $tid . "' AND public = 1;");

                                        foreach ($messages as $message)
                                        {
                                            $attachments = $demodb->get_results("SELECT * FROM magn8_ticket_message_attachments WHERE messageID = '" . $message->ID . "';");
                                            if ($message->clientID == 0)
                                            {
                                                $username = $hubDB->get_var("SELECT username FROM accounts WHERE ID = '" . $message->submittedBy . "';");
                                            }
                                            else
                                            {
                                                $username = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS fullName FROM admin_users WHERE userID = '" . $message->submittedBy . "';");
                                            }
                                ?>
                                            <div class="ticketMessage d-flex">
                                                <div class="ticketMessageUser">
                                                    <div class="ticketMessagePFP d-flex justify-content-center align-items-center"><i class="fas fa-lg fa-user"></i></div>
                                                </div>
                                                <div class="ticketMessageContent pl-2">
                                                    <div class="ticketMessageInfo d-flex justify-content-between align-items-center">
                                                        <div class="d-flex align-items-center">
                                                            <h3 class="mb-0"><?= $username; ?></h3>
                                                            <div class="ticketMessageTime ml-2"><?= simpleTime($message->submittedAt); ?></div>
                                                        </div>
                                                        <?php
                                                            if ($message->public == 0)
                                                            {
                                                        ?>
                                                                <div class="ticketMessageInternalFlag">This message is internal only.</div>
                                                        <?php
                                                            }
                                                        ?>
                                                    </div>
                                                    <div class="ticketMessageBody <?= $message->public == 0 ? "private" : ""; ?> p-2 mt-1"><?= stripslashes($message->content); ?></div>
                                                    <?php
                                                        if (is_array($attachments))
                                                        {
                                                    ?>
                                                            <div class="ticketMessageAttachments d-flex gap-2 mt-2">
                                                                <?php
                                                                    foreach ($attachments as $key => $attachment) 
                                                                    {
                                                                ?>
                                                                        <a href="#" class="ticketMessageAttachment" data-path="/ticket_attachments/<?= $attachment->docPath; ?>"><i class="fas fa-lg fa-eye mr-2"></i><?= $attachment->docName; ?></a>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </div>
                                                    <?php
                                                        }
                                                    ?>
                                                </div>
                                            </div>
                                            <hr style="margin-left: calc(40px + 0.5rem);">
                                <?php
                                        }
                                ?>
                                        <button type="button" class="btn btn-md btn-success" id="addNewMessage" <?= is_array($messages) ? "style='margin-left: calc(40px + 0.5rem);'" : ""; ?>>Add Message</button>
                                        <form method="POST" id="newMessageContainer" class="hidden" enctype="multipart/form-data">
                                            <div class="ticketMessage d-flex">
                                                <div class="ticketMessageUser">
                                                    <div class="ticketMessagePFP d-flex justify-content-center align-items-center"><i class="fas fa-lg fa-user"></i></div>
                                                </div>
                                                <div class="ticketMessageContent pl-2">
                                                    <div class="ticketMessageInfo d-flex align-items-center">
                                                        <div class="d-flex align-items-center">
                                                            <h3 class="mb-0">Me</h3>
                                                            <div class="ticketMessageTime ml-2">New Message</div>
                                                        </div>
                                                    </div>
                                                    <div class="ticketMessageBody ticketNewMessage p-2 mt-1" id="ticketNewMessage" placeholder="New Message..." contenteditable="true" oninput="this.innerHTML.trim() === '<br>' ? this.innerHTML='' : null"></div>
                                                    <input class="hidden" id="ticketNewMessageValue" name="ticketNewMessage">
                                                    <div class="d-flex justify-content-between gap-2 mt-2">
                                                        <div id="attachmentTags" class="d-flex flex-wrap gap-1">
                                                            <button type="button" class="btn btn-info" id="addNewAttachment">Add Attachment</button>
                                                        </div>
                                                        <div class="d-flex justify-content-end">
                                                            <button type="button" class="btn btn-danger mr-2" id="cancelNewMessage">Cancel</button>
                                                            <button type="button" class="btn btn-success" id="sendNewMessage">Send Message</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                <?php
                                    }
                                    else
                                    {
                                ?>
                                        <div>
                                            <hr class="mt-2 mb-0">
                                            <div class="row py-2">
                                                <div class="col-6 d-flex align-items-center"><strong>Title:</strong></div>
                                                <div class="col-6">
                                                    <input type="text" class="form-control" name="title" placeholder="Ticket Title..." required>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-6 d-flex align-items-center"><strong>Type:</strong></div>
                                                <div class="col-6">
                                                    <select name="type" id="ticketType" class="form-control" required>
                                                        <option value="">--- Please Select ---</option>
                                                        <?php
                                                            $types = $demodb->get_results("SELECT * FROM magn8_ticket_types ORDER BY name ASC;");
                                                            foreach ($types as $type)
                                                            {
                                                        ?>
                                                                <option value="<?= $type->ID; ?>"><?= $type->name; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-6 d-flex align-items-center"><strong>Priority:</strong></div>
                                                <div class="col-6">
                                                    <select name="priority" class="form-control" required>
                                                        <option value="">--- Please Select ---</option>
                                                        <?php
                                                            $priorities = $demodb->get_results("SELECT * FROM magn8_ticket_priorities ORDER BY name ASC;");
                                                            foreach ($priorities as $priority)
                                                            {
                                                        ?>
                                                                <option value="<?= $priority->ID; ?>"><?= $priority->name; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div id="issueInputs" class="hidden">
                                                <div class="row py-2">
                                                    <div class="col-6 d-flex align-items-center"><strong>Where on the system did you encounter this issue?</strong></div>
                                                    <div class="col-6">
                                                        <div class="ticketMessageBody ticketNewMessage p-2 mt-1" style="min-height: 80px;" id="ticketLocation" placeholder="Please give as much information as you can..." contenteditable="true" oninput="this.innerHTML.trim() === '<br>' ? this.innerHTML='' : null"></div>
                                                        <input class="hidden" id="ticketLocationValue" name="ticketLocation">
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                                <div class="row py-2">
                                                    <div class="col-6 d-flex align-items-center"><strong>What were you doing immediately before the issue?</strong></div>
                                                    <div class="col-6">
                                                        <div class="ticketMessageBody ticketNewMessage p-2 mt-1" style="min-height: 80px;" id="ticketActions" placeholder="Please give as much information as you can..." contenteditable="true" oninput="this.innerHTML.trim() === '<br>' ? this.innerHTML='' : null"></div>
                                                        <input class="hidden" id="ticketActionsValue" name="ticketActions">
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                                <div class="row py-2">
                                                    <div class="col-6 d-flex align-items-center"><strong>Any other information:</strong></div>
                                                    <div class="col-6">
                                                        <div class="ticketMessageBody ticketNewMessage p-2 mt-1" style="min-height: 80px;" id="ticketIssueOtherInfo" placeholder="Please give as much information as you can..." contenteditable="true" oninput="this.innerHTML.trim() === '<br>' ? this.innerHTML='' : null"></div>
                                                        <input class="hidden" id="ticketIssueOtherInfoValue" name="ticketIssueOtherInfo">
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                            </div>
                                            <div id="changeInputs" class="hidden">
                                                <div class="row py-2">
                                                    <div class="col-6 d-flex align-items-center"><strong>Where on the system would you like to make a change?</strong></div>
                                                    <div class="col-6">
                                                        <div class="ticketMessageBody ticketNewMessage p-2 mt-1" style="min-height: 80px;" id="ticketChangeLocation" placeholder="Please give as much information as you can..." contenteditable="true" oninput="this.innerHTML.trim() === '<br>' ? this.innerHTML='' : null"></div>
                                                        <input class="hidden" id="ticketChangeLocationValue" name="ticketChangeLocation">
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                                <div class="row py-2">
                                                    <div class="col-6 d-flex align-items-center"><strong>Please describe how things are now:</strong></div>
                                                    <div class="col-6">
                                                        <div class="ticketMessageBody ticketNewMessage p-2 mt-1" style="min-height: 80px;" id="ticketChangeNow" placeholder="Please give as much information as you can..." contenteditable="true" oninput="this.innerHTML.trim() === '<br>' ? this.innerHTML='' : null"></div>
                                                        <input class="hidden" id="ticketChangeNowValue" name="ticketChangeNow">
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                                <div class="row py-2">
                                                    <div class="col-6 d-flex align-items-center"><strong>Please describe how you want things to be:</strong></div>
                                                    <div class="col-6">
                                                        <div class="ticketMessageBody ticketNewMessage p-2 mt-1" style="min-height: 80px;" id="ticketChangeLater" placeholder="Please give as much information as you can..." contenteditable="true" oninput="this.innerHTML.trim() === '<br>' ? this.innerHTML='' : null"></div>
                                                        <input class="hidden" id="ticketChangeLaterValue" name="ticketChangeLater">
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                                <div class="row py-2">
                                                    <div class="col-6 d-flex align-items-center"><strong>Any other information:</strong></div>
                                                    <div class="col-6">
                                                        <div class="ticketMessageBody ticketNewMessage p-2 mt-1" style="min-height: 80px;" id="ticketChangeOtherInfo" placeholder="Please give as much information as you can..." contenteditable="true" oninput="this.innerHTML.trim() === '<br>' ? this.innerHTML='' : null"></div>
                                                        <input class="hidden" id="ticketChangeOtherInfoValue" name="ticketChangeOtherInfo">
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                            </div>
                                            <div id="featureInputs" class="hidden">
                                                <div class="row py-2">
                                                    <div class="col-6 d-flex align-items-center"><strong>Summary of this new feature? We may organise a call to discuss further.</strong></div>
                                                    <div class="col-6">
                                                        <div class="ticketMessageBody ticketNewMessage p-2 mt-1" style="min-height: 80px;" id="ticketFeatureSummary" placeholder="Please give as much information as you can..." contenteditable="true" oninput="this.innerHTML.trim() === '<br>' ? this.innerHTML='' : null"></div>
                                                        <input class="hidden" id="ticketFeatureSummaryValue" name="ticketFeatureSummary">
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                            </div>
                                            <div class="row py-2">
                                                <div class="col-6 d-flex align-items-center"><strong>Attachments:</strong></div>
                                                <div class="col-6">
                                                    <input type="file" name="attachment" class="dropify">
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-6 d-flex align-items-center"><strong>Attachment Title:</strong></div>
                                                <div class="col-6">
                                                    <input type="text" class="form-control" name="attachmentTitle" placeholder="Attachment Title...">
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                            <div class="row py-2">
                                                <div class="col-6 d-flex align-items-center"><strong>Submit Ticket:</strong></div>
                                                <div class="col-6">
                                                    <button type="button" class="btn btn-block btn-success" id="submitTicket" name="submitTicket" value="submitTicket">Submit Ticket</button>
                                                </div>
                                            </div>
                                            <hr class="my-0">
                                        </div>
                                <?php
                                    }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <?php
                            if ($tid != 0)
                            {
                        ?>
                                <div class="card">
                                    <div class="card-body">
                                        <h3 class="section_title">Ticket Details</h3>
                                        <hr class="mt-2 mb-0">
                                        <div class="d-flex justify-content-between align-items-center py-2">
                                            <div class="col-4 d-flex align-items-center">
                                                <strong>Title</strong>
                                            </div>
                                            <div class="col-8 text-right">
                                                <?= addslashes($ticket->title); ?>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="d-flex justify-content-between align-items-center py-2">
                                            <div class="col-4 d-flex align-items-center">
                                                <strong>Type</strong>
                                            </div>
                                            <div class="col-8 text-right">
                                                <?php
                                                    $type = $demodb->get_var("SELECT name FROM magn8_ticket_types WHERE ID = '" . $ticket->typeID . "';");
                                                    echo $type ?? "None";
                                                ?>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="d-flex justify-content-between align-items-center py-2">
                                            <div class="col-4">
                                                <strong>Priority</strong>
                                            </div>
                                            <div class="col-8 text-right">
                                                <?php
                                                    $priority = $demodb->get_var("SELECT name FROM magn8_ticket_priorities WHERE ID = '" . $ticket->priorityID . "';");
                                                    echo $priority ?? "None";
                                                ?>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="d-flex justify-content-between align-items-center py-2">
                                            <div class="col-4 d-flex align-items-center">
                                                <strong>Status</strong>
                                            </div>
                                            <div class="col-8 text-right">
                                                <?php
                                                    $status = $demodb->get_var("SELECT name FROM magn8_ticket_statuses WHERE ID = '" . $ticket->statusID . "';");
                                                    echo $status ?? "None";
                                                ?>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="d-flex justify-content-between align-items-center py-2">
                                            <div class="col-4 d-flex align-items-center">
                                                <strong>Submitted By</strong>
                                            </div>
                                            <div class="col-8 text-right">
                                                <?php
                                                    if ($ticket->requestedClient == 0)
                                                    {
                                                        $username = $hubDB->get_var("SELECT username FROM accounts WHERE ID = '" . $ticket->requestedBy . "';");
                                                    }
                                                    else
                                                    {
                                                        $username = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) AS fullName FROM admin_users WHERE userID = '" . $ticket->requestedBy . "';");
                                                    }
                                                    echo $username;
                                                ?>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="d-flex justify-content-between align-items-center py-2">
                                            <div class="col-4 d-flex align-items-center">
                                                <strong>Submitted At</strong>
                                            </div>
                                            <div class="col-8 text-right">
                                                <?= date("jS M Y \a\\t H:i", $ticket->requestedAt); ?>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="d-flex justify-content-between align-items-center py-2">
                                            <div class="col-4 d-flex align-items-center">
                                                <strong>Last Update</strong>
                                            </div>
                                            <div class="col-8 text-right">
                                                <?= date("jS M Y \a\\t H:i", $ticket->lastUpdate); ?>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="d-flex justify-content-between align-items-center py-2">
                                            <div class="col-4 d-flex align-items-center">
                                                <strong>ETA</strong>
                                            </div>
                                            <div class="col-8 text-right">
                                                <?= $ticket->deadline != 0 ? date("jS M Y \a\\t H:i", $ticket->deadline) : "No ETA"; ?>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                    </div>
                                </div>
                        <?php
                            }
                            else
                            {
                        ?>
                                <div class="card">
                                    <div class="card-body">
                                        <h3 class="section_title">Information</h3>
                                        <hr class="mt-2 mb-0">
                                        <p class="my-2">Please fill out this form with as much detail as you possibly can. The more we know, the faster we can begin working on your ticket.</p>
                                        <hr class="my-0">
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <h3 class="section_title">Priorities</h3>
                                        <hr class="mt-2 mb-0">
                                        <p class="my-2">When selecting a priority level for the ticket, please use the guide below to best indicate the urgency of your request.</p>
                                        <hr class="my-0">
                                        <div class="d-flex justify-content-between align-items-center py-2">
                                            <div class="col-4 d-flex align-items-center">
                                                <strong class="textBlock">P0</strong>
                                            </div>
                                            <div class="col-8 text-right">
                                                Your system is down or inaccessible.
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="d-flex justify-content-between align-items-center py-2">
                                            <div class="col-4 d-flex align-items-center">
                                                <strong class="textBlock">P1</strong>
                                            </div>
                                            <div class="col-8 text-right">
                                                You have an urgent issue that is blocking your ability to carry out your work.
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="d-flex justify-content-between align-items-center py-2">
                                            <div class="col-4 d-flex align-items-center">
                                                <strong class="textBlock">P2</strong>
                                            </div>
                                            <div class="col-8 text-right">
                                                You have an issue or request that affects the way you carry out your work.
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="d-flex justify-content-between align-items-center py-2">
                                            <div class="col-4 d-flex align-items-center">
                                                <strong class="textBlock">P3</strong>
                                            </div>
                                            <div class="col-8 text-right">
                                                You have an issue or request that would aid or improve your system.
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="d-flex justify-content-between align-items-center py-2">
                                            <div class="col-4 d-flex align-items-center">
                                                <strong class="textBlock">P4</strong>
                                            </div>
                                            <div class="col-8 text-right">
                                                You have a Long-term project or non-essential request.
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                    </div>
                                </div>
                        <?php
                            }
                        ?>
                    </div>
                </div>
                <?php
                    if (!$tid)
                    {
                ?>
                        </form>
                <?php
                    }
                ?>
            </div>
        </div>

        <script>
            $(document).on("change", "#ticketType", function ()
            {
                $("#issueInputs").addClass("hidden");
                $("#changeInputs").addClass("hidden");
                $("#featureInputs").addClass("hidden");

                if ($(this).val() == 1) $("#issueInputs").removeClass("hidden");
                if ($(this).val() == 2) $("#changeInputs").removeClass("hidden");
                if ($(this).val() == 3) $("#featureInputs").removeClass("hidden");
            });
            
            $("#submitTicket").click(function ()
            {
                $("#ticketLocationValue").val($("#ticketLocation").html());
                $("#ticketActionsValue").val($("#ticketActions").html());
                $("#ticketIssueOtherInfoValue").val($("#ticketIssueOtherInfo").html());
                $("#ticketChangeLocationValue").val($("#ticketChangeLocation").html());
                $("#ticketChangeNowValue").val($("#ticketChangeNow").html());
                $("#ticketChangeLaterValue").val($("#ticketChangeLater").html());
                $("#ticketChangeOtherInfoValue").val($("#ticketChangeOtherInfo").html());
                $("#ticketFeatureSummaryValue").val($("#ticketFeatureSummary").html());

                $("#ticketForm").submit();
            });

            $(document).on("click", "#addNewMessage", function ()
            {
                $(this).addClass("hidden");
                $("#newMessageContainer").removeClass("hidden");
                $("#ticketNewMessage").focus();
            });

            $(document).on("click", "#cancelNewMessage", function ()
            {
                $("#addNewMessage").toggleClass("hidden");
                $("#newMessageContainer").toggleClass("hidden");
            });

            $("#sendNewMessage").click(function ()
            {
                $("#ticketNewMessageValue").val($("#ticketNewMessage").html());
                $("#newMessageContainer").submit();
            });

            $(document).on("click", ".ticketMessageAttachment", function (e)
            {
                e.preventDefault();
                let filepath = $(this).data("path");

                const url = `https://newm8test.co.uk/hub/files/view?file=${encodeURIComponent(filepath)}`;
                const checkUrl = `${url}&mode=check`;

                fetch(checkUrl).then(response => response.json()).then(data =>
                {
                    if (data.disposition == "inline")
                    {
                        Swal.fire(
                        {
                            title: 'View Attachment',
                            html: `
                                <iframe src="${url}" style="width:100%; height:75vh; border:none;"></iframe>
                            `,
                            width: '90%',
                            showCloseButton: true,
                            showConfirmButton: false,
                            focusConfirm: false,
                            customClass: 
                            {
                                popup: 'swal2-custom-iframe'
                            }
                        });
                    }
                    else
                    {
                        Swal.fire(
                        {
                            title: 'Download Attachment',
                            html: `
                                <p>The attachment should download shortly.<br>You may close this pop-up.</p>
                            `,
                            width: '40%',
                            showCloseButton: true,
                            showConfirmButton: false,
                            focusConfirm: false
                        });

                        window.open(url, '_blank');
                    }
                }).catch(error =>
                {
                    Swal.fire(
                    {
                        icon: 'error',
                        title: 'Error Viewing Attachment',
                        text: 'Unable to load the attachment. Please try again later.',
                        showCloseButton: true
                    });
                    console.error('Attachment check failed:', error);
                });
            });
            
            let fileCounter = 0;

            $(document).on("click", "#addNewAttachment", function () 
            {
                Swal.fire(
                {
                    title: 'Add Attachment',
                    html: `
                        <input type="file" id="swal-file" class="dropify" style="width: auto">
                        <input type="text" id="swal-filename" class="swal2-input" placeholder="Display Name (Optional)">
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Add',
                    preConfirm: () => 
                    {
                        const fileInput = document.getElementById('swal-file');
                        const filenameInput = document.getElementById('swal-filename');
                        const file = fileInput.files[0];
                        const name = filenameInput.value.trim();

                        if (!file) 
                        {
                            Swal.showValidationMessage('Please select a file.');
                            return false;
                        }

                        return { fileInput, file, name: name || file.name };
                    }
                }).then((result) => 
                {
                    if (result.isConfirmed && result.value) 
                    {
                        const { fileInput, file, name } = result.value;

                        const uniqueID = `attachment_${fileCounter++}`;
                        const form = document.getElementById("newMessageContainer");

                        const filenameInput = document.createElement("input");
                        filenameInput.type = "hidden";
                        filenameInput.name = `attachment_names[]`;
                        filenameInput.value = name;
                        filenameInput.setAttribute("data-id", uniqueID);
                        form.appendChild(filenameInput);

                        const newFileInput = document.createElement("input");
                        newFileInput.type = "file";
                        newFileInput.name = `attachments[]`;
                        newFileInput.files = fileInput.files;
                        newFileInput.classList.add("d-none");
                        newFileInput.setAttribute("data-id", uniqueID);
                        form.appendChild(newFileInput);

                        $('#attachmentTags').prepend(`
                            <div class="attachmentTag mr-2">
                                ${name}
                                <div type="button" class="attachmentTagDelete remove-attachment" data-id="${uniqueID}"><i class="fas fa-times"></i></div>
                            </div>
                        `);
                    }
                });

                $('.dropify').dropify();
            });

            $(document).on("click", ".remove-attachment", function () 
            {
                let id = $(this).attr("data-id");
                $(this).closest(".attachmentTag").remove();
                $(`#newMessageContainer [data-id="${id}"]`).remove();
            });
        </script>

        <style>
            .gap-2
            {
                gap: 0.5rem;
            }

            .attachmentTag
            {
                height: 100%;
                padding: 0px 0px 0px 10px;

                background-color: #44A5BF33;
                border-radius: 10px;

                display: flex;
                align-items: center;

                overflow: hidden;
            }

            .attachmentTagDelete
            {
                width: 30px;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-left: 10px;

                transition-duration: 0.2s;
            }

            .attachmentTagDelete:hover
            {
                background-color: #00000022;
                cursor: pointer;
            }

            .textBlock
            {
                padding: 0px 10px;
                background-color: #44A5BF33;
                border-radius: 5px;
            }

            .ticketMessageUser
            {
                width: 40px;
            }

            .ticketMessagePFP
            {
                width: 40px;
                height: 40px;
                border-radius: 10px;
                background-color: #555555;
                color: #FFFFFF;
            }

            .ticketMessageContent
            {
                width: calc(100% - 40px);
            }

            .ticketMessageTime,
            .ticketMessageInternalFlag
            {
                color: #555555;
                margin-top: 3px;
            }

            .ticketMessageBody
            {
                background-color: #44A5BF33;
                border-radius: 10px;
            }

            .ticketMessageBody.private
            {
                background-color: #FF556F33;
            }

            .ticketMessageBody *
            {
                color: #000000 !important;
            }

            .ticketMessageAttachments:empty
            {
                display: none;
            }

            .ticketMessageAttachment
            {
                padding: 5px 10px;
                background-color: #44A5BF33;
                border-radius: 10px;
            }

            .ticketNewMessage
            {
                transition-duration: 0.2s;
                border-left: 2px solid transparent;

                max-height: 250px;
                overflow-y: auto;
            }

            .ticketNewMessage:focus-visible
            {
                outline: none;
                background-color: #00000033;
                border-left: 2px solid var(--primaryColour);
                border-radius: 0px 5px 5px 0px;
            }
        </style>

        <footer class="footer">
            <?php include("inc/footer-text.php");?>
        </footer>
        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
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
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(function () 
        {
            $('.dropify').dropify();
        });
	</script>
</body>

</html>