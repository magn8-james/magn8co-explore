<?php
define('PATH', dirname(__FILE__));
define('FILEPATH', "/home/magn8co/files/launch");
require_once PATH.'/vendor/autoload.php';
require_once PATH.'/inc/connection.php';
require_once PATH.'/inc/session.php';
require_once PATH.'/inc/functions.php';

$seg = $session->getSegment('SCAdmin/User');
$lid = $seg->get('lid');
$user = $scdb->get_row("SELECT * FROM learner_accounts WHERE ID = '" . $lid . "';");

if($user) 
{
    $admin_user = $user->firstName;
}

if(!defined('KILL_REDIRECT') || !KILL_REDIRECT) 
{
	if((!$seg->get('lid', False) && !(strpos($_SERVER['REQUEST_URI'], 'login.php'))) || (!(strpos($_SERVER['REQUEST_URI'], 'reset-password.php')) && $user->resetPassword == 1)) 
    {
        if (!$seg->get('lid', False) && !(strpos($_SERVER['REQUEST_URI'], 'login.php')))
        {
            header('Location: login.php');
        }
        else
        {
            header('Location: reset-password.php');
        }
    }
}

date_default_timezone_set('Europe/London');
?>