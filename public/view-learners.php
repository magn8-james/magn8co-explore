<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

if (isset($_GET['s']))
{
    if($_GET['s'] != 'contacted')
    {
        $s = intval($_GET['s']);
    }
    else
    {
        $s = 'contacted';
    }
}
$d = isset($_GET['d']) ? $_GET['d'] : 'all';
$selectedType = isset($_GET['courseType']) ? $_GET['courseType'] : 'all';
$selectedUser = isset($_GET['user']) ? $_GET['user'] : 'all';
$selectedStatus = isset($_GET['status']) ? $_GET['status'] : 'all';
$selectedPostcode = isset($_GET['postcode']) ? $_GET['postcode'] : '';
$selectedArea = isset($_GET['area']) ? $_GET['area'] : 'all';
$selectedSource = isset($_GET['source']) ? $_GET['source'] : 'all';
$statusSource = isset($_GET['ss']) ? $_GET['ss'] : 'l';

$filters = '?s=' . $s . '&courseType=' . $selectedType . '&user=' . $selectedUser . '&status=' . $selectedStatus . '&postcode=' . $selectedPostcode . '&area=' . $selectedArea . '&source=' . $selectedSource;

$today = date('Y-m-d');
$day2 = date('Y-m-d', strtotime($today . "-1 day"));
$day7 = date('Y-m-d', strtotime($today . "-6 days"));
$day8 = date('Y-m-d', strtotime($today . "-7 days"));
$day14 = date('Y-m-d', strtotime($today . "-13 days"));
$day15 = date('Y-m-d', strtotime($today . "-14 days"));
$day21 = date('Y-m-d', strtotime($today . "-20 days"));
$day22 = date('Y-m-d', strtotime($today . "-21 days"));
$day28 = date('Y-m-d', strtotime($today . "-27 days"));

if ($s == 0 && $s != 'contacted') {
    header('Location: all-status-report.php');
    exit;
}

if ($s != 'contacted')
{
    if ($statusSource == 'l')
    {
        $where = "WHERE l.status = '" . $s . "'";    
    }
    else
    {
        $where = "WHERE lc.lcStatus = '" . $s . "'";
    }
}
else
{
    $where = "WHERE l.status IN (63, 64, 65, 66, 67)";
}

if ($selectedType != "all" && $selectedType != "na") {
    $where .= " AND l.courseChosen = '" . $scdb->escape($selectedType) . "'";
} else if ($selectedType == "na") {
    $where .= " AND l.courseChosen IS NULL";
} else {
    $where .= "";
}

if ($selectedUser != 'all' && $selectedUser != 'na') {
    $where .= " AND l.resourceID = '" . intval($selectedUser) . "'";
} else if ($selectedUser == 'na') {
    $where .= " AND l.resourceID = 0";
} else {
    $where .= "";
}

if (!empty($selectedPostcode)) {
    if ($selectedPostcode == 'no_postcode') {
        $where .= " AND (l.postcode IS NULL OR l.postcode = '')";
    } else {
        $selectedPostcodeNormalized = strtoupper(str_replace(' ', '', $selectedPostcode));
        $selectedPostcodeEscaped = $scdb->escape($selectedPostcodeNormalized);

        if (substr($selectedPostcodeEscaped, -4) === '*NUM') {
            $postcodePrefix = substr($selectedPostcodeEscaped, 0, -4);
            $where .= " AND REPLACE(UPPER(l.postcode), ' ', '') REGEXP '^" . $postcodePrefix . "[0-9]'";
        } elseif (substr($selectedPostcodeEscaped, -1) === '*') {
            $postcodePrefix = substr($selectedPostcodeEscaped, 0, -1);
            $where .= " AND REPLACE(UPPER(l.postcode), ' ', '') LIKE '" . $postcodePrefix . "%'";
        } else {
            $where .= " AND REPLACE(UPPER(l.postcode), ' ', '') = '" . $selectedPostcodeEscaped . "'";
        }
    }
}


if ($selectedArea != "all" && $selectedArea != "na") {
    $where .= " AND l.learnerLocation = '" . $scdb->escape($selectedArea) . "'";
} else if ($selectedArea == "na") {
    $where .= " AND l.learnerLocation IS NULL";
} else {
    $where .= "";
}

