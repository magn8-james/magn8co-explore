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
    $file = $topbar == NULL ? 'learner-topbar' : 'learner-topbar-' . $topbar;
    require_once "../templates/global/$file.php";
}

function get_mobile_topbar()
{
    require_once PATH . "/templates/global/mobile-topbar.php";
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

function getPrisonAim($id = NULL)
{
    global $scdb;
    $cusref = $id ? $id : getCAID();
    $ca = $scdb->get_results("SELECT * FROM prison_aims WHERE ID = $cusref", ARRAY_A)[0];
    return is_array($ca) ? $ca : False;
}
function getPrisonCourse($id = NULL)
{
    global $scdb;
    $cusref = $id ? $id : getCCID();
    $cc = $scdb->get_results("SELECT * FROM prison_courses WHERE ID = $cusref", ARRAY_A)[0];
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

        $mail->setFrom('jon@magn8.co.uk', 'B2W Group');
        $mail->addAddress($cus['emailAddress']);
        $mail->addReplyTo('jon@magn8.co.uk', 'B2W Group');

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = "<span style='font-family: Helvetica, Arial;font-size:14px'>

      $emCopy

      <br><br>
      Warm regards,<br><br>Team VSS<br><br><b>Landline:</b>&nbsp;&nbsp;&nbsp;01942 932 050<br>
      <p><img src='https://leads.vocationalsolutions.co.uk/assets/images/system-logo.jpg' alt='Vocational Skills Solutions (VSS) Logo'></p>
      <br>
      <span style='font-size:0.8em;'>The information transmitted is intended only for the person or entity to which it is addressed and may contain confidential and/or privileged material. Any unauthorised review, use, re-transmission, dissemination, copying, disclosure or other use of, or taking of any action in reliance upon this information is strictly prohibited. If you receive this message in error, please contact the sender immediately and delete the e-mail from any computer. Copyright in this e-mail and any attachments created by Vocational Skills Solutions (VSS) Ltd and belong to Vocational Skills Solutions (VSS) Ltd. Should you communicate with Vocational Skills Solutions (VSS) Ltd by e-mail, you consent to Vocational Skills Solutions (VSS) Ltd to read any such correspondence. Although the sender has taken steps to ensure that this email and attachments are free from any virus, the sender accepts no responsibility for any viruses. Before opening any attachments, recipients are responsible for checking for viruses or incompatibilities with their systems.</span></span>";

        $mail->send();
    } catch (Exception $e) {
        return false;
    }

    return true;
}

