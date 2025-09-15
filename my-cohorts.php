<?php
include 'load.php'; 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
?>
<!DOCTYPE html><head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/magn8-favicon.png">
    <title>Netcom | Expression of Interest | powered by magn8</title>
	<link href="dist/css/style.min.css" rel="stylesheet">
	<script src="../assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<link href="../dist/css/pages/dashboard1.css" rel="stylesheet">
</head>
<body>
<?php get_topbar();?>
<section id="eoi-hero">
	<h1 class="text-center">DASHBOARD</h1>
	<h3>Welcome, <?php echo $admin_user;?></h3>
</section>	

<section id="portal_dashboard">
	<div class="container-fluid">
		<div class="row page-titles">
            <!--- BREADCUMBS --->
            <div class="col-md-5 align-self-center">
                &nbsp;
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="our-courses.php">All Courses</a></li>
                        <li class="breadcrumb-item active">View Course</li>
                    </ol>
                </div>					
            </div>
        </div>
		
		<div class="row mt-5">
			<div class="col-12 col-md-4">
				<div class="card">
					<div class="card-body text-center">
						<h4 class="card-title section_title">My Cohorts</h4> 
						<img src="assets/images/cohorts.jpg" style="width:100%;" alt="Cohorts">
						<p>View learners and edit my cohorts, teams links etc.</p>
						<a href="my-cohorts.php">
							<button type="button" class="btn btn-info btn-lg">View Cohorts</button>
						</a>
					</div>
				</div>
			</div>
			
			<div class="col-12 col-md-4">
				<div class="card">
					<div class="card-body text-center">
						<h4 class="card-title section_title">Registers</h4> 
						<img src="assets/images/register.jpg" style="width:100%;" alt="Registers">
						<p>Take and view learner registers.</p>
						<a href="my-registers.php">
							<button type="button" class="btn btn-info btn-lg">View Registers</button>
						</a>
					</div>
				</div>
			</div>
			
			<div class="col-12 col-md-4">
				<div class="card">
					<div class="card-body text-center">
						<h4 class="card-title section_title">Progression</h4> 
						<img src="assets/images/progression.jpg" style="width:100%;" alt="Progression">
						<p>Update and view learner progression</p>
						<a href="">
							<button type="button" class="btn btn-info btn-lg">View Progressions</button>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php get_footer();?>