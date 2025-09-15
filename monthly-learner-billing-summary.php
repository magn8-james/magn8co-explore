<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

function calculateMonthlyStats($data, $currentPrice, $increasedPrice, $increaseDate, $minLearners, $minAmount)
{
    $stats = array();

    foreach ($data as $row) {
        $key = $row->FirstMonth . ' - ' . $row->FirstYear;
        if (!isset($stats[$key])) {
            $stats[$key] = array(
                'date' => $key,
                'total_learners' => 0,
                'learnerIDs' => array(),
                'year' => $row->FirstYear,
                'month' => $row->FirstMonth
            );
        }
        $stats[$key]['total_learners']++;
        $stats[$key]['learnerIDs'][] = $row->learnerID;
    }

    // Sort by year and month
    uksort($stats, function ($a, $b) {
        $dateA = DateTime::createFromFormat('F - Y', $a);
        $dateB = DateTime::createFromFormat('F - Y', $b);
        return $dateA <=> $dateB;
    });

    return $stats;
}

//get the client settings 
$clientSettings = array(
    'currentPrice' => 5.0,
    'increasedPrice' => 6.25,
    'increaseDate' => '2025-07-03',
    'minLearners' => 200,
    'minAmount' => 1000
);




// "SELECT 
//     YEAR(NewReg) AS `FirstYear`, 
//     MONTHNAME(NewReg) AS `FirstMonth`, 
//     l.ID as `NewLearnersAdded`
// FROM (
//     SELECT MIN(regDate) AS `NewReg`, learnerID 
//     FROM cohort_aim_register 
//     WHERE attended != 'Unauthorised' 
//     GROUP BY learnerID
// ) AS `a` left join leads AS l ON a.learnerID = l.ID
// WHERE l.ID IS NOT NULL and l.ID != '' 
// AND ((YEAR(NewReg) ='2024' AND MONTH(NewReg) >=10) OR YEAR(NewReg) >='2025')
// GROUP BY YEAR(NewReg), MONTH(NewReg), l.ID 
// ORDER BY FirstYear, MONTH(NewReg) ASC";


