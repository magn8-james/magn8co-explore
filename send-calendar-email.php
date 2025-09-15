<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendApprovePTOEmail ($eventID, $email)
{
    global $scdb;
    $event = $scdb->get_row("SELECT * FROM calendar_events WHERE ID = " . $eventID . ";");
    $start = date("jS F", $event->startDate);
    $end = date("jS F", $event->endDate);
    $timeString = $start == $end ? $start : $start . " to " . $end;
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
        $mail->addAddress($email);     // Add a recipient             // Name is optional
        $mail->addReplyTo('support@magn8.co.uk', 'Magn8 Support');

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Annual Leave Approved";
        $mail->AddEmbeddedImage('assets/images/magn8-email-banner.png', 'banner');
        $mail->Body    = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hello there,</p>
        <p>Your Annual Leave request for " . $timeString . " has been approved.</p>
        <p>Happy Holidays!</p>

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

function sendDenyPTOEmail ($eventID, $email)
{
    global $scdb;
    $event = $scdb->get_row("SELECT * FROM calendar_events WHERE ID = " . $eventID . ";");
    $start = date("jS F", $event->startDate);
    $end = date("jS F", $event->endDate);
    $timeString = $start == $end ? $start : $start . " to " . $end;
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
        $mail->addAddress($email);     // Add a recipient             // Name is optional
        $mail->addReplyTo('support@magn8.co.uk', 'Magn8 Support');

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Annual Leave Denied";
        $mail->AddEmbeddedImage('assets/images/magn8-email-banner.png', 'banner');
        $mail->Body    = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hello there,</p>
        <p>Your Annual Leave request for " . $timeString . " has been denied.</p>
        <p>You shall not escape!</p>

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

function sendNewPTOEmail()
{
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
        $mail->addAddress("gary@magn8.co.uk");     // Add a recipient             // Name is optional
        $mail->addReplyTo('support@magn8.co.uk', 'Magn8 Support');

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "New Annual Leave Request";
        $mail->AddEmbeddedImage('assets/images/magn8-email-banner.png', 'banner');
        $mail->Body    = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hello Gary,</p>
        <p>A member fo staff has submitted an annual leave request. Take a look on the calendar tab to review the request and either approve or deny it.</p>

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

function sendMeetingEmail ($eventID, $email)
{
    global $scdb;
    $event = $scdb->get_row("SELECT * FROM calendar_events WHERE ID = " . $eventID . ";");
    $start = date("jS F", $event->startDate);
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
        $mail->addAddress($email);     // Add a recipient             // Name is optional
        $mail->addReplyTo('support@magn8.co.uk', 'Magn8 Support');

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Meeting Booked";
        $mail->AddEmbeddedImage('assets/images/magn8-email-banner.png', 'banner');
        $mail->Body    = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hello there,</p>
        <p>A meeting has been booked that requires your attendance on the " . $start . "</p>
        <p>You can view the event details on the Hub Calendar.</p>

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