<?php
include 'load.php';
include 'send-email.php';

$cus = getCustomer();

$expectedDocsArray = $scdb->get_col("SELECT ID FROM file_types WHERE learnerRequired = 1 AND active = 1;");
$expectedDocsList = implode(",", $expectedDocsArray);

$newDocs = $scdb->get_results("
    SELECT ld.*
    FROM learner_docs ld
    INNER JOIN (
        SELECT MAX(ID) as maxID
        FROM learner_docs
        WHERE leadID = '" . $cus['ID'] . "' 
        AND checked IN (0,3) 
        AND active = 1 
        AND fileType IN (" . $expectedDocsList . ")
        GROUP BY fileType
    ) AS latestDocs ON ld.ID = latestDocs.maxID
;");


if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['submitAction'] == 'submitAction') {
    $docID = isset($_POST['docID']) ? intval($_POST['docID']) : 0;
    $docInfo = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = $docID AND leadID = '" . $cus['ID'] . "' AND checked = 0 AND active = 1;");
    $action = isset($_POST['action']) ? addslashes($_POST['action']) : "";
    $reason = isset($_POST['reason']) ? addslashes($_POST['reason']) : "";
    $notes = isset($_POST['notes']) ? addslashes($_POST['notes']) : "";


    $resourcer = $docInfo->agentID;

    if ($action == "Accepted") 
    {
        $checkedDocs = $scdb->get_var("SELECT checkedDocs FROM leads WHERE ID = '" . $cus['ID'] . "';");
        $expectedDocs = $scdb->get_var("SELECT expectedDocs FROM leads WHERE ID = '" . $cus['ID'] . "';");
        $checkedDocs = is_array(unserialize($checkedDocs)) ? unserialize($checkedDocs) : [];
        $expectedDocs = is_array(unserialize($expectedDocs)) ? unserialize($expectedDocs) : [];

        if (!in_array($docInfo->fileType, $checkedDocs) && in_array($docInfo->fileType, $expectedDocs)) {
            array_push($checkedDocs, $docInfo->fileType);
        }

        $complete = true;
        foreach ($expectedDocs as $expectedDoc) {
            if (!in_array($expectedDoc, $checkedDocs)) {
                $complete = false;
            }
        }

        $checkedDocs = serialize($checkedDocs);

        /*
        $st = $scdb->get_results("SELECT * FROM status WHERE ID = 90", ARRAY_A)[0];
        $inserted = $scdb->insert('status_history', ['leadID' => $cus['ID'], 'status' => 90, 'userID' => $auid]);
        $update = $scdb->query("UPDATE leads SET status = 90, statusUpdate = '" . date('Y-m-d G:i:s') . "' WHERE ID = '" . $cus['ID'] . "';");
        $insert = $scdb->insert('learner_history', ['leadID' => $cus['ID'], 'action' => "Status automatically changed to '" . $st['status'] . "'", 'userID' => $auid]);
        $checkedDocs = serialize($checkedDocs);
        */

        $updated = $scdb->query(
            "UPDATE learner_docs SET
            checked = '1'
            WHERE ID = '" . $docInfo->ID . "';"
        );

        $updated = $scdb->query(
            "UPDATE leads SET
            checkedDocs = '" . $checkedDocs . "'
            WHERE ID = '" . $cus['ID'] . "';"
        );

        if ($complete) {
            $updated = $scdb->query(
                "UPDATE leads SET
                docsComplete = '1'
                WHERE ID = '" . $cus['ID'] . "';"
            );
        }

        $complianceFileTypes = [53, 54, 55, 56, 57, 84];
        if (in_array($docInfo->fileType, $complianceFileTypes)) {
            // $user = $scdb->get_row("SELECT signature FROM admin_users WHERE userID = '" . $auid . "';");

            // $texts = new SimpleTextList;
            // $signatures = new SimpleSignatureList;

            // switch ($docInfo->fileType) {
            //     case 56:
            //         $texts->addText(date("jS F Y"), 15, 59, 252);
            //         $signatures->addSignature($user->signature, 15, 58, 232, 139, 15);
            //         break;
            //     case 53:
            //         $texts->addText(date("jS F Y"), 11, 59, 259);
            //         $signatures->addSignature($user->signature, 11, 58, 239, 139, 15);
            //         break;
            //     case 54:
            //         $texts->addText(date("jS F Y"), 13, 59, 259);
            //         $signatures->addSignature($user->signature, 13, 58, 239, 139, 15);
            //         break;
            //     case 57:
            //         $texts->addText(date("jS F Y"), 15, 59, 252);
            //         $signatures->addSignature($user->signature, 15, 58, 232, 139, 15);
            //         break;
            //     case 55:
            //         $texts->addText(date("jS F Y"), 10, 59, 252);
            //         $signatures->addSignature($user->signature, 10, 58, 232, 139, 15);
            //         break;
            // }

            // simpleText("uploaded_docs/" . $docInfo->docName, "uploaded_docs/" . $docInfo->docName, $texts->texts, false);
            // simpleSign("uploaded_docs/" . $docInfo->docName, "uploaded_docs/" . $docInfo->docName, $signatures->signatures, [], true);

            $UKIDCheck = $scdb->get_var("SELECT ID FROM learner_docs WHERE leadID = '" . $cus['ID'] . "' AND fileType = '9' AND active = 1 ;");
            if ($UKIDCheck)
            {
                $deleted = $scdb->query("UPDATE learner_docs SET active = 0 WHERE ID = '" . $UKIDCheck->ID . "';");
                $inserted = $scdb->insert('learner_history', [
                    'leadID' => $cus['ID'],
                    'action' => 'UK/EEA ID deleted from enrolment form acceptance',
                    'userID' => $auid
                ]);
            }
        }

        $fileType = $scdb->get_var("SELECT type FROM file_types WHERE ID = '" . $docInfo->fileType . "';");
        $logAction = "$fileType Accepted";
        $inserted = $scdb->insert('learner_history', [
            'leadID' => $cus['ID'],
            'action' => $logAction,
            'userID' => $auid
        ]);
    } 
    else if ($action == "Rejected") 
    {
        $currentTimestamp = time();
        $updated = $scdb->query(
            "UPDATE learner_docs SET
            checked = '2',
            notes = '" . $notes . "',
            agentID = '" . $resourcer . "',
            rejectReason = '" . $reason . "',
            rejectUser = '" . $auid . "',
            dateRejected = '" . $currentTimestamp . "',
            active = '1'
            WHERE ID = '" . $docInfo->ID . "';"
        );

        $fileType = $scdb->get_var("SELECT type FROM file_types WHERE ID = '" . $docInfo->fileType . "';");
        $reasonName = $scdb->get_var("SELECT name FROM rejection_reasons WHERE ID = '" . $reason . "';");
        $logAction = $fileType . " Rejected for: " . $reasonName . " with notes: " . $notes;
        $inserted = $scdb->insert('learner_history', [
            'leadID' => $cus['ID'],
            'action' => $logAction,
            'userID' => $auid,
        ]);

        $hasFlag = $scdb->get_var("SELECT COUNT(*) FROM flags WHERE subjectID = '" . $cus['ID'] . "' AND subjectType = 'learner' AND flagType = 7;");
        if ($hasFlag == 0) 
        {
            $inserted = $scdb->insert("flags",
            [
                "subjectID" => $cus['ID'],
                "subjectType" => "learner",
                "flagType" => 7,
                "flagTime" => time()
            ]);
            $flagEmail = $scdb->get_var("SELECT emailTemplate FROM flag_types WHERE ID = '7';");
            $cohort = $scdb->get_var("SELECT ID FROM learner_courses WHERE learnerID = '" . $cus['ID'] . "' ORDER BY ID DESC;");
        }
        sendLearnerDocumentRejectedEmail($cus['firstName'], $cus['emailAddress'], $fileType, $reasonName, $notes);
    }

    $expectedDocs = unserialize($scdb->get_var("SELECT expectedDocs FROM leads WHERE ID = '" . $cus['ID'] . "';"));
    $checkedDocs = unserialize($scdb->get_var("SELECT checkedDocs FROM leads WHERE ID = '" . $cus['ID'] . "';"));

    //check if all expected documents are in checked documents
    $allDocsChecked = !array_diff($expectedDocs, $checkedDocs);

    if ($allDocsChecked) 
    {
        //all expected docs are checked redirect to new learner 
        header("Location: view-learner.php");
        exit();
    } 
    else 
    {
        $newDocs = $scdb->get_results("
            SELECT ld.*
            FROM learner_docs ld
            INNER JOIN (
                SELECT MAX(ID) as maxID
                FROM learner_docs
                WHERE leadID = '" . $cus['ID'] . "' 
                AND checked = 0  
                AND active = 1 
                AND fileType IN (" . $expectedDocsList . ")
                AND signatureStage = 4
                GROUP BY fileType
            ) AS latestDocs ON ld.ID = latestDocs.maxID
        ;");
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
        <?php get_topbar();
        get_leftbar(); ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Check Docs");
                    close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <!-- Document Actions Section -->
                    <div class="col-lg-4 col-md-5">
                        <div class="card">
                            <div class="card-body">
                                <form method="post">
                                    <div id="doc_select_area">
                                        <div class="form-group">
                                            <label for="loa_select"><b>Select a Document to Check</b></label>
                                            <select class="form-control" id="loa_select" name="docID" required>
                                                <?php
                                                if (empty($newDocs)) {
                                                    echo '<option>No documents available</option>';
                                                } else {
                                                    foreach ($newDocs as $doc) {
                                                ?>
                                                        <option value="<?php echo $doc->ID; ?>" <?php if ($dt == $doc->ID) { ?>selected<?php } ?>><?php echo $doc->docName; ?></option>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <h4 class="card-title section_title mt-4">Document Actions</h4>
                                    <div class="form-group">
                                        <label for="action">Mark as:</label>
                                        <select name="action" class="form-control" id="action" required>
                                            <option value="" selected>--- Please Select ---</option>
                                            <option value="Accepted">Accepted</option>
                                            <option value="Rejected">Rejected</option>
                                        </select>
                                    </div>
                                    <div class="form-group hidden" id="reason">
                                        <label for="reasonInput">Reason:</label>
                                        <select name="reason" id="reasonInput" class="form-control">
                                            <option value="" selected>--- Please Select ---</option>
                                            <?php
                                            $reasons = $scdb->get_results("SELECT * FROM rejection_reasons WHERE active = 1;");
                                            foreach ($reasons as $reason) {
                                            ?>
                                                <option value="<?php echo $reason->ID; ?>"><?php echo $reason->name; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="form-group hidden" id="notes">
                                        <label for="notesInput">Notes:</label>
                                        <textarea type="text" name="notes" id="notesInput" class="form-control" rows="3" placeholder="Further details of rejection..."></textarea>
                                    </div>

                                    <button type="submit" name="submitAction" value="submitAction" class="btn btn-info mt-3">Submit Decision</button>
                                </form>
                                <script>
                                    $("#action").change(function() {
                                        if ($(this).val() == "Rejected") {
                                            $("#reason").removeClass("hidden");
                                            $("#notes").removeClass("hidden");
                                            $("#reasonInput").prop('required', true)
                                            $("#notesInput").prop('required', true)
                                        } else {
                                            $("#reason").addClass("hidden");
                                            $("#notes").addClass("hidden");
                                            $("#reasonInput").prop('required', false)
                                            $("#notesInput").prop('required', false)
                                        }
                                    });
                                </script>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-8 col-md-7">
                        <div class="card">
                            <div class="card-body">
                                <?php
                                    if (empty($newDocs)) 
                                    {
                                        echo '<div class="alert alert-warning">No documents found.</div>';
                                    } 
                                    else 
                                    {
                                        $firstDoc = $newDocs[0];
                                        $code = generateFilePointer($firstDoc->docName);
                                        echo '<div class="embed-responsive embed-responsive-16by9">
                                                <iframe class="embed-responsive-item" id="doc_frame" src="file-viewer.php?id=' . $code . '"></iframe>
                                            </div>';
                                    }
                                ?>
                                <script>
                                    document.getElementById('loa_select').addEventListener('change', function() 
                                    {
                                        var selectedDocID = this.value;
                                        var selectedDocName = this.options[this.selectedIndex].text;
                                        document.getElementById('doc_frame').src = '<?= FILEPATH; ?>' + selectedDocName;
                                    });
                                </script>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            body {
                background-color: #f8f9fa;
                font-family: 'Arial', sans-serif;
            }


            .card {
                border: none;
                border-radius: 10px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                margin-bottom: 20px;
            }

            .card-body {
                padding: 20px;
            }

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


            .embed-responsive-16by9 {
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }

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

    <script>
        $(function() {
            $(".select2").select2();
            $('.dropify').dropify();
        });
        $('.delete').on('click', function() {
            let response = confirm("Are you sure you want to delete this?");
            if (response) {
                window.location.href = $(this).data('href');
            }
        });
    </script>
    <script>
        $(function() {
            $('#example').DataTable({
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>
</body>

</html>