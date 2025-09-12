<?php
include '../load_api.php'; 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
session_start();
$sid = $_SESSION['sid'];
$st = $_SESSION['st'];

?>
<html lang="en">
<?php 
    get_eoi_header_top();
    get_header_end(); 
?>
<body class="eoi-body">
    <div id="eoi_nav">
        <div class="eoi-container-large">
            <div id="eoi-nav-wrapper">
                <div id="nav-logo" class="text-center text-md-left">
                    <a href="#eoi-hero">
                        <img src="../assets/images/netcom-logo.png" style="max-width:140px;" alt="homepage">
                    </a>
                </div>

                <div id="nav-nav">
                    &nbsp;
                </div>
            </div>
        </div>
    </div>
    <section id="eoi-hero" class="col-12 col-md-8 offset-md-2 row p-3 p-md-0">
		<div class="col-12 col-md-8 p-3 p-md-0">
			<p>Expression of Interest</p>
			<h1><strong>Thank you</strong> for your application</h1>
		</div>
		<div class="col-12 col-md-4">
			<img src="../assets/images/masthead-contact.png" style="width:100%;" alt="netcom eoi image">
		</div>
        
    </section>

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
<?php get_eoi_footer(); ?>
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