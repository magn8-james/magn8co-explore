<?php

include 'load.php';



$ref = $_GET['ref'];



$course = $lardb->get_row("SELECT 

    ld.*,

    la.LearnAimRefTypeDesc

		FROM LearningDelivery ld

	LEFT JOIN 

        LearnAimRefType la

		ON la.LearnAimRefType = ld.LearnAimRefType

	WHERE LearnAimRef = '$ref'"

	, ARRAY_A);



$basicSkills = $lardb->get_row("

SELECT 

    CASE WHEN av.BasicSkillsType < 0 THEN 'Not Applicable' ELSE CONCAT(av.BasicSkillsType, ' - ', bst.BasicSkillsTypeDesc) END AS skillsType,

    CASE WHEN av.BasicSkillsType < 0 THEN 'No' ELSE 'Yes' END AS skillsTypeShort

FROM

    AnnualValue av

    LEFT JOIN BasicSkillsType bst ON bst.BasicSkillsType = av.BasicSkillsType

WHERE

    LearnAimRef = '$ref';

", ARRAY_A);



get_header_top();

?>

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

									<h3>Basic Skills</h3>

									<table class="table">

										<tr>

											<td><b>Basic skills</b></td>

											<td><?php echo $basicSkills['skillsTypeShort'];?></td>

										</tr>

										<tr>

											<td><b>Basic skills type</b></td>

											<td><?php echo $basicSkills['skillsType'];?></td>

										</tr>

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