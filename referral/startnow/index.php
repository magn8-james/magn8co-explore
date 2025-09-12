<?php
include '../load_api.php'; 
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
session_start();
$sid = $_SESSION['sid'];
$st = $_SESSION['st'];

$shortTitle = img_prefix();
$companyName = company_name();
$phoneNumber = phone_number();
//$email = from_email();

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['contactForm'] == 'contactForm') 
{
	if($_POST['older19']=='No')
    {
		header('Location: sorry.php');
	} 
    else 
    {
		$first_name = isset($_POST['first_name']) ? addslashes($_POST['first_name']) : "";
		$last_name = isset($_POST['last_name']) ? addslashes($_POST['last_name']) : "";
		$email_address = isset($_POST['email_address']) ? addslashes($_POST['email_address']) : "";
		$contact_tel = isset($_POST['contact_tel']) ? addslashes($_POST['contact_tel']) : "";
		$address1 = isset($_POST['address1']) ? addslashes($_POST['address1']) : "";
		$postcode = isset($_POST['postcode']) ? addslashes($_POST['postcode']) : "";
		$location = isset($_POST['location']) ? addslashes($_POST['location']) : "";
		$resStatus = isset($_POST['resStatus']) ? addslashes($_POST['resStatus']) : "";
		$older19 = isset($_POST['older19']) ? addslashes($_POST['older19']) : "";
		$benefits = isset($_POST['benefits']) ? addslashes($_POST['benefits']) : "";
		$empStatus = isset($_POST['empStatus']) ? addslashes($_POST['empStatus']) : "";
		$criminal = isset($_POST['criminal']) ? addslashes($_POST['criminal']) : "";
		$sid = isset($sid) ? $sid : "";

		$referralEmail = isset($_POST['ref_email_address']) ? $_POST['ref_email_address'] : '';
		$referralLocation = isset($_POST['ref_location']) ? $_POST['ref_location'] : '';
		
        $inserted = $scdb->insert('leads',['firstName' => $first_name, 'lastName' => $last_name, 'emailAddress' => $email_address, 'tel' => $contact_tel, 'address1' => $address1, 'postcode' => $postcode, 'location' => $location, 'ukRes' => $resStatus, 'older19' => $older19, 'benefits' => $benefits, 'empStatus' => $empStatus, 'criminal' => $criminal, 'referralEmail' => $referralEmail, 'referralLocation' => $referralLocation, 'status' => '1', 'statusUpdate' => date('Y-m-d G:i:s'), 'sourceID' => $sid]);

        $gid = $scdb->get_results("SELECT * FROM leads WHERE emailAddress = '".$email_address."' ORDER BY ID DESC", ARRAY_A)[0];	
        $inserted = $scdb->insert('status_history',['leadID' => $gid['ID'], 'status' => '1']);		
		

        //wp_mail($_POST['email_address'], "Welcome to VSS", $msg_customer);
		
		$mail = new PHPMailer(true);
        try 
        {        

            //Server settings
            //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
            $mail->isSMTP();      
            //$mail->SMTPDebug  = 3;// Send using SMTP
            $mail->Host       = 'smtp.office365.com';                    // Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
            $mail->Username   = 'jon@magn8.co.uk';                     // SMTP username
            $mail->Password   = 'Mdp120113!';                               // SMTP password
            $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
            $mail->Port       = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above



            //Recipients
            $mail->setFrom('jon@magn8.co.uk', strtoupper($companyName));
            $mail->addAddress($_POST['email_address']);     // Add a recipient             // Name is optional
            $mail->addReplyTo('jon@magn8.co.uk', strtoupper($companyName));

            // WELCOME LETTER


            // Content
            $mail->isHTML(true);                                  // Set email format to HTML
            $mail->Subject = "Welcome to " . $companyName;
            $mail->Body    = "
                <p>Hi ".$_POST['first_name'].",</p>
                <p>Thank you for trusting " . $companyName . " with your training needs, it is a responsibility we do not take lightly.</p>
                <p>A member of our team will call you from our head office number (" . $phoneNumber . ") within one business day to discuss your requirements and book you on to an Assessment Day to begin your Learning Journey with us.</p>
                <p>If you need anything in the meantime, you can contact head office on the number below.</p>
                <br><br>
                Kind regards,<br><br>Team " . $companyName . "<br><br><b>Landline:</b>&nbsp;&nbsp;&nbsp;" . $phoneNumber . "<br>
                <p><img src='https://netcom.magn8.co.uk/assets/images/" . $shortTitle . "-logo.png' alt='" . $companyName . " Logo'></p>
                <br>
                <span style='font-size:0.8em;'>The information transmitted is intended only for the person or entity to which it is addressed and may contain confidential and/or privileged material. Any unauthorised review, use, re-transmission, dissemination, copying, disclosure or other use of, or taking of any action in reliance upon this information is strictly prohibited. If you receive this message in error, please contact the sender immediately and delete the e-mail from any computer. Copyright in this e-mail and any attachments created by " . $companyName . " Ltd and belong to " . $companyName . " Ltd. Should you communicate with " . $companyName . " Ltd by e-mail, you consent to " . $companyName . " Ltd to read any such correspondence. Although the sender has taken steps to ensure that this email and attachments are free from any virus, the sender accepts no responsibility for any viruses. Before opening any attachments, recipients are responsible for checking for viruses or incompatibilities with their systems.</span></span>";

            $mail->send();
        } 
        catch (Exception $e) 
        {

        }

        $text_message = "Hi ".$_POST['first_name'].", thank you for trusting " . $companyName . " with your training needs. A member of our team will call you from our head office number (" . $phoneNumber . ") within one business day to discuss your requirements and book you on to an Assessment Day to begin your Learning Journey with us.";

        // Configure HTTP basic authorization: BasicAuth
        $config = ClickSend\Configuration::getDefaultConfiguration()
            ->setUsername('jonpenn75')
            ->setPassword('2543E303-52A0-01B9-B1CB-41130A438158');

        $apiInstance = new ClickSend\Api\SMSApi(new GuzzleHttp\Client(),$config);
        $msg = new \ClickSend\Model\SmsMessage();
        $msg->setBody($text_message); 
        $msg->setTo($_POST['contact_tel']);
        $msg->setFrom(strtoupper($shortTitle));
        $msg->setSource("sdk");

        // \ClickSend\Model\SmsMessageCollection | SmsMessageCollection model
        $sms_messages = new \ClickSend\Model\SmsMessageCollection(); 
        $sms_messages->setMessages([$msg]);
       	$result = $apiInstance->smsSendPost($sms_messages);

        $msg = "<p>Hi Guys</p><p>The there has been an Expression of Interest form completed online by ".$_POST['first_name']." ".$_POST['last_name'].".</p><p>Log into the system below to view the application and contact the potential learner.</p><p><a href='https://b2w.magn8designs.co.uk/'>https://b2w.magn8designs.co.uk/</a></p><p>Many Thanks</p><p>The website</p>";
        //wp_mail('eoi@vocationalsolutions.co.uk', "New Expression of Interest", $msg);
        header('Location: thank-you.php');
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<?php 
    get_eoi_header_top();
    get_header_end(); 
?>

<body>
    <div id="eoi_nav" style="background-color: <?php echo topbar_colour(); ?>">
        <div class="eoi-container-large">
            <div id="eoi-nav-wrapper">
                <div id="nav-logo" class="text-center text-md-left">
                    <a href="#eoi-hero">
                        <img src="../assets/images/<?php echo img_prefix();?>-logo.png" style="max-width:140px;"
                            alt="homepage">
                    </a>
                </div>

                <div id="nav-nav">
                    &nbsp;
                </div>
            </div>
        </div>
    </div>
    <section class="referralBanner row">
        <div class="col-7">
            <h1 class="referralBannerTitle"><strong>Ready to Upskill & Level Up Your Career?</strong></h1>
            <h2 class="referralBannerTitle"><strong>Your friend has led the way with Netcom's FREE digital courses. Now it's your turn to take the leap! Master in-demand skills with our industry-leading courses and land that dream job.</strong></h2>
        </div>
        <div class="col-5">
            <img src="../assets/images/referralBannerImage.png" alt="Banner Image">
        </div>
    </section>

    <?php $q = $scdb->get_results("SELECT * FROM eoi_questions ORDER BY ID ASC", ARRAY_A)[0];?>
    <section id="contact_form">
        <div class="col-12 col-md-8 offset-md-2 col-xl-6 offset-xl-3 d-block pt-md-5 text-center pb-5">
            <h2>Applicant Enquiry Form</h2>
            <p>Thank you for your interest in one of our programmes. So we can identify the most suitable programme for
                you, please complete all the fields in this form. This will help us understand what you are looking for
                and we can match you to one of the many opportunities we have.</p>
            <div class="mt-4">
                <form method="post">
                    <p class="mt-5"><b>Your Personal Details: </b></p>
                    <input type="text" class="form-control" name="first_name" placeholder="First Name" required>
                    <input type="text" class="form-control mt-3" name="last_name" placeholder="Last Name" required>
                    <input type="tel" class="form-control mt-3" name="contact_tel" placeholder="Mobile" required>
                    <input type="email" class="form-control mt-3" name="email_address" placeholder="Email" required>
                    <input type="text" class="form-control mt-3" name="address1" placeholder="Address Line 1">
                    <input type="text" class="form-control mt-3" name="postcode" placeholder="Postcode">
                    <?php $q = $scdb->get_results("SELECT * FROM eoi_questions WHERE ID = '1'", ARRAY_A)[0];?>
                    <div <?php if($q['active'] == 'N'){?>class="hidden" <?php } ?>>
                        <p class="mt-5"><b>Have you been a resident in the UK for the last 3 years? </b> <small> (or a
                                year if you reside in the London Borough) </small></p>
                        <select name="resStatus" class="form-control">
                            <option value="" selected>please select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                            <option value="Unsure">Unsure</option>
                        </select>
                    </div>
                    <?php $q = $scdb->get_results("SELECT * FROM eoi_questions WHERE ID = '2'", ARRAY_A)[0];?>
                    <div <?php if($q['active'] == 'N'){?>class="hidden" <?php } ?>>
                        <p class="mt-5"><b>Was you 19 or older on 31st Aug 2024? </b></p>
                        <select name="older19" class="form-control">
                            <option value="" selected>please select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                            <option value="Unsure">Unsure</option>
                        </select>
                    </div>
                    <?php $q = $scdb->get_results("SELECT * FROM eoi_questions WHERE ID = '3'", ARRAY_A)[0];?>
                    <div <?php if($q['active'] == 'N'){?>class="hidden" <?php } ?>>
                        <p class="mt-5"><b>Are you currently claiming a state benefit?</b> <small>(Jobseekers Allowance,
                                Universal Credit, Income Support, etc)</small></p>
                        <select name="benefits" class="form-control">
                            <option value="" selected>please select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                            <option value="Unsure">Unsure</option>
                        </select>
                    </div>
                    <?php $q = $scdb->get_results("SELECT * FROM eoi_questions WHERE ID = '4'", ARRAY_A)[0];?>
                    <div <?php if($q['active'] == 'N'){?>class="hidden" <?php } ?>>
                        <p class="mt-5"><b>What is your current employment status? </b></p>
                        <select name="empStatus" class="form-control">
                            <option value="" selected>please select...</option>
                            <option value="unemployed looking for work">unemployed looking for work</option>
                            <option value="unemployed NOT looking for work">unemployed NOT looking for work</option>
                            <option value="employed / self-employed">employed / self-employed</option>
                            <option value="economically inactive">economically inactive</option>
                        </select>
                    </div>
                    <?php $q = $scdb->get_results("SELECT * FROM eoi_questions WHERE ID = '5'", ARRAY_A)[0];?>
                    <div <?php if($q['active'] == 'N'){?>class="hidden" <?php } ?>>
                        <p class="mt-5"><b>Do you have any unspent criminal convictions (excluding driving offences)?
                            </b></p>
                        <select name="criminal" class="form-control">
                            <option value="" selected>please select...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                            <option value="Unsure">Unsure</option>
                        </select>
                    </div>
                    <?php $q = $scdb->get_results("SELECT * FROM eoi_questions WHERE ID = '6'", ARRAY_A)[0];?>
                    <div <?php if($q['active'] == 'N'){?>class="hidden" <?php } ?>>
                        <p class="mt-5"><b>Please select your preferred Training Centre: </b></p>
                        <select name="location" class="form-control">
                            <option value="" selected>please select...</option>
                            <?php 
                        $locations = $scdb->get_results("SELECT * FROM locations WHERE active = '1' ORDER BY location ASC");
                        foreach($locations as $location){?>
                            <option value="<?php echo $location->ID;?>"><?php echo $location->location;?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <?php $q = $scdb->get_results("SELECT * FROM eoi_questions WHERE ID = '7'", ARRAY_A)[0];?>
                    <div <?php if($q['active'] == 'N'){?>class="hidden" <?php } ?>>
                        <p class="mt-5"><b>Please select programme(s) of interest from the list below: </b></p>
                        <div class="d-md-flex flex-wrap">
                            <?php 
                    $programmes = $scdb->get_results("SELECT * FROM programmes WHERE active = '1' ORDER BY programme ASC");
                    foreach($programmes as $programme){?>
                            <div class="col-12 col-md-6 col-lg-4 d-flex no-block align-items-center mt-3">
                                <input type="checkbox" value="<?php echo $programme->ID;?>" name="programme[]"
                                    class="jp-tick">
                                <div class="ml-4"><?php echo $programme->programme;?></div>
                            </div>

                            <?php } ?>
                        </div>
                    </div>
                    <?php if($st == 1){?>
                    <p class="mt-5"><b class="text-danger">Official Use Only</b><br>To be kept informed of this
                        learner's progress, add your email address here.</p>
                    <input type="email" class="form-control mt-3" name="ref_email_address"
                        placeholder="Referral Partner Email" required>
                    <input type="text" class="form-control mt-3" name="ref_location" placeholder="Referral Location"
                        required>
                    <?php } ?>
                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-lg btn-info mt-4"
                            style="background-color:<?php echo header_colour() ?>;border-color:<?php echo header_colour() ?>;color:<?php echo text_colour();?>"
                            value="contactForm" name="contactForm">Submit Application</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <?php get_eoi_footer(); ?>
    <script>
    AOS.init();
    </script>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
        integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous">
    </script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
        integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
    </script>
</body>

<link rel="stylesheet" type="text/css"
    href="https://cdn.jsdelivr.net/npm/cookieconsent@3/build/cookieconsent.min.css" />
<script src="https://cdn.jsdelivr.net/npm/cookieconsent@3/build/cookieconsent.min.js" data-cfasync="false"></script>
<script>
window.addEventListener("load", function() {
    window.cookieconsent.initialise({
        "palette": {
            "popup": {
                "background": "#f5f5f5"
            },
            "button": {
                "background": "#302e47",
                "text": "#ffffff"
            }
        },
        "theme": "classic",
        "content": {
            "dismiss": "Accept",
            "link": "Privacy Policy",
            "href": "privacy-policy"
        }
    })
});
</script>

<script>
$("[data-toggle=tooltip").tooltip();
</script>

</html>