if ($selectedSource != 'all' && $selectedSource != 'na')
{
    $whereSource = "AND l.sourceID = '" . $selectedSource . "'";
}
else if ($selectedSource == 'na')
{
    $whereSource = " AND (l.sourceID IS NULL OR l.sourceID = 0)";
}

if (isset($aul) && $aul == 17) {
    $where .= " AND l.uploaderID = '" . $auid . "'";
}

if (isset($aul) && $aul == 18) {
    $where .= " AND l.sourceID = 34";
}

if ($d == 'all') {
    $and_date = '';
} elseif ($d == 1) {
    $and_date = " AND ((l.statusUpdate = '" . $today . "') OR (lc.lcStatusUpdate = '" . $today . "'))";
} elseif ($d == 2) {
    $and_date = " AND (((l.statusUpdate <= '" . $day2 . "') AND (l.statusUpdate >= '" . $day7 . "')) OR ((lc.lcStatusUpdate <= '" . $day2 . "') AND (lc.lcStatusUpdate >= '" . $day7 . "')))";
} elseif ($d == 8) {
    $and_date = " AND (((l.statusUpdate <= '" . $day8 . "') AND (l.statusUpdate >= '" . $day14 . "')) OR ((lc.lcStatusUpdate <= '" . $day8 . "') AND (lc.lcStatusUpdate >= '" . $day14 . "')))";
} elseif ($d == 15) {
    $and_date = " AND (((l.statusUpdate <= '" . $day15 . "') AND (l.statusUpdate >= '" . $day21 . "')) OR ((lc.lcStatusUpdate <= '" . $day15 . "') AND (lc.lcStatusUpdate >= '" . $day21 . "')))";
} elseif ($d == 22) {
    $and_date = " AND (((l.statusUpdate <= '" . $day22 . "') AND (l.statusUpdate >= '" . $day28 . "')) OR ((lc.lcStatusUpdate <= '" . $day22 . "') AND (lc.lcStatusUpdate >= '" . $day28 . "')))";
} elseif ($d == 29) {
    $and_date = " AND ((l.statusUpdate < '" . $day28 . "') OR (lc.lcStatusUpdate < '" . $day28 . "'))";
}

if ($s != 'contacted')
{
    if ($statusSource == 'm' || $statusSource == 'l')
    {
        $statusName = $scdb->get_var("SELECT status FROM status WHERE ID = '" . $s . "';");
    }
    else
    {
        $statusName = $scdb->get_var("SELECT status FROM learner_course_statuses WHERE ID = '" . $s . "';");
    }
}
else
{
    $statusName = 'Contacted';
}

$full_where_clause = $where . $and_date;

get_header_top();
?>

