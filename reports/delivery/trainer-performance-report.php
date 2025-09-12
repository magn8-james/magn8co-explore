<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
include '../load.php';

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="https://netcom.magn8.co.uk/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="https://netcom.magn8.co.uk/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="https://netcom.magn8.co.uk/assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <!-- <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Trainer Performance Report</p>
        </div>
    </div> -->

    <div id="main-wrapper">
        <?php
            get_topbar();
            get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Trainer Performance Report");
                    close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive mt-40">
                                    <?php
                                        $totalCompletedLearners = 0;
                                        $totalWithdrawnAfterLearners = 0;
                                        $totalWithdrawnBeforeLearners = 0;
                                        $totalContinuingLearners = 0;
                                        $totalTotalLearners = 0;
                                        $totalFullAchievedLearnerCount = 0;
                                        $totalPartialAchievedLearnerCount = 0;
                                        $totalNotAchievedLearnerCount = 0;
                                        $totalCoursesCount = 0;
                                        $totalCohortsCount = 0;

                                        $tutors = $scdb->get_results("SELECT ID, CONCAT(firstName, ' ', lastName) AS `fullName` FROM accounts WHERE active = 1 AND ID NOT IN (24, 35, 36, 126) ORDER BY CONCAT(firstName, ' ', lastName) ASC;");
                                        foreach ($tutors as $tutor)
                                        {
                                            $cohortsTaught = $scdb->get_results("SELECT cohortID, aimID FROM cohort_aims WHERE tutorID = '" . $tutor->ID . "' GROUP BY cohortID;");
                                            $courseIDs = [];
                                            $cohortsTaughtIDs = [];
                                            
                                            $tutorCoursesCount = 0;
                                            $tutorCohortsCount = 0;
                                            $tutorCompletedLearnersCount = 0;
                                            $tutorWithdrawnAfterLearnersCount = 0;
                                            $tutorWithdrawnBeforeLearnersCount = 0;
                                            $tutorContinuingLearnersCount = 0;
                                            $tutorTotalLearnersCount = 0;
                                            $tutorFullAchievedLearnerCount = 0;
                                            $tutorPartialAchievedLearnerCount = 0;
                                            $tutorNotAchievedLearnerCount = 0;
                                            $tutorUnknownAchievedLearnerCount = 0;

                                            if ($cohortsTaught)
                                            {
                                                foreach ($cohortsTaught as $cohortTaught)
                                                {
                                                    $courseID = $scdb->get_var("SELECT courseID FROM course_cohorts WHERE ID = '" . $cohortTaught->cohortID . "' AND active = 1;");

                                                    if (!in_array($courseID, $courseIDs) && $courseID)
                                                    {
                                                        $courseIDs[] = $courseID;
                                                    }

                                                    $cohortsTaughtIDs[] = $cohortTaught->cohortID;
                                                }

                                                if (!empty($cohortsTaughtIDs))
                                                {
                                                    $courseCohortIDs = [];
                                                    $tutorCourses = [];
                                    ?>
                                                    <h4 class="mt-5"><strong><?php echo stripslashes($tutor->fullName); ?></strong></h4>
                                                    <table class="table display table-bordered table-striped" id="example" style="width: 100%; table-layout: fixed;">
                                                        <thead>
                                                            <tr>
                                                                <th style="width: 150px;">Course</th>
                                                                <th style="width: 50px;">Cohort</th>
                                                                <th style="width: 75px;">Continuing</th>
                                                                <th style="width: 75px;">Withdrawn After 14 Days</th>
                                                                <th style="width: 75px;">Withdrawn Before 14 Days</th>
                                                                <th style="width: 75px;">Completed</th>
                                                                <th style="width: 75px;">Full Achievement</th>
                                                                <th style="width: 75px;">Partial Achievement</th>
                                                                <th style="width: 75px;">No Achievement</th>
                                                                <th style="width: 75px;">Unknown Achievement</th>
                                                                <th style="width: 35px;">Total Learners</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                                foreach ($cohortsTaughtIDs as $cohortsTaughtID)
                                                                {
                                                                    $courseID = $scdb->get_var("SELECT courseID FROM course_cohorts WHERE ID = '" . $cohortsTaughtID . "' AND active = 1;");

                                                                    $completedLearners = [];
                                                                    $withdrawnAfterLearners = [];
                                                                    $withdrawnBeforeLearners = [];
                                                                    $continuingLearners = [];

                                                                    $continuingLearnersCount = 0;
                                                                    $completedLearnersCount = 0;
                                                                    $withdrawnAfterLearnersCount = 0;
                                                                    $withdrawnBeforeLearnersCount = 0;
                                                                    $totalLearnersCount = 0;
                                                                    $fullAchievedLearnerCount = 0;
                                                                    $partialAchievedLearnerCount = 0;
                                                                    $notAchievedLearnerCount = 0;
                                                                    $unknownAchievedLearnerCount = 0;

                                                                    $cohortAimsRecord = $scdb->get_row("SELECT cohortID, aimID FROM cohort_aims WHERE cohortID = '" . $cohortsTaughtID . "';");
                                                                    if ($cohortAimsRecord)
                                                                    {
                                                                        $courseName = $scdb->get_var("SELECT courseName FROM courses WHERE ID = '" . $courseID . "';");
                                                                        $cohortName = $scdb->get_var("SELECT cohortNumber FROM course_cohorts WHERE ID = '" . $cohortAimsRecord->cohortID . "' AND active = 1;");

                                                                        $cohortLearners = $scdb->get_results("SELECT learnerID, compStatus, outcome, startDate, dateWithdrawn, dateAcheived FROM cohort_aims_results WHERE cohortID = '" . $cohortAimsRecord->cohortID . "' AND aimID = '" . $cohortAimsRecord->aimID . "';");
                                                                        if ($cohortLearners)
                                                                        {
                                                                            if (!in_array($courseID, $tutorCourses))
                                                                            {
                                                                                $tutorCourses[] = $courseID;
                                                                                $totalCoursesCount += 1;
                                                                            }

                                                                            foreach ($cohortLearners as $cohortLearner)
                                                                            {
                                                                                if ($cohortLearner->compStatus == 1)
                                                                                {
                                                                                    if (!in_array($cohortLearner->learnerID, $completedLearners) && !in_array($cohortLearner->learnerID, $withdrawnAfterLearners) && !in_array($cohortLearner->learnerID, $withdrawnBeforeLearners) && !in_array($cohortLearner->learnerID, $continuingLearners))
                                                                                    {
                                                                                        $continuingLearners[] = $cohortLearner->learnerID;
                                                                                    }
                                                                                    else if (in_array($cohortLearner->learnerID, $completedLearners))
                                                                                    {
                                                                                        $result = array_filter($completedLearners, function($learnerID) use ($cohortLearner)
                                                                                            {
                                                                                                return $learnerID != $cohortLearner->learnerID;
                                                                                            }
                                                                                        );

                                                                                        $completedLearners = array_values($result);
                                                                                        
                                                                                        if (!in_array($cohortLearner->learnerID, $continuingLearners))
                                                                                        {
                                                                                            $continuingLearners[] = $cohortLearner->learnerID;
                                                                                        }
                                                                                    }
                                                                                    else if (in_array($cohortLearner->learnerID, $withdrawnAfterLearners))
                                                                                    {
                                                                                        continue;
                                                                                    }
                                                                                    else if (in_array($cohortLearner->learnerID, $withdrawnBeforeLearners))
                                                                                    {
                                                                                        continue;
                                                                                    }
                                                                                }
                                                                                else if ($cohortLearner->compStatus == 2)
                                                                                {
                                                                                    if (!in_array($cohortLearner->learnerID, $completedLearners) && !in_array($cohortLearner->learnerID, $withdrawnAfterLearners) && !in_array($cohortLearner->learnerID, $withdrawnBeforeLearners) && !in_array($cohortLearner->learnerID, $continuingLearners))
                                                                                    {
                                                                                        $completedLearners[] = $cohortLearner->learnerID;

                                                                                        if ($cohortLearner->outcome == 1)
                                                                                        {
                                                                                            $fullAchievedLearnerCount += 1;
                                                                                        }
                                                                                        else if ($cohortLearner->outcome == 2)
                                                                                        {
                                                                                            $partialAchievedLearnerCount += 1;
                                                                                        }
                                                                                        else if ($cohortLearner->outcome == 3)
                                                                                        {
                                                                                            $notAchievedLearnerCount += 1;
                                                                                        }
                                                                                        else if ($cohortLearner->outcome == 8)
                                                                                        {
                                                                                            $unknownAchievedLearnerCount += 1;
                                                                                        }
                                                                                    }
                                                                                    else if (in_array($cohortLearner->learnerID, $continuingLearners))
                                                                                    {
                                                                                        continue;
                                                                                    }
                                                                                    else if (in_array($cohortLearner->learnerID, $withdrawnAfterLearners))
                                                                                    {
                                                                                        continue;
                                                                                    }
                                                                                    else if (in_array($cohortLearner->learnerID, $withdrawnBeforeLearners))
                                                                                    {
                                                                                        continue;
                                                                                    }
                                                                                }
                                                                                else if ($cohortLearner->compStatus == 3 || $cohortLearner->compStatus == 6)
                                                                                {
                                                                                    if ($cohortLearner->compStatus == 3)
                                                                                    {
                                                                                        $withdrawDate = strtotime($cohortLearner->dateWithdrawn);
                                                                                    }
                                                                                    else if ($cohortLearner->compStatus == 6)
                                                                                    {
                                                                                        $withdrawDate = strtotime($cohortLearner->dateAcheived);
                                                                                    }

                                                                                    $diffInSecs = abs($cohortLearner->startDate - $withdrawDate);
                                                                                    $secsIn14Days = 14 * 24 * 60 * 60;

                                                                                    if ($diffInSecs > $secsIn14Days)
                                                                                    {
                                                                                        if (!in_array($cohortLearner->learnerID, $completedLearners) && !in_array($cohortLearner->learnerID, $withdrawnAfterLearners) && !in_array($cohortLearner->learnerID, $withdrawnBeforeLearners) && !in_array($cohortLearner->learnerID, $continuingLearners))
                                                                                        {
                                                                                            $withdrawnAfterLearners[] = $cohortLearner->learnerID;
                                                                                        }
                                                                                        else
                                                                                        {
                                                                                            if (in_array($cohortLearner->learnerID, $completedLearners))
                                                                                            {
                                                                                                $result = array_filter($completedLearners, function($learnerID) use ($cohortLearner)
                                                                                                    {
                                                                                                        return $learnerID != $cohortLearner->learnerID;
                                                                                                    }
                                                                                                );

                                                                                                $completedLearners = array_values($result);
                                                                                                
                                                                                                if (!in_array($cohortLearner->learnerID, $withdrawnAfterLearners))
                                                                                                {
                                                                                                    $withdrawnAfterLearners[] = $cohortLearner->learnerID;
                                                                                                }
                                                                                            }

                                                                                            if (in_array($cohortLearner->learnerID, $continuingLearners))
                                                                                            {
                                                                                                $result = array_filter($continuingLearners, function($learnerID) use ($cohortLearner)
                                                                                                    {
                                                                                                        return $learnerID != $cohortLearner->learnerID;
                                                                                                    }
                                                                                                );

                                                                                                $continuingLearners = array_values($result);
                                                                                                
                                                                                                if (!in_array($cohortLearner->learnerID, $withdrawnAfterLearners))
                                                                                                {
                                                                                                    $withdrawnAfterLearners[] = $cohortLearner->learnerID;
                                                                                                }
                                                                                            }

                                                                                            if (in_array($cohortLearner->learnerID, $withdrawnBeforeLearners))
                                                                                            {
                                                                                                continue;
                                                                                            }
                                                                                        }
                                                                                    }
                                                                                    else
                                                                                    {
                                                                                        if (!in_array($cohortLearner->learnerID, $completedLearners) && !in_array($cohortLearner->learnerID, $withdrawnAfterLearners) && !in_array($cohortLearner->learnerID, $withdrawnBeforeLearners) && !in_array($cohortLearner->learnerID, $continuingLearners))
                                                                                        {
                                                                                            $withdrawnBeforeLearners[] = $cohortLearner->learnerID;
                                                                                        }
                                                                                        else
                                                                                        {
                                                                                            if (in_array($cohortLearner->learnerID, $completedLearners))
                                                                                            {
                                                                                                $result = array_filter($completedLearners, function($learnerID) use ($cohortLearner)
                                                                                                    {
                                                                                                        return $learnerID != $cohortLearner->learnerID;
                                                                                                    }
                                                                                                );

                                                                                                $completedLearners = array_values($result);
                                                                                                
                                                                                                if (!in_array($cohortLearner->learnerID, $withdrawnBeforeLearners))
                                                                                                {
                                                                                                    $withdrawnBeforeLearners[] = $cohortLearner->learnerID;
                                                                                                }
                                                                                            }

                                                                                            if (in_array($cohortLearner->learnerID, $continuingLearners))
                                                                                            {
                                                                                                $result = array_filter($continuingLearners, function($learnerID) use ($cohortLearner)
                                                                                                    {
                                                                                                        return $learnerID != $cohortLearner->learnerID;
                                                                                                    }
                                                                                                );

                                                                                                $continuingLearners = array_values($result);
                                                                                                
                                                                                                if (!in_array($cohortLearner->learnerID, $withdrawnBeforeLearners))
                                                                                                {
                                                                                                    $withdrawnBeforeLearners[] = $cohortLearner->learnerID;
                                                                                                }
                                                                                            }

                                                                                            if (in_array($cohortLearner->learnerID, $withdrawnAfterLearners))
                                                                                            {
                                                                                                $result = array_filter($continuingLearners, function($learnerID) use ($cohortLearner)
                                                                                                    {
                                                                                                        return $learnerID != $cohortLearner->learnerID;
                                                                                                    }
                                                                                                );

                                                                                                $continuingLearners = array_values($result);
                                                                                                
                                                                                                if (!in_array($cohortLearner->learnerID, $withdrawnBeforeLearners))
                                                                                                {
                                                                                                    $withdrawnBeforeLearners[] = $cohortLearner->learnerID;
                                                                                                }
                                                                                            }
                                                                                        }
                                                                                    }
                                                                                }
                                                                            }

                                                                            $completedLearnersCount = count($completedLearners);
                                                                            $withdrawnAfterLearnersCount = count($withdrawnAfterLearners);
                                                                            $withdrawnBeforeLearnersCount = count($withdrawnBeforeLearners);
                                                                            $continuingLearnersCount = count($continuingLearners);
                                                                            $totalLearnersCount = $completedLearnersCount + $withdrawnAfterLearnersCount + $withdrawnBeforeLearnersCount + $continuingLearnersCount;

                                                                            $completedLearnersPercentage = $completedLearnersCount > 0 ? ($completedLearnersCount / $totalLearnersCount) * 100 : 0;
                                                                            $withdrawnAfterLearnersPercentage = $withdrawnAfterLearnersCount > 0 ? ($withdrawnAfterLearnersCount / $totalLearnersCount) * 100 : 0;
                                                                            $withdrawnBeforeLearnersPercentage = $withdrawnBeforeLearnersCount > 0 ? ($withdrawnBeforeLearnersCount / $totalLearnersCount) * 100 : 0;
                                                                            $continuingLearnersPercentage = $continuingLearnersCount > 0 ? ($continuingLearnersCount / $totalLearnersCount) * 100 : 0;
                                                                            $fullAchievedLearnerPercentage = $fullAchievedLearnerCount > 0 ? ($fullAchievedLearnerCount / $completedLearnersCount) * 100 : 0;
                                                                            $partialAchievedLearnerPercentage = $partialAchievedLearnerCount > 0 ? ($partialAchievedLearnerCount / $completedLearnersCount) * 100 : 0;
                                                                            $notAchievedLearnerPercentage = $notAchievedLearnerCount > 0 ? ($notAchievedLearnerCount / $completedLearnersCount) * 100 : 0;
                                                                            $unknownAchievedLearnerPercentage = $unknownAchievedLearnerCount > 0 ? ($unknownAchievedLearnerCount / $completedLearnersCount) * 100 : 0;

                                                                            $tutorCohortsCount += 1;
                                                                            $tutorCompletedLearnersCount += $completedLearnersCount;
                                                                            $tutorWithdrawnAfterLearnersCount += $withdrawnAfterLearnersCount;
                                                                            $tutorWithdrawnBeforeLearnersCount += $withdrawnBeforeLearnersCount;
                                                                            $tutorContinuingLearnersCount += $continuingLearnersCount;
                                                                            $tutorFullAchievedLearnerCount += $fullAchievedLearnerCount;
                                                                            $tutorPartialAchievedLearnerCount += $partialAchievedLearnerCount;
                                                                            $tutorNotAchievedLearnerCount += $notAchievedLearnerCount;
                                                                            $tutorUnknownAchievedLearnerCount += $unknownAchievedLearnerCount;

                                                                            $tutorTotalLearnersCount += $totalLearnersCount;

                                                                            $totalCohortsCount += 1;
                                                                            $totalCompletedLearners += $completedLearnersCount;
                                                                            $totalWithdrawnAfterLearners += $withdrawnAfterLearnersCount;
                                                                            $totalWithdrawnBeforeLearners += $withdrawnBeforeLearnersCount;
                                                                            $totalContinuingLearners += $continuingLearnersCount;
                                                                            $totalFullAchievedLearnerCount += $fullAchievedLearnerCount;
                                                                            $totalPartialAchievedLearnerCount += $partialAchievedLearnerCount;
                                                                            $totalNotAchievedLearnerCount += $notAchievedLearnerCount;
                                                                            $totalUnknownAchievedLearnerCount += $unknownAchievedLearnerCount;
                                                                            
                                                                            $totalTotalLearners += $totalLearnersCount;
                                                                        }
                                                                        
                                                                        if ($totalLearnersCount > 0)
                                                                        {
                                                            ?>
                                                                            <tr>
                                                                                <td title="Course Name"><a href="https://netcom.magn8.co.uk/view-course.php?tcid=<?php echo $courseID; ?>" title="View Course" target="_blank"><?php echo stripslashes($courseName); ?></a></td>
                                                                                <td title="Cohort Name"><a href="https://netcom.magn8.co.uk/view-cohort.php?cid=<?php echo $cohortAimsRecord->cohortID; ?>" title="View Cohort" target="_blank"><?php echo stripslashes($cohortName); ?></a></td>
                                                                                <td title="Number of Learners in this Cohort who are Continuing Learning"><?php echo $continuingLearnersCount . ' Learners (<strong>' . round($continuingLearnersPercentage, 2) . '%</strong>)'; ?></td>
                                                                                <td title="Number of Learners in this Cohort who Withdrew Learning After 14 Days of their Start Date"><?php echo $withdrawnAfterLearnersCount . ' Learners (<strong>' . round($withdrawnAfterLearnersPercentage, 2) . '%</strong>)'; ?></td>
                                                                                <td title="Number of Learners in this Cohort who Withdrew Learning Before 14 Days of their Start Date"><?php echo $withdrawnBeforeLearnersCount . ' Learners (<strong>' . round($withdrawnBeforeLearnersPercentage, 2) . '%</strong>)'; ?></td>
                                                                                <td title="Number of Learners in this Cohort who Completed Learning"><?php echo $completedLearnersCount . ' Learners (<strong>' . round($completedLearnersPercentage, 2) . '%</strong>)'; ?></td>
                                                                                <td title="Number of Learners in this Cohort who Completed Learning with Full Achievement"><?php echo $fullAchievedLearnerCount . ' Learners (<strong>' . round($fullAchievedLearnerPercentage, 2) . '%</strong>)'; ?></td>
                                                                                <td title="Number of Learners in this Cohort who Completed Learning with Partial Achievement"><?php echo $partialAchievedLearnerCount . ' Learners (<strong>' . round($partialAchievedLearnerPercentage, 2) . '%</strong>)'; ?></td>
                                                                                <td title="Number of Learners in this Cohort who Completed Learning with No Achievement"><?php echo $notAchievedLearnerCount . ' Learners (<strong>' . round($notAchievedLearnerPercentage, 2) . '%</strong>)'; ?></td>
                                                                                <td title="Number of Learners in this Cohort who Completed Learning with Unknown Achievement"><?php echo $unknownAchievedLearnerCount . ' Learners (<strong>' . round($unknownAchievedLearnerPercentage, 2) . '%</strong>)'; ?></td>
                                                                                <td title="Total Number of Learners in this Cohort"><?php echo '<strong>' . $totalLearnersCount . '</strong>'; ?></td>
                                                                            </tr>
                                                            <?php
                                                                        }
                                                                    }
                                                                }

                                                                $tutorCourseCount = count($tutorCourses) > 1 ? '<strong>' . count($tutorCourses) . '</strong> Courses' : '<strong>' . count($tutorCourses) . '</strong> Course';
                                                                $tutorCohortCount = $tutorCohortsCount > 1 ? '<strong>' . $tutorCohortsCount . '</strong> Cohorts' : '<strong>' . $tutorCohortsCount . '</strong> Cohort';
                                                                $tutorContinuingLearnersPercentage = $tutorContinuingLearnersCount > 0 ? round(($tutorContinuingLearnersCount / $tutorTotalLearnersCount), 2) * 100 : 0;
                                                                $tutorCompletedLearnersPercentage = $tutorCompletedLearnersCount > 0 ? round(($tutorCompletedLearnersCount / $tutorTotalLearnersCount), 2) * 100 : 0;
                                                                $tutorWithdrawnAfterLearnersPercentage = $tutorWithdrawnAfterLearnersCount > 0 ? round(($tutorWithdrawnAfterLearnersCount / $tutorTotalLearnersCount), 2) * 100 : 0;
                                                                $tutorWithdrawnBeforeLearnersPercentage = $tutorWithdrawnBeforeLearnersCount > 0 ? round(($tutorWithdrawnBeforeLearnersCount / $tutorTotalLearnersCount) * 100, 2) : 0;
                                                                $tutorFullAchievedLearnerPercentage = $tutorFullAchievedLearnerCount > 0 ? round(($tutorFullAchievedLearnerCount / $tutorCompletedLearnersCount), 2) * 100 : 0;
                                                                $tutorPartialAchievedLearnerPercentage = $tutorPartialAchievedLearnerCount > 0 ? round(($tutorPartialAchievedLearnerCount / $tutorCompletedLearnersCount), 2) * 100 : 0;
                                                                $tutorNotAchievedLearnerPercentage = $tutorNotAchievedLearnerCount > 0 ? round(($tutorNotAchievedLearnerCount / $tutorCompletedLearnersCount), 2) * 100 : 0;
                                                                $tutorUnknownAchievedLearnerPercentage = $tutorUnknownAchievedLearnerCount > 0 ? round(($tutorUnknownAchievedLearnerCount / $tutorCompletedLearnersCount), 2) * 100 : 0;
                                                            ?>
                                                                <tr style="background-color: #d9ffcf; border-top: 3px solid #00e825;">
                                                                    <td title="Number of Courses Delivered by this Tutor"><strong>Totals:</strong> &nbsp; <?php echo $tutorCourseCount; ?></td>
                                                                    <td title="Number of Cohorts Delivered by this Tutor"><?php echo $tutorCohortCount; ?></td>
                                                                    <td title="Total Number of Learners Across All Cohorts Delivered by this Tutor who are Continuing Learning"><?php echo '<strong>' . $tutorContinuingLearnersCount . '</strong> Learners (<strong>' . $tutorContinuingLearnersPercentage . '%</strong>)'; ?></td>
                                                                    <td title="Total Number of Learners Across All Cohorts Delivered by this Tutor who Withdrew Learning After 14 Days of their Start Date"><?php echo '<strong>' . $tutorWithdrawnAfterLearnersCount . '</strong> Learners (<strong>' . $tutorWithdrawnAfterLearnersPercentage . '%</strong>)'; ?></td>
                                                                    <td title="Total Number of Learners Across All Cohorts Delivered by this Tutor who Withdrew Learning Before 14 Days of their Start Date"><?php echo '<strong>' . $tutorWithdrawnBeforeLearnersCount . '</strong> Learners (<strong>' . $tutorWithdrawnBeforeLearnersPercentage . '%</strong>)'; ?></td>
                                                                    <td title="Total Number of Learners Across All Cohorts Delivered by this Tutor who Completed Learning"><?php echo '<strong>' . $tutorCompletedLearnersCount . '</strong> Learners (<strong>' . $tutorCompletedLearnersPercentage . '%</strong>)'; ?></td>
                                                                    <td title="Total Number of Learners Across All Cohorts Delivered by this Tutor who Completed Learning with Full Achievement"><?php echo '<strong>' . $tutorFullAchievedLearnerCount . '</strong> Learners (<strong>' . $tutorFullAchievedLearnerPercentage . '%</strong>)'; ?></td>
                                                                    <td title="Total Number of Learners Across All Cohorts Delivered by this Tutor who Completed Learning with Partial Achievement"><?php echo '<strong>' . $tutorPartialAchievedLearnerCount . '</strong> Learners (<strong>' . $tutorPartialAchievedLearnerPercentage . '%</strong>)'; ?></td>
                                                                    <td title="Total Number of Learners Across All Cohorts Delivered by this Tutor who Completed Learning with No Achievement"><?php echo '<strong>' . $tutorNotAchievedLearnerCount . '</strong> Learners (<strong>' . $tutorNotAchievedLearnerPercentage . '%</strong>)'; ?></td>
                                                                    <td title="Total Number of Learners Across All Cohorts Delivered by this Tutor who Completed Learning with Unknown Achievement"><?php echo '<strong>' . $tutorUnknownAchievedLearnerCount . '</strong> Learners (<strong>' . $tutorUnknownAchievedLearnerPercentage . '%</strong>)'; ?></td>
                                                                    <td title="Total Number of Learners Across All Cohorts Delivered by this Tutor"><?php echo '<strong>' . $tutorTotalLearnersCount . '</strong>'; ?></td>
                                                                </tr>
                                                        </tbody>
                                                    </table>
                                    <?php
                                                }
                                            }
                                        }

                                        $totalCourses = $totalCoursesCount > 1 ? '<strong>' . $totalCoursesCount . '</strong> Courses' : '<strong>' . $totalCoursesCount . '</strong> Course';
                                        $totalCohorts = $totalCohortsCount > 1 ? '<strong>' . $totalCohortsCount . '</strong> Cohorts' : '<strong>' . $totalCohortsCount . '</strong> Cohort';
                                        $totalContinuingLearnersPercentage = $totalContinuingLearners > 0 ? round(($totalContinuingLearners / $totalTotalLearners), 2) * 100 : 0;
                                        $totalCompletedLearnersPercentage = $totalCompletedLearners > 0 ? round(($totalCompletedLearners / $totalTotalLearners), 2) * 100 : 0;
                                        $totalWithdrawnAfterLearnersPercentage = $totalWithdrawnAfterLearners > 0 ? round(($totalWithdrawnAfterLearners / $totalTotalLearners), 2) * 100 : 0;
                                        $totalWithdrawnBeforeLearnersPercentage = $totalWithdrawnBeforeLearners > 0 ? round(($totalWithdrawnBeforeLearners / $totalTotalLearners), 2) * 100 : 0;
                                        $totalFullAchievedLearnerPercentage = $totalFullAchievedLearnerCount > 0 ? round(($totalFullAchievedLearnerCount / $totalCompletedLearners), 2) * 100 : 0;
                                        $totalPartialAchievedLearnerPercentage = $totalPartialAchievedLearnerCount > 0 ? round(($totalPartialAchievedLearnerCount / $totalCompletedLearners), 2) * 100 : 0;
                                        $totalNotAchievedLearnerPercentage = $totalNotAchievedLearnerCount > 0 ? round(($totalNotAchievedLearnerCount / $totalCompletedLearners), 2) * 100 : 0;
                                        $totalUnknownAchievedLearnerPercentage = $totalUnknownAchievedLearnerCount > 0 ? round(($totalUnknownAchievedLearnerCount / $totalCompletedLearners), 2) * 100 : 0;
                                    ?>
                                    
                                    <h4 class="mt-5"><strong>Full Summary</strong></h4>
                                    <table class="table display table-bordered table-striped" id="example" style="min-width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>Total Courses</th>
                                                <th>Total Cohorts</th>
                                                <th>Total Continuing Learners</th>
                                                <th>Total Withdrawn After 14 Days</th>
                                                <th>Total Withdrawn Before 14 Days</th>
                                                <th>Total Completed Learners</th>
                                                <th>Total Full Achievement Learners</th>
                                                <th>Total Partial Achievement Learners</th>
                                                <th>Total No Achievement Learners</th>
                                                <th>Total Unknown Achievement Learners</th>
                                                <th>Total Learners</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr style="background-color: #d9ffcf;">
                                                <td title="Total Number of Courses Delivered"><?php echo $totalCourses; ?></td>
                                                <td title="Total Number of Cohorts Delivered"><?php echo $totalCohorts; ?></td>
                                                <td title="Total Number of Learners Across All Cohorts Delivered who are Continuing Learning"><?php echo '<strong>' . $totalContinuingLearners . '</strong> Learners (<strong>' . $totalContinuingLearnersPercentage . '%</strong>)'; ?></td>
                                                <td title="Total Number of Learners Across All Cohorts Delivered who Withdrew Learning After 14 Days of their Start Date"><?php echo '<strong>' . $totalWithdrawnAfterLearners. '</strong> Learners (<strong>' . $totalWithdrawnAfterLearnersPercentage . '%</strong>)'; ?></td>
                                                <td title="Total Number of Learners Across All Cohorts Delivered who Withdrew Learning Before 14 Days of their Start Date"><?php echo '<strong>' . $totalWithdrawnBeforeLearners. '</strong> Learners (<strong>' . $totalWithdrawnBeforeLearnersPercentage . '%</strong>)'; ?></td>
                                                <td title="Total Number of Learners Across All Cohorts Delivered who Completed Learning"><?php echo '<strong>' . $totalCompletedLearners. '</strong> Learners (<strong>' . $totalCompletedLearnersPercentage . '%</strong>)'; ?></td>
                                                <td title="Total Number of Learners Across All Cohorts Delivered who Completed Learning with Full Achievement"><?php echo '<strong>' . $totalFullAchievedLearnerCount. '</strong> Learners (<strong>' . $totalFullAchievedLearnerPercentage . '%</strong>)'; ?></td>
                                                <td title="Total Number of Learners Across All Cohorts Delivered who Completed Learning with Partial Achievement"><?php echo '<strong>' . $totalPartialAchievedLearnerCount. '</strong> Learners (<strong>' . $totalPartialAchievedLearnerPercentage . '%</strong>)'; ?></td>
                                                <td title="Total Number of Learners Across All Cohorts Delivered who Completed Learning with No Achievement"><?php echo '<strong>' . $totalNotAchievedLearnerCount. '</strong> Learners (<strong>' . $totalNotAchievedLearnerPercentage . '%</strong>)'; ?></td>
                                                <td title="Total Number of Learners Across All Cohorts Delivered who Completed Learning with Unknown Achievement"><?php echo '<strong>' . $totalUnknownAchievedLearnerCount. '</strong> Learners (<strong>' . $totalUnknownAchievedLearnerPercentage . '%</strong>)'; ?></td>
                                                <td title="Total Number of Learners Across All Cohorts Delivered"><?php echo '<strong>' . $totalTotalLearners . '</strong>'; ?></td>
                                            </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="footer">
            <?php include("../../inc/footer-text.php"); ?>
        </footer>
    </div>

    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="https://netcom.magn8.co.uk/assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <script src="https://netcom.magn8.co.uk/assets/node_modules/popper/popper.min.js"></script>
    <script src="https://netcom.magn8.co.uk/assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="https://netcom.magn8.co.uk/dist/js/perfect-scrollbar.jquery.min.js"></script>
    <!--Wave Effects -->
    <script src="https://netcom.magn8.co.uk/dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="https://netcom.magn8.co.uk/dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="https://netcom.magn8.co.uk/dist/js/custom.min.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <script src="https://netcom.magn8.co.uk/assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="https://netcom.magn8.co.uk/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
</body>
</html>