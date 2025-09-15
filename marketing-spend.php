<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$m = isset($_GET['m']) ? $_GET['m'] : 'mtd';
$c = isset($_GET['c']) ? $_GET['c'] : 'All';

if ($m == 'bespoke')
{
	if ((!empty($_POST['date_choice'])) && ($_POST['date_choice'] == 'date_choice')) {
		$from_date = isset($_POST['from_date']) ? $_POST['from_date'] : $fd;
		$to_date = isset($_POST['to_date']) ? $_POST['to_date'] : $td;
	}
	$from_date = isset($from_date) ? $from_date : $fd;
	$to_date = isset($to_date) ? $to_date : $td;

	$where_date = " WHERE (api.date >= '" . $from_date . "' AND api.date <= '" . $to_date . "')";
}
// else if ($m == 'today')
// {
// 	$from_date = date('Y-m-d');
// 	$to_date = date('Y-m-d');
// 	$where_date = " WHERE (date >= '" . $from_date . "' AND date <= '" . $to_date . "')";
// }
else if ($m == 'yesterday')
{
	$from_date = date('Y-m-d', strtotime("-1 day"));
	$to_date = date('Y-m-d', strtotime("-1 day"));
	$where_date = " WHERE (api.date >= '" . $from_date . "' AND api.date <= '" . $to_date . "')";
}
else if ($m == 'wtd')
{
	$day = date('D');
	if ($day == 'Mon') {
		$from_date = date('Y-m-d');
	} else {
		$from_date = date('Y-m-d', strtotime("last monday"));
	}
	$to_date = date('Y-m-d');
	$where_date = " WHERE (api.date >= '" . $from_date . "' AND api.date <= '" . $to_date . "')";
}
else if ($m == 'mtd')
{
	$from_date = date('Y-m-01');
	$to_date = date('Y-m-d');
	$where_date = " WHERE (api.date >= '" . $from_date . "')";
}
else if ($m == 'ytd')
{
	$from_date = date('Y-01-01');
	$to_date = date('Y-m-d');
	$where_date = " WHERE (api.date >= '" . $from_date . "')";
}

if ($c != 'All')
{
	$and_campaign = " AND api.campaignID = '" . $c . "'";
}
else
{
	$and_campaign = "";
}

// Calculations for total spend cards
$totalClicks = $scdb->get_var("SELECT SUM(api.clicks) FROM api_spend AS api " . $where_date . $and_campaign . ";");
$totalCost = $scdb->get_var("SELECT SUM(api.totalCPC) FROM api_spend AS api " . $where_date . $and_campaign . ";");

if ($totalCost > 0 && $totalClicks > 0)
{
	$avgCPC = $totalCost / $totalClicks;
}
else
{
	$avgCPC = 0;
}

