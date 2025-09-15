<?php
include 'load.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/


// ------------------------- FILTERS ------------------------- //
$age = isset($_POST['age']) ? $_POST['age'] : "any";
$gender = isset($_POST['gender']) ? $_POST['gender'] : "any";
$ethnicity = isset($_POST['ethnicity']) ? $_POST['ethnicity'] : "any";
$disability = isset($_POST['disability']) ? $_POST['disability'] : "any";
$status = isset($_POST['status']) ? $_POST['status'] : "any";
$cohort = isset($_POST['cohort']) ? $_POST['cohort'] : "any";
$date = isset($_POST['date']) ? $_POST['date'] : "mtd";
$startDate = isset($_POST['startDate']) ? $_POST['startDate'] : "any";
$source = isset($_POST['leadSources']) ? $_POST['leadSources'] : "any";
$funder = isset($_POST['sof']) ? $_POST['sof'] : "any";
$tutor = isset($_POST['tutor']) ? $_POST['tutor'] : "any";
$startMonth = date('Y-m');

// Initialize filter variables
$where_date = '';
$where_age = '';
$where_gender = '';
$where_ethnicity = '';
$where_disability = '';
$where_status = '';
$where_cohort = '';
$where_source = '';
$where_funder = '';
$where_start_date = '';
$where_tutor = '';

// Date Filter
$fd = '2022-01-01';
$td = date('Y-m-d');
$startYear1 = date('Y-08-01');
$endYear1 = date('Y-07-31');
$endYearNextYear1 = date('Y-m-d', strtotime('+1 year', strtotime($endYear1)));

// Start Date Filter
switch ($startDate) {
    case 'any':
        $where_start_date = "";
        break;
    case 'bespoke':
        $fromStartDate = $_POST['from_start_date'] ?? $fd;
        $toStartDate = $_POST['to_start_date'] ?? $td;
        $where_start_date = " AND (cohort_aims.start_date >= '$fromStartDate' AND cohort_aims.start_date <= '$toStartDate')";
        break;
    case 'wtd':
        $fromStartDate = date('Y-m-d', strtotime('last monday'));
        if (date('D') === 'Mon') {
            $fromStartDate = date('Y-m-d');
        }
        $toStartDate = date('Y-m-d');
        $where_start_date = " AND (cohort_aims.start_date >= '$fromStartDate' AND cohort_aims.start_date <= '$toStartDate')";
        break;
    case 'mtd':
        $fromStartDate = date('Y-m-01');
        $where_start_date = " AND (cohort_aims.start_date >= '$fromStartDate')";
        break;
    case 'ytd':
        $fromStartDate = date('Y-01-01');
        $where_start_date = " AND (cohort_aims.start_date >= '$fromStartDate')";
        break;
    default:
        $sy = date('Y-m-d', strtotime($startYear1 . "-$startDate years"));
        $ey = date('Y-m-d', strtotime($endYearNextYear1 . "-$startDate years"));
        $where_start_date = " AND cohort_aims.start_date < '" . $ey . "' AND cohort_aims.start_date >= '" . $sy . "'";
        break;
}

// End Date Filter
$startYear2 = date('Y-08-01');
$endYear2 = date('Y-07-31');
$endYearNextYear2 = date('Y-m-d', strtotime('+1 year', strtotime($endYear2)));
switch ($date) {
    case 'any':
        $where_date = "";
        break;
    case 'bespoke':
        $fromDate = $_POST['from_date'] ?? $fd;
        $toDate = $_POST['to_date'] ?? $td;
        $where_date = " AND (cohort_aims.end_date >= '$fromDate' AND cohort_aims.end_date <= '$toDate')";
        break;
    case 'wtd':
        $fromDate = date('Y-m-d', strtotime('last monday'));
        if (date('D') === 'Mon') {
            $fromDate = date('Y-m-d');
        }
        $toDate = date('Y-m-d');
        $where_date = " AND (cohort_aims.end_date >= '$fromDate' AND cohort_aims.end_date <= '$toDate')";
        break;
    case 'mtd':
        $fromDate = date('Y-m-01');
        $where_date = " AND (cohort_aims.end_date >= '$fromDate')";
        break;
    case 'ytd':
        $fromDate = date('Y-01-01');
        $where_date = " AND (cohort_aims.end_date >= '$fromDate')";
        break;
    default:
        $sy = date('Y-m-d', strtotime($startYear2 . "-$date years"));
        $ey = date('Y-m-d', strtotime($endYearNextYear2 . "-$date years"));
        $where_date = " AND cohort_aims.end_date < '" . $ey . "' AND cohort_aims.end_date >= '" . $sy . "'";
        break;
}

// Age Filter
switch ($age) {
    case 1:
        $where_age = " AND (TIMESTAMPDIFF(YEAR, leads.dob, CURDATE()) BETWEEN 19 AND 23)";
        break;
    case 2:
        $where_age = " AND (TIMESTAMPDIFF(YEAR, leads.dob, CURDATE()) BETWEEN 24 AND 49)";
        break;
    case 3:
        $where_age = " AND (TIMESTAMPDIFF(YEAR, leads.dob, CURDATE()) BETWEEN 50 AND 200)";
        break;
    default:
        $where_age = "";
        break;
}

// Gender Filter
switch ($gender) {
    case 'M':
        $where_gender = " AND onboarding_contact_details.gender = 'M'";
        break;
    case 'F':
        $where_gender = " AND onboarding_contact_details.gender = 'F'";
        break;
    default:
        $where_gender = "";
        break;
}

// Ethnicity Filter
if (($ethnicity != "any") && ($ethnicity != "all")) {
    $where_ethnicity = " AND onboarding_equal_opportunities.ethnicity = '" . $ethnicity . "'";
} elseif ($ethnicity == "all") {
    $where_ethnicity = " AND onboarding_equal_opportunities.ethnicity IS NOT NULL";
}

// Disability Filter
if (($disability != "any") && ($disability != "all")) {
    $where_disability = " AND onboarding_health_problems.healthProblemID = '" . $disability . "'";
} elseif ($disability == "all") {
    $where_disability = " AND onboarding_health_problems.healthProblemID IS NOT NULL";
}

