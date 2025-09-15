<?php
include 'load.php';

//get data from the billing page
$rawLearnerIDs = $_POST['learnerIDs'] ?? '';
$month = $_POST['month'] ?? '';
$year = $_POST['year'] ?? '';

//decode learner IDs
$learnerIDs = json_decode($rawLearnerIDs, true);
$learnerIDs = array_map('intval', $learnerIDs);


//get client settings from POST data
$clientSettings = json_decode($_POST['clientSettings'], true) ?? array(
    'currentPrice' => 5.0,
    'increasedPrice' => 6.25,
    'increaseDate' => '2025-07-03',
    'minAmount' => 1000
);




//calculate if this is a minimum charge case
$actualAmount = count($learners) * $clientSettings['currentPrice'];
$isBelowMinimum = count($learners) < 200; //using 200 as minimum learners threshold
$displayAmount = $isBelowMinimum ? $clientSettings['minAmount'] : $actualAmount;


//var_dump($learnerIDs);

try {
    // Fetch existing learner IDs from the leads table
    $existingLearnerIDs = $scdb->get_col("SELECT ID FROM leads WHERE ID IN (" . implode(',', $learnerIDs) . ")");

    // Find learner IDs that do not exist in the leads table
    $nonExistingLearnerIDs = array_diff($learnerIDs, $existingLearnerIDs);

    // Display a warning for non-existing learner IDs
    if (!empty($nonExistingLearnerIDs)) {
        echo "<div class='alert alert-warning'>";
        echo "Warning: The following learner IDs do not exist in the system: " . implode(', ', $nonExistingLearnerIDs);
        echo "</div>";
    }

    // Proceed only if there are existing learner IDs
    if (!empty($existingLearnerIDs)) {
        $month_number = date('n', strtotime("1 $month $year"));

        $learners_query = "SELECT 
            l.firstName, 
            l.lastName, 
            l.ID AS learnerID,
            MIN(car.regDate) as start_date,
            lcs.status
            FROM leads l
            JOIN cohort_aim_register car ON l.ID = car.learnerID
            LEFT JOIN learner_courses AS lc ON l.ID = lc.learnerID
            LEFT JOIN learner_course_statuses AS lcs ON lc.lcStatus = lcs.ID
            WHERE l.ID IN (" . implode(',', $existingLearnerIDs) . ")
            AND car.attended != 'Unauthorised'
            GROUP BY l.ID
            HAVING MONTH(start_date) = $month_number AND YEAR(start_date) = $year";

        $learners = $scdb->get_results($learners_query);

        // Format the data for JavaScript
        $tableData = array();
        if ($learners) {
            foreach ($learners as $learner) {
                $tableData[] = array(
                    'name' => $learner->firstName . ' ' . $learner->lastName,
                    'learnerID' => $learner->learnerID,
                    'start_date' => date('d/m/Y', strtotime($learner->start_date)),
                    'status' => $learner->status ?? 'Unknown'
                );
            }
        }

        //after $learners is populated, calculate the amounts
        $totalLearners = count($learners);
        $actualAmount = $totalLearners * $clientSettings['currentPrice'];
        $isBelowMinimum = $totalLearners < 200; //using 200 as minimum learners threshold
        $displayAmount = $isBelowMinimum ? $clientSettings['minAmount'] : $actualAmount;

        //format the display amounts
        $displayAmountFormatted = number_format($displayAmount, 2);
        $actualAmountFormatted = number_format($actualAmount, 2);
    } else {
        $learners = array();
        $tableData = array();
    }
} catch (Exception $e) {
    $totalLearners = 0;
    $actualAmount = 0;
    $displayAmount = 0;
    $isBelowMinimum = true;
    $displayAmountFormatted = '0.00';
    $actualAmountFormatted = '0.00';
    //for development, show detailed error
    die("Error: " . $e->getMessage());
}
get_header_top();


