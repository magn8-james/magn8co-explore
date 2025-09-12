<?php

include 'load.php';



$ref = $_GET['ref'];



$course = $lardb->get_row("SELECT 

    *

		FROM LearningDelivery

	WHERE LearnAimRef = '$ref'"

    , ARRAY_A);



$frameworks = $lardb->get_results("

SELECT 

    f.IssuingAuthorityTitle AS Title,

    fa.FworkCode AS Code,

    CONCAT(fa.ProgType, ' - ', pt.ProgTypeDesc) AS Type,

    CONCAT(f.PwayCode, ' - ', f.PathwayName) AS Pathway,

    fa.EffectiveFrom,

    fa.EffectiveTo,

    CONCAT(fa.FrameworkComponentType, ' - ', act.ApprenticeshipComponentTypeDesc) as ComponentType,

    CONCAT(ia.IssuingAuthority,

            ' - ',

            ia.IssuingAuthorityDesc) AS IssuingAuthority

FROM

    FrameworkAims fa

        LEFT JOIN

    Framework f ON f.FworkCode = fa.FworkCode

        AND f.ProgType = fa.ProgType

        LEFT JOIN

    ProgType pt ON fa.ProgType = pt.ProgType

        LEFT JOIN

    IssuingAuthority ia ON ia.IssuingAuthority = f.IssuingAuthority

		LEFT JOIN

    ApprenticeshipComponentType act ON act.ApprenticeshipComponentType = fa.FrameworkComponentType

WHERE

    LearnAimRef = '$ref';"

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

									<h3>Frameworks</h3>

									<?php if(!$frameworks) { echo "<p>There are no frameworks to display.</p>"; }

									else { foreach ($frameworks as $framework) { ?>

										<h5><?php echo $framework['Title'];?></h5>

										<p class="m-0"><b>Code: </b><?php echo $framework['Code'];?></p>

										<p class="m-0"><b>Type: </b><?php echo $framework['Type'];?></p>

										<p class="m-0"><b>Pathway: </b><?php echo $framework['Pathway'];?></p>

										<p class="m-0"><b>Effective From: </b><?php echo date('j F Y', strtotime($framework['EffectiveFrom']));?></p>

										<p class="m-0"><b>Effective To: </b><?php echo date('j F Y', strtotime($framework['EffectiveTo']));?></p>

										<p class="m-0"><b>Component type: </b><?php echo $framework['ComponentType'];?></p>

										<p class="m-0"><b>Issuing authority: </b><?php echo $framework['IssuingAuthority'];?></p>

										<hr>

									<?php }} ?>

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