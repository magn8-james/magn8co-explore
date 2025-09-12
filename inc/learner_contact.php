<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['sendCustomEmail'] == 'sendCustomEmail') {
    $emContent = isset($_POST['customEmail']) ? $_POST['customEmail'] : null;
    $emSubject = isset($_POST['customSubject']) ? $_POST['customSubject'] : null;

    $cohortID = $scdb->get_var("SELECT cohortID FROM learner_courses WHERE ID = '" . $_POST['courseSelect'] . "';");

    sendCustomEmail($cus['ID'], $cohortID, $emContent, $emSubject);
}

?>
<div class="p-20 row">
    <?php
    $flagExists = $scdb->get_var("SELECT ID FROM flags WHERE subjectID = '" . $cus['ID'] . "' AND flagType = 8;");
    if ($flagExists) {
    ?>
        <div class="fail_bg mt-0 mb-3 ml-2 mr-2">This learner has requested to not be contacted.</div>
    <?php
    }
    ?>
    <div class="col-sm-4">
        <div class="card">
            <div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Message Templates</h4>
                    <?php
                    if ($emailResponse) {
                        if ($emailResponse == "failed") {
                    ?>
                            <p style="color: red;">The previous message was not sent. An error occurred when trying to send the email.</p>
                        <?php
                        } else {
                        ?>
                            <p style="color: red;">The previous message was not sent. The template you selected contains the <?php echo $emailResponse; ?> placeholder and no appropriate information was found.</p>
                    <?php
                        }
                    }
                    ?>
                    <p class="mt-3">Choose a message template below:</p>
                    <form method="post">
                        <select name="email_type" class="form-control">
                            <option value="" selected>--- please select ---</option>
                            <?php
                            $emails = $scdb->get_results("SELECT * FROM emails WHERE emType = '1' ");
                            if (is_array($emails) && !empty($emails)) {
                                foreach ($emails as $email) {
                            ?>
                                    <option value="<?php echo $email->ID; ?>"><?php echo $email->title; ?></option>
                            <?php
                                }
                            }
                            ?>
                        </select>
                        <button type="submit" name='sendEmail' value='sendEmail' class="btn btn-md btn-success mt-4">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title row mx-0 justify-content-between">Send Custom Email<i class="fas fa-question align-items-right viewPlaceholders" style="cursor: pointer;" title="View Placeholders"></i></h4>
                    <form method="post">
                        <p class="mt-3 mb-1">Email Subject:</p>
                        <input type="text" class="form-control" name="customSubject" placeholder="Email Subject...">
                        <p class="mt-3 mb-1">Email Content:</p>
                        <textarea name="customEmail" class="form-control" rows='3' placeholder="Email Content..."></textarea>
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <label for="courseSelect" class="col-sm-12 control-label">Select Course</label>
                                <div class="input-group">
                                    <select name="courseSelect" class="form-control">
                                        <option value="" selected>--- Please Select ---</option>
                                        <?php
                                        $learnerCourses = $scdb->get_results("SELECT * FROM learner_courses WHERE learnerID = '" . $cus['ID'] . "'");
                                        if (is_array($learnerCourses) && !empty($learnerCourses)) {
                                            foreach ($learnerCourses as $learnerCourse) {
                                                $courseDetails = $scdb->get_row("SELECT * FROM courses WHERE ID = '" . $learnerCourse->courseID . "'");

                                                //check if cohortID is 0
                                                if ($learnerCourse->cohortID == 0) {
                                                    $optionText = htmlspecialchars($courseDetails->courseName . ' - No Cohort Assigned');
                                                } else {
                                                    $cohortDetails = $scdb->get_row("SELECT * FROM course_cohorts WHERE ID = '" . $learnerCourse->cohortID . "';");
                                                    $optionText = htmlspecialchars($courseDetails->courseName . ' - Cohort ' . $cohortDetails->cohortNumber);
                                                }

                                                //check if dates are valid
                                                $hasValidDates = $learnerCourse->start_date != '0000-00-00' && $learnerCourse->end_date != '0000-00-00';

                                                if ($hasValidDates) {
                                                    //convert dates to timestamps for comparison
                                                    $startDate = strtotime($learnerCourse->start_date);
                                                    $endDate = strtotime($learnerCourse->end_date);
                                                    $currentDate = time();

                                                    //check if this is a current/recent course
                                                    if ($currentDate >= $startDate && $currentDate <= $endDate) {
                                                        $optionText .= ' (Current)';
                                                    } elseif ($endDate < $currentDate) {
                                                        $optionText .= ' (Completed)';
                                                    } elseif ($startDate > $currentDate) {
                                                        $optionText .= ' (Upcoming)';
                                                    }

                                                    //add dates to the option text
                                                    $optionText .= ' (' . date('d/m/Y', $startDate) . ' - ' . date('d/m/Y', $endDate) . ')';
                                                } else {
                                                    $optionText .= ' (No Dates Assigned)';
                                                }

                                                //create the option element with the learner_course ID as value
                                                echo '<option value="' . $learnerCourse->ID . '">' . $optionText . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <button type="submit" name="sendCustomEmail" value="sendCustomEmail" class="btn btn-md btn-success mt-4">Send Custom Email</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">SMS Conversation</h4>
                    <div class="smsMessages" id="learnerSMSMessages">
                        <?php
                        $user = $scdb->get_row("SELECT tel FROM admin_users WHERE userID = '" . $_SESSION['auid'] . "';");
                        $user->tel = formatNumber($user->tel);
                        $learnerTel = formatNumber($cus['tel']);

                        $disabled = $scdb->get_var("SELECT COUNT(*) FROM sms_blocked_numbers WHERE number = '" . $learnerTel . "';");
                        $disabled = $disabled >= 1 ? "disabled" : "";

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
                                WHERE (contact1 = '" . $user->tel . "' AND contact2 = '" . $learnerTel . "' 
                                OR contact2 = '" . $user->tel . "' AND contact1 = '" . $learnerTel . "')
                            ;");

                        if (!$conversation) {
                            $inserted = $scdb->insert(
                                "sms_conversations",
                                [
                                    "contact1" => $user->tel,
                                    "contact2" => $learnerTel,
                                    "type" => "Standard",
                                    "status1" => "",
                                    "status2" => "",
                                    "lastMessage" => "",
                                    "lastTime" => 0
                                ]
                            );
                            $conversationID = $scdb->getInsert_Id();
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
                                    WHERE ID = '" . $conversationID . "'
                                ;");
                        }

                        $contact = $scdb->get_row("SELECT * FROM sms_contacts WHERE tel = '" . $conversation->contact . "';");

                        if (!$contact) {
                            $inserted = $scdb->insert(
                                "sms_contacts",
                                [
                                    "tel" => $learnerTel,
                                    "name" => $cus['firstName'] . " " . $cus['lastName'],
                                    "email" => $cus['emailAddress']
                                ]
                            );

                            $contactID = $scdb->getInsert_Id();
                            $contact = $scdb->get_row("SELECT * FROM sms_contacts WHERE ID = '" . $contactID . "';");
                        }

                        $contactName = $contact && $contact->name != "" ? $contact->name : $conversation->contact;

                        $messages = $scdb->get_results("SELECT * FROM sms_messages WHERE conversationID = '" . $conversation->ID . "' ORDER BY timeSent DESC;");
                        $messageArray = [];

                        foreach ($messages as $key => $message) {
                            $outbound = $message->fromContact == $user->tel ? "outbound" : "";

                            $nextOutbound = $messages[$key + 1]->fromContact == $user->tel ? "outbound" : "";
                            $nextTime = $messages[$key + 1]->timeSent;

                            if ($message->timeSent >= strtotime("today")) {
                                $datetimeFormat = "H:i";
                            } elseif ($message->timeSent >= strtotime("yesterday")) {
                                $datetimeFormat = "\Y\\e\s\\t\\e\\r\d\a\y \A\\t H:i";
                            } elseif ($message->timeSent >= strtotime("-6 days")) {
                                $datetimeFormat = "l \A\\t H:i";
                            } elseif ($message->timeSent >= strtotime("1 January " . date("Y"))) {
                                $datetimeFormat = "jS M \A\\t H:i";
                            } else {
                                $datetimeFormat = "jS M Y \A\\t H:i";
                            }
                            $datetime = Date($datetimeFormat, $message->timeSent);

                            $split = $nextOutbound != $outbound || ($message->timeSent - $nextTime) > 600;

                            if (!$split) {
                                $radius = $outbound == "outbound" ? "border-radius: 10px 0px 0px 10px;" : "border-radius: 0px 10px 10px 0px;";
                            } else {
                                $radius = "";
                            }
                        ?>
                            <div class="smsMessageRow <?php echo $outbound; ?>">
                                <div class="smsMessageContainer">
                                    <?php
                                    if ($split) {
                                    ?>
                                        <div class='smsMessageTime'><?php echo $datetime; ?></div>
                                    <?php
                                    } else {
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
                    <div class="d-flex">
                        <div id="characterCount" class="ml-1">0</div>&nbsp;Characters (<div id="messageCount">0</div>&nbsp;SMS)
                    </div>
                    <div class="row">
                        <div class="col-11">
                            <input type="text" class="form-control" id="learnerSMSContent" placeholder="Send Message..." maxlength="800" <?php echo $disabled; ?> required>
                        </div>
                        <div class="col-1 d-flex justify-content-center align-items-center">
                            <div id="learnerSMSSend"><i class="fas fa-paper-plane fa-lg"></i></div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-11">
                            <select id="learnerTemplate" class="form-control">
                                <option value="">--- Select Template ---</option>
                                <?php
                                $templates = $scdb->get_results("SELECT ID, name FROM sms_templates WHERE active = '1' ORDER BY name ASC;");
                                if (is_array($templates) && !empty($templates)) {
                                    foreach ($templates as $template) {
                                ?>
                                        <option value="<?php echo $template->ID; ?>"><?php echo $template->name; ?></option>
                                <?php
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div id="sendSMSNotification" class="mt-1" style="color: #339933;"></div>
                </div>
            </div>
        </div>
        <script>
            $(document).on("input", "#learnerSMSContent", function() {
                $("#characterCount").text($(this).val().length);
                let messageCount = Math.ceil($(this).val().length / 160);
                $("#messageCount").text(messageCount);
            });

            $(document).on("click", "#learnerSMSSend", function() {
                let content = $("#learnerSMSContent").val();

                if (content != "") {
                    $.ajax({
                        type: 'POST',
                        url: 'send-learner-sms.php',
                        data: {
                            content: content,
                            sender: <?php echo $user->tel; ?>,
                            learner: <?php echo $learnerTel; ?>,
                            conversationID: <?php echo $conversation->ID; ?>
                        },
                        success: function(response) {
                            $("#learnerSMSContent").val("");
                            $("#characterCount").text("0");
                            $("#sendSMSNotification").text("Message Sent. It may take up to a minute to appear.");
                            setTimeout(() => {
                                window.location.href = window.location.href;
                            }, 2000);
                        }
                    });
                }
            });

            $("#learnerSMSMessages").on('mouseenter', '.smsMessage', function() {
                let nearestTime = $(this).closest(".smsMessageRow").find(".smsMessageTime").first();

                if (nearestTime.length == 0) {
                    nearestTime = $(this).closest(".smsMessageRow").nextAll(".smsMessageRow").find(".smsMessageTime").first();
                }

                $(nearestTime).css("color", "black");
            });

            $("#learnerSMSMessages").on('mouseleave', '.smsMessage', function() {
                let nearestTime = $(this).closest(".smsMessageRow").find(".smsMessageTime").first();
                console.log(nearestTime);

                if (nearestTime.length == 0) {
                    nearestTime = $(this).closest(".smsMessageRow").nextAll(".smsMessageRow").find(".smsMessageTime").first();
                }

                $(nearestTime).css("color", "white");
            });

            $(document).on("change", "#learnerTemplate", function() {
                let id = $(this).val();

                $.ajax({
                    type: 'POST',
                    url: 'get-sms-template.php',
                    data: {
                        templateID: id
                    },
                    success: function(content) {
                        $("#learnerSMSContent").val(content);
                        $("#learnerTemplate").val("");
                        $("#characterCount").text($("#learnerSMSContent").val().length);
                    }
                });
            });
        </script>
        <div class="card">
            <div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title row mx-0 justify-content-between">
                        <div><i class="fas fa-calendar mr-3"></i>Bookings</div>
                        <i class="fas fa-level-down-alt align-items-right px-2" id="displayBookings" style="cursor: pointer;"></i>
                    </h4>
                    <div class="hidden" id="bookings">
                        <?php
                        $bookings = $scdb->get_results("SELECT * FROM bookings WHERE learnerID = '" . $cus['ID'] . "' AND status >= 3 ORDER BY ID DESC;");
                        if ($bookings) {
                            foreach ($bookings as $bk) {
                                $status = $scdb->get_var("SELECT status FROM booking_status WHERE ID = '" . $bk->status . "';");
                                $confirmed = $scdb->get_row("SELECT * FROM confirmed_bookings WHERE bid = '" . $bk->ID . "';");
                                $manual = $scdb->get_row("SELECT * FROM manual_bookings WHERE bid = '" . $bk->ID . "';");

                                if ($confirmed) {
                                    $date = new DateTime($confirmed->date);
                                    $startTime = new DateTime($confirmed->startTime);
                                    $endTime = new DateTime($confirmed->endTime);
                                    $date = $date->format('l, d F Y') . " at " . $startTime->format('H:i') . " - " . $endTime->format('H:i');
                                    $bkManual = 0;
                                } else if ($manual) {
                                    $date = new DateTime($manual->date);
                                    $startTime = new DateTime($manual->startTime);
                                    $endTime = new DateTime($manual->endTime);
                                    $date = $date->format('l, d F Y') . " at " . $startTime->format('H:i') . " - " . $endTime->format('H:i');
                                    $bkManual = 1;
                                } else {
                                    $date = 'No Confirmed Date';
                                }

                                $hours = floor($bk->sessionLength / 60);
                                $mins = $bk->sessionLength % 60;

                                if ($hours > 0) {
                                    $duration = $hours . " hour(s), " . $mins . " minutes";
                                } else {
                                    $duration = $mins . " minutes";
                                }

                                if ($duration == "0 minutes") {
                                    $duration = "No Session Length Attached";
                                }

                                $comments = $bk->comments != '' || $bk->comments != null ? $bk->comments : 'No Comments Attached';
                        ?>
                                <div class="card">
                                    <h4 class="card-title section_title row mx-0 justify-content-between">
                                        <div>
                                            <?php echo $date; ?>
                                        </div>
                                        <a href="#" data-bid="<?php echo $bk->ID; ?>" data-lid="<?php echo $bk->learnerID; ?>" data-manual="<?php echo $bkManual; ?>"><i class="fas fa-search fa-lg view" style="color: white;"></i></a>
                                    </h4>
                                    <div class="row row_border">
                                        <div class="col-4"><strong>Status: </strong></div>
                                        <div class="col-8"><?php echo $status; ?></div>
                                    </div>
                                    <div class="row row_border">
                                        <div class="col-4"><strong>Duration: </strong></div>
                                        <div class="col-8"><?php echo $duration; ?></div>
                                    </div>
                                    <div class="row row_border">
                                        <div class="col-4"><strong>Comments: </strong></div>
                                        <div class="col-8"><?php echo $comments; ?></div>
                                    </div>
                                </div>
                            <?php
                            }
                        } else {
                            ?>
                            <p>This learner has no bookings attached.</p>
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-8">
        <div class="card" id="messageHistory">
            <div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Message History</h4>
                    <table id="messageHistoryTable" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Template</th>
                                <th>Sent By</th>
                                <th>Sent At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Fetch email history for the learner
                            $ess = $scdb->get_results("
                                                SELECT 
                                                    es.ID,
                                                    es.leadID,
                                                    es.emailID,
                                                    es.agentID,
                                                    es.sendDate,
                                                    COALESCE(
                                                        (
                                                            SELECT 
                                                                REPLACE(SUBSTRING_INDEX(SUBSTRING_INDEX(lh.action, ' - sent via cohort email.', 1), 'Custom email with subject - ', -1), 'Custom email with subject - ', '')
                                                            FROM learner_history lh
                                                            WHERE 
                                                                lh.leadID = es.leadID
                                                                AND lh.action LIKE 'Custom email with subject - %'
                                                                AND ABS(TIMESTAMPDIFF(SECOND, lh.createDate, es.sendDate)) < 15
                                                            ORDER BY lh.ID DESC
                                                            LIMIT 1
                                                        ),
                                                        e.subject
                                                    ) AS subject,
                                                    e.title AS templateTitle,
                                                    au.firstName,
                                                    au.lastName
                                                FROM email_send es
                                                LEFT JOIN emails e ON es.emailID = e.ID
                                                LEFT JOIN admin_users au ON es.agentID = au.userID
                                                WHERE es.leadID = '" . $cus['ID'] . "'
                                                ORDER BY es.ID DESC
                                            ");

                            if (is_array($ess) && !empty($ess)) {
                                foreach ($ess as $es) {
                                    // Determine the subject: use customSubject if it's a custom email, otherwise use templateSubject
                                    $subject = $es->subject;

                                    // Determine the sender's name
                                    $username = $es->firstName && $es->lastName
                                        ? $es->firstName . " " . $es->lastName
                                        : "Magn8 System";

                                    // Format the send date
                                    $sendDate = date('jS F Y H:i', strtotime($es->sendDate));
                            ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($es->subject); ?></td>
                                        <td><?php echo htmlspecialchars($username); ?></td>
                                        <td data-sort="<?php echo strtotime($es->sendDate); ?>"><?php echo $sendDate; ?></td>
                                    </tr>
                            <?php
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $('#displayBookings').on('click', function() {
        if ($('#bookings').hasClass('hidden')) {
            $('#bookings').removeClass('hidden');
        } else {
            $('#bookings').addClass('hidden');
        }
    });

    $("#viewSMSHistory").click(function() {
        $("#messageHistory").addClass("hidden");
        $("#smsHistory").removeClass("hidden");
    });

    $("#viewMessageHistory").click(function() {
        $("#smsHistory").addClass("hidden");
        $("#messageHistory").removeClass("hidden");
    });
</script>

<div class="modal fade" id="viewModal" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">View Booking</h4>
                <button type="button" class="close ml-3" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body2 modal-back">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    $('.view').on('click', function() {
        // Extract the data attributes from the clicked element
        var bid = $(this).parent().data('bid');
        var lid = $(this).parent().data('lid');
        var type = $(this).parent().data('type');
        var view = $(this).parent().data('view');
        var manual = $(this).parent().data('manual');
        var page = 'view-learner';

        // Dynamically load content into the modal
        $('.modal-body2').load('view-booking.php?bid=' + bid + '&lid=' + lid + '&type=' + type + '&viewAs=' + view + '&manual=' + manual + '&page=' + page, function() {
            $('#viewModal').modal({
                show: true
            });
        });
    });
</script>

<script>
    $(function() {
        $('#messageHistoryTable').DataTable({
            "order": [
                [2, 'desc']
            ],
            "displayLength": 25,
        });
    });
</script>

<!-- View Placeholders Modal -->
<div class="modal fade" id="placeholderModal" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">View Email Placeholders</h4>
                <button type="button" class="close ml-3" data-dismiss="modal">&times;</button>

            </div>
            <div class="modal-body2 modal-back">
                <div class="card">
                    <div class="card-body">
                        <h3>Placeholders</h3>
                        <p>You can use the following placeholders in the email subject and email body:</p>
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>Placeholder</strong></div>
                            <div class="col-sm-8 text-right"><strong>Replaced By</strong></div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>%firstname%</strong></div>
                            <div class="col-sm-8 text-right">Learner first name.</div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>%lastname%</strong></div>
                            <div class="col-sm-8 text-right">Learner last name</div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>%fullname%</strong></div>
                            <div class="col-sm-8 text-right">Learner full name.</div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>%ampm%</strong></div>
                            <div class="col-sm-8 text-right">The appropriate timeframe (morning, evening)</div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>%agent_name%</strong></div>
                            <div class="col-sm-8 text-right">Sender full name.</div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>%agent_email%</strong></div>
                            <div class="col-sm-8 text-right">Sender email address.</div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>%agent_tel%</strong></div>
                            <div class="col-sm-8 text-right">Sender WildX phone number.</div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>%agent_clicksend%</strong></div>
                            <div class="col-sm-8 text-right">Sender ClickSend phone number.</div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>%owner_name%</strong></div>
                            <div class="col-sm-8 text-right">Learner Owner's full name.</div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>%owner_email%</strong></div>
                            <div class="col-sm-8 text-right">Learner Owner's email address.</div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>%owner_tel%</strong></div>
                            <div class="col-sm-8 text-right">Learner Owner's WildX phone number.</div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>%owner_clicksend%</strong></div>
                            <div class="col-sm-8 text-right">Learner Owner's ClickSend phone number.</div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>%onboarding_link%</strong></div>
                            <div class="col-sm-8 text-right">Link to the extended online onboarding form.</div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>%course_name%</strong></div>
                            <div class="col-sm-8 text-right">Name of the course they are booked on.</div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>%course_location%</strong></div>
                            <div class="col-sm-8 text-right">Location field of the cohort.</div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>%course_datetime%</strong></div>
                            <div class="col-sm-8 text-right">The next scheduled session for their cohort.</div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>%applied_date%</strong></div>
                            <div class="col-sm-8 text-right">Course applied for start date (Qualification Plan).</div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-1">
                            <div class="col-sm-4"><strong>%IDLink%</strong></div>
                            <div class="col-sm-8 text-right">A secure link to the upload portal.</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    $('.viewPlaceholders').on('click', function() {
        console.log('clicked');

        $('#placeholderModal').modal({
            show: true
        });
    });
</script>