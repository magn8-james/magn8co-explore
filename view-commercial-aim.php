<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
$caid = isset($_GET['caid']) ? $_GET['caid'] : $_SESSION['caid'];
$ca = getComAim($caid);
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_unit'] == 'add_unit') {
	$inserted = $scdb->insert('commercial_aim_units',['aimID' => $caid, 'unitTitle' => $_POST['unit_title'], 'unitDescription' => $_POST['unit_description']]);
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_document'] == 'add_document') {
	if ($_FILES['fileToUpload']['size'] > 0){
		$rand = rand(10001,99999);
		
		$doc_title = isset($_POST['doc_name']) ? $_POST['doc_name'] : '';
        move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], "uploaded_docs/".$rand."_".$caid."_" . $_FILES["fileToUpload"]["name"]);
        $filename_use = $rand."_".$caid."_".$_FILES["fileToUpload"]["name"];

		$inserted = $scdb->insert('commercial_aim_unit_material',['aimID' => $caid, 'docName' => $filename_use, 'displayName' => $doc_title, 'unitID' => $_POST['unitID']]);

	} 		

}
$ca = getComAim($caid);
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<body class="horizontal-nav skin-megna fixed-layout">
<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css"/>
<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>
<div class="preloader">
    <div class="loader">
        <div class="loader__figure"></div>
        <p class="loader__label">Aim Details</p>
    </div>
</div>

<div id="main-wrapper">
    <?php
    get_topbar();
    get_leftbar();
    ?>
    <div class="page-wrapper">
        <div class="container-fluid">
            <div class="row page-titles">
                <!--- BREADCUMBS --->
                <div class="col-md-5 align-self-center">
                    <h2 class="text-themecolor w600"><?php echo $ca['aimName'];?></h2>
                </div>
                <div class="col-md-7 align-self-center text-right">
                    <div class="d-flex justify-content-end align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item"><a href="commercial-aims.php">All Commercial Aims</a></li>
                            <li class="breadcrumb-item active">Commercial Aim</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!--- PAGE CONTENT --->
            <div class="row">
                <div class="col-12 col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Aim Details</h4>
							<p class="mt-3"><strong>Aim Name: </strong><?php echo $ca['aimName'];?></p>
							<p class="mt-3"><strong>AimDescription: </strong><br><?php echo $ca['aimDescription'];?></p>
                            <p class="mt-3"><strong>Planned GLH: </strong><?php echo $ca['glh'];?></p>
							<p class="mt-3"><strong>Aim Cost: </strong>&pound;<?php echo $ca['aimCost'];?></p>
						</div>
					</div>
					
					<div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Add a Delivery Unit</h4>
							<form method="post">
                                <div class="col-sm-12">
                                    <label for="email_address" class="col-sm-12 control-label">Unit Title</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                        <input type="text" name="unit_title" class="form-control" id="Course Name" placeholder="Unit Title">
                                    </div>
                                </div>
								<div class="col-sm-12 mt-3">
                                    <label for="email_address" class="col-sm-12 control-label">Unit Description</label>
									<textarea name="unit_description" class="form-control" rows="5" placeholder="Details of what is being delivered within this unit."></textarea>
                                </div>
                                <div class="form-group row mt-4">
                                    <div class="col-sm-9">
                                        <button type="submit" name="add_unit" value="add_unit" class="btn btn-info btn-lg waves-effect waves-light">Add Unit</button>
                                    </div>
                                </div>
							</form>
						</div>
					</div>
					
					<div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Upload Course Material</h4>
							<form method="post" enctype="multipart/form-data">
                                <input type="file" name="fileToUpload" class="dropify">
                                <div class="form-group" style="margin-top: 20px">
                                    <label class="form-label">Document Name</label>
                                    <input type="text" name="doc_name" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Related Unit</label>
                                    <select class="form-control" name="unitID">
                                        <option value="">please select...</option>
										<?php 
										$units = $scdb->get_results("SELECT * FROM commercial_aim_units WHERE aimID = '".$caid."'");
										foreach($units as $unit){?>
										<option value="<?php echo $unit->ID;?>"><?php echo $unit->unitTitle;?></option>
										<?php } ?>
                                        
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-md btn-success mt-4" name="add_document" value="add_document">Add Document</button>
                            </form>
						</div>
					</div>
                </div>
                <div class="col-12 col-md-8">
					
					<?php 
                    $units = $scdb->get_results("SELECT * FROM commercial_aim_units WHERE aimID = '".$caid."'");
					if(!$units){?>
					<div class="card bg-dark">
                        <div class="card-body">
							<div class="col-12">
								<p class="text-center">There are no units added for this delivery.  Add one now in the form to the right.</p>
							</div>
                            
                        </div>
                    </div>
					<?php } else {  
                    foreach($units as $unit){?>
					
                    <div class="card bg-dark">
                        <div class="card-body">
							<div class="row">
								<div class="col-md-6">
									<h4 class="card-title section_title">Unit Details</h4>
									<p class="mt-3"><strong>Unit Title: </strong><?php echo $unit->unitTitle;?></p>
									<p class="mt-3"><strong>Unit Description: </strong><br><?php echo $unit->unitDescription;?></p>
								</div>
								<div class="col-md-6">
									<h4 class="card-title section_title">Unit Course Material</h4>
									<?php 
									$docs = $scdb->get_results("SELECT * FROM commercial_aim_unit_material WHERE aimID = '".$caid."' AND unitID = '".$unit->ID."'");
									$i = 1;
                                    foreach ($docs as $doc) { ?>
									<p class="p-3" style="border-bottom:1px dotted;">Document <?php echo $i;?> - <a href="/uploaded_docs/<?php echo $doc->docName; ?>" title="view document" style="margin-right: 15px;" target="_blank"><?php echo $doc->displayName;?> <i class="fas fa-download ml-2"></i></a></p>
									<?php $i++; } ?>
								</div>
							</div>
                            
                        </div>
                    </div>
					
					<?php } } ?>
                </div>
            </div>
        </div>
    </div>


    <footer class="footer">
        <?php include("inc/footer-text.php"); ?>
    </footer>
    <!-- ============================================================== -->
    <!-- End footer -->
    <!-- ============================================================== -->
</div>
<!-- ============================================================== -->
<!-- End Wrapper -->
<!-- ============================================================== -->
<!-- ============================================================== -->
<!-- All Jquery -->
<!-- ============================================================== -->
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<!-- Bootstrap popper Core JavaScript -->
<script src="assets/node_modules/popper/popper.min.js"></script>
<script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- slimscrollbar scrollbar JavaScript -->
<script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
<!--Wave Effects -->
<script src="dist/js/waves.js"></script>
<!--Menu sidebar -->
<script src="dist/js/sidebarmenu.js"></script>
<!--Custom JavaScript -->
<script src="dist/js/custom.min.js"></script>
<script src="dist/js/pca.js"></script>
<!-- ============================================================== -->
<!-- This page plugins -->
<!-- ============================================================== -->
<script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
<script>
    $(function () {
        $('.dropify').dropify();

    });
</script>
</body>

</html>