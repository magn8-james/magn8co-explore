<?php
/*
 * EOI Submissions Admin Interface
 * Displays and manages EOI form submissions
 */
include '../load.php';

// Check user permissions
if (!isset($auid) || $auid <= 0) {
    header('Location: ../login.php');
    exit;
}

// Process actions
$message = "";
$messageType = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle status updates
    if (isset($_POST['update_status']) && isset($_POST['submission_id']) && isset($_POST['status'])) {
        $submissionId = intval($_POST['submission_id']);
        $status = $scdb->escape($_POST['status']);
        $notes = isset($_POST['notes']) ? $scdb->escape($_POST['notes']) : '';

        $updated = $scdb->update(
            'eoi_submissions',
            ['status' => $status, 'notes' => $notes],
            ['ID' => $submissionId]
        );

        if ($updated) {
            $message = "Submission status updated successfully.";
            $messageType = "success";
        } else {
            $message = "Failed to update submission status.";
            $messageType = "danger";
        }
    }

    // Handle deletion
    if (isset($_POST['delete_submission']) && isset($_POST['submission_id'])) {
        $submissionId = intval($_POST['submission_id']);

        $deleted = $scdb->query("DELETE FROM eoi_submissions WHERE ID = $submissionId");

        if ($deleted) {
            $message = "Submission deleted successfully.";
            $messageType = "success";
        } else {
            $message = "Failed to delete submission.";
            $messageType = "danger";
        }
    }
}

// Get filter parameters
$eoiFilter = isset($_GET['eoi']) ? intval($_GET['eoi']) : 0;
$sourceFilter = isset($_GET['source']) ? intval($_GET['source']) : 0;
$statusFilter = isset($_GET['status']) ? $scdb->escape($_GET['status']) : '';
$dateRangeFilter = isset($_GET['date_range']) ? intval($_GET['date_range']) : 30; // Default 30 days

// Build query conditions
$whereConditions = ["1=1"]; // Always true condition to start

if ($eoiFilter > 0) {
    $whereConditions[] = "s.eoi_id = $eoiFilter";
}
if ($sourceFilter > 0) {
    $whereConditions[] = "s.source_id = $sourceFilter";
}
if (!empty($statusFilter)) {
    $whereConditions[] = "s.status = '$statusFilter'";
}
if ($dateRangeFilter > 0) {
    $dateFilter = date('Y-m-d', strtotime("-$dateRangeFilter days"));
    $whereConditions[] = "DATE(s.submission_date) >= '$dateFilter'";
}

$whereClause = implode(' AND ', $whereConditions);

// Get submissions with pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

$countQuery = "
    SELECT COUNT(*) as total 
    FROM eoi_submissions s
    WHERE $whereClause
";

$totalCount = $scdb->get_var($countQuery);
$totalPages = ceil($totalCount / $perPage);

$submissionsQuery = "
    SELECT 
        s.ID, 
        s.submission_date, 
        s.status,
        s.ip_address,
        e.name as eoi_name,
        l.source as source_name,
        st.source_type as category_name,
        rc.name as campaign_name
    FROM 
        eoi_submissions s
        INNER JOIN eoi e ON s.eoi_id = e.ID
        INNER JOIN lead_sources l ON s.source_id = l.ID
        LEFT JOIN source_types st ON l.categoryID = st.ID
        LEFT JOIN recruiting_campaigns rc ON l.campaignID = rc.ID
    WHERE 
        $whereClause
    ORDER BY 
        s.submission_date DESC
    LIMIT $offset, $perPage
";

$submissions = $scdb->get_results($submissionsQuery);

// Get filter options
$eoiForms = $scdb->get_results("SELECT ID, name FROM eoi WHERE active = 1 ORDER BY name ASC");
$leadSources = $scdb->get_results("SELECT ID, source FROM lead_sources WHERE eoiOrOnline = 'EOI' AND active = 1 ORDER BY source ASC");

