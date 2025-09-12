<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);
include '../../load.php';

$totalCompletedLearners = 0;
$totalWithdrawnAfterLearners = 0;
$totalWithdrawnBeforeLearners = 0;
$totalContinuingLearners = 0;
$totalTotalLearners = 0;

$tutors = $scdb->get_results("SELECT ID, CONCAT(firstName, ' ', lastName) AS `fullName` FROM accounts ORDER BY CONCAT(firstName, ' ', lastName) ASC;");
foreach ($tutors as $tutor)
{
    echo "<br><br><br><br><br>" . $tutor->fullName . ' | ' . $tutor->ID;
    $cohortsTaught = $scdb->get_results("SELECT cohortID FROM cohort_aims WHERE tutorID = '" . $tutor->ID . "' GROUP BY cohortID;");
    $courseIDs = [];

    if ($cohortsTaught)
    {
        foreach ($cohortsTaught as $cohortTaught)
        {
            $courseID = $scdb->get_var("SELECT courseID FROM course_cohorts WHERE ID = '" . $cohortTaught->cohortID . "';");

            if (!in_array($courseID, $courseIDs))
            {
                $courseIDs[] = $courseID;
            }
        }

        if (!empty($courseIDs))
        {
            foreach ($courseIDs as $courseID)
            {
                $courseName = $scdb->get_var("SELECT courseName FROM courses WHERE ID = '" . $courseID . "';");

                echo "<br><br><br>" . $courseName;
                
                $courseCohorts = $scdb->get_results("SELECT ID, cohortNumber FROM course_cohorts WHERE courseID = '" . $courseID . "';");

                if ($courseCohorts)
                {
                    foreach ($courseCohorts as $courseCohort)
                    {
                        $completedLearners = [];
                        $withdrawnAfterLearners = [];
                        $withdrawnBeforeLearners = [];
                        $continuingLearners = [];
                        echo "<br><br>" . $courseCohort->cohortNumber;

                        $cohortLearners = $scdb->get_results("SELECT learnerID, compStatus, startDate, dateWithdrawn, dateAcheived FROM cohort_aims_results WHERE cohortID = '" . $courseCohort->ID . "';");
                        if ($cohortLearners)
                        {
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

                            $completedLearnersPercentage = $completedLearnersCount > 0 ? ($completedLearnersCount / $totalLearnersCount) * 100 . '%' : '0%';
                            $withdrawnAfterLearnersPercentage = $withdrawnAfterLearnersCount > 0 ? ($withdrawnAfterLearnersCount / $totalLearnersCount) * 100 . '%' : '0%';
                            $withdrawnBeforeLearnersPercentage = $withdrawnBeforeLearnersCount > 0 ? ($withdrawnBeforeLearnersCount / $totalLearnersCount) * 100 . '%' : '0%';
                            $continuingLearnersPercentage = $continuingLearnersCount > 0 ? ($continuingLearnersCount / $totalLearnersCount) * 100 . '%' : '0%';

                            echo "<br>Completed Learners: " . $completedLearnersCount . " (" . $completedLearnersPercentage . ")";
                            echo "<br>Withdrawn After Learners: " . $withdrawnAfterLearnersCount . " (" . $withdrawnAfterLearnersPercentage . ")";
                            echo "<br>Withdrawn Before Learners: " . $withdrawnBeforeLearnersCount . " (" . $withdrawnBeforeLearnersPercentage . ")";
                            echo "<br>Continuing Learners: " . $continuingLearnersCount . " (" . $continuingLearnersPercentage . ")";
                            echo "<br>Total Learners: " . $totalLearnersCount;

                            $totalCompletedLearners += $completedLearnersCount;
                            $totalWithdrawnAfterLearners += $withdrawnAfterLearnersCount;
                            $totalWithdrawnBeforeLearners += $withdrawnBeforeLearnersCount;
                            $totalContinuingLearners += $continuingLearnersCount;
                            $totalTotalLearners += $totalLearnersCount;
                        }
                        else
                        {
                            echo "<br>No learners found for this cohort.";
                        }
                    }
                }
                else
                {
                    echo "<br>No cohorts found for this course.";
                }
            }
        }
        else
        {
            echo "<br>No courses found for this tutor.";
        }
    }
    else
    {
        echo "<br>No cohorts found for this tutor.";
    }
}

echo "<br><br><br><br><br>Total Completed Learners: " . $totalCompletedLearners;
echo "<br>Total Withdrawn After Learners: " . $totalWithdrawnAfterLearners;
echo "<br>Total Withdrawn Before Learners: " . $totalWithdrawnBeforeLearners;
echo "<br>Total Continuing Learners: " . $totalContinuingLearners;
echo "<br>Total Total Learners: " . $totalTotalLearners;

?>