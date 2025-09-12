<?php

use ClickSend\Model\SmsMessage;
use ClickSend\Model\SmsMessageCollection;
use PHPMailer\PHPMailer\PHPMailer;

function site_url($path = NULL)
{
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'adminURL'") . $path;
}

function site_name()
{
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'siteName'");
}
function get_upload_topbar()
{
    require_once PATH . "/templates/partial/upload-topbar.php";
}

function img_prefix()
{
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'imgPrefix'");
}

function company_name()
{
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'companyName'");
}

function header_colour()
{
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'headerColour'");
}

function secondary_colour()
{
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'secondaryColour'");
}

function topbar_colour()
{
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'topbarColour'");
}

function text_colour()
{
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'textColour'");
}

function section_colour()
{
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'sectioncolour'");
}

function from_email()
{
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'fromEmail'");
}
function email_password()
{
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'emailPassword'");
}
function phone_number()
{
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'phone'");
}

function clicksend_username()
{
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clicksendUsername'");
}

function clicksend_password()
{
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clicksendPassword'");
}

function clicksend_bulk_username()
{
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clicksendBulkUsername'");
}

function clicksend_bulk_password()
{
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clicksendBulkPassword'");
}

function formatNumber($number)
{
    $formattedNumber = str_replace(" ", "", $number);
    $formattedNumber = str_replace("-", "", $formattedNumber);
    $formattedNumber = preg_replace('/^\x{FEFF}/u', '', $formattedNumber);

    $twelveDigitLandlines =
        [
            "+441387",
            "+44152",
            "+44153",
            "+44169",
            "+44176",
            "+44194",

            "441387",
            "44152",
            "44153",
            "44169",
            "44176",
            "44194",

            "1387",
            "152",
            "153",
            "169",
            "176",
            "194"
        ];

    $isTwelve = 0;
    foreach ($twelveDigitLandlines as $start) {
        if (strpos($number, $start) === 0) {
            $isTwelve = 1;
            break;
        }
    }

    if (substr($formattedNumber, 0, 1) == "0" && strlen($formattedNumber) == (11 - $isTwelve)) {
        $formattedNumber = "+44" . substr($formattedNumber, 1);
    } else if ((substr($formattedNumber, 0, 1) == "+" || IntlChar::isalpha(substr($formattedNumber, 0, 1))) && (strlen($formattedNumber) == (13 - $isTwelve))) {
        return $formattedNumber;
    } else if (substr($formattedNumber, 0, 2) == "44" && strlen($formattedNumber) == (12 - $isTwelve)) {
        $formattedNumber = "+" . $formattedNumber;
    } else {
        $formattedNumber = "+44" . $formattedNumber;
    }
    return $formattedNumber;
}

function legaliseNumber($number)
{
    $formattedNumber = str_replace(" ", "", $number);
    $formattedNumber = str_replace("-", "", $formattedNumber);
    $formattedNumber = preg_replace('/^\x{FEFF}/u', '', $formattedNumber);
    $formattedNumber = str_replace("+44", "0", $formattedNumber);

    return $formattedNumber;
}

function clicksend_number()
{
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clicksendNumber'");
}

function redirect($path, $internal = True)
{
    $url = $internal ? site_url($path) : $path;
    header("Location: $url");
}

function get_header_top($header = NULL)
{
    $file = $header == NULL ? 'header-top' : 'header-top-' . $header;
    require_once PATH . "/templates/global/$file.php";
}

function get_header_end($header = NULL)
{
    $file = $header == NULL ? 'header-end' : 'header-end-' . $header;
    require_once PATH . "/templates/global/$file.php";
}

function get_footer($footer = NULL)
{
    $file = $footer == NULL ? 'footer' : 'footer-' . $footer;
    require_once PATH . "/templates/global/$file.php";
}

function get_topbar($topbar = NULL)
{
    $file = $topbar == NULL ? 'topbar' : 'topbar-' . $topbar;
    require_once PATH . "/templates/global/$file.php";
}

function get_eoi_header_top($header = NULL)
{
    $file = $header == NULL ? 'eoi-header-top' : 'eoi-header-top-' . $header;
    require_once PATH . "/templates/global/$file.php";
}

function get_eoi_footer($footer = NULL)
{
    $file = $footer == NULL ? 'eoi-footer' : 'eoi-footer-' . $footer;
    require_once PATH . "/templates/global/$file.php";
}

function get_leftbar($leftbar = NULL)
{
    $file = $leftbar == NULL ? 'left-sidebar' : 'left-sidebar-' . $leftbar;
    require_once PATH . "/templates/global/$file.php";
}

function get_support()
{
    require_once PATH . "/templates/global/support-overlay.php";
}

function getEPSModule($id = NULL)
{
    global $scdb;
    $cusref = $id ? $id : getCAID();
    $ca = $scdb->get_results("SELECT * FROM eps_modules WHERE ID = $cusref", ARRAY_A)[0];
    return is_array($ca) ? $ca : False;
}

function getEPSCourse($id = NULL)
{
    global $scdb;
    $cusref = $id ? $id : getCCID();
    $cc = $scdb->get_results("SELECT * FROM eps_courses WHERE ID = $cusref", ARRAY_A)[0];
    return is_array($cc) ? $cc : False;
}

function calc_breadcrumbs($uri, $get, $title)
{
    $fileName = str_replace(".php", "", end(explode("/", $uri)));
    $originPages = [
        "index",
        "our-courses",
        "all-status-report",
        "all-stage",
        "all-source-report",
        "learner-report",
        "funders",
        "our-courses",
        "our-aims",
        "all-aims",
        "employers",
        "job-board",
        "job-centres",
        "latest-learners",
        "upload-learner-csv",
        "prepare-for-ilr",
        "learners-on-ilr",
        "remove-from-ilr",
        "removed-from-ilr",
        "ilr-downloads",
        "view-users",
        "view-accounts",
        "system-status",
        "eoi-settings",
        "message-centre",
        "venues",
        "system-settings",
        "support",
        "edit-demo",
        "commercial-aims",
        "commercial-courses",
        "commercial-tasks",
        "resource-center",
        "report-dashboard",
        "absent-report",
        "recruiting",
        "marketing-message-centre",
        "view-conversations",
        "sms-overview"
    ];

    $onboardingPages = [
        "assessment-contact-details",
        "assessment-address",
        "assessment-residence-eligibility",
        "assessment-emergency-contact",
        "assessment-criminal-convictions",
        "assessment-qualification-plan",
        "assessment-employment-details",
        "assessment-recruiter-declaration",
        "assessment-employment",
        "assessment-employed",
        "assessment-unemployed",
        "assessment-personal-goals",
        "assessment-prior-attainments",
        "assessment-equal-opportunities",
        "assessment-access-restriction",
        "assessment-lldd-health-concerns",
        "assessment-declaration"
    ];

    $ignorePages = [
        "get-learner",
        "init-assessment",
        "reset-demo",
        "get-funder"
    ];

    $history = isset($_SESSION['crumbHistory']) ? $_SESSION['crumbHistory'] : [];
    $display = isset($_SESSION['crumbDisplay']) ? $_SESSION['crumbDisplay'] : [];
    $IDs = isset($_SESSION['crumbIDs']) ? $_SESSION['crumbIDs'] : [];

    if (!in_array($fileName, $ignorePages)) {
        if (in_array($fileName, $originPages)) {
            //is origin page, reset breadcrumbs
            $history = [$fileName];
            $display = [stripslashes($title)];
            $IDs = [""];
        } else {
            //is not origin page
            if (in_array($fileName, $onboardingPages)) {
                if (!in_array(end($history), $onboardingPages)) {
                    //this page is the first onboarding page in a row
                    array_push($history, $fileName);
                    array_push($display, stripslashes($title));
                    array_push($IDs, format_get($get)); //also add any id requirements
                }
            } else if (in_array($fileName, $history)) {
                //this page is already in the heirarchy and should be at the end of the breadcrumbs
                $pos = array_search($fileName, $history) + 1;
                $history = array_slice($history, 0, $pos);
                $display = array_slice($display, 0, $pos);
                $IDs = array_slice($IDs, 0, $pos);
            } else {
                //this page is deeper in the heirarchy and should be added to breadcrumbs
                array_push($history, $fileName);
                array_push($display, stripslashes($title));
                array_push($IDs, format_get($get)); //also add any id requirements
            }
        }
    }

    $_SESSION['crumbHistory'] = $history;
    $_SESSION['crumbDisplay'] = $display;
    $_SESSION['crumbIDs'] = $IDs;

    // Pass the original title to paint_breadcrumbs for display control
    echo paint_breadcrumbs($history, $display, $IDs, $title);
}


function format_get($get)
{
    $keys = array_keys($get);
    $values = array_values($get);
    $getString = "";
    for ($i = 0; $i < count($get); $i++) {
        $getString .= $getString == "" ? "?" : "&";
        $getString .= $keys[$i] . "=" . $values[$i];
    }

    return $getString;
}

function paint_breadcrumbs($history, $display, $IDs, $original_title = "")
{
    // Determine if we should show the title based on whether original_title is empty
    $showTitle = !empty($original_title);

    $breadcrumbHeader = "
    <div class='row page-titles'>
        <!--- BREADCUMBS --->
        <div class='col-12 row ml-0'>";

    // Only include the title div if showTitle is true
    if ($showTitle) {
        $breadcrumbHeader .= "
            <div class='col-md-5 align-self-center'>
                <h2 class='text-themecolor w600'><b>" . end($display) . "</b></h2>
            </div>
            <div class='col-md-7 align-self-center text-right'>";
    } else {
        // If no title, use full width for breadcrumbs
        $breadcrumbHeader .= "
            <div class='col-md-12 align-self-center text-right'>";
    }

    $breadcrumbHeader .= "
                <div class='d-flex justify-content-end align-items-center'>
                    <ol class='breadcrumb'>";

    $breadcrumbs = "";
    for ($i = 0; $i < count($history); $i++) {
        if ($i == count($history) - 1) {
            $breadcrumbs .= "<li class='breadcrumb-item active'>" . $display[$i] . "</li>";
        } else {
            $breadcrumbs .= "<li class='breadcrumb-item'><a href='" . $history[$i] . ".php" . $IDs[$i] . "'>" . $display[$i] . "</a></li>";
        }
    }

    $breadcrumbs .= "</ol>";
    return $breadcrumbHeader . $breadcrumbs;
}

function bread_button($title, $link, $icon = "")
{
    if ($icon == "") {
        $button = "<a href='" . $link . "'><button type='button' class='btn btn-info d-none d-lg-block m-l-15'>" . $title . "</button></a>";
    } else {
        $button = "<a href='" . $link . "'><button type='button' class='btn btn-info d-none d-lg-block m-l-15'><i class='fas " . $icon . "'></i> " . $title . "</button></a>";
    }
    echo $button;
}