<!-- INSERT PAGE DEPENDENT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->

    <?php get_header_end(); ?>

    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">View Learners</p>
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
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600"><b>View Learners in <?php echo $statusName; ?></b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="all-status-report.php<?php echo $filters; ?>">All Status Report</a></li>
                                <li class="breadcrumb-item active">Learners by Status</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->

                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <button id="download-data" class="btn btn-info btn-md">Export Data</button>
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>System Identifier</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <?php
                                                    if ($s == 'contacted')
                                                    {
                                                ?>
                                                        <th>Status</th>
                                                <?php
                                                    }
                                                ?>
                                                <th>Age</th>
                                                <th>Tel</th>
                                                <th>Postcode</th>
                                                <th>Area</th>
                                                <th>Date Added</th>
                                                <?php /* don't use sources
                                           <th>Source</th>
                                           */ ?>
                                                <th>Course</th>
                                                <th>Owner</th>
                                                <th>Last Update</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $apps = $scdb->get_results("
                                                SELECT
                                                    l.status,
                                                    l.sourceID,
                                                    l.statusUpdate,
                                                    lc.lcStatusUpdate,
                                                    l.resourceID,
                                                    l.dateAdded,
                                                    CONCAT(TRIM(l.firstName), ' ', TRIM(l.lastName)) AS `fullName`,
                                                    l.emailAddress,
                                                    l.dob,
                                                    l.tel,
                                                    l.postcode,
                                                    l.learnerLocation,
                                                    l.ID,
                                                    ci.name 
                                                FROM leads AS l
                                                LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
                                                LEFT JOIN course_interests AS ci ON l.courseChosen = ci.ID
                                                $full_where_clause AND l.active = 1
                                                GROUP BY l.ID
                                            ");

                                            foreach ($apps as $app) {
                                                if ($statusSource == 'm' || $s == 'contacted')
                                                {
                                                    $status = $scdb->get_var("SELECT status FROM status WHERE ID = '" . $app->status . "';");
                                                }

                                                $source = $scdb->get_row("SELECT * FROM lead_sources WHERE ID = '" . $app->sourceID . "'", ARRAY_A);

                                                if ($app->statusUpdate > '2000-12-12')
                                                {
                                                    $ud = date('d-m-Y \a\t H:i', strtotime($app->statusUpdate));
                                                }
                                                else if (strtotime($app->lcStatusUpdate) > '2000-12-12')
                                                {
                                                    $ud = date('d-m-Y \a\t H:i', $app->lcStatusUpdate);
                                                }
                                                else
                                                {
                                                    $ud = '';
                                                }

                                                $owner = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $app->resourceID . "';");
                                                $owner = $owner ? $owner->firstName . " " . $owner->lastName : "Not Assigned";

                                                if (!empty($app->dateAdded) && $app->dateAdded != '0000-00-00 00:00:00') {
                                                    $dateAddedFormatted = date('d-m-Y', strtotime($app->dateAdded));
                                                } else {
                                                    $dateAddedFormatted = '';
                                                }
                                            ?>
                                                <tr>
                                                    <td><?php echo $app->ID; ?></td>
                                                    <td>
                                                        <?php echo stripslashes($app->fullName); ?>
                                                    </td>
                                                    <td>
                                                        <?php echo stripslashes($app->emailAddress); ?>
                                                    </td>
                                                    <?php
                                                        if ($s == 'contacted')
                                                        {
                                                    ?>
                                                            <td><?php echo $status; ?></td>
                                                    <?php
                                                        }
                                                    ?>
                                                    <td>
                                                        <?php
                                                            $dob = new DateTime($app->dob);
                                                            $now = new DateTime();
                                                            $age = $now->diff($dob);
                                                            if ($app->dob != "0000-00-00") {
                                                                echo $age->y;
                                                            } else {
                                                                echo "Not Provided";
                                                            }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $app->tel; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $app->postcode; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $app->learnerLocation; ?>
                                                    </td>
                                                    <td data-order="<?php echo strtotime($dateAddedFormatted) ?>">
                                                        <?php echo $dateAddedFormatted; ?>
                                                    </td>
                                                    <?php /* don't use sources
                                               <td>
                                                   <?php echo $source['source']; ?>
                                               </td>
                                               */ ?>
                                                    <td>
                                                        <?php echo $app->name; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $owner; ?>
                                                    </td>
                                                    <td data-order="<?php echo strtotime($ud) ?>">
                                                        <?php echo $ud; ?>
                                                    </td>
                                                    <td align="center"><a href="get-learner.php?id=<?php echo $app->ID; ?>"
                                                            title="view profile"><i class="fas fa-search fa-lg"></i></a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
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
    <!-- DataTables JavaScript -->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script>
        $(document).ready(function() {

            //initialize DataTable
            var table = $('#example').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25
            });
            //click event on download data button
            $('#download-data').click(function() {
                //initialize empty data arrays
                var data = [];
                var headers = [];

                //iterate over each table header and trim text + push to array
                $('#example thead th').each(function() {
                    headers.push($(this).text().trim());
                });
                data.push(headers);

                //use DataTables API to get all rows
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
                        a.download =
                            "exported_data.csv"; //set the default download file name
                        document.body.appendChild(a); //append the anchor to the body
                        a.click(); //click the anchor to trigger the download
                        a.remove(); //remove the anchor from the body
                    },
                    error: function(xhr, status, error) {
                        console.error('Export failed:', error);
                    }
                });
            });
        });
    </script>
</body>

</html>