$data = $scdb->get_results("SELECT 
    YEAR(NewReg) AS `FirstYear`, 
    MONTHNAME(NewReg) AS `FirstMonth`, 
    l.ID as `learnerID`
FROM (
    SELECT MIN(regDate) AS `NewReg`, learnerID 
    FROM cohort_aim_register 
    WHERE attended != 'Unauthorised' 
    GROUP BY learnerID
) AS `a` left join leads AS l ON a.learnerID = l.ID
WHERE l.ID IS NOT NULL and l.ID != '' 
AND ((YEAR(NewReg) ='2024' AND MONTH(NewReg) >=10) OR YEAR(NewReg) >='2025')
GROUP BY YEAR(NewReg), MONTH(NewReg), l.ID 
ORDER BY FirstYear, MONTH(NewReg) ASC");

$monthlyStats = calculateMonthlyStats(
    $data,
    $clientSettings['currentPrice'],
    $clientSettings['increasedPrice'],
    $clientSettings['increaseDate'],
    $clientSettings['minLearners'],
    $clientSettings['minAmount']
);





get_header_top(); ?>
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
            <p class="loader__label">Billing Summary</p>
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
                        <h2 class="text-themecolor w600"><b>Billing Summary</b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active">Billing Summary</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->

                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="enhanced-card mb-4">
                            <div class="card-body">
                                <div class="table-controls">
                                    <div class="left-controls">
                                        <button class="enhanced-btn enhanced-btn-info">Export Billing Summary</button>
                                    </div>
                                    <div class="right-controls">
                                        <input type="text" class="search-input" placeholder="Search...">
                                    </div>
                                </div>

                                <table class="custom-table">
                                    <thead>
                                        <tr>
                                            <th>Date (Month - Year)</th>
                                            <th>Total Learners</th>
                                            <th>Price Per Learner</th>
                                            <th>Invoice Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($monthlyStats as $month => $stats):
                                            $date = DateTime::createFromFormat('F - Y', $month);
                                            $increaseDate = new DateTime($clientSettings['increaseDate']);
                                            $pricePerLearner = $date > $increaseDate ?
                                                $clientSettings['increasedPrice'] : $clientSettings['currentPrice'];

                                            $actualAmount = $stats['total_learners'] * $pricePerLearner;
                                            $isBelowMinimum = $stats['total_learners'] < $clientSettings['minLearners'];
                                            $invoiceAmount = $isBelowMinimum ? $clientSettings['minAmount'] : $actualAmount;
                                        ?>
                                            <tr class="<?php echo $isBelowMinimum ? 'below-minimum' : ''; ?>"
                                                data-learnerids='<?php echo json_encode(array_values($stats['learnerIDs'])); ?>'>
                                                <td><?php echo $month; ?></td>
                                                <td><?php echo $stats['total_learners']; ?></td>
                                                <td>£<?php echo number_format($pricePerLearner, 2); ?></td>
                                                <td>
                                                    <?php if ($isBelowMinimum): ?>
                                                        <span class="text-danger">
                                                            £<?php echo number_format($actualAmount, 2); ?>
                                                            (Minimum charge: £<?php echo number_format($clientSettings['minAmount'], 2); ?>)
                                                        </span>
                                                    <?php else: ?>
                                                        £<?php echo number_format($invoiceAmount, 2); ?>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <div class="custom-pagination"></div>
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


    <style>
        /* Custom Table Styles */
        .custom-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .custom-table thead th {
            background: #211047;
            color: white;
            padding: 16px;
            font-weight: 600;
            border-bottom: none;
            text-align: left;
            position: sticky;
            top: 0;
            z-index: 10;
        }


        .custom-table td,
        .custom-table th {
            border-right: 1px solid #e9ecef;
            padding: 16px;
        }

        .custom-table tbody tr {
            transition: all 0.2s ease;
        }

        .custom-table tbody tr:hover {
            background-color: #f8f9fa;
            cursor: pointer;
        }


        .custom-table td {
            border-bottom: 1px solid #e9ecef;
            color: #4a5568;
        }

        .custom-table td:last-child,
        .custom-table th:last-child {
            border-right: none;
        }

        .custom-table tr:last-child td {
            border-bottom: none;
        }

        /* Card Styles */
        .enhanced-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: none;
        }

        .enhanced-card:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .enhanced-card .card-body {
            padding: 2rem;
        }

        .enhanced-card .card-title {
            color: #2d3748;
            font-weight: 600;
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
        }

        /* Button Styles */
        .enhanced-btn {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease;
            border: none;
        }

        .enhanced-btn-info {
            background: #211047;
            color: white;
        }

        .enhanced-btn-info:hover {
            background: #d61c7b;
            transform: translateY(-1px);
        }


        .custom-table tbody tr:hover td {
            background-color: #f8f9fa;
        }


        .custom-pagination {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-top: 1.5rem;
            gap: 0.5rem;
        }

        .custom-pagination button {
            padding: 0.5rem 1rem;
            border: 1px solid #e2e8f0;
            background: white;
            border-radius: 6px;
            color: #4a5568;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .custom-pagination button:hover {
            background: #f7fafc;
        }

        .custom-pagination button.active {
            background: #4299e1;
            color: white;
            border-color: #4299e1;
        }


        .below-minimum {
            color: #e53e3e;
        }

        .below-minimum td {
            background-color: #fff5f5;
        }

        .table-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .search-input {
            padding: 0.5rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            width: 250px;
        }

        .entries-select {
            padding: 0.5rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            margin-left: 1rem;
        }
    </style>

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

    <script>
        $(document).ready(function() {
            const itemsPerPage = 25;
            let currentPage = 1;
            let tableData = [];

            function parseDateString(dateString) {
                const [monthName, year] = dateString.split(' - ');
                const monthNumber = new Date(Date.parse(monthName + " 1, 2020")).getMonth();
                return new Date(year, monthNumber, 1);
            }
            // Initialize table data from existing rows
            $('.custom-table tbody tr').each(function() {
                let learnerIds = $(this).data('learnerids');
                // Ensure learnerIds is an array
                if (typeof learnerIds === 'string') {
                    learnerIds = learnerIds.split(',');
                }

                tableData.push({
                    date: $(this).find('td:eq(0)').text(),
                    dateValue: parseDateString($(this).find('td:eq(0)').text()),
                    learners: parseInt($(this).find('td:eq(1)').text()),
                    price: $(this).find('td:eq(2)').text(),
                    amount: $(this).find('td:eq(3)').text(),
                    isBelowMinimum: $(this).hasClass('below-minimum'),
                    learnerIds: learnerIds
                });
            });


            function renderTable(data, page = 1) {
                const start = (page - 1) * itemsPerPage;
                const end = start + itemsPerPage;
                const paginatedData = data.slice(start, end);

                const tbody = $('.custom-table tbody');
                tbody.empty();

                $.each(paginatedData, function(i, item) {
                    tbody.append(`
                <tr class="${item.isBelowMinimum ? 'below-minimum' : ''}" 
                    data-learnerids='${JSON.stringify(item.learnerIds)}'>
                    <td>${item.date}</td>
                    <td>${item.learners}</td>
                    <td>${item.price}</td>
                    <td>${item.amount}</td>
                </tr>
            `);
                });

                renderPagination(data.length);
                addRowClickHandlers();
            }

            function renderPagination(totalItems) {
                const pageCount = Math.ceil(totalItems / itemsPerPage);
                const $pagination = $('.custom-pagination');
                $pagination.empty();

                if (currentPage > 1) {
                    $pagination.append(
                        $('<button>')
                        .text('Previous')
                        .click(function() {
                            changePage(currentPage - 1);
                        })
                    );
                }

                for (let i = 1; i <= pageCount; i++) {
                    $pagination.append(
                        $('<button>')
                        .text(i)
                        .addClass(currentPage === i ? 'active' : '')
                        .click(function() {
                            changePage(i);
                        })
                    );
                }

                if (currentPage < pageCount) {
                    $pagination.append(
                        $('<button>')
                        .text('Next')
                        .click(function() {
                            changePage(currentPage + 1);
                        })
                    );
                }
            }

            function changePage(page) {
                currentPage = page;
                renderTable(tableData, currentPage);
            }


            function addRowClickHandlers() {
                $('.custom-table tbody tr').click(function() {
                    const learnerIDs = $(this).data('learnerids');
                    const dateString = $(this).find('td:eq(0)').text();
                    const [month, year] = dateString.split(' - ');

                    // Debug logging
                    console.log('Raw learnerIDs:', learnerIDs);

                    if (learnerIDs) {
                        // Convert to array if it's a string
                        const formattedLearnerIDs = typeof learnerIDs === 'string' ?
                            learnerIDs.split(',') : learnerIDs;

                        console.log('Formatted learnerIDs:', formattedLearnerIDs);

                        $('<form>')
                            .attr({
                                method: 'post',
                                action: 'invoice-learner-breakdown.php'
                            })
                            .append([
                                $('<input>')
                                .attr({
                                    type: 'hidden',
                                    name: 'learnerIDs'
                                })
                                .val(JSON.stringify(formattedLearnerIDs)),
                                $('<input>')
                                .attr({
                                    type: 'hidden',
                                    name: 'month'
                                })
                                .val(month),
                                $('<input>')
                                .attr({
                                    type: 'hidden',
                                    name: 'year'
                                })
                                .val(year),
                                $('<input>')
                                .attr({
                                    type: 'hidden',
                                    name: 'clientSettings'
                                })
                                .val(JSON.stringify({
                                    currentPrice: <?php echo $clientSettings['currentPrice']; ?>,
                                    increasedPrice: <?php echo $clientSettings['increasedPrice']; ?>,
                                    increaseDate: '<?php echo $clientSettings['increaseDate']; ?>',
                                    minAmount: <?php echo $clientSettings['minAmount']; ?>,
                                    minLearners: <?php echo $clientSettings['minLearners']; ?>
                                }))
                            ])
                            .appendTo('body')
                            .submit();
                    }
                });
            }

            //search functionality
            $('.search-input').on('input', function() {
                const searchTerm = $(this).val().toLowerCase();
                const filteredData = tableData.filter(item =>
                    item.date.toLowerCase().includes(searchTerm) ||
                    item.learners.toString().includes(searchTerm) ||
                    item.price.toLowerCase().includes(searchTerm) ||
                    item.amount.toLowerCase().includes(searchTerm)
                );
                currentPage = 1;
                renderTable(filteredData);
            });

            // Sort functionality
            $('.custom-table th').click(function() {
                const column = $(this).index();
                const ascending = !$(this).data('ascending');
                $(this).data('ascending', ascending);

                tableData.sort((a, b) => {
                    let valueA, valueB;

                    if (column === 0) { // Date column
                        valueA = a.dateValue;
                        valueB = b.dateValue;
                    } else if (column === 1) { // Total Learners
                        valueA = a.learners;
                        valueB = b.learners;
                    } else if (column === 2) { // Price Per Learner
                        valueA = parseFloat(a.price.replace('£', ''));
                        valueB = parseFloat(b.price.replace('£', ''));
                    } else if (column === 3) { // Invoice Amount
                        valueA = parseFloat(a.amount.replace(/[^0-9.-]+/g, ""));
                        valueB = parseFloat(b.amount.replace(/[^0-9.-]+/g, ""));
                    } else {
                        valueA = Object.values(a)[column];
                        valueB = Object.values(b)[column];
                    }

                    if (valueA < valueB) return ascending ? -1 : 1;
                    if (valueA > valueB) return ascending ? 1 : -1;
                    return 0;
                });

                renderTable(tableData);
            });

            // Function to export billing data
            function exportBillingSummary(tableData) {
                //create CSV content
                let csvContent = "Date (Month - Year),Total Learners,Price Per Learner,Invoice Amount\n";

                tableData.forEach(row => {
                    csvContent += `"${row.date}",${row.learners},"${row.price}","${row.amount}"\n`;
                });

                //create Blob and download link
                const blob = new Blob([csvContent], {
                    type: 'text/csv;charset=utf-8;'
                });
                const link = document.createElement("a");
                const url = URL.createObjectURL(blob);

                link.setAttribute("href", url);
                link.setAttribute("download", `billing_summary_${new Date().toISOString().slice(0,10)}.csv`);
                link.style.visibility = 'hidden';

                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }




            //update click handler for export button
            $(document).ready(function() {
                $('.enhanced-btn-info').off('click').on('click', function(e) {
                    e.preventDefault();
                    exportBillingSummary(tableData);
                });
            });

            // Initial render
            renderTable(tableData);
        });
    </script>
</body>

</html>