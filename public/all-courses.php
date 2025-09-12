<?php
include 'load.php';
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>
<div class="preloader">
	<div class="loader">
		<div class="loader__figure"></div>
		<p class="loader__label">Find a Learning Aim</p>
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
					<h2 class="text-themecolor w600"><b>Find a Learning Aim</b></h2>
				</div>
				<div class="col-md-7 align-self-center text-right">
					<div class="d-flex justify-content-end align-items-center">
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="view-users.php">Home</a></li>
							<li class="breadcrumb-item active">Find a Learning Aim</li>
						</ol>
					</div>
				</div>
			</div>

			<!--- PAGE CONTENT --->
			<div class="row">
				<div class="col-12 col-md-12">
					<div class="card">
						<div class="card-body">
							<div class="row" style="background: #edf1f5;padding: 10px;">
								<div class="col-12 col-md-3">
									<input type="text" name="search" class="form-control" id="search_input">									
								</div>
								<div class="col-md-9 text-md-left">
									<button class="btn btn-info" id="search">Find Aims</button>
								</div>
							</div>


							<div class="col-12 mt-4 pl-4">
								<h4 class="card-title">Find a Learning Aim </h4>
								<h6 class="card-subtitle">Use the search field above to find related Learning Aims. Search by Aim Reference Number of Aim Name.</h6>
							</div>

							<div class="table-responsive mt-40" id="table" style="display: none;">
								<table id="example" class="table display table-bordered table-striped">
									<thead>
									<tr>
										<th>Ref</th>
										<th>Name</th>
										<th>Level</th>
										<th>Guided Learning Hours</th>
										<th>Awarding Body</th>
										<th>Last Date</th>
										<th>View Details</th>
									</tr>
									</thead>
									<tbody></tbody>
								</table>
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
<script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
<script>
    let table = $('#example').DataTable({
        order: [[2, 'asc']],
        ajax: {
            url: 'get-courses.php',
            dataSrc: '',
            data: function (data) {
                data.search = $('#search_input').val();
            }
        },
        deferRender: true,
        displayLength: 25,
		searching: false,
    });

    $('#example').on('preXhr.dt', function () {
       $('#table').hide();
	});

    $('#example').on('xhr.dt', function () {
        $('#table').show();
	})

    $(document).on("click", '#search', function (e) {
        if($('#search_input').val()) {
            table.ajax.reload();
        }
    });
</script>
</body>
<style>
	#example {width: 100% !important;}
</style>
</html>