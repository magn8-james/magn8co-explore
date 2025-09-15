<?php
include 'load.php';
include 'load-assessment.php';
$cus = getCustomer();
if(!$cus){
	header('Location: assessment-contact-details.php?addlearner=1');
}
$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-information.php';");
$step = $page->step;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $scdb->query("UPDATE assessments SET status = $step WHERE ID = $_SESSION[assessmentID] AND status < $step", ARRAY_A);

    header("Location: " . $next);
}

get_header_top();
get_header_end('assessment'); ?>

<?php
	$crumbs = array("Home=index.php", "View Learners=latest-learners.php", "View Learner=view-learner.php", "Onboarding");
	echo get_breadcrumbs("Onboarding Form", $crumbs); 
?> 
	<div class="row mt-2" id="assessment">
		<div class="assessment-nav">
            <?php include 'templates/partial/process.php'; ?>
		</div>
		<div class="col-12 col-md-6">
			<form class="form-horizontal" method="post">
				<div class="card">
					<div class="card-body">
						<h2 class="card-title"><?php echo $page->title; ?></h2>
						<hr>
						<div class="form-group row mt-2">
							<h4 class="card-title section_title block w-full">Learner Support</h4>
							<p>We believe that no-one should be denied access to study. We therefore provide additional learning support (ALS) to those whose success may be affected by a learning difficulty or disability. Anyone can request a confidential interview with a VSS staff member. You can also ask for a confidential meeting with the Head of Quality, Compliance and Safeguarding. We usually aim to negotiate and agree support with you before you start your programme but learning support can be accessed at any time whilst learning with VSS.</p>

							<h4 class="card-title section_title block w-full mt-4">Access for people with disabilities</h4>
							<p>We aim to ensure that all our facilities are accessible to everyone. If you have difficulty accessing any part of the building, please let us know.</p>

							<h4 class="card-title section_title block w-full mt-4">Safeguarding</h4>
							<p>Keeping our learners safe is very important to us. We therefore ask all our staff and visitors to wear identification badges so that you know that only staff and visitors who have been authorised to engage with you during your training programme are present in your learning environment. Where there are concerns of extremism or radicalisation, learners and staff are encouraged to make use of our internal systems to whistle-blow or raise any issue in confidence</p>

							<h4 class="card-title section_title block w-full mt-4">General Data Protection Regulations (GDPR)</h4>
							<p>We do not give out information to parents and guardians when they phone us. At no time do we pass on personal information to other organisations for marketing or sales. For further information: www.vocationalsolutions.co.uk/employers/policies-procedures/ Collected data required for ESF matched funding draw down will be retained until at least 31/12/2030.</p>

							<h4 class="card-title section_title block w-full mt-4">The Learning Records Service</h4>
							<p>The information you supply is used by the Education and Skills Funding Agency, an executive agency of the Department for Education (DfE), to issue you with a Unique Learner Number (ULN) and to create your Personal Learning Record (PLR), as part of the functions of the DfE. The ULN is used to enable collection and sharing of data within the education sector. The PLR will be a lifelong record of your learning and qualifications, which will be accessible to you, organisations linked to your education and training and any other organisations you choose. For more information about how your information is processed, and to access your PLR, please refer to: https://www.gov.uk/government/publications/lrs-privacy-notices</p>

							<h4 class="card-title section_title block w-full mt-4">Health and Safety</h4>
							<p>Inside each classroom, you will find information about what to do in an emergency. If you hear the fire alarm, you must leave the building as soon as possible by the nearest exit. If you have an accident during the hours of training, you must get help from a first aider (your tutor will advise you of your first aider). You must ensure that details are given to your tutor so that this can be recorded with the VSS as soon as possible. All near misses/dangerous occurrences should also be reported to your tutor.</p>

							<h4 class="card-title section_title block w-full mt-4">Attendance</h4>
							<p>You will be expected to attend each learning session (including online) along with all planned work experience sessions. You will be required to complete a register of attendance each day that you are in training. If you are unwell or absent from the programme for any reason, you should inform your tutor by 9am on the morning of absence. Failure to observe these regulations may result in you being withdrawn from the programme.</p>
						</div>
					</div>
				</div>
				<button class="btn btn-md btn-auto bg-blue text-white block">Continue</button>
			</form>
		</div>
		<div class="assessment-detail">
			<h3>Information</h3>
			<p>Please read all the information on this page about our learner support, safeguarding and regulations.</p>
		</div>
	</div>
</div>

<?php get_footer(); ?>
