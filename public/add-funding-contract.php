<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 
$fid = getFID();

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_contract'] == 'add_contract') {
	
	if ($_FILES['fileToUpload1']['size'] > 0){
		$rand = rand(10001,99999);
        move_uploaded_file($_FILES["fileToUpload1"]["tmp_name"], "uploaded_docs/".$rand."_".$fid."_" . $_FILES["fileToUpload1"]["name"]);
        $filename_use = $rand."_".$fid."_".$_FILES["fileToUpload1"]["name"];
		$inserted = $scdb->insert('funder_contract',['fid' => $fid, 'docName' => $filename_use, 'userID' => $auid]);
		header('Location: view-funder.php');
	} 		

}

get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
	<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
    
	<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
	<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
<body class="horizontal-nav skin-megna fixed-layout">
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Add Funder</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php 
		get_topbar();get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
					<!--- BREADCUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600">Upload Funder Contract</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item"><a href="funders.php">Funders</a></li>
								<li class="breadcrumb-item"><a href="view-funder.php">View Funder</a></li>
                                <li class="breadcrumb-item active">Upload Contract</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
								<h4 class="card-title section_title">Funder Contract</h4>
                                <form class="form-horizontal p-t-20" method="post" enctype="multipart/form-data">
									
									<h4 class="mt-4">Upload the funding contract</h4>
                                    <div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="tel" class="control-label">Upload here: </label>
                                            <div class="input-group">
                                            	<input type="file" name="fileToUpload1" class="dropify">
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	&nbsp;
                                        </div>
                                    </div>									

								</div>
							</div>							
						
                            <div class="form-group row mb-5">
                                <div class="col-sm-9">
                                    <button type="submit" name="add_contract" value="add_contract" class="btn btn-info btn-lg waves-effect waves-light">Upload Contract</button> <a href="view-funder.php"><button type="button" class="btn btn-danger btn-lg">Skip</button></a>
                                </div>
                            </div>
                        </form>
                    </div>
					<div class="col-12 col-md-4">
						<div class="card bg-dark">
							<div class="card-body">
								<h3>Information</h3>
								<p>You can upload the funding cotract here now or press <strong>SKIP</strong> to add later from the funder view.</p>
							</div>
						</div>
					</div>
                </div>
            </div>
        </div>
		
		

        <footer class="footer">
            <?php include("inc/footer-text.php");?>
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
	<script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script>
    $(function () {
        $('.dropify').dropify();

    });
	</script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
</body>

</html>