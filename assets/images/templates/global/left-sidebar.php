<?php $aul = $_SESSION['aul'];?>
<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div class="scroll-sidebar">
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav">
            <ul id="sidebarnav">
                <li class="nav-small-cap">--- MANAGEMENT TOOLS</li>
                <li>
                    <a class="waves-effect waves-dark" href="index.php" aria-expanded="false">
                        <i class="icon-speedometer"></i>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>
			 	<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="fas fa-chart-bar"></i><span class="hide-menu">Reports</span></a>
                    <ul aria-expanded="false" class="collapse">
						<li><a href="all-status-report.php">All Status Report</a></li>
						<li><a href="all-stage.php">All Stage Report</a></li>
                    </ul>
                </li> 
				<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="fas fa-pound-sign"></i><span class="hide-menu">Funders</span></a>
                    <ul aria-expanded="false" class="collapse">
						<li><a href="funders.php">View Funders</a></li>
                    </ul>
                </li> 
				<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="fas fa-folder-open"></i><span class="hide-menu">Courses</span></a>
                    <ul aria-expanded="false" class="collapse">
						<li><a href="our-courses.php">System Courses</a></li>						
						<li><a href="our-aims.php">System Aims</a></li>
						<li><a href="all-aims.php">Find a Learning Aim</a></li>
                    </ul>
                </li> 
				<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="fas fa-id-badge"></i><span class="hide-menu">Employers</span></a>
                    <ul aria-expanded="false" class="collapse">
						<li><a href="employers.php">View Employers</a></li>
						<li><a href="job-board.php">Job Board</a></li>
                    </ul>
                </li>
				<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="fas fa-users"></i><span class="hide-menu">Learners</span></a>
                    <ul aria-expanded="false" class="collapse">
						<li><a href="latest-learners.php">Latest Learners</a></li>
						<li><a href="init-assessment.php">Add Learner</a></li>
						<li><a href="find-a-learner.php">Find A Learner</a></li>
						<li><a href="upload-learner-csv.php">Upload Learner CSV</a></li>
                    </ul>
                </li> 
				<!--<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="fas fa-industry"></i><span class="hide-menu">Employers</span></a>
                    <ul aria-expanded="false" class="collapse">
						<li><a href="learners.php">View Employers</a></li>
                    </ul>
                </li> -->
				<?php if($aul == 1 || $aul == 2){ ?>
				<li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="icon-settings"></i><span class="hide-menu">Tools</span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="view-users.php">Users</a></li>
                        <li><a href="view-accounts.php">Tutors &amp; Enrolment Staff</a></li>
						<li><a href="system-status.php">Status Journey</a></li>
						<li><a href="eoi-settings.php">Expression of Interest</a></li>
						<li><a href="message-centre.php">Message Centre</a></li>
						<li><a href="venues.php">Venues</a></li>
						<!--<li><a href="ilr-elements.php">ILR Elements</a></li>-->
						<li><a href="system-settings.php">System Settings</a></li>
                    </ul>
                </li>
				<?php } ?>
            </ul>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>