// var_dump($totalClicks, $totalCost, $avgCPC, $where_date, $and_campaign);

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
			<p class="loader__label">Marketing Spend</p>
		</div>
	</div>

	<div id="main-wrapper">
		<?php
		get_topbar();
		get_leftbar();
		?>
		<div class="page-wrapper">
			<div class="container-fluid">
                <?php
					calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Marketing Spend");
					close_breadcrumbs();
                ?>

				<!--- PAGE CONTENT --->
				<div class="row" style="align-items:flex-end;">
					<div class="col-12 col-md-4">
						&nbsp;
					</div>
					<div class="col-12 col-md-4">
						<h3 class="mt-2">Choose Campaign</h3>
						<select onchange="location = this.options[this.selectedIndex].value;" class="form-control">
							<option value="marketing-spend.php?m=<?php echo $m; ?>&c=All" selected>All Campaigns</option>
							<?php
								$campaigns = $scdb->get_results("SELECT campaignID, campaignName FROM api_spend GROUP BY campaignID;");
								foreach($campaigns as $campaign)
								{
							?>
									<option value="marketing-spend.php?m=<?php echo $m; ?>&c=<?php echo $campaign->campaignID; ?>" <?php if ($c == $campaign->campaignID) { echo 'selected'; } ?>><?php echo $campaign->campaignName; ?></option>
							<?php
								}
							?>
						</select>
					</div>
					<div class="col-12 col-md-4">
						<h3 class="mt-2">Choose Month</h3>
						<select onchange="location = this.options[this.selectedIndex].value;" class="form-control">
							<optgroup label="Predefined Search Dates">
								<!-- <option value="marketing-spend.php?m=today&c=<?php echo $c; ?>" <?php if ($m == 'today') { ?>selected<?php } ?>>Today</option> -->
								<option value="marketing-spend.php?m=yesterday&c=<?php echo $c; ?>" <?php if ($m == 'yesterday') { ?>selected<?php } ?>>Yesterday</option>
								<option value="marketing-spend.php?m=wtd&c=<?php echo $c; ?>" <?php if ($m == 'wtd') { ?>selected<?php } ?>>Week to Date</option>
								<option value="marketing-spend.php?m=mtd&c=<?php echo $c; ?>" <?php if ($m == 'mtd') { ?>selected<?php } ?>>Month to Date</option>
								<option value="marketing-spend.php?m=ytd&c=<?php echo $c; ?>" <?php if ($m == 'ytd') { ?>selected<?php } ?>>Year to Date</option>
							</optgroup>
							<optgroup label="Date Picker">
								<option value="marketing-spend.php?m=bespoke&c=<?php echo $c; ?>" <?php if ($m == 'bespoke') { ?>selected<?php } ?>>Bespoke Dates</option>
							</optgroup>
						</select>
					</div>
				</div>
				<form method="post">
					<div id="bespoke_dates" <?php if ($m != 'bespoke') { ?>class="hidden" <?php } ?>>
						<div class="d-block d-md-flex mt-3">
							<div class="col-12 col-md-6" style="text-align:right;margin-bottom:20px">
								<h4>Choose your dates</h4>
							</div>
							<div class="col-12 col-md-2" style="text-align:right;margin-bottom:20px">
								<input type="date" class="form-control" name="from_date" value="<?php echo $from_date; ?>">
							</div>
							<div class="col-12 col-md-2" style="text-align:right;margin-bottom:20px">
								<input type="date" class="form-control" name="to_date" value="<?php echo $to_date; ?>">
							</div>
							<div class="col-12 col-md-2" style="text-align:right;margin-bottom:20px">
								<button type="submit" class="btn btn-block btn-info" name="date_choice" value="date_choice">Submit</button>
							</div>
						</div>
					</div>
				</form>

				<div class="mt-5 text-center">
					<h2><strong>Total Spends</strong></h2>
				</div>

				<div class="row mt-3">
					<div class="col col-lg">
						<div class="card">
							<div class="card-body">
								<h4 class="card-title section_title text-center">Total Clicks</h4>
								<h2 class="dashval text-center" style="margin:0;"><?php echo number_format($totalClicks, 0); ?></h2>
							</div>
						</div>
					</div>
					<div class="col col-lg">
						<div class="card">
							<div class="card-body">
								<h4 class="card-title section_title text-center">Total Cost</h4>
								<h2 class="dashval text-center" style="margin:0;">&pound;<?php echo number_format($totalCost, 2); ?></h2>
							</div>
						</div>
					</div>
					<div class="col col-lg">
						<div class="card">
							<div class="card-body">
								<h4 class="card-title section_title text-center">Average Cost Per Click</h4>
								<h2 class="dashval text-center" style="margin:0;">&pound;<?php echo number_format($avgCPC, 2); ?></h2>
							</div>
						</div>
					</div>
				</div>

				<div class="row mt-3">
					<div class="col-12 col-md-12">
						<div class="card">
							<div class="card-body">
								<h4 class="card-title text-center">Campaign Breakdown</h4>
								<div class="table-responsive m-t-40">
									<table id="marketingSpendTable" class="table display table-bordered table-striped">
										<thead>
											<tr>
												<th style="text-align:center;">Campaign ID</th>
												<th style="text-align:center;">Campaign Name</th>
												<th style="text-align:center;">Course</th>
												<th style="text-align:center;">Area</th>
												<th style="text-align:center;">Clicks</th>
												<th style="text-align:center;">Total Cost</th>
												<th style="text-align:center;">Average CPC</th>
												<th style="text-align:center;">Date</th>
											</tr>
										</thead>
										<tbody>
											<!-- Table content to be populated through DataTables -->
										</tbody>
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
		$(function() {
			const where_date = <?php echo json_encode(addslashes($where_date)); ?>;
			const and_campaign = <?php echo json_encode(addslashes($and_campaign)); ?>;

			$('#marketingSpendTable').DataTable({
				"serverSide": true,
				"processing": true,
                "ajax": {
                    "url": "marketing_spend_data.php",
                    "type": "POST",
					"data": function(d)
						{
							d.where_date = where_date;
							d.and_campaign = and_campaign;
							d.searchValue = $('#marketingSpendTable_filter input').val(); // Grab the search value dynamically
						}
                },
                "columns": [{
                        "data": "campaignID",
						"orderable": true,
						"searchable": true
                    },
                    {
                        "data": "campaignName",
						"orderable": true,
						"searchable": true
                    },
                    {
                        "data": "courseName",
						"orderable": true,
						"searchable": true
                    },
                    {
                        "data": "area",
						"orderable": true,
						"searchable": true
                    },
                    {
                        "data": "clicks",
						"orderable": true,
						"searchable": true
                    },
                    {
                        "data": "totalCost",
						"orderable": true,
						"searchable": true
                    },
                    {
                        "data": "averageCPC",
						"orderable": true,
						"searchable": true
                    },
                    {
                        "data": "date",
						"orderable": true,
						"searchable": true,
						"render": function(data, type, row) {
							if (type === 'display') {
								return data;
							}
							// Convert dd/mm/yyyy hh:mm to yyyy-mm-dd hh:mm for proper sorting
							if (type === 'sort' && data) {
								const [day, month, year] = data.split('/');
								return `${year}-${month}-${day}`;
							}
							return data;
						}
                    }
                ],
                "order": [
                    [7, 'desc']
                ],
				"displayLength": 50
			});
		});
	</script>
	<script src="assets/node_modules/Chart.js/chartjs.init.js"></script>
	<script src="assets/node_modules/Chart.js/Chart.min.js"></script>
</body>

</html>