function close_breadcrumbs()
{
    $breadcrumbFooter = "
                </div>
            </div>
        </div>
    </div>";
    echo $breadcrumbFooter;
}

function getPrisonAim($id = NULL)
{
    global $scdb;
    $cusref = $id ? $id : getCAID();
    $ca = $scdb->get_results("SELECT * FROM prison_aims WHERE ID = $cusref", ARRAY_A)[0];
    return is_array($ca) ? $ca : False;
}
function areYouSureAboutThat($message = '')
{
    echo "<script>
        $(document).ready(function() {
            var deleteLink = '';
            $('.delete-confirm').on('click', function(e) {
                e.preventDefault();
                deleteLink = $(this).closest('a').attr('href');
                $('#deleteMessage').text('" . addslashes($message) . "');
                $('#deleteConfirmModal').modal('show');
            });

            $('#confirmDeleteButton').on('click', function() {
                window.location.href = deleteLink;
            });
        });
    </script>";
}
function getPrisonCourse($id = NULL)
{
    global $scdb;
    $cusref = $id ? $id : getCCID();
    $cc = $scdb->get_results("SELECT * FROM prison_courses WHERE ID = $cusref", ARRAY_A)[0];
    return is_array($cc) ? $cc : False;
}

function get_breadcrumbs($title = NULL, $structure = array(), $buttonStructure = array())
{
    $breadcrumbHeader = "
    <div class='row page-titles'>
        <!--- BREADCUMBS --->
        <div class='col-md-5 align-self-center'>
            <h2 class='text-themecolor w600'><b>" . $title . "</b></h2>
        </div>
        <div class='col-md-7 align-self-center text-right'>
            <div class='d-flex justify-content-end align-items-center'>
                <ol class='breadcrumb'>";
    $breadcrumbFooter = "
            </div>
        </div>
    </div>";
    $breadcrumbs = "";
    for ($i = 0; $i < count($structure); $i++) {
        $breadcrumb = explode("=", $structure[$i], 2);
        if ($i == count($structure) - 1) {
            $breadcrumbs .= "<li class='breadcrumb-item active'>" . $breadcrumb[0] . "</li>";
        } else {
            $breadcrumbs .= "<li class='breadcrumb-item'><a href='" . $breadcrumb[1] . "'>" . $breadcrumb[0] . "</a></li>";
        }
    }
    $buttons = "</ol>";
    for ($i = 0; $i < count($buttonStructure); $i++) {
        $button = explode("=", $buttonStructure[$i], 3);
        $buttons .= "<a href='" . $button[2] . "'><button type='button' class='btn btn-info d-none d-lg-block m-l-15'><i class='fas " . $button[1] . "'></i> " . $button[0] . "</button></a>";
    }
    return $breadcrumbHeader . $breadcrumbs . $buttons . $breadcrumbFooter;
}

function get_asset_dir()
{
    return get_template_directory() . '/simply/assets';
}

function get_asset_url()
{
    return get_template_directory_uri() . '/simply/assets';
}

function get_style_dir()
{
    return get_asset_dir() . '/styles/css';
}

function get_script_dir()
{
    return get_asset_dir() . '/scripts';
}

function get_img_dir()
{
    return get_asset_dir() . '/simply/assets/images';
}

function get_style_url()
{
    return get_asset_url() . '/styles/css';
}

function get_script_url()
{
    return get_asset_url() . '/scripts';
}

function get_img_url()
{
    return get_asset_url() . '/simply/assets/images';
}

function get_style_uri($file)
{
    return get_style_url() . '/' . $file . '.css?v=' . filemtime(get_style_dir() . '/' . $file . '.css');
}

function get_script_uri($file)
{
    return get_script_url() . '/' . $file . '.js';
}

function get_img_uri($file)
{
    return get_img_url() . '/' . $file;
}

function style($file)
{
    echo get_style_uri($file);
}

function script($file)
{
    echo get_script_uri($file);
}

function get_img($file)
{
    return get_img_uri($file) . '?v=' . filemtime(get_img_dir() . '/' . $file);
}

function img($file, $class = '', $data = [], $id = '')
{
    $dataString = '';
    $idString = "id='$id'";
    foreach ($data as $k => $v) {
        $dataString .= ' data-' . $k . '="' . $v . '"';
    }
    echo "<img src='" . get_img($file) . "' $class $idString $dataString>" . PHP_EOL;
}

function esc_sql($data)
{
    global $scdb;
    return $scdb->_escape($data);
}

// Templates
function template($file)
{
    require_once get_template_directory() . '/templates/' . $file . '.php';
}

function clean($data)
{
    $data = htmlspecialchars($data);
    $data = stripslashes($data);
    $data = trim($data);
    return $data;
}

function getCID()
{
    return $_SESSION['cid'] ? $_SESSION['cid'] : False;
}
function getCAID()
{
    return $_SESSION['caid'] ? $_SESSION['caid'] : False;
}
function getCCID()
{
    return $_SESSION['ccid'] ? $_SESSION['ccid'] : False;
}
function getVID()
{
    return $_SESSION['vid'] ? $_SESSION['vid'] : False;
}
function getFID()
{
    return $_SESSION['fid'] ? $_SESSION['fid'] : False;
}

function getStatus()
{
    return $_SESSION['s'] ? $_SESSION['s'] : False;
}

function getCustomer($id = NULL)
{
    global $scdb;
    $cusref = $id ? $id : getCID();
    $cus = $scdb->get_results("SELECT * FROM leads WHERE ID = $cusref", ARRAY_A)[0];
    return is_array($cus) ? $cus : False;
}
function getVenue($id = NULL)
{
    global $scdb;
    $cusref = $id ? $id : getVID();
    $ven = $scdb->get_results("SELECT * FROM venues WHERE ID = $cusref", ARRAY_A)[0];
    return is_array($ven) ? $ven : False;
}

function getFunder($id = NULL)
{
    global $scdb;
    $fid = $id ? $id : getFID();
    $fun = $scdb->get_results("SELECT * FROM funders WHERE ID = $fid", ARRAY_A)[0];
    return is_array($fun) ? $fun : False;
}

function getAssessment($id = NULL)
{
    global $scdb;
    $aid = $id ? $id : False;
    $ass = $scdb->get_results("SELECT * FROM assessments WHERE leadID = $aid", ARRAY_A)[0];
    return is_array($ass) ? $ass : False;
}

function getTitle($id = NULL)
{
    global $scdb;
    $tid = $id ? $id : False;
    $title = $scdb->get_results("SELECT * FROM titles WHERE ID = $tid", ARRAY_A)[0];
    return is_array($title) ? $title : False;
}

function getFICustomer($id = NULL)
{
    global $scdb;
    $cusref = $id ? $id : getCID();
    $cus = $scdb->get_results("SELECT * FROM fi_customer WHERE ID = $cusref", ARRAY_A)[0];
    return is_array($cus) ? $cus : False;
}

function getCompany($id = NULL)
{
    global $scdb;
    $cusref = $id ? $id : getCID();
    $comp = $scdb->get_results("SELECT * FROM company WHERE custID = $cusref", ARRAY_A)[0];
    return is_array($comp) ? $comp : False;
}
function getComAim($id = NULL)
{
    global $scdb;
    $cusref = $id ? $id : getCAID();
    $ca = $scdb->get_results("SELECT * FROM commercial_aims WHERE ID = $cusref", ARRAY_A)[0];
    return is_array($ca) ? $ca : False;
}
function getComCourse($id = NULL)
{
    global $scdb;
    $cusref = $id ? $id : getCCID();
    $cc = $scdb->get_results("SELECT * FROM commercial_courses WHERE ID = $cusref", ARRAY_A)[0];
    return is_array($cc) ? $cc : False;
}

function esc_sql_clean($str)
{
    return str_replace('\\', '', esc_sql($str));
}

function script_url($script = NULL)
{
    return SCRIPT_URL . $script;
}

function random_str(
    $length = 16,
    $keyspace = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'
) {
    $str = '';
    $max = mb_strlen($keyspace, '8bit') - 1;
    if ($max < 1) {
        throw new Exception('$keyspace must be at least two characters long');
    }
    for ($i = 0; $i < $length; ++$i) {
        $str .= $keyspace[random_int(0, $max)];
    }
    return $str;
}

function send_email_to($learnerID, $subject, $emailContent)
{
    $emCopy = $emailContent;

    $cus = getCustomer($learnerID);

    if (!$cus) return;

    $firstname = $cus['firstName'];
    $fullname = $cus['firstName'] . " " . $cus['lastName'];

    $companyName = company_name();
    $phoneNumber = phone_number();
    $shortTitle = img_prefix();


    $emCopy = str_replace("%firstname%", $firstname, $emCopy);
    $emCopy = str_replace("%fullname%", $fullname, $emCopy);

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.office365.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'jon@magn8.co.uk';
        $mail->Password   = 'Mdp120113!';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('jon@magn8.co.uk', 'Netcom');
        $mail->addAddress($cus['emailAddress']);
        $mail->addReplyTo('jon@magn8.co.uk', 'Netcom');

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = "<span style='font-family: Helvetica, Arial;font-size:14px'>" .  $emCopy .
            "Kind regards,<br><br>Team " . $companyName . "<br><br><b>Landline:</b>&nbsp;&nbsp;&nbsp;" . $phoneNumber . "<br>
        <p><img src='https://" . $shortTitle . ".magn8.co.uk/assets/images/" . $shortTitle . "-logo.png' alt='" . $companyName . " Logo'></p>
        <br>
        <span style='font-size:0.8em;'>The information transmitted is intended only for the person or entity to which it is addressed and may contain confidential and/or privileged material. Any unauthorised review, use, re-transmission, dissemination, copying, disclosure or other use of, or taking of any action in reliance upon this information is strictly prohibited. If you receive this message in error, please contact the sender immediately and delete the e-mail from any computer. Copyright in this e-mail and any attachments created by " . $companyName . " Ltd and belong to " . $companyName . " Ltd. Should you communicate with " . $companyName . " Ltd by e-mail, you consent to " . $companyName . " Ltd to read any such correspondence. Although the sender has taken steps to ensure that this email and attachments are free from any virus, the sender accepts no responsibility for any viruses. Before opening any attachments, recipients are responsible for checking for viruses or incompatibilities with their systems.</span></span>";

        $mail->send();
    } catch (Exception $e) {
        var_dump($e);
        return false;
    }

    return true;
}

function send_templated_email_to($learnerID, $templateID)
{

    global $scdb, $auid;

    $email = $scdb->get_results("SELECT * FROM emails WHERE ID = '" . $templateID . "'", ARRAY_A)[0];
    $cus = getCustomer($learnerID);

    if (!$email || !$cus) return;

    send_email_to($learnerID, $email['subject'], $email['emailContent']);


    $scdb->insert('email_send', ['leadID' => $cus['ID'], 'emailID' => $templateID, 'agentID' => $auid]);
    $scdb->insert('learner_history', ['leadID' => $cus['ID'], 'action' => "Templated email with subject - " . $email['subject'] . " - sent via the contact tools.", 'userID' => $auid]);
}

