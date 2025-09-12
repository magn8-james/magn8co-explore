<section id="footer" style="background-color: #951b1e; color: var(--textColour);">
	<div class="col-12 col-xl-10 offset-xl-1 d-md-flex">
		<div class="col-md-6 text-center text-md-left">
			<a href="#hero">
				<img src="../assets/images/<?php echo img_prefix(); ?>-logo-white.png" style="max-width:225px; height: 90px" alt="homepage">
			</a>
		</div>
		<div class="col-md-6 text-md-right text-center mt-5 mt-md-0">
			<label style="margin:0;">Socials.</label>
			<p class="mt-3"><a href="https://twitter.com/RedstoneTrain" target="_blank"><i class="fab fa-twitter fa-lg" style="color: var(--textColour);"></i></a>
				<a href="https://www.facebook.com/RedstoneTraining" target="_blank"><i class="fab fa-facebook fa-lg ml-3" style="color: var(--textColour);"></i></a>
				<a href="https://www.linkedin.com/company/redstone-training/" target="_blank"><i class="fab fa-linkedin fa-lg ml-3" style="color: var(--textColour);"></i></a>
			</p>
		</div>
	</div>
	<div class="container-lg text-center">
		<p>&copy; <?php echo date('Y'); ?> <?php echo company_name(); ?> | Online Application Form | Powered by Magn8</p>
	</div>



	<script>
		$(document).ready(function() {
			function adjustFooterLogo() {
				if ($(window).width() <= 575) {
					//hide the footer logo
					$('#footer a[href="#hero"] img').hide();

				} else {
					//show the footer logo
					$('#footer a[href="#hero"] img').show();


				}
			}

			// Run on page load
			adjustFooterLogo();

			// Run on window resize
			$(window).resize(function() {
				adjustFooterLogo();
			});
		});
	</script>

</section>