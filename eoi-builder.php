<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';
get_header_top();
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap4.min.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css">

<style>
    /* SweetAlert Template Selector Styling */
    .swal2-template-selector .swal2-html-container {
        overflow: visible !important;
        /* Allow hover effects to show */
        margin: 0 !important;
        /* Reset default margin */
        padding: 1em;
        /* Add some padding */
    }

    .template-options-container {
        display: flex;
        justify-content: space-around;
        /* Distribute space between items */
        align-items: stretch;
        /* Make items same height */
        gap: 20px;
        /* Add space between the cards */
        padding: 10px 0;
        /* Add vertical padding */
    }

    .template-option {
        flex: 1;
        /* Allow cards to grow and take equal space */
        border: 1px solid #eee;
        border-radius: 0.25rem;
        /* Match Bootstrap card radius */
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background-color: #fff;
        /* White background */
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        /* Subtle shadow */
        display: flex;
        /* Use flexbox for internal alignment */
        flex-direction: column;
        /* Stack content vertically */
        justify-content: space-between;
        /* Push content apart */
    }

    .template-option:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        border-color: #ddd;
        /* Slightly darker border on hover */
    }

    .template-option i.fa-4x {
        /* FontAwesome icon size */
        font-size: 3em;
        /* Adjust size as needed */
        margin-bottom: 15px;
    }

    .template-option h4 {
        font-size: 1.1rem;
        margin-bottom: 10px;
        color: #333;
        /* Darker heading color */
    }

    .template-option p {
        font-size: 0.9rem;
        color: #6c757d;
        /* Bootstrap's text-muted color */
        margin-bottom: 15px;
        flex-grow: 1;
        /* Allow paragraph to take available space */
    }

    .template-option hr {
        margin-top: 1rem;
        margin-bottom: 1rem;
        border: 0;
        border-top: 1px solid rgba(0, 0, 0, 0.1);
    }

    .template-option ul {
        list-style: none;
        padding: 0;
        margin: 0;
        /* Remove default margin */
        text-align: left;
        font-size: 0.9rem;
    }

    .template-option ul li {
        margin-bottom: 8px;
        /* Space between list items */
        color: #555;
        /* List item text color */
    }

    .template-option ul li i {
        margin-right: 8px;
        /* Space after check icon */
        color: #28a745;
        /* Bootstrap's text-success color */
    }


    /* Adjust SweetAlert width */
    .swal2-popup.swal2-template-selector {
        width: 700px !important;

        max-width: 90%;
    }
