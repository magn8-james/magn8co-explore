<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendSupportConfirmEmail ($userID)
{
    global $scdb;
    $cus = $scdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE userID = " . $userID . ";");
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
        $mail->addAddress($cus->emailAddress);     // Add a recipient             // Name is optional
        $mail->addReplyTo('support@magn8.co.uk', 'Magn8 Support');

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Ticket Submitted";
        $mail->AddEmbeddedImage('assets/images/magn8-email-banner.png', 'banner');
        $mail->Body    = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hi " . $cus->firstName . ",</p>
        <p>Thank you for submitting a ticket, we have received it and will get started right away.</p>
        <p>In the event we need any further information regarding the ticket, a member of our support team will reach out via email.</p>
        <p>Once the ticket is completed, we will notify you that it has been closed. If you need anything else, let us know via the support page.</p>

        <br><br>
        Office: 0161 706 2309 | Direct: 07821 21 5928 <br>
        Website: www.magn8.co.uk <br>
        Address: Unit 8, Rising Bridge Business Park, Accrington, BB5 2AL <br>
        <p><img src='https://netcom.magn8.co.uk/assets/images/magn8-email-banner.png' alt='Magn8 Banner' style='max-width: 50%; height: auto;'></p> <br>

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

function sendSupportCompleteEmail ($clientID, $userID)
{
    global $b2db;
    global $cvdb;
    global $fsdb;
    global $hsdb;
    global $obdb;
    global $pedb;
    global $scdb;
    global $dgdb;
    global $ftdb;
    global $nedb;
    switch ($clientID)
    {
        case 1:
            $cus = $b2db->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
        case 2:
            $cus = $cvdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
        case 3:
            $cus = $fsdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
        case 4:
            $cus = $hsdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
        case 5:
            $cus = $obdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
        case 6:
            $cus = $pedb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
        case 8:
            $cus = $scdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
        case 9:
            $cus = $dgdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
        case 10:
            $cus = $ftdb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
        case 11:
            $cus = $nedb->get_row("SELECT firstName, emailAddress FROM admin_users WHERE ID = " . $userID . ";");
            break;
    }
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
        $mail->addAddress($cus->emailAddress);     // Add a recipient             // Name is optional
        $mail->addReplyTo('support@magn8.co.uk', 'Magn8 Support');

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Ticket Completed";
        $mail->AddEmbeddedImage('assets/images/magn8-email-banner.png', 'banner');
        $mail->Body    = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hi " . $cus->firstName . ",</p>
        <p>A ticket you submitted has been marked as complete. Please take a look at your support portal on the Magn8 system to view the ticket.</p>
        <p>If you need anything else regarding this ticket, you can reply to the ticket directly.</p>

        <br><br>
        Office: 0161 706 2309 | Direct: 07821 21 5928 <br>
        Website: www.magn8.co.uk <br>
        Address: Unit 8, Rising Bridge Business Park, Accrington, BB5 2AL <br>
        <p><img src='https://netcom.magn8.co.uk/assets/images/magn8-email-banner.png' alt='Magn8 Banner' style='max-width: 50%; height: auto;'></p> <br>

        This email and the information it contains may be privileged and/or confidential. It is for the intended addressee(s) only. <br>
        The unauthorised use, disclosure or copying of this email, or any information it contains is prohibited and could in certain circumstances be a criminal offence. <br>
        If you are not the intended recipient, please notify support@magn8.co.uk immediately and delete the message from your system.<br>
        Please note that Magn8 does not enter into any form of contract by means of Internet email. None of the staff of Magn8 is authorised to enter into contracts on behalf of the company in this way. All contracts to which Magn8 is a party are documented by other means.<br>
        Magn8 monitors emails to ensure its systems operate effectively and to minimise the risk of viruses. <br>
        Whilst it has taken reasonable steps to scan this email, it does not accept liability for any virus that it may contain.";
        $mail->send();
        return "success";
    } 
    catch (Exception $e) 
    {
        return "failed";
    }
}

function sendSupportMessageEmail ($clientID, $userID, $ticketID)
{
    global $demodb;
    $emailAddress = $demodb->get_row("SELECT emailAddress FROM supportAgents WHERE ID = '" . $userID . "';")->emailAddress;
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
        $mail->addAddress($emailAddress);     // Add a recipient             // Name is optional
        $mail->addReplyTo('support@magn8.co.uk', 'Magn8 Support');

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Ticket #" . $ticketID . " | Update";
        $mail->AddEmbeddedImage('assets/images/magn8-email-banner.png', 'banner');
        $mail->Body    = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hi " . $cus->firstName . ",</p>
        <p>You have received a reply to a ticket that you are assigned to. Please view the ticket in the workflow tab of the hub to read the message.</p>

        <br><br>
        Office: 0161 706 2309 | Direct: 07821 21 5928 <br>
        Website: www.magn8.co.uk <br>
        Address: Unit 8, Rising Bridge Business Park, Accrington, BB5 2AL <br>
        <p><img src='https://netcom.magn8.co.uk/assets/images/magn8-email-banner.png' alt='Magn8 Banner' style='max-width: 50%; height: auto;'></p> <br>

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

function sendInternalSupportEmail ($ticketID)
{
    global $demodb;
    $companyName = company_name();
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
        $mail->addAddress('support@magn8.co.uk');     // Add a recipient             // Name is optional
        $mail->addReplyTo('support@magn8.co.uk', 'Magn8 Support');

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Ticket #" . $ticketID . " | New Ticket";
        $mail->AddEmbeddedImage('assets/images/magn8-email-banner.png', 'banner');
        $mail->Body    = "<span style='font-family: Helvetica, Arial;font-size:14px'>

        <p>Hello Support,</p>
        <p>A new ticket has been submitted from " . $companyName . ". Please view the ticket in the workflow tab of the hub to review the ticket and action it as soon as possible.</p>

        <br><br>
        Office: 0161 706 2309 | Direct: 07821 21 5928 <br>
        Website: www.magn8.co.uk <br>
        Address: Unit 8, Rising Bridge Business Park, Accrington, BB5 2AL <br>
        <p><img src='https://netcom.magn8.co.uk/assets/images/magn8-email-banner.png' alt='Magn8 Banner' style='max-width: 50%; height: auto;'></p> <br>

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