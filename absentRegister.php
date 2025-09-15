<?php
include 'load.php'; 
$lid = isset($_GET['lid']) ? $_GET['lid'] : 0;
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$regDate = isset($_GET['regDate']) ? $_GET['regDate'] : 0;
$sessionType = isset($_GET['sessionType']) ? $_GET['sessionType'] : 0;
$cus = getCustomer($lid);
?>
<body style="background:#f6c9ce;">
	<h3 class="text-center">Record Absence: <?php echo $cus['firstName'].' '.$cus['lastName'];?></h3>
	<form method="post" action="absentRegResult.php?lid=<?php echo $lid;?>&id=<?php echo $id;?>&regDate=<?php echo $regDate;?>&sessionType=<?php echo $sessionType;?>">
		<div class="row mt-4">
            <div class="col-12 col-md-6 offset-md-3">
				<label>Was the absence Authorised or Unauthorised?</label>
				<select name="absenceType" class="form-control" required>
					<option value="" selected>--- please select ---</option>
					<option value="Authorised">Authorised</option>
					<option value="Unauthorised">Unauthorised</option>
				</select>
				
				<label class="mt-4">Reason for Absence?</label>
				<textarea class="form-control" rows="3" name="absenceReason" placeholder="A few words on the reason for absence."></textarea>
				
				<button type="submit" class="mt-4 btn-info btn-md btn">Add Absence</button>
			</div>
        </div>
	</form>
	
	
	<script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
		<script>$("[data-toggle=tooltip").tooltip();</script>
</body>