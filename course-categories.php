<?php

include 'load.php';



$ref = $_GET['ref'];



$course = $lardb->get_row("SELECT 

    *

		FROM LearningDelivery

	WHERE LearnAimRef = '$ref'"

    , ARRAY_A);



$categories = $lardb->get_results("SELECT 

        ldc.*,

    cl.categoryName,

    cl.ParentCategoryRef

	FROM LearningDeliveryCategory ldc

	LEFT JOIN Category cl ON cl.CategoryRef = ldc.CategoryRef

	WHERE ldc.LearnAimRef = '$ref'"

    , ARRAY_A);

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

		<p class="loader__label">View Courses</p>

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

				<div class="col-12 text-center">
					<h3 class="text-themecolor w600"><strong><?php echo $course['LearnAimRefTitle'];?></strong></h3>
				</div>

			</div>

		</div>



		<div class="container">



			<!--- PAGE CONTENT --->

			<div class="row">

				<div class="col-12 col-md-12">

					<div class="card">

						<div class="card-body">

							<div class="row">

								<div class="col-12 col-md-4">

                                    <?php include 'templates/course-nav.php';?>

								</div>

								<div class="col-12 col-md-8">

									<h3>Categories</h3>

									<table class="table">

										<thead>

										<tr>

											<th>Category code</th>

											<th>Description</th>

											<th>Parent category code</th>

											<th>Effective from</th>

											<th>Effective to</th>

										</tr>

										</thead>

										<tbody>

										<?php if($categories) { foreach ($categories as $category) {?>

											<tr>

												<td><?php echo $category['CategoryRef'];?></td>

												<td><?php echo $category['categoryName'];?></td>

												<td><?php echo $category['ParentCategoryRef'];?></td>

												<td><?php echo date('j F Y', strtotime($category['EffectiveFrom']));?></td>

												<td><?php echo date('j F Y', strtotime($category['EffectiveTo']));?></td>

											</tr>

										<?php }} else {?>

											<p>There is no category information to display.</p>

                                        <?php }?>

										</tbody>

									</table>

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

</body>



</html>