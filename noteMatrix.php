<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
$lid = isset($_GET['lid']) ? $_GET['lid'] : 0;
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$unitType = isset($_GET['unitType']) ? $_GET['unitType'] : 0;
if($unitType == 0){ $unitType = 'First Day of Learning Question'; }
$cus = getCustomer($lid);
?>
<body style="background:#a2c1e2;">
	
	<h3 class="text-center">Note against: <?php echo $cus['firstName'].' '.$cus['lastName'];?></h3>
	<form method="post" action="addNoteMatrix.php?lid=<?php echo $lid;?>&id=<?php echo $id;?>&unitType=<?php echo $unitType;?>">
		<div class="row mt-4">
            <div class="col-12 col-md-8 offset-md-2">
				<label class="mt-4">Add a Note</label>
				<textarea class="form-control" rows="3" name="note" placeholder="Add note here"></textarea>
				
				<button type="submit" class="mt-4 btn-info btn-md btn" name="latenessType" value="latenessType">Add Note</button>
			</div>
        </div>
	</form>
	
	
	<script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
		<script>$("[data-toggle=tooltip").tooltip();</script>
</body>