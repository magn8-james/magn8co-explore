<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$learnerCourse = $scdb->get_row("SELECT * FROM learner_eps_courses WHERE ID = '" . $_GET['cid'] . "';");
$learnerName = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) FROM leads WHERE ID = '" . $learnerCourse->learnerID . "';");

$messages = $scdb->get_results("SELECT * FROM learner_tasks lt LEFT JOIN learner_messages lm ON lt.ID = lm.learnerTask WHERE lt.learnerCourseID = '" . $learnerCourse->ID . "' AND lm.ID IS NOT NULL ORDER BY lm.ID DESC;");

?>

<div class="row mt-2">
    <div class="col-8">
        <div class="card" id="chat">
            <div class="card-body">
                <h4 class="card-title section_title">Chat</h4>
                <div class="messageArea">
                    <?php
                        foreach ($messages as $message)
                        {
                            $datetime = gmdate("jS F H:i", $message->timeSent);
                            $senderName = $message->fromLearner == 1 ? $senderName = $learnerName : $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) FROM admin_users WHERE userID = '" . $message->senderID . "';");
                    ?>
                            <div class="messageRow">
                                <div class="message <?php echo $message->fromLearner == "1" ? null : "outbound"; ?> <?php echo $message->secret == "1" ? "secretMessage" : null; ?>">
                                    <div class="messageTitle"><?php echo $message->secret == "1" ? "IQA | " . $senderName : $senderName; ?></div>
                                    <div class="messageBody"><?php echo $message->body ?></div>
                                    <div class="messageDate"><?php echo $datetime; ?></div>
                                </div>
                            </div>
                    <?php
                        }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title">Export</h4>
                <p>Click below to export the full chat history for this learner across their whole course.</p>
                <a href="export-eps-chat.php?cid=<?= $learnerCourse->ID; ?>"><button type="button" class="btn btn-md btn-info">Export Chat</button></a>
            </div>
        </div>
    </div>
</div>