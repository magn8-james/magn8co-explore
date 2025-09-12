<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
$image_path = '../../assets/images/' . img_prefix() . '-logo.png';

$hour = date('H');
if ($hour >= '00' && $hour <= '11') 
{
    $salutation = "morning";
} 
elseif ($hour >= '12' && $hour <= '18') 
{
    $salutation = "afternoon";
} 
else 
{
    $salutation = "evening";
}

function logFiles(...$values)
{
    //define the path to the log file in the root directory
    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/topbar.log';

    //open the file for appending. If it doesn't exist, it will be created.
    $fileHandle = fopen($logFile, 'a');

    if ($fileHandle) {
        //loop through each variable and write to the log file
        foreach ($values as $value) {
            //convert the variable to a readable string (for arrays/objects)
            $output = print_r($value, true);
            //write the output to the file, followed by a newline for separation
            fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
        }

        //close the file after writing
        fclose($fileHandle);
    } else {
        //if the file can't be opened, log an error to the default error log
        error_log("Failed to open topbar.log for writing.");
    }
}

global $scdb;
global $smsdb;

$user = $scdb->get_row("SELECT * FROM admin_users WHERE userID = '" . $_SESSION['auid'] . "';");
$user->tel = formatNumber($user->tel);

$dpts = unserialize($user->departments);
if (in_array(27, $dpts))
{
    $DPATypes = "'Owner', 'Onboarding Paperwork', 'Status'"; // Types DPA Team WANT to see
    $notificationCount = $scdb->get_var("SELECT COUNT(ID) FROM notifications WHERE userID = '" . $_SESSION['auid'] . "' AND cleared = 0 AND type IN (" . $DPATypes . ");");
}
else
{
    $notificationCount = $scdb->get_var("SELECT COUNT(ID) FROM notifications WHERE userID = '" . $_SESSION['auid'] . "' AND cleared = 0;");
}

?>
<script>
    function setCSSVariables() {
        //NOTE USE THIS TO SET VARIABLES FOR ALL THEMED ELEMENTS IE BUTTONS, TEXT, SIDEBAR ETC
        var r = document.querySelector(':root');
        r.style.setProperty('--primaryColour', '<?php echo header_colour(); ?>');
        r.style.setProperty('--secondaryColour', '<?php echo secondary_colour(); ?>');
        r.style.setProperty('--topbarColour', '<?php echo topbar_colour(); ?>');
        r.style.setProperty('--textColour', '<?php echo text_colour(); ?>');
        r.style.setProperty('--sectionColour', '<?php echo section_colour(); ?>');
    }
    setCSSVariables();
