<?php
include '../load_api.php'; 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
session_start();
$sid = $_SESSION['sid'];
$st = $_SESSION['st'];

?>
<!DOCTYPE html><head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/magn8-favicon.png">
    <title>Orangebox Training Solutions | Expression of Interest | powered by magn8</title>
	<link href="../dist/css/style.min.css" rel="stylesheet">
	<script src="../assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<link href="../dist/css/pages/dashboard1.css" rel="stylesheet">
</head>
<body>
<div id="eoi_nav">
    <div class="eoi-container-large">
        <div id="eoi-nav-wrapper">
			<div id="nav-logo" class="text-center text-md-left">
				<a href="index.php">
					<img src="../assets/images/system-logo.jpg" style="max-width:140px;" alt="homepage">
				</a>
			</div>
            
            <div id="nav-nav">   
                &nbsp;
            </div>
        </div>
    </div>
</div>
<section id="eoi-hero"><h1 class="text-center"><strong>Sorry, we cannot help.</strong></h1></section>	

<?php $q = $scdb->get_results("SELECT * FROM eoi_questions ORDER BY ID ASC", ARRAY_A)[0];?>
<section id="contact_form">
	<div class="col-12 col-md-8 offset-md-2 col-xl-6 offset-xl-3 d-block pt-md-5 text-center pb-5">
		<h2>Sorry, we cannot help you at this time</h2>
		<p>Unfortunately, you do not meet the age requirements needed to acheive the funding necessary to participate on one of our courses.</p>
		<p>Please try again when you are 19 or older.</p>
        <div class="mt-4">
           &nbsp;
        </div>	
	</div>
</section>
<section id="footer">
	<div class="col-12 col-xl-10 offset-xl-1 d-md-flex">
		<div class="col-md-6 text-center text-md-left">
			<a href="#hero">
				<img src="../assets/images/system-logo.jpg" style="max-width:140px;" alt="homepage">
			</a>
		</div>
		<div class="col-md-6 text-md-right text-center mt-5 mt-md-0">
			<label style="margin:0;">Socials.</label>
			<p class="mt-3"><a href="" target="_blank"><i class="fab fa-twitter fa-lg"></i></a><a href="" target="_blank"><i class="fab fa-facebook fa-lg ml-3"></i></a><a href="" target="_blank"><i class="fab fa-linkedin fa-lg ml-3"></i></a></p>
		</div>
	</div>
	<div class="col-12 mt-4 text-center mb-2">
		&copy; <?php echo date('Y');?> Orangebox Training Solutions | Expression of Interest | powered by magn8
	</div>
</section>	
<script>AOS.init();</script>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>

<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/cookieconsent@3/build/cookieconsent.min.css" />
<script src="https://cdn.jsdelivr.net/npm/cookieconsent@3/build/cookieconsent.min.js" data-cfasync="false"></script>
<script>
    window.addEventListener("load", function(){
        window.cookieconsent.initialise({
            "palette": {
                "popup": {
                    "background": "#f5f5f5"
                },
                "button": {
                    "background": "#302e47",
                    "text": "#ffffff"
                }
            },
            "theme": "classic",
            "content": {
                "dismiss": "Accept",
                "link": "Privacy Policy",
                "href": "privacy-policy"
            }
        })});
</script>

<script>$("[data-toggle=tooltip").tooltip();</script>
</html>