<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include '../load.php';


get_header_top();
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

</head>


<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->


    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Online Form </p>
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

                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Online-form-setting");
                bread_button("Add Source", "/online-form-new/add-new-online-form-source.php", "plus-square");
                close_breadcrumbs();
                ?>


                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive mt-40">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Source Name</th>
                                                <th>Source Category</th>
                                                <th>Form Type</th>
                                                <th>Weblink</th>
                                                <th>Date Created</th>
                                                <th>Date Updated</th>
                                                <th>Tools</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $sources = $scdb->get_results("SELECT * FROM lead_sources WHERE active = 1 ORDER BY source ASC");
                                            foreach ($sources as $source) {
                                                $type = $scdb->get_var("SELECT source_type FROM source_types WHERE ID = '" . $source->categoryID . "';");

                                            ?>
                                                <!-- Updated table row with ID and AJAX delete button -->
                                                <tr id="source-row-<?php echo $source->ID; ?>">
                                                    <td><?php echo $source->source; ?></td>
                                                    <td><?php echo $type; ?></td>
                                                    <td><?php echo $source->eoiOrOnline ?></td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <button class="btn btn-sm btn-outline-info copy-link-btn mr-2"
                                                                data-weblink="<?php echo $source->weblink; ?>"
                                                                title="Copy form link to clipboard">
                                                                <i class="fas fa-copy mr-1"></i> Copy Form Link
                                                            </button>
                                                            <span class="badge badge-light view-link" style="cursor: pointer;" data-weblink="<?php echo $source->weblink; ?>">View</span>
                                                        </div>
                                                    </td>
                                                    <td><?php echo date('d/m/Y H:i:s', $source->dateCreated) ?></td>
                                                    <td><?php if (!empty($source->dateUpdated)) echo date('d/m/Y H:i:s', $source->dateUpdated) ?></td>
                                                    <td>
                                                        <a href="/online-form-new/edit-online-form-source.php?id=<?php echo $source->ID; ?>" title="edit profile" class="btn-icon">
                                                            <i class="fas fa-pencil-alt fa-lg"></i>
                                                        </a> &nbsp;
                                                        <?php if ($aul == 1) { ?>
                                                            <a href="#" class="btn-icon delete-source"
                                                                data-id="<?php echo $source->ID; ?>"
                                                                data-source="<?php echo htmlspecialchars($source->source); ?>"
                                                                title="Delete Source">
                                                                <i class="fas fa-trash-alt fa-lg" style="color: red;"></i>
                                                            </a>
                                                        <?php } ?>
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


        <style>
            .copy-link-btn {
                transition: all 0.2s ease;
            }

            .copy-link-btn:hover {
                background-color: #007bff !important;
                color: white !important;
            }


            .table td {
                vertical-align: middle !important;
            }
        </style>

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>

    <script src="../assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <script src="../assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!--Custom JavaScript -->
    <script src="../dist/js/custom.min.js"></script>
    <script src="../assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="../assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script src="../dist/js/perfect-scrollbar.jquery.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>
        // Your custom JavaScript code here
    </script>


    <script>
        $(function() {
            $('#example').DataTable({
                "order": [
                    [1, 'asc']
                ],
                "displayLength": 25,
            });
        });



        $(document).ready(function() {

            //handle the delete button click
            $('.delete-source').on('click', function(e) {
                e.preventDefault();

                const sourceId = $(this).data('id');
                const sourceName = $(this).data('source');

                //show SweetAlert2 confirmation dialog
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'You are about to delete the source "' + sourceName + '"',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        //send AJAX request to deactivate source
                        $.ajax({
                            url: '/online-form-new/ajax/deactivate-online-form-source.php',
                            type: 'POST',
                            data: {
                                id: sourceId,
                                ajax: 1
                            },
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    //find the row and remove it from the table
                                    const table = $('#example').DataTable();
                                    const row = $('#source-row-' + sourceId);

                                    table
                                        .row(row)
                                        .remove()
                                        .draw();

                                    // Show success message with SweetAlert2 toast
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Deleted!',
                                        text: 'The source has been deleted.',
                                        toast: true,
                                        position: 'top-end',
                                        showConfirmButton: false,
                                        timer: 3000,
                                        timerProgressBar: true
                                    });
                                } else {
                                    // Show error message
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: response.message || 'Failed to delete the source',
                                        toast: true,
                                        position: 'top-end',
                                        showConfirmButton: false,
                                        timer: 3000,
                                        timerProgressBar: true
                                    });
                                }
                            },
                            error: function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Server Error',
                                    text: 'Could not connect to the server',
                                    toast: true,
                                    position: 'top-end',
                                    showConfirmButton: false,
                                    timer: 3000,
                                    timerProgressBar: true
                                });
                            }
                        });
                    }
                });
            });



            $('.copy-link-btn').on('click', function(e) {
                e.preventDefault();
                const weblink = $(this).data('weblink');

                // Create temporary input element
                const tempInput = document.createElement('input');
                tempInput.value = weblink;
                document.body.appendChild(tempInput);

                // Select and copy the text
                tempInput.select();
                document.execCommand('copy');

                // Remove the temporary element
                document.body.removeChild(tempInput);

                // Show success toast
                Swal.fire({
                    icon: 'success',
                    title: 'Copied!',
                    text: 'The form link has been copied to clipboard',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });

                // Visual feedback on the button
                const $btn = $(this);
                const originalText = $btn.html();
                $btn.html('<i class="fas fa-check mr-1"></i> Copied!');

                setTimeout(function() {
                    $btn.html(originalText);
                }, 2000);
            });

            //handle view link click
            $('.view-link').on('click', function() {
                const weblink = $(this).data('weblink');

                //show weblink in a modal
                Swal.fire({
                    title: 'Form Link',
                    html: '<div class="input-group">' +
                        '<input type="text" class="form-control" value="' + weblink + '" readonly>' +
                        '<div class="input-group-append">' +
                        '<button class="btn btn-outline-secondary modal-copy-btn" type="button">Copy</button>' +
                        '</div></div>' +
                        '<div class="mt-3"><a href="' + weblink + '" target="_blank" class="btn btn-info">Open Form</a></div>',
                    showConfirmButton: false,
                    showCloseButton: true,
                    width: '600px',
                    didOpen: () => {
                        //add copy functionality to the copy button inside the modal
                        $('.modal-copy-btn').on('click', function() {
                            const modalInput = $(this).closest('.input-group').find('input');
                            modalInput.select();
                            document.execCommand('copy');

                            $(this).text('Copied!');
                            setTimeout(() => {
                                $(this).text('Copy');
                            }, 2000);
                        });
                    }
                });
            });

        })
    </script>
</body>

</html>