function send_sms_to($learnerID, $smsContent)
{
    $cus = getCustomer($learnerID);

    if (!$cus) return;

    $config = ClickSend\Configuration::getDefaultConfiguration()
        ->setUsername('jonpenn75')
        ->setPassword('2543E303-52A0-01B9-B1CB-41130A438158');

    $apiInstance = new ClickSend\Api\SMSApi(new GuzzleHttp\Client(), $config);
    $msg = new SmsMessage();

    $firstname = $cus['firstName'];
    $fullname = $cus['firstName'] . " " . $cus['lastName'];

    $emCopy = str_replace("%firstname%", $firstname, $smsContent);
    $emCopy = str_replace("%fullname%", $fullname, $emCopy);

    $msg->setBody($emCopy);
    $msg->setTo($cus['tel']);
    $msg->setFrom("VSS");
    $msg->setSource("sdk");

    $sms_messages = new SmsMessageCollection();
    $sms_messages->setMessages([$msg]);
    $result = $apiInstance->smsSendPost($sms_messages);

    global $scdb, $auid;

    $inserted = $scdb->insert('learner_history', ['leadID' => $cus['ID'], 'action' => "Sent SMS Message - " . $smsContent . " - sent via the contact tools.", 'userID' => $auid]);
}
function send_email_and_sms($learnerID, $emailSubject, $emailContent, $smsContent)
{
    send_email_to($learnerID, $emailSubject, $emailContent);
    send_sms_to($learnerID, $smsContent);
}

function nationality_select($value = null)
{
    $nationalities = [
        'afghan',
        'albanian',
        'algerian',
        'american',
        'andorran',
        'angolan',
        'antiguans',
        'argentinean',
        'armenian',
        'australian',
        'austrian',
        'azerbaijani',
        'bahamian',
        'bahraini',
        'bangladeshi',
        'barbadian',
        'barbudans',
        'batswana',
        'belarusian',
        'belgian',
        'belizean',
        'beninese',
        'bhutanese',
        'bolivian',
        'bosnian',
        'brazilian',
        'british',
        'bruneian',
        'bulgarian',
        'burkinabe',
        'burmese',
        'burundian',
        'cambodian',
        'cameroonian',
        'canadian',
        'cape verdean',
        'central african',
        'chadian',
        'chilean',
        'chinese',
        'colombian',
        'comoran',
        'congolese',
        'costa rican',
        'croatian',
        'cuban',
        'cypriot',
        'czech',
        'danish',
        'djibouti',
        'dominican',
        'dutch',
        'east timorese',
        'ecuadorean',
        'egyptian',
        'emirian',
        'equatorial guinean',
        'eritrean',
        'estonian',
        'ethiopian',
        'fijian',
        'filipino',
        'finnish',
        'french',
        'gabonese',
        'gambian',
        'georgian',
        'german',
        'ghanaian',
        'greek',
        'grenadian',
        'guatemalan',
        'guinea-bissauan',
        'guinean',
        'guyanese',
        'haitian',
        'herzegovinian',
        'honduran',
        'hungarian',
        'icelander',
        'indian',
        'indonesian',
        'iranian',
        'iraqi',
        'irish',
        'israeli',
        'italian',
        'ivorian',
        'jamaican',
        'japanese',
        'jordanian',
        'kazakhstani',
        'kenyan',
        'kittian and nevisian',
        'kuwaiti',
        'kyrgyz',
        'laotian',
        'latvian',
        'lebanese',
        'liberian',
        'libyan',
        'liechtensteiner',
        'lithuanian',
        'luxembourger',
        'macedonian',
        'malagasy',
        'malawian',
        'malaysian',
        'maldivan',
        'malian',
        'maltese',
        'marshallese',
        'mauritanian',
        'mauritian',
        'mexican',
        'micronesian',
        'moldovan',
        'monacan',
        'mongolian',
        'moroccan',
        'mosotho',
        'motswana',
        'mozambican',
        'namibian',
        'nauruan',
        'nepalese',
        'new zealander',
        'ni-vanuatu',
        'nicaraguan',
        'nigerian',
        'north korean',
        'northern irish',
        'norwegian',
        'omani',
        'pakistani',
        'palauan',
        'panamanian',
        'papua new guinean',
        'paraguayan',
        'peruvian',
        'polish',
        'portuguese',
        'qatari',
        'romanian',
        'russian',
        'rwandan',
        'saint lucian',
        'salvadoran',
        'samoan',
        'san marinese',
        'sao tomean',
        'saudi',
        'scottish',
        'senegalese',
        'serbian',
        'seychellois',
        'sierra leonean',
        'singaporean',
        'slovakian',
        'slovenian',
        'solomon islander',
        'somali',
        'south african',
        'south korean',
        'spanish',
        'sri lankan',
        'sudanese',
        'surinamer',
        'swazi',
        'swedish',
        'swiss',
        'syrian',
        'taiwanese',
        'tajik',
        'tanzanian',
        'thai',
        'togolese',
        'tongan',
        'trinidadian or tobagonian',
        'tunisian',
        'turkish',
        'tuvaluan',
        'ugandan',
        'ukrainian',
        'uruguayan',
        'uzbekistani',
        'venezuelan',
        'vietnamese',
        'welsh',
        'yemenite',
        'zambian',
        'zimbabwean'
    ];

    foreach ($nationalities as $nationality) {
        echo "<option value='$nationality' " . ($value == $nationality ? 'selected' : '') . ">" . ucwords($nationality) . "</option>";
    }
}

function array_column_custom($array, $key)
{
    $result = [];
    foreach ($array as $item) {
        if (isset($item[$key])) {
            $result[$item[$key]] = $item;
        }
    }
    return $result;
}


function sendEOILearnerEmailAndText($learnerID)
{
    global $scdb;
    $companyName = company_name();
    $phoneNumber = phone_number();
    $shortTitle = img_prefix();
    $learner = $scdb->get_row("SELECT * FROM leads WHERE ID = " . $learnerID);

    $lid = $learnerID;
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $check = random_int(1, 13);
    $length = strlen($lid);
    $token = '' . $length;
    for ($i = 0; $i < 12; $i++) {
        $token .= $characters[random_int(0, $charactersLength - 1)];
    }
    $token .= dechex($check);
    $link = substr_replace($token, $lid, $check, 0);

    $insertSecLink = $scdb->query("UPDATE leads SET seclink = '" . $link . "' WHERE ID = '" . $lid . "';");
    $fullLink = "https://" . $companyName . ".magn8.co.uk/online/online-contact-details.php?id=" . $link;

    //wp_mail($_POST['email_address'], "Welcome to VSS", $msg_customer);

    $mail = new PHPMailer(true);
    try {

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
        $mail->addAddress($learner->emailAddress);     // Add a recipient             // Name is optional
        $mail->addReplyTo('jon@magn8.co.uk', strtoupper($companyName));

        // WELCOME LETTER


        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = "Welcome to " . $companyName;
        $mail->Body    = "
        <p>Hi " . $learner->firstName . ",</p>
        <p>Thank you for trusting " . $companyName . " with your training needs, it is a responsibility we do not take lightly.</p>
        <p>A member of our team will call you from our head office number (" . $phoneNumber . ") within one business day to discuss your requirements and book you on to an Assessment Day to begin your Learning Journey with us.</p>
        <p>In the meantime, please fill out the form below with as much information as possible, completing this form will speed up your induction and get you on your course quicker.</p>
        <a href=" . $fullLink . ">Onboarding Form</a>
        <br><br>
       Kind regards,<br><br>Team " . $companyName . "<br><br><b>Landline:</b>&nbsp;&nbsp;&nbsp;" . $phoneNumber . "<br>
        <p><img src='https://" . $shortTitle . ".magn8.co.uk/assets/images/" . $shortTitle . "-logo.png' alt='" . $companyName . " Logo'></p>
        <br>
        <span style='font-size:0.8em;'>The information transmitted is intended only for the person or entity to which it is addressed and may contain confidential and/or privileged material. Any unauthorised review, use, re-transmission, dissemination, copying, disclosure or other use of, or taking of any action in reliance upon this information is strictly prohibited. If you receive this message in error, please contact the sender immediately and delete the e-mail from any computer. Copyright in this e-mail and any attachments created by " . $companyName . " Ltd and belong to " . $companyName . " Ltd. Should you communicate with " . $companyName . " Ltd by e-mail, you consent to " . $companyName . " Ltd to read any such correspondence. Although the sender has taken steps to ensure that this email and attachments are free from any virus, the sender accepts no responsibility for any viruses. Before opening any attachments, recipients are responsible for checking for viruses or incompatibilities with their systems.</span></span>";

        $mail->send();
    } catch (Exception $e) {
    }

    $text_message = "Hi " . $learner->firstName . ", thank you for trusting " . $companyName . " with your training needs. 
    A member of our team will call you from our head office number (" . $phoneNumber . ") 
    within one business day to discuss your requirements and book you on to an Assessment Day to begin your Learning Journey with us.
    In the meantime, please fill out the form below with as much information as possible, completing this form will speed up your induction and get you on your course quicker.
    Onboarding Form: " . $fullLink;

    // Configure HTTP basic authorization: BasicAuth
    $config = ClickSend\Configuration::getDefaultConfiguration()
        ->setUsername('jonpenn75')
        ->setPassword('2543E303-52A0-01B9-B1CB-41130A438158');

    $apiInstance = new ClickSend\Api\SMSApi(new GuzzleHttp\Client(), $config);
    $msg = new \ClickSend\Model\SmsMessage();
    $msg->setBody($text_message);
    $msg->setTo($learner->tel);
    $msg->setFrom(strtoupper($shortTitle));
    $msg->setSource("sdk");

    // \ClickSend\Model\SmsMessageCollection | SmsMessageCollection model
    $sms_messages = new \ClickSend\Model\SmsMessageCollection();
    $sms_messages->setMessages([$msg]);
    $result = $apiInstance->smsSendPost($sms_messages);

    $msg = "<p>Hi Guys</p><p>The there has been an Expression of Interest form completed online by " . $learner->firstName . " " . $learner->lastName . ".</p><p>Log into the system below to view the application and contact the potential learner.</p><p><a href='https://netcom.magn8.co.uk/'>https://netcom.magn8.co.uk/</a></p><p>Many Thanks</p><p>The website</p>";
    //wp_mail('eoi@vocationalsolutions.co.uk', "New Expression of Interest", $msg);

}



