<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$selectedDate = isset($_POST['date']) ? $_POST['date'] : 'wtd';
$selectedArea = isset($_POST['area']) ? $_POST['area'] : 'all';
$selectedType = isset($_POST['courseType']) ? $_POST['courseType'] : 'all';
$selectedAssigned = isset($_POST['assigned']) ? $_POST['assigned'] : 'all';

if ($selectedDate == "bespoke")
{
    $startDate = isset($_POST['startDate']) ? $_POST['startDate'] : 0;
    $endDate = isset($_POST['endDate']) ? $_POST['endDate'] : 0;
}
else
{
    $startDate = 0;
    $endDate = 0;
}

if ($selectedDate == 'all') 
{
    $where_date = " WHERE dateAdded >= '2022-09-26'";
} 
elseif ($selectedDate == 'bespoke') 
{
    $where_date = " WHERE (dateAdded >= '" . $startDate . " 00:00:01' AND dateAdded <= '" . $endDate . " 23:59:59')";
} 
elseif ($selectedDate == 'wtd') 
{
    $title = "Week to Date";
    $day = date('D');
    if ($day == 'Mon') 
    {
        $from_date = date('Y-m-d');
    } 
    else 
    {
        $from_date = date('Y-m-d', strtotime("last monday"));
    }
    $to_date = date('Y-m-d');
    $where_date = " WHERE (dateAdded >= '" . $from_date . " 00:00:01' AND dateAdded <= '" . $to_date . " 23:59:59')";
} 
elseif ($selectedDate == 'mtd')
{
    $title = "Month to Date";
    $from_date = date('Y-m-01');
    $where_date = " WHERE (dateAdded >= '" . $from_date . " 00:00:01')";
}
elseif ($selectedDate == 'ytd')
{
    $title = "Year to Date";
    $from_date = date('Y-01-01');
    $where_date = " WHERE (dateAdded >= '" . $from_date . " 00:00:01')";
} 
else 
{
    $tm = date('Y-m', strtotime("today -$selectedDate months"));
    $where_date = " WHERE dateAdded LIKE '%" . $tm . "%'";
}

if ($selectedArea != "all")
{
    $whereArea = " AND learnerLocation = '" . $selectedArea . "'";
}
else
{
    $whereArea = "";
}

if ($selectedType != "all")
{
    $whereType = " AND courseChosen = '" . $selectedType . "'";
}
else
{
    $whereType = "";
}

if ($selectedAssigned != "all")
{
    $whereAssigned = " AND resourceID = '" . $selectedAssigned . "'";
}
else
{
    $whereAssigned = "";
}

