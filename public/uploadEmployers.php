<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['submitEmployers'] == 'submitEmployers') 
{
    $fileMimes = array(
        'text/x-comma-separated-values',
        'text/comma-separated-values',
        'application/octet-stream',
        'application/vnd.ms-excel',
        'application/x-csv',
        'text/x-csv',
        'text/csv',
        'application/csv',
        'application/excel',
        'application/vnd.msexcel',
        'text/plain'
    );
	if ($_FILES['fileToUpload']['size'] > 0 && is_uploaded_file($_FILES['fileToUpload']['tmp_name']) && in_array($_FILES['fileToUpload']['type'], $fileMimes))
    {
        $existingLearners = [];
        $file = fopen($_FILES['fileToUpload']['tmp_name'], 'r');
		fgetcsv($file);
        while (($line = fgetcsv($file, 2000, ",")) !== FALSE) 
        {
            $location = $scdb->get_row("SELECT ID FROM locations WHERE location = '" . $line[7] . "';")->ID;
            $coverage = $scdb->get_row("SELECT ID FROM coverages WHERE name = '" . $line[6] . "';")->ID;
            switch ($line[1]) 
            {
                case 'Active Client':
                    $status = 1;
                    break;
                case 'Interested':
                    $status = 2;
                    break;
                case 'Prospect':
                    $status = 3;
                    break;
                case 'Not Interested':
                    $status = 4;
                    break;
                default:
                    $status = 0;
                    break;
            }
            $scdb->insert('employers', 
            [
                'companyName' => isset($line[0]) ? $line[0] : "",
                'sector' => 4,
                'employerStatus' => $status,
                'location' => isset($location) ? $location : 0,
                'address1' => isset($line[8]) ? $line[8] : "",
                'address2' => isset($line[9]) ? $line[9] : "",
                'address3' => isset($line[10]) ? $line[10] : "",
                'postcode' => isset($line[11]) ? $line[11] : "",
                'companyTel' => isset($line[3]) ? $line[3] : "",
                'companyEmail' => isset($line[4]) ? $line[4] : "",
                'website' => isset($line[2]) ? $line[2] : "",
                'coverage' => isset($coverage) ? $coverage : 0,
                'intID' => 0
            ]);

            $employer = $scdb->getInsert_Id();

            if (isset($line[14]) && $line[14] != "")
            {
                $scdb->insert('employer_contacts', 
                [
                    'contactEmployer' => $employer,
                    'contactName' => isset($line[14]) ? $line[14] : "",
                    'contactRole' => isset($line[15]) ? $line[15] : "",
                    'contactTel' => isset($line[16]) ? $line[16] : "",
                    'contactEmail' => isset($line[17]) ? $line[17] : "",
                ]);
            }   
            if (isset($line[18]) && $line[18] != "")
            {
                $scdb->insert('employer_contacts', 
                [
                    'contactEmployer' => $employer,
                    'contactName' => isset($line[18]) ? $line[18] : "",
                    'contactRole' => isset($line[19]) ? $line[19] : "",
                    'contactTel' => isset($line[20]) ? $line[20] : "",
                    'contactEmail' => isset($line[21]) ? $line[21] : "",
                ]);
            }            
        }
        fclose($file);
	}
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css"/>

<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>
<body class="horizontal-nav skin-megna fixed-layout">
<div class="preloader">
	<div class="loader">
		<div class="loader__figure"></div>
		<p class="loader__label">View Job</p>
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
					<h2 class="text-themecolor w600"><b><?php echo $job['jobTitle']; ?></b></h2>
				</div>
				<div class="col-md-7 align-self-center text-right">
					<div class="d-flex justify-content-end align-items-center">
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="index.php">Home</a></li>
							<li class="breadcrumb-item"><a href="<?php echo $backlink;?>">All Jobs</a></li>
							<li class="breadcrumb-item active">View Job</li>
					</div>
					</ol>
				</div>
			</div>
		</div>

		<!--- PAGE CONTENT --->

		<div class="row">
			<div class="col-12 col-md-12">
				<div class="row mt-4">
					<div class="col-md-4">
						<div class="card">
							<div class="card-body">
								<div class="row section_title align-items-centre justify-content-md-between">
									<h4 class="card-title mb-0"><div><i class="fas fa-id-badge mr-3"></i>Employers Details</div></h4>
								</div>
								<form class="form-horizontal p-t-20" method="post" enctype="multipart/form-data">
                                    <div class="form-group row">
										<div class="col-sm-6">
                                        	<label for="tel" class="control-label">Upload here: </label>
                                            <div class="input-group">
                                            	<input type="file" name="fileToUpload" class="dropify">
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-md btn-info" name="submitEmployers" value="submitEmployers">Submit</button>
                                </form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


<footer class="footer">
    <?php include("inc/footer-text.php"); ?>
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
    $(function () {
        $('#active_cohorts').DataTable({
            "order": [
                [0, 'asc']
            ],

            "displayLength": 25,
            "scrollY": '400px',
        });
    });
    $(function () {
        $('#completed_cohorts').DataTable({
            "order": [
                [0, 'asc']
            ],
            "displayLength": 25,
            "scrollY": '400px',
        });
    });
</script>
</body>

</html>