function simpleInsert($tableName, $args)
{
    global $scdb;
    global $auid;
    $keys = array_keys($args);
    $values = array_values($args);
    $insertArray = [];

    for ($i = 0; $i < count($args); $i++) {
        $insertValue = "";
        if (isset($values[$i])) {
            $insertValue = is_array($values[$i]) ? serialize($values[$i]) : addslashes($values[$i]);
        }
        $insertArray[$keys[$i]] = $insertValue;
    }

    $inserted = $scdb->insert($tableName, $insertArray);

    // Response Generation
    $newID = $scdb->getInsert_Id();
    $user = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) FROM admin_users WHERE userID = '" . $auid . "';");
    $response = (object)
    [
        "message" => $user . " inserted a new record into '" . $tableName . "' with an ID of '" . $newID . "'.",
        "table" => $tableName,
        "fields" => $keys,
        "values" => $values,
        "ID" => $newID,
        "user" => $auid,
        "time" => time()
    ];
    return $response;
}

function simpleUpdate($tableName, $args, $conditions = "")
{
    if ($conditions == "") {
        throw new Exception("SQL ERROR AVOIDED: simpleUpdate('" . $args['tableName'] . "') requires you to pass conditions to avoid updating the whole table.", 1);
        return;
    }
    global $scdb;
    global $auid;
    $argKeys = array_keys($args);
    $argValues = array_values($args);

    $conKeys = array_keys($conditions);
    $conValues = array_values($conditions);
    $argString = "";
    $conString = "";

    for ($i = 0; $i < count($args); $i++) {
        $updateValue = "";
        if (isset($argValues[$i])) {
            $updateValue = is_array($argValues[$i]) ? serialize($argValues[$i]) : addslashes($argValues[$i]);
        }
        $argString .= $i > 0 ? ", " : "";
        $argString .= $argKeys[$i] . " = '" . $updateValue . "'";
    }

    for ($i = 0; $i < count($conditions); $i++) {
        $conValues[$i] = isset($conValues[$i]) ? addslashes($conValues[$i]) : "";
        $conString .= $i > 0 ? " AND " : "";

        $operator = "";
        switch (substr($conValues[$i], 0, 2)) {
            case ">=":
                $operator = ">=";
                $conValues[$i] = substr($conValues[$i], 2);
                break;
            case "<=":
                $operator = "<=";
                $conValues[$i] = substr($conValues[$i], 2);
                break;
        }
        if ($operator == "") {
            switch (substr($conValues[$i], 0, 1)) {
                case ">":
                    $operator = ">";
                    $conValues[$i] = substr($conValues[$i], 1);
                    break;
                case "<":
                    $operator = "<";
                    $conValues[$i] = substr($conValues[$i], 1);
                    break;
                case "=":
                    $operator = "=";
                    $conValues[$i] = substr($conValues[$i], 1);
                    break;
                default:
                    $operator = "=";
                    break;
            }
        }
        $conString .= $conKeys[$i] . " " . $operator . " '" . $conValues[$i] . "'";
    }

    $updatedRecords = $scdb->get_results("SELECT * FROM " . $tableName . " WHERE " . $conString . ";", ARRAY_A);
    $updated = $scdb->query("UPDATE " . $tableName . " SET " . $argString . " WHERE " . $conString . ";");

    // Restoration Generation
    $restoreString = "";

    foreach ($updatedRecords as $updatedRecord) {
        $restoreString .= "UPDATE " . $tableName . " SET ";
        $i = 0;
        foreach ($updatedRecord as $key => $value) {
            $restoreString .= $i >= 1 ? ", " : "";
            if ($key != "ID") {
                $restoreString .= $key . " = '" . $value . "'";
                $i += 1;
            }
        }
        $restoreString .= " WHERE ID = '" . $updatedRecord['ID'] . "'; ";
    }

    // Response Generation
    $updatedIDs = $scdb->get_col("SELECT ID FROM " . $tableName . " WHERE " . $conString . ";");
    $multiple = count($updatedIDs) != 1 ? "s" : "";
    $user = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) FROM admin_users WHERE userID = '" . $auid . "';");
    $response = (object)
    [
        "message" => $user . " updated " . count($updatedIDs) . " record" . $multiple . " in '" . $tableName . "'.",
        "table" => $tableName,
        "fields" => $argKeys,
        "values" => $argValues,
        "ID" => $updatedIDs,
        "restore" => $restoreString,
        "user" => $auid,
        "time" => time()
    ];
    return $response;
}

function simpleDelete($tableName, $conditions)
{
    if ($conditions == "") {
        throw new Exception("SQL ERROR AVOIDED: simpleDelete('" . $tableName . "') requires you to pass conditions to avoid deleting the whole table.", 1);
        return;
    }
    global $scdb;
    global $auid;
    $conKeys = array_keys($conditions);
    $conValues = array_values($conditions);
    $conString = "";

    for ($i = 0; $i < count($conditions); $i++) {
        $conValues[$i] = isset($conValues[$i]) ? addslashes($conValues[$i]) : "";
        $conString .= $i >= 1 ? " AND " : "";

        $operator = "";
        switch (substr($conValues[$i], 0, 2)) {
            case ">=":
                $operator = ">=";
                $conValues[$i] = substr($conValues[$i], 2);
                break;
            case "<=":
                $operator = "<=";
                $conValues[$i] = substr($conValues[$i], 2);
                break;
        }
        if ($operator == "") {
            switch (substr($conValues[$i], 0, 1)) {
                case ">":
                    $operator = ">";
                    $conValues[$i] = substr($conValues[$i], 1);
                    break;
                case "<":
                    $operator = "<";
                    $conValues[$i] = substr($conValues[$i], 1);
                    break;
                case "=":
                    $operator = "=";
                    $conValues[$i] = substr($conValues[$i], 1);
                    break;
                default:
                    $operator = "=";
                    break;
            }
        }
        $conString .= $conKeys[$i] . " " . $operator . " '" . $conValues[$i] . "'";
    }

    $deletedIDs = $scdb->get_col("SELECT ID FROM " . $tableName . " WHERE " . $conString . ";");
    $deletedRecords = $scdb->get_results("SELECT * FROM " . $tableName . " WHERE " . $conString . ";", ARRAY_A);
    $deleted = $scdb->query("DELETE FROM " . $tableName . " WHERE " . $conString . ";");

    // Restoration Generation
    $restoreString = "INSERT INTO " . $tableName . " (";
    $restoreColumns = array_keys($deletedRecords[0]);
    foreach ($restoreColumns as $key => $restoreColumn) {
        $restoreString .= $key >= 1 ? ", " : "";
        $restoreString .= $restoreColumn;
    }
    $restoreString .= ") VALUES (";
    foreach ($deletedRecords as $key => $deletedRecord) {
        $restoreString .= $key >= 1 ? "), " : "";
        $restoreValues = array_values($deletedRecords[$key]);
        foreach ($restoreValues as $valueKey => $restoreValue) {
            $restoreString .= $valueKey >= 1 ? ", " : "";
            $restoreString .= "'" . $restoreValue . "'";
        }
    }
    $restoreString .= ");";

    // Response Generation
    $multiple = count($deletedIDs) != 1 ? "s" : "";
    $user = $scdb->get_var("SELECT CONCAT(firstName, ' ', lastName) FROM admin_users WHERE userID = '" . $auid . "';");
    $response = (object)
    [
        "message" => $user . " deleted " . count($deletedIDs) . " record" . $multiple . " in '" . $tableName . "'.",
        "table" => $tableName,
        "fields" => $conKeys,
        "values" => $conValues,
        "ID" => $deletedIDs,
        "restore" => $restoreString,
        "user" => $auid,
        "time" => time()
    ];
    return $response;
}

function simpleRow($tableName, $conditions)
{
    global $scdb;
    $conKeys = array_keys($conditions);
    $conValues = array_values($conditions);
    $conString = "";

    for ($i = 0; $i < count($conditions); $i++) {
        $conValues[$i] = isset($conValues[$i]) ? addslashes($conValues[$i]) : "";
        $conString .= $i >= 1 ? " AND " : "";

        $operator = "";
        switch (substr($conValues[$i], 0, 2)) {
            case ">=":
                $operator = ">=";
                $conValues[$i] = substr($conValues[$i], 2);
                break;
            case "<=":
                $operator = "<=";
                $conValues[$i] = substr($conValues[$i], 2);
                break;
        }
        if ($operator == "") {
            switch (substr($conValues[$i], 0, 1)) {
                case ">":
                    $operator = ">";
                    $conValues[$i] = substr($conValues[$i], 1);
                    break;
                case "<":
                    $operator = "<";
                    $conValues[$i] = substr($conValues[$i], 1);
                    break;
                case "=":
                    $operator = "=";
                    $conValues[$i] = substr($conValues[$i], 1);
                    break;
                default:
                    $operator = "=";
                    break;
            }
        }
        $conString .= $conKeys[$i] . " " . $operator . " '" . $conValues[$i] . "'";
    }

    $row = $scdb->get_row("SELECT * FROM " . $tableName . " WHERE " . $conString . ";");
    return $row;
}

function simpleResults($tableName, $conditions)
{
    global $scdb;
    $conKeys = array_keys($conditions);
    $conValues = array_values($conditions);
    $conString = "";

    for ($i = 0; $i < count($conditions); $i++) {
        $conValues[$i] = isset($conValues[$i]) ? addslashes($conValues[$i]) : "";
        $conString .= $i >= 1 ? " AND " : "";

        $operator = "";
        switch (substr($conValues[$i], 0, 2)) {
            case ">=":
                $operator = ">=";
                $conValues[$i] = substr($conValues[$i], 2);
                break;
            case "<=":
                $operator = "<=";
                $conValues[$i] = substr($conValues[$i], 2);
                break;
        }
        if ($operator == "") {
            switch (substr($conValues[$i], 0, 1)) {
                case ">":
                    $operator = ">";
                    $conValues[$i] = substr($conValues[$i], 1);
                    break;
                case "<":
                    $operator = "<";
                    $conValues[$i] = substr($conValues[$i], 1);
                    break;
                case "=":
                    $operator = "=";
                    $conValues[$i] = substr($conValues[$i], 1);
                    break;
                default:
                    $operator = "=";
                    break;
            }
        }
        $conString .= $conKeys[$i] . " " . $operator . " '" . $conValues[$i] . "'";
    }

    $results = $scdb->get_results("SELECT * FROM " . $tableName . " WHERE " . $conString . ";");
    return $results;
}

use mikehaertl\pdftk\Pdf;
use setasign\Fpdi\Fpdi;

