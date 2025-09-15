<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$cus = getCustomer();
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateStatus'] == 'updateStatus') {

    $emCheck = $scdb->get_results("SELECT * FROM emails WHERE statusID = '".$_POST['status']."'", ARRAY_A)[0];
    if($emCheck){			
        include('inc/status-send-email.php');		
        $updated = $scdb->query("UPDATE candidates SET status = '".$_POST['status']."', statusUpdate = '".date('Y-m-d G:i:s')."' WHERE ID = '".$cus['ID']."'");
    } else {
		$updated = $scdb->query("UPDATE candidates SET status = '".$_POST['status']."', statusUpdate = '".date('Y-m-d G:i:s')."' WHERE ID = '".$cus['ID']."'");
    }
	$st = $scdb->get_results("SELECT * FROM status WHERE ID = '".$_POST['status']."'", ARRAY_A)[0];
   	$inserted = $scdb->insert('candidate_history',['leadID' => $cus['ID'], 'action' => "Status manually changed to '".$st['status']."'", 'userID' => $auid]);
	$inserted = $scdb->insert('status_history',['leadID' => $cus['ID'], 'status' => $_POST['status'], 'userID' => $auid]);
	$s = $_POST['status'];
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_note'] == 'add_note') {
	$inserted = $scdb->insert('customer_notes',['leadID' => $cus['ID'], 'note' => $_POST['note'], 'userID' => $auid]);
	$inserted = $scdb->insert('candidate_history',['candID' => $cus['ID'], 'action' => "New note left on account.", 'userID' => $auid]);
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_document'] == 'add_document') {
	if ($_FILES['fileToUpload']['size'] > 0){
		$rand = rand(10001,99999);
		
		$doc_title = isset($_POST['doc_name']) ? $_POST['doc_name'] : '';
        move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], "uploaded_docs/".$rand."_".$cus['ID']."_" . $_FILES["fileToUpload"]["name"]);
        $filename_use = $rand."_".$cus['ID']."_".$_FILES["fileToUpload"]["name"];
		$inserted = $scdb->insert('candidate_docs',['candID' => $cus['ID'], 'docName' => $filename_use, 'displayName' => $doc_title, 'agentID' => $auid]);
		$inserted = $scdb->insert('candidate_history',['candID' => $cus['ID'], 'action' => "The document - '".$doc_title."' was uploaded", 'userID' => $auid]);
	} 		

}
$cus = getCustomer();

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
<?php get_header_end();?>
<!--
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">View Candidate</p>
        </div>
    </div>
-->
	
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
                                <li class="breadcrumb-item active">Candidate View</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				
				<div class="row">
                    <div class="col-12 col-md-12">
							
								
                        <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                            <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#overview" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Candidate Overview</span></a></li>
							<li class="nav-item"><a class="nav-link" data-toggle="tab" href="#emailcontact" role="tab"><span class="hidden-sm-up"><i class="fas fa-address-card"></i></span> <span class="hidden-xs-down">Contact Tools</span></a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#notes" role="tab"><span class="hidden-sm-up"><i class="fas fa-edit"></i></span> <span class="hidden-xs-down">Notes</span></a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#documents" role="tab"><span class="hidden-sm-up"><i class="fas fa-edit"></i></span> <span class="hidden-xs-down">Documents</span></a></li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane active" id="overview" role="tabpanel">
                                <?php include('inc/candidate_overview.php');?>
                            </div>							

                            <div class="tab-pane" id="emailcontact" role="tabpanel">
                                <?php include('inc/candidate_contact.php');?>
                            </div>

                            <div class="tab-pane" id="notes" role="tabpanel">
                                <?php include('inc/candidate_notes.php');?>
                            </div>

                            <div class="tab-pane" id="documents" role="tabpanel">
                                <?php include('inc/candidate_documents.php');?>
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
		 $('.delete').on('click', function () {
            let response = confirm("Are you sure you want to delete this?");

            if(response) {
                window.location.href = $(this).data('href');
            }
        });
    </script>
</body>

</html>