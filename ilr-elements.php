<?php
include 'load.php'; 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
	<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css"/>
    <body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">View Customer</p>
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
                        <h2 class="text-themecolor w600"><b><?php echo $cus['firstName']." ".$cus['lastName'];?></b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Learner View</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				
				<div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
								
								
								<ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                                     <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#learner" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">ILR Learner</span></a></li> 
									<li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#fam" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Funding and Monitoring</span></a></li>  
                                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#eam" role="tab"><span class="hidden-sm-up"><i class="fas fa-address-card"></i></span> <span class="hidden-xs-down">Employment and Monitoring</span></a> </li>
									<li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#he" role="tab"><span class="hidden-sm-up"><i class="fas fa-address-card"></i></span> <span class="hidden-xs-down">Learner HE</span></a> </li>
									<li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#ld" role="tab"><span class="hidden-sm-up"><i class="fas fa-address-card"></i></span> <span class="hidden-xs-down">Learning Delivery</span></a> </li>
									<li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#ldfam" role="tab"><span class="hidden-sm-up"><i class="fas fa-address-card"></i></span> <span class="hidden-xs-down">Learning Delivery (FAM)</span></a> </li>
                                </ul>
								
								<div class="tab-content">
									<div class="tab-pane active" id="learner" role="tabpanel">
										<?php include('inc/ilr-learner.php');?>
									</div>
									
									<div class="tab-pane" id="fam" role="tabpanel">
										<?php include('inc/ilr-fam.php');?>
									</div>								
								
									<div class="tab-pane" id="eam" role="tabpanel">
										<?php include('inc/ilr-eam.php');?>
									</div>
									
									<div class="tab-pane" id="he" role="tabpanel">
										<?php include('inc/ilr-he.php');?>
									</div>
									
									<div class="tab-pane" id="ld" role="tabpanel">
										<?php include('inc/ilr-ld.php');?>
									</div>
									
									<div class="tab-pane" id="ldfam" role="tabpanel">
										<?php include('inc/ilr-ldfam.php');?>
									</div>
								
									
								</div>
								
								
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
		
		

        <footer class="footer">
            <?php include("inc/footer-text.php");?>
        </footer>
    </div>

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
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <!--morris JavaScript -->
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
		<script src="assets/node_modules/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
<script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>

<script>
    $(function () {
        // For select 2
        $(".select2").select2();
        $('.dropify').dropify();

    });
</script>
	<script>
    	$(function() {
			$('#example').DataTable({
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
		});
    </script>
</body>

</html>