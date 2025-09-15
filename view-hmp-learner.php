<?php
include 'load.php'; 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$cid = isset($_GET['cid']) ? $_GET['cid'] : 0;
$ccid = isset($_GET['ccid']) ? $_GET['ccid'] : 0;
$pid = isset($_GET['pid']) ? $_GET['pid'] : 0;
$learner = $scdb->get_row("SELECT * FROM prison_leads WHERE ID = '" . $id . "';");

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_note'] == 'add_note') 
{
	$inserted = $scdb->insert('hmp_learner_notes',['leadID' => $id, 'note' => $_POST['note'], 'userID' => $auid]);
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_document'] == 'add_document') 
{
	if ($_FILES['fileToUpload']['size'] > 0){
		$rand = rand(10001,99999);
		
		$doc_title = isset($_POST['doc_name']) ? $_POST['doc_name'] : '';
        move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], "uploaded_docs/".$rand."_".$id."_" . $_FILES["fileToUpload"]["name"]);
        $filename_use = $rand."_".$id."_".$_FILES["fileToUpload"]["name"];

        $delete = 'null';
        if($_POST['delete']) {
            $delete = date("Y-m-d H:i:s", strtotime("+ $_POST[delete] years"));
        }

		$inserted = $scdb->insert('hmp_learner_docs',['leadID' => $id, 'docName' => $filename_use, 'displayName' => $doc_title, 'fileType' => $_POST['file_type'], 'agentID' => $auid, 'deleteDate' => $delete]);
	} 		

}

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
            <p class="loader__label">View HMP Learner</p>
        </div>
    </div>
	<script>
        $(document).ready(function()
        {
            $('a[data-toggle="tab"]').on('show.bs.tab', function(e) 
            {
                localStorage.setItem('activeHMPTab', $(e.target).attr('href'));
            });
            let found = false;
            Array.from(document.getElementById("myTab").getElementsByTagName('li')).forEach((element) => 
            {
                if ("#" + element.getElementsByTagName('a')[0].href.split("#")[1] == localStorage.getItem("activeHMPTab"))
                {
                    $('#myTab a[href="#' + element.getElementsByTagName('a')[0].href.split("#")[1] + '"]').tab('show');
                    found = true;
                }
            });
            if (!found)
            {
                var activeHMPTab = document.getElementById("myTab").getElementsByTagName('li')[0].getElementsByTagName('a')[0];
                if(activeHMPTab){
                    $('#myTab a[href="#' + activeHMPTab.href.split("#")[1] + '"]').tab('show');
                }
            }
        });
    </script>
    <div id="main-wrapper">
        <?php 
		    get_topbar();
            get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                    if ($ccid != "")
                    {
                        $crumbs = array("Home=index.php", "HMP Courses=prison-courses.php", "View Course=view-prison-course.php?ccid=" . $cid, "View Cohort=view-prison-cohort.php?cid=" . $cid . "&ccid=" . $ccid, "View Learner");
                    }
                    else if ($pid != "")
                    {
                        $crumbs = array("Home=index.php", "Prisons=prisons.php", "View Prison=view-prison.php?pid=" . $pid, "View Learner");
                    }
                    else
                    {
                        $crumbs = array("Home=index.php", "View HMP Learners=prison-learners.php", "View Learner");
                    }
                    echo get_breadcrumbs($learner->firstName . " " . $learner->lastName, $crumbs); 
                ?> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-12">
                        <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
							<li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#details" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span> <span class="hidden-xs-down">Learner Details</span></a></li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#courses" role="tab"><span class="hidden-sm-up"><i class="fas fa-address-card"></i></span> <span class="hidden-xs-down">Courses</span></a> </li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#notes" role="tab"><span class="hidden-sm-up"><i class="fas fa-edit"></i></span> <span class="hidden-xs-down">Notes</span></a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#documents" role="tab"><span class="hidden-sm-up"><i class="fas fa-edit"></i></span> <span class="hidden-xs-down">Documents</span></a></li>
                        </ul>

                        <div class="tab-content">
							<div class="tab-pane" id="details" role="tabpanel">
                                <?php include('hmp-learner-details.php');?>
                            </div>								

                            <div class="tab-pane" id="courses" role="tabpanel">
                                <?php include('hmp-learner-courses.php');?>
                            </div>

                            <div class="tab-pane" id="notes" role="tabpanel">
                                <?php include('hmp-learner-notes.php');?>
                            </div>

                            <div class="tab-pane" id="documents" role="tabpanel">
                                <?php include('hmp-learner-documents.php');?>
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