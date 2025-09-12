<?php
include 'load.php';
include 'send-email.php';

$cus = getCustomer();
$docID = isset($_GET['did']) ? $_GET['did'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['submitAction'] == 'submitAction') {
    $action = isset($_POST['action']) ? addslashes($_POST['action']) : "";

    if ($action === 'Accepted') {
        //Get Information
        $doc = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $docID . "';");
        $staffDetails = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $auid . "';");
        $staffSignature = $scdb->get_var("SELECT signature FROM admin_users WHERE userID = '" . $auid . "';");

        if ($staffSignature) {
            $sourcePath = PATH . '/uploaded_docs/' . $doc->docName;
            $signedPath = PATH . '/uploaded_docs/' . $doc->docName;

            //Apply Signatures / Text
            $signatures = new SimpleSignatureList;
            $texts = new SimpleTextList;

            $validCases = ['53', '54', '55', '56', '57', '84', '86'];

            if (in_array($doc->fileType, $validCases)) {
                switch ($doc->fileType) {
                    case '53':
                        $signatures->addSignature($staffSignature, 11, 105, 179, 60, 12);
                        $texts->addText($staffDetails->firstName . " " . $staffDetails->lastName, 11, 106, 199, 114, 10);
                        $texts->addText(date("jS F Y"), 11, 106, 207, 90, 12);
                        break;
                    case '54':
                        $signatures->addSignature($staffSignature, 13, 105, 179, 60, 12);
                        $texts->addText($staffDetails->firstName . " " . $staffDetails->lastName, 13, 106, 199, 114, 10);
                        $texts->addText(date("jS F Y"), 13, 106, 207, 90, 12);
                        break;
                    case '55':
                        $signatures->addSignature($staffSignature, 10, 105, 171, 60, 12);
                        $texts->addText($staffDetails->firstName . " " . $staffDetails->lastName, 10, 106, 190, 114, 10);
                        $texts->addText(date("jS F Y"), 10, 106, 199, 90, 12);
                        break;
                    case '56':
                    case '57':
                        $signatures->addSignature($staffSignature, 15, 105, 171, 60, 12);
                        $texts->addText($staffDetails->firstName . " " . $staffDetails->lastName, 15, 106, 190, 114, 10);
                        $texts->addText(date("jS F Y"), 15, 106, 199, 90, 12);
                        break;
                    case '84':
                        $signatures->addSignature($staffSignature, 10, 105, 171, 60, 12);
                        $texts->addText($staffDetails->firstName . " " . $staffDetails->lastName, 10, 106, 190, 114, 10);
                        $texts->addText(date("jS F Y"), 10, 106, 199, 90, 12);
                        break;
                    case '86':
                        $signatures->addSignature($staffSignature, 10, 55, 109, 60, 12);
                        $texts->addText($staffDetails->firstName . " " . $staffDetails->lastName, 10, 54, 132, 114, 10);
                        $texts->addText(date("jS F Y"), 10, 54, 149, 90, 12);
                        break;
                    default:
                        break;
                }

                //only call simpleSign and simpleText if the case matches
                simpleSign($sourcePath, $signedPath, $signatures->signatures);
                simpleText($signedPath, $signedPath, $texts->texts, true);
            }

            $lid = $scdb->get_var("SELECT leadID FROM learner_docs WHERE ID = '" . $docID . "'");
            //Update Database
            $updated = $scdb->query("UPDATE learner_docs SET signatureStage = 4, checked = 0 WHERE ID  ='" . $docID . "';");
            //add document accepted to learner history 
            $docFileType = $scdb->get_var("SELECT fileType FROM learner_docs WHERE ID = '" . $docID . "';");
            $fileType = $scdb->get_var("SELECT type FROM file_types WHERE ID = '" . $docFileType . "';");
            $action = $fileType . ' Accepted';
            $inserted = $scdb->insert(
                'learner_history',
                [
                    'leadID' => $lid,
                    'action' => $action,
                    'userID' => $auid
                ]
            );
            header('Location: recruiter-check-report.php');
        } else {
            $message = 'You do not have a signature, please create a signature and try again.';
        }
    } elseif ($action === 'Rejected') {
        $lid = $scdb->get_var("SELECT leadID FROM learner_docs WHERE ID = '$docID'");
        //det checked to 2, signatureStage to 0, and capture rejection reason
        $reason = $_POST['notes'] ?? '';
        $currentTimestamp = time();

        //disable document and update necessary fields in one query
        $disabled = $scdb->query("
            UPDATE learner_docs 
            SET signatureStage = 0, checked = 2, notes = '$reason', rejectUser = '$auid', dateRejected = $currentTimestamp
            WHERE ID = '$docID'
        ");

        //send rejection email to learner
        sendDocumentRejectionEmail($lid, $docID, $reason);

        //get the file type and record rejection in learner history
        $fileType = $scdb->get_var("
            SELECT ft.type 
            FROM learner_docs ld
            JOIN file_types ft ON ld.fileType = ft.ID
            WHERE ld.ID = '$docID'
        ");

        $action = "$fileType Rejected for: $reason";
        $inserted = $scdb->insert('learner_history', [
            'leadID' => $lid,
            'action' => $action,
            'userID' => $auid,
        ]);

        //redirect to the report
        header('Location: recruiter-check-report.php');
    }
}

get_header_top();
?>

<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <script>
        $(document).ready(function() {
            $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
                localStorage.setItem('activeTab', $(e.target).attr('href'));
            });
            var activeTab = localStorage.getItem('activeTab');
            if (activeTab) {
                $('#myTab a[href="' + activeTab + '"]').tab('show');
            }
        });
    </script>
    <?php get_header_end(); ?>
    <div id="main-wrapper">
        <?php
        get_topbar();
        get_leftbar();
        ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
                    <!--- BREADCRUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600"><b><?php echo $cus['firstName'] . " " . $cus['lastName']; ?></b></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="recruiter-check-report.php">Recruiter Check Report</a></li>
                                <li class="breadcrumb-item active"><a href="view-learner-signed-doc.php?id=<?php echo $docID ?>">View Learner Signed Doc</a></li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <!-- Document Actions Section -->
                    <div class="col-lg-4 col-md-5">
                        <div class="card">
                            <div class="card-body">
                                <?php
                                if ($message) {
                                ?>
                                    <div class="fail_bg mb-3">
                                        <?php
                                        echo $message;
                                        ?>
                                    </div>
                                <?php
                                }
                                ?>
                                <form method="post">
                                    <h4 class="card-title section_title">Document Actions</h4>
                                    <div class="form-group mb-0">
                                        <label for="action">Action:</label>
                                        <select name="action" class="form-control" id="action" required>
                                            <option value="" selected>--- Please Select ---</option>
                                            <option value="Accepted">Sign Document</option>
                                            <option value="Rejected">Reject Document</option>
                                        </select>
                                    </div>

                                    <div class="form-group hidden mb-0" id="notes">
                                        <label for="notesInput" class="mt-2">Notes:</label>
                                        <textarea type="text" name="notes" id="notesInput" class="form-control" rows="3" placeholder="Further details of rejection..."></textarea>
                                    </div>

                                    <button type="submit" name="submitAction" value="submitAction" class="btn btn-info mt-2">Submit Decision</button>
                                </form>
                                <script>
                                    $("#action").change(function() {
                                        if ($(this).val() == "Rejected") {
                                            $("#reason").removeClass("hidden");
                                            $("#notes").removeClass("hidden");
                                            $("#notesInput").prop('required', true)
                                        } else {
                                            $("#reason").addClass("hidden");
                                            $("#notes").addClass("hidden");
                                            $("#notesInput").prop('required', false)
                                        }
                                    });
                                </script>
                            </div>
                        </div>
                    </div>

                    <!-- Document Display Section -->
                    <div class="col-lg-8 col-md-7">
                        <div class="card">
                            <div class="card-body">
                                <?php
                                $docDetails = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $docID . "'");
                                if (empty($docDetails)) {
                                    echo '<div class="alert alert-warning">No documents found.</div>';
                                } else {
                                    $docDisplay = '/uploaded_docs/' . $docDetails->docName;
                                    echo '
                                            <div class="embed-responsive embed-responsive-16by9">
                                                <iframe class="embed-responsive-item" id="doc_frame" src="' . $docDisplay . '"></iframe>
                                            </div>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delete Modal -->
            <div class="modal fade" id="myModal" role="dialog">
                <div class="modal-dialog modal-dialog-centered">
                    <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Delete Learner Document</h4>
                            <button type="button" class="close ml-3" data-dismiss="modal">&times;</button>

                        </div>
                        <div class="modal-body modal-back">

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            /* General Page Styling */
            body {
                background-color: #f8f9fa;
                font-family: 'Arial', sans-serif;
            }

            /* Card Styling */
            .card {
                border: none;
                border-radius: 10px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                margin-bottom: 20px;
            }

            .card-body {
                padding: 20px;
            }

            /* Header Styling */
            h2.text-themecolor {
                font-size: 28px;
                font-weight: 700;
                margin-bottom: 20px;
                color: #343a40;
            }

            .breadcrumb {
                background: none;
                padding: 0;
                margin-bottom: 0;
                font-size: 14px;
            }

            .breadcrumb-item a {
                color: #6c757d;
                text-decoration: none;
            }

            .breadcrumb-item.active {
                color: #343a40;
            }

            /* Select and Button Styling */
            select.form-control,
            .btn-info {
                border-radius: 5px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                transition: all 0.3s ease;
            }

            .btn-info {
                background-color: #007bff;
                border-color: #007bff;
            }

            .btn-info:hover {
                background-color: #0056b3;
                border-color: #0056b3;
            }

            /* Document Display Section */
            .embed-responsive-16by9 {
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }

            /* Document Actions Styling */
            h4.section_title {
                font-size: 22px;
                font-weight: 600;
                color: white;
                margin-bottom: 15px;
            }

            label {
                font-weight: 600;
                color: #495057;
            }

            select.form-control,
            textarea.form-control {
                background-color: #ffffff;
                border: 1px solid #ced4da;
                color: #495057;
            }

            .form-group.hidden {
                display: none;
            }

            /* Additional Styles */
            .shadow-lg {
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            }

            .text-center {
                text-align: center;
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
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script src="assets/node_modules/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>



</body>

</html>