<?php
$esignDocs = "47,48,49,50,51,52,53";


//name for the modal
$row = $scdb->get_row("SELECT firstName, lastName FROM leads WHERE ID = '" . $cus['ID'] . "'");
//convert row
$jsonName = json_encode($row);
?>
<div class="row p-20">
    <div class="col-4">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title section_title">Required Documents</h4>
                <hr class="mt-2 mb-0">
                <div class="row py-2">
                    <div class="col-4"><strong>Uploaded:</strong></div>
                    <div class="col-8">
                        <?php
                            $totalUploaded = 0;
                            $totalAccepted = 0;
                            $totalRejected = 0;

                            $requiredTypes = $scdb->get_results("SELECT * FROM file_types WHERE learnerRequired = 1 AND active = '1';");
                            foreach ($requiredTypes as $type) 
                            {
                                $status = $scdb->get_var("SELECT checked FROM learner_docs WHERE leadID = '" . $cus['ID'] . "' AND fileType = '" . $type->ID . "' AND active = 1 ORDER BY ID DESC;");

                                if ($status === "0") $totalUploaded += 1;
                                if ($status === "1") $totalAccepted += 1;
                                if ($status === "2") $totalRejected += 1;
                            }

                            $uploadedWidth = $totalUploaded > 0 ? round(($totalUploaded / count($requiredTypes)) * 100, 2) : 0;
                            $acceptedWidth = $totalAccepted > 0 ? round(($totalAccepted / count($requiredTypes)) * 100, 2) : 0;
                            $rejectedWidth = $totalRejected > 0 ? round(($totalRejected / count($requiredTypes)) * 100, 2) : 0;
                        ?>
                        <div class="taskBar" title="<?= 100 - $acceptedWidth - $uploadedWidth - $rejectedWidth; ?>% of documents remaining.">
                            <div class="taskPercent" style="width: <?= $acceptedWidth; ?>%;" title="<?= $acceptedWidth; ?>% of documents accepted."></div>
                            <div class="rejectPercent" style="width: <?= $rejectedWidth; ?>%;" title="<?= $rejectedWidth; ?>% of documents rejected."></div>
                            <div class="submitPercent" style="width: <?= $uploadedWidth; ?>%;" title="<?= $uploadedWidth; ?>% of documents waiting review."></div>
                        </div>
                    </div>
                </div>
                <?php
                    $newDocCount = $scdb->get_var("SELECT COUNT(*) FROM learner_docs WHERE leadID = '" . $cus['ID'] . "' AND checked = 0;");
                    if ($newDocCount >= 1) 
                    {
                        if ($totalUploaded >= 1) 
                        {
                ?>
                            <hr class="my-0">
                            <div class="row py-2">
                                <div class="col-4 d-flex align-items-center"><strong>Check Documents:</strong></div>
                                <div class="col-8"><a href="check-docs.php"><button type="button" class="btn btn-block btn-success">Check Documents</button></a></div>
                            </div>
                <?php
                        }
                    }
                ?>
                <hr class="my-0">
                <div class="d-flex py-1 justify-content-between">
                    <strong>Required Documents</strong>
                    <strong>Status</strong>
                </div>
                <hr class="my-0">
                <?php
                    foreach ($requiredTypes as $type) 
                    {
                        $status = $scdb->get_var("SELECT checked FROM learner_docs WHERE leadID = '" . $cus['ID'] . "' AND fileType = '" . $type->ID . "' AND active = 1 ORDER BY ID DESC;");
                        $docStatus = "Pending";

                        if ($status === "0") $docStatus = "Uploaded";
                        if ($status === "1") $docStatus = "Accepted";
                        if ($status === "2") $docStatus = "Rejected";
                ?>
                        <div class="row py-1">
                            <div class="col-8 d-flex align-items-center"><strong><?= $type->type; ?></strong></div>
                            <div class="col-4 d-flex justify-content-end">
                                <strong class="docStatus status<?= $docStatus; ?>"><?= $docStatus; ?></strong>
                            </div>
                        </div>
                        <hr class="my-0">
                <?php
                    }
                ?>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Add a Document</h4>
                    <form method="post" enctype="multipart/form-data">
                        <input type="file" name="fileToUpload" class="dropify">
                        <hr class="mt-2 mb-0">
                        <div class="row py-2">
                            <div class="col-4 d-flex align-items-center"><strong>Document Name:</strong></div>
                            <div class="col-8">
                                <input type="text" name="doc_name" class="form-control" placeholder="Document Name..." required>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-2">
                            <div class="col-4 d-flex align-items-center"><strong>Document Type:</strong></div>
                            <div class="col-8">
                                <select class="form-control" name="file_type" required>
                                    <option value="">--- please select ---</option>
                                    <?php
                                    $types = $scdb->get_results("SELECT * FROM file_types WHERE active = 1 ORDER BY type ASC;");
                                    foreach ($types as $type) {
                                    ?>
                                        <option value="<?= $type->ID; ?>"><?= $type->type; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-2">
                            <div class="col-4 d-flex align-items-center"><strong>Delete Policy:</strong></div>
                            <div class="col-8">
                                <select class="form-control" name="delete">
                                    <option value="">--- Please Select ---</option>
                                    <option value="0">No Delete Date</option>
                                    <option value="7">7 Years</option>
                                    <option value="10">10 Years</option>
                                </select>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="row py-2">
                            <div class="col-4 d-flex align-items-center"><strong>Add Document:</strong></div>
                            <div class="col-8">
                                <button type="submit" class="btn btn-block btn-success" name="add_document" value="add_document">Add Document</button>
                            </div>
                        </div>
                        <hr class="my-0">
                    </form>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="policy_side">


                    <h4 class="card-title section_title">Generate Paperwork</h4>
                    <p class="mt-4">Use the dropdown below to select the paperwork you want to print. The paperwork will be available on the document list when complete.</p>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label for="paperworkType" class="col-sm-12 control-label">Paperwork</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-file"></i></span></div>
                                <select name="paperworkType" class="form-control" id="paperworkType">
                                    <option value="" selected>--- Please Select ---</option>
                                    <option value="dfe">DFE Bootcamp Paperwork</option>

                                </select>
                            </div>
                        </div>
                    </div>

                    <?php //this will need to be here but also maybe needs to tie into e portfolio as well dependant on ppw 
                    ?>

                    <div class="form-group row" id="learnerCourseDiv" style="display: none;">
                        <div class="col-sm-12">
                            <label for="learnerCourse" class="col-sm-12 control-label">Select Course </label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-file"></i></span></div>
                                <select name="learnerCourse" class="form-control" id="learnerCourse">
                                    <option value="" selected>--- Please Select ---</option>
                                    <?php
                                    $learnerCourses = $scdb->get_results("SELECT * FROM learner_courses WHERE learnerID = '" . $cus['ID'] . "'");
                                    foreach ($learnerCourses as $learnerCourse) {
                                        $courseDetails = $scdb->get_row("SELECT * FROM courses WHERE ID = '" . $learnerCourse->courseID . "'");

                                        //check if cohortID is 0
                                        if ($learnerCourse->cohortID == 0) {
                                            $optionText = htmlspecialchars($courseDetails->courseName . ' - No Cohort Assigned');
                                        } else {
                                            $cohortDetails = $scdb->get_row("SELECT * FROM course_cohorts WHERE ID = '" . $learnerCourse->cohortID . "';");
                                            $optionText = htmlspecialchars($courseDetails->courseName . ' - Cohort ' . $cohortDetails->cohortNumber);
                                        }

                                        //check if dates are valid
                                        $hasValidDates = $learnerCourse->start_date != '0000-00-00' && $learnerCourse->end_date != '0000-00-00';

                                        if ($hasValidDates) {
                                            //convert dates to timestamps for comparison
                                            $startDate = strtotime($learnerCourse->start_date);
                                            $endDate = strtotime($learnerCourse->end_date);
                                            $currentDate = time();

                                            //check if this is a current/recent course
                                            if ($currentDate >= $startDate && $currentDate <= $endDate) {
                                                $optionText .= ' (Current)';
                                            } elseif ($endDate < $currentDate) {
                                                $optionText .= ' (Completed)';
                                            } elseif ($startDate > $currentDate) {
                                                $optionText .= ' (Upcoming)';
                                            }

                                            //add dates to the option text
                                            $optionText .= ' (' . date('d/m/Y', $startDate) . ' - ' . date('d/m/Y', $endDate) . ')';
                                        } else {
                                            $optionText .= ' (No Dates Assigned)';
                                        }

                                        //create the option element with the learner_course ID as value
                                        echo '<option value="' . $learnerCourse->ID . '">' . $optionText . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>


                    <a href="generateDFE.php?id=<?php echo $cus['ID']; ?>" id="dfe" class="paperButton hidden">
                        <button type="button" class="btn btn-md btn-info confirm-func">Generate Paperwork</button>
                    </a>

                </div>
            </div>
        </div>
    </div>



    <div class="col-sm-8">
        <div class="card">
            <div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Documents</h4>
                    <button type="button" class="btn btn-md btn-info mb-3 export">Select For Export</button>
                    <table id="documents-table" class="table table-striped">
                        <thead>
                            <tr>
                                <th>Document</th>
                                <th>Type</th>
                                <th>Uploaded By</th>
                                <th>Date</th>
                                <th>Deletable</th>
                                <th>Status</th>
                                <th>Tools</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $docs = $scdb->get_results("SELECT * FROM learner_docs WHERE leadID = '" . $cus['ID'] . "' AND checked != 2 AND active = 1;");
                                foreach ($docs as $doc) 
                                {
                                    $fileType = $scdb->get_row("SELECT type FROM file_types WHERE ID = " . $doc->fileType . ";")->type;
                                    $status = "Uploaded";
                                    if ($doc->checked == 1) $status = "Accepted";
                                    if ($doc->checked == 2) $status = "Rejected";
                            ?>
                                    <tr>
                                        <td><?php echo $doc->displayName; ?></td>
                                        <td><?php echo $fileType; ?></td>
                                        <td><?php
                                            $users = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '" . $doc->agentID . "'", ARRAY_A)[0];
                                            if ($users) {
                                                $username = $users['firstName'] . " " . $users['lastName'];
                                                echo $username;
                                            } else {
                                                echo $cus['firstName'] . " " . $cus['lastName'];
                                            } ?>
                                        </td>
                                        <td><?php echo date('jS M Y', strtotime($doc->uploadDate)); ?></td>
                                        <td><?php echo $doc->deleteDate ? date('jS M Y', strtotime($doc->deleteDate)) : 'Anytime'; ?></td>
                                        <td class="d-flex justify-content-center align-items-center"><strong class="docStatus status<?= $status; ?>"><?= $status; ?></strong></td>
                                        <td>
                                            <?php
                                                if ($doc->displayName == "Learner Signed Certificate") 
                                                {
                                                    $filePath = "portal/timesheets";
                                                } 
                                                else if ($doc->displayName == "Learner Signed Timesheet") 
                                                {
                                                    $filePath = "portal";
                                                } 
                                                else 
                                                {
                                                    $filePath = "uploaded_docs";
                                                }
                                            ?>
                                            <a href="#" title="view document" style="margin-right: 15px;" class="viewFile" data-path="<?= $doc->docName; ?>"><i class="fas fa-search fa-lg"></i></a>
                                            <?php 
                                                if (!$doc->deleteDate || date("Y-m-d H:i:s") >= date('Y-m-d H:i:s', strtotime($doc->deleteDate))) 
                                                { 
                                            ?>
                                                    <i title="Delete Document" class="fas fa-trash-alt fa-lg delete<?php echo $doc->ID; ?>" style="cursor: pointer;color:red;"></i>
                                            <?php 
                                                } 
                                                
                                                if (strpos($esignDocs, $doc->fileType) !== false) 
                                                { 
                                            ?>
                                                    <a href="send-esign.php?did=<?php echo $doc->ID; ?>" style="cursor: pointer;color:forestgreen;" title="send e-sign"><i class="fas fa-pen-square fa-lg ml-3"></i></a>
                                            <?php 
                                                } 
                                            ?>
                                        </td> 
                                        <script>
                                            $('.delete<?php echo $doc->ID; ?>').on('click', function() {
                                                $('.modal-body').load('del-confirm-learner-doc.php?id=<?php echo $doc->ID; ?>&lid<?php echo $cus['ID']; ?>', function() {
                                                    $('#myModal').modal({
                                                        show: true
                                                    });
                                                });
                                            });

                                            $(document).on("click", ".viewFile", function() 
                                            {
                                                let filepath = $(this).data("path");

                                                $.ajax(
                                                {
                                                    type: 'POST',
                                                    url: 'create-file-pointer.php',
                                                    data: 
                                                    {
                                                        filepath: filepath
                                                    },
                                                    success: function(code) 
                                                    {
                                                        $(location).attr('href', "file-viewer.php?id=" + code);
                                                    }
                                                });
                                            });
                                        </script>
                                    </tr>
                            <?php 
                                } 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php
        $esignChecks = $scdb->get_results("SELECT * FROM esign_details WHERE leadID = '" . $cus['ID'] . "'");
        if ($esignChecks) {
        ?>
            <div class="card">
                <div class="card-body">
                    <div class="policy_side">
                        <h4 class="card-title section_title">Esign Sent</h4>
                        <table id="documents-table" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Document</th>
                                    <th>Sent Date</th>
                                    <th>Viewed Date</th>
                                    <th>Signed Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($esignChecks as $esignCheck) {
                                    $gd = $scdb->get_results("SELECT * FROM learner_docs WHERE ID = '" . $esignCheck->docID . "'", ARRAY_A)[0];
                                ?>
                                    <tr>
                                        <td><?php echo $gd['displayName']; ?></td>
                                        <td><?php if ($esignCheck->sentDate >= '2024-01-01 00:00:01') {
                                                echo date('jS M Y H:ia', strtotime($esignCheck->sentDate));
                                            } ?></td>
                                        <td><?php if ($esignCheck->readDate >= '2024-01-01 00:00:01') {
                                                echo date('jS M Y H:ia', strtotime($esignCheck->readDate));
                                            } ?></td>
                                        <td><?php if ($esignCheck->signedDate >= '2024-01-01 00:00:01') {
                                                echo date('jS M Y H:ia', strtotime($esignCheck->signedDate));
                                            } ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>

        <div class="card <?php echo $rejectedDocCount >= 1 ? null : "hidden" ?>">
            <div class="card-body">
                <div class="policy_side">
                    <h4 class="card-title section_title">Rejected Documents</h4>
                    <table id="documents-table" class="table table-striped">
                        <thead>
                            <tr>
                                <th>Document</th>
                                <th>Type</th>
                                <th>Uploaded By</th>
                                <th>Reason</th>
                                <th>Notes</th>
                                <th>Tools</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $docs = $scdb->get_results("SELECT * FROM learner_docs WHERE leadID = '" . $cus['ID'] . "' AND checked = 2 AND active = 1;");
                            foreach ($docs as $doc) {
                                $fileType = $scdb->get_row("SELECT type FROM file_types WHERE ID = " . $doc->fileType . ";")->type;
                                $rejectReason = $scdb->get_var("SELECT name FROM rejection_reasons WHERE ID = '" . $doc->rejectReason . "';");
                            ?>
                                <tr>
                                    <td><a href="/uploaded_docs/<?php echo $doc->docName; ?>" target="_blank"><?php echo $doc->displayName; ?></a></td>
                                    <td><?php echo $fileType; ?></td>
                                    <td><?php
                                        $users = $scdb->get_results("SELECT * FROM admin_users WHERE userID = '" . $doc->agentID . "'", ARRAY_A)[0];
                                        if ($users) {
                                            $username = $users['firstName'] . " " . $users['lastName'];
                                            echo $username;
                                        } else {
                                            echo $cus['firstName'] . " " . $cus['lastName'];
                                        } ?>
                                    </td>
                                    <td><?= $rejectReason; ?></td>
                                    <td><?= $doc->notes; ?></td>
                                    <td>
                                        <form method="post">
                                            <input type="text" class="hidden" name="docID" value="<?php echo $doc->ID; ?>" hidden>
                                            <button type="submit" class="btn btn-sm btn-info" name="resolveRejection" value="resolveRejection">Acknowledge</button>
                                        </form>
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
<!-- Export Learner Modal -->
<div class="modal fade" id="exportModal" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Export Learner</h4>
                <button type="button" class="close ml-3" data-dismiss="modal">&times;</button>

            </div>
            <div class="modal-body2 modal-back">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    $('.export').on('click', function() {
        $('.modal-body2').load('export-learner-select.php?id=<?php echo $doc->ID; ?>', function() {
            $('#exportModal').modal({
                show: true
            });
        });
    });
</script>



<style>
    /* Add these styles to your existing CSS */
    .modal-xl {
        max-width: 90%;
    }

    #documentViewerModal .modal-content {
        background-color: #f5f5f5;
    }

    #documentViewerModal .modal-body {
        padding: 0;
        background-color: white;
    }

    #documentFrame {
        background-color: white;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .view-document-modal .fa-search {
        transition: color 0.3s ease;
    }

    .view-document-modal:hover .fa-search {
        color: #1565C0 !important;
    }

    #signDocumentBtn {
        background-color: #2196F3;
        border-color: #2196F3;
    }

    #signDocumentBtn:hover {
        background-color: #1565C0;
        border-color: #1565C0;
    }

    /* Add these styles to your existing CSS file or include in a style tag */

    /* Base modal styling with improved dimensions */
    .swal-extra-wide {
        width: 90% !important;
        max-width: 1400px !important;
    }

    /* Create a more refined content container */
    .swal-html-container-grid {
        padding: 10px;
    }

    /* Better height management */
    .swal-tall-content {
        max-height: 75vh !important;
        overflow-y: auto !important;
        scrollbar-width: thin;
        padding-right: 5px;
    }

    /* Professional multi-column layout */
    .missing-fields-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 20px;
        text-align: left;
        margin-bottom: 20px;
    }

    /* Section heading styling */
    .missing-field-group h4 {
        color: #2c3e50;
        margin-bottom: 12px;
        font-size: 16px;
        font-weight: 600;
        border-bottom: 1px solid #eaeaea;
        padding-bottom: 8px;
        display: flex;
        align-items: center;
    }

    /* Icon placement in headings */
    .missing-field-group h4 i {
        margin-left: 8px;
    }

    /* Section container styling */
    .missing-field-group {
        margin-bottom: 0;
        border-left: 4px solid #3498db;
        padding: 15px;
        border-radius: 6px;
        background-color: #f8f9fa;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .missing-field-group:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        background-color: #ffffff;
    }

    /* List item styling for better readability */
    .missing-field-group ul {
        margin: 0;
        padding-left: 20px;
    }

    .missing-field-group li {
        margin-bottom: 7px;
        color: #444;
        line-height: 1.4;
        position: relative;
        padding-left: 5px;
    }

    /* Critical issues section needs to stand out */
    .missing-field-group:has(h4:contains('Critical Issues')) {
        grid-column: 1 / -1;
        border-left-color: #e74c3c;
        background-color: #fff5f5;
        padding: 15px;
        border-radius: 6px;
    }

    .missing-field-group:has(h4:contains('Critical Issues')) h4 {
        color: #c0392b;
        border-bottom-color: #ffcccc;
    }

    /* Section link styling */
    .missing-field-group h4 a {
        color: #2c3e50 !important;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
    }

    .missing-field-group:has(h4:contains('Critical Issues')) h4 a {
        color: #c0392b !important;
    }

    .missing-field-group h4 a .fa-edit {
        opacity: 0.7;
        transition: opacity 0.2s, transform 0.2s;
        font-size: 14px;
        color: #3498db;
    }

    .missing-field-group h4 a:hover {
        color: #3498db !important;
    }

    .missing-field-group:has(h4:contains('Critical Issues')) h4 a:hover {
        color: #e74c3c !important;
    }

    .missing-field-group h4 a:hover .fa-edit {
        opacity: 1;
        transform: translateX(2px);
    }

    /* Section category tags for added context */
    .section-category {
        font-size: 11px;
        background-color: #e1f5fe;
        color: #0288d1;
        padding: 2px 8px;
        border-radius: 10px;
        margin-left: 10px;
        font-weight: normal;
        display: inline-block;
    }

    .missing-field-group:has(h4:contains('Critical Issues')) .section-category {
        background-color: #ffebee;
        color: #c62828;
    }

    /* Footer note styling */
    .validation-footer-note {
        grid-column: 1 / -1;
        text-align: center;
        margin-top: 25px;
        color: #7f8c8d;
        font-size: 13px;
        padding: 10px;
        background-color: #f9f9f9;
        border-radius: 4px;
        border-left: 4px solid #3498db;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let learnersName = <?php echo $jsonName; ?>


    $(document).ready(function() {
        // Debug log to confirm script execution
        console.log("Document ready function executing");

        // Define learnersName if it's not defined
        // This should be populated with the actual learner data from PHP
        if (typeof learnersName === 'undefined') {
            console.log("learnersName is not defined, creating placeholder object");
            // Create a placeholder object with the learner's name from PHP
            // You'll need to add PHP code to output this variable
            window.learnersName = {
                firstName: "<?php echo $cus['firstName']; ?>",
                lastName: "<?php echo $cus['lastName']; ?>"
            };
        }

        // Handle paperwork type change
        $("#paperworkType").change(function() {
            console.log("Paperwork type changed to:", $(this).val());
            $(".paperButton").addClass("hidden");
            $("#learnerCourseDiv").hide(); //hide div initially

            var selectedType = $(this).val();
            if (selectedType) {
                console.log("Showing learner course div for type:", selectedType);
                $("#learnerCourseDiv").show();
            }
        });

        // Function to update href with both values
        function updateHref() {
            var selectedType = $("#paperworkType").val();
            var learnerCourseId = $("#learnerCourse").val();

            console.log("updateHref called - Type:", selectedType, "Course ID:", learnerCourseId);

            if (selectedType && learnerCourseId) {
                $("#" + selectedType).removeClass("hidden");

                // Update href with learnerCourseId values
                $("#" + selectedType).attr("href", function() {
                    var baseUrl = $(this).attr("href").split("&")[0]; // Get the base URL with the ID
                    var newUrl = baseUrl + "&learnerCourseId=" + learnerCourseId;
                    console.log("Updated href to:", newUrl);
                    return newUrl;
                });

                //remove confirm-func class from all paperwork buttons to allow us to handle validation
                if (selectedType) {
                    $("#" + selectedType + " .btn").removeClass("confirm-func");
                    console.log("Removed confirm-func class from button");
                }
            } else {
                console.log("Either type or course ID missing, hiding paperwork buttons");
                $(".paperButton").addClass("hidden");
            }
        }

        // Handle learner course change
        $("#learnerCourse").change(function() {
            console.log("Learner course changed to:", $(this).val());
            updateHref();
        });

        // Setup click handlers for all paperwork buttons
        $(".paperButton").each(function() {
            var buttonId = $(this).attr('id');
            console.log("Setting up click handler for button:", buttonId);

            // Unbind any existing handlers and add validation handler
            $(this).off("click").on("click", function(e) {
                e.preventDefault();
                console.log("Paperwork button clicked:", buttonId, "URL:", $(this).attr("href"));
                validateAndGeneratePaperwork($(this).attr("href"), buttonId);
                return false; // Prevent event bubbling
            });
        });

        // Modified validation function with additional error handling and logging
        function validateAndGeneratePaperwork(targetUrl, paperworkType) {
            // Extract the parameters from the URL
            console.log("Validating " + paperworkType + " paperwork: " + targetUrl);
            var urlParts = targetUrl.split('?');
            if (urlParts.length > 1) {
                var queryString = urlParts[1];
                var params = queryString.split('&');
                var paramMap = {};

                for (var i = 0; i < params.length; i++) {
                    var pair = params[i].split('=');
                    paramMap[pair[0]] = pair[1] || '';
                }

                var leadId = paramMap['id'] || '';
                var learnerCourseId = paramMap['learnerCourseId'] || '';
                console.log("Extracted leadId:", leadId, "learnerCourseId:", learnerCourseId);
            } else {
                console.warn("No query parameters found in URL");
                var leadId = '';
                var learnerCourseId = '';
            }

            // Check if we have the required course ID
            if (!learnerCourseId) {
                console.error("Missing learnerCourseId");
                Swal.fire({
                    title: `Missing Information`,
                    text: 'Please select a course before generating paperwork.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }

            // Get learner name for display
            var displayName;
            if (typeof learnersName !== 'undefined' && learnersName.firstName && learnersName.lastName) {
                displayName = `${learnersName.firstName} ${learnersName.lastName}`;
            } else {
                console.warn("learnersName object incomplete or missing");
                displayName = "this learner";
            }

            // Show loading message
            Swal.fire({
                title: 'Validating Data',
                text: 'Checking for missing information...',
                icon: 'info',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: function() {
                    Swal.showLoading();
                }
            });

            // Call the validation script with correct path for the selected paperwork type
            console.log("Making AJAX call to:", '/ajax/paperwork-validation/validate-' + paperworkType + '.php');
            $.ajax({
                url: '/ajax/paperwork-validation/validate-' + paperworkType + '.php',
                type: 'GET',
                data: {
                    id: leadId,
                    learnerCourseId: learnerCourseId
                },
                dataType: 'json',
                success: function(response) {
                    console.log("Validation response:", response);

                    if (response.success) {
                        // All fields are present, ask for confirmation
                        Swal.fire({
                            title: `Generate ${paperworkType.toUpperCase()} Paperwork`,
                            text: response.message,
                            icon: 'success',
                            showCancelButton: true,
                            confirmButtonText: 'Generate Paperwork',
                            cancelButtonText: 'Cancel'
                        }).then(function(result) {
                            if (result.isConfirmed) {
                                // Proceed to the original URL
                                console.log("Generating paperwork, navigating to:", targetUrl);
                                window.location.href = targetUrl;
                            }
                        });
                    } else {
                        // Some fields are missing, show the detailed message with clickable headings
                        console.log("Missing fields found:", response.missingFields);
                        var htmlContent = '<div class="missing-fields-container">';

                        // Map section names to their corresponding PHP pages - with dynamic paperwork type
                        var sectionPageMap = {
                            'Personal Information': 'contact-details',
                            'Address Information': 'address',
                            'Emergency Contact': 'emergency-contact',
                            'Residency & Immigration': 'residence-eligibility',
                            'Identification': 'identification',
                            'Equal Opportunities': 'equal-opportunities',
                            'Employment Status': 'employment-details',
                            'Employed Details': 'employment-details',
                            'Unemployed Details': 'employment-details',
                            'Health & LLDD Information': 'lldd-health-concerns',
                            'Criminal Convictions': 'criminal-convictions',
                            'Prior Attainment': 'prior-attainments',
                            'Initial Assessment': 'init-assessment',
                            'Declarations': 'declaration',
                            'Programme Justification': 'programme-justification',
                            'About Learner': 'about-learner',
                            'Critical Issues': null, // No direct link for Critical Issues
                            'Assessment Issues': 'init-assessment'
                        };

                        // Dynamically add the paperwork-specific extra questions section
                        sectionPageMap[paperworkType.toUpperCase() + ' Extra Questions'] = paperworkType + '-extra-questions';

                        // Create a nice formatted list of missing fields by category with clickable headings
                        for (var group in response.missingFields) {
                            if (response.missingFields.hasOwnProperty(group)) {
                                var fields = response.missingFields[group];

                                // Handle dynamic section names (replace ESFA with current paperwork type)
                                var adjustedGroup = group;
                                if (group.includes('ESFA Extra Questions')) {
                                    adjustedGroup = paperworkType.toUpperCase() + ' Extra Questions';
                                }

                                var pageName = sectionPageMap[adjustedGroup] || null;

                                // Add category tags based on section type
                                var categoryTag = '';
                                if (adjustedGroup.includes('Information') || adjustedGroup.includes('Details')) {
                                    categoryTag = '<span class="section-category">Data</span>';
                                } else if (adjustedGroup.includes('Declaration') || adjustedGroup.includes('Declarations')) {
                                    categoryTag = '<span class="section-category">Required</span>';
                                } else if (adjustedGroup.includes('Critical')) {
                                    categoryTag = '<span class="section-category">Critical</span>';
                                } else if (adjustedGroup.includes('Assessment')) {
                                    categoryTag = '<span class="section-category">Assessment</span>';
                                } else if (adjustedGroup.includes('Extra Questions')) {
                                    categoryTag = '<span class="section-category">' + paperworkType.toUpperCase() + '</span>';
                                }

                                htmlContent += '<div class="missing-field-group">';

                                // Handle different section types with improved heading
                                if (pageName === "about-learner") {
                                    htmlContent += '<h4><a href="view-learner.php?setTab=plan"' +
                                        'class="section-link">' +
                                        adjustedGroup + categoryTag + '<i class="fas fa-edit"></i></a></h4>';
                                } else if (pageName === 'programme-justification') {
                                    htmlContent += '<h4><a href="view-learner.php?setTab=plan"' +
                                        'class="section-link">' +
                                        adjustedGroup + categoryTag + '<i class="fas fa-edit"></i></a></h4>';
                                } else if (pageName && pageName.includes('-extra-questions')) {
                                    htmlContent += '<h4><a href="view-learner.php?setTab=questions"' +
                                        'class="section-link">' +
                                        adjustedGroup + categoryTag + '<i class="fas fa-edit"></i></a></h4>';
                                } else if (pageName) {
                                    htmlContent += '<h4><a href="init-assessment.php?id=' + leadId + '&target=' + pageName + '&validations=yes"' +
                                        'class="section-link" ' +
                                        'target="_blank">' +
                                        adjustedGroup + categoryTag + '<i class="fas fa-edit"></i></a></h4>';
                                } else {
                                    htmlContent += '<h4>' + adjustedGroup + categoryTag + '</h4>';
                                }

                                // Enhanced list items
                                htmlContent += '<ul>';
                                for (var i = 0; i < fields.length; i++) {
                                    htmlContent += '<li>' + fields[i] + '</li>';
                                }
                                htmlContent += '</ul></div>';
                            }
                        }

                        // Improved footer note
                        htmlContent += '<div class="validation-footer-note">' +
                            '<i class="fas fa-info-circle mr-2"></i> Click on any section heading to edit that section in a new tab. ' +
                            'All sections must be completed for full compliance.</div>';
                        htmlContent += '</div>';

                        // SweetAlert configuration with improved settings
                        Swal.fire({
                            title: `<i class="fas fa-exclamation-triangle text-warning mr-2"></i> Missing Information For: ${displayName}`,
                            html: htmlContent,
                            icon: null, // Remove the icon since we're using a custom one in the title
                            showCancelButton: true,
                            confirmButtonText: 'Generate Anyway',
                            cancelButtonText: 'Fix Issues',
                            confirmButtonColor: '#e67e22', // Orange for caution
                            cancelButtonColor: '#3498db', // Blue for primary action
                            customClass: {
                                popup: 'swal-extra-wide',
                                content: 'swal-tall-content',
                                htmlContainer: 'swal-html-container-grid',
                                title: 'text-danger'
                            },
                            width: '90%',
                            maxWidth: '1400px'
                        }).then(function(result) {
                            if (result.isConfirmed) {
                                // User chose to proceed anyway despite missing fields
                                console.log("User chose to generate anyway, navigating to:", targetUrl);
                                window.location.href = targetUrl;
                            }
                        });
                    }
                },
                error: function(xhr, status, error) {
                    // Enhanced error handling
                    console.error("AJAX Error:", status, error);
                    console.log("Response:", xhr.responseText);
                    console.log("XHR Object:", xhr);

                    // Try to parse the response if it's JSON
                    var errorMessage = "There was an error validating the form data.";
                    try {
                        var errorObj = JSON.parse(xhr.responseText);
                        if (errorObj && errorObj.message) {
                            errorMessage = errorObj.message;
                        }
                    } catch (e) {
                        // If not valid JSON, use the raw response if it's not too long
                        if (xhr.responseText && xhr.responseText.length < 200) {
                            errorMessage = "Server error: " + xhr.responseText;
                        }
                    }

                    Swal.fire({
                        title: 'Validation Error',
                        text: errorMessage,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        }
    });
</script>