get_header_top();
?>
<!-- Additional CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
<style>
    .status-badge {
        font-size: 0.85rem;
        padding: 0.35em 0.65em;
        border-radius: 0.25rem;
    }

    .status-new {
        background-color: #e2f0ff;
        color: #0d6efd;
    }

    .status-contacted {
        background-color: #fff4e2;
        color: #fd7e14;
    }

    .status-converted {
        background-color: #e2ffe5;
        color: #198754;
    }

    .status-rejected {
        background-color: #ffe2e2;
        color: #dc3545;
    }

    .submission-detail-row {
        display: none;
        background-color: #f8f9fa;
    }

    .submission-detail-content {
        padding: 20px;
    }

    .detail-toggle {
        cursor: pointer;
    }

    .filter-form {
        padding: 1.25rem;
        background-color: #f8f9fa;
        border-radius: 0.25rem;
        margin-bottom: 1.5rem;
    }

    .card-header-tab {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stats-card {
        transition: all 0.3s ease;
        cursor: default;
    }

    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
</style>
</head>

<body class="horizontal-nav skin-megna fixed-layout">
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">EOI Submissions</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "EOI Submissions");
                close_breadcrumbs();
                ?>

                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                        <?php echo $message; ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <!-- Stats Overview -->
                <div class="row">
                    <!-- Total Submissions -->
                    <div class="col-md-3">
                        <div class="card stats-card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-primary text-white">
                                            <i class="fas fa-file-alt"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-muted">Total Submissions</div>
                                        <div class="font-weight-bold h3"><?php echo $totalCount; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status Breakdown -->
                    <?php
                    $statusCounts = $scdb->get_results("
                        SELECT status, COUNT(*) as count
                        FROM eoi_submissions s
                        WHERE $whereClause
                        GROUP BY status
                    ");

                    $statusMap = [
                        'new' => ['icon' => 'fa-file-alt', 'bg' => 'bg-info'],
                        'contacted' => ['icon' => 'fa-phone', 'bg' => 'bg-warning'],
                        'converted' => ['icon' => 'fa-check-circle', 'bg' => 'bg-success'],
                        'rejected' => ['icon' => 'fa-times-circle', 'bg' => 'bg-danger']
                    ];

                    $statusCountsAssoc = [];
                    foreach ($statusCounts as $statusCount) {
                        $statusCountsAssoc[$statusCount->status] = $statusCount->count;
                    }

                    foreach (['new', 'contacted', 'converted'] as $status):
                        $count = isset($statusCountsAssoc[$status]) ? $statusCountsAssoc[$status] : 0;
                        $percentage = $totalCount > 0 ? round(($count / $totalCount) * 100) : 0;
                    ?>
                        <div class="col-md-3">
                            <div class="card stats-card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="mr-3">
                                            <div class="icon-circle <?php echo $statusMap[$status]['bg']; ?> text-white">
                                                <i class="fas <?php echo $statusMap[$status]['icon']; ?>"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="small text-muted"><?php echo ucfirst($status); ?></div>
                                            <div class="font-weight-bold h3">
                                                <?php echo $count; ?>
                                                <small class="text-muted">(<?php echo $percentage; ?>%)</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Filter Form -->
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0">Filter Submissions</h4>
                    </div>
                    <div class="card-body filter-form">
                        <form method="get" action="" class="row">
                            <div class="col-md-3 mb-3">
                                <label for="eoi">EOI Form</label>
                                <select class="form-control" id="eoi" name="eoi">
                                    <option value="">All Forms</option>
                                    <?php foreach ($eoiForms as $form): ?>
                                        <option value="<?php echo $form->ID; ?>" <?php echo $eoiFilter == $form->ID ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($form->name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="source">Lead Source</label>
                                <select class="form-control" id="source" name="source">
                                    <option value="">All Sources</option>
                                    <?php foreach ($leadSources as $source): ?>
                                        <option value="<?php echo $source->ID; ?>" <?php echo $sourceFilter == $source->ID ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($source->source); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="status">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="">All Statuses</option>
                                    <option value="new" <?php echo $statusFilter === 'new' ? 'selected' : ''; ?>>New</option>
                                    <option value="contacted" <?php echo $statusFilter === 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                                    <option value="converted" <?php echo $statusFilter === 'converted' ? 'selected' : ''; ?>>Converted</option>
                                    <option value="rejected" <?php echo $statusFilter === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="date_range">Date Range</label>
                                <select class="form-control" id="date_range" name="date_range">
                                    <option value="7" <?php echo $dateRangeFilter === 7 ? 'selected' : ''; ?>>Last 7 days</option>
                                    <option value="30" <?php echo $dateRangeFilter === 30 ? 'selected' : ''; ?>>Last 30 days</option>
                                    <option value="90" <?php echo $dateRangeFilter === 90 ? 'selected' : ''; ?>>Last 90 days</option>
                                    <option value="180" <?php echo $dateRangeFilter === 180 ? 'selected' : ''; ?>>Last 6 months</option>
                                    <option value="365" <?php echo $dateRangeFilter === 365 ? 'selected' : ''; ?>>Last year</option>
                                    <option value="0" <?php echo $dateRangeFilter === 0 ? 'selected' : ''; ?>>All time</option>
                                </select>
                            </div>

                            <div class="col-md-12 text-right">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter"></i> Apply Filters
                                </button>
                                <a href="eoi-submissions.php" class="btn btn-secondary">
                                    <i class="fas fa-undo"></i> Reset
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Submissions Table -->
                <div class="card">
                    <div class="card-header bg-info text-white card-header-tab">
                        <h4 class="mb-0">EOI Submissions</h4>
                        <div>
                            <a href="eoi-export.php<?php echo !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : ''; ?>" class="btn btn-light">
                                <i class="fas fa-file-excel"></i> Export to Excel
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (empty($submissions)): ?>
                            <div class="alert alert-info">
                                No submissions found matching your criteria.
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered" id="submissionsTable">
                                    <thead>
                                        <tr>
                                            <th style="width: 40px"></th>
                                            <th>ID</th>
                                            <th>Date</th>
                                            <th>EOI Form</th>
                                            <th>Source</th>
                                            <th>Campaign</th>
                                            <th>Status</th>
                                            <th>IP Address</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($submissions as $submission): ?>
                                            <tr class="parent-row" data-id="<?php echo $submission->ID; ?>">
                                                <td class="text-center detail-toggle" data-id="<?php echo $submission->ID; ?>">
                                                    <i class="fas fa-plus-circle text-primary"></i>
                                                </td>
                                                <td>#<?php echo $submission->ID; ?></td>
                                                <td><?php echo date('d/m/Y H:i', strtotime($submission->submission_date)); ?></td>
                                                <td><?php echo htmlspecialchars($submission->eoi_name); ?></td>
                                                <td>
                                                    <?php echo htmlspecialchars($submission->source_name); ?>
                                                    <?php if (!empty($submission->category_name)): ?>
                                                        <span class="badge badge-light"><?php echo htmlspecialchars($submission->category_name); ?></span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo !empty($submission->campaign_name) ? htmlspecialchars($submission->campaign_name) : '-'; ?></td>
                                                <td>
                                                    <span class="badge status-badge status-<?php echo $submission->status; ?>">
                                                        <?php echo ucfirst($submission->status); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo $submission->ip_address; ?></td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" class="btn btn-info btn-sm update-status" data-id="<?php echo $submission->ID; ?>">
                                                            <i class="fas fa-edit"></i> Update Status
                                                        </button>
                                                        <button type="button" class="btn btn-danger btn-sm delete-submission" data-id="<?php echo $submission->ID; ?>">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr class="submission-detail-row" id="detail-<?php echo $submission->ID; ?>">
                                                <td colspan="9" class="submission-detail-content">
                                                    <div class="loading-spinner text-center">
                                                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                                                        <p>Loading submission details...</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <?php if ($totalPages > 1): ?>
                                <div class="mt-4">
                                    <nav aria-label="Page navigation">
                                        <ul class="pagination justify-content-center">
                                            <?php if ($page > 1): ?>
                                                <li class="page-item">
                                                    <a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo !empty($_GET) ? '&' . http_build_query(array_diff_key($_GET, ['page' => ''])) : ''; ?>">
                                                        Previous
                                                    </a>
                                                </li>
                                            <?php endif; ?>

                                            <?php
                                            $startPage = max(1, min($page - 2, $totalPages - 4));
                                            $endPage = min($totalPages, $startPage + 4);

                                            for ($i = $startPage; $i <= $endPage; $i++):
                                            ?>
                                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                                    <a class="page-link" href="?page=<?php echo $i; ?><?php echo !empty($_GET) ? '&' . http_build_query(array_diff_key($_GET, ['page' => ''])) : ''; ?>">
                                                        <?php echo $i; ?>
                                                    </a>
                                                </li>
                                            <?php endfor; ?>

                                            <?php if ($page < $totalPages): ?>
                                                <li class="page-item">
                                                    <a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo !empty($_GET) ? '&' . http_build_query(array_diff_key($_GET, ['page' => ''])) : ''; ?>">
                                                        Next
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </nav>
                                </div>
                            <?php endif; ?>

                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <footer class="footer">
            <?php include("../inc/footer-text.php"); ?>
        </footer>
    </div>

    <div class="modal fade" id="updateStatusModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">Update Submission Status</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" action="">
                    <div class="modal-body">
                        <input type="hidden" name="submission_id" id="status_submission_id">

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-control" name="status" id="status_select" required>
                                <option value="new">New</option>
                                <option value="contacted">Contacted</option>
                                <option value="converted">Converted</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea class="form-control" name="notes" id="status_notes" rows="3"></textarea>
                            <small class="form-text text-muted">Add any relevant notes about this submission or status change.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Confirm Deletion</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this submission? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <form method="post" action="">
                        <input type="hidden" name="submission_id" id="delete_submission_id">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="delete_submission" class="btn btn-danger">Delete Submission</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="../assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <script src="../assets/node_modules/popper/popper.min.js"></script>
    <script src="../assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="../dist/js/perfect-scrollbar.jquery.min.js"></script>
    <script src="../dist/js/custom.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize DataTable without pagination (we're using our own server-side pagination)
            $('#submissionsTable').DataTable({
                "paging": false,
                "searching": false,
                "info": false,
                "ordering": false
            });

            // Toggling submission details
            $(document).on('click', '.detail-toggle', function() {
                const submissionId = $(this).data('id');
                const detailRow = $(`#detail-${submissionId}`);
                const icon = $(this).find('i');

                // Toggle icon
                icon.toggleClass('fa-plus-circle fa-minus-circle');

                // Toggle detail row
                detailRow.toggle();

                // If showing and not yet loaded, fetch details
                if (detailRow.is(':visible') && detailRow.find('.submission-details').length === 0) {
                    fetchSubmissionDetails(submissionId);
                }
            });

            // Update status button click
            $('.update-status').click(function() {
                const submissionId = $(this).data('id');

                // Fetch current status and notes
                $.ajax({
                    url: 'ajax/get-submission-status.php',
                    type: 'GET',
                    data: {
                        id: submissionId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            $('#status_submission_id').val(submissionId);
                            $('#status_select').val(response.status);
                            $('#status_notes').val(response.notes);
                            $('#updateStatusModal').modal('show');
                        } else {
                            alert('Error fetching submission status: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('An error occurred while fetching the submission status.');
                    }
                });
            });

            // Delete submission button click
            $('.delete-submission').click(function() {
                const submissionId = $(this).data('id');
                $('#delete_submission_id').val(submissionId);
                $('#deleteModal').modal('show');
            });

            // Function to fetch submission details
            function fetchSubmissionDetails(submissionId) {
                const detailCell = $(`#detail-${submissionId} td`);

                $.ajax({
                    url: 'ajax/get-submission-details.php',
                    type: 'GET',
                    data: {
                        id: submissionId
                    },
                    dataType: 'html',
                    success: function(response) {
                        detailCell.html(response);
                    },
                    error: function() {
                        detailCell.html('<div class="alert alert-danger">Error loading submission details.</div>');
                    }
                });
            }
        });
    </script>
</body>

</html>