function simpleSign($sourceDocPath, $newDocPath, $signatures = [], $data = [], $secondCall = false)
{
    class GeneratePDFSign
    {
        private $directory;
        private $filename;
        private $sigs = [];

        public function generate($newDirectory, $newFile, $sourceDocPath, $data, $secondCall)
        {

            $this->directory = $newDirectory;
            $this->filename = $newFile;

            if ($data) {
                $pdf = new Pdf($sourceDocPath);
                $pdf->fillForm($data);
                $pdf->flatten();
                $pdf->saveAs($this->directory . $this->filename);
            } else {
                copy($sourceDocPath, $this->directory . $this->filename);
            }

            if ($this->sigs) {
                $this->writeSignatures($secondCall);
            }

            return $this->filename;
        }

        public function writeSignature($sig, $page = 4, $x = 50, $y = 135, $w = 200, $h = 10, $inline = true)
        {
            $this->sigs[$page][] =
                [
                    'sig' => $sig,
                    'x' => $x,
                    'y' => $y,
                    'w' => $w,
                    'h' => $h,
                    'inline' => $inline
                ];
        }

        public function writeSignatures($secondCall)
        {
            if (!$secondCall) {

                error_log("something different");
                include PATH . '/fpdi/autoload.php';
                include PATH . '/portal/vendor/setasign/fpdf/fpdf.php';
            }

            $pdf = new Fpdi();
            $pageCount = $pdf->setSourceFile($this->directory . $this->filename);

            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                $tplIdx = $pdf->importPage($pageNo);
                $pdf->AddPage();
                $pdf->useTemplate($tplIdx);

                if (array_key_exists($pageNo, $this->sigs)) {
                    foreach ($this->sigs[$pageNo] as $key => $sig) {
                        extract($sig);
                        $base64_data = substr($sig, strpos($sig, ',') + 1);
                        $image_data = base64_decode($base64_data);
                        $dir = "esign/files/sig/";

                        if (!file_exists($dir)) {
                            mkdir($dir, 755, true);
                        }

                        if ($key == 1) {
                            $image = $dir . "test2.png";
                        } else {
                            $image = $dir . "test.png";
                        }

                        $file = fopen($image, 'w');
                        fwrite($file, $image_data);
                        fclose($file);

                        if ($inline) {
                            list($width, $height, $type, $attr) = getimagesize($image);

                            $max_height = $h;
                            $ratio = $max_height / $height;
                            $w = $width * $ratio;
                        }

                        $pdf->Image($image, $x, $y, $w, $h);
                    }
                }
            }

            $pdf->Output("F", $this->directory . $this->filename);
        }
    }

    $lastSlashPos = strrpos($newDocPath, '/');
    $newFile = substr($newDocPath, $lastSlashPos + 1);
    $newDirectory = substr($newDocPath, 0, $lastSlashPos + 1);

    $pdf = new GeneratePDFSign;
    foreach ($signatures as $signature) {
        $pdf->writeSignature($signature->signature, $signature->page, $signature->xOffset, $signature->yOffset, $signature->width, $signature->height);
    }

    $response = $pdf->generate($newDirectory, $newFile, $sourceDocPath, $data, $secondCall);

    // $tutorSignature = $scdb->get_row("SELECT signature FROM accounts WHERE ID = '" . $doc->completedBy . "';")->signature;
}

// Class definitions
class SlightlyLessSimpleSignatureList
{
    public $signatures = array();

    public function addSignature($image, $page, $xOffset, $yOffset, $width, $height)
    {
        $newSignature = (object)
        [
            "image" => $image,
            "page" => $page,
            "xOffset" => $xOffset,
            "yOffset" => $yOffset,
            "width" => $width,
            "height" => $height
        ];

        $this->signatures[] = $newSignature;
    }
};

class SimpleSignatureList
{
    public $signatures = array();

    public function addSignature($signature, $page, $xOffset, $yOffset, $width, $height)
    {
        $newSignature = (object)
        [
            "signature" => $signature,
            "page" => $page,
            "xOffset" => $xOffset,
            "yOffset" => $yOffset,
            "width" => $width,
            "height" => $height
        ];

        $this->signatures[] = $newSignature;
    }
}

function simpleText($sourceDocPath, $newDocPath, $texts = [], $secondCall = false)
{
    class GeneratePDFText
    {
        private $directory;
        private $filename;
        private $sigs = [];

        public function generate($newDirectory, $newFile, $sourceDocPath, $texts = [], $secondCall)
        {
            $this->directory = $newDirectory;
            $this->filename = $newFile;

            $pdf = new Pdf($sourceDocPath);
            $pdf->fillForm($data);
            $pdf->flatten();
            $pdf->saveAs($this->directory . $this->filename);

            $this->writeTexts($texts, $secondCall);

            return $this->filename;
        }

        public function writeTexts($texts, $secondCall)
        {
            if (!$secondCall) {
                error_log("test");
                include PATH . '/fpdi/autoload.php';
                include PATH . '/portal/vendor/setasign/fpdf/fpdf.php';
            }

            $pdf = new Fpdi();
            $pageCount = $pdf->setSourceFile($this->directory . $this->filename);
            $pdf->SetFont("arial");

            for ($pageNum = 1; $pageNum <= $pageCount; $pageNum++) {
                $tplIdx = $pdf->importPage($pageNum);
                $pdf->AddPage();
                $pdf->useTemplate($tplIdx);

                foreach ($texts as $text) {
                    if ($text->page == $pageNum) {
                        $pdf->Text($text->xOffset, $text->yOffset, $text->text);
                    }
                }
            }

            $pdf->Output("F", $this->directory . $this->filename);
        }
    }

    $lastSlashPos = strrpos($newDocPath, '/');
    $newFile = substr($newDocPath, $lastSlashPos + 1);
    $newDirectory = substr($newDocPath, 0, $lastSlashPos + 1);

    $pdf = new GeneratePDFText;
    $pdf->generate($newDirectory, $newFile, $sourceDocPath, $texts, $secondCall);
}

class SimpleTextList
{
    public $texts = array();

    public function addText($text, $page, $xOffset, $yOffset)
    {
        $newText = (object)
        [
            "text" => $text,
            "page" => $page,
            "xOffset" => $xOffset,
            "yOffset" => $yOffset
        ];

        $this->texts[] = $newText;
    }
}


class SlightlyLessSimpleTextList
{
    public $texts = array();

    public function addText($text, $page, $xOffset, $yOffset, $width, $height)
    {
        $newText = (object)
        [
            "text" => $text,
            "page" => $page,
            "xOffset" => $xOffset,
            "yOffset" => $yOffset,
            "width" => $width,
            "height" => $height
        ];

        $this->texts[] = $newText;
    }
}



function getCanvasID($email)
{
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLINFO_HEADER_OUT, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        "content-type: application/json",
        "Authorization: Bearer f6HUJRM2KxVQaPAxvDMQTrKrhPKkUkvURx6hV2nEzAG4AyhvrZtVcNmBDZGn9ukW",
        "content-length: 0"
    ));

    $url = "https://netcomtraining.instructure.com/api/v1/accounts";
    curl_setopt($ch, CURLOPT_URL, $url);
    $allAccounts = curl_exec($ch);

    if (curl_errno($ch)) {
        //var_dump("curl error: " . curl_error($ch));
    } else {
        //var_dump($allAccounts);
    }
    curl_close($ch);
}

function createCanvasUser()
{
    $data =
        [];

    $data = json_encode($data);
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLINFO_HEADER_OUT, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        "content-type: application/json",
        "authorization: Bearer f6HUJRM2KxVQaPAxvDMQTrKrhPKkUkvURx6hV2nEzAG4AyhvrZtVcNmBDZGn9ukW",
        "content-length: 0"
    ));

    $url = "https://canvas.netcom.com/api/v1/accounts";
    curl_setopt($ch, CURLOPT_URL, $url);
    $allAccounts = curl_exec($ch);

    if (curl_errno($ch)) {
        var_dump("curl error: " . curl_error($ch));
    } else {
        var_dump($allAccounts);
    }
    curl_close($ch);
}


//guess who
//"who else"
function FunkyAssInsert($leadID)
{
    global $scdb;
    $currentLearner = $scdb->get_row("SELECT * FROM leads WHERE ID = '" . $leadID . "'");

    $firstName = $currentLearner->firstName ?? '';
    $lastName = $currentLearner->lastName ?? '';
    $emailAddress = $currentLearner->emailAddress ?? '';
    $mobile = $currentLearner->tel ?? '';
    $dob = $currentLearner->dob ?? '';
    $postcode = $currentLearner->postcode ?? '';

    $checkForOnboardingContactDetails = $scdb->get_row("SELECT * FROM onboarding_contact_details WHERE leadID = '" . $leadID . "'");
    $checkForOnboardingAddress = $scdb->get_row("SELECT * FROM onboarding_address WHERE leadID = '" . $leadID . "'");

    if (!$checkForOnboardingContactDetails) {

        $leadTableName = 'onboarding_contact_details';

        $leadData = [
            'leadID' => $leadID,
            'firstName' => $firstName,
            'lastName' => $lastName,
            'mobileTel' => $mobile,
            'email' => $emailAddress,
            'dob' => $dob

        ];

        simpleInsert($leadTableName, $leadData);
    }


    if (!$checkForOnboardingAddress) {

        $leadTableName = 'onboarding_address';

        $leadData = [
            'leadID' => $leadID,
            'postcode' => $postcode
        ];

        simpleInsert($leadTableName, $leadData);
    }
}

function getNextDayDate($dayName)
{
    $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

    // Get the current date
    $today = new DateTime();
    $todayIndex = $today->format('N') - 1; // Monday = 0, Sunday = 6
    $targetIndex = array_search($dayName, $daysOfWeek);

    // Calculate days ahead
    $daysAhead = ($targetIndex - $todayIndex + 7) % 7;
    if ($daysAhead == 0) {
        $daysAhead = 7; // Move to next week if today is the target day
    }

    // Get the next date for the target day
    $nextDayDate = clone $today;
    $nextDayDate->modify("+$daysAhead day");

    return $nextDayDate->format('l, F j, Y');
}

function getAvailableDates($availableDays)
{
    $dates = [];
    $today = new DateTime();
    $endDate = (clone $today)->add(new DateInterval('P6M')); // 6 months from today

    while ($today <= $endDate) {
        if (in_array($today->format('l'), $availableDays)) {
            $dates[] = $today->format('l, j F Y');
        }
        $today->modify('+1 day');
    }
    return $dates;
}
class simpleFileManager
{
    private $database = "mainDB";
    private $processFile = "hubClient";

    private $folderTable = null;
    private $folderFolderColumn = null;
    private $folderNameColumn = null;

    private $fileTable = null;
    private $fileFolderColumn = null;
    private $fileNameColumn = null;
    private $filePathColumn = null;

    private $defaultFolder = 0;
    private $searchable = true;
    private $deletable = false;

    private $currentFolder = null;
    private $folders = [];
    private $files = [];

    public function __construct($database = "mainDB")
    {
        $this->database = $database;
    }

    public function setFolders($table, $name, $folderID)
    {
        $this->folderTable = $table;
        $this->folderNameColumn = $name;
        $this->folderFolderColumn = $folderID;
    }

