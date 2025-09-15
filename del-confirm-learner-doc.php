<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$cus = getCustomer();
?>
<body style="background:#a2c1e2;">
	
	<h3 class="text-center">Delete Document Attached to: <?php echo $cus['firstName'].' '.$cus['lastName'];?></h3>
	<form method="post" action="del-learner-document.php?id=<?php echo $id;?>">
		<div class="row mt-4">
            <div class="col-12 col-md-8 offset-md-2">
				<label class="mt-4">Reason for Deleting this Document</label>
				<textarea class="form-control" rows="3" name="reason" placeholder="Add reason here" required></textarea>
				
				<button type="submit" class="mt-4 btn-danger btn-md btn">Delete Document</button>
			</div>
        </div>
	</form>
	
	
	<script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
		<script>$("[data-toggle=tooltip").tooltip();</script>
</body>