</style>

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">EOI Builder</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Expression of Interest Builder");
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h4 class="card-title">Expression of Interest Forms</h4>
                                    <button type="button" class="btn btn-info waves-effect waves-light" id="createNewEOI">
                                        <i class="fa fa-plus-circle mr-1"></i> Create New Form
                                    </button>
                                </div>

                                <div class="table-responsive">
                                    <table id="eoiTable" class="table table-striped table-bordered display">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Name</th>
                                                <th>Details</th>
                                                <th>Type</th>
                                                <th>Created</th>
                                                <th>Last Updated</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $result = $scdb->get_results("SELECT * FROM eoi WHERE active = 1 ORDER BY ID DESC");
                                            if ($result) {
                                                foreach ($result as $row) {
                                                    $formType = !empty($row->form_type) ? $row->form_type : 'Standard';
                                            ?>
                                                    <tr>
                                                        <td><?php echo $row->ID; ?></td>
                                                        <td><?php echo htmlspecialchars($row->name); ?></td>
                                                        <td><?php echo htmlspecialchars($row->details); ?></td>
                                                        <td><span class="badge badge-<?php echo ($formType == 'Custom') ? 'primary' : 'info'; ?>"><?php echo $formType; ?></span></td>
                                                        <td>
                                                            <?php echo date('d M Y', strtotime($row->createdAt)); ?>
                                                            <br>
                                                            <small>By: <?php echo htmlspecialchars($row->createdBy); ?></small>
                                                        </td>
                                                        <td>
                                                            <?php echo date('d M Y', strtotime($row->lastUpdated)); ?>
                                                            <br>
                                                            <small>By: <?php echo htmlspecialchars($row->lastUpdatedBy); ?></small>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group" role="group">
                                                                <!-- <button type="button" class="btn btn-info btn-sm editEOI" data-id="<?php echo $row->ID; ?>" data-type="<?php echo $formType; ?>">
                                                                    <i class="fa fa-edit"></i> Edit
                                                                </button>
                                                                <button type="button" class="btn btn-success btn-sm viewEOI" data-id="<?php echo $row->ID; ?>">
                                                                    <i class="fa fa-eye"></i> View
                                                                </button> -->
                                                                <!-- <button type="button" class="btn btn-warning btn-sm duplicateEOI" data-id="<?php echo $row->ID; ?>">
                                                                    <i class="fa fa-copy"></i> Duplicate
                                                                </button> -->
                                                                <button type="button" class="btn btn-danger btn-sm deleteEOI" data-id="<?php echo $row->ID; ?>">
                                                                    <i class="fa fa-trash"></i> Delete
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php }
                                            } else { ?>
                                                <tr>
                                                    <td>-</td>
                                                    <td>No EOI forms found</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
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

    <!-- Template Selection Modal -->
    <!-- <div class="modal fade" id="templateModal" tabindex="-1" role="dialog" aria-labelledby="templateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="templateModalLabel">Select Form Template</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card template-card" id="standardTemplate">
                                <div class="card-body text-center">
                                    <i class="fas fa-file-alt fa-4x mb-3 text-info"></i>
                                    <h4>Standard EOI Template</h4>
                                    <p class="text-muted">Start with pre-defined contact fields plus your custom questions</p>
                                    <hr>
                                    <ul class="list-unstyled text-left">
                                        <li><i class="fas fa-check text-success mr-2"></i> Contact information fields</li>
                                        <li><i class="fas fa-check text-success mr-2"></i> Address information</li>
                                        <li><i class="fas fa-check text-success mr-2"></i> Add custom fields</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card template-card" id="customTemplate">
                                <div class="card-body text-center">
                                    <i class="fas fa-pencil-ruler fa-4x mb-3 text-primary"></i>
                                    <h4>Custom EOI Template</h4>
                                    <p class="text-muted">Start from scratch and build your form exactly as needed</p>
                                    <hr>
                                    <ul class="list-unstyled text-left">
                                        <li><i class="fas fa-check text-success mr-2"></i> Complete customization</li>
                                        <li><i class="fas fa-check text-success mr-2"></i> No pre-defined fields</li>
                                        <li><i class="fas fa-check text-success mr-2"></i> Full control over layout</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div> -->

    <style>
        /* Fallback styles in case DataTables doesn't work */
        .simple-table {
            width: 100%;
            border-collapse: collapse;
        }

        .simple-table th,
        .simple-table td {
            padding: 8px;
            border: 1px solid #ddd;
        }

        .simple-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: left;
        }

        .simple-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>

    <!-- Try this updated script section at the end of your file -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="dist/js/custom.min.js"></script>
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- DataTables scripts - make sure these come after jQuery but before your custom code -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap4.min.js"></script>


    <script>
        // Put this code in a window.onload to ensure DOM is fully loaded
        window.onload = function() {
            // Initialize DataTable with minimal configuration first
            // Replace your current DataTables initialization with this:
            try {
                // Check if table has any rows first
                if ($('#eoiTable tbody tr').length > 0) {
                    $('#eoiTable').DataTable({
                        paging: true,
                        searching: true,
                        ordering: false,
                        info: true,
                        responsive: false,
                        language: {
                            search: "Search EOI forms: ",
                            searchPlaceholder: "Enter form name...",
                            lengthMenu: "Show _MENU_ forms per page",
                            info: "Showing _START_ to _END_ of _TOTAL_ EOI forms",
                            infoEmpty: "No forms available",
                            infoFiltered: "(filtered from _MAX_ total forms)"
                        }
                    });
                    console.log("DataTable initialized successfully");
                } else {
                    // If no data, just apply basic styling
                    $('#eoiTable').addClass('simple-table');
                    console.log("No data in table, skipping DataTables initialization");
                }
            } catch (e) {
                console.error("DataTable initialization error:", e);
                // Fallback styling
                $('#eoiTable').addClass('simple-table');
            }

            // Button event handlers
            $('#createNewEOI').click(function() {

                const standardHtml = `
                <div class="template-option" id="swal-standard-template">
                    <div>
                        <i class="fas fa-file-alt fa-4x text-info"></i>
                        <h4>Standard EOI Template</h4>
                        <p class="text-muted">Start with pre-defined contact fields plus your custom questions</p>
                    </div>
                    <div>
                        <hr>
                        <ul class="list-unstyled text-left">
                            <li><i class="fas fa-check text-success mr-2"></i> Contact information fields</li>
                            <li><i class="fas fa-check text-success mr-2"></i> Address information</li>
                            <li><i class="fas fa-check text-success mr-2"></i> Add custom fields</li>
                        </ul>
                    </div>
                </div>`;

                const customHtml = `
                <div class="template-option" id="swal-custom-template">
                    <div>
                        <i class="fas fa-pencil-ruler fa-4x text-primary"></i>
                        <h4>Custom EOI Template</h4>
                        <p class="text-muted">Start from scratch and build your form exactly as needed</p>
                    </div>
                    <div>
                        <hr>
                        <ul class="list-unstyled text-left">
                            <li><i class="fas fa-check text-success mr-2"></i> Complete customization</li>
                            <li><i class="fas fa-check text-success mr-2"></i> No pre-defined fields</li>
                            <li><i class="fas fa-check text-success mr-2"></i> Full control over layout</li>
                        </ul>
                    </div>
                </div>`;

                Swal.fire({
                    title: 'Select Form Template',
                    html: `<div class="template-options-container">${standardHtml}${customHtml}</div>`,
                    showConfirmButton: false, //we don't need a confirm button, clicking an option is the action
                    showCancelButton: true,
                    cancelButtonText: 'Cancel',
                    width: '700px',
                    customClass: {
                        popup: 'swal2-template-selector' //add a class for specific styling
                    },
                    didOpen: () => {
                        // Add event listeners after the modal is opened
                        document.getElementById('swal-standard-template').addEventListener('click', () => {
                            Swal.close(); //close the modal
                            window.location.href = 'eoi-create.php?type=standard';
                        });
                        document.getElementById('swal-custom-template').addEventListener('click', () => {
                            Swal.close(); //close the modal
                            window.location.href = 'eoi-create.php?type=custom';
                        });
                    }
                });

            });








            // Other button handlers
            // $(document).on('click', '.editEOI', function() {
            //     const eoiId = $(this).data('id');
            //     const formType = $(this).data('type').toLowerCase();
            //     window.location.href = 'eoi-edit.php?id=' + eoiId + '&type=' + formType;
            // });

            // $(document).on('click', '.viewEOI', function() {
            //     const eoiId = $(this).data('id');
            //     window.location.href = 'eoi-view.php?id=' + eoiId;
            // });

            // $(document).on('click', '.duplicateEOI', function() {
            //     const eoiId = $(this).data('id');

            //     Swal.fire({
            //         title: 'Duplicate EOI Form',
            //         text: "Do you want to create a copy of this form?",
            //         icon: 'question',
            //         showCancelButton: true,
            //         confirmButtonColor: '#3085d6',
            //         cancelButtonColor: '#d33',
            //         confirmButtonText: 'Yes, duplicate it!'
            //     }).then((result) => {
            //         if (result.isConfirmed) {
            //             $.ajax({
            //                 url: 'ajax/EOI-Builder/eoi-duplicate.php',
            //                 type: 'POST',
            //                 data: {
            //                     id: eoiId
            //                 },
            //                 success: function(response) {
            //                     if (response.success) {
            //                         Swal.fire(
            //                             'Duplicated!',
            //                             'EOI form has been duplicated successfully.',
            //                             'success'
            //                         ).then(() => {
            //                             location.reload();
            //                         });
            //                     } else {
            //                         Swal.fire(
            //                             'Error!',
            //                             response.message || 'Failed to duplicate EOI form.',
            //                             'error'
            //                         );
            //                     }
            //                 },
            //                 error: function() {
            //                     Swal.fire(
            //                         'Error!',
            //                         'An error occurred while processing your request.',
            //                         'error'
            //                     );
            //                 }
            //             });
            //         }
            //     });
            // });

            $(document).on('click', '.deleteEOI', function() {
                const eoiId = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: 'ajax/EOI-Builder/eoi-delete.php',
                            type: 'POST',
                            data: {
                                id: eoiId
                            },
                            success: function(response) {
                                if (response === 'success') {
                                    Swal.fire(
                                        'Deleted!',
                                        'EOI form has been deleted.',
                                        'success'
                                    ).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire(
                                        'Error!',
                                        'Failed to delete EOI form.',
                                        'error'
                                    );
                                }
                            },
                            error: function() {
                                Swal.fire(
                                    'Error!',
                                    'An error occurred while processing your request.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });
        };
    </script>
</body>

</html>