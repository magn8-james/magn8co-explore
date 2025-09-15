<?php
include 'load.php'; 
error_reporting(E_ALL);
ini_set("display_errors", 1);
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$reg = $scdb->get_results("SELECT * FROM cohort_aim_register WHERE ID = '".$id."'", ARRAY_A)[0];
if($reg['attended'] == 'Partial Session'){ $follow = ''; } else { $follow = ' Absence'; }
$cus = getCustomer($reg['learnerID']);
?>
<body style="background:#f6c9ce;">
    <div class="row mt-2">
        <div class="col-12">
			<h2><?php echo $cus['firstName'].' '.$cus['lastName'];?><br><br></h2>
			<h4><span class="text-primary">Registered Mark:</span></h4>
			<p><?php echo $reg['attended'].$follow;?></p>
        </div>
    </div>
	<?php if($reg['attended'] == 'Partial Session'){?>
	<div class="row mt-2">
        <div class="col-12">
			<h4><span class="text-primary">Session hours attended:</span></h4>
			<p><?php echo $reg['sessionLength'];?> hours</p>
        </div>
    </div>
	<?php } ?>
	
	<div class="row mt-2">
        <div class="col-12">
			<h4><span class="text-primary">Reason:</span></h4>
			<p><?php echo $reg['reason'];?></p>
        </div>
    </div>
	
	
	<script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
		<script>$("[data-toggle=tooltip").tooltip();</script>
</body>