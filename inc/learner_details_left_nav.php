<?php 
$classes = array_fill(0, 7, "new-learner-nav");
$classes[$activeTab] = "new-learner-nav-active";

echo "
<div class='col-12 col-md-3'>
    <a href='learner-contact-details.php' class='d-block " . $classes[0] . "'>Contact Details</a>
    <a href='learner-eligibility.php' class='d-block " . $classes[1] . "'>Eligibility</a>
    <a href='learner-referral-partner.php' class='d-block " . $classes[2] . "'>Referral Partner</a>
    <a href='learner-employer-specific.php' class='d-block " . $classes[3] . "'>Employer Specific</a>
    <a href='learner-learning-requirements.php' class='d-block " . $classes[4] . "'>Learning Requirements</a>
    <a href='learner-learning-support.php' class='d-block " . $classes[5] . "'>Additional Learning Support</a>
    <a href='learner-initial-assessment.php' class='d-block " . $classes[6] . "'>Initial Assessment</a>
</div>
";

?>