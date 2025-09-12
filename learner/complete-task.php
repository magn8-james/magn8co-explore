<?php
include 'load-learner.php'; 
define('PATH', dirname(__FILE__));
require_once PATH.'/vendor/autoload.php';
require_once PATH.'/inc/connection.php';
require_once PATH.'/inc/session.php';
require_once PATH.'/inc/functions.php';

$tid = $_POST['tid'];
$updated = $scdb->query("UPDATE learner_tasks SET
    status = '3',
    WHERE ID = '" . $tid . "';"
);