<?php
if ($tid != 'All') {
    $tutorCheck = "AND lec.staffID = '" . $tid . "'";
    $currentID = $tid;
} else if ($aul == 5) {
    $tutorCheck =  "AND lec.staffID = '" . $auid . "'";
    $currentID = $auid;
} else {
    $tutorCheck =  "";
}
$eoiReceived = $scdb->get_results(
    "SELECT 
        l.ID,
        CONCAT(l.firstName, ' ', l.lastName) AS fullName,
        r.region,
        oa.postcode,
        l.dob,
        s.status,
        l.dateAdded,
        n.note
    FROM 
        leads l
    LEFT JOIN 
        onboarding_address oa ON l.ID = oa.leadID 
    LEFT JOIN 
        regions r ON oa.regionID = r.ID
    LEFT JOIN 
        status s ON l.status = s.ID
    LEFT JOIN
        customer_notes n ON l.ID = n.leadID
    LEFT JOIN 
        learner_eps_courses lec ON l.ID = lec.learnerID
    WHERE 
        l.active = 1 AND l.status = '1' " . $tutorCheck . "
    GROUP BY 
        l.ID
    "
);
$appPartial = $scdb->get_results(
    "SELECT 
        l.ID,
        CONCAT(l.firstName, ' ', l.lastName) AS fullName,
        r.region,
        s.status,
        l.onboardingFormComplete,
        l.dateAdded,
        DATEDIFF(CURDATE(), l.dateAdded) as daysSinceCreated,
        CONCAT(au.firstName, ' ', au.lastName) AS adminName
    FROM 
        leads l
    LEFT JOIN 
        onboarding_address oa ON l.ID = oa.leadID 
    LEFT JOIN 
        regions r ON oa.regionID = r.ID
    LEFT JOIN 
        status s ON l.status = s.ID
    LEFT JOIN
        admin_users au ON l.resourceID = au.userID
    LEFT JOIN 
        learner_eps_courses lec ON l.ID = lec.learnerID
    WHERE 
        l.active = 1 AND l.status = '10' " . $tutorCheck . "
    GROUP BY 
        l.ID
    "
);
$appComplete = $scdb->get_results(
    "SELECT 
        l.ID,
        CONCAT(l.firstName, ' ', l.lastName) AS fullName,
        r.region,
        s.status,
        l.statusUpdate as statusUpdated,
        DATEDIFF(CURDATE(), l.statusUpdate) as daysSinceUpdated,
        CONCAT(au.firstName, ' ', au.lastName) AS adminName
    FROM 
        leads l
    LEFT JOIN 
        onboarding_address oa ON l.ID = oa.leadID 
    LEFT JOIN 
        regions r ON oa.regionID = r.ID
    LEFT JOIN 
        status s ON l.status = s.ID
    LEFT JOIN
        admin_users au ON l.resourceID = au.userID
    LEFT JOIN 
        learner_eps_courses lec ON l.ID = lec.learnerID
    WHERE 
        l.active = 1 AND l.status = '2' " . $tutorCheck . "
    GROUP BY 
        l.ID
    "
);
$enrolComplete = $scdb->get_results(
    "SELECT 
        l.ID,
        CONCAT(l.firstName, ' ', l.lastName) AS fullName,
        r.region,
        s.status,
        l.statusUpdate as statusUpdated,
        CONCAT(au.firstName, ' ', au.lastName) AS adminName,
        MIN(lec.start_date) as startDate
    FROM 
        leads l
    LEFT JOIN 
        onboarding_address oa ON l.ID = oa.leadID 
    LEFT JOIN 
        regions r ON oa.regionID = r.ID
    LEFT JOIN 
        status s ON l.status = s.ID
    LEFT JOIN
        admin_users au ON l.resourceID = au.userID
    LEFT JOIN
        learner_eps_courses lec ON l.ID = lec.learnerID
    WHERE 
        l.active = 1 AND (l.status = '14' || l.status = '15') " . $tutorCheck . "
    GROUP BY 
        l.ID
    "
);
$enrolmentSignature = $scdb->get_results(
    "SELECT l.ID, 
        CONCAT(l.firstName, ' ', l.lastName) AS fullName, 
        r.region, s.status, 
        CONCAT(au.firstName, ' ', au.lastName) AS adminName, 
        MIN(lec.start_date) as startDate,
        GROUP_CONCAT(DISTINCT 
            CASE 
            WHEN ld.fileType = 95 AND NOT EXISTS (SELECT 1 FROM learner_docs WHERE leadID = l.ID AND fileType = 100) THEN '95'
            WHEN ld.fileType = 96 AND NOT EXISTS (SELECT 1 FROM learner_docs WHERE leadID = l.ID AND fileType = 99) THEN '96'
            WHEN ld.fileType = 94 AND NOT EXISTS (SELECT 1 FROM learner_docs WHERE leadID = l.ID AND fileType = 101) THEN '94'
            WHEN ld.fileType = 93 AND NOT EXISTS (SELECT 1 FROM learner_docs WHERE leadID = l.ID AND fileType = 102) THEN '93'
            WHEN ld.fileType = 97 AND NOT EXISTS (SELECT 1 FROM learner_docs WHERE leadID = l.ID AND fileType = 98) THEN '97'
            END
        ) AS incomplete_file_types
    FROM leads l 
    INNER JOIN learner_docs ld ON l.ID = ld.leadID 
    LEFT JOIN onboarding_address oa ON l.ID = oa.leadID 
    LEFT JOIN regions r ON oa.regionID = r.ID 
    LEFT JOIN status s ON l.status = s.ID 
    LEFT JOIN admin_users au ON l.resourceID = au.userID 
    LEFT JOIN learner_eps_courses lec ON l.ID = lec.learnerID 
    WHERE l.active = 1 
    AND ld.fileType IN (95, 96, 94, 93, 97)
    AND (
        (ld.fileType = 95 AND NOT EXISTS (SELECT 1 FROM learner_docs WHERE leadID = l.ID AND fileType = 100))
        OR (ld.fileType = 96 AND NOT EXISTS (SELECT 1 FROM learner_docs WHERE leadID = l.ID AND fileType = 99))
        OR (ld.fileType = 94 AND NOT EXISTS (SELECT 1 FROM learner_docs WHERE leadID = l.ID AND fileType = 101))
        OR (ld.fileType = 93 AND NOT EXISTS (SELECT 1 FROM learner_docs WHERE leadID = l.ID AND fileType = 102))
        OR (ld.fileType = 97 AND NOT EXISTS (SELECT 1 FROM learner_docs WHERE leadID = l.ID AND fileType = 98))
    )
    AND ld.active = 1
    " . $tutorCheck . "
    GROUP BY l.ID;
    "
);