    public function setFiles($table, $name, $folderID, $path)
    {
        $this->fileTable = $table;
        $this->fileNameColumn = $name;
        $this->fileFolderColumn = $folderID;
        $this->filePathColumn = $path;
    }

    public function setDefaultFolder($value = 0)
    {
        $this->defaultFolder = $value;
    }

    public function setSearchable($value = true)
    {
        $this->searchable = $value;
    }

    public function setDeletable($value = true)
    {
        $this->deletable = $value;
    }

    public function buildManager()
    {
        if ($this->folderTable == null) return "simpleFileManager has no query to select folders.";
        if ($this->folderFolderColumn == null) return "simpleFileManager has no folder folderID column identified.";
        if ($this->folderNameColumn == null) return "simpleFileManager has no folder name column identified.";

        if ($this->fileTable == null) return "simpleFileManager has no query to select files.";
        if ($this->fileFolderColumn == null) return "simpleFileManager has no file folderID column identified.";
        if ($this->fileNameColumn == null) return "simpleFileManager has no file name column identified.";
        if ($this->filePathColumn == null) return "simpleFileManager has no file path column identified.";

        $this->getContents($this->defaultFolder);
        $this->buildHeader();
        $this->buildContents();
        $this->buildHandlers();
        $this->buildProcessor();
    }

    private function getContents($folderID)
    {
        global ${$this->database};
        $this->folders = ${$this->database}->get_results("SELECT * FROM " . $this->folderTable . " WHERE " . $this->folderFolderColumn . " = '" . $folderID . "';");
        $this->files = ${$this->database}->get_results("SELECT * FROM " . $this->fileTable . " WHERE " . $this->fileFolderColumn . " = '" . $folderID . "';");

        foreach ($this->folders as $key => $folder) {
            $folderCount = ${$this->database}->get_var("SELECT COUNT(*) FROM " . $this->folderTable . " WHERE " . $this->folderFolderColumn . " = '" . $folder->ID . "';");
            $fileCount = ${$this->database}->get_var("SELECT COUNT(*) FROM " . $this->fileTable . " WHERE " . $this->fileFolderColumn . " = '" . $folder->ID . "';");
            $this->folders[$key]->style = $folderCount + $fileCount == 0 ? "far" : "fas";
        }

        if ($this->defaultFolder == 0) {
            $this->currentFolder = (object)
            [
                "ID" => 0,
                "$this->folderNameColumn" => "All"
            ];
        } else {
            $this->currentFolder = ${$this->database}->get_row("SELECT * FROM " . $this->folderTable . " WHERE ID = '" . $this->defaultFolder . "';");
        }
    }

    private function buildHeader()
    {
        $headerHTML = <<<HTML
            <div class="simpleFileManagerHeader mx-2 flex justify-between">
                <div class="col-6">
                    <input type="text" class="simpleFileManagerSearch form-control" placeholder="Search Folder...">
                </div>
                <div class="col-6 flex pl-2 gap-2">
                    <button type="button" class="btn btn-md btn-success simpleFileManagerNewFolder">New Folder</button>
                    <button type="button" class="btn btn-md btn-success simpleFileManagerNewFile">New File</button>
                </div>
                <div class="simpleFileManagerBreadcrumbs col-18 flex justify-end items-center">
                    {$this->currentFolder->{$this->folderNameColumn}}
                </div>
            </div>
        HTML;

        echo $headerHTML;
    }

    private function buildContents()
    {
        $deleteColHeader = !$this->deletable ? "" : <<<HTML
            <div class="col-4 flex justify-end items-center mr-2"><strong>Tools</strong></div>
        HTML;

        $openHTML = <<<HTML
            <div class="simpleFileManagerTable mt-2 mx-2">
                <div class="simpleFileManagerHeaders flex justify-between py-2">
                    <div class="col-12 pl-2"><strong>Name</strong></div>
                    <div class="col-6"><strong>Last Modified</strong></div>
                    <div class="col-6"><strong>Modified By</strong></div>
                    {$deleteColHeader}
                </div>
        HTML;

        $closeHTML = <<<HTML
            </div>
        HTML;

        $contentHTML = <<<HTML
        HTML;
        foreach ($this->folders as $folder) {
            $searchBy = strtolower($folder->name);

            $deleteRowHTML = !$this->deletable ? "" : <<<HTML
                <div class="col-4 flex justify-end items-center mr-2"><a class="simpleFileManagerDelRow" title="Delete Folder" data-type="folder" data-id="{$folder->ID}"><i class="fas fa-trash fa-lg"></i></a></div>
            HTML;

            $contentHTML .= <<<HTML
                <div class="simpleFileManagerFolder flex justify-between py-2" data-search="{$searchBy}">
                    <a href="#" class="simpleFileManagerFolderName col-12 pl-2" id="folder_{$folder->ID}"><i class="{$folder->style} fa-lg fa-folder"></i>&nbsp; {$folder->name}</a>
                    <div class="simpleFileManagerFolderTime col-6">1st Jan 2024 at 11:34</div>
                    <div class="simpleFileManagerFolderBy col-6">Jon Prendergast</div>
                    {$deleteRowHTML}
                </div>
            HTML;
        }

        foreach ($this->files as $file) {
            $searchBy = strtolower($file->name);

            $deleteRowHTML = !$this->deletable ? "" : <<<HTML
                <div class="col-4 flex justify-end items-center mr-2"><a class="simpleFileManagerDelRow" title="Delete File" data-type="file" data-id="{$file->ID}"><i class="fas fa-trash fa-lg"></i></a></div>
            HTML;

            $contentHTML .= <<<HTML
                <div class="simpleFileManagerFile flex justify-between py-2" data-search="{$searchBy}">
                    <a href="{$file->path}" class="simpleFileManagerFileName col-12 pl-2" id="file_{$file->ID}"><i class="fas fa-lg fa-file-lines"></i>&nbsp; {$file->name}</a>
                    <div class="simpleFileManagerFileTime col-6">1st Jan 2024 at 11:34</div>
                    <div class="simpleFileManagerFileBy col-6">Jon Prendergast</div>
                    {$deleteRowHTML}
                </div>
            HTML;
        }

        echo $openHTML . $contentHTML . $closeHTML;
    }

    private function buildHandlers()
    {
        $handlerHTML .= <<<HTML
            <script>
                let currentFolder = {$this->defaultFolder};
                $(document).on("keyup", ".simpleFileManagerSearch", function ()
                {
                    if ($(this).val() == "")
                    {
                        $(".simpleFileManagerFolder").removeClass("hidden");
                        $(".simpleFileManagerFile").removeClass("hidden");
                    }
                    else
                    {
                        let value = $(this).val().toLowerCase();
                        $(".simpleFileManagerFolder").addClass("hidden");
                        $(".simpleFileManagerFile").addClass("hidden");
                        $(".simpleFileManagerFolder[data-search*='" + value + "']").removeClass("hidden");
                        $(".simpleFileManagerFile[data-search*='" + value + "']").removeClass("hidden");
                    }
                });

                $(document).on("click", ".simpleFileManagerNewFolder", function ()
                {
                    let header = $(".simpleFileManagerTable").children().first();
                    $(".simpleFileManagerTable").children().first().remove();
                    $(".simpleFileManagerTable").prepend(`<div class="simpleFileManagerFolder flex justify-between py-1">
                        <div class="col-6">
                            <input type="text" class="form-control simpleFileManagerSubmitFolder ml-2" placeholder="Folder Name...">
                        </div>
                    </div>`);
                    $(".simpleFileManagerTable").prepend(header);
                    $(".simpleFileManagerSubmitFolder").focus();
                });

                $(document).on("keyup", ".simpleFileManagerSubmitFolder", function (e)
                {
                    if (e.which == 13 && $(this).val() != "")
                    {
                        $.ajax(
                        {
                            type: 'POST',
                            url: '/simple_file_manager_processes/{$this->processFile}.php',
                            dataType: "json",
                            data: 
                            {
                                requestType: "newFolder",
                                folderID: currentFolder,
                                folderName: $(this).val()
                            },
                            success: function (response) 
                            {
                                updateFiles(currentFolder);
                            }
                        });
                    }
                });

                $(document).on("click", ".simpleFileManagerNewFile", function ()
                {
                    let header = $(".simpleFileManagerTable").children().first();
                    $(".simpleFileManagerTable").children().first().remove();
                    $(".simpleFileManagerTable").prepend(`<div class="simpleFileManagerFolder flex py-1">
                        <div class="col-6">
                            <input type="text" name="simpleFileManagerFileInput" class="form-control simpleFileManagerSubmitFileName ml-2" placeholder="File Name...">
                        </div>
                        <div class="col-6 dropifyFixContainer mx-2">
                            <input type="file" name="file" id="simpleFileManagerFileInput" class="simpleFileManagerSubmitFilePath hidden">
                            <label class="fileInput mx-2" data-inputid="simpleFileManagerFileInput">
                                <span class="fileInputText"><i class="far fa-lg fa-file-lines"></i>&nbsp; Upload File...</span>
                                <span><i class="fas fa-lg fa-times emptyFileInput"></i></span>
                            </label>
                        </div>
                        <button type="button" class="btn btn-md btn-success simpleFileManagerSubmitFile ml-2">Upload</button>
                    </div>`);
                    $(".simpleFileManagerTable").prepend(header);
                    $(".simpleFileManagerSubmitFileName").focus();
                });

                $(document).on("click", ".simpleFileManagerSubmitFile", function ()
                {
                    let fileName = $(".simpleFileManagerSubmitFileName").val();
                    let fileInput = $(".simpleFileManagerSubmitFilePath")[0].files[0];

                    if (!fileName || !fileInput) 
                    {
                        return;
                    }

                    let formData = new FormData();
                    formData.append("fileName", fileName);
                    formData.append("file", fileInput);
                    formData.append("requestType", "newFile");
                    formData.append("folderID", currentFolder);

                    $.ajax(
                    {
                        type: 'POST',
                        url: '/simple_file_manager_processes/{$this->processFile}.php',
                        dataType: "json",
                        processData: false,
                        contentType: false,
                        data: formData,
                        success: function (response)
                        {
                            console.log(response);
                            updateFiles(currentFolder);
                        },
                        error: function(xhr, status, error) 
                        {
                            alert("An error occurred: " + error);
                        }
                    });
                });

                $(document).on("click", ".simpleFileManagerDelRow", function ()
                {
                    let record = $(this);

                    $.ajax(
                    {
                        type: 'POST',
                        url: '/simple_file_manager_processes/{$this->processFile}.php',
                        dataType: "json",
                        data: 
                        {
                            requestType: "deleteRecord",
                            recordType: $(this).data("type"),
                            recordID: $(this).data("id")
                        },
                        success: function (response)
                        {
                            console.log(response);
                            updateFiles(currentFolder);
                        },
                        error: function(xhr, status, error) 
                        {
                            alert("An error occurred: " + error);
                        }
                    });
                });

                $(document).on("click", ".simpleFileManagerFolderName", function ()
                {
                    let folderID = $(this).attr("id").split("_")[1];
                    currentFolder = folderID;
                    updateFiles(folderID);
                });
                
                $(document).on("click", ".simpleFileManagerCrumbLink", function ()
                {
                    let folderID = $(this).data("id");
                    currentFolder = folderID;
                    updateFiles(folderID);
                });

                function updateFiles (folderID)
                {
                    $.ajax(
                    {
                        type: 'POST',
                        url: '/simple_file_manager_processes/{$this->processFile}.php',
                        dataType: "json",
                        data: 
                        {
                            requestType: "updateFiles",
                            folderID: folderID
                        },
                        success: function (response) 
                        {
                            $(".simpleFileManagerFolder").remove();
                            $(".simpleFileManagerFile").remove();
                            $(".simpleFileManagerSearch").val("");

                            $(".simpleFileManagerTable").append(response.content);
                            $(".simpleFileManagerBreadcrumbs").html(response.breadcrumbs);
                        }
                    });
                }
            </script>
        HTML;

        echo $handlerHTML;
    }

