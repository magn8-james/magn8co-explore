<?php

use ClickSend\Model\SmsMessage;
use ClickSend\Model\SmsMessageCollection;
use PHPMailer\PHPMailer\PHPMailer;

function site_url($path = NULL) {
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'adminURL'") . $path;
}

function site_name() {
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'siteName'");
}

function img_prefix() {
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'imgPrefix'");
}

function company_name() {
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'companyName'");
}

function header_colour() {
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'headerColour'");
}

function secondary_colour() {
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'secondaryColour'");
}

function topbar_colour() {
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'topbarColour'");
}

function text_colour() {
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'textColour'");
}

function section_colour() {
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'sectioncolour'");
}

function from_email() {
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'fromEmail'");
}

function phone_number() {
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'phone'");
}

function clicksend_username() {
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clicksendUsername'");
}

function clicksend_password() {
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clicksendPassword'");
}

function redirect($path, $internal = True) {
    $url = $internal ? site_url($path) : $path;
    header("Location: $url");
}

function get_header_top($header = NULL) {
    $file = $header == NULL ? 'header-top' : 'header-top-' . $header;
    require_once PATH . "/templates/global/$file.php";
}

function get_header_end($header = NULL) {
    $file = $header == NULL ? 'header-end' : 'header-end-' . $header;
    require_once PATH . "/templates/global/$file.php";
}

function get_footer($footer = NULL) {
    $file = $footer == NULL ? 'footer' : 'footer-' . $footer;
    require_once PATH . "/templates/global/$file.php";
}

function get_topbar($topbar = NULL) {
    $file = $topbar == NULL ? 'topbar' : 'topbar-' . $topbar;
    require_once PATH . "/templates/global/$file.php";
}

function get_eoi_header_top($header = NULL) {
    $file = $header == NULL ? 'eoi-header-top' : 'eoi-header-top-' . $header;
    require_once PATH . "/templates/global/$file.php";
}

function get_eoi_footer($footer = NULL) {
    $file = $footer == NULL ? 'eoi-footer' : 'eoi-footer-' . $footer;
    require_once PATH . "/templates/global/$file.php";
}

function get_leftbar($leftbar = NULL) {
    $file = $leftbar == NULL ? 'left-sidebar' : 'left-sidebar-' . $leftbar;
    require_once PATH . "/templates/global/$file.php";
}

function get_support() 
{
    require_once PATH . "/templates/global/support-overlay.php";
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
    for ($i = 0; $i < count($structure); $i++)
    {
        $breadcrumb = explode("=", $structure[$i], 2);
        if ($i == count($structure) - 1)
        {
            $breadcrumbs .= "<li class='breadcrumb-item active'>" . $breadcrumb[0] . "</li>";
        }
        else
        {
            $breadcrumbs .= "<li class='breadcrumb-item'><a href='" . $breadcrumb[1] . "'>" . $breadcrumb[0] . "</a></li>";
        }
    }
    $buttons = "</ol>";
    for ($i = 0; $i < count($buttonStructure); $i++)
    {
        $button = explode("=", $buttonStructure[$i], 3);
        $buttons .= "<a href='" . $button[2] . "'><button type='button' class='btn btn-info d-none d-lg-block m-l-15'><i class='fas " . $button[1] . "'></i> " . $button[0] . "</button></a>";
    }
    return $breadcrumbHeader . $breadcrumbs . $buttons . $breadcrumbFooter;
}

function get_asset_dir() {
    return get_template_directory() . '/simply/assets';
}

function get_asset_url() {
    return get_template_directory_uri() . '/simply/assets';
}

function get_style_dir() {
    return get_asset_dir() . '/styles/css';
}

function get_script_dir() {
    return get_asset_dir() . '/scripts';
}

function get_img_dir() {
    return get_asset_dir() . '/simply/assets/images';
}

function get_style_url() {
    return get_asset_url() . '/styles/css';
}

function get_script_url() {
    return get_asset_url() . '/scripts';
}

function get_img_url() {
    return get_asset_url() . '/simply/assets/images';
}

function get_style_uri($file) {
    return get_style_url() . '/' . $file . '.css?v=' . filemtime(get_style_dir() . '/' . $file . '.css');
}

function get_script_uri($file) {
    return get_script_url() . '/' . $file . '.js';
}

function get_img_uri($file) {
    return get_img_url() . '/' . $file;
}

function style($file) {
    echo get_style_uri($file);
}

function script($file) {
    echo get_script_uri($file);
}

function get_img($file) {
    return get_img_uri($file) . '?v=' . filemtime(get_img_dir() . '/' . $file);
}

function img($file, $class = '', $data = [], $id = '') {
    $dataString = '';
    $idString = "id='$id'";
    foreach ($data as $k => $v) {
        $dataString .= ' data-' . $k . '="' . $v . '"';
    }
    echo "<img src='" . get_img($file) . "' $class $idString $dataString>" . PHP_EOL;
}

