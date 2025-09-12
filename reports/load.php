<?php
define('PATH', dirname(__DIR__));
require_once PATH.'/vendor/autoload.php';
require_once PATH.'/inc/connection.php';
require_once PATH.'/inc/session.php';
require_once PATH.'/inc/functions.php';

$seg = $session->getSegment('SCAdmin/User');
$auid = $seg->get('userID');
$getuser = $scdb->get_row("SELECT * FROM admin_users WHERE userID = '" . $auid . "';", ARRAY_A);

if(!defined('KILL_REDIRECT') || !KILL_REDIRECT) 
{
	$seg = $session->getSegment('SCAdmin/User');
	if(
        (!$seg->get('userID', False) || time() - $getuser['lastMFA'] >= 604800) && 
        !(strpos($_SERVER['REQUEST_URI'], 'login.php') || strpos($_SERVER['REQUEST_URI'], 'mfa.php') || strpos($_SERVER['REQUEST_URI'], 'select-mfa.php'))
    ) 
    {
		header('Location: login.php');
	}
}

if (!function_exists('trackingLog'))
{
    function trackingLog(...$values)
    {
        $logFile = $_SERVER['DOCUMENT_ROOT'] . '/tracking.log';
        $fileHandle = fopen($logFile, 'a');
    
        if ($fileHandle) 
        {
            foreach ($values as $value) 
            {
                $output = print_r($value, true);
                fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
            }
    
            fclose($fileHandle);
        } 
        else 
        {
            error_log("Failed to log tracker.");
        }
    }
    
    trackingLog("");
    trackingLog("userID: " . $auid);
    trackingLog("URI: " . $_SERVER['REQUEST_URI']);
    trackingLog("GET Variables:");
    foreach ($_GET as $key => $value) 
    {
        $finalValue = $value;
        if (is_array($value))
        {
            $finalValue = "[";
            foreach ($value as $key2 => $item) 
            {
                if ($key2 != 0)
                {
                    $finalValue .= ", ";
                }
                $finalValue .= $item;
            }
            $finalValue .= "]";
        }
    
        trackingLog($key . " => " . $finalValue);
    }
    trackingLog("POST Variables:");
    foreach ($_POST as $key => $value) 
    {
        $finalValue = $value;
        if (is_array($value))
        {
            $finalValue = "[";
            foreach ($value as $key2 => $item) 
            {
                if ($key2 != 0)
                {
                    $finalValue .= ", ";
                }
                $finalValue .= $item;
            }
            $finalValue .= "]";
        }
    
        trackingLog($key . " => " . $finalValue);
    }
}
else
{
    trackingLog("");
    trackingLog("userID: " . $auid);
    trackingLog("URI: " . $_SERVER['REQUEST_URI']);
    trackingLog("GET Variables:");
    foreach ($_GET as $key => $value) 
    {
        $finalValue = $value;
        if (is_array($value))
        {
            $finalValue = "[";
            foreach ($value as $key2 => $item) 
            {
                if ($key2 != 0)
                {
                    $finalValue .= ", ";
                }
                $finalValue .= $item;
            }
            $finalValue .= "]";
        }
    
        trackingLog($key . " => " . $finalValue);
    }
    trackingLog("POST Variables:");
    foreach ($_POST as $key => $value) 
    {
        $finalValue = $value;
        if (is_array($value))
        {
            $finalValue = "[";
            foreach ($value as $key2 => $item) 
            {
                if ($key2 != 0)
                {
                    $finalValue .= ", ";
                }
                $finalValue .= $item;
            }
            $finalValue .= "]";
        }
    
        trackingLog($key . " => " . $finalValue);
    }
}

if($getuser) 
{
    $admin_user = $getuser['firstName'];
    $aul = $getuser['userLevel'];
    $_SESSION['auid'] = $auid;
    $_SESSION['aul'] = $aul;
    $_SESSION['admin_user'] = $admin_user;
}

date_default_timezone_set('Europe/London');
?>