<?php
include 'load.php'; 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
$lid = isset($_GET['lid']) ? $_GET['lid'] : 0;
$id = isset($_GET['cid']) ? $_GET['cid'] : 0;

$cohort = $scdb->get_row("SELECT * FROM course_cohorts cc LEFT JOIN courses c ON cc.courseID = c.ID LEFT JOIN cohort_aims ca ON cc.ID = ca.cohortID LEFT JOIN accounts a ON a.ID = ca.tutorID LEFT JOIN our_aims oa ON oa.ID = ca.aimID WHERE ca.ID = $id", ARRAY_A);
$ln = $scdb->get_results("SELECT * FROM leads WHERE ID = '".$lid."'", ARRAY_A)[0];
$ld = $scdb->get_results("SELECT * FROM cohort_learner_delivery WHERE cohortID = '".$cohort['cohortID']."' AND learnerID = '".$ln['ID']."'", ARRAY_A)[0];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addRecord'] == 'addRecord') {
	if($_POST['completionStatus'] == 1 || $_POST['completionStatus'] == 6){
		$outcome = '';
		$dateAcheived = '';
		$dateWithdrawn = '';
		$withdrawalReason = '';
		$intWithdrawalReason = '';
		$withdrawNote = '';
	}
	if($_POST['completionStatus'] == 2){
		$outcome = $_POST['outcome'];
		$dateAcheived = $_POST['dateAcheived'];
		$dateWithdrawn = '';
		$withdrawalReason = '';
		$intWithdrawalReason = '';
		$withdrawNote = '';
	}
	if($_POST['completionStatus'] == 3){
		$outcome = '';
		$dateAcheived = '';
		$dateWithdrawn = $_POST['dateWithdrawn'];
		$withdrawalReason = $_POST['withdrawalReason'];
		$intWithdrawalReason = $_POST['intWithdrawalReason'];
		$withdrawNote = isset($_POST['withdrawNote']) ? $_POST['withdrawNote'] : '';
	}
	
	$udpated = $scdb->query("UPDATE cohort_learner_delivery SET completionStatus = '".$_POST['completionStatus']."', outcome = '".$outcome."', dateAcheived = '".$dateAcheived."', dateWithdrawn = '".$dateWithdrawn."', withdrawalReason = '".$withdrawalReason."', intWithdrawalReason = '".$intWithdrawalReason."', withdrawNote = '".$withdrawNote."', userID = $auid WHERE ID = '".$ld['ID']."'");
	header('Location: view-learning-delivery.php?cid='.$id);
}

//if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addRegister'] == 'addRegister') {
//	for($i = 1; $i<=$learnerCnt; $i++){
//		$learnerID = $_POST['learnerID_'.$i];	
//		$attended = $_POST['attended_'.$i];
//		$inserted = $scdb->insert('cohort_aim_register',['cohortAimID' => $id, 'learnerID' => $learnerID, 'sessionType' => $sessionType, 'regDate' => $regDate, 'attended' => $attended]);
//	}
//	header('Location: view-register.php?cid='.$id);
//}
?>
<!DOCTYPE html><head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/magn8-favicon.png">
    <title>Netcom | Expression of Interest | powered by magn8</title>
	<link href="dist/css/style.min.css" rel="stylesheet">
	<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
</head>
<body>
<?php get_topbar();?>
<section id="eoi-hero">
	<h1 class="text-center">EDIT LEARNING DELIVERY</h1>
</section>	

