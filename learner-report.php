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
$unemployed = isset($_POST['unemployed']) ? $_POST['unemployed'] : "any";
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
$where_unemployed = '';

// Date Filter
$fd = '2022-01-01';
$td = date('Y-m-d');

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
        $tm = date('Y-m', strtotime("$startMonth -$startDate months"));
        $where_start_date = " AND cohort_aims.start_date LIKE '%$tm%'";
        break;
}

// End Date Filter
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
        $tm = date('Y-m', strtotime("$startMonth -$date months"));
        $where_date = " AND cohort_aims.end_date LIKE '%$tm%'";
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
if ($status != "any") {
    $where_status = " AND leads.status = '" . $status . "'";
}

// Cohort Filter
if (($cohort != "any") && ($cohort != "all")) {
    $where_cohort = " AND learner_courses.cohortID = '" . $cohort . "'";
} elseif ($cohort == "all") {
    $searchCohorts = $scdb->get_results("SELECT cc.ID FROM course_cohorts cc LEFT JOIN courses c ON cc.courseID = c.ID WHERE c.active = 1");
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

// Unemployment Filter
if ($unemployed != "any") {
    $where_unemployed = " AND onboarding_unemployed.unemploymentLength = '" . $unemployed . "'";
}

// Combine all filters
$where_filter = 'WHERE 1=1';
$where_filter .= $where_start_date . $where_date . $where_age . $where_gender . $where_ethnicity . $where_disability . $where_status . $where_cohort . $where_source . $where_funder . $where_unemployed;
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
            <p class="loader__label">Learner Report</p>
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
                        <h2 class="text-themecolor w600"><b>Learner Report</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Learner Report</li>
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
                                        <div class="col">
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
                                        <div class="col">
                                            <label for="cohort" class="control-label mb-0">Cohort Name</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-user"></i></span></div>
                                                <select name="cohort" class="form-control">
                                                    <option value="any" <?php echo $cohort == "any" ? "selected" : null; ?>>-- please select --</option>
                                                    <option value="all" <?php echo $cohort == "all" ? "selected" : null; ?>>-- Select All w/ Record --</option>
                                                    <optgroup label="active">
                                                        <?php
                                                        $cohorts = $scdb->get_results("SELECT * FROM course_cohorts ORDER BY cohortNumber ASC;");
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
                                                        $cohorts = $scdb->get_results("SELECT * FROM course_cohorts ORDER BY cohortNumber ASC;");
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
                                            <label for="leadSources" class="control-label mb-0">Lead Sources
                                            </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-arrow-circle-down"></i></span></div>
                                                <select name="leadSources" class="form-control">
                                                    <option value="any" <?php echo $source == "any" ? "selected" : ""; ?>>-- please select --</option>
                                                    <option value="all" <?php echo $source == "all" ? "selected" : null; ?>>-- Select All w/ Record --</option>
                                                    <optgroup label="Sources">
                                                        <?php
                                                        $sources = $scdb->get_results("SELECT * FROM lead_sources WHERE active = 1 ORDER BY source ASC");
                                                        foreach ($sources as $s) { ?>
                                                            <option value="<?php echo $s->ID ?>" <?php echo $source == $s->ID ? "selected" : ""; ?>><?php echo $s->source; ?></option>
                                                        <?php }
                                                        ?>
                                                    </optgroup>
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
                                        <div class="col-3">
                                            <label for="unemployed" class="control-label mb-0">Length of Unemployment</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-clock"></i></span></div>
                                                <select name="unemployed" class="form-control">
                                                    <option value="any" <?php echo $unemployed == "any" ? "selected" : null; ?>>-- please select --</option>
                                                    <?php
                                                    $unemployment = $scdb->get_results("SELECT * FROM ilr_ESMType_LOU ORDER BY code ASC");
                                                    foreach ($unemployment as $unemploy) {
                                                    ?>
                                                        <option value="<?php echo $unemploy->code; ?>" <?php echo $unemployed == $unemploy->code ? 'selected' : ''; ?>><?php echo $unemploy->be_display; ?></option>
                                                    <?php }
                                                    ?>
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
                                                    <optgroup label="Month by Month">
                                                        <?php
                                                        $j = 0;
                                                        $jm = date('Y-m', strtotime($startMonth));
                                                        while ($j <= 3) {
                                                            $jumpmonth = date('M Y', strtotime($jm)); ?>
                                                            <option value="<?php echo $j; ?>" <?php if ($startDate == $j && $startDate != 'any' && $startDate != 'bespoke' && $startDate != 'today' && $startDate != 'wtd' && $startDate != 'mtd' && $startDate != 'ytd' && $startDate != 'cablw') { ?>selected
                                                                <?php } ?>>
                                                                <?php echo $jumpmonth; ?>
                                                            </option>
                                                        <?
                                                            $j++;
                                                            $jm = date('Y-m', strtotime($startmonth . "-$j months"));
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
                                                    <optgroup label="Month by Month">
                                                        <?php
                                                        $j = 0;
                                                        $jm = date('Y-m', strtotime($startMonth));
                                                        while ($j <= 3) {
                                                            $jumpmonth = date('M Y', strtotime($jm)); ?>
                                                            <option value="<?php echo $j; ?>" <?php if ($date == $j && $date != 'any' && $date != 'bespoke' && $date != 'today' && $date != 'wtd' && $date != 'mtd' && $date != 'ytd' && $date != 'cablw') { ?>selected
                                                                <?php } ?>>
                                                                <?php echo $jumpmonth; ?>
                                                            </option>
                                                        <?
                                                            $j++;
                                                            $jm = date('Y-m', strtotime($startmonth . "-$j months"));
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
                                        <div class="col-2 d-flex justify-content-end">
                                            <button type="submit" id="filter" name="filter" value="filter"
                                                class="btn btn-md btn-info btn-block">
                                                Filter</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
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
                                                LEFT JOIN course_cohorts ON learner_courses.cohortID = course_cohorts.ID
                                                LEFT JOIN cohort_aims ON course_cohorts.ID = cohort_aims.cohortID
                                                LEFT JOIN onboarding_contact_details ON leads.ID = onboarding_contact_details.leadID
                                                LEFT JOIN onboarding_equal_opportunities ON leads.ID = onboarding_equal_opportunities.leadID
                                                LEFT JOIN onboarding_health_problems ON leads.ID = onboarding_health_problems.leadID
                                                LEFT JOIN onboarding_unemployed ON leads.ID = onboarding_unemployed.leadID
                                                LEFT JOIN ilr_ethnicity ON onboarding_equal_opportunities.ethnicity = ilr_ethnicity.code
                                                LEFT JOIN ilr_LDDCat ON onboarding_health_problems.healthProblemID = ilr_LDDCat.code
                                                LEFT JOIN funders ON funders.ID = course_cohorts.sof
                                                " . $where_filter . " AND learner_courses.active = 1
                                                GROUP BY
                                                    leads.ID
                                                ORDER BY
                                                    leads.ID DESC;"
                                            );
                                            foreach ($learners as $learner) {
                                                $dob = new DateTime($learner->dob);
                                                $today = new DateTime("now");
                                                $age = $today->diff($dob);
                                            ?>
                                                <tr>
                                                    <td>
                                                        <?php echo $learner->firstName . " " . $learner->lastName; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $learner->statusName; ?>
                                                    </td>
                                                    <td>
                                                        <a href="view-cohort.php?cid=<?php echo $learner->cohortID ?>">
                                                            <?php echo $learner->cohort; ?>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <?php echo $age->y == 0 ? "N/A" : $age->y; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $learner->gender; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $learner->ethnicity; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $learner->disability; ?>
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
    </script>
    <script>
        new Chart(document.getElementById("learnerChart"), {
            "type": "bar",
            "data": {
                "labels": [
                    <?php echo $chartLabels; ?>
                ],
                "datasets": [{
                    "label": " Learners",
                    "data": [
                        <?php echo $chartValues; ?>
                    ],
                    "fill": false,
                    "backgroundColor": [
                        <?php echo $chartColour; ?>
                    ],
                    "hoverBackgroundColor": [
                        <?php echo $chartHover; ?>
                    ],
                    "borderWidth": 0
                }]
            },
            options: {
                maintainAspectRatio: false,
                legend: {
                    display: false
                },
                scales: {
                    yAxes: [{
                        gridLines: {
                            display: true
                        },
                        stacked: false,
                        ticks: {
                            fontColor: "#4ec4e0",
                            stepSize: 1,
                            beginAtZero: true
                        }
                    }],
                    xAxes: [{
                        stacked: false,
                        ticks: {
                            fontColor: "#4ec4e0",
                            autoSkip: false
                        },
                        gridLines: {
                            color: "transparent"
                        }
                    }]
                }
            }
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
</body>