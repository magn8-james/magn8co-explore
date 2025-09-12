<?php
include 'load.php';
get_header_top();

// Add at the start of both files after require_once:
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <?php get_header_end(); ?>
    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();

        $groupID = isset($_GET['group_id']) ? intval($_GET['group_id']) : 0;

        //get campaign info
        $campaign = $scdb->get_row("
            SELECT meg.*, me.name as email_name, me.format
            FROM marketing_email_groups meg 
            LEFT JOIN marketing_emails me ON meg.campaignID = me.ID 
            WHERE meg.ID = $groupID
        ");

        //get total emails sent from queue
        $totalEmails = $scdb->get_var("
            SELECT COUNT(*) 
            FROM marketing_emails_queue 
            WHERE emailGroupID = $groupID AND emailStatus = 'Sent'
        ");

        //get event summary data
        $summaryData = $scdb->get_row("
    SELECT 
        SUM(processedCount) as total_processed,
        SUM(deliveredCount) as total_delivered,
        SUM(openCount) as total_opens,
        SUM(clickCount) as total_clicks,
        SUM(bounceCount) as bounceCount,
        SUM(spamReportCount) as spamReportCount,
        SUM(unsubscribeCount) as unsubscribeCount,
        SUM(deferredCount) as deferredCount,
        SUM(dropCount) as dropCount,
        SUM(uniqueOpenCount) as unique_opens,
        SUM(uniqueClickCount) as unique_clicks
    FROM sendgrid_event_summary 
    WHERE groupID = $groupID
    ");

        // var_dump($summaryData);

        //Calculate percentages
        //delivery rate
        $deliveryRate = ($totalEmails && $summaryData->total_delivered) ?
            round(($summaryData->total_delivered / $totalEmails) * 100) : ($summaryData->total_delivered > 0 ? 100 : 0);

        //open rate
        $openRate = ($totalEmails && $summaryData->unique_opens) ?
            round(($summaryData->unique_opens / $totalEmails) * 100) : ($summaryData->unique_opens > 0 ? 100 : 0);

        //click rate
        $clickRate = ($totalEmails && $summaryData->unique_clicks) ?
            round(($summaryData->unique_clicks / $totalEmails) * 100) : ($summaryData->unique_clicks > 0 ? 100 : 0);
        ?>

        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">

                        <!-- Header -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title mb-1"><?php echo htmlspecialchars($campaign->email_name); ?></h4>
                                <small class="text-muted">Campaign Report</small>
                            </div>
                            <div class="date-range">
                                <select id="dateRange" class="form-select">
                                    <option value="7">Last 7 days</option>
                                    <option value="14">Last 14 days</option>
                                    <option value="30">Last 30 days</option>
                                    <option value="90" selected>Last 90 days</option>
                                </select>
                            </div>
                        </div>


                        <!-- Stats Overview -->
                        <div class="card mb-4 shadow-sm">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-3 border-end">
                                        <div class="text-center">
                                            <h6 class="text-muted mb-1">Total Sent</h6>
                                            <h2 class="mb-0"><?php echo number_format($totalEmails); ?></h2>
                                        </div>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="px-4">
                                            <div class="mb-4">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span>Delivered</span>
                                                    <span class="text-muted"><?php echo number_format($summaryData->total_delivered); ?> / <?php echo number_format($totalEmails); ?></span>
                                                </div>
                                                <div class="progress" style="height: 10px">
                                                    <div class="progress-bar bg-success" role="progressbar"
                                                        style="width: <?php echo ($totalEmails > 0) ? ($summaryData->total_delivered / $totalEmails) * 100 : 0; ?>%"
                                                        aria-valuenow="<?php echo $summaryData->total_delivered; ?>"
                                                        aria-valuemin="0"
                                                        aria-valuemax="<?php echo $totalEmails; ?>"></div>
                                                </div>
                                            </div>

                                            <div class="mb-4">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span>Unique Opens</span>
                                                    <span class="text-muted"><?php echo number_format($summaryData->unique_opens); ?> / <?php echo number_format($totalEmails); ?></span>
                                                </div>
                                                <div class="progress" style="height: 10px">
                                                    <div class="progress-bar bg-primary" role="progressbar"
                                                        style="width: <?php echo ($totalEmails > 0) ? ($summaryData->unique_opens / $totalEmails) * 100 : 0; ?>%"
                                                        aria-valuenow="<?php echo $summaryData->unique_opens; ?>"
                                                        aria-valuemin="0"
                                                        aria-valuemax="<?php echo $totalEmails; ?>"></div>
                                                </div>
                                            </div>

                                            <div>
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span>Unique Clicks</span>
                                                    <span class="text-muted"><?php echo number_format($summaryData->unique_clicks); ?> / <?php echo number_format($totalEmails); ?></span>
                                                </div>
                                                <div class="progress" style="height: 10px">
                                                    <div class="progress-bar bg-info" role="progressbar"
                                                        style="width: <?php echo ($totalEmails > 0) ? ($summaryData->unique_clicks / $totalEmails) * 100 : 0; ?>%"
                                                        aria-valuenow="<?php echo $summaryData->unique_clicks; ?>"
                                                        aria-valuemin="0"
                                                        aria-valuemax="<?php echo $totalEmails; ?>"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="stats-container">


                            <!-- Right Column: Metrics Table -->
                            <div class="metrics-table">
                                <h5>Campaign Metrics</h5>
                                <!-- Responsive Metrics Table -->
                                <table>
                                    <tr>
                                        <th>Metric</th>
                                        <th>Value</th>
                                        <th>Percentage</th>
                                    </tr>
                                    <tr>
                                        <td>Delivered</td>
                                        <td id="deliveredCountTable"><?php echo number_format($summaryData->total_delivered ?? 0); ?></td>
                                        <td id="deliveredPercentage"><?php echo $totalEmails ? round(($summaryData->total_delivered / $totalEmails) * 100, 2) : '0'; ?>%</td>
                                    </tr>
                                    <tr>
                                        <td>Total Opens</td>
                                        <td id="totalOpensCountTable"><?php echo number_format($summaryData->total_opens ?? 0); ?></td>
                                        <td id="totalOpensPercentage"><?php echo $totalEmails ? round(($summaryData->total_opens / $totalEmails) * 100, 2) : '0'; ?>%</td>
                                    </tr>
                                    <tr>
                                        <td>Unique Opens</td>
                                        <td id="uniqueOpensCountTable"><?php echo number_format($summaryData->unique_opens ?? 0); ?></td>
                                        <td id="uniqueOpensPercentage"><?php echo $totalEmails ? round(($summaryData->unique_opens / $totalEmails) * 100, 2) : '0'; ?>%</td>
                                    </tr>
                                    <tr>
                                        <td>Total Clicks</td>
                                        <td id="totalClicksCountTable"><?php echo number_format($summaryData->total_clicks ?? 0); ?></td>
                                        <td id="totalClicksPercentage"><?php echo $totalEmails ? round(($summaryData->total_clicks / $totalEmails) * 100, 2) : '0'; ?>%</td>
                                    </tr>
                                    <tr>
                                        <td>Unique Clicks</td>
                                        <td id="uniqueClicksCountTable"><?php echo number_format($summaryData->unique_clicks ?? 0); ?></td>
                                        <td id="uniqueClicksPercentage"><?php echo $totalEmails ? round(($summaryData->unique_clicks / $totalEmails) * 100, 2) : '0'; ?>%</td>
                                    </tr>
                                    <tr>
                                        <td>Bounced</td>
                                        <td id="bounceCountTable"><?php echo number_format($summaryData->bounceCount ?? 0); ?></td>
                                        <td id="bouncePercentage"><?php echo $totalEmails ? round(($summaryData->bounceCount / $totalEmails) * 100, 2) : '0'; ?>%</td>
                                    </tr>
                                    <tr>
                                        <td>Spam Reports</td>
                                        <td id="spamCountTable"><?php echo number_format($summaryData->spamReportCount ?? 0); ?></td>
                                        <td id="spamPercentage"><?php echo $totalEmails ? round(($summaryData->spamReportCount / $totalEmails) * 100, 2) : '0'; ?>%</td>
                                    </tr>
                                </table>

                                <div class="top-links-section mt-4">
                                    <h5>Top Clicked Links</h5>
                                    <div id="topLinksContainer">
                                        <!-- Will be populated via JavaScript -->
                                    </div>
                                </div>

                            </div>

                            <!-- Left Column: Stats -->
                            <div class="stats-column">
                                <div class="stats-card">
                                    <h3 id="uniqueOpens"><?php echo number_format($summaryData->unique_opens); ?></h3>
                                    <p>Unique Opens</p>
                                </div>
                                <div class="stats-card">
                                    <h3 id="uniqueClicks"><?php echo number_format($summaryData->unique_clicks); ?></h3>
                                    <p>Unique Clicks</p>
                                </div>
                                <div class="stats-card">
                                    <h3 id="bounceCount"><?php echo number_format($summaryData->bounceCount); ?></h3>
                                    <p>Bounces</p>
                                </div>
                                <div class="stats-card">
                                    <h3 id="spamReports"><?php echo number_format($summaryData->spamReportCount); ?></h3>
                                    <p>Spam Reports</p>
                                </div>
                            </div>



                        </div>








                        <div class="card shadow-sm mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Engagement Over Time</h5>
                                <div style="height: 250px">
                                    <canvas id="engagementChart"></canvas>
                                </div>
                            </div>
                        </div>


                        <div class="filter-wrapper">
                            <label for="statusFilter">Filter by Status:</label>
                            <select id="statusFilter" class="status-filter">
                                <option value="">All Statuses</option>
                                <option value="delivered">Delivered</option>
                                <option value="open">Opened</option>
                                <option value="click">Clicked</option>
                                <option value="bounce">Bounced</option>
                                <option value="deferred">Deferred</option>
                            </select>
                        </div>


                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">Campaign Messages</h5>
                                <div class="table-responsive">
                                    <table id="eventDetails" class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Email Address</th>
                                                <th>Current Status</th>
                                                <th>Last Updated</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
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

    <style>
        /* 
 * Email Campaign Report CSS Redesign with Brand Colors
 * This stylesheet preserves all existing markup and functionality
 * while applying the brand color scheme
 */

        /* Global styles */
        :root {
            /* Brand colors from setCSSVariables */
            --primaryColour: #13679e;
            --secondaryColour: #f58631;
            --topbarColour: #FFFFFF;
            --textColour: #FFFFFF;
            --sectionColour: #f58631;

            /* Additional utility colors */
            --success: #4CAF50;
            --info: var(--primaryColour);
            --warning: #FFC107;
            --danger: #F44336;
            --light: #f8f9fa;
            --dark: #343a40;
            --gray: #6c757d;
            --gray-light: #e9ecef;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            --border-radius: 8px;
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f7fa;
        }

        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            margin-bottom: 24px;
            background-color: #fff;
        }

        .card-body {
            padding: 1.5rem;
        }

        .card-title {
            color: var(--dark);
            font-weight: 600;
            margin-bottom: 1.25rem;
            font-size: 1.25rem;
        }

        /* Progress bars */
        .progress {
            height: 10px;
            border-radius: 10px;
            background-color: var(--gray-light);
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .progress-bar {
            border-radius: 10px;
        }

        .progress-bar.bg-success {
            background-color: var(--success) !important;
        }

        .progress-bar.bg-primary {
            background-color: var(--primaryColour) !important;
        }

        .progress-bar.bg-info {
            background-color: var(--secondaryColour) !important;
        }

        /* Header styles */
        .d-flex.justify-content-between.align-items-center.mb-4 {
            padding: 0.5rem 0;
        }

        .d-flex.justify-content-between.align-items-center.mb-4 h4 {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.25rem;
        }

        .d-flex.justify-content-between.align-items-center.mb-4 small {
            font-size: 0.875rem;
            color: var(--gray);
        }

        /* Date range selector */
        .date-range select {
            border-radius: 30px;
            padding: 0.5rem 1rem;
            border: 1px solid var(--gray-light);
            background-color: white;
            color: var(--dark);
            font-weight: 500;
            transition: var(--transition);
            cursor: pointer;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 12px;
            padding-right: 30px;
        }

        .date-range select:focus {
            outline: none;
            border-color: var(--primaryColour);
            box-shadow: 0 0 0 3px rgba(19, 103, 158, 0.1);
        }

        /* Stats Overview Card */
        .card.mb-4.shadow-sm {
            border-radius: var(--border-radius);
            box-shadow: var(--shadow) !important;
        }

        .card.mb-4.shadow-sm .card-body {
            padding: 1.5rem;
        }

        .border-end {
            border-right: 1px solid var(--gray-light) !important;
        }

        .text-muted {
            color: var(--gray) !important;
        }

        .text-center h6.text-muted {
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .text-center h2.mb-0 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark);
        }

        /* Progress section */
        .px-4 {
            padding: 1rem !important;
        }

        .d-flex.justify-content-between.mb-1 {
            margin-bottom: 0.5rem !important;
        }

        .d-flex.justify-content-between.mb-1 span:first-child {
            font-weight: 500;
            color: var(--dark);
        }

        .d-flex.justify-content-between.mb-1 span.text-muted {
            font-size: 0.875rem;
        }

        /* Stats Container */
        .stats-container {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        /* Stats Cards */
        .stats-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .stats-card {
            padding: 1.5rem;
            border-radius: var(--border-radius);
            background: linear-gradient(135deg, var(--primaryColour), var(--secondaryColour));
            text-align: center;
            color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .stats-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .stats-card h3 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stats-card p {
            font-size: 0.875rem;
            margin: 0;
            opacity: 0.9;
        }

        /* Metrics Table */
        .metrics-table {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 1.5rem;
        }

        .metrics-table h5 {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--gray-light);
        }

        .metrics-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .metrics-table th,
        .metrics-table td {
            padding: 0.75rem 1rem;
            text-align: left;
            border-bottom: 1px solid var(--gray-light);
        }

        .metrics-table th {
            font-weight: 600;
            color: var(--dark);
            background-color: var(--light);
        }

        .metrics-table td:nth-child(2),
        .metrics-table td:nth-child(3) {
            font-weight: 500;
        }

        /* Top Links Section */
        .top-links-section {
            margin-top: 1.5rem;
        }

        .top-links-section h5 {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--gray-light);
        }

        #topLinksContainer {
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .top-link-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid var(--gray-light);
            transition: var(--transition);
        }

        .top-link-item:hover {
            background-color: var(--light);
        }

        .link-rank {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primaryColour);
            margin-right: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 2rem;
        }

        .link-details {
            flex-grow: 1;
        }

        .link-url {
            font-weight: 500;
            color: var(--secondaryColour);
            margin-bottom: 0.25rem;
            word-break: break-all;
        }

        .link-clicks {
            font-size: 0.875rem;
            color: var(--gray);
        }

        /* Filter */
        .filter-wrapper {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            padding: 1rem;
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
        }

        .filter-wrapper label {
            margin-right: 0.75rem;
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 0;
        }

        .status-filter {
            width: 200px;
            padding: 0.5rem 0.75rem;
            border-radius: var(--border-radius);
            border: 1px solid var(--gray-light);
            background-color: white;
            color: var(--dark);
            transition: var(--transition);
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 12px;
            padding-right: 30px;
        }

        .status-filter:focus {
            outline: none;
            border-color: var(--primaryColour);
            box-shadow: 0 0 0 3px rgba(19, 103, 158, 0.1);
        }

        /* Table Styles */
        .table-responsive {
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .table {
            margin-bottom: 0 !important;
        }

        .table thead th {
            background-color: #f3f4f6;
            color: var(--dark);
            font-weight: 600;
            padding: 0.75rem 1rem;
            border: none;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        .table tbody tr {
            transition: var(--transition);
        }

        .table tbody tr:hover {
            background-color: rgba(19, 103, 158, 0.05);
        }

        .table td {
            padding: 0.75rem 1rem;
            vertical-align: middle;
            border-top: 1px solid var(--gray-light);
        }

        /* Status badges */
        .status-badge {
            display: inline-flex;
            padding: 0.25rem 0.75rem;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: capitalize;
        }

        .status-delivered {
            background-color: rgba(76, 175, 80, 0.1);
            color: var(--success);
        }

        .status-open {
            background-color: rgba(19, 103, 158, 0.1);
            color: var(--primaryColour);
        }

        .status-click {
            background-color: rgba(245, 134, 49, 0.1);
            color: var(--secondaryColour);
        }

        .status-bounce {
            background-color: rgba(244, 67, 54, 0.1);
            color: var(--danger);
        }

        .status-deferred {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning);
        }

        .view-timeline-btn,
        .view-journey-btn {
            background-color: var(--primaryColour);
            color: white;
            border: none;
            border-radius: 4px;
            padding: 0.4rem 0.75rem;
            font-size: 0.875rem;
            font-weight: 500;
            transition: var(--transition);
            cursor: pointer;
        }

        .view-timeline-btn:hover,
        .view-journey-btn:hover {
            background-color: var(--secondaryColour);
        }

        /* Chart Styles */
        #engagementChart {
            max-height: 250px;
        }

        .shadow-sm {
            box-shadow: var(--shadow) !important;
        }

        /* Timeline Modal Styling */
        .swal2-popup.timeline-modal-popup {
            border-radius: 12px;
            padding: 0;
            max-width: 600px;
            overflow: hidden;
        }

        .timeline-modal-container .swal2-html-container {
            margin: 0;
            padding: 0;
            overflow: visible;
        }

        .timeline-summary {
            padding: 1.5rem;
            background-color: white;
            border-bottom: 1px solid var(--gray-light);
        }

        .timeline-summary h5 {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.25rem;
        }

        .stats-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            background-color: var(--gray-light);
            color: var(--gray);
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .d-flex.justify-content-around {
            display: flex !important;
            justify-content: space-around !important;
            margin-top: 1rem;
        }

        .d-flex.justify-content-around .text-center {
            text-align: center;
        }

        .d-flex.justify-content-around .h4 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primaryColour);
            margin-bottom: 0.25rem;
        }

        .d-flex.justify-content-around small {
            font-size: 0.75rem;
            color: var(--gray);
        }

        .timeline-toggle {
            display: block;
            width: 100%;
            padding: 0.75rem;
            text-align: center;
            background-color: var(--light);
            border: none;
            color: var(--primaryColour);
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
        }

        .timeline-toggle:hover {
            background-color: rgba(19, 103, 158, 0.1);
        }

        .timeline-container {
            max-height: 350px;
            overflow-y: auto;
            padding: 1.5rem;
        }

        .timeline-item {
            position: relative;
            padding-left: 2.5rem;
            margin-bottom: 1.5rem;
        }

        .timeline-item:last-child {
            margin-bottom: 0;
        }

        .timeline-item:before {
            content: '';
            position: absolute;
            top: 0;
            left: 10px;
            width: 2px;
            height: 100%;
            background-color: var(--gray-light);
        }

        .timeline-item:after {
            content: '';
            position: absolute;
            top: 0;
            left: 4px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background-color: var(--primaryColour);
        }

        .event-type {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.25rem;
        }

        .time {
            font-size: 0.875rem;
            color: var(--gray);
        }

        .click-link {
            margin-top: 0.5rem;
            padding: 0.5rem;
            background-color: var(--light);
            border-radius: 4px;
            font-size: 0.875rem;
            cursor: pointer;
            color: var(--secondaryColour);
            transition: var(--transition);
        }

        .click-link:hover {
            background-color: rgba(245, 134, 49, 0.1);
        }

        .click-url-tooltip {
            position: absolute;
            background-color: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 0.5rem 0.75rem;
            border-radius: 4px;
            font-size: 0.75rem;
            z-index: 9999;
            max-width: 300px;
            word-break: break-all;
        }

        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .stats-container {
                grid-template-columns: 1fr;
            }

            .stats-column {
                grid-template-columns: repeat(2, 1fr);
                margin-bottom: 1rem;
            }

            .card.mb-4.shadow-sm .card-body .row {
                flex-direction: column;
            }

            .card.mb-4.shadow-sm .card-body .col-md-3 {
                width: 100%;
                border-right: none !important;
                border-bottom: 1px solid var(--gray-light);
                margin-bottom: 1rem;
                padding-bottom: 1rem;
            }

            .card.mb-4.shadow-sm .card-body .col-md-9 {
                width: 100%;
                padding-top: 1rem;
            }
        }

        @media (max-width: 768px) {
            .stats-column {
                grid-template-columns: 1fr;
            }

            .d-flex.justify-content-between.align-items-center.mb-4 {
                flex-direction: column;
                align-items: flex-start !important;
            }

            .date-range {
                margin-top: 1rem;
                width: 100%;
            }

            .date-range select {
                width: 100%;
            }

            .filter-wrapper {
                flex-direction: column;
                align-items: flex-start;
            }

            .filter-wrapper label {
                margin-bottom: 0.5rem;
            }

            .status-filter {
                width: 100%;
            }
        }


        /* Additional Modal Fixes */
        .swal2-popup .swal2-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--gray-light);
        }

        .swal2-popup .swal2-content {
            padding: 0;
        }

        .swal2-html-container {
            margin: 0 !important;
            padding: 0 !important;
            overflow: visible !important;
        }

        .swal2-close {
            top: 15px !important;
            right: 15px !important;
        }

        .timeline-item {
            margin-bottom: 1.25rem !important;
        }

        .timeline-item i {
            position: absolute;
            left: 0;
            top: 0;
        }

        .timeline-item .ms-3 {
            margin-left: 0 !important;
        }

        .swal2-shown {
            padding-right: 0 !important;
        }

        .timeline-container::-webkit-scrollbar {
            width: 6px;
        }

        .timeline-container::-webkit-scrollbar-track {
            background: var(--light);
        }

        .timeline-container::-webkit-scrollbar-thumb {
            background-color: var(--gray);
            border-radius: 6px;
        }

        /* Fix for modal icons */
        .timeline-item i.fas {
            position: absolute;
            left: 0;
            top: 0;
            z-index: 2;
        }

        .timeline-item:after {
            display: none;
            /* Remove the purple dots */
        }

        .timeline-item:before {
            z-index: 1;
            /* Put the line behind the icons */
        }

        /* Additional style improvements */
        .timeline-item {
            padding-left: 2rem;
            /* Adjusted padding */
            margin-bottom: 1.5rem;
        }

        .timeline-container {
            padding: 1rem 1.5rem;
            /* Better padding */
        }

        /* Make event type colors match their status */
        .timeline-item.status-delivered .event-type {
            color: var(--success);
        }

        .timeline-item.status-open .event-type {
            color: var(--primaryColour);
        }

        .timeline-item.status-click .event-type {
            color: var(--secondaryColour);
        }

        .timeline-item.status-bounce .event-type {
            color: var(--danger);
        }

        .timeline-item.status-deferred .event-type {
            color: var(--warning);
        }

        /* Improve modal buttons */
        .timeline-toggle {
            font-weight: 600;
            font-size: 0.9rem;
            border-radius: 0;
        }

        /* Better stats in modal */
        .d-flex.justify-content-around .h4 {
            font-size: 1.75rem;
            font-weight: 700;
        }

        /* Improve stats cards */
        .stats-card {
            background: linear-gradient(135deg, var(--primaryColour), var(--secondaryColour));
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
        }
    </style>

    </div>


    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {


            const groupID = <?php echo $groupID; ?>;
            let engagementChart = null;

            // Initialize DataTable with grouped emails
            const eventTable = $('#eventDetails').DataTable({
                processing: true,
                serverSide: false,
                ajax: {
                    url: 'ajax/Marketing-Email-Reports/fetch-event-details.php',
                    data: function(d) {
                        return {
                            groupID: groupID,
                            grouped: true
                        };
                    },
                    dataSrc: function(json) {
                        // Group events by email
                        const groupedEmails = {};

                        json.data.forEach(event => {
                            if (!groupedEmails[event.emailAddress]) {
                                groupedEmails[event.emailAddress] = {
                                    emailAddress: event.emailAddress,
                                    currentStatus: event.eventType,
                                    lastTimestamp: event.eventTimestamp,
                                    events: []
                                };
                            }
                            groupedEmails[event.emailAddress].events.push(event);
                        });

                        return Object.values(groupedEmails);
                    },
                    initComplete: function() {
                        let api = this.api();

                        // Add status filter functionality
                        $('#statusFilter').on('change', function() {
                            const status = $(this).val();
                            api.column(1).search(status).draw();
                        });
                    }
                },
                columns: [{
                        data: 'emailAddress',
                        render: function(data) {
                            return `<span class="fw-medium">${data}</span>`;
                        }
                    },
                    {
                        data: 'currentStatus',
                        render: function(data) {
                            return `<span class="status-badge status-${data.toLowerCase()}">${data}</span>`;
                        }
                    },
                    {
                        data: 'lastTimestamp',
                        render: function(data) {
                            return new Date(data).toLocaleString();
                        }
                    },
                    {
                        data: null,
                        render: function(data) {
                            return `<button class="view-timeline-btn" data-email="${data.emailAddress}">
                        View Journey
                    </button>`;
                        }
                    }
                ],
                order: [
                    [2, 'desc']
                ],
                pageLength: 25
            });

            // Handle timeline button click
            $('#eventDetails').on('click', '.view-timeline-btn', function() {
                const email = $(this).data('email');
                showMessageTimeline(email);
            });


            function showMessageTimeline(email) {
                $.ajax({
                    url: 'ajax/Marketing-Email-Reports/fetch-email-timeline.php',
                    data: {
                        groupID: groupID,
                        email: email
                    },
                    success: function(response) {
                        if (response.success) {
                            const events = response.data;

                            // Calculate summary stats
                            const summary = {
                                total: events.length,
                                opens: events.filter(e => e.eventType.toLowerCase() === 'open').length,
                                clicks: events.filter(e => e.eventType.toLowerCase() === 'click').length,
                                delivered: events.filter(e => e.eventType.toLowerCase() === 'delivered').length
                            };

                            // Build summary HTML
                            let summaryHtml = `
                            <div class="timeline-summary">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <h5 class="mb-1">${email}</h5>
                                        <span class="badge stats-badge">${summary.total} Events</span>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-around">
                                    <div class="text-center">
                                        <div class="h4 mb-0">${summary.delivered}</div>
                                        <small class="text-muted">Delivered</small>
                                    </div>
                                    <div class="text-center">
                                        <div class="h4 mb-0">${summary.opens}</div>
                                        <small class="text-muted">Opens</small>
                                    </div>
                                    <div class="text-center">
                                        <div class="h4 mb-0">${summary.clicks}</div>
                                        <small class="text-muted">Clicks</small>
                                    </div>
                                </div>
                            </div>
                            <button class="timeline-toggle mb-3" onclick="toggleTimeline()">
                                <i class="fas fa-chevron-down"></i> View Detailed Timeline
                            </button>
                            <div class="timeline-container" style="display: none;">`;

                            // Build timeline HTML
                            events.forEach(event => {
                                const eventClass = getEventClass(event.eventType);
                                const icon = getEventIcon(event.eventType);

                                summaryHtml += `
                                <div class="timeline-item">
                                    <div class="d-flex">
                                        ${icon}
                                        <div class="ms-3 flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <div class="event-type">${event.eventType}</div>
                                                    <div class="time text-muted">${new Date(event.eventTimestamp).toLocaleString()}</div>
                                                </div>
                                            </div>`;

                                if (event.eventType.toLowerCase() === 'click' && event.clickURL) {
                                    summaryHtml += `
                                    <div class="click-link" data-url="${event.clickURL}">
                                        <i class="fas fa-mouse-pointer me-1"></i> Clicked Link
                                        <i class="fas fa-external-link-alt ms-1"></i>
                                    </div>`;
                                }

                                summaryHtml += `</div></div></div>`;
                            });

                            summaryHtml += '</div>';

                            // Add timeline toggle function
                            window.toggleTimeline = function() {
                                const $container = $('.timeline-container');
                                const $button = $('.timeline-toggle');
                                if ($container.is(':hidden')) {
                                    $container.slideDown(300);
                                    $button.html('<i class="fas fa-chevron-up"></i> Hide Detailed Timeline');
                                } else {
                                    $container.slideUp(300);
                                    $button.html('<i class="fas fa-chevron-down"></i> View Detailed Timeline');
                                }
                            };

                            // Show SweetAlert2 modal
                            Swal.fire({
                                title: 'Message Journey',
                                html: summaryHtml,
                                showCloseButton: true,
                                showConfirmButton: false,
                                customClass: {
                                    container: 'timeline-modal-container',
                                    popup: 'timeline-modal-popup'
                                },
                                didRender: () => {
                                    // Initialize tooltips after modal is rendered
                                    let $tooltip = $('<div class="click-url-tooltip"></div>').appendTo('body');

                                    $(document).on('mouseenter', '.click-link', function(e) {
                                        const url = $(this).data('url');
                                        //$tooltip.text(url).show();
                                        $tooltip.fadeIn(200);

                                        // Position tooltip
                                        const rect = $(this)[0].getBoundingClientRect();
                                        const tooltipX = Math.min(rect.left, $(window).width() - $tooltip.outerWidth() - 20);
                                        const tooltipY = rect.bottom + 5;

                                        $tooltip.css({
                                            left: tooltipX,
                                            top: tooltipY
                                        });
                                    });

                                    $(document).on('mouseleave', '.click-link', function() {
                                        $tooltip.fadeOut(200);
                                    });

                                    // Clean up tooltip when modal closes
                                    Swal.getPopup().addEventListener('mousedown', (e) => {
                                        if (e.target.classList.contains('swal2-close')) {
                                            $tooltip.remove();
                                        }
                                    });
                                },
                                willClose: () => {
                                    cleanupTooltip();
                                }
                            });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: 'Failed to load message timeline',
                                icon: 'error'
                            });
                        }
                    }
                });
            }

            function cleanupTooltip() {
                $('.click-url-tooltip').remove();
                $(document).off('mouseenter mouseleave', '.click-link');
            }



            //get icons for different event types
            function getEventIcon(eventType) {
                switch (eventType.toLowerCase()) {
                    case 'delivered':
                        return '<i class="fas fa-check-circle text-success fa-lg"></i>';
                    case 'open':
                        return '<i class="fas fa-envelope-open text-primary fa-lg"></i>';
                    case 'click':
                        return '<i class="fas fa-mouse-pointer text-info fa-lg"></i>';
                    case 'bounce':
                        return '<i class="fas fa-times-circle text-danger fa-lg"></i>';
                    case 'deferred':
                        return '<i class="fas fa-clock text-warning fa-lg"></i>';
                    case 'processed':
                        return '<i class="fas fa-cog text-primary fa-lg"></i>';
                    default:
                        return '<i class="fas fa-circle text-secondary fa-lg"></i>';
                }
            }

            function getEventClass(eventType) {
                switch (eventType.toLowerCase()) {
                    case 'delivered':
                        return 'success';
                    case 'open':
                    case 'click':
                        return 'info';
                    case 'deferred':
                        return 'warning';
                    case 'bounce':
                    case 'dropped':
                        return 'danger';
                    default:
                        return '';
                }
            }


            //
            function getEventDetails(event) {
                let details = '<div class="event-details">';

                switch (event.eventType.toLowerCase()) {
                    case 'delivered':
                        details += `<div>Successfully delivered to recipient</div>`;
                        break;
                    case 'open':
                        details += `<div>Email opened by recipient</div>`;
                        if (event.userAgent) {
                            details += `<div class="text-muted small">Device: ${event.userAgent}</div>`;
                        }
                        break;
                    case 'click':
                        details += `<div>Recipient clicked a link</div>`;
                        if (event.clickURL) {
                            details += `
                    <div class="text-muted small mt-1">
                        Link clicked: <span class="text-primary">${event.clickURL}</span>
                    </div>`;
                        }
                        break;
                    case 'bounce':
                        details += `<div>Delivery failed</div>`;
                        if (event.eventStatus) {
                            details += `<div class="text-danger small">Reason: ${event.eventStatus}</div>`;
                        }
                        break;
                    case 'deferred':
                        details += `<div>Delivery temporarily delayed</div>`;
                        if (event.eventStatus) {
                            details += `<div class="text-warning small">Status: ${event.eventStatus}</div>`;
                        }
                        break;
                }

                details += '</div>';
                return details;
            }

            function loadChartData() {
                $.ajax({
                    url: 'ajax/Marketing-Email-Reports/fetch-engagement-data.php',
                    data: {
                        groupID: groupID,
                        days: $('#dateRange').val()
                    },
                    success: function(response) {
                        console.log('Engagement Data Response:', response);
                        if (response.success) {
                            updateChart(response.data);
                            updateStats(response.data.summary);
                        } else {
                            console.error('Error in response:', response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading chart data:', error);
                    }
                });
            }

            function updateStats(summary) {
                if (!summary) return;

                const totalEmails = summary.total_delivered || 1;

                // Update raw numbers with null checks
                $('#uniqueOpens').text((summary.unique_opens || 0).toLocaleString());
                $('#uniqueClicks').text((summary.unique_clicks || 0).toLocaleString());
                $('#bounceCount').text((summary.bounceCount || 0).toLocaleString());
                $('#spamReports').text((summary.spamReportCount || 0).toLocaleString());

                // Update metrics table
                $('#deliveredCountTable').text((summary.total_delivered || 0).toLocaleString());
                $('#totalOpensCountTable').text((summary.total_opens || 0).toLocaleString()); // New ID
                $('#uniqueOpensCountTable').text((summary.unique_opens || 0).toLocaleString()); // New ID
                $('#totalClicksCountTable').text((summary.total_clicks || 0).toLocaleString()); // New ID
                $('#uniqueClicksCountTable').text((summary.unique_clicks || 0).toLocaleString()); // New ID
                $('#bounceCountTable').text((summary.bounceCount || 0).toLocaleString());
                $('#spamCountTable').text((summary.spamReportCount || 0).toLocaleString());

                // Calculate percentages
                $('#deliveredPercentage').text('100%');
                $('#totalOpensPercentage').text(((summary.total_opens / totalEmails) * 100 || 0).toFixed(1) + '%'); // New ID
                $('#uniqueOpensPercentage').text(((summary.unique_opens / totalEmails) * 100 || 0).toFixed(1) + '%'); // New ID
                $('#totalClicksPercentage').text(((summary.total_clicks / totalEmails) * 100 || 0).toFixed(1) + '%'); // New ID
                $('#uniqueClicksPercentage').text(((summary.unique_clicks / totalEmails) * 100 || 0).toFixed(1) + '%'); // New ID
                $('#bouncePercentage').text(((summary.bounceCount / totalEmails) * 100 || 0).toFixed(1) + '%');
                $('#spamPercentage').text(((summary.spamReportCount / totalEmails) * 100 || 0).toFixed(1) + '%');
            }


            function loadTopLinks() {
                $.ajax({
                    url: 'ajax/Marketing-Email-Reports/fetch-event-details.php',
                    data: {
                        groupID: groupID,
                        days: $('#dateRange').val()
                    },
                    success: function(response) {
                        console.log('Event Details Response:', response);
                        if (response.topLinks) {
                            updateTopLinks(response.topLinks);
                        }
                    }
                });
            }


            function updateTopLinks(topLinks) {
                console.log('Updating top links with:', topLinks);
                const container = $('#topLinksContainer');
                container.empty();

                if (topLinks && topLinks.length > 0) {
                    console.log('Found links to display:', topLinks.length);
                    const list = $('<div class="top-links-list"></div>');

                    topLinks.forEach((link, index) => {
                        console.log('Processing link:', link);
                        list.append(`
                <div class="top-link-item">
                    <div class="link-rank">#${index + 1}</div>
                    <div class="link-details">
                        <div class="link-url">${truncateUrl(link.url)}</div>
                        <div class="link-clicks">${link.clicks} clicks</div>
                    </div>
                </div>
            `);
                    });

                    container.append(list);
                } else {
                    console.log('No links to display');
                    container.append('<p class="text-muted">No link clicks recorded in this period</p>');
                }
            }

            function truncateUrl(url) {
                const maxLength = 50;
                return url.length > maxLength ? url.substring(0, maxLength) + '...' : url;
            }


            function updateChart(data) {
                const ctx = document.getElementById('engagementChart').getContext('2d');

                if (engagementChart) {
                    engagementChart.destroy();
                }

                engagementChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: [{
                                label: 'Opens',
                                data: data.opens,
                                borderColor: '#4CAF50',
                                backgroundColor: 'rgba(76, 175, 80, 0.1)',
                                fill: true,
                                tension: 0.4
                            },
                            {
                                label: 'Clicks',
                                data: data.clicks,
                                borderColor: '#2196F3',
                                backgroundColor: 'rgba(33, 150, 243, 0.1)',
                                fill: true,
                                tension: 0.4
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            intersect: false,
                            mode: 'index'
                        },
                        plugins: {
                            legend: {
                                position: 'top'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0,0,0,0.05)'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }

            // When the date range changes, update everything
            $('#dateRange').change(function() {
                loadChartData();
                loadTopLinks();
            });

            //initial load
            loadChartData();
            loadTopLinks();
        });


        $(document).ready(function() {
            $('#statusFilter').change(function() {
                let status = $(this).val();
                let table = $('#eventDetails').DataTable();
                table.column(1).search(status).draw();
            });
        });


        // Enhanced Modal JavaScript
        function enhancedShowMessageTimeline(email) {
            // Use the existing ajax call with your existing function
            showMessageTimeline(email);
        }

        // Additional styling for modal after it opens
        $(document).on('DOMNodeInserted', '.swal2-popup', function() {
            // Add additional classes to improve modal styling
            $(this).addClass('timeline-modal-popup');
            $('.swal2-title').addClass('timeline-modal-title');
            $('.swal2-close').addClass('timeline-modal-close');
            $('.swal2-content').addClass('timeline-modal-content');

            // Fix the timeline item styling
            $('.timeline-item').each(function() {
                const eventType = $(this).find('.event-type').text().toLowerCase();
                if (eventType.includes('delivered')) {
                    $(this).addClass('status-delivered');
                } else if (eventType.includes('open')) {
                    $(this).addClass('status-open');
                } else if (eventType.includes('click')) {
                    $(this).addClass('status-click');
                } else if (eventType.includes('bounce')) {
                    $(this).addClass('status-bounce');
                } else if (eventType.includes('deferred')) {
                    $(this).addClass('status-deferred');
                }
            });

            // Center the modal content better
            $('.swal2-html-container').css('margin', '0');
            $('.swal2-html-container').css('padding', '0');
        });

        // Improve tooltip functionality
        $(document).on('mouseenter', '.click-link', function() {
            const url = $(this).data('url');
            if (!$('.click-url-tooltip').length) {
                $('body').append('<div class="click-url-tooltip"></div>');
            }

            $('.click-url-tooltip').text(url).fadeIn(200);

            // Better position tooltip
            const rect = $(this)[0].getBoundingClientRect();
            const tooltipX = Math.min(rect.left, $(window).width() - $('.click-url-tooltip').outerWidth() - 20);
            const tooltipY = rect.bottom + 5;

            $('.click-url-tooltip').css({
                left: tooltipX,
                top: tooltipY
            });
        });

        $(document).on('mouseleave', '.click-link', function() {
            $('.click-url-tooltip').fadeOut(200);
        });
    </script>






</body>

</html>