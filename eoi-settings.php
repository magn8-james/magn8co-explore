<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['update_q'] == 'update_q') {
	for($i = 1; $i<=8; $i++){
		$q = isset($_POST['check_'.$i]) ? 'Y' : 'N';
		$updated = $scdb->query("UPDATE eoi_questions SET active = '".$q."' WHERE ID = '".$i."'");
	}
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addEvent'] == 'addEvent') {
    $eventSource = isset($_POST['eventSource']) ? addslashes($_POST['eventSource']) : '';

    if ($eventSource != '')
    {
        $inserted = $scdb->insert('event_sources',
        [
            'event' => $eventSource,
            'userID' => $auid
        ]);
    }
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
            <p class="loader__label">EOI Settings</p>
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
                        <h2 class="text-themecolor w600"><b>EOI Settings</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">EOI Settings</li>
								<a href="view-sources.php"><button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fas fa-user-plus"></i> Lead Sources</button></a>
								<a href="/eoi/" target="_blank"><button type="button" class="btn btn-info d-none d-lg-block m-l-15"><i class="fas fa-user-plus"></i> Add EOI</button></a>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
								<h4 class="card-title mt-2">Expression of Interest: Example Questions</h4>
                                <h6 class="card-title">Check the box for each question you would like to ask on the EOI form or add custom questions below.</h6>
                                <div class="table-responsive mt-2">
									<form method="post">
                                        <table class="table display table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Question</th>
                                                    <th>Question Type</th>
                                                    <th>Enabled?</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                    $qs = $scdb->get_results("SELECT * FROM eoi_questions ORDER BY ID ASC");
                                                    foreach($qs as $q){
                                                ?>
                                                <tr>
                                                    <td><?php echo $q->question;?></td>
                                                    <td><?php echo $q->type;?></td>
                                                    <td><input type="checkbox" class="jp-tick" name="check_<?php echo $q->ID;?>" <?php if($q->active =='Y'){?>checked<?php } ?>></td>	
                                                </tr>
                                                <?php } ?>

                                            </tbody>
                                        </table>
										<button type="submit" name="update_q" value="update_q" class="btn btn-info mt-3">Update EOI Form</button>
									</form>
                                </div>
								
                            </div>
                        </div>
                    </div>
					
					<div class="col-12 col-md-4">
						<div class="card bg-dark">
							<div class="card-body">
								<h3>Instructions</h3>
								<p>By ticking and unticking the the check boxes on the optional questions opposite, you can enable / disable the question on the EOI form.</p>
								<p>Use the buttons above to create a new EOI and to control the EOI Lead Sources</p>
							</div>
						</div>
						<div class="card">
							<div class="card-body">
                                <h3 class="card-title mt-2">Event Sources</h3>
                                <form method="POST">
                                    <div class="col-12">
                                        <div class="form-group row">
                                            <input type="text" name="eventSource" class="col-6 form-control" placeholder="Event Source">
                                            <div class="col-6">
                                                <button type="submit" name="addEvent" value="addEvent" class="btn btn-info btn-md">Add Event Source</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <div class="table-responsive mt-2">
									<form method="post">
                                        <table class="table display table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Event Sources</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                    $events = $scdb->get_results("SELECT event FROM event_sources WHERE active = 1 ORDER BY event ASC");
                                                    foreach($events as $event)
                                                    {
                                                ?>
                                                        <tr>
                                                            <td><?php echo $event->event;?></td>
                                                        </tr>
                                                <?php
                                                    }
                                                ?>
                                            </tbody>
                                        </table>
									</form>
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