get_header_top();
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Web Lead Report</p>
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
                    <!--- BREADCRUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600"><b>Web Lead Report</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="new-web-leads-report.php">Home</a></li>
                                <li class="breadcrumb-item active">Web Lead Report</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <form method="POST" class="row" style="align-items:flex-end;">
                    <div class="col-12 <?php echo $selectedDate != "bespoke" ? "col-md-3" : "col-md-2"; ?>" id="areaSelectContainer">
                        <h4 class="mt-3">Choose Area</h4>
                        <select class="form-control" name="area">
                            <option value="all" <?php echo $selectedArea == "all" ? "selected" : null; ?>>All Areas</option>
                            <?php
                                $areas = $scdb->get_results("SELECT * FROM web_leads_locations;");
                                foreach ($areas as $area) 
                                { 
                            ?>
                                    <option value="<?php echo $area->ID; ?>" <?php echo $selectedArea == $area->ID ? "selected" : null; ?>>
                                        <?php echo $area->name; ?>
                                    </option>
                            <?php 
                                } 
                            ?>
                        </select>
                    </div>
                    <div class="col-12 <?php echo $selectedDate != "bespoke" ? "col-md-3" : "col-md-2"; ?>" id="typeSelectContainer">
                        <h4 class="mt-3">Choose Course Type</h4>
                        <select class="form-control" name="courseType">
                            <option value="all" <?php echo $selectedType == "all" ? "selected" : null; ?>>All Types</option>
                            <?php
                                $types = $scdb->get_col("SELECT DISTINCT(courseChosen) FROM leads WHERE gravityFormLead = 1");
                                foreach ($types as $type) 
                                { 
                                    $courseInterest = $scdb->get_var("SELECT name FROM course_interests WHERE ID = '" . $type . "'");
                            ?>
                                    <option value="<?php echo $type; ?>" <?php echo $selectedType == $type ? "selected" : null; ?>>
                                        <?php echo $courseInterest; ?>
                                    </option>
                            <?php 
                                } 
                            ?>
                        </select>
                    </div>
                    <div class="col-12 <?php echo $selectedDate != "bespoke" ? "col-md-3" : "col-md-2"; ?>" id="assignedSelectContainer">
                        <h4 class="mt-3">Choose Assigned Learner Owner</h4>
                        <select class="form-control" name="assigned">
                            <option value="all" <?php echo $selectedAssigned == "all" ? "selected" : null; ?>>All Owners</option>
                            <?php
                                $allStaff = $scdb->get_results("SELECT * FROM admin_users;");
                                foreach ($allStaff as $staff) {
                                    ?>
                                    <option value="<?php echo $staff->userID; ?>" <?php echo $staff->userID == $selectedAssigned ? "selected" : null; ?>><?php echo $staff->firstName . " " . $staff->lastName; ?></option>
                                    <?php
                                }
                            ?>
                        </select>
                    </div>
                    <div class="col-12 <?php echo $selectedDate != "bespoke" ? "col-md-3" : "col-md-2"; ?>" id="dateSelectContainer">
                        <h4 class="mt-3">Choose Month</h4>
                        <select class="form-control" name="date" id="dateSelect">
                            <optgroup label="Predefined Search Dates">
                                <option value="wtd" <?php echo $selectedDate == 'wtd' ? "selected" : null; ?>>Week to Date</option>
                                <option value="mtd" <?php echo $selectedDate == 'mtd' ? "selected" : null; ?>>Month to Date</option>
                                <option value="ytd" <?php echo $selectedDate == 'ytd' ? "selected" : null; ?>>Year to Date</option>
                            </optgroup>
                            <optgroup label="Month by Month">
                                <?php
                                    $j = 0;
                                    $jm = date('Y-m', time());
                                    while ($j < 3) 
                                    {
                                        $jumpmonth = date('M Y', strtotime($jm));
                                ?>
                                        <option value="<?php echo $j; ?>" <?php echo $selectedDate == $j && is_numeric($selectedDate) ? "selected" : null; ?>>
                                            <?php echo $jumpmonth; ?>
                                        </option>
                                <?php
                                        $j++;
                                        $jm = date('Y-m', strtotime("today -$j months"));
                                    }
                                ?>
                            </optgroup>
                            <optgroup label="Date Picker">
                                <option value="bespoke" <?php echo $selectedDate == 'bespoke' ? "selected" : null; ?>>Bespoke Dates</option>
                            </optgroup>
                        </select>
                    </div>
                    <div class="col-12 col-md-2 <?php echo $selectedDate != "bespoke" ? "hidden" : null; ?>" id="startSelectContainer">
                        <h4 class="mt-3">Choose Start Date</h4>
                        <input type="date" class="form-control" name="startDate" value="<?php echo $startDate; ?>">
                    </div>
                    <div class="col-12 col-md-2 <?php echo $selectedDate != "bespoke" ? "hidden" : null; ?>" id="endSelectContainer">
                        <h4 class="mt-3">Choose End Date</h4>
                        <input type="date" class="form-control" name="endDate" value="<?php echo $endDate; ?>">
                    </div>
                    <div class="col-12 <?php echo $selectedDate != "bespoke" ? "col-md-3" : "col-md-2"; ?>" id="submitContainer">
                        <h4 class="mt-3"></h4>
                        <button type="submit" class="btn btn-success btn-block" name="filterReport" value="filterReport">Filter Report</button>
                    </div>
                </form>

                <script>
                    $("#dateSelect").change(function ()
                    {
                        if ($(this).val() == "bespoke")
                        {
                            $("#areaSelectContainer").removeClass("col-md-3");
                            $("#typeSelectContainer").removeClass("col-md-3");
                            $("#dateSelectContainer").removeClass("col-md-3");
                            $("#assignedSelectContainer").removeClass("col-md-3");
                            $("#submitContainer").removeClass("col-md-3");
                            
                            $("#areaSelectContainer").addClass("col-md-2");
                            $("#typeSelectContainer").addClass("col-md-2");
                            $("#dateSelectContainer").addClass("col-md-2");
                            $("#assignedSelectContainer").addClass("col-md-2");
                            $("#submitContainer").addClass("col-md-2");

                            $("#startSelectContainer").removeClass("hidden");
                            $("#endSelectContainer").removeClass("hidden");
                        }
                        else
                        {
                            $("#areaSelectContainer").addClass("col-md-3");
                            $("#typeSelectContainer").addClass("col-md-3");
                            $("#dateSelectContainer").addClass("col-md-3");
                            $("#assignedSelectContainer").addClass("col-md-3");
                            $("#submitContainer").addClass("col-md-3");
                            
                            $("#areaSelectContainer").removeClass("col-md-2");
                            $("#typeSelectContainer").removeClass("col-md-2");
                            $("#dateSelectContainer").removeClass("col-md-2");
                            $("#assignedSelectContainer").removeClass("col-md-2")
                            $("#submitContainer").removeClass("col-md-2");
                            
                            $("#startSelectContainer").addClass("hidden");
                            $("#endSelectContainer").addClass("hidden");
                        }
                    });
                </script>

                <!--- PAGE CONTENT --->
                <div class="card mt-3">
                    <div class="card-body">
                        <button id="download-data" class="btn btn-info btn-md">Export Data</button>
                        <div class="table-responsive">
                            <table id="example" class="table display table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Tel</th>
                                        <th>Location</th>
                                        <th>Course Interest</th>
                                        <th>Source</th>
                                        <th>Date Added</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                        $learners = $scdb->get_results("SELECT * FROM leads" . $where_date . $whereArea . $whereType . $whereAssigned . " AND gravityFormLead = 1;");
                                        // var_dump("SELECT * FROM leads" . $where_date . $whereArea . $whereType . $whereAssigned . " AND gravityFormLead = 1;");
                                        foreach ($learners as $learner) 
                                        {
                                            $leadSource = $scdb->get_var("SELECT utmSource FROM lead_tracking WHERE leadID = '" . $learner->ID . "';");
                                            $courseInterest = $scdb->get_var("SELECT name FROM course_interests WHERE ID = '" . $learner->courseChosen . "';");
                                            $location = $scdb->get_var("SELECT name FROM web_leads_locations WHERE ID = '" . $learner->learnerLocation . "';");
                                    ?>
                                            <tr>
                                                <td>
                                                    <a href="get-learner.php?id=<?php echo $learner->ID; ?>"><?php echo $learner->firstName . " " . $learner->lastName; ?></a>
                                                </td>
                                                <td>
                                                    <a href="mailto:<?php echo $learner->emailAddress; ?>" target="_blank">
                                                        <?php echo $learner->emailAddress; ?>
                                                    </a>
                                                </td>
                                                <td>
                                                    <?php echo $learner->tel; ?>
                                                </td>
                                                <td>
                                                    <?php echo $location; ?>
                                                </td>
                                                <td>
                                                    <?php echo $courseInterest; ?>
                                                </td>
                                                <td><?php echo $leadSource ?></td>
                                                <td data-order="<?php echo $learner->dateAdded; ?>">
                                                    <?php echo date('d-m-Y H:i', strtotime($learner->dateAdded)); ?>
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


    <style>
        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        .table th,
        .table td {
            padding: 12px;
            border-bottom: 1px solid #dee2e6;
        }

        .table tbody tr:nth-of-type(odd) {
            background-color: #f9f9f9;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f1f1;
        }

        .button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
        }

        .button:hover {
            background-color: #0056b3;
        }
    </style>



    <script>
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
    </script>

</body>

</html>