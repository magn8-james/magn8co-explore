<?php

include 'load.php';



$ref = $_GET['ref'];



$course = $lardb->get_row("SELECT 

    ld.*,

    la.LearnAimRefTypeDesc,

    ss1.SectorSubjectAreaTier1,

    ss1.SectorSubjectAreaTier1Desc,

    ss2.SectorSubjectAreaTier2,

    ss2.SectorSubjectAreaTier2Desc,

    aoc.AwardOrgName

		FROM LearningDelivery ld

	LEFT JOIN 

    LearnAimRefType la

		ON la.LearnAimRefType = ld.LearnAimRefType

	LEFT JOIN SectorSubjectAreaTier1 ss1 ON ss1.SectorSubjectAreaTier1 = ld.SectorSubjectAreaTier1

	LEFT JOIN SectorSubjectAreaTier2 ss2 ON ss2.SectorSubjectAreaTier2 = ld.SectorSubjectAreaTier2

	LEFT JOIN AwardOrgCode aoc ON aoc.AwardOrgCode = ld.AwardOrgCode

		LEFT JOIN LearnDirectClassSystemCode ldc1 ON ldc1.LearnDirectClassSystemCode = ld.LearnDirectClassSystemCode1

		LEFT JOIN LearnDirectClassSystemCode ldc2 ON ldc2.LearnDirectClassSystemCode = ld.LearnDirectClassSystemCode2

		LEFT JOIN LearnDirectClassSystemCode ldc3 ON ldc3.LearnDirectClassSystemCode = ld.LearnDirectClassSystemCode3

	WHERE LearnAimRef = '$ref'"

    , ARRAY_A);



$funding = $lardb->get_results("

SELECT 

	vcl.ValidityCategory as ValidityCategoryCode,

	vcl.ValidityCategoryDesc2 as Title,

    DATE_FORMAT(v.LastNewStartDate, '%d %M %Y') as LastNewStartDate,

    DATE_FORMAT(v.StartDate, '%d %M %Y') as StartDate,

    DATE_FORMAT(v.EndDate, '%d %M %Y') as EndDate,

    f.FundingCategory as Category,

    DATE_FORMAT(f.EffectiveFrom, '%d %M %Y') as EffectiveFrom,

    DATE_FORMAT(f.EffectiveTo, '%d %M %Y') as EffectiveTo,

    f.WeightingFactor as ProgrammeWeighting,

    CONCAT('£', FORMAT(f.RateWeighted, 2, 'en_GB')) as WeightedRate,

    CONCAT('£',FORMAT(f.RateUnweighted, 2, 'en_GB')) as UnweightedRate

FROM

    Validity v

        LEFT JOIN

    ValidityCategory vcl ON v.ValidityCategory = vcl.ValidityCategory

        LEFT JOIN

    Funding f ON f.LearnAimRef = v.LearnAimRef

WHERE

    f.LearnAimRef = '$ref';

", ARRAY_A);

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

                                    <?php include 'templates/course-nav.php'; ?>

								</div>

								<div class="col-12 col-md-8">

									<h3>Funding approved for selected year</h3>



                                    <?php if(!$funding) { echo "<p>There is no funding to display.</p>"; }

                                    else { foreach ($funding as $funding_item) { ?>



										<div style="margin-top: 30px">

											<h4><?php echo $funding_item['Title']; ?></h4>

											<p><b>Last date for new start: </b> <?php echo $funding_item['LastNewStartDate']; ?></p>



											<h5><b>Course validity</b></h5>

											<p><b>Valid from: </b> <?php echo $funding_item['StartDate']; ?></p>

											<p><b>Valid to: </b> <?php echo $funding_item['EndDate']; ?></p>



											<?php if($funding_item['ValidityCategoryCode'] != 'ANY') {?>

											<p style="margin: 0;"><b>Category: </b> <?php echo $funding_item['Category']; ?></p>

											<p style="margin: 0;"><b>Effective from: </b> <?php echo $funding_item['EffectiveFrom']; ?></p>

											<p style="margin: 0;"><b>Effective to: </b> <?php echo $funding_item['EffectiveTo']; ?></p>

											<p style="margin: 0;"><b>Programme weighting: </b> <?php echo $funding_item['ProgrammeWeighting']; ?></p>

											<p style="margin: 0;"><b>Weighted rate: </b> <?php echo $funding_item['WeightedRate']; ?></p>

											<p style="margin: 0;"><b>Unweighted rate: </b> <?php echo $funding_item['UnweightedRate']; ?></p>

											<?php }?>

											<hr>

										</div>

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