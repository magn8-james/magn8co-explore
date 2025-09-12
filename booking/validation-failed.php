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
<!DOCTYPE html>
<html lang="en">
<?php 
    get_eoi_header_top();
    get_header_end(); 
?>
<body>
<style>
    #sig-canvas {
      border: 2px dotted #CCCCCC;
      border-radius: 15px;
      cursor: crosshair;
    }
</style>
<div id="eoi_nav" style="background-color: <?php echo topbar_colour(); ?>">
    <div class="eoi-container-large">
        <div id="eoi-nav-wrapper">
			<div id="nav-logo" class="text-center text-md-left">
				<a href="#eoi-hero">
					<img src="../assets/images/<?php echo img_prefix();?>-logo.png" style="max-width:140px;" alt="homepage">
				</a>
			</div>
            
            <div id="nav-nav">   
                &nbsp;
            </div>
        </div>
    </div>
</div>
<section id="eoi-hero">
	<h1 class="text-center">VALIDATION FAILED</h1>
</section>	

<section id="portal_dashboard">
	<div class="container-fluid">
		<div class="row mt-5">
			<div class="col-12 col-md-6 offset-md-3">
				<div class="card">
					<div class="card-body text-center">
						<h4 class="card-title esign_section_title">Link Expired</h4> 
						<p>It looks like this link has expired. Please contact a member of staff to get a new link.</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php get_footer();?>

<style>
    .card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        border: none;
    }
</style>