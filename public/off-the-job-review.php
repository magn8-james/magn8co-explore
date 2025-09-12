<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<!-- <link rel="stylesheet" type="text/css" href="dist/css/delete-modal.css"> -->

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Off The Job</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Off The Job");
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->

                <div class="row mt-2">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title d-flex justify-content-between">
                                    Recorded Training
                                </h4>
                                <div class="table-responsive mt-40">
                                    <table id="recorded-training-table" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Learner Name</th>
                                                <th>Course</th>
                                                <th>Date and Time Submitted</th>
                                                <th>Training Date</th>
                                                <th>Hours</th>
                                                <th>Type</th>
                                                <th>Details </th>
                                                <th>Evidence </th>
                                                <th>Status </th>
                                                <th>Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $offTheJobAnswers = $scdb->get_results("SELECT * FROM off_the_job_learner_answers WHERE active = 1 ");
                                            //var_dump($offTheJobAnswers);
                                            foreach ($offTheJobAnswers as $answers) {
                                                $learner = $scdb->get_row("SELECT * FROM leads WHERE ID = " . $answers->leadID);
                                                $courseDetails = $scdb->get_row("SELECT * FROM eps_courses WHERE ID = '" . $answers->courseID . "';");
                                                //var_dump($learner);
                                                $full_name = $learner->firstName .  " " . $learner->lastName;
                                            ?>
                                                <tr>
                                                    <?php //learner name 
                                                    ?>
                                                    <td><?php echo $full_name ?></td>
                                                    <?php //learner course 
                                                    ?>
                                                    <td><?php echo $courseDetails->courseName ?></td>
                                                    <?php //date and time submitted 
                                                    ?>
                                                    <td><?php $timeStamp = strtotime($answers->createDate);
                                                        $formattedTimeAndDate = date('d/m/Y H:i:s', $timeStamp);
                                                        echo $formattedTimeAndDate;
                                                        ?></td>
                                                    <?php //training date 
                                                    ?>
                                                    <td><?php echo $formattedDate = date("d/m/Y", $answers->dateOfTraining);

                                                        ?></td>
                                                    <?php //hours 
                                                    ?>
                                                    <td><?php echo $answers->numberOfHours . "hrs"; ?></td>
                                                    <?php //type 
                                                    ?>
                                                    <td><?php echo $answers->typeOfTraining; ?></td>
                                                    <td>
                                                        <?php
                                                        echo "<strong>Skills:</strong> " . $answers->whatSkills . "<br>";
                                                        echo "<strong>Techniques:</strong> " . $answers->whatTechniques . "<br>";
                                                        echo "<strong>Knowledge:</strong> " . $answers->whatKnowledge . "<br>";
                                                        echo "<strong>PREVENT Topics:</strong> " . $answers->whatPreventTopics;
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        if (!empty($answers->docPath)) {
                                                            $files = explode(',', $answers->docPath);
                                                            foreach ($files as $index => $file) {
                                                                $filePath = 'uploaded_docs/' . $file; //construct the full path
                                                                $evidenceNumber = $index + 1;
                                                                if (file_exists($filePath)) {
                                                                    echo "<a href='" . $filePath . "' target='_blank'>Evidence $evidenceNumber</a><br>";
                                                                } else {
                                                                    echo "File not found: Evidence $evidenceNumber<br>";
                                                                }
                                                            }
                                                        }
                                                        ?>
                                                    </td>


                                                    <?php //(Pending, Approved, Review Needed)
                                                    ?>
                                                    <td><?php echo $answers->evidenceStatus ?></td>

                                                    <?php //tools 
                                                    ?>
                                                    <td class="action-buttons text-center">
                                                        <button class="btn btn-danger btn-reject" data-toggle="modal" data-target="#rejectionModal" data-leadid="<?php echo $answers->leadID; ?>" data-documentid="<?php echo $answers->ID ?>">Reject</button>
                                                        <button class="btn btn-success btn-approve" data-id="<?php echo $answers->ID; ?>">Approve</button>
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

                <!-- Rejection Modal -->
                <div class="modal fade new-modal" id="rejectionModal" tabindex="-1" role="dialog" aria-labelledby="rejectionModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h3 class="modal-title" id="rejectionModalLabel">Rejection Reason</h3>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <p style="font-size: 20px">Reason for the off the job rejection:</p>
                                <textarea id="rejectionReason" class="form-control" rows="4" placeholder="Type the rejection reason here..."></textarea>
                                <button type="button" class="btn btn-md btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-md btn-danger" id="sendRejection" data-leadID="">Send Rejection</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    </div>

    <style>
        .action-buttons {
            text-align: center;
            white-space: nowrap;
        }

        .action-buttons .btn {
            padding: 0.25rem 0.75rem;
            font-size: 0.875rem;
            margin: 2px;
            width: 80px;
        }

        .table td {
            text-align: center;
        }

        /* Ensure buttons are centered within the table cell */
        td.action-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Adjust button colors and hover effects */
        .btn-approve {
            background-color: #28a745;
            border-color: #28a745;
            color: white;
        }

        .btn-approve:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }

        .btn-reject {
            background-color: #dc3545;
            border-color: #dc3545;
            color: white;
        }

        .btn-reject:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }

        /* Card Styling */
        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border: none;
        }

        .card-title {
            font-weight: bold;
        }

        .card-text .label {
            font-weight: bold;
        }

        /* Modal Styling */
        .new-modal .modal-dialog {
            max-width: 600px;
            margin: 30px auto;
        }

        .new-modal .modal-content {
            border-radius: 6px;
            overflow: hidden;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .new-modal .modal-header,
        .new-modal .modal-footer {
            background-color: var(--primaryColour);
            color: white;
            border-top-left-radius: 6px;
            border-top-right-radius: 6px;
        }

        .new-modal .modal-header {
            padding: 1rem;
            border-bottom: none;
        }

        .new-modal .modal-header .close {
            color: white;
            opacity: 1;
        }

        .new-modal .modal-body {
            padding: 20px;
            background-color: #fff;
            text-align: center;
        }

        .new-modal .modal-footer {
            display: flex;
            justify-content: flex-end;
            border-top: none;
            padding: 1rem;
            border-bottom-left-radius: 6px;
            border-bottom-right-radius: 6px;
        }

        .new-modal .btn-secondary {
            background-color: #28a745;
            border-color: #28a745;
            color: white;
            border-radius: 4px;
            padding: 0.5rem 1rem;
            margin-right: 10px;
            transition: background-color 0.3s ease;
        }

        .new-modal .btn-secondary:hover {
            background-color: #494f54;
        }

        .new-modal .btn-danger {
            background-color: #dc3545;
            border: none;
            border-radius: 4px;
            padding: 0.5rem 1rem;
            transition: background-color 0.3s ease;
        }

        .new-modal .btn-danger:hover {
            background-color: #c82333;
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
    <!--morris JavaScript -->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>


    <script>
        $(document).ready(function() {


            //initialize DataTable
            var table = $('#recorded-training-table').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25
            });


            $('.btn-approve').on("click", function() {
                var id = $(this).data('id');
                $.ajax({
                    url: 'off-the-job-approval.php',
                    type: 'POST',
                    data: {
                        id: id
                    },
                    success: function(response) {
                        if (response === "success") {
                            alert("Record approved successfully");
                            location.reload();
                        } else {
                            alert("Failed to approve record. Please Try Again");
                        }
                    },
                    function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                        alert('An error occurred while processing the request.');
                    }
                });
            });




            //when the Reject button is clicked
            $('.btn-reject').on("click", function() {
                var leadID = $(this).data('leadid'); //get the lead ID from the Reject button
                var documentID = $(this).data('documentid'); //get the document ID from the Reject button

                // Set both lead ID and document ID on the Send Rejection button in the modal
                $('#sendRejection').data('leadid', leadID);
                $('#sendRejection').data('documentid', documentID);
            });

            //handle Send Rejection button click
            $('#sendRejection').on('click', function() {
                var rejectionReason = $('#rejectionReason').val().trim();
                var leadID = $(this).data('leadid'); //get the lead ID from the data-leadid attribute
                var documentID = $(this).data('documentid'); //get the document id from the documentid attribute

                console.log(documentID);

                if (rejectionReason === "") {
                    alert("Please enter a rejection reason.");
                } else {
                    // AJAX request to send rejection reason
                    $.ajax({
                        url: 'off-the-job-rejection.php',
                        type: 'POST',
                        data: {
                            leadID: leadID,
                            rejectionReason: rejectionReason,
                            documentID: documentID
                        },
                        success: function(response) {
                            if (response === 'success') {
                                alert("Rejection reason sent successfully.");
                                location.reload();
                            } else {
                                alert("Failed to send rejection reason. Please try again.");
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('AJAX Error:', error);
                            alert('An error occurred while processing the request.');
                        }
                    });

                    // Close the modal
                    $('#rejectionModal').modal('hide');
                }
            });

            // Clear the leadID when the modal is closed or the Cancel button is clicked
            $('#rejectionModal').on('hidden.bs.modal', function() {
                $('#sendRejection').data('leadid', ''); // Clear the data-leadid attribute
                $('#rejectionReason').val(''); // Clear the textarea for the rejection reason
            });

            $('.btn-secondary').on('click', function() {
                $('#sendRejection').data('leadid', ''); // Clear the data-leadid attribute
                $('#rejectionReason').val(''); // Clear the textarea for the rejection reason
            });
        });
    </script>

</body>

</html>