// Status Filter
if ($status != "any" && $status != "2") {
    $where_status = " AND leads.status = '" . $status . "'";
} elseif ($status == "2") {
    $where_status = " AND (leads.status IS NULL OR leads.status = '2')";
} elseif ($status == "any") {
    $where_status = "";
}

// Cohort Filter
if (($cohort != "any") && ($cohort != "all")) {
    $where_cohort = " AND learner_courses.cohortID = '" . $cohort . "'";
} elseif ($cohort == "all") {
    $searchCohorts = $scdb->get_results("SELECT cc.ID FROM course_cohorts cc LEFT JOIN courses c ON cc.courseID = c.ID WHERE c.active = 1 AND cc.active = 1");
    $cohortArray = array();
    foreach ($searchCohorts as $sc) {
        $cohortArray[] = $sc->ID;
    }
    $cohortArray = "'" . implode("','", $cohortArray) . "'";
    $where_cohort = " AND learner_courses.cohortID IN (" . $cohortArray . ")";
}

// Source Filter
if (($source != "any") && ($source != "all")) {
    $where_source = " AND leads.sourceID = '" . $source . "'";
} elseif ($source == "all") {
    $searchSources = $scdb->get_results("SELECT ls.ID FROM lead_sources ls WHERE active = 1");
    $sourceArray = array();
    foreach ($searchSources as $sc) {
        $sourceArray[] = $sc->ID;
    }
    $sourceArray = "'" . implode("','", $sourceArray) . "'";
    $where_source = " AND leads.sourceID IN (" . $sourceArray . ")";
}

// Funder Filter
if (($funder != "any") && ($funder != "all")) {
    $where_funder = " AND funders.ID = '" . $funder . "'";
} elseif ($funder == "all") {
    $searchFunders = $scdb->get_results("SELECT f.ID FROM funders f WHERE active = 1");
    $funderArray = array();
    foreach ($searchFunders as $sf) {
        $funderArray[] = $sf->ID;
    }
    $funderArray = "'" . implode("','", $funderArray) . "'";
    $where_funder = " AND funders.ID IN (" . $funderArray . ")";
}

// Tutor Filter
if ($tutor != "any") {
    $where_tutor = " AND cohort_aims.tutorID = '" . $tutor . "'";
}