function esc_sql($data) {
    global $scdb;
    return $scdb->_escape($data);
}

// Templates
function template($file) {
    require_once get_template_directory() . '/templates/' . $file . '.php';
}

function clean($data) {
    $data = htmlspecialchars($data);
    $data = stripslashes($data);
    $data = trim($data);
    return $data;
}

function getCID() {
    return $_SESSION['cid'] ? $_SESSION['cid'] : False;
}
function getVID() {
    return $_SESSION['vid'] ? $_SESSION['vid'] : False;
}
function getFID() {
    return $_SESSION['fid'] ? $_SESSION['fid'] : False;
}

function getStatus() {
    return $_SESSION['s'] ? $_SESSION['s'] : False;
}

function getCustomer($id = NULL) {
    global $scdb;
    $cusref = $id ? $id : getCID();
    $cus = $scdb->get_results("SELECT * FROM leads WHERE ID = $cusref", ARRAY_A)[0];
    return is_array($cus) ? $cus : False;
}
function getVenue($id = NULL) {
    global $scdb;
    $cusref = $id ? $id : getVID();
    $ven = $scdb->get_results("SELECT * FROM venues WHERE ID = $cusref", ARRAY_A)[0];
    return is_array($ven) ? $ven : False;
}

function getFunder($id = NULL) {
    global $scdb;
    $fid = $id ? $id : getFID();
    $fun = $scdb->get_results("SELECT * FROM funders WHERE ID = $fid", ARRAY_A)[0];
    return is_array($fun) ? $fun : False;
}

function getAssessment($id = NULL) {
    global $scdb;
    $aid = $id ? $id : False;
    $ass = $scdb->get_results("SELECT * FROM assessments WHERE leadID = $aid", ARRAY_A)[0];
    return is_array($ass) ? $ass : False;
}

function getTitle($id = NULL) {
    global $scdb;
    $tid = $id ? $id : False;
    $title = $scdb->get_results("SELECT * FROM titles WHERE ID = $tid", ARRAY_A)[0];
    return is_array($title) ? $title : False;
}

function getFICustomer($id = NULL) {
    global $scdb;
    $cusref = $id ? $id : getCID();
    $cus = $scdb->get_results("SELECT * FROM fi_customer WHERE ID = $cusref", ARRAY_A)[0];
    return is_array($cus) ? $cus : False;
}

function getCompany($id = NULL) {
    global $scdb;
    $cusref = $id ? $id : getCID();
    $comp = $scdb->get_results("SELECT * FROM company WHERE custID = $cusref", ARRAY_A)[0];
    return is_array($comp) ? $comp : False;
}

function esc_sql_clean($str) {
    return str_replace('\\', '', esc_sql($str));
}

function script_url($script = NULL) {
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

function send_email_to($learnerID, $subject, $emailContent) {
    $emCopy = $emailContent;

    $cus = getCustomer($learnerID);

    if(!$cus) return;

    $firstname = $cus['firstName'];
    $fullname = $cus['firstName']." ".$cus['lastName'];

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

function send_templated_email_to($learnerID, $templateID) {

    $email = $scdb->get_results("SELECT * FROM emails WHERE ID = '".$templateID."'", ARRAY_A)[0];
    $cus = getCustomer($learnerID);

    if(!$email || !$cus) return;

    send_email_to($learnerID, $email['subject'], $email['emailContent']);

    global $scdb, $auid;

    $scdb->insert('email_send',['leadID' => $cus['ID'], 'emailID' => $templateID, 'agentID' => $auid]);
    $scdb->insert('learner_history',['leadID' => $cus['ID'], 'action' => "Templated email with subject - ".$email['subject']." - sent via the contact tools.", 'userID' => $auid]);
}

function send_sms_to($learnerID, $smsContent) {
    $cus = getCustomer($learnerID);

    if(!$cus) return;

    $config = ClickSend\Configuration::getDefaultConfiguration()
        ->setUsername('jonpenn75')
        ->setPassword('2543E303-52A0-01B9-B1CB-41130A438158');

    $apiInstance = new ClickSend\Api\SMSApi(new GuzzleHttp\Client(),$config);
    $msg = new SmsMessage();

    $firstname = $cus['firstName'];
    $fullname = $cus['firstName']." ".$cus['lastName'];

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

    $inserted = $scdb->insert('learner_history',['leadID' => $cus['ID'], 'action' => "Sent SMS Message - ".$smsContent." - sent via the contact tools.", 'userID' => $auid]);
}
function send_email_and_sms($learnerID, $emailSubject, $emailContent, $smsContent) {
    send_email_to($learnerID, $emailSubject, $emailContent);
    send_sms_to($learnerID, $smsContent);
}

function nationality_select($value = null) {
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

function array_column_custom($array, $key) {
    $result = [];
    foreach ($array as $item) {
        if (isset($item[$key])) {
            $result[$item[$key]] = $item;
        }
    }
    return $result;
}