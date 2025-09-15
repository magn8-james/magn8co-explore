<?php
include 'load.php';
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<link href="assets/node_modules/dropify/dist/css/dropify.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label"></p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <!-- Update the form content -->
            <div class="container py-4">
                <div class="row justify-content-center">
                    <div class="col-xl-10">
                        <div class="card rounded-lg shadow">
                            <div class="card-header text-white rounded-top" style="background-color: var(--primaryColour, #211047);">
                                <h4 class="mb-0">CSV Upload</h4>
                            </div>
                            <div class="card-body p-4">
                                <form id="csvUploadForm" method="POST" enctype="multipart/form-data">
                                    <!-- Notes Section -->
                                    <div class="form-group mb-4">
                                        <label for="csvNotes" class="form-label">Notes on CSV Group</label>
                                        <textarea class="form-control" id="csvNotes" name="csvNotes" rows="3"
                                            placeholder="Enter any notes or description for this CSV group"></textarea>
                                    </div>

                                    <!-- Campaign Selection -->
                                    <div class="form-group mb-4">
                                        <label for="campaign" class="form-label">Select Campaign</label>
                                        <select name="campaign" id="campaign" class="form-control" required>
                                            <option value="" selected>--- Please Select ---</option>
                                            <?php
                                            $emails = $scdb->get_results("SELECT * FROM marketing_emails WHERE active = 1;");
                                            foreach ($emails as $email) {
                                            ?>
                                                <option value="<?php echo $email->ID; ?>">
                                                    <?php echo htmlspecialchars($email->name); ?>
                                                </option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>



                                    <!-- sender email-->
                                    <div class="form-group mb-4">
                                        <label for="senderEmail" class="form-label">Sender Email</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-at"></i></span>
                                            </div>
                                            <select name="senderEmail" id="senderEmail" class="form-control" required>
                                                <option value="info@netcomtraining.co.uk">Netcom Training (info@netcomtraining.co.uk)</option>
                                                <?php
                                                $userEmail = $scdb->get_var("SELECT emailAddress FROM admin_users WHERE userID = '" . $auid . "'");
                                                if ($userEmail) {
                                                    echo '<option value="' . htmlspecialchars($userEmail) . '">My Email (' . htmlspecialchars($userEmail) . ')</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group mb-4">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <label for="scheduleDate" class="form-label">Schedule Date</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                                    </div>
                                                    <input type="date" name="scheduleDate" id="scheduleDate" class="form-control"
                                                        min="<?php echo date('Y-m-d'); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <label for="scheduleTime" class="form-label">Schedule Time</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                                    </div>
                                                    <input type="time" name="scheduleTime" id="scheduleTime" class="form-control" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- CSV Upload Section -->
                                    <div class="form-group mb-4">
                                        <input type="file" name="csv_file" class="dropify"
                                            data-allowed-file-extensions="csv"
                                            data-max-file-size="10M"
                                            data-height="200"
                                            data-show-remove="true"
                                            data-show-errors="true"
                                            data-errors-position="outside"
                                            data-allowed-formats="landscape"
                                            data-max-file-size-preview="3M"
                                            data-default-file=""
                                            data-show-loader="true"
                                            data-show-preview="false" />
                                        <p class="text-muted mt-2">
                                            <small>
                                                <strong>Note:</strong> File should contain columns: Email, Firstname, Lastname, Phone<br>
                                                If using Excel, please save as CSV (File > Save As > CSV) before uploading
                                            </small>
                                        </p>
                                    </div>

                                    <button type="submit" class="btn btn-primary px-4 py-2" name="add_tj_csv" value="add_tj_csv">
                                        Upload and Process
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>

        <div style="height: 200px"></div>

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>

    <style>
        :root {
            /* Default values that will be overridden by setCSSVariables() */
            --primaryColour: #211047;
            --secondaryColour: #2a1659;
            --topbarColour: #021327;
            --textColour: #FFFFFF;
            --sectionColour: #707070;
            --backgroundColor: #f4f6f8;
            --cardBackground: #ffffff;
            --borderColor: #ced4da;
            --footerBackground: #ffffff;
        }

        .card {
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            transition: all 0.3s ease;
            background-color: var(--cardBackground, #ffffff);
        }

        .card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .card-header {
            background-color: var(--primaryColour, #211047) !important;
            color: var(--textColour, #ffffff) !important;
        }

        .form-control {
            height: calc(2.5rem + 2px);
            padding: 0.5rem 1rem;
            font-size: 1rem;
            line-height: 1.5;
            border: 1px solid var(--borderColor, #ced4da);
            border-radius: 0.25rem;
            transition: all 0.2s ease-in-out;
            background-color: var(--cardBackground, #ffffff);
        }

        .form-control:focus {
            border-color: var(--primaryColour, #211047);
            box-shadow: 0 0 0 0.2rem rgba(var(--primaryColour-rgb, 33, 16, 71), 0.25);
        }

        select.form-control {
            padding-right: 2rem;
            background-color: var(--cardBackground, #fff);
            background-clip: padding-box;
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px 12px;
        }

        /* Custom Dropify Styling */
        .dropify-wrapper {
            border: 2px dashed var(--primaryColour, #211047);
            background: var(--backgroundColor, #f8f9fa);
        }

        .dropify-wrapper:hover {
            background: #e9ecef;
            border-color: var(--secondaryColour, #160b2f);
        }

        .dropify-wrapper .dropify-message p {
            font-size: 1.1rem;
            color: var(--primaryColour, #211047);
        }

        .dropify-wrapper .dropify-preview {
            background-color: var(--backgroundColor, #f8f9fa);
        }

        /* Ensure text alignment */
        .text-muted {
            color: #6c757d !important;
        }

        textarea.form-control {
            min-height: calc(1.5em + 0.75rem + 2px);
            height: auto;
        }

        /* Button styling */
        .btn-primary {
            background-color: var(--primaryColour, #211047) !important;
            border-color: var(--primaryColour, #211047) !important;
            color: var(--textColour, #ffffff) !important;
        }

        .btn-primary:hover {
            background-color: var(--secondaryColour, #2a1659) !important;
            border-color: var(--secondaryColour, #2a1659) !important;
        }

        /* Input group styling */
        .input-group-text {
            background-color: var(--backgroundColor, #f8f9fa);
            border-color: var(--borderColor, #ced4da);
        }

        /* Ensure SweetAlert matches theme */
        .swal2-confirm.swal2-styled {
            background-color: var(--primaryColour, #211047) !important;
        }
    </style>

    <!-- Core Scripts -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="dist/js/waves.js"></script>
    <script src="dist/js/sidebarmenu.js"></script>
    <script src="dist/js/custom.min.js"></script>

    <script>
        $(document).ready(function() {
            // Function to convert hex to RGB for CSS variables
            function hexToRgb(hex) {
                // Remove the hash if it exists
                hex = hex.replace('#', '');

                // Parse the hex values
                var r = parseInt(hex.substring(0, 2), 16);
                var g = parseInt(hex.substring(2, 4), 16);
                var b = parseInt(hex.substring(4, 6), 16);

                return r + ', ' + g + ', ' + b;
            }

            // Set RGB values for the primary color (used for transparency)
            const primaryColor = getComputedStyle(document.documentElement).getPropertyValue('--primaryColour').trim();
            if (primaryColor && primaryColor.startsWith('#')) {
                document.documentElement.style.setProperty('--primaryColour-rgb', hexToRgb(primaryColor));
            }

            // Initialize Dropify
            $('.dropify').dropify({
                messages: {
                    default: 'Drag and drop a CSV file here or click',
                    replace: 'Drag and drop or click to replace',
                    remove: 'Remove',
                    error: 'Sorry, the file is too large'
                },
                error: {
                    fileSize: 'The file size is too big ({{ value }} max).',
                    minWidth: 'The image width is too small ({{ value }}}px min).',
                    maxWidth: 'The image width is too big ({{ value }}}px max).',
                    minHeight: 'The image height is too small ({{ value }}}px min).',
                    maxHeight: 'The image height is too big ({{ value }}px max).',
                    imageFormat: 'The image format is not allowed ({{ value }} only).',
                    fileExtension: 'The file is not allowed (CSV only)'
                }
            });

            // Set minimum time based on selected date
            $("#scheduleDate").on('change', function() {
                const selectedDate = $(this).val();
                const today = new Date().toISOString().split('T')[0];

                if (selectedDate === today) {
                    const now = new Date();
                    let hours = now.getHours();
                    let minutes = now.getMinutes();
                    hours = hours < 10 ? '0' + hours : hours;
                    minutes = minutes < 10 ? '0' + minutes : minutes;
                    $("#scheduleTime").attr('min', hours + ':' + minutes);
                } else {
                    $("#scheduleTime").removeAttr('min');
                }
            });

            $("#csvUploadForm").on("submit", function(e) {
                e.preventDefault();

                // Validate form fields
                const campaign = $("#campaign").val();
                const senderEmail = $("#senderEmail").val();
                const scheduleDate = $("#scheduleDate").val();
                const scheduleTime = $("#scheduleTime").val();
                const csvFile = $(".dropify")[0].files[0];

                if (!campaign) {
                    Swal.fire({
                        title: 'Campaign Required',
                        text: 'Please select a campaign before uploading',
                        icon: 'warning',
                        confirmButtonColor: 'var(--primaryColour, #211047)'
                    });
                    return;
                }

                if (!senderEmail) {
                    Swal.fire({
                        title: 'Sender Email Required',
                        text: 'Please select a sender email',
                        icon: 'warning',
                        confirmButtonColor: 'var(--primaryColour, #211047)'
                    });
                    return;
                }

                if (!scheduleDate || !scheduleTime) {
                    Swal.fire({
                        title: 'Schedule Required',
                        text: 'Please set both date and time for scheduling',
                        icon: 'warning',
                        confirmButtonColor: 'var(--primaryColour, #211047)'
                    });
                    return;
                }

                // Validate schedule is in the future
                const scheduleDateTime = new Date(scheduleDate + ' ' + scheduleTime);
                const now = new Date();
                if (scheduleDateTime <= now) {
                    Swal.fire({
                        title: 'Invalid Schedule',
                        text: 'Schedule time must be in the future',
                        icon: 'warning',
                        confirmButtonColor: 'var(--primaryColour, #211047)'
                    });
                    return;
                }

                if (!csvFile) {
                    Swal.fire({
                        title: 'File Required',
                        text: 'Please select a CSV file to upload',
                        icon: 'warning',
                        confirmButtonColor: 'var(--primaryColour, #211047)'
                    });
                    return;
                }

                // Show loading state
                Swal.fire({
                    title: 'Processing...',
                    text: 'Uploading and processing your CSV file',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                var formData = new FormData(this);

                $.ajax({
                    url: 'process-csv-upload-marketing.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        try {
                            console.log('Raw response:', response); // For debugging
                            var result = typeof response === 'object' ? response : JSON.parse(response);

                            if (result.success) {
                                Swal.fire({
                                    title: 'Success!',
                                    text: result.message,
                                    icon: 'success',
                                    confirmButtonColor: 'var(--primaryColour, #211047)'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.href = 'marketing-message-centre-dashboard.php';
                                    }
                                });
                            } else {
                                Swal.fire({
                                    title: 'Error',
                                    text: result.message || 'An error occurred while processing the request',
                                    icon: 'error',
                                    confirmButtonColor: 'var(--primaryColour, #211047)'
                                });
                            }
                        } catch (e) {
                            console.error("Error parsing response:", e);
                            console.error("Raw response:", response);
                            Swal.fire({
                                title: 'Error',
                                text: 'An error occurred while processing the request',
                                icon: 'error',
                                confirmButtonColor: 'var(--primaryColour, #211047)'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX error:", {
                            xhr: xhr,
                            status: status,
                            error: error
                        });
                        Swal.fire({
                            title: 'Error',
                            text: 'An error occurred while uploading the file',
                            icon: 'error',
                            confirmButtonColor: 'var(--primaryColour, #211047)'
                        });
                    }
                });
            });
        });
    </script>

</body>

</html>