<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
define('PATH', dirname(__FILE__, 2));
require_once PATH.'/vendor/autoload.php';
require_once PATH.'/inc/connection.php';
require_once PATH.'/inc/session.php';
require_once PATH.'/inc/functions.php';
session_start();
?>
<!DOCTYPE html><head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="./assets/images/magn8-cv-favicon.jpg">
    <title>powered by magn8</title>
	<link href="../dist/css/style.min.css" rel="stylesheet">
	<script src="../assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<link href="../dist/css/pages/dashboard1.css" rel="stylesheet">
</head>
<body>
<?php get_upload_topbar();?>
<section id="eoi-hero">
	<h1 class="text-center">VALIDATION FAILED</h1>
</section>	

<section id="portal_dashboard">
	<div class="container-fluid">
		<div class="row mt-5">
			<div class="col-md-3"></div>
			<div class="col-12 col-md-6">
				<div class="card">
					<div class="card-body text-center">
						<h4 class="card-title section_title">Link Expired</h4> 
						<p>It looks like this link has expired. Please contact a member of staff to get a new link.</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php get_footer();?>