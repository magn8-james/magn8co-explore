<?php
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
function get_leftbar($leftbar = NULL)
{
    $file = $leftbar == NULL ? 'left-sidebar' : 'left-sidebar-' . $leftbar;
    require_once PATH . "/templates/global/$file.php";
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
function company_name()
{
    global $scdb;
    return $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'companyName'");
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
function esc_sql_clean($str)
{
    return str_replace('\\', '', esc_sql($str));
}
function script_url($script = NULL)
{
    return SCRIPT_URL . $script;
}