    private function buildProcessor()
    {
        $processorContent = <<<PHP
        <?php
            include_once '../pages/hub_system/load-hub-no-login.php';
            \$folderID = (int)\$_POST['folderID'] ?? 0;
            \$folderName = \$_POST['folderName'] ?? "";
            \$requestType = \$_POST['requestType'] ?? "";
            \$recordType = \$_POST['recordType'] ?? "";
            \$recordID = \$_POST['recordID'] ?? "";

            if (\$requestType == "updateFiles")
            {
                \$folders = \${$this->database}->get_results("SELECT * FROM {$this->folderTable} WHERE {$this->folderFolderColumn} = '" . \$folderID . "';");
                \$files = \${$this->database}->get_results("SELECT * FROM {$this->fileTable} WHERE {$this->fileFolderColumn} = '" . \$folderID . "';");
                \$folders = is_array(\$folders) ? \$folders : [];
                \$files = is_array(\$files) ? \$files : [];
                
                function getBreadcrumbs (\$folderID, \$deepest = false)
                {
                    global \${$this->database};

                    \$folder = \${$this->database}->get_row("SELECT * FROM {$this->folderTable} WHERE ID = '" . \$folderID . "';");

                    if (\$folder->{$this->folderFolderColumn} == 0)
                    {
                        if (\$deepest) 
                        {
                            return " <i class='fas fa-caret-right px-2'></i> " . \$folder->{$this->folderNameColumn};
                        }
                        else
                        {
                            return " <i class='fas fa-caret-right px-2'></i> <a href='#' class='simpleFileManagerCrumbLink' data-id='\$folderID'>" . \$folder->{$this->folderNameColumn} . "</a> ";
                        }
                    }
                    else
                    {
                        if (\$deepest) 
                        {
                            return getBeadcrumbs(\$folder->{$this->folderFolderColumn}) . " <i class='fas fa-caret-right px-2'></i> " . \$folder->{$this->folderNameColumn};
                        }
                        else
                        {
                            return getBeadcrumbs(\$folder->{$this->folderFolderColumn}) . " <i class='fas fa-caret-right px-2'></i> <a href='#' class='simpleFileManagerCrumbLink' data-id='\$folderID'>" . \$folder->{$this->folderNameColumn} . "</a> ";
                        }
                    }
                }

                if (\$folderID == 0)
                {
                    \$breadcrumbs = "All";
                }
                else
                {
                    \$breadcrumbs = "<a href='#' class='simpleFileManagerCrumbLink' data-id='0'>All</a>" . getBeadcrumbs(\$folderID, true);
                }

                \$contentHTML = <<<HTML
                HTML;

                foreach (\$folders as \$key => \$folder) 
                {
                    \$folderCount = \${$this->database}->get_var("SELECT COUNT(*) FROM {$this->folderTable} WHERE {$this->folderFolderColumn} = '" . \$folder->ID . "';");
                    \$fileCount = \${$this->database}->get_var("SELECT COUNT(*) FROM {$this->fileTable} WHERE {$this->fileFolderColumn} = '" . \$folder->ID . "';");
                    \$folders[\$key]->style = \$folderCount + \$fileCount == 0 ? "far" : "fas";

                    \$deleteRowHTML = !{$this->deletable} ? "" : <<<HTML
                        <div class="col-4 flex justify-end items-center mr-2"><a class="simpleFileManagerDelRow" title="Delete Folder" data-type="folder" data-id="{\$folder->ID}"><i class="fas fa-trash fa-lg"></i></a></div>
                    HTML;

                    \$contentHTML .= <<<HTML
                        <div class="simpleFileManagerFolder flex justify-between py-2">
                            <a href="#" class="simpleFileManagerFolderName col-12 pl-2" id="folder_{\$folder->ID}"><i class="{\$folder->style} fa-lg fa-folder"></i>&nbsp; {\$folder->name}</a>
                            <div class="simpleFileManagerFolderTime col-6">1st Jan 2024 at 11:34</div>
                            <div class="simpleFileManagerFolderBy col-6">Jon Prendergast</div>
                            {\$deleteRowHTML}
                        </div>
                    HTML;
                }
                    
                foreach (\$files as \$key => \$file) 
                {
                    \$deleteRowHTML = !{$this->deletable} ? "" : <<<HTML
                        <div class="col-4 flex justify-end items-center mr-2"><a class="simpleFileManagerDelRow" title="Delete File" data-type="file" data-id="{\$file->ID}"><i class="fas fa-trash fa-lg"></i></a></div>
                    HTML;

                    \$contentHTML .= <<<HTML
                        <div class="simpleFileManagerFile flex justify-between py-2">
                            <a href="{\$file->path}" class="simpleFileManagerFileName col-12 pl-2" id="file_{\$file->ID}"><i class="fas fa-lg fa-file-lines"></i>&nbsp; {\$file->name}</a>
                            <div class="simpleFileManagerFileTime col-6">1st Jan 2024 at 11:34</div>
                            <div class="simpleFileManagerFileBy col-6">Jon Prendergast</div>
                            {\$deleteRowHTML}
                        </div>
                    HTML;
                }

                if (count(\$folders) + count(\$files) == 0)
                {
                    \$contentHTML = <<<HTML
                        <div class="simpleFileManagerFile text-center py-2">
                            There are no files in this folder.
                        </div>
                    HTML;
                }

                \$response = (object)
                [
                    "breadcrumbs" => \$breadcrumbs,
                    "content" => \$contentHTML
                ];

                echo json_encode(\$response);
            }
            else if (\$requestType == "newFolder")
            {
                \$inserted = \${$this->database}->insert("{$this->folderTable}",
                [
                    "{$this->folderNameColumn}" => \$folderName,
                    "{$this->folderFolderColumn}" => \$folderID,
                    "clientID" => 1
                ]);

                echo json_encode(true);
            }
            else if (\$requestType == "deleteRecord")
            {
                if (\$recordType == "folder")
                {
                    \$deleted = \${$this->database}->query("DELETE FROM {$this->folderTable} WHERE ID = '" . \$recordID . "';");
                }
                else if (\$recordType == "file")
                {
                    \$deleted = \${$this->database}->query("DELETE FROM {$this->fileTable} WHERE ID = '" . \$recordID . "';");
                }

                echo json_encode(true);
            }
            else if (\$requestType == "newFile")
            {
                if (isset(\$_POST['fileName']) && isset(\$_FILES['file'])) 
                {
                    \$fileName = \$_POST['fileName'];
                    \$file = \$_FILES['file'];

                    if (\$file['error'] !== UPLOAD_ERR_OK) 
                    {
                        http_response_code(400);
                        echo json_encode(["error" => "File upload error."]);
                        exit;
                    }

                    \$uploadDir = '../files/';

                    \$uniqueFileName = uniqid() . '_' . basename(\$file['name']);
                    \$uploadPath = \$uploadDir . \$uniqueFileName;
                    \$insertPath = "/files/" . \$uniqueFileName;

                    if (move_uploaded_file(\$file['tmp_name'], \$uploadPath)) 
                    {
                        \$inserted = \${$this->database}->insert("{$this->fileTable}",
                        [
                            "{$this->fileNameColumn}" => \$_POST['fileName'],
                            "{$this->fileFolderColumn}" => \$folderID,
                            "{$this->filePathColumn}" => \$insertPath,
                            "clientID" => 1
                        ]);
                        echo json_encode(true);
                    }
                    else
                    {
                        http_response_code(500);
                        echo json_encode(["error" => "Failed to move uploaded file."]);
                    }
                } 
                else 
                {
                    http_response_code(400);
                    echo json_encode(["error" => "Invalid request."]);
                }
            }
        PHP;
        $processor = fopen(ROOT . "/simple_file_manager_processes/" . $this->processFile . ".php", "w");
        fwrite($processor, $processorContent);
        fclose($processor);
    }
}



function updateDocumentState($documentID, $newStateID, $note = "")
{
    global $scdb;
    global $auid;

    // Get the previous state from learner_documents table
    $previousStateID = $scdb->get_var("
        SELECT documentState 
        FROM learner_documents 
        WHERE ID = '" . (int)$documentID . "'
    ");

    // First update the document with the new state
    $updateArgs = [
        'documentState' => $newStateID
    ];

    $updateConditions = [
        'ID' => $documentID
    ];

    // Update the document's state
    simpleUpdate('learner_documents', $updateArgs, $updateConditions);

    // Then record the history entry
    $historyArgs = [
        'documentID' => $documentID,
        'previousStateID' => $previousStateID,
        'newStateID' => $newStateID,
        'changedBy' => $auid,
        'changedAt' => time(),
        'notes' => $note
    ];

    // Insert history record
    $historyResponse = simpleInsert('document_history', $historyArgs);

    return [
        'document_updated' => true,
        'history_added' => ($historyResponse->ID > 0),
        'history_id' => $historyResponse->ID,
        'previous_state' => $previousStateID,
        'new_state' => $newStateID
    ];
}

function checkNavigationAccess($navID, $userID, $userLevel)
{
    global $scdb;

    $excludedUser = $scdb->get_var("SELECT COUNT(*) FROM navigation_exclusions WHERE page = '" . $navID . "' AND subjectType = 'Admin User' AND subjectID = '" . $userID . "';");
    $excludedLevel = $scdb->get_var("SELECT COUNT(*) FROM navigation_exclusions WHERE page = '" . $navID . "' AND subjectType = 'User Level' AND subjectID = '" . $userLevel . "';");

    $departments = $scdb->get_var("SELECT departments FROM admin_users WHERE userID = '" . $userID . "';");
    $departments = unserialize($departments);

    $excludedDepartments = false;
    if (is_array($departments)) {
        $excludedDepartments = true;
        foreach ($departments as $department) {
            $excludedDepartment = $scdb->get_var("SELECT COUNT(*) FROM navigation_exclusions WHERE page = '" . $navID . "' AND subjectType = 'Department' AND subjectID = '" . $department . "';");
            if ($excludedDepartment == 0) {
                $excludedDepartments = false;
                break;
            }
        }
    }

    return $excludedUser == 0 && $excludedLevel == 0 && !$excludedDepartments;
}

function generateAlphaNumericString($length = 16)
{
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    $charLength = strlen($characters);
    $randomString = '';

    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[random_int(0, $charLength - 1)];
    }

    return $randomString;
}

