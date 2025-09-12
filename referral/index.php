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
        $referral = isset($_POST['referral']) ? addslashes($_POST['referral']) : "";
		$sid = isset($sid) ? $sid : "";

		$referralEmail = isset($_POST['ref_email_address']) ? $_POST['ref_email_address'] : '';
		$referralLocation = isset($_POST['ref_location']) ? $_POST['ref_location'] : '';
		
        $referredBy = $scdb->get_var("SELECT ID FROM leads WHERE referralCode = '" . $referral . "';");

        $inserted = $scdb->insert('leads',
        [
            'firstName' => $first_name, 
            'lastName' => $last_name, 
            'emailAddress' => $email_address, 
            'tel' => $contact_tel, 
            'address1' => $address1, 
            'postcode' => $postcode, 
            'referredBy' => $referredBy,
            'status' => '1', 
            'statusUpdate' => date('Y-m-d G:i:s')
        ]);

        $gid = $scdb->getInsert_id();
        $inserted = $scdb->insert('status_history',
        [
            'leadID' => $gid['ID'], 
            'status' => '1'
        ]);		
		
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
        <div class="col-6 d-flex flex-column justify-content-center">
            <h1 class="referralBannerTitle"><strong>Ready to Upskill & Level Up Your Career?</strong></h1>
            <h3 class="referralBannerText">Your friend has led the way with Netcom's FREE digital courses. Now it's your turn to take the leap! Master in-demand skills with our industry-leading courses and land that dream job.</h3>
        </div>
        <div class="col-6 d-flex justify-content-center pt-4">
            <img src="../assets/images/referralBannerImage.png" alt="Banner Image">
        </div>
    </section>

    <section>
        <div class="row justify-content-center">
            <div class="referralSectionTitle">Why choose us?</div>
        </div>
        <div class="row mt-5">
            <div class="col-5 d-flex justify-content-end">
                <img src="../assets/images/referralSectionImage.png" alt="Banner Image">
            </div>
            <div class="col-4 ml-5">
                <h3 class="mt-5"><strong>It's a team effort:</strong></h3>
                <h5>We believe in learning alongside others. Your friend's referral shows they believe in you, and we're here to support you both.</h5>
                <h3 class="mt-5"><strong>Skills for the future:</strong></h3>
                <h5>With our government funded courses, we equip you with the most sought-after tech skills, ensuring your career stays relevant and rewarding.</h5>
                <h3 class="mt-5"><strong>Inclusive and supportive:</strong></h3>
                <h5>Our community welcomes everyone, regardless of background or experience. You'll find mentors, peers, and advisors to guide you every step of the way.</h5>
            </div>
        </div>
    </section>

    <section class="referralBanner">
        <div class="row justify-content-center">
            <div class="referralSectionTitle titleWhite">Here's What Happens Next</div>
        </div>
        <div class="row">
            <div class="col-2"></div>
            <div class="col-4 mx-5">
                <h3 class="mt-5"><strong>Step 1 - Fill out this form:</strong></h3>
                <h5>Let us know you're ready to take the plunge!</h5>
                <h3 class="mt-5"><strong>Step 2 - Connect with our team:</strong></h3>
                <h5>Our friendly advisors will be in touch to answer your questions and guide you through the process.</h5>
                <h3 class="mt-5"><strong>Step 3 - Choose your path:</strong></h3>
                <h5>Explore our diverse course options and find the perfect fit for your goals.</h5>
                <h3 class="mt-5"><strong>Step 4 - Get started:</strong></h3>
                <h5 class="mb-5">You'll have the chance to discuss and find out more about our courses. You can choose to start your application whenever you're ready.</h5>
            </div>
            <div class="col-4 d-flex justify-content-start">
                <img src="../assets/images/referralSectionImage2.png" alt="Banner Image">
            </div>
        </div>
    </section>

    <?php 
        $q = $scdb->get_results("SELECT * FROM eoi_questions ORDER BY ID ASC", ARRAY_A)[0];
    ?>
    <section id="contact_form">
        <div class="col-12 col-md-8 offset-md-2 col-xl-6 offset-xl-3 d-block pt-md-5 text-center pb-5">
            <div class="row justify-content-center">
                <div class="referralSectionTitle">Accept Your Invitation</div>
            </div>
            <h5>Fill out this quick form and get ready to transform your career.</h5>
            <div class="mt-4">
                <form method="post">
                    <h5 class="mt-5"><b>Your Details: </b></h5>
                    <input type="text" class="form-control" name="first_name" placeholder="First Name" required>
                    <input type="text" class="form-control mt-3" name="last_name" placeholder="Last Name" required>
                    <input type="tel" class="form-control mt-3" name="contact_tel" placeholder="Mobile" required>
                    <input type="email" class="form-control mt-3" name="email_address" placeholder="Email" required>
                    <input type="text" class="form-control mt-3" name="address1" placeholder="Address Line 1">
                    <input type="text" class="form-control mt-3" name="postcode" placeholder="Postcode">
                    <input type="text" class="form-control mt-3" name="referral" placeholder="E.G. 1234567890">
                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-lg btn-info mt-4" style="background-color:<?php echo header_colour() ?>;border-color:<?php echo header_colour() ?>;color:<?php echo text_colour();?>" value="contactForm" name="contactForm">Submit Application</button>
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