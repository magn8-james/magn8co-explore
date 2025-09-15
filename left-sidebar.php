<?php

global $scdb;

$aul = $_SESSION['aul'];
$access = $scdb->get_row("SELECT access FROM user_levels WHERE ID = " . $aul . ";")->access;
$access = unserialize($access);
$displayAccess = [];
foreach ($access as $feature) {
    $feature->value == 1 ? array_push($displayAccess, $feature->name) : null;
}

$featuresData = $scdb->get_row("SELECT optionValue FROM admin_options WHERE optionName = 'featureTabs'")->optionValue;
$featuresData = unserialize($featuresData);
$displayTabs = [];

foreach ($featuresData as $feature) {
    if (count($feature->tabs) > 0) {
        foreach ($feature->tabs as $tab) {
            $tab->value == 1 ? array_push($displayTabs, $tab->name) : null;
        }
    }
}

?>
<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div class="scroll-sidebar">
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav">
            <ul id="sidebarnav">
                <li class="nav-small-cap">--- MANAGEMENT TOOLS</li>
                <?php if (in_array("Dashboard", $displayAccess) && in_array("dashboard", $displayTabs)) { ?>
                    <li class="sidebar-item">
                        <a class="waves-effect waves-dark" href="/index.php" aria-expanded="false">
                            <i class="icon-speedometer"></i>
                            <span class="hide-menu">Dashboard</span>
                        </a>
                    </li>
                <?php }
                if (in_array("Reports", $displayAccess) && (in_array("all-status-report", $displayTabs) || in_array("all-stage.php", $displayTabs))) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="fas fa-chart-bar"></i><span class="hide-menu">Reports</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php if (in_array("all-status-report", $displayTabs)) { ?>
                                <li><a href="/all-status-report.php">All Status Report</a></li>
                            <?php }
                            if (in_array("all-stage", $displayTabs)) { ?>
                                <li><a href="/all-stage.php">All Stage Report</a></li>
                            <?php }
                            if (in_array("final-progression-report", $displayTabs)) { ?>
                                <li><a href="/final-progression-report.php">Red Claim Report</a></li>
                            <?php }
                            if (in_array("absent-report", $displayTabs)) { ?>
                                <li><a href="/absent-report.php">Absent Report</a></li>
                            <?php }
                            if (in_array("duplicate-report", $displayTabs)) { ?>
                                <li><a href="/duplicate-report.php">Duplicate Report</a></li>
                            <?php } ?>
                            <li><a href="/all-source-report.php">All Source Report</a></li>
                        </ul>
                    </li>
                <?php }
                if (in_array("Funders", $displayAccess) && in_array("funders", $displayTabs)) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="fas fa-pound-sign"></i><span class="hide-menu">Funders</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php if (in_array("funders", $displayTabs)) { ?>
                                <li><a href="/funders.php">View Funders</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php }
                if (in_array("Commercial", $displayAccess) && (in_array("commercial-courses", $displayTabs) || in_array("commercial-aims", $displayTabs))) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="fas fa-folder-open"></i><span class="hide-menu">Courses</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php if (in_array("commercial-courses", $displayTabs)) { ?>
                                <li><a href="/commercial-courses.php">System Courses</a></li>
                            <?php }
                            if (in_array("commercial-aims", $displayTabs)) { ?>
                                <li><a href="/commercial-aims.php">System Aims</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php }
                if (in_array("Courses", $displayAccess) && (in_array("our-courses", $displayTabs) || in_array("our-aims", $displayTabs) || in_array("all-aims", $displayTabs))) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="fas fa-folder-open"></i><span class="hide-menu">ESFA Courses</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php if (in_array("our-courses", $displayTabs)) { ?>
                                <li><a href="/our-courses.php">ESFA Courses</a></li>
                            <?php }
                            if (in_array("our-aims", $displayTabs)) { ?>
                                <li><a href="/our-aims.php">ESFA Aims</a></li>
                            <?php }
                            if (in_array("all-aims", $displayTabs)) { ?>
                                <li><a href="/all-aims.php">Find a Learning Aim</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php }
                if (in_array("Prison", $displayAccess) && (in_array("prison-courses", $displayTabs) || in_array("prison-aims", $displayTabs) || in_array("prison-learners", $displayTabs))) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="fas fa-folder-open"></i><span class="hide-menu">HMP Courses</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php if (in_array("prison-courses", $displayTabs)) { ?>
                                <li><a href="/prison-courses.php">HMP Courses</a></li>
                            <?php }
                            if (in_array("prison-aims", $displayTabs)) { ?>
                                <li><a href="/prison-aims.php">HMP Aims</a></li>
                            <?php }
                            if (in_array("prison-learners", $displayTabs)) { ?>
                                <li><a href="/prison-learners.php">HMP Learners</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php }
                if (in_array("Employers", $displayAccess) && (in_array("employers", $displayTabs) || in_array("job-board", $displayTabs))) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="fas fa-id-badge"></i><span class="hide-menu">Employers</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php if (in_array("employers", $displayTabs)) { ?>
                                <li><a href="/employers.php">View Employers</a></li>
                            <?php }
                            if (in_array("job-board", $displayTabs)) { ?>
                                <li><a href="/job-board.php">Job Board</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php }
                if (in_array("Job_Centres", $displayAccess) && in_array("job-centres", $displayTabs)) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="fas fa-diagnoses"></i><span class="hide-menu">Referrals</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php if (in_array("job-centres", $displayTabs)) { ?>
                                <li><a href="/job-centres.php">View Job Centres</a></li>
                                <li><a href="/prisons.php">View Prisons</a></li>
                                <li><a href="/other-contacts.php">Other Contacts</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php }
                if (in_array("Learners", $displayAccess) && (in_array("latest-learners", $displayTabs) || in_array("init-assessment", $displayTabs) || in_array("find-a-learner", $displayTabs) || in_array("upload-learner-csv", $displayTabs))) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="fas fa-users"></i><span class="hide-menu">Learners</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php if (in_array("latest-learners", $displayTabs)) { ?>
                                <li><a href="/latest-learners.php">View Learners</a></li>
                            <?php }
                            if (true) { ?>
                                <li><a href="/all-learners.php">All Learners</a></li>
                            <?php }
                            if (in_array("upload-learner-csv", $displayTabs)) { ?>
                                <li><a href="/upload-learner-csv.php">Upload Learner CSV</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php }
                if (in_array("ILR", $displayAccess) && (in_array("prepare-for-ilr", $displayTabs) || in_array("learners-on-ilr", $displayTabs) || in_array("remove-from-ilr", $displayTabs) || in_array("removed-from-ilr", $displayTabs) || in_array("ilr-downloads", $displayTabs))) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="fas fa-download"></i><span class="hide-menu">ILR</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php if (in_array("prepare-for-ilr", $displayTabs)) { ?>
                                <li><a href="/prepare-for-ilr.php">Prepare for ILR</a></li>
                            <?php }
                            if (in_array("learners-on-ilr", $displayTabs)) { ?>
                                <li><a href="/learners-on-ilr.php">Learners on ILR</a></li>
                            <?php }
                            if (in_array("remove-from-ilr", $displayTabs)) { ?>
                                <li><a href="/remove-from-ilr.php">Remove from ILR</a></li>
                            <?php }
                            if (in_array("removed-from-ilr", $displayTabs)) { ?>
                                <li><a href="/removed-from-ilr.php">Removed from ILR</a></li>
                            <?php }
                            if (in_array("ilr-downloads", $displayTabs)) { ?>
                                <li><a href="/ilr-downloads.php">ILR Downloads</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php }
                if (in_array("Dashboard", $displayAccess) && (in_array("view-users", $displayTabs) || in_array("view-accounts", $displayTabs) || in_array("system-status", $displayTabs) || in_array("eoi-settings", $displayTabs) ||
                    in_array("message-centre", $displayTabs) || in_array("venues", $displayTabs) || in_array("system-settings", $displayTabs) || in_array("support", $displayTabs))) { ?>
                    <?php if ($aul == 1 || $aul == 2) { ?>
                        <li class="sidebar-item">
                            <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="icon-settings"></i><span class="hide-menu">Tools</span></a>
                            <ul aria-expanded="false" class="collapse sidebar-branding">
                                <?php if (in_array("view-users", $displayTabs)) { ?>
                                    <li><a href="/view-users.php">Users</a></li>
                                <?php }
                                if (in_array("view-accounts", $displayTabs)) { ?>
                                    <li><a href="/view-accounts.php">Portal Users</a></li>
                                <?php }
                                if (in_array("recruiting", $displayTabs)) { ?>
                                    <li><a href="/recruiting.php">Recruiting</a></li>
                                <?php }
                                if (in_array("system-status", $displayTabs)) { ?>
                                    <li><a href="/system-status.php">Learner Journey</a></li>
                                <?php }
                                if (in_array("compliance-status", $displayTabs)) { ?>
                                    <li><a href="/compliance-status.php">Compliance Journey</a></li>
                                <?php }
                                if (in_array("eoi-settings", $displayTabs)) { ?>
                                    <li><a href="/eoi-settings.php">Expression of Interest</a></li>
                                <?php }
                                if (in_array("message-centre", $displayTabs)) { ?>
                                    <li><a href="/message-centre.php">Message Centre</a></li>
                                <?php }
                                if (in_array("venues", $displayTabs)) { ?>
                                    <li><a href="/venues.php">Venues</a></li>
                                <?php }
                                if (in_array("system-settings", $displayTabs)) { ?>
                                    <!--<li><a href="/ilr-elements.php">ILR Elements</a></li>-->
                                    <li><a href="/system-settings.php">System Settings</a></li>
                                <?php }
                                if (in_array("support", $displayTabs)) { ?>
                                    <li><a href="/support.php">Support</a></li>
                            <?php }
                            } ?>

                            <li><a href="eoi-builder.php">EOI List</a></li>
                            </ul>
                        </li>
                    <?php } ?>
            </ul>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>

<div class="scroll-fix"></div>

<Script>
    window.addEventListener("scroll", function() {

        var scrollPosition = window.scrollY;

        if (scrollPosition >= 157) {
            $(".scroll-fix").css('height', '91px');
        } else {
            $(".scroll-fix").css('height', '0px')
        }

    });
</Script>