<?php
include 'load.php';
$template = $scdb->get_var("SELECT content FROM sms_templates WHERE ID = '" . $_POST['templateID'] . "';");

echo $template;