</script>
<header class="topbar">
    <nav class="navbar top-navbar navbar-expand-md navbar-dark">
        <div class="navbar-header">
            <a class="navbar-brand" href="https://netcom.magn8.co.uk/index.php">
                <img src="<?php echo $image_path ?>" width="95%" alt="homepage" />
            </a>
        </div>
        <div class="navbar-collapse">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <form class="app-search d-none d-md-block d-lg-block" action="https://netcom.magn8.co.uk/search-results.php" method="post">
                        <input type="text" class="form-control topbar-input" name="search" placeholder="Find a Learner">
                    </form>
                </li>
            </ul>
            <div class="top_welcome">
                <strong>Good <?php echo $salutation . " " . $_SESSION['admin_user']; ?></strong>
            </div>

            <?php
                $userDepartments = unserialize($user->departments);
                if (in_array(27, $userDepartments))
                {
            ?>
                    <div class="header-notification viewNotifs">
                        <i class="fas fa-bell"></i>
                        <?php
                            if ($notificationCount > 0)
                            {
                        ?>
                                <div class="header-notification-badge"><?php echo $notificationCount; ?></div>
                        <?php
                            }
                        ?>
                    </div>
            <?php
                }
            ?>

                <div class="profileMenuContainer">
                    <div class="profileMenu">
                        <div class="profileIcon"><i class="far fa-user-circle fa-lg"></i></div>
                        <div class="profileTitle">My Profile</div>
                        <div class="profileCards">
                            <a href="https://netcom.magn8.co.uk/view-conversations.php" class="profileCard">
                                <div class="profileCardIcon"><i class="fas fa-comments fa-lg"></i></div>
                                <div class="profileCardTitle">Conversations</div>
                            </a>
                            <?php
                                if (strpos($_SERVER['PHP_SELF'], "create-signature.php") !== false) 
                                {
                            ?>
                                    <a href="https://netcom.magn8.co.uk/index.php" class="profileCard">
                                        <div class="profileCardIcon"><i class="fas fa-pencil-alt fa-lg"></i></div>
                                        <div class="profileCardTitle">Cancel</div>
                                    </a>
                            <?php
                                }
                                else 
                                {
                            ?>
                                    <a href="https://netcom.magn8.co.uk/create-signature.php" class="profileCard">
                                        <div class="profileCardIcon"><i class="fas fa-pencil-alt fa-lg"></i></div>
                                        <div class="profileCardTitle">Signature</div>
                                    </a>
                            <?php
                                }
                            ?>
                            <a href="https://netcom.magn8.co.uk/reset-user-password.php" class="profileCard">
                                <div class="profileCardIcon"><i class="fas fa-key fa-lg"></i></div>
                                <div class="profileCardTitle">Reset Password</div>
                            </a>
                            <a href="https://netcom.magn8.co.uk/logout.php" class="profileCard">
                                <div class="profileCardIcon"><i class="fas fa-share-square fa-lg"></i></div>
                                <div class="profileCardTitle">Log Out</div>
                            </a>
                        </div>
                    </div>
                </div>
        </div>
    </nav>
</header>

<style>
    .custom-conversation-btn {
        position: relative;
        display: inline-block;
        background-color: #211047;
        color: #ffffff;
        border-radius: 5px;
        font-size: 16px;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }


    .custom-conversation-btn:hover {

        color: #ffffff;
    }


    .custom-badge {
        position: absolute;
        top: -10px;

        background-color: red;
        color: white !important;
        border-radius: 15px;
        padding: 5px 10px;
        font-size: 14px;
        font-weight: bold;
        line-height: 1;
        text-align: center;
        z-index: 50;
    }

    .custom-conversation-btn,
    .custom-badge {
        transition: background-color 0.3s ease, color 0.3s ease;
    }
</style>

