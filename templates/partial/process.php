<?php
global $step;
$canStepTo = max($_SESSION['assessment_status'], $step);
$assessmentPages = $scdb->get_results("SELECT * FROM onboardingPages;", ARRAY_A);
$employment = $scdb->get_row("SELECT * FROM onboarding_employment WHERE leadID = '" . $_SESSION['onboardingID'] . "';");

if(isset($_SESSION['is_admin'])) 
{
	$canStepTo = 23;
}
?>

<div class="process">
	<?php 
		for ($x = 0; $x <= count($assessmentPages); $x++)
		{
			$assessmentPage = $scdb->get_row("SELECT * FROM onboardingPages WHERE active = 1 AND step = " . $x . ";");
            if ($assessmentPage)
            {
                if (
                    ($assessmentPage->title != "Employed" && $assessmentPage->title != "Unemployed" && $assessmentPage->active == 1) ||
                    ($assessmentPage->title == "Employed" && $employment->employmentCode == 10) ||
                    ($assessmentPage->title == "Unemployed" && ($employment->employmentCode == 11 || $employment->employmentCode == 12))
                ) 
                {
		?>
				    <a href="<?php echo $assessmentPage->url; ?>" class="process-item <?php echo $step == $assessmentPage->step ? 'active' : ''; ?>"><?php echo $assessmentPage->title; ?></a>
		<?php
                }
			}
		}
	?>
</div>