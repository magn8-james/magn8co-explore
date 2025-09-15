<?php
include 'load.php'; 
$lid = isset($_GET['lid']) ? $_GET['lid'] : 0;
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$regDate = isset($_GET['regDate']) ? $_GET['regDate'] : 0;
$sessionType = isset($_GET['sessionType']) ? $_GET['sessionType'] : 0;
$sessionLength = isset($_GET['sessionLength']) ? $_GET['sessionLength'] : 0;
$cus = getCustomer($lid);
?>
<body style="background:#a2c1e2;">
	
	<h3 class="text-center">Record Lateness: <?php echo $cus['firstName'].' '.$cus['lastName'];?></h3>
	<form method="post" action="lateRegResult.php?lid=<?php echo $lid;?>&id=<?php echo $id;?>&regDate=<?php echo $regDate;?>&sessionType=<?php echo $sessionType;?>&sessionLength=<?php echo $sessionLength;?>">
		<div class="row mt-4">
            <div class="col-12 col-md-6 offset-md-3">
				<label>How long did <?php echo $cus['firstName'];?> attend?</label>
				<select name="psessionLength" class="form-control" required>
                    <option value="" selected>--- attended length ---</option>
                    <option value="0.25">15 mins</option>
                    <option value="0.50">30 mins</option>
                    <option value="0.75">45 mins</option>
                    <option value="1.00">1 hour</option>
                    <option value="1.25">1 hour 15 mins</option>
                    <option value="1.50">1 hour 30 mins</option>
                    <option value="1.75">1 hour 45 mins</option>
                    <option value="2.00">2 hours</option>
                    <option value="2.25">2 hours 15 mins</option>
                    <option value="2.50">2 hours 30 mins</option>
                    <option value="2.75">2 hours 45 mins</option>
                    <option value="3.00">3 hours</option>
                    <option value="3.25">3 hours 15 mins</option>
                    <option value="3.50">3 hours 30 mins</option>
                    <option value="3.75">3 hours 45 mins</option>
                    <option value="4.00">4 hours</option>
                    <option value="3.25">4 hours 15 mins</option>
                    <option value="3.50">4 hours 30 mins</option>
                    <option value="3.75">4 hours 45 mins</option>
                    <option value="4.00">5 hours</option>
                </select>
				
				<label class="mt-4">Reason for Partial Session?</label>
				<textarea class="form-control" rows="3" name="latenessReason" placeholder="A few words on the reason for missing part of the session."></textarea>
				
				<button type="submit" class="mt-4 btn-info btn-md btn" name="latenessType" value="latenessType">Add Session</button>
			</div>
        </div>
	</form>
	
	
	<script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
		<script>$("[data-toggle=tooltip").tooltip();</script>
</body>