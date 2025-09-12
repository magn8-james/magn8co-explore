<?php
include 'load.php';

$user = $_GET['id'];
$month = $_GET['month'];
$year = $_GET['year'];

// Get current month and year if not provided
if (!$month) {
    $month = date('m');
}

if (!$year) {
    $year = date('Y');
}

// Get first day and number of days in the current month
$firstDayOfMonth = mktime(0, 0, 0, $month, 1, $year);
$numberOfDaysInMonth = date('t', $firstDayOfMonth);

$classes = $scdb->get_results("SELECT * FROM course_cohorts cc LEFT JOIN courses c ON cc.courseID = c.ID LEFT JOIN cohort_aims ca ON cc.ID = ca.cohortID LEFT JOIN our_aims oa ON oa.ID = ca.aimID WHERE ca.tutorID = $user AND MONTH(start_date) = $month AND YEAR(ca.start_date) = $year", ARRAY_A);

// Build HTML table
$html = '<table class="calendar">';
$html .= '<tr><th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th></tr>';

// Add blank cells for days before the 1st of the month
$html .= '<tr>';
for ($i = 1; $i <= date('w', $firstDayOfMonth); $i++) {
    $html .= '<td></td>';
}

// Add cells for each day of the month
$dayOfWeek = date('w', $firstDayOfMonth);
for ($day = 1; $day <= $numberOfDaysInMonth; $day++) {
    $dmy = date('Y-m-d', strtotime($year . "-" . $month . "-" . $day));
    if ($dayOfWeek == 7) {
        $html .= '<tr>';
        $dayOfWeek = 0;
    }

    $daysClasses = '';

    foreach ($classes as $class) {
        if (date('Y-m-d', strtotime($class['start_date'])) <= $dmy && date('Y-m-d', strtotime($class['end_date'])) >= $dmy) {
            $daysClasses .= "<a href='view-cohort.php?cid=" . $class['cohortID'] . "'>" . $class['courseName'] . " - " . $class['aimName'] . "</a>";
        }
    }


    $html .= '<td><div class="calendar-content">' . $day . $daysClasses . '</div></td>';
    $dayOfWeek++;
}

// Add blank cells for days after the last day of the month
for ($i = $dayOfWeek; $i < 7; $i++) {
    $html .= '<td></td>';
}

$html .= '</tr>';
$html .= '</table>';

$tutor = $scdb->get_row("SELECT * FROM accounts WHERE ID = $_GET[id]", ARRAY_A);

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css"/>
<body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end(); ?>
<div class="preloader">
	<div class="loader">
		<div class="loader__figure"></div>
		<p class="loader__label">View Calendar</p>
	</div>
</div>

<div id="main-wrapper">
    <?php
    get_topbar();
    get_leftbar();

	$array = [
		'id' => $_GET['id'],
		'month' => $_GET['month'],
		'year' => $_GET['year']
	];
    ?>
	<div class="page-wrapper">
		<div class="container-fluid">
			<!--- PAGE CONTENT --->

			<div class="row page-titles">
				<!--- BREADCUMBS --->
				<div class="col-md-5 align-self-center">
					<h2 class="text-themecolor w600"><b><?php echo $tutor['firstName'] . " " . $tutor['lastName']; ?></b></h2>
					<p>All Cohorts for: <?php echo date('F', strtotime($dmy)) . " " . date('Y', strtotime($dmy)); ?></p>
				</div>
				<div class="col-md-3 offset-4 align-self-center text-right">
					<div class="d-flex justify-content-end align-items-center">
						<select onchange="location = this.options[this.selectedIndex].value;">
                            <?php for ($i = 1; $i <= 12; $i++) { ?>
								<option value="view-calendar.php?<?php $array['month'] = $i; echo http_build_query($array); ?>" <?php echo $month == $i ? 'selected' : ''; ?>><?php echo date('F', strtotime("{$year}-{$i}-01")); ?></option>
                            <?php } ?>
						</select>
						<select onchange="location = this.options[this.selectedIndex].value;" class=" m-l-15">
                            <?php for ($i = date("Y") - 5; $i <= date('Y') + 5; $i++) { ?>
								<option value="view-calendar.php?<?php $array['year'] = $i; $array['month'] = $month; echo http_build_query($array); ?>" <?php echo $year == $i ? 'selected' : ''; ?>><?php echo $i; ?></option>
                            <?php } ?>
						</select>
						<ol class="breadcrumb flex" style="margin-left: 15px;">
							<li class="breadcrumb-item">Home</li>
							<li class="breadcrumb-item"><a href="view-accounts.php">Accounts</a></li>
							<li class="breadcrumb-item active">View Calendar</li>
						</ol>
					</div>
				</div>
			</div>


			<div class="row">
				<div class="col-8 offset-2">
                    <?php echo $html; ?>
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