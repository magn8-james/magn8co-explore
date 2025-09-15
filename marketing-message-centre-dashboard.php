<?php
include 'load.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="dist/css/mmc_dashboard.css">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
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
        <?php
        calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Marketing Dashboard");
        close_breadcrumbs();
        ?>
        <div class="page-wrapper">


            <!-- Navigation Cards Section -->
            <div class="container-fluid mt-4 mb-4">
                <div class="row">




                    <!-- Email Template Builder Card -->
                    <div class="col">
                        <a href="email-builder.php" class="text-decoration-none">
                            <div class="card nav-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-edit fa-3x mb-3 "></i>
                                    <h3 class="card-title">Email Builder</h3>
                                    <p class="card-text">Create email templates for campaigns</p>
                                </div>
                            </div>
                        </a>
                    </div>


                    <!-- Create Marketing Email Campaign Card -->
                    <div class="col">
                        <a href="add-marketing-email.php" class="text-decoration-none">
                            <div class="card nav-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-plus-circle fa-3x mb-3 "></i>
                                    <h3 class="card-title">Create Campaign</h3>
                                    <p class="card-text">Create a new marketing email campaign</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Upload CSV Card -->
                    <div class="col">
                        <a href="marketing-upload-csv.php" class="text-decoration-none">
                            <div class="card nav-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-file-csv fa-3x mb-3 "></i>
                                    <h3 class="card-title">Upload by CSV</h3>
                                    <p class="card-text">Import learner details via CSV file</p>
                                </div>
                            </div>
                        </a>
                    </div>


                    <!-- Marketing Bulk Emails Card -->
                    <div class="col">
                        <a href="marketing-learners.php" class="text-decoration-none">
                            <div class="card nav-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-envelope-open-text fa-3x mb-3 "></i>
                                    <h3 class="card-title">Marketing Bulk Emails</h3>
                                    <p class="card-text">Send and manage bulk email campaigns</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Campaign Message Centre Card -->
                    <div class="col">
                        <a href="marketing-message-centre.php" class="text-decoration-none">
                            <div class="card nav-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-comments fa-3x mb-3 "></i>
                                    <h3 class="card-title">Campaign Management Centre</h3>
                                    <p class="card-text">Manage and monitor your marketing Campaigns</p>
                                </div>
                            </div>
                        </a>
                    </div>





                </div>
            </div>








            <div class="container-fluid">
                <?php
                // Function to clean and format filters
                function formatFiltersDisplay($filtersString)
                {
                    global $scdb;
                    //split the filters string into array
                    $filters = explode(',', $filtersString);
                    $activeFilters = [];

                    foreach ($filters as $filter) {
                        //split each filter into name and value
                        $parts = explode(':', $filter);
                        if (count($parts) == 2) {
                            $name = trim($parts[0]);
                            $value = trim($parts[1]);

                            //skip if value is 'All'
                            if ($value === 'All') continue;

                            //format based on filter type
                            switch ($name) {
                                case 'Status':


                                    if (strpos($value, 'learner_') !== false) {
                                        $statusId = str_replace('learner_', '', $value);
                                        $status = $scdb->get_row("SELECT status FROM status WHERE ID = '$statusId'");
                                        if ($status) {
                                            $activeFilters[] = "Status: " . $status->status;
                                        }
                                    } else if (strpos($value, 'course_') !== false) {
                                        $statusId = str_replace('course_', '', $value);
                                        $status = $scdb->get_row("SELECT status FROM learner_course_statuses WHERE ID = '$statusId'");
                                        if ($status) {
                                            $activeFilters[] = "Course Status: " . $status->status;
                                        }
                                    } else {
                                        $status = $scdb->get_row("SELECT status FROM status WHERE ID = '$value'");
                                        if ($status) {
                                            $activeFilters[] = "Status: " . $status->status;
                                        }
                                    }
                                    break;

                                case 'Course Type':
                                    $courseType = $scdb->get_row("SELECT name FROM course_interests WHERE ID = '$value'");
                                    if ($courseType) {
                                        $activeFilters[] = "Course Type: " . $courseType->name;
                                    }
                                    break;

                                case 'Gender':
                                    $genderMap = ['M' => 'Male', 'F' => 'Female'];
                                    if (isset($genderMap[$value])) {
                                        $activeFilters[] = "Gender: " . $genderMap[$value];
                                    }
                                    break;

                                case 'Ethnicity':
                                    $ethnicity = $scdb->get_row("SELECT fe_display FROM ilr_ethnicity WHERE code = '$value'");
                                    if ($ethnicity) {
                                        $activeFilters[] = "Ethnicity: " . $ethnicity->fe_display;
                                    }
                                    break;

                                case 'Employment':
                                    $employment = $scdb->get_row("SELECT be_display FROM ilr_OutType WHERE code = '$value'");
                                    if ($employment) {
                                        $activeFilters[] = "Employment: " . $employment->be_display;
                                    }
                                    break;

                                case 'Disability':
                                    $disability = $scdb->get_row("SELECT fe_display FROM ilr_LDDCat WHERE code = '$value'");
                                    if ($disability) {
                                        $activeFilters[] = "Disability: " . $disability->fe_display;
                                    }
                                    break;

                                case 'DOB':
                                    if ($value !== 'All') {
                                        //get the next filter which should be DOBDate
                                        $nextFilter = next($filters);
                                        if ($nextFilter) {
                                            $dateParts = explode(':', $nextFilter);
                                            if (count($dateParts) == 2) {
                                                $date = trim($dateParts[1]);
                                                if ($date) {
                                                    $activeFilters[] = "Date of Birth: " . $value . " " . date('d/m/Y', strtotime($date));
                                                }
                                            }
                                        }
                                    }
                                    break;

                                case 'Area':
                                    if ($value !== 'All') {
                                        $activeFilters[] = "Area: " . $value;
                                    }
                                    break;
                            }
                        }
                    }

                    return implode(' | ', $activeFilters);
                }



                $query = "SELECT meg.ID, 
                meg.filtersApplied, 
                meg.campaignID, 
                me.name as email_name, 
                meg.date, 
                me.format,
                meg.leadIDs,
                meg.isCSV,
                CASE 
                    WHEN meg.leadIDs IS NULL OR meg.leadIDs = '' THEN 0
                    ELSE (LENGTH(meg.leadIDs) - LENGTH(REPLACE(meg.leadIDs, ',', '')) + 1)
                END as recipient_count
                FROM marketing_email_groups meg
                LEFT JOIN marketing_emails me ON meg.campaignID = me.ID
                WHERE meg.active = 1
                ORDER BY meg.date DESC";

                $marketingEmailGroups = $scdb->get_results($query);



                ?>

                <!-- Marketing Groups Table Section -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Marketing Email Groups</h4>
                                <div class="table-responsive">
                                    <table id="marketing-groups" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Filters Applied</th>
                                                <th>Email/SMS</th>
                                                <th>Template</th>
                                                <th>Recipients</th>
                                                <th>Date Created</th>
                                                <th>Schedule Time</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            if ($marketingEmailGroups) {
                                                foreach ($marketingEmailGroups as $group) {

                                                    //if isCSV = 1, display filters as-is and get recipient count from marketing_emails_queue
                                                    if ($group->isCSV == 1) {
                                                        $formattedFilters = htmlspecialchars($group->filtersApplied);

                                                        //get recipient count from marketing_emails_queue
                                                        $recipients_count = $scdb->get_var("SELECT COUNT(*) FROM marketing_emails_queue WHERE emailGroupID = '{$group->ID}'");

                                                        if (!$recipients_count) {
                                                            $recipients_count = 0;
                                                        }
                                                    } else {
                                                        //original logic if not CSV
                                                        $formattedFilters = formatFiltersDisplay($group->filtersApplied);
                                                        $recipients_count = $group->recipient_count;
                                                    }


                                                    //grab the *first* record's scheduleTime for this group:
                                                    $scheduleTimeUnix = $scdb->get_var("
                                                    SELECT scheduleTime 
                                                    FROM marketing_emails_queue 
                                                    WHERE emailGroupID = '{$group->ID}' 
                                                    ORDER BY ID ASC 
                                                    LIMIT 1
                                                    ");

                                                    //convert the unix timestamp to a UK date/time, or leave blank if no record found
                                                    $scheduleTimeDisplay = $scheduleTimeUnix
                                                        ? date('d/m/Y H:i', $scheduleTimeUnix)
                                                        : '';
                                            ?>
                                                    <tr>
                                                        <td><?php echo $group->ID; ?></td>
                                                        <td><?php echo $formattedFilters; ?></td>
                                                        <td>
                                                            <?php
                                                            if ($group->format == "E") {
                                                                echo "Email";
                                                            } else if ($group->format == "E&S") {
                                                                echo "Email & SMS";
                                                            } else {
                                                                echo "SMS";
                                                            }
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <a href="edit-marketing-email.php?eid=<?php echo $group->campaignID; ?>" class="text-info">
                                                                <?php echo htmlspecialchars($group->email_name); ?>
                                                            </a>
                                                        </td>
                                                        <td><?php echo number_format($recipients_count); ?></td>

                                                        <td><?php echo date('d/m/Y H:i', strtotime($group->date)); ?></td>
                                                        <td>
                                                            <div class="schedule-time-cell">
                                                                <span class="schedule-time"><?php echo $scheduleTimeDisplay; ?></span>
                                                                <button class="edit-schedule-btn" data-group-id="<?php echo $group->ID; ?>">
                                                                    <i class="fas fa-clock"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex">
                                                                <a href="https://app.sendgrid.com/statistics" class="analytics-btn" target="_blank">
                                                                    <i class="fas fa-chart-line analytics-btn__icon"></i>
                                                                    <span class="analytics-btn__text">SendGrid</span>

                                                                </a>

                                                                <?php if ($group->ID <= 28): ?>
                                                                    <a href="campaign-report.php?group_id=<?php echo $group->ID; ?>" class="reports-btn ms-2">
                                                                    <?php else: ?>
                                                                        <a href="new-campaign-report.php?group_id=<?php echo $group->ID; ?>" class="reports-btn ms-2">
                                                                        <?php endif; ?>
                                                                        <i class="fas fa-chart-bar reports-btn__icon"></i>
                                                                        <span class="reports-btn__text">Reports</span>
                                                                        </a>

                                                                        <button class="deactivate-btn ms-2" data-group-id="<?php echo $group->ID; ?>">
                                                                            <i class="fas fa-eye-slash deactivate-btn__icon"></i>
                                                                            <span class="deactivate-btn__text">Hide Group</span>
                                                                        </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                            <?php
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Confirmation Modal -->
                <div class="modal fade" id="deactivateModal" tabindex="-1" role="dialog" aria-labelledby="deactivateModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="deactivateModalLabel">Confirm Hide Group</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                Are you sure you want to hide this group from the dashboard? This action can be reversed by an administrator.
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-danger" id="confirmDeactivate">Hide Group</button>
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
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>




    <!-- Initialize DataTable -->
    <script>
        let groupToDeactivate = null;


        class DateHelper {
            static parseUKDateTime(dateTimeStr) {
                if (!dateTimeStr?.trim()) return null;
                const [datePart, timePart] = dateTimeStr.split(' ');
                if (!datePart || !timePart) return null;
                const [day, month, year] = datePart.split('/');
                const [hours, minutes] = timePart.split(':');
                return Math.floor(new Date(year, month - 1, day, hours, minutes).getTime() / 1000);
            }

            static formatForInput(unixTimestamp) {
                if (!unixTimestamp) return '';
                const date = new Date(unixTimestamp * 1000);
                return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}T${String(date.getHours()).padStart(2, '0')}:${String(date.getMinutes()).padStart(2, '0')}`;
            }

            static formatToUKDateTime(unixTimestamp) {
                return new Date(unixTimestamp * 1000)
                    .toLocaleString('en-GB', {
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    }).replace(',', '');
            }

            static isInPast(timestamp) {
                if (!timestamp) return false;
                const now = Math.floor(Date.now() / 1000);
                return timestamp < now;
            }

            static isValidFutureDate(dateString) {
                return new Date(dateString).getTime() > Date.now();
            }

            static getCurrentMinDateTime() {
                return new Date().toISOString().slice(0, 16);
            }
        }



        $(document).ready(function() {


            //Initialize the Toast notification
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });





            //handle edit schedule button click
            $('.edit-schedule-btn').on('click', function(e) {
                e.preventDefault();
                const groupId = $(this).data('group-id');
                const currentScheduleCell = $(this).closest('.schedule-time-cell');
                const currentScheduleTime = currentScheduleCell.find('.schedule-time').text().trim();

                //parse the current schedule time
                const currentUnixTime = DateHelper.parseUKDateTime(currentScheduleTime);


                //check if current schedule is in the past
                if (DateHelper.isInPast(currentUnixTime)) {
                    Toast.fire({
                        icon: 'error',
                        title: 'Cannot edit past schedules'
                    });
                    return;
                }

                // Show date/time picker dialog
                Swal.fire({
                    title: 'Edit Schedule Time',
                    html: `
            <input 
                type="datetime-local" 
                id="scheduleDateTime" 
                class="swal2-input" 
                min="${DateHelper.getCurrentMinDateTime()}"
                value="${DateHelper.formatForInput(currentUnixTime)}"
            >
        `,
                    showCancelButton: true,
                    confirmButtonText: 'Update Schedule',
                    showLoaderOnConfirm: true,
                    preConfirm: () => {
                        const newDateTime = document.getElementById('scheduleDateTime').value;

                        if (!newDateTime || !DateHelper.isValidFutureDate(newDateTime)) {
                            Swal.showValidationMessage('Please select a valid future date and time');
                            return false;
                        }

                        const unixTimestamp = Math.floor(new Date(newDateTime).getTime() / 1000);

                        return $.ajax({
                            url: 'ajax/marketing-dashboard/update-schedule.php',
                            type: 'POST',
                            data: {
                                group_id: groupId,
                                schedule_time: unixTimestamp
                            }
                        }).then(response => {
                            if (!response.success) throw new Error(response.message || 'Failed to update schedule');
                            return response;
                        });
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        currentScheduleCell.find('.schedule-time')
                            .text(DateHelper.formatToUKDateTime(result.value.newScheduleTime));

                        Toast.fire({
                            icon: 'success',
                            title: 'Schedule updated successfully'
                        });
                    }
                }).catch(error => {
                    Toast.fire({
                        icon: 'error',
                        title: error.message || 'Failed to update schedule'
                    });
                });
            });




            //handle deactivate button click
            $('.deactivate-btn').click(function() {
                groupToDeactivate = $(this).data('group-id');
                $('#deactivateModal').modal('show');
            });



            // Handle confirm deactivation
            $('#confirmDeactivate').click(function() {
                if (groupToDeactivate) {
                    $.ajax({
                        url: 'ajax/deactivate-group.php',
                        type: 'POST',
                        data: {
                            group_id: groupToDeactivate
                        },
                        success: function(response) {
                            if (response.success) {
                                //remove the row from the table
                                $('#marketing-groups').DataTable()
                                    .row($(`button[data-group-id="${groupToDeactivate}"]`).closest('tr'))
                                    .remove()
                                    .draw();

                                //close modal
                                $('#deactivateModal').modal('hide');

                                //show success message
                                Swal.fire({
                                    title: 'Success!',
                                    text: 'Group has been hidden from the dashboard',
                                    icon: 'success',
                                    confirmButtonText: 'OK'
                                });
                            } else {
                                Swal.fire({
                                    title: 'Error!',
                                    text: 'Failed to hide group',
                                    icon: 'error',
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to hide group',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    });
                }
            });


            var table = $('#marketing-groups').DataTable({
                //preserve original sorting
                "order": [
                    [5, "desc"]
                ], // Date Created column
                "pageLength": 25,

                //enhanced responsive configuration
                "responsive": {
                    breakpoints: [{
                            name: 'desktop',
                            width: Infinity
                        },
                        {
                            name: 'tablet-l',
                            width: 1024
                        },
                        {
                            name: 'tablet-p',
                            width: 768
                        },
                        {
                            name: 'mobile-l',
                            width: 480
                        },
                        {
                            name: 'mobile-p',
                            width: 320
                        }
                    ]
                },


                "dom": '<"top"f>rt<"bottom"lip><"clear">',
                "language": {
                    "search": "Search groups:"
                },


                "columnDefs": [{
                        "targets": 1,
                        "render": function(data, type, row) {
                            if (type === 'display' && data.length > 100) {
                                return '<span title="' + data + '">' + data.substr(0, 100) + '...</span>';
                            }
                            return data;
                        }
                    },
                    {
                        "targets": 5, // date column
                        "type": "date",
                        "render": function(data, type, row) {
                            if (type === 'sort') {
                                return data.split('/').reverse().join('');
                            }
                            return data;
                        }
                    },
                    {
                        "targets": '_all',
                        "className": 'dt-head-nowrap'
                    }
                ],

                "autoWidth": false
            });

            //handle window resize
            let resizeTimer;
            $(window).on('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    table.columns.adjust().responsive.recalc();
                }, 250);
            });

            //prevent CTRL + scroll zoom from breaking layout
            $(window).on('wheel', function(e) {
                if (e.ctrlKey) {
                    e.preventDefault();
                    return false;
                }
            });
        });
    </script>








</body>

</html>