function removeDuplicateHalves($string)
{
    $len = strlen($string);

    if ($len % 2 !== 0) {
        return $string;
    }

    $half = substr($string, 0, $len / 2);
    if ($half . $half === $string) {
        return $half;
    }

    return $string;
}

function uploadFile($file, $folders)
{
    $code = generateAlphaNumericString();
    $name = str_replace(" ", "_", $file["name"]);

    // Simply move the uploaded file without any type checking
    move_uploaded_file($file["tmp_name"], FILEPATH . $folders . $code . "_" . $name);

    return $folders . $code . "_" . $name;
}

// function uploadFile($file, $folders)
// {
//     $code = generateAlphaNumericString();
//     $name = str_replace(" ", "_", $file["name"]);

//     $validFileTypes =
//     [
//         "txt" => "text/plain",
//         "png" => "image/png",
//         "jpg" => "image/jpg",
//         "jpeg" => "image/jpeg",
//         "pdf" => "application/pdf",
//         "xml" => "text/xml",
//         "docx" => "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
//         "htm" => "text/html",
//         "html" => "text/html",
//         "doc" => "application/msword",
//         "ppt" => "application/vnd.openxmlformats-officedocument.presentationml.presentation",
//         "pptx" => "application/vnd.openxmlformats-officedocument.presentationml.presentation",
//         "xls" => "application/vnd.ms-excel",
//         "xlsx" => "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
//         "csv" => "text/csv",
//         "avi" => "video/x-msvideo",
//         "bmp" => "image/bmp",
//         "mp3" => "audio/mpeg",
//         "mp4" => "video/mp4",
//         "odp" => "application/vnd.oasis.opendocument.presentation",
//         "ods" => "application/vnd.oasis.opendocument.spreadsheet",
//         "odt" => "application/vnd.oasis.opendocument.text",
//         "svg" => "image/svg+xml",
//         "vsd" => "application/vnd.visio",
//         "wav" => "audio/wav",
//         "webp" => "image/webp",
//         "webm" => "video/webm",
//         "weba" => "audio/webm"
//     ];

//     $fileType = removeDuplicateHalves($fileType);
//     $fileExtension = pathinfo(FILEPATH . $pointer->filepath, PATHINFO_EXTENSION);

//     if (!$validFileTypes[$fileExtension]) return "error_not_supported";
//     if (($validFileTypes[$fileExtension] !== $fileType) || ($fileExtension == "docx" && zipIsDocx(FILEPATH . $pointer->filepath))) return "error_mismatched_type";

//     move_uploaded_file($file["tmp_name"], FILEPATH . $folders . $code . "_" . $name);

//     return $folders . $code . "_" . $name;
// }

function generateFile($fileName, $folders, $content)
{
    $code = generateAlphaNumericString();
    $name = str_replace(" ", "_", $fileName);

    file_put_contents(FILEPATH . $folders . $code . "_" . $name, $content);

    return $folders . $code . "_" . $name;
}

function generateFileCode($length)
{
    $characters = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz";
    $charactersLength = strlen($characters);

    $code = "";
    for ($i = 0; $i < $length; $i++) {
        $key = rand(0, $charactersLength - 1);
        $code .= $characters[$key];
    }

    return $code;
}

function generateFilePointer($filepath)
{
    global $scdb;
    $code = generateFileCode(64);

    $scdb->insert(
        "file_viewer",
        [
            "code" => $code,
            "filepath" => $filepath,
            "generatedAt" => time()
        ]
    );

    return $code;
}

function fileViewerRedirect()
{
    if (isset($_SERVER['HTTP_REFERER'])) {
        header("Location: " . $_SERVER['HTTP_REFERER']);
    } else {
        header("Location: index.php");
    }
}

function fileViewerValidateDirectory($validDirectories, $path)
{
    foreach ($validDirectories as $directory) {
        if (strpos($path, $directory) !== false) {
            return true;
        }
    }
    return false;
}

function zipIsDocx($filePath)
{
    $zip = new ZipArchive;
    if ($zip->open($filePath) === true) {
        $hasContentTypes = $zip->locateName('[Content_Types].xml') !== false;
        $hasDocumentXML = $zip->locateName('word/document.xml') !== false;

        $zip->close();

        if (!$hasContentTypes || !$hasDocumentXML) return false;
        return true;
    } else {
        return false;
    }
}

function getTaskDeadline($learnerTaskID)
{
    global $scdb;

    $learnerTask = $scdb->get_row("SELECT * FROM learner_tasks WHERE ID = '" . $learnerTaskID . "';");

    $hasPrerequisite = $scdb->get_var("SELECT prerequisite FROM learner_modules WHERE learnerID = '" . $learnerTask->learnerID . "' AND courseID = '" . $learnerTask->courseID . "' AND moduleID = '" . $learnerTask->moduleID . "';");
    $prerequisiteComplete = $scdb->get_var("SELECT completed FROM learner_modules WHERE learnerID = '" . $learnerTask->learnerID . "' AND courseID = '" . $learnerTask->courseID . "' AND moduleID = '" . $hasPrerequisite . "';");

    if ($hasPrerequisite >= 1 && $prerequisiteComplete === "0") {
        return "Not Revealed";
    }

    switch ($learnerTask->deadlineType) {
        case 'Custom':
            $deadline = $learnerTask->deadline == "No Deadline" ? $learnerTask->deadline : gmdate("jS M Y", $learnerTask->deadline);
            break;
        case 'Task':
            $task = $scdb->get_row("SELECT * FROM learner_tasks WHERE ID = '" . $learnerTask->deadlineSubjectID . "';");
            if ($task->status == 3) {
                $time = $task->completedAt + ($learnerTask->deadlineModifier * 86400);
                $deadline = gmdate("jS M Y", $time);
            } else {
                return "Awaiting Task Completion";
            }
            break;
        case 'Module':
            $tasks = $scdb->get_results("SELECT * FROM learner_tasks WHERE learnerID = '" . $learnerTask->learnerID . "' AND courseID = '" . $learnerTask->courseID . "' AND moduleID = '" . $learnerTask->deadlineSubjectID . "';");

            $latestCompletion = 0;
            foreach ($tasks as $task) {
                if ($task->status == 3 && $task->completedAt > $latestCompletion) {
                    $latestCompletion = $task->completedAt;
                } else if ($task->status != 3) {
                    return "Awaiting Module Completion";
                }
            }
            $time = $latestCompletion + ($learnerTask->deadlineModifier * 86400);
            $deadline = gmdate("jS M Y", $time);
            break;
        case 'Session':
            $session = $scdb->get_var("SELECT startTime FROM eps_cohort_sessions WHERE ID = '" . $learnerTask->deadlineSubjectID . "';");
            $time = $session + ($learnerTask->deadlineModifier * 86400);
            $deadline = gmdate("jS M Y", $time);
            break;
    }

    return $deadline;
}

function isTaskOverdue($learnerTaskID)
{
    global $scdb;

    $tableName = $custom ? "custom_tasks" : "learner_tasks";

    $learnerTask = $scdb->get_var("SELECT custom, status FROM learner_tasks WHERE ID = '" . $learnerTaskID . "';");

    if ($learnerTask->status >= 2) return false;

    $submitCount = $scdb->get_var("SELECT COUNT(*) FROM learner_tasks lt LEFT JOIN learner_eps_submissions les ON lt.ID = les.learnerTaskID WHERE lt.ID = '" . $learnerTaskID . "' AND les.status <= 1;");

    if ($submitCount >= 1) return false;

    $response = getTaskDeadline($learnerTaskID);

    switch ($response) {
        case "Not Revealed":
        case "No Deadline":
        case "Awaiting Task Completion":
        case "Awaiting Module Completion":
            return false;
        default:
            return strtotime($response) < time();
    }
}


/**
 * Outputs JavaScript code for a SweetAlert toast notification
 * 
 * @param string|array $message The message(s) to display. Can be a single message or array of messages
 * @param string $type The type of toast (success, error, warning, info)
 * @param int $duration How long to show the toast (in milliseconds)
 */
function showToast($message, $type = 'info', $duration = 3000)
{
    // If message is an array, format it as a bulleted list
    if (is_array($message)) {
        $formattedMessage = implode('\n', array_map(function ($item) {
            return '• ' . $item;
        }, $message));
    } else {
        $formattedMessage = $message;
    }

    echo "
    const Toast = Swal.mixin({
        toast: true,
        position: 'top',
        showConfirmButton: false,
        timer: $duration,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });
    
    Toast.fire({
        icon: '$type',
        title: '$formattedMessage'
    });
    ";
}

function log_activity($activity, $usedID, $table, $data = null)
{
    global $scdb;
    global $auid;

    if (is_array($usedID)) {
        $usedID = implode(",", $usedID);
    }

    if (is_array($data)) {
        $parts = [];

        foreach ($data as $key => $value) {
            $parts[] = $key . " = " . $value;
        }

        $data = implode(", ", $parts);
    }

    if (!empty($activity) && !empty($usedID) && !empty($table) && !empty($auid)) {
        $scdb->insert(
            'activity_log',
            [
                'activity' => addslashes($activity),
                'usedID' => $usedID,
                'affectedTable' => $table,
                'userID' => $auid,
                'data' => addslashes($data),
                'timestamp' => time()
            ]
        );
    }
}

function GenerateSecureLink($learnerID)
{
    $lid = $learnerID;
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $check = random_int(1, 13);
    $length = strlen($lid);
    $token = '' . $length;
    for ($i = 0; $i < 12; $i++) {
        $token .= $characters[random_int(0, $charactersLength - 1)];
    }
    $token .= dechex($check);
    $secLink = substr_replace($token, $lid, $check, 0);
    return $secLink;
}



function ExtractLearnerID($secureLink)
{
    //the last character is the check value in hex
    $checkHex = substr($secureLink, -1);
    //convert hex to decimal
    $check = hexdec($checkHex);

    //first character is the length of the learnerID
    $learnerIDLength = (int)substr($secureLink, 0, 1);

    //extract the learnerID starting at position $check
    $learnerID = substr($secureLink, $check, $learnerIDLength);

    return $learnerID;
}
