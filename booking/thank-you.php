<?php
include 'validate.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
session_start();

$cus = getCustomer($lid);

$booking = $scdb->get_row("SELECT date, startTime FROM confirmed_bookings WHERE userID = '" . $details->userID . "' AND learnerID = '" . $lid . "' ORDER BY ID DESC;");

$date = new DateTime ($booking->date);
$date = $date->format('l, F j, Y');
$startTime = date('H:i', strtotime($booking->startTime));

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

<div class="row mt-5">
	<div class="col-12 col-md-6 offset-md-3">
		<div class="card mt-5">
			<div class="card-body">
				<div class="esign_section_title">
					<h4 class="card-title mb-0">Thank You</h4>
				</div>
				<div class="form-group mt-2">
					<p class="mt-4">Hi <?php echo $cus['firstName'];?>,</p>
					<p>Thank you for confirming your booking.</p>
					<p>Please make sure you are prepared for your booking on <strong><?php echo $date . "</strong> at <strong>" . $startTime; ?></strong>.</p>
					<p><strong>If you have any questions in the mean time, please contact our team.</strong></p>
        		</div>
			</div>
		</div>
	</div>
</div>

<style>
    .card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        border: none;
    }
</style>