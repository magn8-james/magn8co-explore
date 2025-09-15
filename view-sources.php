<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php'; 

get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
	<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
    <body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">View Sources</p>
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
                        <h2 class="text-themecolor w600"><b>View Sources</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="view-users.php">Home</a></li>
								<li class="breadcrumb-item"><a href="eoi-settings.php">EOI Settings</a></li>
                                <li class="breadcrumb-item active">View Sources</li>
                            </ol>
							<a href="add-source.php"><button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fas fa-user-plus"></i> Add Source</button></a>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive mt-40">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Source Name</th>
												<th>Source Category</th>
												<th>Associated Campaign</th>
                                                <th>Weblink</th>
												<th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php 
												$sources = $scdb->get_results("SELECT * FROM lead_sources WHERE active = 1 ORDER BY source ASC");
												foreach($sources as $source)
                                                {
                                                    $type = $scdb->get_var("SELECT source_type FROM source_types WHERE ID = '" . $source->categoryID . "';");
                                                    $campaign = $scdb->get_var("SELECT name FROM recruiting_campaigns WHERE ID = '" . $source->campaignID . "';");
											?>
                                                    <tr>
                                                        <td><?php echo $source->source;?></td>
                                                        <td><?php echo $type; ?></td>
                                                        <td><?php echo $campaign; ?></td>
                                                        <td><a href="#" class="copyURL">Copy Link</a><input type="hidden" value="<?php echo $source->weblink . "&lu=" . $auid; ?>"></td>
                                                        <td>
                                                            <a href="edit-source.php?id=<?php echo $source->ID;?>" title="edit profile"><i class="fas fa-pencil-alt fa-lg"></i></a> &nbsp;
                                                            <?php
                                                                if ($aul == 1)
                                                                {
                                                            ?>
                                                                    <a href="deactivate-source.php?id=<?php echo $source->ID;?>" title="Delete Source"><i class="fas fa-trash-alt fa-lg" style="color: red;"></i></a>
                                                            <?php
                                                                }
                                                            ?>
                                                        </td>
                                                    </tr>
											<?php 
                                                } 
                                            ?>
                                        </tbody>
                                        <script>
                                            $(".copyURL").on('click', function()
                                            {
                                                let element = $(this);
                                                let url = element.next().val();
                                                var tempInput = $('<input>');
                                                $('body').append(tempInput);
                                                
                                                tempInput.val(url).select();
                                                document.execCommand('copy');
                                                tempInput.remove();

                                                element.text("Copy Link (Copied URL!)");
                                                setTimeout(function() 
                                                {
                                                    element.text("Copy Link");
                                                }, 1500);
                                            });
                                        </script>
                                    </table>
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
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
	<script>
    	$(function() {
			$('#example').DataTable({
                "order": [
                    [1, 'asc']
                ],
                "displayLength": 25,
            });
		});
    </script>
</body>

</html>