//var_dump($learners);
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
            <p class="loader__label">Learner Details</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>

        <div class="page-wrapper">
            <div class="container-fluid">
                <!-- Breadcrumbs Section -->
                <div class="row page-titles">
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600">
                            <b>Learners In <?php echo htmlspecialchars($month . ' - ' . $year); ?> Invoice</b>
                        </h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item">
                                    <a href="monthly-learner-billing-summary.php">Monthly Learner Billing Summary</a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Learners In <?php echo htmlspecialchars($month . ' - ' . $year); ?> Invoice
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>



                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-card-body">
                                <h5 class="stat-title">Total Learners</h5>
                                <div class="stat-value" data-value="<?php echo count($learners); ?>">0</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-card-body">
                                <h5 class="stat-title">Price Per Learner</h5>
                                <div class="stat-value price" data-value="<?php echo $clientSettings['currentPrice']; ?>">£0.00</div>
                                <div class="price-note">
                                    Increases to £<?php echo number_format($clientSettings['increasedPrice'], 2); ?>
                                    on <?php echo date('d/m/Y', strtotime($clientSettings['increaseDate'])); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-card-body">
                                <h5 class="stat-title">Total Amount Due</h5>
                                <div class="stat-value price" data-value="<?php echo $displayAmount; ?>">£0.00</div>
                                <?php if ($isBelowMinimum): ?>
                                    <div class="actual-amount">
                                        Actual amount: <span class="actual-value">£<?php echo $actualAmountFormatted; ?></span>
                                        <br>
                                        <span class="minimum-note">(Minimum charge applied)</span>
                                    </div>
                                <?php endif; ?>
                                <div class="price-note">excluding VAT</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content Section -->
                <div class="row">
                    <div class="col-12">
                        <div class="enhanced-card mb-4">
                            <div class="card-body">
                                <!-- Table Controls -->
                                <div class="table-controls">
                                    <div class="left-controls">
                                        <button class="enhanced-btn enhanced-btn-info">Export Learner Summary</button>
                                    </div>
                                    <div class="right-controls">
                                        <input type="text" class="search-input" placeholder="Search...">
                                    </div>
                                </div>

                                <!-- Learners Table -->
                                <div class="table-responsive">
                                    <table class="custom-table">
                                        <thead>
                                            <tr>
                                                <th>Learner Name</th>
                                                <th>Course Start Date</th>
                                                <th>Current Status</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                        </tbody>
                                    </table>
                                    <div class="entry-info">
                                        <span>Showing <span class="current-range">1 to 25</span> of <span class="total-count"><?php echo count($learners); ?></span> entries</span>
                                    </div>
                                </div>

                                <!-- Pagination -->
                                <div class="custom-pagination"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <?php include("inc/footer-text.php"); ?>
    </footer>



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


    <style>
        .custom-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: white;
            border-radius: 8px 8px 0 0;

            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid #e9ecef;
            margin-bottom: 0;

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

        /* Make sure last row has border */
        .custom-table tr:last-child td {
            border-bottom: 1px solid #e9ecef;
        }

        /* Add side borders to all cells */
        .custom-table td,
        .custom-table th {
            border-right: 1px solid #e9ecef;
            border-left: 1px solid #e9ecef;
            padding: 16px;
        }

        /* Entry info styles */
        .entry-info {
            padding: 12px 16px;
            background: #fff;
            border: 1px solid #e9ecef;
            border-top: none;
            border-radius: 0 0 8px 8px;
            font-size: 14px;
            color: #666;
            text-align: left;
        }

        .total-count {
            color: #211047;
            font-weight: 600;
        }

        .current-range {
            font-weight: 500;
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

        .stat-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .stat-card-body {
            padding: 1.5rem;
            text-align: center;
        }

        .stat-title {
            color: #4a5568;
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .stat-value {
            color: #211047;
            font-size: 2.5rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        .price-note {
            color: #718096;
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        .actual-amount {
            color: #718096;
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        .actual-value {
            color: #211047;
            font-weight: 600;
        }

        .minimum-note {
            color: #718096;
            font-size: 0.75rem;
            font-style: italic;
        }

        .custom-table tbody tr {
            transition: all 0.2s ease;
        }

        .custom-table tbody tr:hover {
            background-color: #f8f9fa;
            cursor: pointer;
        }


        .custom-table tbody tr td {
            position: relative;
            z-index: 1;
        }

        .custom-table tbody tr:hover td {
            color: #211047;
        }
    </style>

    <script>
        //initialize the table data
        var tableData = <?php echo json_encode($tableData); ?>;
        var month = <?php echo json_encode($month); ?>;
        var year = <?php echo json_encode($year); ?>;
    </script>


    <script>
        $(document).ready(function() {
            let currentPage = 1;
            const itemsPerPage = 25;
            let tableData = <?php echo json_encode($tableData); ?>;

            function renderTable(data, page = 1) {
                const start = (page - 1) * itemsPerPage;
                const end = Math.min(start + itemsPerPage, data.length);
                const paginatedData = data.slice(start, end);

                const tbody = $('.custom-table tbody');
                tbody.empty();

                $.each(paginatedData, function(i, item) {
                    tbody.append(`
                    <tr onclick="window.open('get-learner.php?id=${item.learnerID}', '_blank')" style="cursor: pointer;">
                        <td>${item.name}</td>
                        <td>${item.start_date}</td>
                        <td>${item.status}</td>
                    </tr>
                `);
                });

                //uipdate the showing X to Y of Z text
                $('.current-range').text(`${start + 1} to ${end}`);
                $('.total-count').text(data.length);

                renderPagination(data.length);
            }

            function renderPagination(totalItems) {
                const pageCount = Math.ceil(totalItems / itemsPerPage);
                const $pagination = $('.custom-pagination');
                $pagination.empty();

                if (currentPage > 1) {
                    $pagination.append(
                        $('<button>')
                        .text('Previous')
                        .click(() => changePage(currentPage - 1))
                    );
                }

                for (let i = 1; i <= pageCount; i++) {
                    $pagination.append(
                        $('<button>')
                        .text(i)
                        .addClass(currentPage === i ? 'active' : '')
                        .click(() => changePage(i))
                    );
                }

                if (currentPage < pageCount) {
                    $pagination.append(
                        $('<button>')
                        .text('Next')
                        .click(() => changePage(currentPage + 1))
                    );
                }
            }

            function changePage(page) {
                currentPage = page;
                renderTable(tableData, currentPage);
            }

            //search functionality
            $('.search-input').on('input', function() {
                const searchTerm = $(this).val().toLowerCase();
                const filteredData = tableData.filter(item =>
                    item.name.toLowerCase().includes(searchTerm) ||
                    item.start_date.includes(searchTerm) ||
                    item.status.toLowerCase().includes(searchTerm)
                );
                currentPage = 1;
                renderTable(filteredData);
            });

            //sort functionality
            $('.custom-table th').click(function() {
                const column = $(this).index();
                const ascending = !$(this).data('ascending');
                $(this).data('ascending', ascending);

                tableData.sort((a, b) => {
                    let valueA = Object.values(a)[column];
                    let valueB = Object.values(b)[column];

                    if (column === 1) {
                        valueA = new Date(valueA.split('/').reverse().join('-'));
                        valueB = new Date(valueB.split('/').reverse().join('-'));
                    } else {
                        if (typeof valueA === 'string') valueA = valueA.toLowerCase();
                        if (typeof valueB === 'string') valueB = valueB.toLowerCase();
                    }

                    if (valueA < valueB) return ascending ? -1 : 1;
                    if (valueA > valueB) return ascending ? 1 : -1;
                    return 0;
                });

                renderTable(tableData);
            });

            //export functionality
            function exportLearnerSummary(tableData) {
                const csvContent = "Name,Start Date,Status\n" +
                    tableData.map(row =>
                        `"${row.name}","${row.start_date}","${row.status}"`
                    ).join('\n');

                const blob = new Blob([csvContent], {
                    type: 'text/csv;charset=utf-8;'
                });
                const link = document.createElement("a");
                const url = URL.createObjectURL(blob);

                link.setAttribute("href", url);
                link.setAttribute("download", `learner_summary_${month}_${year}.csv`);
                link.style.visibility = 'hidden';

                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }

            $('.enhanced-btn-info').click(function(e) {
                e.preventDefault();
                exportLearnerSummary(tableData);
            });

            function animateValue($element, start, end, duration) {
                const range = end - start;
                const minTimer = 50;
                let stepTime = Math.abs(Math.floor(duration / range));
                stepTime = Math.max(stepTime, minTimer);

                const startTime = new Date().getTime();
                const endTime = startTime + duration;
                let timer;

                function run() {
                    const now = new Date().getTime();
                    const remaining = Math.max((endTime - now) / duration, 0);
                    const value = Math.round(end - (remaining * range));

                    if ($element.hasClass('price')) {
                        $element.text('£' + value.toFixed(2));
                    } else {
                        $element.text(value);
                    }

                    if (value === end) {
                        clearInterval(timer);
                    }
                }

                timer = setInterval(run, stepTime);
                run();
            }

            function animateValue($element, start, end, duration) {
                const isPrice = $element.hasClass('price');
                let startTimestamp = null;

                function step(timestamp) {
                    if (!startTimestamp) startTimestamp = timestamp;
                    const progress = Math.min((timestamp - startTimestamp) / duration, 1);

                    const current = progress * (end - start) + start;

                    if (isPrice) {
                        $element.text('£' + current.toFixed(2));
                    } else {
                        $element.text(Math.round(current));
                    }

                    if (progress < 1) {
                        window.requestAnimationFrame(step);
                    } else {
                        //ensure final value is exact
                        const finalValue = isPrice ? '£' + end.toFixed(2) : Math.round(end);
                        $element.text(finalValue);
                    }
                }

                window.requestAnimationFrame(step);
            }

            //use the animation
            $('.stat-value').each(function() {
                const $this = $(this);
                const value = parseFloat($this.data('value'));
                animateValue($this, 0, value, 1000);
            });

            //initial render
            renderTable(tableData);
        });
    </script>
</body>

</html>