// Combine all filters
$where_filter = 'WHERE 1=1';
$where_filter .= $where_start_date . $where_date . $where_age . $where_gender . $where_ethnicity . $where_disability . $where_status . $where_cohort . $where_source . $where_funder . $where_tutor;
// ----------------------------------------------------- END OF FILTERS ----------------------------------------------------- //

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<link href="assets/node_modules/chartist-js/dist/chartist.min.css" rel="stylesheet">
<link href="assets/node_modules/chartist-js/dist/chartist-init.css" rel="stylesheet">
<link href="assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css" rel="stylesheet">
<link href="assets/node_modules/css-chart/css-chart.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">

    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>

    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">EDI Report</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
                    <!--- BREADCUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600"><b>EDI Report</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">EDI Report</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <form method="POST">
                                    <div class="row mb-2">
                                        <div class="col">
                                            <label for="age" class="control-label mb-0">Age</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-calendar"></i></span></div>
                                                <select name="age" class="form-control">
                                                    <option value="any" <?php echo $age == "any" ? "selected" : null; ?>>-- please select --</option>
                                                    <option value="1" <?php echo $age == "1" ? "selected" : null; ?>>19-23
                                                    </option>
                                                    <option value="2" <?php echo $age == "2" ? "selected" : null; ?>>24-49
                                                    </option>
                                                    <option value="3" <?php echo $age == "3" ? "selected" : null; ?>>50+
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <label for="gender" class="control-label mb-0">Gender</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-venus-mars"></i></span></div>
                                                <select name="gender" class="form-control">
                                                    <option value="any" <?php echo $gender == "any" ? "selected" : null; ?>>-- please select --</option>
                                                    <option value="M" <?php echo $gender == "M" ? "selected" : null; ?>>Male
                                                    </option>
                                                    <option value="F" <?php echo $gender == "F" ? "selected" : null; ?>>Female
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <label for="ethnicity" class="control-label mb-0">Ethnicity</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-map"></i></span></div>
                                                <select name="ethnicity" class="form-control">
                                                    <option value="any" <?php echo $ethnicity == "any" ? "selected" : null; ?>>-- please select --</option>
                                                    <option value="all" <?php echo $ethnicity == "all" ? "selected" : null; ?>>-- Select All w/ Record --</option>
                                                    <optgroup label="Ethnicities">
                                                        <?php
                                                        $ethnicities = $scdb->get_results("SELECT * FROM ilr_ethnicity;");
                                                        foreach ($ethnicities as $eth) {
                                                        ?>
                                                            <option value="<?php echo $eth->code; ?>" <?php echo $ethnicity == $eth->code ? "selected" : null; ?>>
                                                                <?php echo $eth->fe_display; ?>
                                                            </option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </optgroup>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <label for="disability" class="control-label mb-0">Disability</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-wheelchair"></i></span></div>
                                                <select name="disability" class="form-control">
                                                    <option value="any" <?php echo $disability == "any" ? "selected" : null; ?>>-- please select --</option>
                                                    <option value="all" <?php echo $disability == "all" ? "selected" : null; ?>>-- Select All w/ Record --</option>
                                                    <optgroup label="Disabilities">
                                                        <?php
                                                        $disabilities = $scdb->get_results("SELECT * FROM ilr_LDDCat;");
                                                        foreach ($disabilities as $dis) {
                                                        ?>
                                                            <option value="<?php echo $dis->code; ?>" <?php echo $disability == $dis->code ? "selected" : null; ?>>
                                                                <?php echo $dis->fe_display; ?>
                                                            </option>
                                                        <?php

                                                        }
                                                        ?>
                                                    </optgroup>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-4">
                                        <div class="col-3">
                                            <label for="status" class="control-label mb-0">Status</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-exclamation"></i></span></div>
                                                <select name="status" class="form-control">
                                                    <option value="any" <?php echo $status == "any" ? "selected" : null; ?>>-- please select --</option>
                                                    <?php
                                                    $statuses = $scdb->get_results("SELECT * FROM status WHERE active = 1 ORDER BY ordering ASC;");
                                                    foreach ($statuses as $stat) {
                                                    ?>
                                                        <option value="<?php echo $stat->ID; ?>" <?php echo $status == $stat->ID ? "selected" : null; ?>>
                                                            <?php echo $stat->status; ?>
                                                        </option>
                                                    <?php

                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <label for="cohort" class="control-label mb-0">Cohort Name</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-user"></i></span></div>
                                                <select name="cohort" class="form-control">
                                                    <option value="any" <?php echo $cohort == "any" ? "selected" : null; ?>>-- please select --</option>
                                                    <option value="all" <?php echo $cohort == "all" ? "selected" : null; ?>>-- Select All w/ Record --</option>
                                                    <optgroup label="active">
                                                        <?php
                                                        $cohorts = $scdb->get_results("SELECT * FROM course_cohorts WHERE active = 1 ORDER BY cohortNumber ASC;");
                                                        foreach ($cohorts as $c) {
                                                            $caEnd = $scdb->get_row("SELECT end_date FROM cohort_aims WHERE cohortID = '" . $c->ID . "' ORDER BY end_date DESC")->end_date;
                                                            if ($c && $c->cohortNumber !== NULL) {
                                                                $course = $scdb->get_row("SELECT active FROM courses WHERE ID = '" . $c->courseID . "';")->active;
                                                                if ($course == 1) {
                                                                    if (strtotime($caEnd) >= strtotime(date("Y-m-d"))) {
                                                        ?>
                                                                        <option value="<?php echo $c->ID; ?>" <?php echo $c->ID == $cohort ? "selected" : ""; ?>>
                                                                            <?php echo $c->cohortNumber ?>
                                                                        </option>
                                                        <?php
                                                                    }
                                                                }
                                                            }
                                                        }
                                                        ?>
                                                    </optgroup>
                                                    <optgroup label="archived">
                                                        <?php
                                                        $cohorts = $scdb->get_results("SELECT * FROM course_cohorts WHERE active = 1 ORDER BY cohortNumber ASC;");
                                                        foreach ($cohorts as $c) {
                                                            $caEnd = $scdb->get_row("SELECT end_date FROM cohort_aims WHERE cohortID = '" . $c->ID . "' ORDER BY end_date DESC")->end_date;
                                                            if ($c && $c->cohortNumber !== NULL) {
                                                                $course = $scdb->get_row("SELECT active FROM courses WHERE ID = '" . $c->courseID . "';")->active;
                                                                if ($course == 1) {
                                                                    if (strtotime($caEnd) < strtotime(date("Y-m-d"))) {
                                                        ?>
                                                                        <option value="<?php echo $c->ID; ?>" <?php echo $c->ID == $cohort ? "selected" : ""; ?>>
                                                                            <?php echo $c->cohortNumber ?>
                                                                        </option>
                                                        <?php
                                                                    }
                                                                }
                                                            }
                                                        }
                                                        ?>
                                                    </optgroup>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <label for="tutor" class="control-label mb-0">Primary Tutor</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-chalkboard-teacher"></i></span></div>
                                                <select name="tutor" class="form-control">
                                                    <option value="any" <?php echo $tutor == "any" ? "selected" : null; ?>>-- please select --</option>
                                                    <?php
                                                    $adminUsers = $scdb->get_results("SELECT * FROM accounts ORDER BY firstName ASC");
                                                    foreach ($adminUsers as $au) {
                                                    ?>
                                                        <option value="<?php echo $au->ID; ?>" <?php echo $tutor == $au->ID ? 'selected' : ''; ?>><?php echo $au->firstName . " " . $au->lastName; ?></option>
                                                    <?php }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <label for="sof" class="control-label mb-0">Source of Funding
                                            </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-search-dollar"></i></span></div>
                                                <select name="sof" class="form-control">
                                                    <option value="any" <?php echo $funder == "any" ? "selected" : ""; ?>>-- please select --</option>
                                                    <option value="all" <?php echo $funder == "all" ? "selected" : null; ?>>-- Select All w/ Record --</option>
                                                    <optgroup label="Funders">
                                                        <?php
                                                        $sofs = $scdb->get_results("SELECT * FROM funders WHERE active = 1 ORDER BY sofCode ASC");
                                                        foreach ($sofs as $sof) { ?>
                                                            <option value="<?php echo $sof->ID ?>" <?php echo $funder == $sof->ID ? "selected" : ""; ?>>
                                                                <?php
                                                                $contractStart = date("d.m.Y", strtotime($sof->start_date));
                                                                if ($sof->sofCode == 998) {
                                                                    echo $sof->sofCode . " - " . $sof->sofName . " " . $contractStart;
                                                                } else {
                                                                    $sof = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_SOF WHERE code = '" . $sof->sofCode . "';", ARRAY_A)[0];
                                                                    $funderName = $sof['be_display'];
                                                                    echo $funderName . " " . $contractStart;
                                                                } ?>
                                                            </option>
                                                        <?php }
                                                        ?>
                                                    </optgroup>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-4">
                                        <div class="col">
                                            <label for="cohort" class="control-label mb-0">Course Start Date</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-calendar"></i></span></div>
                                                <select class="form-control" name="startDate" id="startDate">
                                                    <option value="any" <?php echo $startDate == 'any' ? "selected" : "" ?>>-- please select --</option>
                                                    <optgroup label="Predefined Search Dates">
                                                        <option value="wtd" <?php echo $startDate == 'wtd' ? "selected" : "" ?>>Week to
                                                            Date</option>
                                                        <option value="mtd" <?php echo $startDate == 'mtd' ? "selected" : "" ?>>Month
                                                            to Date</option>
                                                        <option value="ytd" <?php echo $startDate == 'ytd' ? "selected" : "" ?>>Year to
                                                            Date</option>
                                                    </optgroup>
                                                    <optgroup label="Academic Years">
                                                        <?php
                                                        $j = 0;
                                                        $jm = date('Y-m-d', strtotime($startYear1));
                                                        $jm2 = date('Y-m-d', strtotime($endYearNextYear1));
                                                        while ($j <= 2) {
                                                            $jumpmonth = date('Y', strtotime($jm));
                                                            $jumpmonth2 = date('Y', strtotime($jm2));
                                                        ?>
                                                            <option value="<?php echo $j; ?>" <?php if ($startDate == $j && $startDate != 'any' && $startDate != 'bespoke' && $startDate != 'today' && $startDate != 'wtd' && $startDate != 'mtd' && $startDate != 'ytd' && $startDate != 'cablw') { ?>selected
                                                                <?php } ?>>
                                                                <?php echo $jumpmonth . " - " . $jumpmonth2; ?>
                                                            </option>
                                                        <?
                                                            $j++;
                                                            $jm = date('Y-m-d', strtotime($startYear1 . "-$j years"));
                                                            $jm2 = date('Y-m-d', strtotime($endYearNextYear1 . "-$j years"));
                                                        }
                                                        ?>
                                                    </optgroup>
                                                    <optgroup label="Date Picker">
                                                        <option value="bespoke" <?php echo $startDate == 'bespoke' ? "selected" : "" ?>>Bespoke Dates</option>
                                                    </optgroup>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div id="bespoke_start_dates" <?php if ($startDate != 'bespoke') { ?>
                                                class="hidden"
                                                <?php } ?>>
                                                <div class="input-group" style="display: flex; gap: 10px;">
                                                    <div style="flex: 1;">
                                                        <label for="from_start_date" class="control-label mb-0">From</label>
                                                        <input type="date" class="form-control" name="from_start_date"
                                                            value="<?php echo $fromStartDate; ?>">
                                                    </div>
                                                    <div style="flex: 1;">
                                                        <label for="to_start_date" class="control-label mb-0">To</label>
                                                        <input type="date" class="form-control" name="to_start_date"
                                                            value="<?php echo $toStartDate; ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <label for="cohort" class="control-label mb-0">Course End Date</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-calendar"></i></span></div>
                                                <select class="form-control" name="date" id="date">
                                                    <option value="any" <?php echo $date == 'any' ? "selected" : "" ?>>-- please select --</option>
                                                    <optgroup label="Predefined Search Dates">
                                                        <option value="wtd" <?php echo $date == 'wtd' ? "selected" : "" ?>>Week to
                                                            Date</option>
                                                        <option value="mtd" <?php echo $date == 'mtd' ? "selected" : "" ?>>Month
                                                            to Date</option>
                                                        <option value="ytd" <?php echo $date == 'ytd' ? "selected" : "" ?>>Year to
                                                            Date</option>
                                                    </optgroup>
                                                    <optgroup label="Academic Years">
                                                        <?php
                                                        $j = 0;
                                                        $jm = date('Y-m-d', strtotime($startYear2));
                                                        $jm2 = date('Y-m-d', strtotime($endYearNextYear2));
                                                        while ($j <= 2) {
                                                            $jumpmonth = date('Y', strtotime($jm));
                                                            $jumpmonth2 = date('Y', strtotime($jm2));
                                                        ?>
                                                            <option value="<?php echo $j; ?>" <?php if ($date == $j && $date != 'any' && $date != 'bespoke' && $date != 'today' && $date != 'wtd' && $date != 'mtd' && $date != 'ytd' && $date != 'cablw') { ?>selected
                                                                <?php } ?>>
                                                                <?php echo $jumpmonth . " - " . $jumpmonth2; ?>
                                                            </option>
                                                        <?
                                                            $j++;
                                                            $jm = date('Y-m-d', strtotime($startYear2 . "-$j years"));
                                                            $jm2 = date('Y-m-d', strtotime($endYearNextYear2 . "-$j years"));
                                                        }
                                                        ?>
                                                    </optgroup>
                                                    <optgroup label="Date Picker">
                                                        <option value="bespoke" <?php echo $date == 'bespoke' ? "selected" : "" ?>>Bespoke Dates</option>
                                                    </optgroup>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div id="bespoke_dates" <?php if ($date != 'bespoke') { ?>
                                                class="hidden"
                                                <?php } ?>>
                                                <div class="input-group" style="display: flex; gap: 10px;">
                                                    <div style="flex: 1;">
                                                        <label for="from_date" class="control-label mb-0">From</label>
                                                        <input type="date" class="form-control" name="from_date"
                                                            value="<?php echo $fromDate; ?>">
                                                    </div>
                                                    <div style="flex: 1;">
                                                        <label for="to_date" class="control-label mb-0">To</label>
                                                        <input type="date" class="form-control" name="to_date"
                                                            value="<?php echo $toDate; ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-4">
                                        <div class="col-2">
                                            <button type="submit" id="filter" name="filter" value="filter"
                                                class="btn btn-md btn-info btn-block">
                                                Filter</button>
                                        </div>
                                        <div class="col-2">
                                            <button type="button" id="toggleView"
                                                class="btn btn-md btn-secondary btn-block">
                                                Show Table</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-2 table-results" style="display:none;">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body shadow-sm">
                                <div class="table-responsive mt-40">
                                    <button id="download-data"
                                        class="btn btn-success btn-md waves-effect waves-light ml-2">Export CSV</button>
                                    <p class="mt-4"><strong>Note:</strong> When filtering by "Predefined Search Dates" the results go back to the first day of the Year, Month or Week.</p>
                                    <p>Example: "Week to Date" would filter Course End Dates from Monday to now.</p>
                                    <table class="table display table-bordered table-striped" id="example">
                                        <thead>
                                            <tr>
                                                <th>Learner Name</th>
                                                <th style="text-align:center;">Learner Status</th>
                                                <th style="text-align:center;">Cohort</th>
                                                <th style="text-align:center;">Age</th>
                                                <th style="text-align:center;">Gender</th>
                                                <th style="text-align:center;">Ethnicity</th>
                                                <th style="text-align:center;">Disability</th>
                                                <th style="text-align:center;">Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $learners = $scdb->get_results(
                                                "SELECT
                                                    leads.ID,
                                                    leads.firstName,
                                                    leads.lastName,
                                                    leads.dob,
                                                    leads.status,
                                                    status.status AS statusName,
                                                    course_cohorts.cohortNumber AS cohort,
                                                    course_cohorts.ID AS cohortID,
                                                    MAX(cohort_aims.end_date) AS end_date,
                                                    onboarding_contact_details.gender,
                                                    onboarding_equal_opportunities.ethnicity,
                                                    onboarding_health_problems.healthProblemID,
                                                    ilr_ethnicity.fe_display AS ethnicity,
                                                    ilr_LDDCat.fe_display AS disability
                                                FROM
                                                    leads
                                                LEFT JOIN status ON leads.status = status.ID
                                                LEFT JOIN learner_courses ON leads.ID = learner_courses.learnerID
                                                LEFT JOIN courses ON learner_courses.courseID = courses.ID
                                                LEFT JOIN course_cohorts ON learner_courses.cohortID = course_cohorts.ID
                                                LEFT JOIN cohort_aims ON course_cohorts.ID = cohort_aims.cohortID
                                                LEFT JOIN onboarding_contact_details ON leads.ID = onboarding_contact_details.leadID
                                                LEFT JOIN onboarding_equal_opportunities ON leads.ID = onboarding_equal_opportunities.leadID
                                                LEFT JOIN onboarding_health_problems ON leads.ID = onboarding_health_problems.leadID
                                                LEFT JOIN onboarding_unemployed ON leads.ID = onboarding_unemployed.leadID
                                                LEFT JOIN ilr_ethnicity ON onboarding_equal_opportunities.ethnicity = ilr_ethnicity.code
                                                LEFT JOIN ilr_LDDCat ON onboarding_health_problems.healthProblemID = ilr_LDDCat.code
                                                LEFT JOIN funders ON funders.ID = course_cohorts.sof
                                                " . $where_filter . " AND course_cohorts.active = 1 AND courses.active = 1
                                                GROUP BY
                                                    leads.ID
                                                ORDER BY
                                                    leads.ID DESC;"
                                            );
                                            $lead_array = [];
                                            foreach ($learners as $learner) {
                                                $dob = new DateTime($learner->dob);
                                                $today = new DateTime("now");
                                                $age = $today->diff($dob);
                                                $lead_array[] = $learner->ID;
                                            ?>
                                                <tr>
                                                    <td>
                                                        <?php echo $learner->firstName . " " . $learner->lastName; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $learner->statusName ? $learner->statusName : "New Expression of Interest"; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $learner->cohort ?
                                                            '<a href="view-cohort.php?cid=' . $learner->cohortID . '">' : ""; ?>
                                                        <?php echo $learner->cohort ? $learner->cohort : "N/A"; ?>
                                                        <?php echo $learner->cohort ? "</a>" : ""; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $age->y == 0 ? "N/A" : $age->y; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $learner->gender ? $learner->gender : "N/A"; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $learner->ethnicity ? $learner->ethnicity : "N/A"; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $learner->disability ? $learner->disability : "N/A"; ?>
                                                    </td>
                                                    <td>
                                                        <a href="get-learner.php?id=<?php echo $learner->ID; ?>&s=all"><i
                                                                class="fas fa-search fa-lg"></i></a>
                                                    </td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                $lead_array = implode(',', $lead_array);
                $allLearners = $scdb->get_var("SELECT COUNT(*) FROM leads WHERE ID IN (" . $lead_array . ")");
                $allLearners = number_format($allLearners, 0);
                $lcol = '';
                $sls = '';
                $lnum = '';
                $ecol = '';
                $els = '';
                $enum = '';
                $acol = '';
                $als = '';
                $anum = '';
                ?>
                <div class="dashboard-results">
                    <div class="row mt-2">
                        <div class="col-12 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title text-center">Learners by Prior Attainment</h4>
                                    <div class="row align-items-center export-pdf" id="prior_attainment">
                                        <div class="col-12 col-md-5">
                                            <div class="mt-5 dongraph">
                                                <canvas id="priorAttainment" height="400"></canvas>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 offset-md-1">
                                            <table class="table my-0 example">
                                                <thead style="background:#151d3f;">
                                                    <th>&nbsp;</th>
                                                    <th>Max Prior Attainment Level</th>
                                                    <th class="text-center">Count</th>
                                                    <th class="text-center">% of Learners</th>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $dpas = $scdb->get_results("SELECT * FROM ilr_PriorLevel");
                                                    foreach ($dpas as $dpa) {
                                                        $dlevel = $dpa->fe_display;

                                                        $dlcnt = $scdb->get_var("SELECT COUNT(*) FROM onboarding_prior_attainments WHERE leadID IN (" . $lead_array . ") AND maxLevel = '" . $dpa->code . "'");
                                                        if ($dlcnt >= 1) {
                                                            $sls = $sls . ', "' . $dlevel . '"';
                                                            $lnum = $lnum . ", " . $dlcnt;
                                                            if ($dpa->code == 1) {
                                                                $dccol = '#3dfbb2';
                                                            }
                                                            if ($dpa->code == 2) {
                                                                $dccol = '#8e367b';
                                                            }
                                                            if ($dpa->code == 3) {
                                                                $dccol = '#033f21';
                                                            }
                                                            if ($dpa->code == 4) {
                                                                $dccol = '#6a2216';
                                                            }
                                                            if ($dpa->code == 5) {
                                                                $dccol = '#636a4d';
                                                            }
                                                            if ($dpa->code == 6) {
                                                                $dccol = '#dbbda0';
                                                            }
                                                            if ($dpa->code == 7) {
                                                                $dccol = '#60b0ac';
                                                            }
                                                            if ($dpa->code == 8) {
                                                                $dccol = '#461753';
                                                            }
                                                            if ($dpa->code == 9) {
                                                                $dccol = '#0c80b6';
                                                            }
                                                            if ($dpa->code == 10) {
                                                                $dccol = '#f66e05';
                                                            }
                                                            if ($dpa->code == 97) {
                                                                $dccol = '#48827d';
                                                            }
                                                            if ($dpa->code == 98) {
                                                                $dccol = '#ad7eb1';
                                                            }
                                                            if ($dpa->code == 99) {
                                                                $dccol = '#b22929';
                                                            }
                                                            $lcol = $lcol . ', "' . $dccol . '"';
                                                    ?>
                                                            <tr>
                                                                <td style="background:<?php echo $dccol; ?>">&nbsp;</td>
                                                                <td>
                                                                    <?php echo $dlevel; ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php echo $dlcnt; ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php echo number_format(($dlcnt / $allLearners) * 100, 2); ?>%
                                                                </td>
                                                            </tr>
                                                    <?php }
                                                    }
                                                    $lcol = substr($lcol, 2);
                                                    $sls = substr($sls, 2);
                                                    $lnum = substr($lnum, 2);
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title text-center">Learners by Age</h4>
                                    <div class="row align-items-center export-pdf" id="age">
                                        <div class="col-12 col-md-5">
                                            <div class="mt-5 dongraph">
                                                <canvas id="learnerAge" height="400"></canvas>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 offset-md-1">
                                            <table class="table my-0 example">
                                                <thead style="background:#151d3f;">
                                                    <th>&nbsp;</th>
                                                    <th>Age</th>
                                                    <th class="text-center">Count</th>
                                                    <th class="text-center">% of Learners</th>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $ages = [
                                                        '19-24',
                                                        '25-49',
                                                        '50+',
                                                    ];
                                                    foreach ($ages as $age) {
                                                        switch ($age) {
                                                            case '19-24':
                                                                $where_age = " AND (TIMESTAMPDIFF(YEAR, leads.dob, CURDATE()) BETWEEN 19 AND 23)";
                                                                break;
                                                            case '25-49':
                                                                $where_age = " AND (TIMESTAMPDIFF(YEAR, leads.dob, CURDATE()) BETWEEN 24 AND 49)";
                                                                break;
                                                            case '50+':
                                                                $where_age = " AND (TIMESTAMPDIFF(YEAR, leads.dob, CURDATE()) BETWEEN 50 AND 200)";
                                                                break;
                                                            default:
                                                                $where_age = "";
                                                                break;
                                                        }
                                                        $ageCnt = $scdb->get_var("SELECT COUNT(*) FROM leads WHERE ID IN (" . $lead_array . ") " . $where_age . "");
                                                        if ($ageCnt >= 1) {
                                                            $als = $als . ', "' . $age . '"';
                                                            $anum = $anum . ", " . $ageCnt;
                                                            if ($age == '19-24') {
                                                                $accol = '#b22929';
                                                            }
                                                            if ($age == '25-49') {
                                                                $accol = '#f66e05';
                                                            }
                                                            if ($age == '50+') {
                                                                $accol = '#4bca38';
                                                            }
                                                            $acol = $acol . ', "' . $accol . '"';
                                                    ?>
                                                            <tr>
                                                                <td style=" background:<?php echo $accol; ?>">&nbsp;</td>
                                                                <td>
                                                                    <?php echo $age; ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php echo $ageCnt; ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php echo number_format(($ageCnt / $allLearners) * 100, 2); ?>%
                                                                </td>
                                                            </tr>
                                                    <?php }
                                                    }
                                                    $acol = substr($acol, 2);
                                                    $als = substr($als, 2);
                                                    $anum = substr($anum, 2);
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title text-center">Learners by Ethnicity</h4>
                                    <div class="row align-items-center export-pdf" id="ethnicity">
                                        <div class="col-12 col-md-5">
                                            <div class="mt-5 dongraph">
                                                <canvas id="learnerEthnicity" height="400"></canvas>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 offset-md-1">
                                            <table class="table my-0 example">
                                                <thead style="background:#151d3f;">
                                                    <th>&nbsp;</th>
                                                    <th>Max Prior Attainment Level</th>
                                                    <th class="text-center">Count</th>
                                                    <th class="text-center">% of Learners</th>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $dpas = $scdb->get_results("SELECT * FROM ilr_ethnicity");
                                                    foreach ($dpas as $dpa) {
                                                        $dlevel = $dpa->fe_display;

                                                        $dlcnt = $scdb->get_var("SELECT COUNT(*) FROM onboarding_equal_opportunities WHERE leadID IN (" . $lead_array . ") AND ethnicity = '" . $dpa->code . "'");
                                                        if ($dlcnt >= 1) {
                                                            $els = $els . ', "' . $dlevel . '"';
                                                            $enum = $enum . ", " . $dlcnt;
                                                            if ($dpa->code == 31) {
                                                                $dccol = '#b22929';
                                                            }
                                                            if ($dpa->code == 32) {
                                                                $dccol = '#8e367b';
                                                            }
                                                            if ($dpa->code == 33) {
                                                                $dccol = '#033f21';
                                                            }
                                                            if ($dpa->code == 34) {
                                                                $dccol = '#6a2216';
                                                            }
                                                            if ($dpa->code == 35) {
                                                                $dccol = '#636a4d';
                                                            }
                                                            if ($dpa->code == 36) {
                                                                $dccol = '#dbbda0';
                                                            }
                                                            if ($dpa->code == 37) {
                                                                $dccol = '#60b0ac';
                                                            }
                                                            if ($dpa->code == 38) {
                                                                $dccol = '#461753';
                                                            }
                                                            if ($dpa->code == 39) {
                                                                $dccol = '#0c80b6';
                                                            }
                                                            if ($dpa->code == 40) {
                                                                $dccol = '#f66e05';
                                                            }
                                                            if ($dpa->code == 41) {
                                                                $dccol = '#48827d';
                                                            }
                                                            if ($dpa->code == 42) {
                                                                $dccol = '#ad7eb1';
                                                            }
                                                            if ($dpa->code == 43) {
                                                                $dccol = '#4bca38';
                                                            }
                                                            if ($dpa->code == 44) {
                                                                $dccol = '#f4178c';
                                                            }
                                                            if ($dpa->code == 45) {
                                                                $dccol = '#a5c80a';
                                                            }
                                                            if ($dpa->code == 46) {
                                                                $dccol = '#902373';
                                                            }
                                                            if ($dpa->code == 47) {
                                                                $dccol = '#415155';
                                                            }
                                                            if ($dpa->code == 98) {
                                                                $dccol = '#6bcfd8';
                                                            }
                                                            if ($dpa->code == 99) {
                                                                $dccol = '#eecc60';
                                                            }
                                                            $ecol = $ecol . ', "' . $dccol . '"';
                                                    ?>
                                                            <tr>
                                                                <td style=" background:<?php echo $dccol; ?>">&nbsp;</td>
                                                                <td>
                                                                    <?php echo $dlevel; ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php echo $dlcnt; ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php echo number_format(($dlcnt / $allLearners) * 100, 2); ?>%
                                                                </td>
                                                            </tr>
                                                    <?php }
                                                    }
                                                    $ecol = substr($ecol, 2);
                                                    $els = substr($els, 2);
                                                    $enum = substr($enum, 2);
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title text-center">Learners by Gender Identity</h4>
                                    <div class="row align-items-center export-pdf" id="gender">
                                        <div class="col-12 col-md-5">
                                            <div class="mt-5 bargraph">
                                                <canvas id="learnerGender" height="400"></canvas>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 offset-md-1">
                                            <table class="table my-0 example">
                                                <thead style="background:#151d3f;">
                                                    <th>&nbsp;</th>
                                                    <th>Max Prior Attainment Level</th>
                                                    <th class="text-center">Count</th>
                                                    <th class="text-center">% of Learners</th>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $gpas = [
                                                        'M',
                                                        'F'
                                                    ];
                                                    foreach ($gpas as $gpa) {

                                                        if ($gpa == '' || $gpa == NULL) {
                                                            $glcnt = $scdb->get_var("SELECT COUNT(*) FROM onboarding_contact_details WHERE leadID IN (" . $lead_array . ") AND gender IS NOT NULL");
                                                        } else {
                                                            $glcnt = $scdb->get_var("SELECT COUNT(*) FROM onboarding_contact_details WHERE leadID IN (" . $lead_array . ") AND gender = '" . $gpa . "'");
                                                        }

                                                        if ($glcnt >= 1) {
                                                            $gls = $gls . ', "' . $gpa . '"';
                                                            $gnum = $gnum . ", " . $glcnt;
                                                            if ($gpa == 'M') {
                                                                $glevel = 'Male';
                                                                $gccol = '#7a90e5a3';
                                                            }
                                                            if ($gpa == 'F') {
                                                                $glevel = 'Female';
                                                                $gccol = '#e57ae4a3';
                                                            }
                                                            if ($gpa == 'Not Provided') {
                                                                $glevel = 'Not Provided';
                                                                $gccol = '#6363634a';
                                                            }
                                                            $gcol = $gcol . ', "' . $gccol . '"';
                                                    ?>
                                                            <tr>
                                                                <td style=" background:<?php echo $gccol; ?>">&nbsp;</td>
                                                                <td>
                                                                    <?php echo $glevel; ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php echo $glcnt; ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php echo number_format(($glcnt / $allLearners) * 100, 2); ?>%
                                                                </td>
                                                            </tr>
                                                    <?php }
                                                    }
                                                    $gcol = substr($gcol, 2);
                                                    $gls = substr($gls, 2);
                                                    $gnum = substr($gnum, 2);
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <?php include("inc/footer-text.php"); ?>
    </footer>
    </div>

    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <!--Wave Effects -->
    <script src="dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="dist/js/custom.min.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <script src="assets/node_modules/typeahead.js-master/dist/typeahead.bundle.min.js"></script>
    <script src="assets/node_modules/typeahead.js-master/typeahead.init.js"></script>
    <script src="dist/js/jquery.maskedinput.js"></script>
    <script type="text/javascript" src="dist/js/pages/gauge.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/3.0.1/jspdf.umd.min.js"></script>
    <!-- ============================================================== -->
    <!--morris JavaScript -->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script src="assets/node_modules/Chart.js/chartjs.init.js"></script>
    <script src="assets/node_modules/Chart.js/Chart.min.js"></script>
    <script src="assets/node_modules/sparkline/jquery.sparkline.min.js"></script>
    <script src="assets/node_modules/gauge/gauge.min.js"></script>
    <script>
        $(function() {
            $('#example').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25,
            });
        });
        $("#startDate").change(function() {
            if ($(this).val() == 'bespoke') {
                $("#bespoke_start_dates").removeClass('hidden');
            } else {
                $("#bespoke_start_dates").addClass('hidden');
            }
        });
        $("#date").change(function() {
            if ($(this).val() == 'bespoke') {
                $("#bespoke_dates").removeClass('hidden');
            } else {
                $("#bespoke_dates").addClass('hidden');
            }
        });
        $("#toggleView").click(function(e) {
            e.preventDefault();
            $('.table-results').toggle();
            $('.dashboard-results').toggle();

            if ($('.table-results').is(':visible')) {
                $(this).html('Show Dashboard');
            } else {
                $(this).html('Show Table');
            }
        });
    </script>
    <script>
        function exportToPDF(divId) {
            const container = document.getElementById(divId);

            Swal.fire({
                title: 'Generating PDF...',
                text: 'Please wait',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const currentDate = new Date().toISOString().slice(0, 10);
            const originalStyle = container.style.cssText;

            const opt = {
                margin: [10, 10, 10, 10],
                filename: `${divId}_Report_${currentDate}.pdf`,
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 3,
                    useCORS: true,
                    scrollX: 0,
                    scrollY: 0,
                    imageTimeout: 0,
                    logging: false,
                    removeContainer: true
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a3',
                    orientation: 'landscape'
                },
                pagebreak: {
                    mode: ['avoid-all', 'css', 'legacy']
                },
                onclone: function(clonedDoc) {
                    const clonedElement = clonedDoc.querySelector(`#${divId}`).closest('.table-responsive');
                    if (clonedElement) {
                        clonedElement.style.width = '100%';
                        clonedElement.style.maxWidth = 'none';
                        clonedElement.style.overflow = 'visible';

                        const table = clonedElement.querySelector('table');
                        if (table) {
                            table.style.width = '100%';
                            table.style.borderCollapse = 'collapse';
                            table.style.fontSize = '10px';
                            table.style.fontFamily = 'Arial, sans-serif';

                            const cells = table.querySelectorAll('td, th');
                            cells.forEach(cell => {
                                cell.style.height = 'auto';
                                cell.style.padding = '4px 6px';
                                cell.style.lineHeight = '1.3';
                                cell.style.whiteSpace = 'normal';
                                cell.style.border = '0.5px solid #ddd';
                            });

                            const headerCells = table.querySelectorAll('th');
                            headerCells.forEach(cell => {
                                cell.style.backgroundColor = '#f5f5f5';
                                cell.style.fontWeight = 'bold';
                            });
                        }
                    }
                }
            };

            html2pdf().set(opt).from(container).save()
                .then(() => {
                    container.style.cssText = originalStyle;
                    Swal.close();
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'PDF has been generated successfully',
                        timer: 2000
                    });
                })
                .catch(err => {
                    container.style.cssText = originalStyle;
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to generate PDF. Please try again.'
                    });
                    console.error('PDF generation failed:', err);
                });
        }


        $('.export-pdf').each(function() {
            const divId = $(this).attr('id'); // Get the ID of the div
            const $buttonContainer = $('<div>', {
                class: 'mb-3 mt-2'
            }).append(
                $('<button>', {
                    class: 'btn btn-danger mr-2 export-pdf-btn',
                    text: ' Export to PDF',
                    click: function() {
                        exportToPDF(divId); // Pass the div ID to exportToPDF function
                    }
                }).prepend($('<i>', {
                    class: 'far fa-file-pdf'
                }))
            );

            $(this).before($buttonContainer);
        });
    </script>
    <script>
        function downloadTableData(tableId, fileName) {
            //initialize empty data arrays
            var data = [];
            var headers = [];

            //iterate over each table header and trim text + push to array
            $('#' + tableId + ' thead th').each(function() {
                headers.push($(this).text().trim());
            });
            data.push(headers);

            //use DataTables API to get all rows
            var table = $('#' + tableId).DataTable();
            table.rows().every(function() {
                var rowData = [];
                //iterate over each cell in a row, trim the text and add it to the row data array
                $(this.node()).find('td').each(function() {
                    rowData.push($(this).text().trim());
                });
                data.push(rowData);
            });

            $.ajax({
                type: "POST",
                url: "export-csv.php",
                contentType: "application/json",
                //send data as JSON
                data: JSON.stringify({
                    data: data
                }),
                success: function(response) {
                    //create a Blob object representing the data as a CSV file
                    var blob = new Blob([response], {
                        type: 'text/csv'
                    });
                    //create a URL for the blob object
                    var downloadUrl = URL.createObjectURL(blob);
                    //create a temp anchor element
                    var a = document.createElement("a");
                    a.href = downloadUrl; //set the href of the anchor to the blob URL
                    a.download = fileName; //set the default download file name
                    document.body.appendChild(a); //append the anchor to the body
                    a.click(); //click the anchor to trigger the download
                    a.remove(); //remove the anchor from the body
                },
                error: function(xhr, status, error) {
                    console.error(fileName + ' Export failed:', error);
                }
            });
        }


        $('#download-data').click(function() {
            downloadTableData('example', 'learner_data.csv');
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Pie chart
            new Chart(document.getElementById("priorAttainment"), {
                type: "pie",
                data: {
                    labels: [<?php echo $sls; ?>],
                    datasets: [{
                        data: [<?php echo $lnum; ?>],
                        backgroundColor: [<?php echo $lcol; ?>],
                        borderColor: "transparent"
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    legend: {

                        display: false,
                        position: "right",
                    }
                }
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            new Chart(document.getElementById("learnerEthnicity"), {
                type: "bubble",
                data: {
                    datasets: [{
                        label: "Ethnicity Distribution",
                        data: [<?php echo $enum; ?>].map((value, i) => ({
                            x: i,
                            y: value,
                            r: value * 2 // Radius proportional to value
                        })),
                        backgroundColor: [<?php echo $ecol; ?>],
                        borderColor: "transparent"
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            display: false
                        },
                        y: {
                            beginAtZero: true
                        }
                    },
                    legend: {
                        display: false
                    },
                    tooltips: {
                        callbacks: {
                            label: function(tooltipItem, data) {
                                const labels = [<?php echo $els; ?>];
                                return labels[tooltipItem.index] + ': ' + tooltipItem.yLabel;
                            }
                        }
                    }
                }
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Doughnut chart
            new Chart(document.getElementById("learnerAge"), {
                type: "doughnut",
                data: {
                    labels: [<?php echo $als; ?>],
                    datasets: [{
                        data: [<?php echo $anum; ?>],
                        backgroundColor: [<?php echo $acol; ?>],
                        borderColor: "transparent"
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    cutoutPercentage: 65,
                    legend: {
                        display: false,
                        position: "right",
                    }
                }
            });
        });
        document.addEventListener("DOMContentLoaded", function() {
            // Bar chart
            new Chart(document.getElementById("learnerGender"), {
                type: "bar",
                data: {
                    labels: [<?php echo $gls; ?>],
                    datasets: [{
                        data: [<?php echo $gnum; ?>],
                        backgroundColor: [<?php echo $gcol; ?>],
                        borderColor: "transparent"
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    cutoutPercentage: 65,
                    legend: {
                        display: false,
                        position: "right",
                    }
                }
            });
        });
    </script>
</body>