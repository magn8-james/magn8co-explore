<?php
include 'load.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

get_header_top();



function buildWhereClause($filters, $includeWhereKeyword = true)
{
    // Empty array to hold conditions for the SQL query
    $conditions = [];
    // Loop through each filter in the associative array
    foreach ($filters as $column => $filter) {
        // Check if the filter's value is set and not empty
        if (isset($filter['value']) && $filter['value'] !== null && $filter['value'] !== '') {
            // Store filter's value
            $value = $filter['value'];
            // Determine the type of SQL operator to use based on the operator specified in the filter
            switch ($filter['operator']) {
                case 'like':
                    $conditions[] = "$column LIKE '%" . addslashes($value) . "%'";
                    break;
                case 'range':
                    if (is_array($value) && count($value) == 2 && !empty($value[0]) && !empty($value[1])) {
                        $conditions[] = "$column BETWEEN '" . addslashes($value[0]) . "' AND '" . addslashes($value[1]) . "'";
                    }
                    break;
                case 'after':
                    $conditions[] = "$column >= '" . addslashes($value) . "'";
                    break;
                case 'before':
                    $conditions[] = "$column <= '" . addslashes($value) . "'";
                    break;
                case 'week_to_date':
                    $conditions[] = "$column BETWEEN '" . date('Y-m-d', strtotime('-1 week')) . "' AND '" . date('Y-m-d') . "'";
                    break;
                case 'month_to_date':
                    $conditions[] = "$column BETWEEN '" . date('Y-m-d', strtotime('-1 month')) . "' AND '" . date('Y-m-d') . "'";
                    break;
                case 'year_to_date':
                    $conditions[] = "$column BETWEEN '" . date('Y-m-d', strtotime('-1 year')) . "' AND '" . date('Y-m-d') . "'";
                    break;
                    // For default, assume an exact match is required
                default:
                    $conditions[] = "$column = '" . addslashes($value) . "'";
                    break;
            }
        }
    }

    // Construct the WHERE clause
    if (!empty($conditions)) {
        $whereClause = implode(" AND ", $conditions);
        if ($includeWhereKeyword) {
            return "WHERE " . $whereClause;
        } else {
            return " AND " . $whereClause;
        }
    } else {
        return $includeWhereKeyword ? "" : "";
    }
}



//read selected filters from GET parameters
$learnerOwnerFilter = isset($_GET['learnerOwnerFilter']) ? $_GET['learnerOwnerFilter'] : '';
$rejectedByFilter = isset($_GET['rejectedByFilter']) ? $_GET['rejectedByFilter'] : '';

//build filters array
$filters = [];

if (!empty($learnerOwnerFilter)) {
    $filters['lo.userID'] = [
        'operator' => '=',
        'value' => $learnerOwnerFilter
    ];
}

if (!empty($rejectedByFilter)) {
    $filters['ru.userID'] = [
        'operator' => '=',
        'value' => $rejectedByFilter
    ];
}


//generate additional WHERE conditions
$additionalWhereClause = buildWhereClause($filters, false);



