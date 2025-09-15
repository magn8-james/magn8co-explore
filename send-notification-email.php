<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendStaffNotificationEmail ($userID, $lcID)
{
    global $scdb;
    $staff = $scdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE userID = " . $userID . ";");
    $mail = new PHPMailer(true);
    try 
    {
        //Server settings
        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
        $mail->isSMTP();      
        //$mail->SMTPDebug  = 3;// Send using SMTP
        $mail->Host       = 'smtp.office365.com';                    // Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
        $mail->Username   = 'support@magn8.co.uk';                     // SMTP username
        $mail->Password   = 'stM8.9812!!!';                               // SMTP password
        $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
        $mail->Port       = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

        //Recipients
        $mail->setFrom('support@magn8.co.uk', 'Magn8 Support');
        $mail->addAddress($staff->emailAddress);     // Add a recipient             // Name is optional
        $mail->addReplyTo('support@magn8.co.uk', 'Magn8 Support');

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Learner Action";
        $mail->AddEmbeddedImage('../assets/images/magn8-email-banner.png', 'banner');
        $mail->Body    = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hi " . $staff->firstName . ",</p>
        <p>A learner has taken an action on their course. Please review this action and complete any required follow-ups. Click below to view the learners course:</p>
        <p><a href='https://launch.magn8test.co.uk/view-learner-course.php?cid=" . $lcID . "'>Learner Course</a></p>

        <br><br>
        Office: 0161 706 2309 | Direct: 07821 21 5928 <br>
        Website: www.magn8.co.uk <br>
        Address: Sterling House, Waterfold Business Park, Bury, BL9 7BR <br>
        <img src='banner'> <br>

        This email and the information it contains may be privileged and/or confidential. It is for the intended addressee(s) only. 
        The unauthorised use, disclosure or copying of this email, or any information it contains is prohibited and could in certain circumstances be a criminal offence. 
        If you are not the intended recipient, please notify support@magn8.co.uk immediately and delete the message from your system. 
        Please note that Magn8 does not enter into any form of contract by means of Internet email. None of the staff of Magn8 is authorised to enter into contracts on behalf of the company in this way. All contracts to which Magn8 is a party are documented by other means. 
        Magn8 monitors emails to ensure its systems operate effectively and to minimise the risk of viruses. 
        Whilst it has taken reasonable steps to scan this email, it does not accept liability for any virus that it may contain.";
        $mail->send();
        return "success";
    } 
    catch (Exception $e) 
    {
        return "failed";
    }
}

function sendIQANotificationEmail ($userID, $lcID, $ltID)
{
    global $scdb;
    $staff = $scdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE userID = " . $userID . ";");
    $mail = new PHPMailer(true);
    try 
    {
        //Server settings
        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
        $mail->isSMTP();      
        //$mail->SMTPDebug  = 3;// Send using SMTP
        $mail->Host       = 'smtp.office365.com';                    // Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
        $mail->Username   = 'support@magn8.co.uk';                     // SMTP username
        $mail->Password   = 'stM8.9812!!!';                               // SMTP password
        $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
        $mail->Port       = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

        //Recipients
        $mail->setFrom('support@magn8.co.uk', 'Magn8 Support');
        $mail->addAddress($staff->emailAddress);     // Add a recipient             // Name is optional
        $mail->addReplyTo('support@magn8.co.uk', 'Magn8 Support');

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "IQA Message";
        $mail->AddEmbeddedImage('assets/images/magn8-email-banner.png', 'banner');
        $mail->Body    = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hi " . $staff->firstName . ",</p>
        <p>A member of the IQA team has sent you a message on a task. Please review this message and complete any required follow-ups. Click below to view the task:</p>
        <p><a href='https://launch.magn8test.co.uk/view-learner-task.php?tid=" . $ltID . "&cid=" . $lcID . "&chat=1'>View Task</a></p>

        <br><br>
        Office: 0161 706 2309 | Direct: 07821 21 5928 <br>
        Website: www.magn8.co.uk <br>
        Address: Sterling House, Waterfold Business Park, Bury, BL9 7BR <br>
        <img src='banner'> <br>

        This email and the information it contains may be privileged and/or confidential. It is for the intended addressee(s) only. 
        The unauthorised use, disclosure or copying of this email, or any information it contains is prohibited and could in certain circumstances be a criminal offence. 
        If you are not the intended recipient, please notify support@magn8.co.uk immediately and delete the message from your system. 
        Please note that Magn8 does not enter into any form of contract by means of Internet email. None of the staff of Magn8 is authorised to enter into contracts on behalf of the company in this way. All contracts to which Magn8 is a party are documented by other means. 
        Magn8 monitors emails to ensure its systems operate effectively and to minimise the risk of viruses. 
        Whilst it has taken reasonable steps to scan this email, it does not accept liability for any virus that it may contain.";
        $mail->send();
        return "success";
    } 
    catch (Exception $e) 
    {
        var_dump($e);
        return "failed";
    }
}

function sendLearnerNotificationEmail ($learnerID, $lcID)
{
    global $scdb;
    $learner = $scdb->get_row("SELECT firstName, emailAddress FROM leads WHERE ID = " . $learnerID . ";");
    $mail = new PHPMailer(true);
    try 
    {
        //Server settings
        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
        $mail->isSMTP();      
        //$mail->SMTPDebug  = 3;// Send using SMTP
        $mail->Host       = 'smtp.office365.com';                    // Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
        $mail->Username   = 'support@magn8.co.uk';                     // SMTP username
        $mail->Password   = 'stM8.9812!!!';                               // SMTP password
        $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
        $mail->Port       = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

        //Recipients
        $mail->setFrom('support@magn8.co.uk', 'Magn8 Support');
        $mail->addAddress($learner->emailAddress);     // Add a recipient             // Name is optional
        $mail->addReplyTo('support@magn8.co.uk', 'Magn8 Support');

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Course Update";
        $mail->AddEmbeddedImage('assets/images/magn8-email-banner.png', 'banner');
        $mail->Body    = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hi " . $learner->firstName . ",</p>
        <p>A tutor has made an update to your course. Please review this action and complete any required follow-ups. Click below to view the your course:</p>
        <p><a href='https://launch.magn8test.co.uk/learner/learner-overview.php?cid=" . $lcID . "'>Your Course</a></p>

        <br><br>
        Office: 0161 706 2309 | Direct: 07821 21 5928 <br>
        Website: www.magn8.co.uk <br>
        Address: Sterling House, Waterfold Business Park, Bury, BL9 7BR <br>
        <img src='banner'> <br>

        This email and the information it contains may be privileged and/or confidential. It is for the intended addressee(s) only. 
        The unauthorised use, disclosure or copying of this email, or any information it contains is prohibited and could in certain circumstances be a criminal offence. 
        If you are not the intended recipient, please notify support@magn8.co.uk immediately and delete the message from your system. 
        Please note that Magn8 does not enter into any form of contract by means of Internet email. None of the staff of Magn8 is authorised to enter into contracts on behalf of the company in this way. All contracts to which Magn8 is a party are documented by other means. 
        Magn8 monitors emails to ensure its systems operate effectively and to minimise the risk of viruses. 
        Whilst it has taken reasonable steps to scan this email, it does not accept liability for any virus that it may contain.";
        $mail->send();
        return "success";
    } 
    catch (Exception $e) 
    {
        return "failed";
    }
}