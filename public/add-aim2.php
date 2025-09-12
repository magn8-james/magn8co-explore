<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 

$ref = isset($_GET['ref']) ? $_GET['ref'] : '';
$course = $lardb->get_row("SELECT 
    ld.*,
    la.LearnAimRefTypeDesc,
    ss1.SectorSubjectAreaTier1,
    ss1.SectorSubjectAreaTier1Desc,
    ss2.SectorSubjectAreaTier2,
    ss2.SectorSubjectAreaTier2Desc,
    aoc.AwardOrgName,
    aoc.AwardOrgCode
		FROM LearningDelivery ld
	LEFT JOIN 
		    LearnAimRefType la
		ON la.LearnAimRefType = ld.LearnAimRefType
	LEFT JOIN SectorSubjectAreaTier1 ss1 ON ss1.SectorSubjectAreaTier1 = ld.SectorSubjectAreaTier1
	LEFT JOIN SectorSubjectAreaTier2 ss2 ON ss2.SectorSubjectAreaTier2 = ld.SectorSubjectAreaTier2
	LEFT JOIN AwardOrgCode aoc ON aoc.AwardOrgCode = ld.AwardOrgCode
		LEFT JOIN LearnDirectClassSystemCode ldc1 ON ldc1.LearnDirectClassSystemCode = ld.LearnDirectClassSystemCode1
		LEFT JOIN LearnDirectClassSystemCode ldc2 ON ldc2.LearnDirectClassSystemCode = ld.LearnDirectClassSystemCode2
		LEFT JOIN LearnDirectClassSystemCode ldc3 ON ldc3.LearnDirectClassSystemCode = ld.LearnDirectClassSystemCode3
	WHERE LearnAimRef = '$ref'"
	, ARRAY_A);

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_aim'] == 'add_aim') {
   	$inserted = $scdb->insert('our_aims', ['aimRef' => $_POST['aim_ref'], 'aimName' => $_POST['aim_name'], 'awardBody' => $_POST['awardBody'], 'sof' => 'NULL', 'fundingVal' => $_POST['funding_value'] ?: 'NULL', 'glh' => $_POST['glh'], 'min_glh' => $_POST['min_glh'], 'max_glh' => $_POST['max_glh']]);

	$id = $scdb->getInsert_Id();

	foreach ($_POST['funders'] as $funder) {
		$scdb->insert('our_aims_funding_sources', [
			'ourAimID' => $id,
			'fundingSourceID' => $funder
		]);
	}
	
	if($_POST['dam']) {
		foreach ($_POST['dam'] as $dam) {
			$scdb->insert('aim_dam_codes', [
				'aimID' => $id,
				'damCode' => $dam['ID']
			]);
		}
	}

	header('Location: our-aims.php');
}
get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <body class="horizontal-nav skin-megna fixed-layout">
	<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
	<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Add an Aim</p>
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
                        <h2 class="text-themecolor w600">Add an Aim</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item"><a href="all-aims.php">Find a Learning Aim</a></li>
                                <li class="breadcrumb-item active">Add an Aim</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-8">
						<form class="form-horizontal p-t-20" method="post">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Learning Aim Details</h4>
                                    <div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="email_address" class="col-sm-12 control-label">Aim Reference</label> 
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                <input type="text" name="aim_ref" class="form-control" id="Aim Ref" value="<?php echo $ref;?>" placeholder="Aim Reference Number">
                                            </div>
                                        </div>
										<div class="col-sm-6">
                                        	&nbsp;
                                        </div>
                                    </div>
									<div class="form-group row">
										<div class="col-sm-12">
                                        	<label for="email_address" class="col-sm-12 control-label">Name</label>    
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                                <input type="text" name="aim_name" class="form-control" id="Aim Name" value="<?php echo $course['LearnAimRefTitle'];?>" placeholder="Name">
                                            </div>
                                        </div>										
                                    </div>
									<div class="form-group row">
										<div class="col-sm-12">
                                        	<label for="awardBody" class="col-sm-12 control-label">Awarding Body</label>    
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                <input type="text" name="awardBody" class="form-control" value="<?php echo $course['AwardOrgCode'] != 'NONE' ? $course['AwardOrgCode'] : null; ?>" placeholder="Awarding Body">
                                            </div>
                                        </div>										
                                    </div>
								</div>
							</div>
							
							<div class="card">
                            	<div class="card-body">
									<h4 class="card-title section_title">Funding Details</h4>
									<div class="form-group row mt-3">
                                        <div class="col-sm-12">
                                            <label for="userlevel" class="col-sm-12 control-label">Please select the source(s) of funding: </label>
											<div class="d-flex flex-wrap">
                                            <?php $funders = $scdb->get_results("SELECT * FROM funders ORDER BY sofCode ASC");
                                                foreach ($funders as $funder){
                                                    $sof = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_SOF WHERE code = '".$funder->sofCode."'", ARRAY_A)[0];?>
                                                <div class="col-4">
                                                    <label class="row align-items-center mt-4">
                                                        <div class="col-2 text-center">
                                                            <input type="checkbox" name="funders[]" class="jp-tick" value="<?php echo $funder->sofCode;?>">
                                                        </div>
                                                        <div class="col-9">
                                                            <span class="control-label"><?php echo $sof['be_display'];?></span>
                                                        </div>
                                                    </label>
                                                </div>
                                            <?php } ?>
											</div>
                                        </div>
                                    </div>
									
									<div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="email_address" class="col-sm-12 control-label">Funding Value</label> 
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pound-sign"></i></span></div>
                                                <input type="number" step="0.01" name="funding_value" class="form-control" id="fundval"  placeholder="150.00">
                                            </div>
                                        </div>
										<div class="col-sm-6">
											<label for="email_address" class="col-sm-12 control-label">Guided Learning Hours</label> 
                                        	<div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clock"></i></span></div>
                                                <input type="text" name="glh" class="form-control" id="glh" value="<?php echo $course['GuidedLearningHours'] ?: 'Not Provided';?>" placeholder="eg. 15">
                                            </div>
                                        </div>
                                    </div>
									
									<div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="email_address" class="col-sm-12 control-label">Minimum Ofqual guided learning hours</label> 
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clock"></i></span></div>
                                                <input type="text" name="min_glh" class="form-control" id="minglh" value="<?php echo $course['OfQualGlhMin'] ?: 'Not Provided';?>" placeholder="eg. 1">
                                            </div>
                                        </div>
										<div class="col-sm-6">
											<label for="email_address" class="col-sm-12 control-label">Maximum Ofqual guided learning hours</label> 
                                        	<div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clock"></i></span></div>
                                                <input type="text" name="max_glh" class="form-control" id="maxglh" value="<?php echo $course['OfQualGlhMax'] ?: 'Not Provided';?>" placeholder="eg. 50">
                                            </div>
                                        </div>
                                    </div>
								</div>
							</div>
							
							<div class="card">
                            	<div class="card-body">
									<h4 class="card-title section_title">Aim DAM Codes</h4>
									<p class="mt-4"><strong>Add any required DAM codes here that are required for the ILR submission.</strong><br><span class="small">You do not need to add this now (or at all if none needed), however the maximum number that can be added is 6.</span></p>
									
									<p><strong>Add DAM Codes</strong></p>
									<div class="form-group row mt-3">
										
                                        <div class="col-sm-7">
											<div id="dam_choices">
												
												<div class="row align-items-center">
													<div class="col-sm-10">
														
                                                        <select class="form-control" name="dam[0][ID]">
                                                            <option value="" selected>--- please select ---</option>
                                                            <?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_DAM ORDER BY code ASC");
                                                            foreach ($statuses as $stat){?>
                                                            <option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option>
                                                            <?php } ?>
                                                        </select>
													</div>
													<div class="col-sm-2">&nbsp;</div>
												</div>
											</div>
                                        </div>
										
										<div class="col-sm-5">
											<a href="#dam_repeater" id="dam_add"><button type="button" class="btn btn-success btn-md waves-effect waves-light">Add Another DAM</button></a>
										</div>
                                    </div>
									<script>
										$("#dam_add").click(function(){
                                            var a = $("#dam_choices").children().length;

                                            var html = '<div class="dchoice"><div class="row align-items-center mt-3"><div class="col-sm-10"><select class="form-control" name="dam[' + a + '][ID]"><option value="" selected>--- please select ---</option><?php $statuses = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_DAM ORDER BY code ASC");foreach ($statuses as $stat){?><option value="<?php echo $stat->code;?>"><?php echo $stat->be_display;?></option><?php } ?></select></div><div class="col-sm-2 text-center"><a href="#repeater" id="dam_remove"><i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a></div></div>';

                                            $("#dam_choices").append(html);

                                        });

										//REMOVE
										$("#dam_choices").on('click','#dam_remove',function() {
											$(this).closest('.dchoice').remove();
										});
                                    </script>

									<hr>
								</div>
							</div>
							
							

                            <div class="form-group row mb-5">
                                <div class="col-sm-9">
                                    <button type="submit" name="add_aim" value="add_aim" class="btn btn-info btn-lg waves-effect waves-light">Add Learning Aim</button> <a href="all-aims.php"><button type="button" class="btn btn-danger btn-lg">Cancel</button></a>
                                </div>
                            </div>
                        </form>
                    </div>
					<div class="col-12 col-md-4">
						<div class="card bg-dark">
							<div class="card-body">
								<h4 class="card-title section_title">Information</h4>
								<p>When adding a new learning aim, check all the prepopulated data and choose which of your funders to assign the aim to.</p>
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
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
</body>

</html>