<section id="portal_dashboard">
	<div class="container-fluid">
		<div class="row page-titles">
            <div class="col-md-12 align-self-center text-center">
                <div class="d-flex justify-content-center align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
						<li class="breadcrumb-item"><a href="my-learning-delivery.php">My Learning Delivery</a></li>
						<li class="breadcrumb-item"><a href="view-learning-delivery.php?cid=<?php echo $id;?>">View Learning Delivery</a></li>
                        <li class="breadcrumb-item active">Edit Delivery Record</li>
                    </ol>
                </div>					
            </div>
        </div>
		
		
		<div class="row">
            <div class="col-12 col-md-8">
                <div class="card">
                    <div class="card-body">

                        <div class="row" style="background: #edf1f5;padding: 10px 0 0; ">
                            <div class="col-12 col-md-6">
                                <h3><strong><?php echo $ln['firstName']." ".$ln['lastName'];?></strong></h3>
                                <p><strong>Cohort ID: </strong><?php echo $cohort['cohortID']; ?></p>
                            </div>
							<div class="col-12 col-md-6">
                                &nbsp;
                            </div>
                        </div>
                        <div class="table-responsive mt-40">
							<form method="post">
								<div class="form-group row mt-4">
                                    <div class="col-sm-12">
                                        <label for="tel" class="control-label">Completion Status:</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                            <select class="form-control" name="completionStatus" id="cs">
                                                <option value="" selected>--- please select ---</option>
                                                <?php $statuses = $scdb->get_results("SELECT * FROM ilr_CompStatus ORDER BY code ASC");
                                                foreach ($statuses as $stat){?>
                                                <option value="<?php echo $stat->code;?>" <?php if($stat->code == $ld['completionStatus']){?>selected<?php } ?>><?php echo $stat->fe_display;?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
									<script>
                                        $("#cs").change(function () {
                                            if ($(this).val() == 3) {
                                                $("#wd").removeClass('hidden');
                                            } else {
                                                $("#wd").addClass('hidden');
                                            }
											if ($(this).val() == 2) {
                                                $("#comp").removeClass('hidden');
                                            } else {
                                                $("#comp").addClass('hidden');
                                            }

										});
                                    </script>
                                </div>
								
								<div id="comp" class="<?php if($ld['completionStatus'] != 2){?>hidden<?php } ?>">
									<div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Outcome:</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                <select class="form-control" name="outcome">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_Outcome ORDER BY code ASC");
                                                    foreach ($statuses as $stat){?>
                                                    <option value="<?php echo $stat->code;?>" <?php if($stat->code == $ld['outcome']){?>selected<?php } ?>><?php echo $stat->fe_display;?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Date Acheived:</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                <input type="date" name="dateAcheived" value="<?php echo $ld['dateAcheived'];?>" class="form-control"> 
                                            </div>
                                        </div>
                                    </div>
								</div>
								<div id="wd" class="<?php if($ld['completionStatus'] != 3){?>hidden<?php } ?>">
									<div class="form-group row">
                                        <div class="col-sm-12">
                                            <label for="tel" class="control-label">Withdrawal Reason (ILR):</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                <select class="form-control" name="withdrawalReason">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $statuses = $scdb->get_results("SELECT * FROM ilr_WithdrawReason ORDER BY code ASC");
                                                    foreach ($statuses as $stat){?>
                                                    <option value="<?php echo $stat->code;?>" <?php if($stat->code == $ld['withdrawalReason']){?>selected<?php } ?>><?php echo $stat->fe_display;?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        
                                    </div>
									<div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Withdrawal Reason (Internal):</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                <select class="form-control" name="intWithdrawalReason">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $wdr = $scdb->get_results("SELECT * FROM withdrawReasons WHERE active = '1' ORDER BY withdrawReason ASC");
                                                    foreach ($wdr as $wr){?>
                                                    <option value="<?php echo $wr->ID;?>" <?php if($wr->ID == $ld['intWithdrawalReason']){?>selected<?php } ?>><?php echo $wr->withdrawReason;?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Date Withdrawn:</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                <input type="date" name="dateWithdrawn" value="<?php echo $ld['dateWithdrawn'];?>" class="form-control"> 
                                            </div>
                                        </div>
                                    </div>
									<div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Further Detail:</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                <textarea name="withdrawNote" rows="4" class="form-control" placeholder="Add note here..."><?php echo $ld['withdrawNote'];?></textarea> 
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            &nbsp;
                                        </div>
                                    </div>
								</div>
								
                               
								<button type="submit" class="btn btn-info btn-md mt-3" name="addRecord" value="addRecord">Save Record</button> <a href="view-learning-delivery.php?cid=<?php echo $id;?>"><button type="button" class="btn btn-danger btn-md mt-3 ml-1">Cancel</button></a>
							</form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h4 class="card-title section_title">Information</h4>
                        <p>When adding a record, simply fill in as much of the form as you need and press Add Record. Your name and the date the record is taken will automatically be associated with the record.</p>
                    </div>
                </div>
            </div>
        </div>
		
	</div>
</section>
<!-- Modal -->
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add a Note</h4>
                <button type="button" class="close ml-3" data-dismiss="modal">&times;</button>

            </div>
            <div class="modal-body modal-back">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<section id="footer">
	<div class="container-fluid row">
		<div class="col-md-6 text-center text-md-left">
			<a href="#hero">
				<img src="../assets/images/system-logo.jpg" style="max-width:140px;" alt="homepage">
			</a>
		</div>
		<div class="col-md-6 text-md-right text-center mt-5 mt-md-0">
			<label style="margin:0;">Socials.</label>
			<p class="mt-3"><a href="" target="_blank"><i class="fab fa-twitter fa-lg"></i></a><a href="" target="_blank"><i class="fab fa-facebook fa-lg ml-3"></i></a><a href="" target="_blank"><i class="fab fa-linkedin fa-lg ml-3"></i></a></p>
		</div>
	</div>
	<div class="col-12 mt-4 text-center mb-2">
		&copy; <?php echo date('Y');?> Netcom | Web Portal | powered by magn8
	</div>
</section>	
<script>AOS.init();</script>
<script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
<script>
    $(function () {
        $('#active_cohorts').DataTable({
            "order": [
                [0, 'asc']
            ],

            "displayLength": 25
        });
    });
    $(function () {
        $('#completed_cohorts').DataTable({
            "order": [
                [0, 'asc']
            ],
            "displayLength": 25
        });
    });
</script>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>

<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/cookieconsent@3/build/cookieconsent.min.css" />
<script src="https://cdn.jsdelivr.net/npm/cookieconsent@3/build/cookieconsent.min.js" data-cfasync="false"></script>
<script>
    window.addEventListener("load", function(){
        window.cookieconsent.initialise({
            "palette": {
                "popup": {
                    "background": "#f5f5f5"
                },
                "button": {
                    "background": "#302e47",
                    "text": "#ffffff"
                }
            },
            "theme": "classic",
            "content": {
                "dismiss": "Accept",
                "link": "Privacy Policy",
                "href": "privacy-policy"
            }
        })});
</script>

<script>$("[data-toggle=tooltip").tooltip();</script>
</html>
</body>