$enrolNotStarted = $scdb->get_results(
    "SELECT 
        l.ID,
        CONCAT(l.firstName, ' ', l.lastName) AS fullName,
        r.region,
        s.status,
        CONCAT(au.firstName, ' ', au.lastName) AS adminName,
        MAX(lec.start_date) as startDate,
        DATEDIFF(MAX(FROM_UNIXTIME(lec.start_date)), CURDATE()) as daysToStart
    FROM 
        leads l
    LEFT JOIN 
        onboarding_address oa ON l.ID = oa.leadID 
    LEFT JOIN 
        regions r ON oa.regionID = r.ID
    LEFT JOIN 
        status s ON l.status = s.ID
    LEFT JOIN
        admin_users au ON l.resourceID = au.userID
    LEFT JOIN
        learner_eps_courses lec ON l.ID = lec.learnerID
    WHERE 
        1=1 " . $tutorCheck . "
    GROUP BY 
        l.ID, fullName, r.region, s.status, adminName
    HAVING 
        MAX(FROM_UNIXTIME(lec.start_date)) > CURDATE();
    "
);
$enrolM1 = $scdb->get_results(
    "SELECT 
        l.ID,
        CONCAT(l.firstName, ' ', l.lastName) AS fullName,
        r.region,
        s.status,
        CONCAT(au.firstName, ' ', au.lastName) AS adminName,
        MAX(lec.start_date) as startDate,
        SUM(otj.numberOfHours) as glh
    FROM 
        leads l
    LEFT JOIN 
        onboarding_address oa ON l.ID = oa.leadID 
    LEFT JOIN 
        regions r ON oa.regionID = r.ID
    LEFT JOIN 
        status s ON l.status = s.ID
    LEFT JOIN
        admin_users au ON l.resourceID = au.userID
    LEFT JOIN
        learner_eps_courses lec ON l.ID = lec.learnerID
    LEFT JOIN 
        off_the_job_learner_answers otj ON l.ID = otj.leadID AND otj.courseID = lec.courseID
    WHERE 
        1=1 " . $tutorCheck . "
    GROUP BY 
        l.ID, fullName, r.region, s.status, adminName
    HAVING 
        SUM(otj.numberOfHours) > 10
        AND MAX(FROM_UNIXTIME(lec.start_date)) < CURDATE() 
        AND DATEDIFF(MAX(FROM_UNIXTIME(lec.start_date)), CURDATE()) <= 15;
    "
);
$withdrawnLearners = $scdb->get_results(
    "SELECT 
        l.ID,
        CONCAT(l.firstName, ' ', l.lastName) AS fullName,
        r.region,
        s.status,
        CONCAT(au.firstName, ' ', au.lastName) AS adminName,
        MAX(lec.start_date) as startDate,
        SUM(otj.numberOfHours) as glh
    FROM 
        leads l
    LEFT JOIN 
        onboarding_address oa ON l.ID = oa.leadID 
    LEFT JOIN 
        regions r ON oa.regionID = r.ID
    LEFT JOIN 
        status s ON l.status = s.ID
    LEFT JOIN
        admin_users au ON l.resourceID = au.userID
    LEFT JOIN
        learner_eps_courses lec ON l.ID = lec.learnerID
    LEFT JOIN 
        off_the_job_learner_answers otj ON l.ID = otj.leadID AND otj.courseID = lec.courseID
    WHERE 
        l.status = 92 " . $tutorCheck . "
    GROUP BY 
        l.ID, fullName, r.region, s.status, adminName
    HAVING 
        MAX(FROM_UNIXTIME(lec.start_date)) < CURDATE();
    "
);
?>
<div class="row ml-2">
    <div class="col-2">
        <div class="row">
            <div id="eoiReceivedShow" class="card bg-dark shadow-lg raise showing" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                <div class="card-body" style="padding: 0.25rem 1.25rem;">
                    <div class="row" style="color: #FFFFFF;">
                        <div class="col-8 d-flex justify-content-left align-items-center">
                            <span style="font-weight: 400; font-size: 0.875rem;">Expression of Interest Received</span>
                        </div>
                        <div class="col-4 d-flex justify-content-end align-items-center">
                            <span style="font-weight: 800; font-size: 1.5rem;"><?php echo $eoiReceived ? count($eoiReceived) : '0'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div id="appsPartialShow" class="card bg-dark shadow-lg raise" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                <div class="card-body" style="padding: 0.25rem 1.25rem;">
                    <div class="row" style="color: #FFFFFF;">
                        <div class="col-8 d-flex justify-content-left align-items-center">
                            <span style="font-weight: 400; font-size: 0.875rem;">Applications Partially Complete</span>
                        </div>
                        <div class="col-4 d-flex justify-content-end align-items-center">
                            <span style="font-weight: 800; font-size: 1.5rem;"><?php echo $appPartial ? count($appPartial) : '0'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div id="appsCompleteShow" class="card bg-dark shadow-lg raise" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                <div class="card-body" style="padding: 0.25rem 1.25rem;">
                    <div class="row" style="color: #FFFFFF;">
                        <div class="col-8 d-flex justify-content-left align-items-center">
                            <span style="font-weight: 400; font-size: 0.875rem;">Applications Complete</span>
                        </div>
                        <div class="col-4 d-flex justify-content-end align-items-center">
                            <span style="font-weight: 800; font-size: 1.5rem;"><?php echo $appComplete ? count($appComplete) : '0'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div id="enrolmentCompleteShow" class="card bg-dark shadow-lg raise" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                <div class="card-body" style="padding: 0.25rem 1.25rem;">
                    <div class="row" style="color: #FFFFFF;">
                        <div class="col-8 d-flex justify-content-left align-items-center">
                            <span style="font-weight: 400; font-size: 0.875rem;">Enrolment Call Complete</span>
                        </div>
                        <div class="col-4 d-flex justify-content-end align-items-center">
                            <span style="font-weight: 800; font-size: 1.5rem;"><?php echo $enrolComplete ? count($enrolComplete) : '0'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div id="enrolmentSignatureShow" class="card bg-dark shadow-lg raise" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                <div class="card-body" style="padding: 0.25rem 1.25rem;">
                    <div class="row" style="color: #FFFFFF;">
                        <div class="col-8 d-flex justify-content-left align-items-center">
                            <span style="font-weight: 400; font-size: 0.875rem;">Enrolment Paperwork Awaiting Signature</span>
                        </div>
                        <div class="col-4 d-flex justify-content-end align-items-center">
                            <span style="font-weight: 800; font-size: 1.5rem;"><?php echo $enrolmentSignature ? count($enrolmentSignature) : '0'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div id="enrolNotStartedShow" class="card bg-dark shadow-lg raise" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                <div class="card-body" style="padding: 0.25rem 1.25rem;">
                    <div class="row" style="color: #FFFFFF;">
                        <div class="col-8 d-flex justify-content-left align-items-center">
                            <span style="font-weight: 400; font-size: 0.875rem;">Enrolled Learner - Not Started</span>
                        </div>
                        <div class="col-4 d-flex justify-content-end align-items-center">
                            <span style="font-weight: 800; font-size: 1.5rem;"><?php echo $enrolNotStarted ? count($enrolNotStarted) : '0'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div id="enrolM1Show" class="card bg-dark shadow-lg raise" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                <div class="card-body" style="padding: 0.25rem 1.25rem;">
                    <div class="row" style="color: #FFFFFF;">
                        <div class="col-8 d-flex justify-content-left align-items-center">
                            <span style="font-weight: 400; font-size: 0.875rem;">Enrolled Learner - M1 Met</span>
                        </div>
                        <div class="col-4 d-flex justify-content-end align-items-center">
                            <span style="font-weight: 800; font-size: 1.5rem;"><?php echo $enrolM1 ? count($enrolM1) : '0'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div id="withdrawnLearnersShow" class="card bg-dark shadow-lg raise" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                <div class="card-body" style="padding: 0.25rem 1.25rem;">
                    <div class="row" style="color: #FFFFFF;">
                        <div class="col-8 d-flex justify-content-left align-items-center">
                            <span style="font-weight: 400; font-size: 0.875rem;">Withdrawn Learners</span>
                        </div>
                        <div class="col-4 d-flex justify-content-end align-items-center">
                            <span style="font-weight: 800; font-size: 1.5rem;"><?php echo $withdrawnLearners ? count($withdrawnLearners) : '0'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        if ($auid == 1001) {
        ?>
            <div class="row">
                <div id="complianceErrorsShow" class="card bg-dark shadow-lg raise" style="width: 100%; margin-top: 0px; margin-bottom: 5px;">
                    <div class="card-body" style="padding: 0.25rem 1.25rem;">
                        <div class="row" style="color: #FFFFFF;">
                            <div class="col-8 d-flex justify-content-left align-items-center">
                                <span style="font-weight: 400; font-size: 0.875rem;">Compliance Errors</span>
                            </div>
                            <div class="col-4 d-flex justify-content-end align-items-center">
                                <span style="font-weight: 800; font-size: 1.5rem;"><?php echo $complianceErrors ? count($complianceErrors) : '0'; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
    </div>


    <div class="col-10">
        <div id="eoiReceived" class="col-12">
            <div class="card rounded">
                <div class="card-body">
                    <table id="eoiReceivedTable" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Learner Name</th>
                                <th>Region</th>
                                <th>Postcode</th>
                                <th>Date of Birth</th>
                                <th>Status</th>
                                <th>Created On</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($eoiReceived as $learner) {
                            ?>
                                <tr>
                                    <td><a href="get-learner.php?id=<?php echo $learner->ID; ?>"><?php echo $learner->fullName; ?></a></td>
                                    <td><?php echo $learner->region; ?></td>
                                    <td><?php echo $learner->postcode; ?></td>
                                    <td><?php echo date("d-m-Y", strtotime($learner->dob)); ?></td>
                                    <td><?php echo $learner->status; ?></td>
                                    <td><?php echo date("d-m-Y", strtotime($learner->dateAdded)); ?></td>
                                    <td><?php echo $learner->notes; ?></td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div id="appsPartial" class="col-12 hidden">
            <div class="card rounded">
                <div class="card-body">
                    <table id="appsPartialTable" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Learner Name</th>
                                <th>Region</th>
                                <th>Status</th>
                                <th>Uploaded amount (Enrolment Links Complete)</th>
                                <th>Created On</th>
                                <th>Time Since Application Started (d)</th>
                                <th>Learner Owner</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($appPartial as $learner) {
                            ?>
                                <tr>
                                    <td><a href="get-learner.php?id=<?php echo $learner->ID; ?>"><?php echo $learner->fullName; ?></a></td>
                                    <td><?php echo $learner->region; ?></td>
                                    <td><?php echo $learner->status; ?></td>
                                    <td><?php
                                        $hasS = $learner->onboardingFormComplete;
                                        $hasSS = $scdb->get_row("SELECT ID FROM learner_skills_scan WHERE learnerID = '" . $learner->ID . "'") ? 1 : 0;
                                        $hasID = $scdb->get_row("SELECT ID FROM learner_docs WHERE fileType = 59 AND leadID = '" . $learner->ID . "'"); // ID doc
                                        $hasRTW = $scdb->get_row("SELECT ID FROM learner_docs WHERE fileType = 103 AND leadID = '" . $learner->ID . "'"); // Right To Work doc
                                        $hasDocs = isset($hasID) && isset($hasRTW) ? 1 : 0;
                                        $progress = $hasLO + $hasS + $hasDocs;
                                        echo $progress . " / 3";
                                        ?></td>
                                    <td><?php echo $learner->dateAdded; ?></td>
                                    <td><?php echo $learner->daysSinceCreated . " days"; ?></td>
                                    <td><?php echo $learner->adminName; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="appsComplete" class="col-12 hidden">
            <div class="card rounded">
                <div class="card-body">
                    <table id="appsCompleteTable" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Learner Name</th>
                                <th>Region</th>
                                <th>Status</th>
                                <th>Time Since Application Complete Date (d)</th>
                                <th>Application Complete Date</th>
                                <th>Learner Owner</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($appComplete as $learner) {
                            ?>
                                <tr>
                                    <td><a href="get-learner.php?id=<?php echo $learner->ID; ?>"><?php echo $learner->fullName; ?></a></td>
                                    <td><?php echo $learner->region; ?></td>
                                    <td><?php echo $learner->status; ?></td>
                                    <td><?php echo $learner->daysSinceUpdated . " days"; ?></td>
                                    <td><?php echo $learner->statusUpdated ?></td>
                                    <td><?php echo $learner->adminName; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="enrolmentComplete" class="col-12 hidden">
            <div class="card rounded">
                <div class="card-body">
                    <table id="enrolmentCompleteTable" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Learner Name</th>
                                <th>Region</th>
                                <th>Status</th>
                                <th>Enrolment Call Completed Date</th>
                                <th>Cohort Start Date</th>
                                <th>Learner Owner</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($enrolComplete as $learner) {
                            ?>
                                <tr>
                                    <td><a href="get-learner.php?id=<?php echo $learner->ID; ?>"><?php echo $learner->fullName; ?></a></td>
                                    <td><?php echo $learner->region; ?></td>
                                    <td><?php echo $learner->status; ?></td>
                                    <td><?php echo $learner->statusUpdated; ?></td>
                                    <td><?php echo $learner->startDate ? date("d-M-Y", $learner->startDate) : "N/A"; ?></td>
                                    <td><?php echo $learner->adminName; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="enrolmentSignature" class="col-12 hidden">
            <div class="card rounded">
                <div class="card-body">
                    <table id="enrolmentSignatureTable" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Learner Name</th>
                                <th>Region</th>
                                <th>Status</th>
                                <th>Enrolment Paperwork Sent Date</th>
                                <th>Cohort Start Date</th>
                                <th>Learner Owner</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($enrolmentSignature as $learner) {
                            ?>
                                <tr>
                                    <td><a href="get-learner.php?id=<?php echo $learner->ID; ?>"><?php echo $learner->fullName; ?></a></td>
                                    <td><?php echo $learner->region; ?></td>
                                    <td><?php echo $learner->status; ?></td>
                                    <?php
                                    $sentDate = $scdb->get_row("SELECT MIN(uploadDate) AS uploadDate FROM learner_docs WHERE fileType IN (" . $learner->incomplete_file_types . ") AND leadID = " . $learner->ID . " AND active = 1")->uploadDate;
                                    ?>
                                    <td>
                                        <?php echo date("d-M-Y H:i:s", strtotime($sentDate)); ?>
                                    </td>
                                    <td><?php echo $learner->startDate ? date("d-M-Y", $learner->startDate) : "N/A"; ?></td>
                                    <td><?php echo $learner->adminName; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="enrolNotStarted" class="col-12 hidden">
            <div class="card rounded">
                <div class="card-body">
                    <table id="enrolNotStartedTable" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Learner Name</th>
                                <th>Region</th>
                                <th>Status</th>
                                <th>Cohort Start Date</th>
                                <th>Time to Cohort Start Date (d)</th>
                                <th>Learner Owner</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($enrolNotStarted as $learner) {
                            ?>
                                <tr>
                                    <td><a href="get-learner.php?id=<?php echo $learner->ID; ?>"><?php echo $learner->fullName; ?></a></td>
                                    <td><?php echo $learner->region; ?></td>
                                    <td><?php echo $learner->status; ?></td>
                                    <td><?php echo $learner->startDate ? date("d-M-Y", $learner->startDate) : "N/A"; ?></td>
                                    <td><?php echo $learner->daysToStart ? $learner->daysToStart . " days" : "N/A"; ?></td>
                                    <td><?php echo $learner->adminName; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="enrolM1" class="col-12 hidden">
            <div class="card rounded">
                <div class="card-body">
                    <table id="enrolM1Table" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Learner Name</th>
                                <th>Region</th>
                                <th>Status</th>
                                <th>Cohort Start Date</th>
                                <th>GLH Completed</th>
                                <th>Learner Owner</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($enrolM1 as $learner) {
                            ?>
                                <tr>
                                    <td><a href="get-learner.php?id=<?php echo $learner->ID; ?>"><?php echo $learner->fullName; ?></a></td>
                                    <td><?php echo $learner->region; ?></td>
                                    <td><?php echo $learner->status; ?></td>
                                    <td><?php echo $learner->startDate ? date("d-M-Y", $learner->startDate) : "N/A"; ?></td>
                                    <td><?php echo $learner->glh ? $learner->glh . " hours" : "N/A"; ?></td>
                                    <td><?php echo $learner->adminName; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="withdrawnLearners" class="col-12 hidden">
            <div class="card rounded">
                <div class="card-body">
                    <table id="withdrawnLearnersTable" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Learner Name</th>
                                <th>Region</th>
                                <th>Status</th>
                                <th>Cohort Start Date</th>
                                <th>GLH Completed</th>
                                <th>Learner Owner</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($withdrawnLearners as $learner) {
                            ?>
                                <tr>
                                    <td><a href="get-learner.php?id=<?php echo $learner->ID; ?>"><?php echo $learner->fullName; ?></a></td>
                                    <td><?php echo $learner->region; ?></td>
                                    <td><?php echo $learner->status; ?></td>
                                    <td><?php echo $learner->startDate ? date("d-M-Y", $learner->startDate) : "N/A"; ?></td>
                                    <td><?php echo $learner->glh ? $learner->glh . " hours" : "N/A"; ?></td>
                                    <td><?php echo $learner->adminName; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="complianceErrors" class="col-12 hidden">
            <div class="card rounded">
                <div class="card-body">
                    <table id="complianceErrorsTable" class="table display table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Learner Name</th>
                                <th>Region</th>
                                <th>Status</th>
                                <th>Compliance Status</th>
                                <th>Compliance Check Date</th>
                                <th>Cohort Start Date</th>
                                <th>Learner Owner</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($complianceErrors as $learner) {
                            ?>
                                <tr>
                                    <td><a href="get-learner.php?id=<?php echo $learner->ID; ?>"><?php echo $learner->fullName; ?></a></td>
                                    <td><?php echo $learner->region; ?></td>
                                    <td><?php echo $learner->status; ?></td>
                                    <td></td>
                                    <td></td>
                                    <td><?php echo $learner->checkDate ? date("d-M-Y", $learner->checkDate) : "N/A"; ?></td>
                                    <td><?php echo $learner->adminName; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $("#eoiReceivedShow").click(function() {
        $("#eoiReceivedShow").addClass("showing");
        $("#appsPartialShow").removeClass("showing");
        $("#appsCompleteShow").removeClass("showing");
        $("#enrolmentCompleteShow").removeClass("showing");
        $("#enrolmentSignatureShow").removeClass("showing");
        $("#enrolNotStartedShow").removeClass("showing");
        $("#enrolM1Show").removeClass("showing");
        $("#withdrawnLearnersShow").removeClass("showing");
        $("#complianceErrorsShow").removeClass("showing");

        $("#eoiReceived").removeClass("hidden");
        $("#appsPartial").addClass("hidden");
        $("#appsComplete").addClass("hidden");
        $("#enrolmentComplete").addClass("hidden");
        $("#enrolmentSignature").addClass("hidden");
        $("#enrolNotStarted").addClass("hidden");
        $("#enrolM1").addClass("hidden");
        $("#withdrawnLearners").addClass("hidden");
        $("#complianceErrors").addClass("hidden");
    });

    $("#appsPartialShow").click(function() {
        $("#eoiReceivedShow").removeClass("showing");
        $("#appsPartialShow").addClass("showing");
        $("#appsCompleteShow").removeClass("showing");
        $("#enrolmentCompleteShow").removeClass("showing");
        $("#enrolmentSignatureShow").removeClass("showing");
        $("#enrolNotStartedShow").removeClass("showing");
        $("#enrolM1Show").removeClass("showing");
        $("#withdrawnLearnersShow").removeClass("showing");
        $("#complianceErrorsShow").removeClass("showing");

        $("#eoiReceived").addClass("hidden");
        $("#appsPartial").removeClass("hidden");
        $("#appsComplete").addClass("hidden");
        $("#enrolmentComplete").addClass("hidden");
        $("#enrolmentSignature").addClass("hidden");
        $("#enrolNotStarted").addClass("hidden");
        $("#enrolM1").addClass("hidden");
        $("#withdrawnLearners").addClass("hidden");
        $("#complianceErrors").addClass("hidden");
    });

    $("#appsCompleteShow").click(function() {
        $("#eoiReceivedShow").removeClass("showing");
        $("#appsPartialShow").removeClass("showing");
        $("#appsCompleteShow").addClass("showing");
        $("#enrolmentCompleteShow").removeClass("showing");
        $("#enrolmentSignatureShow").removeClass("showing");
        $("#enrolNotStartedShow").removeClass("showing");
        $("#enrolM1Show").removeClass("showing");
        $("#withdrawnLearnersShow").removeClass("showing");
        $("#complianceErrorsShow").removeClass("showing");

        $("#eoiReceived").addClass("hidden");
        $("#appsPartial").addClass("hidden");
        $("#appsComplete").removeClass("hidden");
        $("#enrolmentComplete").addClass("hidden");
        $("#enrolmentSignature").addClass("hidden");
        $("#enrolNotStarted").addClass("hidden");
        $("#enrolM1").addClass("hidden");
        $("#withdrawnLearners").addClass("hidden");
        $("#complianceErrors").addClass("hidden");
    });

    $("#enrolmentCompleteShow").click(function() {
        $("#eoiReceivedShow").removeClass("showing");
        $("#appsPartialShow").removeClass("showing");
        $("#appsCompleteShow").removeClass("showing");
        $("#enrolmentCompleteShow").addClass("showing");
        $("#enrolmentSignatureShow").removeClass("showing");
        $("#enrolNotStartedShow").removeClass("showing");
        $("#enrolM1Show").removeClass("showing");
        $("#withdrawnLearnersShow").removeClass("showing");
        $("#complianceErrorsShow").removeClass("showing");

        $("#eoiReceived").addClass("hidden");
        $("#appsPartial").addClass("hidden");
        $("#appsComplete").addClass("hidden");
        $("#enrolmentComplete").removeClass("hidden");
        $("#enrolmentSignature").addClass("hidden");
        $("#enrolNotStarted").addClass("hidden");
        $("#enrolM1").addClass("hidden");
        $("#withdrawnLearners").addClass("hidden");
        $("#complianceErrors").addClass("hidden");
    });

    $("#enrolmentSignatureShow").click(function() {
        $("#eoiReceivedShow").removeClass("showing");
        $("#appsPartialShow").removeClass("showing");
        $("#appsCompleteShow").removeClass("showing");
        $("#enrolmentCompleteShow").removeClass("showing");
        $("#enrolmentSignatureShow").addClass("showing");
        $("#enrolNotStartedShow").removeClass("showing");
        $("#enrolM1Show").removeClass("showing");
        $("#withdrawnLearnersShow").removeClass("showing");
        $("#complianceErrorsShow").removeClass("showing");

        $("#eoiReceived").addClass("hidden");
        $("#appsPartial").addClass("hidden");
        $("#appsComplete").addClass("hidden");
        $("#enrolmentComplete").addClass("hidden");
        $("#enrolmentSignature").removeClass("hidden");
        $("#enrolNotStarted").addClass("hidden");
        $("#enrolM1").addClass("hidden");
        $("#withdrawnLearners").addClass("hidden");
        $("#complianceErrors").addClass("hidden");
    });

    $("#enrolNotStartedShow").click(function() {
        $("#eoiReceivedShow").removeClass("showing");
        $("#appsPartialShow").removeClass("showing");
        $("#appsCompleteShow").removeClass("showing");
        $("#enrolmentCompleteShow").removeClass("showing");
        $("#enrolmentSignatureShow").removeClass("showing");
        $("#enrolNotStartedShow").addClass("showing");
        $("#enrolM1Show").removeClass("showing");
        $("#withdrawnLearnersShow").removeClass("showing");
        $("#complianceErrorsShow").removeClass("showing");

        $("#eoiReceived").addClass("hidden");
        $("#appsPartial").addClass("hidden");
        $("#appsComplete").addClass("hidden");
        $("#enrolmentComplete").addClass("hidden");
        $("#enrolmentSignature").addClass("hidden");
        $("#enrolNotStarted").removeClass("hidden");
        $("#enrolM1").addClass("hidden");
        $("#withdrawnLearners").addClass("hidden");
        $("#complianceErrors").addClass("hidden");
    });

    $("#enrolM1Show").click(function() {
        $("#eoiReceivedShow").removeClass("showing");
        $("#appsPartialShow").removeClass("showing");
        $("#appsCompleteShow").removeClass("showing");
        $("#enrolmentCompleteShow").removeClass("showing");
        $("#enrolmentSignatureShow").removeClass("showing");
        $("#enrolNotStartedShow").removeClass("showing");
        $("#enrolM1Show").addClass("showing");
        $("#withdrawnLearnersShow").removeClass("showing");
        $("#complianceErrorsShow").removeClass("showing");

        $("#eoiReceived").addClass("hidden");
        $("#appsPartial").addClass("hidden");
        $("#appsComplete").addClass("hidden");
        $("#enrolmentComplete").addClass("hidden");
        $("#enrolmentSignature").addClass("hidden");
        $("#enrolNotStarted").addClass("hidden");
        $("#enrolM1").removeClass("hidden");
        $("#withdrawnLearners").addClass("hidden");
        $("#complianceErrors").addClass("hidden");
    });

    $("#withdrawnLearnersShow").click(function() {
        $("#eoiReceivedShow").removeClass("showing");
        $("#appsPartialShow").removeClass("showing");
        $("#appsCompleteShow").removeClass("showing");
        $("#enrolmentCompleteShow").removeClass("showing");
        $("#enrolmentSignatureShow").removeClass("showing");
        $("#enrolNotStartedShow").removeClass("showing");
        $("#enrolM1Show").removeClass("showing");
        $("#withdrawnLearnersShow").addClass("showing");
        $("#complianceErrorsShow").removeClass("showing");

        $("#eoiReceived").addClass("hidden");
        $("#appsPartial").addClass("hidden");
        $("#appsComplete").addClass("hidden");
        $("#enrolmentComplete").addClass("hidden");
        $("#enrolmentSignature").addClass("hidden");
        $("#enrolNotStarted").addClass("hidden");
        $("#enrolM1").addClass("hidden");
        $("#withdrawnLearners").removeClass("hidden");
        $("#complianceErrors").addClass("hidden");
    });

    $("#complianceErrorsShow").click(function() {
        $("#eoiReceivedShow").removeClass("showing");
        $("#appsPartialShow").removeClass("showing");
        $("#appsCompleteShow").removeClass("showing");
        $("#enrolmentCompleteShow").removeClass("showing");
        $("#enrolmentSignatureShow").removeClass("showing");
        $("#enrolNotStartedShow").removeClass("showing");
        $("#enrolM1Show").removeClass("showing");
        $("#withdrawnLearnersShow").removeClass("showing");
        $("#complianceErrorsShow").addClass("showing");

        $("#eoiReceived").addClass("hidden");
        $("#appsPartial").addClass("hidden");
        $("#appsComplete").addClass("hidden");
        $("#enrolmentComplete").addClass("hidden");
        $("#enrolmentSignature").addClass("hidden");
        $("#enrolNotStarted").addClass("hidden");
        $("#enrolM1").addClass("hidden");
        $("#withdrawnLearners").addClass("hidden");
        $("#complianceErrors").removeClass("hidden");
    });
</script>