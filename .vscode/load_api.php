<?php
define('PATH', dirname(__FILE__));
require_once 'https://netcom.magn8.co.uk/vendor/autoload.php';
require_once 'https://netcom.magn8.co.uk/inc/connection.php';
require_once 'https://netcom.magn8.co.uk/inc/session.php';
require_once 'https://netcom.magn8.co.uk/inc/functions.php';
/*if(!KILL_REDIRECT || !defined('KILL_REDIRECT')) {
	$seg = $session->getSegment('SCAdmin/User');
	//var_dump(!strpos($_SERVER['REQUEST_URI'], 'login.php'));
	if(!$seg->get('userID', False) && !(strpos($_SERVER['REQUEST_URI'], 'login.php'))) {
		redirect('login.php');
	}
}*/
$seg = $session->getSegment('SCAdmin/User');
$auid = $seg->get('userID');
$getuser = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '".$auid."'", ARRAY_A)[0];
$admin_user = $getuser['firstName'];
$aul = $getuser['userLevel'];
$_SESSION['auid'] = $auid;
$_SESSION['aul'] = $aul;
$_SESSION['admin_user'] = $admin_user;