$docs = $scdb->get_results("
    SELECT ld.*, 
        l.ID as learnerID, 
        l.firstName as learnerFirstName, 
        l.lastName as learnerLastName, 
        l.resourceID,
        cc.cohortNumber,
        rr.name as reasonName,
        lo.firstName as ownerFirstName, 
        lo.lastName as ownerLastName,
        ru.firstName as rejecterFirstName, 
        ru.lastName as rejecterLastName,
        (SELECT MIN(ca.start_date)
            FROM cohort_aims ca
            JOIN learner_courses lc ON ca.cohortID = lc.cohortID
            WHERE lc.learnerID = l.ID
        ) as minStartDate
    FROM learner_docs ld
    JOIN leads l ON l.ID = ld.leadID AND l.active = 1
    LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
    LEFT JOIN course_cohorts AS cc ON lc.cohortID = cc.ID
    LEFT JOIN rejection_reasons rr ON rr.ID = ld.rejectReason
    LEFT JOIN admin_users lo ON lo.userID = l.resourceID
    LEFT JOIN admin_users ru ON ru.userID = ld.rejectUser
    WHERE ld.checked = 2
    GROUP BY l.ID
");


//extract unique learner owners and rejected by users
$learnerOwners = [];
$rejectedByUsers = [];

foreach ($docs as $doc) {
    //learner Owners
    $ownerID = $doc->resourceID;
    $ownerName = $doc->ownerFirstName . ' ' . $doc->ownerLastName;
    if (!empty($ownerID)) {
        $learnerOwners[$ownerID] = $ownerName;
    }
    //rejected By users
    $rejectUserID = $doc->rejectUser;
    $rejectUserName = $doc->rejecterFirstName . ' ' . $doc->rejecterLastName;
    if (!empty($rejectUserID)) {
        $rejectedByUsers[$rejectUserID] = $rejectUserName;
    }
}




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
            <p class="loader__label">Rejection Report</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Rejection Report");
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">

                        <form method="get" action="">
                            <div class="row mb-3">
                                <!-- Learner Owner Filter -->
                                <div class="col-md-6">
                                    <label for="learnerOwnerFilter">Learner Owners</label>
                                    <select id="learnerOwnerFilter" name="learnerOwnerFilter" class="form-control">
                                        <option value="">All</option>
                                        <?php
                                        foreach ($learnerOwners as $ownerID => $ownerName) {
                                            $selected = ($learnerOwnerFilter == $ownerID) ? ' selected' : '';
                                            echo '<option value="' . $ownerID . '"' . $selected . '>' . htmlspecialchars($ownerName) . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <!-- Rejected By Filter -->
                                <div class="col-md-6">
                                    <label for="rejectedByFilter">Rejected By</label>
                                    <select id="rejectedByFilter" name="rejectedByFilter" class="form-control">
                                        <option value="">All</option>
                                        <?php
                                        foreach ($rejectedByUsers as $rejectUserID => $rejectUserName) {
                                            $selected = ($rejectedByFilter == $rejectUserID) ? ' selected' : '';
                                            echo '<option value="' . $rejectUserID . '"' . $selected . '>' . htmlspecialchars($rejectUserName) . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </form>

                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive mt-40">
                                    <button id="download-data" class="btn btn-info btn-md">Export Data</button>
                                    <table class="table display table-bordered table-striped" id="example">
                                        <thead>
                                            <tr>
                                                <th>Learner Name</th>
                                                <th>View Document</th>
                                                <th>Cohort ID</th>
                                                <th>Learner Owner</th>
                                                <th>Rejection Reason</th>
                                                <th>Additional Notes</th>
                                                <th>Start Date</th>
                                                <th>Rejected By</th>
                                                <th>Date Rejected</th>
                                                <!-- <th style="display: none;">Owner ID</th>
                                                <th style="display: none;">Rejected By ID</th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // $conditions =
                                            //     [
                                            //         'checked' => 2
                                            //     ];

                                            // $docs = simpleResults('learner_docs', $conditions);




                                            foreach ($docs as $doc) {
                                                //check if learner exists (learnerID should not be empty)
                                                if (!empty($doc->learnerID)) {
                                            ?>
                                                    <tr>
                                                        <td>
                                                            <a href="get-learner.php?id=<?php echo $doc->learnerID; ?>">
                                                                <?php echo $doc->learnerFirstName . ' ' . $doc->learnerLastName; ?>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <a href="javascript:void(0);" class="view-doc" data-doc-url="/uploaded_docs/<?php echo $doc->docName; ?>">
                                                                <?php echo $doc->displayName; ?>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <?php echo $doc->cohortNumber; ?>
                                                        </td>

                                                        <td data-owner-id="<?php echo $doc->resourceID; ?>">
                                                            <?php echo htmlspecialchars($doc->ownerFirstName . " " . $doc->ownerLastName); ?>
                                                        </td>

                                                        <td>
                                                            <?php echo $doc->reasonName; ?>
                                                        </td>
                                                        <td>
                                                            <?php echo $doc->notes; ?>
                                                        </td>
                                                        <td>
                                                            <?php echo date("jS M Y", strtotime($doc->minStartDate)); ?>
                                                        </td>
                                                        <td data-rejected-by-id="<?php echo $doc->rejectUser; ?>">
                                                            <?php echo htmlspecialchars($doc->rejecterFirstName . " " . $doc->rejecterLastName); ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            if (!empty($doc->dateRejected)) {
                                                                $formattedDate = date('jS M Y H:i', $doc->dateRejected);
                                                                echo $formattedDate;
                                                            } else {
                                                                echo "Document Rejected Before New Date Was Added";
                                                            }
                                                            ?>
                                                        </td>
                                                    </tr>
                                            <?php
                                                }
                                            }
                                            ?>

                                        </tbody>
                                    </table>
                                    <form id="exportForm" action="export_rejection_report.php" method="post"
                                        style="display: none;">
                                        <input type="hidden" name="filter_query"
                                            value="SELECT ID, firstName, lastName, expectedDocs, checkedDocs FROM leads WHERE docsComplete = '0';">
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <div class="modal fade" id="documentModal" tabindex="-1" role="dialog" aria-labelledby="documentModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content" style="border-radius: 10px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);">
                    <div class="modal-header" style="background-color: #211047; ">
                        <h2 class="modal-title text-white fw-bold" id="documentModalLabel">View Document</h2>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="height: 80vh; padding: 0;">
                        <iframe id="docFrame" src="" width="100%" height="100%" frameborder="0" style="border: none;"></iframe>
                    </div>
                    <div class="modal-footer" style="background-color: #211047;">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .modal-content {
                border-radius: 10px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            }

            .modal-header {
                background-color: #343a40;
                color: #fff;
            }

            .modal-footer {
                background-color: #f8f9fa;
            }

            .modal-xl {
                max-width: 90%;

            }

            .modal-body iframe {
                height: 100%;

            }
        </style>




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
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script>
        $(document).ready(function() {
            var table = $('#example').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25
            });

            //custom filtering function
            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    var learnerOwnerID = $('#learnerOwnerFilter').val();
                    var rejectedByID = $('#rejectedByFilter').val();

                    var ownerID = $(table.row(dataIndex).node()).find('td[data-owner-id]').data('owner-id');
                    var rejectedByUserID = $(table.row(dataIndex).node()).find('td[data-rejected-by-id]').data('rejected-by-id');

                    if ((learnerOwnerID === "" || ownerID == learnerOwnerID) &&
                        (rejectedByID === "" || rejectedByUserID == rejectedByID)) {
                        return true;
                    }
                    return false;
                }
            );

            //trigger filtering when selects change
            $('#learnerOwnerFilter, #rejectedByFilter').on('change', function() {
                table.draw();
            });



            // Existing code for modal functionality...
            $('.view-doc').on('click', function() {
                var docUrl = $(this).data('doc-url');
                $('#docFrame').attr('src', docUrl);
                $('#documentModal').modal('show');
            });



            // Clear the iframe when the modal is closed
            $('#documentModal').on('hidden.bs.modal', function() {
                $('#docFrame').attr('src', '');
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