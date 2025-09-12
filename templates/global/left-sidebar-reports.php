<?php

global $scdb;

$aul = $_SESSION['aul'];
$auid = $_SESSION['auid'];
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
                        <a class="waves-effect waves-dark" href="https://netcom.magn8.co.uk/index.php" aria-expanded="false">
                            <i class="icon-speedometer"></i>
                            <span class="hide-menu">Dashboard</span>
                        </a>
                        <!-- <ul aria-expanded="false" class="collapse sidebar-branding">
                            <li><a href="report-dashboard.php">CC Dashboard</a></li>
                            <li><a href="report-dashboard.php">Community Dashboard</a></li>
                            <li><a href="report-dashboard.php">DPA Dashboard</a></li>
                            <li><a href="report-dashboard.php">LOC Dashboard</a></li>
                            <li><a href="report-dashboard.php">Management Dashboard</a></li>
                        </ul> -->
                    </li>
                <?php }
                if (in_array("Reports", $displayAccess) && (in_array("all-status-report", $displayTabs) || in_array("all-stage.php", $displayTabs))) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                                class="fas fa-chart-bar"></i><span class="hide-menu">Reports</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding" id="reports">
                            <?php
                            if (in_array("report-dashboard", $displayTabs)) {
                            ?>
                                <li><a href="https://netcom.magn8.co.uk/report-dashboard.php">Report Dashboard</a></li>
                            <?php
                            }
                            ?>
                        </ul>
                    </li>
                <?php }
                if (in_array("Funders", $displayAccess) && in_array("funders", $displayTabs)) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                                class="fas fa-pound-sign"></i><span class="hide-menu">Funders</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php if (in_array("funders", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/funders.php">View Funders</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php }
                if (in_array("Commercial", $displayAccess) && (in_array("commercial-courses", $displayTabs) || in_array("commercial-aims", $displayTabs))) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                                class="fas fa-folder-open"></i><span class="hide-menu">Courses</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php if (in_array("commercial-courses", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/commercial-courses.php">System Courses</a></li>
                            <?php }
                            if (in_array("commercial-aims", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/commercial-aims.php">System Aims</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php }
                if (in_array("Courses", $displayAccess) && (in_array("our-courses", $displayTabs) || in_array("our-aims", $displayTabs) || in_array("all-aims", $displayTabs))) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                                class="fas fa-folder-open"></i><span class="hide-menu">ESFA Courses</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php if (in_array("our-courses", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/our-courses.php">ESFA Courses</a></li>
                            <?php }
                            if (in_array("our-aims", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/our-aims.php">ESFA Aims</a></li>
                            <?php }
                            if (in_array("all-aims", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/all-aims.php">Find a Learning Aim</a></li>
                            <?php }
                            if (in_array("schedules", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/schedules.php">Schedules</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php }
                if (in_array("Prison", $displayAccess) && (in_array("prison-courses", $displayTabs) || in_array("prison-aims", $displayTabs) || in_array("prison-learners", $displayTabs))) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                                class="fas fa-folder-open"></i><span class="hide-menu">HMP Courses</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php if (in_array("prison-courses", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/prison-courses.php">HMP Courses</a></li>
                            <?php }
                            if (in_array("prison-aims", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/prison-aims.php">HMP Aims</a></li>
                            <?php }
                            if (in_array("prison-learners", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/prison-learners.php">HMP Learners</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php }
                if (in_array("Employers", $displayAccess) && (in_array("employers", $displayTabs) || in_array("job-board", $displayTabs))) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                                class="fas fa-id-badge"></i><span class="hide-menu">Employers</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php if (in_array("employers", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/new-applicants.php">New Applicants</a></li>
                                <li><a href="https://netcom.magn8.co.uk/employers.php">View Employers</a></li>
                            <?php }
                            if (in_array("job-board", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/job-board.php">Job Board</a></li>
                                <li><a href="https://netcom.magn8.co.uk/ats-settings.php">ATS Settings</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php }
                if (in_array("Job_Centres", $displayAccess) && in_array("job-centres", $displayTabs)) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                                class="fas fa-diagnoses"></i><span class="hide-menu">Referrals</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php if (in_array("job-centres", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/job-centres.php">View Job Centres</a></li>
                            <?php }
                            if (in_array("referral-partners", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/referral-partners.php">View Referral Partners</a></li>
                            <?php }
                            if (in_array("prisons", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/prisons.php">View Prisons</a></li>
                            <?php }
                            if (in_array("other-contacts", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/other-contacts.php">Other Contacts</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php }
                if (in_array("Learners", $displayAccess) && (in_array("latest-learners", $displayTabs) || in_array("init-assessment", $displayTabs) || in_array("find-a-learner", $displayTabs) || in_array("upload-learner-csv", $displayTabs))) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                                class="fas fa-users"></i><span class="hide-menu">Learners</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php
                            if ($aul == 18 || $aul == 17) { ?>
                                <li><a href="https://netcom.magn8.co.uk/all-learners.php">All Learners</a></li>
                                <li><a href="https://netcom.magn8.co.uk/upload-learner-csv.php">Upload Learner CSV</a></li>
                                <?php } else {
                                if (true) { ?>
                                    <li><a href="https://netcom.magn8.co.uk/all-learners.php">All Learners</a></li>
                                <?php }
                                if (in_array("upload-learner-csv", $displayTabs)) { ?>
                                    <li><a href="https://netcom.magn8.co.uk/upload-learner-csv.php">Upload Learner CSV</a></li>
                            <?php }
                            } ?>
                        </ul>
                    </li>
                <?php }
                if (in_array("ILR", $displayAccess) && (in_array("prepare-for-ilr", $displayTabs) || in_array("learners-on-ilr", $displayTabs) || in_array("remove-from-ilr", $displayTabs) || in_array("removed-from-ilr", $displayTabs) || in_array("ilr-downloads", $displayTabs))) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                                class="fas fa-download"></i><span class="hide-menu">ILR</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php if (in_array("prepare-for-ilr", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/prepare-for-ilr.php">Prepare for ILR</a></li>
                            <?php }
                            if (in_array("learners-on-ilr", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/learners-on-ilr.php">Learners on ILR</a></li>
                            <?php }
                            if (in_array("remove-from-ilr", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/remove-from-ilr.php">Remove from ILR</a></li>
                            <?php }
                            if (in_array("removed-from-ilr", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/removed-from-ilr.php">Removed from ILR</a></li>
                            <?php }
                            if (in_array("ilr-downloads", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/ilr-downloads.php">ILR Downloads</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php }
                if (in_array("Bookings", $displayAccess) && (in_array("booking-calendar", $displayTabs))) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                                class="fas fa-calendar"></i><span class="hide-menu">Bookings</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php if (in_array("booking-calendar", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/booking-calendar.php">View Bookings</a></li>
                            <?php }
                            if (in_array("past-bookings", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/past-bookings.php">View Previous Bookings</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                <?php
                }
                if (in_array("Marketing", $displayAccess) && (in_array("view-sources", $displayTabs) || in_array("marketing-spend", $displayTabs) || in_array("marketing-performance", $displayTabs) || in_array("new-web-leads-report", $displayTabs))) {
                ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                                class="fas fa-chart-bar"></i><span class="hide-menu">Marketing</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <li><a href="https://netcom.magn8.co.uk/view-sources.php">Marketing Lead Sources</a></li>
                            <li><a href="https://netcom.magn8.co.uk/marketing-spend.php">Marketing Spend</a></li>
                            <li><a href="https://netcom.magn8.co.uk/marketing-performance.php">Marketing Performance</a></li>
                            <?php if ($auid == 1001 || $auid == 1355 || $auid == 1356 || $auid == 1466) {
                            ?>
                                <li><a href="https://netcom.magn8.co.uk/marketing-message-centre-dashboard.php">Marketing Dashboard</a></li>
                            <?php } ?>
                            <li><a href="https://netcom.magn8.co.uk/new-web-leads-report.php">Web Leads Report</a></li>
                        </ul>
                    </li>
                <?php
                }
                if (
                    in_array("Tools", $displayAccess) && (in_array("view-users", $displayTabs) || in_array("view-accounts", $displayTabs) || in_array("system-status", $displayTabs) || in_array("eoi-settings", $displayTabs) ||
                        in_array("message-centre", $displayTabs) || in_array("venues", $displayTabs) || in_array("system-settings", $displayTabs) || in_array("support", $displayTabs))
                ) { ?>
                    <li class="sidebar-item">
                        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i
                                class="icon-settings"></i><span class="hide-menu">Tools</span></a>
                        <ul aria-expanded="false" class="collapse sidebar-branding">
                            <?php if (in_array("view-users", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/view-users.php">Users</a></li>
                            <?php }
                            if (in_array("view-accounts", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/view-accounts.php">Portal Users</a></li>
                            <?php }
                            if (in_array("recruiting", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/recruiting.php">Campaign Manager</a></li>
                            <?php }
                            if (in_array("Marketing", $displayAccess) && ($auid == 1001 || $auid == 1355 || $auid == 1357 || $auid == 1392 || $auid == 1420 || $auid == 1392 || $auid == 1364 || $auid == 1393 )) { ?>
                                <li><a href="https://netcom.magn8.co.uk/sms-overview.php">SMS Manager</a></li>
                            <?php }
                            if (in_array("system-status", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/system-status.php">Learner Journey</a></li>
                            <?php }
                            if (in_array("system-status", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/learner-course-status.php">Course Journey</a></li>
                            <?php }
                            if (in_array("compliance-status", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/compliance-status.php">Compliance Journey</a></li>
                            <?php }
                            if (in_array("eoi-settings", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/eoi-settings.php">Expression of Interest</a></li>
                            <?php }
                            if (in_array("message-centre", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/message-centre.php">Message Centre</a></li>
                            <?php }
                            if (in_array("venues", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/venues.php">Venues</a></li>
                            <?php }
                            if (in_array("system-settings", $displayTabs)) { ?>
                                <!--<li><a href="ilr-elements.php">ILR Elements</a></li>-->
                                <li><a href="https://netcom.magn8.co.uk/system-settings.php">System Settings</a></li>
                            <?php }
                            if (in_array("support", $displayTabs)) { ?>
                                <li><a href="https://netcom.magn8.co.uk/support.php">Support</a></li>
                        <?php }
                        } ?>
                        </ul>
                    </li>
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