<?php
define('PATH', dirname(__FILE__));
define('FILEPATH', "/home/magn8co/files/launch");
require_once PATH . '/../vendor/autoload.php';
require_once PATH . '/inc/connection.php';
require_once PATH . '/inc/session.php';
require_once PATH . '/inc/functions.php';

$seg = $session->getSegment('SCAdmin/User');
$auid = $seg->get('userID');
$getuser = $scdb->get_row("SELECT * FROM admin_users WHERE userID = '" . $auid . "';", ARRAY_A);

if (!defined('KILL_REDIRECT') || !KILL_REDIRECT) {
    $seg = $session->getSegment('SCAdmin/User');
    if (
        (!$seg->get('userID', False) || time() - $getuser['lastMFA'] >= 604800) &&
        !(strpos($_SERVER['REQUEST_URI'], 'login.php') || strpos($_SERVER['REQUEST_URI'], 'mfa.php') || strpos($_SERVER['REQUEST_URI'], 'select-mfa.php'))
    ) {
        header('Location: login.php');
        exit;
    }
}

if ($getuser) {
    $admin_user = $getuser['firstName'];
    $aul = $getuser['userLevel'];
    $_SESSION['auid'] = $auid;
    $_SESSION['aul'] = $aul;
    $_SESSION['admin_user'] = $admin_user;
}

date_default_timezone_set('Europe/London');