<div class="smsMenuContainer">
    <div class="smsOpen"><i class="far fa-comment fa-lg"></i></div>
    <div class="smsMenu">
        <?php 
            $openChats = $scdb->get_var("SELECT smsChats FROM admin_users WHERE userID = '" . $_SESSION['auid'] . "';");
            $openChats = unserialize($openChats);
            $openChats = is_array($openChats) ? $openChats : [];
            $conversations = $scdb->get_results("SELECT ID, 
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
                ORDER BY lastTime DESC
                LIMIT 10
            ;");

            foreach ($conversations as $conversation)
            {
                $classes = "";
                $contact = $scdb->get_row("SELECT * FROM sms_contacts WHERE tel = '" . $conversation->contact . "';");
                $contactName = $contact && $contact->name != "" ? $contact->name : $conversation->contact;

                if (substr($contactName, 0, 1) != "+")
                {
                    $nameArray = explode(" ", $contactName);
                    $initials = count($nameArray) > 1 ? strtoupper(substr($nameArray[0], 0, 1) . substr($nameArray[1], 0, 1)) : strtoupper(substr($nameArray[0], 0, 2));
                }
                else
                {
                    $initials = "44";
                }
        ?>
                <div class="smsContact <?php echo in_array($conversation->ID, $openChats) ? "open" : null; ?> <?php echo $conversation->status == "Received" ? "smsNotification" : null; ?>" data-contact="<?php echo $contactName; ?>" id="<?php echo $conversation->ID; ?>"><?php echo $initials; ?></div>
        <?php
            }
        ?>
    </div>
</div>
<div class="smsContactTip hidden"></div>
<div class="smsArea">
    <?php
        foreach ($openChats as $chat)
        {
            $conversation = $scdb->get_row("SELECT ID, 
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
                WHERE ID = '" . $chat . "'
            ;");

            $contact = $scdb->get_row("SELECT * FROM sms_contacts WHERE tel = '" . $conversation->contact . "';");
            $contactName = $contact && $contact->name != "" ? $contact->name : $conversation->contact;
            $title = str_replace("_", " ", $contactName);

            $disabled = $scdb->get_var("SELECT COUNT(*) FROM sms_blocked_numbers WHERE number = '" . $conversation->contact . "';");
            $disabled = $disabled >= 1 ? "disabled" : "";
    ?>
            <div class="smsMessageBox closed" id="<?php echo $chat; ?>_smsBox">
                <div class="smsBoxHeader">
                    <div class="smsBoxTitle"><?php echo $title; ?></div>
                    <div class="smsBoxControls">
                        <div class="smsBoxMinimise"><i class="fas fa-lg fa-chevron-down"></i></div>
                        <div class="smsBoxMaximise"><i class="fas fa-lg fa-chevron-up"></i></div>
                        <div class="smsBoxClose"><i class="fas fa-lg fa-times"></i></div>
                    </div>
                </div>
                <div class="smsMessages">
                    <?php
                        $messages = $scdb->get_results("SELECT * FROM sms_messages WHERE conversationID = '" . $conversation->ID . "' ORDER BY timeSent DESC;");

                        $messageArray = [];
                        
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
                                $datetimeFormat = "jS M \A\\t H:i";
                            } 
                            else 
                            {
                                $datetimeFormat = "jS M Y \A\\t H:i";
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
                                            <div class='smsMessageTime'><?php echo $datetime; ?></div>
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
                <div class="d-flex smsSubmitContainer">
                    <input type="text" class="smsMessageSubmit" id="<?php echo $chat; ?>_smsMessageSubmit" maxLength="800" <?php echo $disabled; ?> placeholder="<?php echo $disabled == "disabled" ? "This number is blocked." : "Type a message..."; ?>">
                    <div class="smsMessageSubmitButton"><i class="fas fa-paper-plane fa-lg"></i></div>
                </div>
            </div>
    <?php
        }
    ?>
</div>

<script>
    $(".smsArea").on('mouseenter', '.smsMessage', function() 
    {
        let nearestTime = $(this).closest(".smsMessageRow").find(".smsMessageTime").first();

        if (nearestTime.length == 0) 
        {
            nearestTime = $(this).closest(".smsMessageRow").nextAll(".smsMessageRow").find(".smsMessageTime").first();
        }

        $(nearestTime).css("color", "black");
    });

    $(".smsArea").on('mouseleave', '.smsMessage', function() 
    {
        let nearestTime = $(this).closest(".smsMessageRow").find(".smsMessageTime").first();
        console.log(nearestTime);

        if (nearestTime.length == 0) 
        {
            nearestTime = $(this).closest(".smsMessageRow").nextAll(".smsMessageRow").find(".smsMessageTime").first();
        }

        $(nearestTime).css("color", "white");
    });

    $(".smsArea").on("click", ".smsBoxMinimise", function ()
    {
        $(this).parent().parent().parent().addClass("closed");
    });

    $(".smsArea").on("click", ".smsBoxMaximise", function ()
    {
        $(this).parent().parent().parent().removeClass("closed");
    });

    $(".smsArea").on("click", ".smsBoxClose", function ()
    {
        let id = $(this).parent().parent().parent().attr("id");
        let conversationID = id.split("_")[0];
        $("#" + conversationID).removeClass("open");
        
        $(this).parent().parent().parent().remove();

        $.ajax(
        {
            type: 'POST',
            url: 'https://netcom.magn8.co.uk/close-sms-box.php',
            data: 
            {
                conversationID: conversationID
            },
            success: function(response) 
            {
                response = JSON.parse(response);
                console.log(response);
            }
        });
    });

    $(".smsMenuContainer").on("click", ".smsOpen", function ()
    {
        $(this).parent().toggleClass("open");
    });

    $(".smsMenu").on('mouseenter', '.smsContact', function() 
    {
        let position = $(this).offset();
        let name = $(this).attr("data-contact");

        $(".smsContactTip").removeClass("hidden");
        $(".smsContactTip").text(name);

        $(".smsContactTip").css(
        {
            top: (position.top)
        });
    });

    $(".smsMenu").on('mouseleave', '.smsContact', function() 
    {
        $(".smsContactTip").addClass("hidden");
    });

    $(document).on("click", ".smsMessageSubmitButton", function () 
    {
        let button = $(this);
        let content = $(button).parent().find(".smsMessageSubmit").val();
        let conversationID = $(this).parent().find(".smsMessageSubmit").attr("id").split("_")[0];

        if (content != "")
        {
            $.ajax(
            {
                type: 'POST',
                url: 'https://netcom.magn8.co.uk/send-learner-sms.php',
                data: 
                {
                    content: content,
                    sender: "<?php echo $user->tel; ?>",
                    conversationID: conversationID
                },
                success: function(response) 
                {
                    $(button).parent().find(".smsMessageSubmit").val("");
                    $(button).parent().find(".smsMessageSubmit").attr("placeholder", "Message Sent. It may take up to a minute to appear.");
                }
            });
        }
    });

    $(".smsMenu").on('click', '.smsContact', function() 
    {
        let id = $(this).attr("id");
        let contact = $(this);

        if (!$(this).hasClass("open"))
        {
            $.ajax(
            {
                type: 'POST',
                url: 'https://netcom.magn8.co.uk/get-sms-box.php',
                data: 
                {
                    conversationID: id
                },
                success: function(response) 
                {
                    response = JSON.parse(response);
                    let title = response.title.replaceAll("_", " ");
                    console.log(response.disabled);

                    $(contact).addClass("open");
                    $(contact).removeClass("smsNotification");

                    let placeholder = response.disabled == "disabled" ? "This number is blocked." : "Type a message...";

                    $(".smsArea").append(`
                        <div class="smsMessageBox" id="${id}_smsBox">
                            <div class="smsBoxHeader">
                                <div class="smsBoxTitle">${title}</div>
                                <div class="smsBoxControls">
                                    <div class="smsBoxMinimise"><i class="fas fa-lg fa-chevron-down"></i></div>
                                    <div class="smsBoxMaximise"><i class="fas fa-lg fa-chevron-up"></i></div>
                                    <div class="smsBoxClose"><i class="fas fa-lg fa-times"></i></div>
                                </div>
                            </div>
                            <div class="smsMessages">

                            </div>
                            <div class="d-flex smsSubmitContainer">
                                <input type="text" class="smsMessageSubmit" id="${id}_smsMessageSubmit" ${response.disabled} maxlength="800" placeholder="${placeholder}">
                                <div class="smsMessageSubmitButton"><i class="fas fa-paper-plane fa-lg"></i></div>
                            </div>
                        </div>
                    `);

                    response.messages.forEach((message) =>
                    {
                        console.log(message);
                        if (message.split)
                        {
                            console.log("#" + id + "_smsBox .smsMessages");
                            $("#" + id + "_smsBox .smsMessages").append(`
                                <div class="smsMessageRow ${message.outbound}">
                                    <div class="smsMessageContainer">
                                        <div class='smsMessageTime'>${message.timeSent}</div>
                                        <div class="smsMessage" style="${message.radius}">${message.content}</div>
                                    </div>
                                </div>
                            `);
                        }
                        else
                        {
                            $("#" + id + "_smsBox .smsMessages").append(`
                                <div class="smsMessageRow ${message.outbound}">
                                    <div class="smsMessageContainer">
                                        <div style="margin-top: 1px;"></div>
                                        <div class="smsMessage" style="${message.radius}">${message.content}</div>
                                    </div>
                                </div>
                            `);
                        }
                    });

                    setSMSBoxLearner(id, title, response.title);
                }
            });
        }
        else
        {
            $("#" + id + "_smsBox").remove();
            $(contact).removeClass("open");
        }
    });

    function setSMSBoxLearner(conversationID, title, oldTitle) 
    {
        $.ajax(
        {
            type: 'POST',
            url: 'https://netcom.magn8.co.uk/set-sms-box-learner.php',
            data: 
            {
                conversationID: conversationID
            },
            success: function(response) 
            {
                response = JSON.parse(response);
                console.log(response.learner);

                if (response.learner != 0)
                {
                    let newTitle = "<a href='https://netcom.magn8.co.uk/get-learner.php?id=" + response.learner + "' style='color: white;'>" + title + "</a>";
                    $("#" + conversationID + "_smsBox .smsBoxTitle").html(newTitle);
                }
            }
        });
    }

    $(".topbar").on('mouseenter', '.profileMenuContainer', function() 
    {
        $(this).addClass("openProfile");
        $(".profileIcon i").removeClass("far");
        $(".profileIcon i").addClass("fas");
    });

    $(".topbar").on('mouseleave', '.profileMenuContainer', function() 
    {
        $(this).removeClass("openProfile");
        $(".profileIcon i").addClass("far");
        $(".profileIcon i").removeClass("fas");
    });

    setInterval(function() 
    {
        if (document.visibilityState === 'visible') 
        {
            let current = $(".smsContact").map(function () 
            {
                return this.id;
            }).get();

            let unread = $(".smsContact").map(function () 
            {
                return $(this).hasClass("smsNotification");
            }).get();

            // console.log(unread);

            // console.log(current);
            $.ajax(
            {
                type: 'POST',
                url: 'https://netcom.magn8.co.uk/update-latest-conversations.php',
                dataType: "json",
                data: 
                {
                    tel: "<?php echo $user->tel; ?>",
                    current: current,
                    unread: unread
                },
                success: function(response) 
                {
                    // console.log(response.unread);
                    $(".smsMenu").children().remove();
                    response.contacts.forEach((contact) =>
                    {
                        $(".smsMenu").append(contact);
                    });

                    if (response.new)
                    {
                        $(".smsMenuContainer").addClass("open");
                    }
                }
            });
        }
    }, 10000);
</script>

<style>
    .header-notification {
        position: relative;
        margin-left: 20px;
        width: 30px;
        height: 30px;
        background-color: var(--primaryColour);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .header-notification i {
        font-size: 20px;
        color: #fff;
    }

    .header-notification-badge {
        position: absolute;
        top: -4px;
        right: calc(-1 * (100% / 4));
        background-color: red;
        color: white;
        font-size: 14px;
        font-weight: bold;
        min-width: 16px;
        max-height: 16px;
        width: auto;
        padding: 3px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        white-space: nowrap;
    }

    .profileMenuContainer
    {
        position: relative;
        margin: 0px 20px;
        width: 30px;
        height: 30px;
    }

    .profileMenu
    {
        position: absolute;
        top: 0;
        right: 0;
        width: 30px;
        height: 30px;

        background-color: var(--secondaryColour);
        border-radius: 50%;
        color: white;
        box-shadow: 0px 0px 6px 0px #00000077;
        transition-duration: 0.1s;
        overflow: hidden;
    }

    .profileIcon
    {
        position: absolute;
        top: 0;
        right: 0;
        height: 30px;
        font-size: 23px;
        background-color: white;
        border-radius: 50%;
        transition-duration: 0.1s;
        color: black;
    }

    .profileIcon:hover
    {
        cursor: pointer;
    }

    .openProfile .profileMenu
    {
        top: -10px;
        right: -10px;
        width: 250px;
        height: 200px;
        border-radius: 10px;
    }

    .openProfile .profileIcon
    {
        top: 10px;
        right: 10px;
    }

    .profileTitle
    {
        height: 45px;
        width: 100%;
        padding: 0px 10px;
        line-height: 50px;
        font-size: 15px;
        font-weight: 400;
    }

    .profileCards
    {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        padding: 6px;
    }

    .profileCard
    {
        width: calc(50% - 3px);
        text-align: center;
        background-color: var(--primaryColour);
        border-radius: 5px;
        padding: 10px 5px 5px 5px;
        color: white;
    }

    .profileCardIcon
    {
        width: 100%;
        font-size: 23px;
    }

    .profileCardTitle
    {
        width: 100%;
        font-size: 12px;
    }

    .profileCard:hover
    {
        cursor: pointer;
        color: var(--secondaryColour);
    }

    .smsArea
    {
        position: fixed;
        bottom: 0px;
        right: 90px;
        display: flex;
        flex-direction: row-reverse;
        align-items: end;
        gap: 10px;
        z-index: 1000;
    }

    .smsMenuContainer
    {
        position: fixed;
        display: flex;
        flex-direction: column-reverse;
        bottom: 0px;
        right: 0px;
        width: 45px;
        height: 45px;
        font-size: 20px;
        border-radius: 10px;
        background-color: white;
        overflow: hidden;
        margin: 0px 20px 20px 10px;
        z-index: 1000;
        transition-duration: 0.3s;
        box-shadow: 0px 0px 6px 0px #00000077;
    }

    .smsOpen
    {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        background-color: #211047;
        color: white;
        line-height: 45px;
        text-align: center;
    }

    .smsMenu
    {
        width: 45px;
        height: fit-content;
        display: flex;
        flex-direction: column-reverse;
        gap: 5px;
        padding: 5px 0px;
        color: white;
    }

    .smsContact
    {
        position: relative;
        text-align: center;
        line-height: 35px;
        width: 35px;
        border-radius: 5px;
        background-color: #999999;
        margin-left: 5px;
    }

    .smsContactTip
    {
        position: fixed;
        width: fit-content;
        height: 35px;
        text-align: end;
        right: 70px;
        background-color: #999999;
        color: white;
        border-radius: 5px;
        line-height: 25px;
        padding: 5px 10px;
        z-index: 1001;
    }

    .smsContact.open
    {
        background-color: var(--primaryColour);
    }

    .smsNotification::after 
    {
        content: '';
        position: absolute;
        bottom: -3px;
        right: -3px;
        width: 10px;
        height: 10px;
        background-color: #AA4444;
        border-radius: 50%;
    }

    .smsMenuContainer.open
    {
        height: 450px;
    }

    .smsMessageBox
    {
        width: 350px;
        height: 480px;
        background-color: white;
        border-radius: 10px 10px 0px 0px;
        overflow: hidden;
        box-shadow: 0px 0px 6px 0px #00000077;
        transition-duration: 0.3s;
    }

    .smsBoxHeader
    {
        width: 100%;
        height: 40px;
        display: flex;
        justify-content: space-between;
        padding: 5px 10px;
        background-color: #211047;
        color: white;
    }

    .smsBoxTitle
    {
        font-size: 18px;
    }

    .smsBoxControls
    {
        display: flex;
        justify-content: end;
        gap: 15px;
        padding-right: 5px;
        align-items: center;
    }

    .smsOpen:hover,
    .smsBoxMinimise:hover,
    .smsBoxMaximise:hover,
    .smsBoxClose:hover,
    .smsMessageSubmitButton:hover,
    .smsContact:hover
    {
        cursor: pointer;
    }

    .smsMessages
    {
        width: 100%;
        height: 400px;
        padding-bottom: 5px;
        display: flex;
        flex-direction: column-reverse;
        overflow-y: scroll;
        overflow-x: hidden;
        scrollbar-width: none;
    }

    .smsMessages::-webkit-scrollbar 
    {
        display: none;
    }

    .smsMessageRow
    {
        width: 100%;
        padding: 0px 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .smsMessageRow.outbound
    {
        justify-content: end;
    }

    .smsMessageRow .smsMessageContainer
    {
        display: flex;
        flex-direction: column;
        width: 70%;
    }

    .smsMessageRow.outbound .smsMessageContainer
    {
        align-items: end;
    }

    .smsMessageRow .smsMessage
    {
        width: fit-content;
        max-width: 100%;
        padding: 5px 12px;
        border-radius: 10px 10px 10px 0px;
        background-color: #999999;
        color: #EEEEEE;
        font-size: 14px;
        font-weight: 400;
    }

    .smsMessageRow.outbound .smsMessage
    {
        border-radius: 10px 10px 0px 10px;
        background-color: var(--primaryColour);
    }

    .smsMessageRow .smsMessageTime
    {
        font-size: 12px;
        height: 18px;
        padding: 0px 10px;
        color: white;
        transition-duration: 0.1s;
    }

    .smsUnreadDivider
    {
        position: relative;
        width: calc(100% - 20px);
        height: 0px;
        margin-left: 10px;
        border-bottom: 1px solid #999999;
        margin-top: 15px;
    }

    .smsUnreadDividerText
    {
        width: fit-content;
        height: fit-content;
        padding: 3px 10px;
        background-color: white;
        position: absolute;
        left: 41%;
        bottom: -12px;
        font-size: 12px;
    }

    .smsSubmitContainer
    {
        width: 100%;
        border-top: 1px solid #CCCCCC;
    }

    .smsMessageSubmit
    {
        width: calc(100% - 40px);
        height: 40px;
        padding: 0px 5px;
        border: none;
    }

    .smsMessageSubmitButton
    {
        width: 40px;
        height: 40px;
        text-align: center;
        line-height: 40px;
        color: var(--primaryColour);
    }

    .closed
    {
        height: 40px;
    }

    .closed .smsBoxMinimise
    {
        display: none;
    }

    .smsBoxMaximise
    {
        display: none;
    }

    .closed .smsBoxMaximise
    {
        display: block;
    }

    .closed .smsMessages,
    .closed .smsSubmitContainer
    {
        height: 0px;
    }
</style>

<!-- View Notifications Modal -->
<div class="modal fade" id="viewNotifsModal" role="dialog">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 1000px;">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header" style="background-color: #211048;">
                <h4 class="modal-title" style="color: #fff;">View Notifications</h4>
                <button type="button" class="btn-md clearNotificationBtn mr-2">Clear All</button>
                <button type="button" class="close ml-3" style="color: #fff;" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body2 modal-back" style="max-height: 630px; overflow-y: auto; padding-top: 20px !important; padding-bottom: 20px !important;">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    $('.viewNotifs').on('click', function () {
        // Dynamically load content into the modal
        $('.modal-body2').load('https://netcom.magn8.co.uk/view-notifications.php', function () {
            $('#viewNotifsModal').modal({
                show: true
            });
        });
    });

    $('.clearNotificationBtn').on('click', function()
    {
        var userID = <?php echo json_encode($_SESSION['auid']); ?>;

        $.ajax({
            url: 'https://netcom.magn8.co.uk/clear-all-notifications.php',
            type: 'POST',
            data: { userID: userID },
            success: function(response)
            {
                alert('All notifications cleared successfully!');
            
                // Remove the notification card from the page dynamically
                $('.notifElement').each(function() {
                    $(this).fadeOut(500, function()
                    {
                        $(this).remove();  // Remove the element after fade out

                        if ($('.notifElement').length === 0) // If no notifications remain, show no notifications
                        {
                            $('#noNotifs').removeClass('hidden');
                        }
                    });
                })
            },
            error: function(xhr, status, error)
            {
                alert('Error clearing notification, please contact Magn8');
            }
        });
    });
</script>

<style>
    .clearNotificationBtn
    {
        display: inline-block;
        text-align: center;
        vertical-align: middle;
        user-select: none;
        background-color: #211047;
        border: 1px solid transparent;
        border-color: #0d80c1;
        border-radius: 0.25rem;
        padding: 0.5rem 1.5rem;
        font-size: 0.875rem;
        font-weight: 500;
        line-height: 1.5;
        color: #fff;
        transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .clearNotificationBtn:hover
    {
        color: #000000;
        background-color: #04aadc;
        border-color: #04aadc;
    }
</style>