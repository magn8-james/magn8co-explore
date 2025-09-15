<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$note = $scdb->get_results("SELECT * FROM cohort_marking_matrix WHERE ID = '".$id."'", ARRAY_A)[0];
$cus = getCustomer($note['learnerID']);
$usr = $scdb->get_results("SELECT * FROM accounts WHERE ID = '".$note['userID']."'", ARRAY_A)[0];

?>
<body style="background:#f6c9ce;">
    <div class="row mt-2">
        <div class="col-12">
			<h2>Learner: <?php echo $cus['firstName'].' '.$cus['lastName'];?></h2>
        </div>
    </div>
	
	<div class="row mt-2">
        <div class="col-12">
			<h4><span class="text-primary">Note:</span></h4>
			<p><?php echo $note['note'];?></p>
			<hr>
			<p><strong><?php echo $usr['firstName'].' '.$usr['lastName'];?></strong> - <?php echo date('jS M Y g:ia',strtotime($note['noteDate']));?></p>
        </div>
    </div>
	
	
	<script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
		<script>$("[data-toggle=tooltip").tooltip();</script>
</body>