function send_templated_email_to($learnerID, $templateID)
{

    $email = $scdb->get_results("SELECT * FROM emails WHERE ID = '" . $templateID . "'", ARRAY_A)[0];
    $cus = getCustomer($learnerID);

    if (!$email || !$cus) return;

    send_email_to($learnerID, $email['subject'], $email['emailContent']);

    global $scdb, $auid;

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
        'nigerien',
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
        $conString .= $i > 1 ? " AND " : "";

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
        $conString .= $i > 1 ? " AND " : "";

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
        $conString .= $i > 1 ? " AND " : "";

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


function areYouSureAboutThatCustom($class, $message)
{
    //title will completely replace the modal title but for both only if these values are provided 
    echo "<script>
        $(document).ready(function() {
            var deleteLink = '';
            $('." . $class . "').on('click', function(e) {
                e.preventDefault();
                deleteLink = $(this).closest('a').attr('href');
                //message will completely replace the modal body
                $('#deleteMessage').text('" . addslashes($message) . "');
                $('#deleteConfirmModal').modal('show');
            });

   
        });
    </script>";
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

function generateAlphaNumericString($length = 16)
{
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    $charLength = strlen($characters);
    $randomString = '';

    for ($i = 0; $i < $length; $i++) 
    {
        $randomString .= $characters[random_int(0, $charLength - 1)];
    }

    return $randomString;
}

function removeDuplicateHalves($string) 
{
    $len = strlen($string);
    
    if ($len % 2 !== 0) 
    {
        return $string;
    }

    $half = substr($string, 0, $len / 2);
    if ($half . $half === $string) 
    {
        return $half;
    }

    return $string;
}

function uploadFile ($file, $folders)
{
    $code = generateAlphaNumericString();
    $name = str_replace(" ", "_", $file["name"]);

    $validFileTypes = 
    [
        "txt" => "text/plain",
        "png" => "image/png",
        "jpg" => "image/jpg",
        "jpeg" => "image/jpeg",
        "pdf" => "application/pdf",
        "xml" => "text/xml",
        "docx" => "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
        "htm" => "text/html",
        "html" => "text/html",
        "doc" => "application/msword",
        "ppt" => "application/vnd.openxmlformats-officedocument.presentationml.presentation",
        "pptx" => "application/vnd.openxmlformats-officedocument.presentationml.presentation",
        "xls" => "application/vnd.ms-excel",
        "xlsx" => "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
        "csv" => "text/csv",
        "avi" => "video/x-msvideo",
        "bmp" => "image/bmp",
        "mp3" => "audio/mpeg",
        "mp4" => "video/mp4",
        "odp" => "application/vnd.oasis.opendocument.presentation",
        "ods" => "application/vnd.oasis.opendocument.spreadsheet",
        "odt" => "application/vnd.oasis.opendocument.text",
        "svg" => "image/svg+xml",
        "vsd" => "application/vnd.visio",
        "wav" => "audio/wav",
        "webp" => "image/webp",
        "webm" => "video/webm",
        "weba" => "audio/webm"
    ];

    $fileType = removeDuplicateHalves($fileType);
    $fileExtension = pathinfo(FILEPATH . $pointer->filepath, PATHINFO_EXTENSION);

    if (!$validFileTypes[$fileExtension]) return "error_not_supported";
    if (($validFileTypes[$fileExtension] !== $fileType) || ($fileExtension == "docx" && zipIsDocx(FILEPATH . $pointer->filepath))) return "error_mismatched_type";

    move_uploaded_file($file["tmp_name"], FILEPATH . $folders . $code . "_" . $name);

    return $folders . $code . "_" . $name;
}

function generateFile ($fileName, $folders, $content)
{
    $code = generateAlphaNumericString();
    $name = str_replace(" ", "_", $fileName);

    file_put_contents(FILEPATH . $folders . $code . "_" . $name, $content);

    return $folders . $code . "_" . $name;
}

function generateFileCode ($length)
{
    $characters = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz";
    $charactersLength = strlen($characters);

    $code = "";
    for ($i = 0; $i < $length; $i++)
    {
        $key = rand(0, $charactersLength - 1);
        $code .= $characters[$key];
    }

    return $code;
}

function generateFilePointer ($filepath)
{
    global $scdb;
    $code = generateFileCode(64);
   
    $scdb->insert("file_viewer",
    [
        "code" => $code,
        "filepath" => $filepath,
        "generatedAt" => time()
    ]);

    return $code;
}

function fileViewerRedirect ()
{
    if (isset($_SERVER['HTTP_REFERER']))
    {
        header("Location: " . $_SERVER['HTTP_REFERER']);
    }
    else
    {
        header("Location: index.php");
    }
}

function fileViewerValidateDirectory ($validDirectories, $path)
{
    foreach ($validDirectories as $directory)
    {
        if (strpos($path, $directory) !== false)
        {
            return true;
        }
    }
    return false;
}

function zipIsDocx ($filePath)
{
    $zip = new ZipArchive;
    if ($zip->open($filePath) === true) 
    {
        $hasContentTypes = $zip->locateName('[Content_Types].xml') !== false;
        $hasDocumentXML = $zip->locateName('word/document.xml') !== false;

        $zip->close();

        if (!$hasContentTypes || !$hasDocumentXML) return false;
        return true;
    } 
    else 
    {
        return false;
    }
}