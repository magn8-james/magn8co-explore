<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_centre'] == 'add_centre') {
	
	$inserted = $scdb->insert('assessment_centres',['name' => $_POST['centre_name'], 'address' => $_POST['address'], 'postcode' => $_POST['postcode'], 'tel' => $_POST['tel']]);
			
}
get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <link href="assets/node_modules/typeahead.js-master/dist/typehead-min.css" rel="stylesheet">
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
 <script>
$(document).ready(function(){
	$('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
		localStorage.setItem('activeTab', $(e.target).attr('href'));
	});
	var activeTab = localStorage.getItem('activeTab');
	if(activeTab){
		$('#myTab a[href="' + activeTab + '"]').tab('show');
	}
});
</script>   
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
<body class="horizontal-nav skin-megna fixed-layout">
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Assessment Centres</p>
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
                        <h2 class="text-themecolor w600"><b>Assessment Centres</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Assessment Centres</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
								
								<h4 class="card-title mt-4">Here are the added Assessment Centres </h4>
                                <div class="table-responsive m-t-40">
                                    <table class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Address</th>
                                                <th>Contact Tel</th>
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                $centres = $scdb->get_results("SELECT * FROM assessment_centres ORDER BY ID ASC");
                                                foreach($centres as $centre){
                                            ?>
                                            <tr>
                                                <td><?php echo $centre->name;?></td>
                                                <td><?php echo nl2br($centre->address);?></td>	
                                                <td><?php echo $centre->tel;?></td>
                                                <td><a href="view-assessment-centre.php?id=<?php echo $centre->ID;?>"><i class="fas fa-search fa-lg mr-4"></i></a><?php if($centre->active == 1){?><a href="deactivate-centre.php?id=<?php echo $centre->ID;?>" style="color: forestgreen;cursor: pointer;" title="Turn off Centre"><i class="fas fa-check-circle fa-lg"></i></a><?php } else {?><a href="activate-centre.php?id=<?php echo $status->ID;?>" style="color: red;" title="Turn On Centre"><i class="fas fa-ban fa-lg"></i></a><?php } ?></td>
                                            </tr>
                                            <?php } ?>

                                        </tbody>
                                    </table>
                                </div>
								
                            </div>
                        </div>
                    </div>
					
					<div class="col-12 col-md-4">
						<div class="card bg-dark">
							<div class="card-body">
								<h3>Add an Assessment Centre</h3>
								<p>Use the form below to add a new assessment centre to your system. This centre can then be selected from the learner EOI status update.</p>
								<form method="post">
									<?php $i = 1;?>
									<p class="mt-5"><?php echo $i; $i++;?> - Centre Name?</p>
									<input type="text" name="centre_name" class="form-control" placeholder="Center Name">
									
									<p class="mt-3"><?php echo $i; $i++;?> - Address &amp; Postcode</p>
									<textarea class="form-control" rows="4" name="address" placeholder="address of assessment centre"></textarea>
									<input type="text" name="postcode" class="form-control mt-3" placeholder="Postcode">
									<p class="mt-3"><?php echo $i;?> - Contact Tel</p>
									<input type="tel" name="tel" class="form-control" placeholder="Contact Tel">
									<button type="submit" name="add_centre" value="add_centre" class="btn btn-info mt-3"><i class="fa fa-plus-circle"></i> Add Assessment Centre</button>
								</form>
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
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
	<script src="assets/node_modules/typeahead.js-master/dist/typeahead.bundle.min.js"></script>
    <script src="assets/node_modules/typeahead.js-master/typeahead.init.js"></script>
	<script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
	<script>
    	$(function() {
			$('#example2').DataTable({
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
		});
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
   
	<script type="text/javascript">
        $(".training_row_position").sortable({
            delay: 150,
            stop: function() {
                var selectedData = new Array();
                $('.training_row_position>tr').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        });
        function updateOrder(data) {
            $.ajax({
                url:"training-status-position.php",
                type:'post',
                data:{position:data},
                success:function(data){
                    //toastr.success('Your Change Successfully Saved.');
                }
            })
        }
    </script>
	<script type="text/javascript">
        $(".destination_row_position").sortable({
            delay: 150,
            stop: function() {
                var selectedData = new Array();
                $('.destination_row_position>tr').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        });
        function updateOrder(data) {
            $.ajax({
                url:"destination-status-position.php",
                type:'post',
                data:{position:data},
                success:function(data){
                    //toastr.success('Your Change Successfully Saved.');
                }
            })
        }
    </script>
</body>

</html>