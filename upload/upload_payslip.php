<?php
include 'validate.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
session_start();

// Get company information
$company = $scdb->get_row("SELECT * FROM company_info WHERE id = 1");
$company_name = $company->name ?? site_name();
$company_logo = $company->logo ?? img_prefix() . '-favicon.png';

$current_page = basename(__FILE__, '.php'); // Gets current filename without extension

// Get evidence if it exists
$evidence = $scdb->get_row("SELECT * FROM learner_proof_document_uploads WHERE leadID = '" . $lid . "'");


$id_status = $evidence && $evidence->identificationProofID ? true : false;
$employment_status = $evidence && $evidence->employmentProofID ? true : false;
$address_status = $evidence && $evidence->addressProofID ? true : false;
$benefits_status = $evidence && $evidence->benefitsProofID ? true : false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $file = $_FILES['employment'];
    $moved = false;
    $employmentID = $_POST['employmentType'];

    // Validate document type selection
    if (empty($employmentID)) {
        $error_message = "Please select a document type.";
    } else {
        $employmentDocumentation = $scdb->get_row("SELECT * FROM employment_proof_documents WHERE ID = '" . $employmentID . "'");
        //assign both these values to identification type
        $proofType = $displayName = $employmentDocumentation->type;

        //if file exists move it, make directories and name it
        if ($file && $file['size'] > 0) {
            $fileName = uploadFile($file, "/learner_docs/");

            //if file is moved insert into learnerDocs
            if ($fileName) {
                $scdb->insert("learner_docs", [
                    "leadID" => $lid,
                    "docName" => $fileName,
                    "displayName" => $displayName,
                    "fileType" => 60,
                    "agentID" => 0,
                    "proofType" => $proofType
                ]);

                if ($evidence) {
                    //update learner_proof_document_uploads
                    $scdb->query("
                        UPDATE learner_proof_document_uploads 
                        SET employmentProofID = '" . $employmentID . "' 
                        WHERE leadID = '" . $lid . "'
                    ");
                } else {
                    //insert learner_proof_document_uploads
                    $scdb->insert("learner_proof_document_uploads", [
                        "leadID" => $lid,
                        "employmentProofID" => $employmentID
                    ]);
                }

                // Set a session variable to show success message
                $_SESSION['upload_success'] = true;
                $_SESSION['upload_type'] = 'employment';

                //check what document should be next based on what's already uploaded
                $next_document = getNextDocument($lid);

                //set 2-second delay with redirect to either the next document or back to index
                if ($next_document) {
                    header("refresh:2;url=" . $next_document . ".php?id=" . $link);
                } else {
                    header("refresh:2;url=index.php?id=" . $link . "&completed=true");
                }
            } else {
                $error_message = "Failed to upload file. Please try again.";
            }
        } else {
            $error_message = "Please select a file to upload.";
        }
    }
}

// Get learner info
$learner = $scdb->get_row("SELECT * FROM leads WHERE leadID = '" . $lid . "'");
$learner_name = $learner ? $learner->firstName . ' ' . $learner->lastName : 'Learner';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php echo $company_name; ?> Document Upload Portal">
    <meta name="author" content="<?php echo $company_name; ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/<?php echo img_prefix(); ?>-favicon.png">
    <title><?php echo $company_name; ?> | Proof of Employment</title>

    <!-- Core CSS -->
    <link href="../dist/css/style.min.css" rel="stylesheet">
    <link href="../dist/css/pages/dashboard1.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="../assets/node_modules/jquery/jquery-3.2.1.min.js"></script>

    <!-- Dropify CSS -->
    <link rel="stylesheet" href="../assets/node_modules/dropify/dist/css/dropify.min.css">

    <!-- Custom Upload Portal CSS -->
    <link href="../dist/css/upload-portal.css" rel="stylesheet">

    <!-- Additional Inline Styles -->
    <style>
        .progress-indicator {
            display: flex;
            margin-bottom: 30px;
        }

        .progress-step {
            flex: 1;
            text-align: center;
            position: relative;
        }

        .progress-step:before {
            content: '';
            height: 2px;
            background-color: #ddd;
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            z-index: 1;
        }

        .progress-step:first-child:before {
            left: 50%;
        }

        .progress-step:last-child:before {
            right: 50%;
        }

        .progress-step.active:before,
        .progress-step.completed:before {
            background-color: #2193b0;
        }

        .step-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #ddd;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
        }

        .active .step-icon {
            background-color: #2193b0;
            color: white;
        }

        .completed .step-icon {
            background-color: #55efc4;
            color: white;
        }

        .step-label {
            margin-top: 8px;
            font-size: 12px;
        }

        .active .step-label {
            color: #2193b0;
            font-weight: bold;
        }

        .completed .step-label {
            color: #00b894;
            font-weight: bold;
        }

        .back-to-main {
            position: absolute;
            top: 20px;
            left: 20px;
        }

        .file-size-display {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 5px;
        }

        .doc-examples {
            background-color: #f8f9fa;
            border-left: 4px solid #2193b0;
            padding: 15px;
            margin-top: 20px;
            border-radius: 4px;
        }

        .doc-examples ul {
            margin-bottom: 0;
            padding-left: 20px;
        }
    </style>
</head>

<body>
    <?php get_upload_topbar(); ?>

    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card upload-card">
                    <div class="portal-header">
                        <div class="back-to-main">
                            <a href="index.php?id=<?php echo $link; ?>" class="btn btn-sm btn-light">
                                <i class="fas fa-arrow-left mr-1"></i> Back
                            </a>
                        </div>
                        <h2 class="text-center"><i class="fas fa-briefcase mr-2"></i> Proof of Employment</h2>
                        <p class="text-center mb-0">Upload a payslip or contract to verify your employment status</p>
                    </div>

                    <div class="card-body">
                        <div class="progress-steps">
                            <div class="step <?php echo $id_status ? 'completed' : ($current_page == 'likeness' ? 'active' : ''); ?>">
                                <div class="step-icon">
                                    <?php if ($id_status): ?>
                                        <i class="fas fa-check"></i>
                                    <?php else: ?>
                                        1
                                    <?php endif; ?>
                                </div>
                                <div class="step-label">Identification</div>
                            </div>
                            <div class="step <?php echo $employment_status ? 'completed' : ($current_page == 'upload_payslip' ? 'active' : ''); ?>">
                                <div class="step-icon">
                                    <?php if ($employment_status): ?>
                                        <i class="fas fa-check"></i>
                                    <?php else: ?>
                                        2
                                    <?php endif; ?>
                                </div>
                                <div class="step-label">Employment</div>
                            </div>
                            <div class="step <?php echo $address_status ? 'completed' : ($current_page == 'address' ? 'active' : ''); ?>">
                                <div class="step-icon">
                                    <?php if ($address_status): ?>
                                        <i class="fas fa-check"></i>
                                    <?php else: ?>
                                        3
                                    <?php endif; ?>
                                </div>
                                <div class="step-label">Address</div>
                            </div>
                            <div class="step <?php echo $benefits_status ? 'completed' : ($current_page == 'benefits' ? 'active' : ''); ?>">
                                <div class="step-icon">
                                    <?php if ($benefits_status): ?>
                                        <i class="fas fa-check"></i>
                                    <?php else: ?>
                                        4
                                    <?php endif; ?>
                                </div>
                                <div class="step-label">Benefits</div>
                            </div>
                        </div>

                        <?php if (isset($error_message)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle mr-2"></i> <?php echo $error_message; ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($success_message)): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle mr-2"></i> <?php echo $success_message; ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        <?php endif; ?>

                        <div class="document-section">
                            <div class="mb-4">
                                <h5><i class="fas fa-info-circle mr-2"></i> Why we need this</h5>
                                <p>Please upload a picture or a PDF of your payslip or contract to prove your employment status.
                                    This information helps us verify your eligibility for the training program.</p>
                            </div>

                            <form class="form-horizontal" method="post" enctype="multipart/form-data">
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label">Document Type:</label>
                                    <div class="col-md-9">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                                            </div>
                                            <select class="form-control" name="employmentType" required>
                                                <option value="" selected>--- please select ---</option>
                                                <?php
                                                $employmentTypes = $scdb->get_results("SELECT * FROM employment_proof_documents WHERE active = 1");
                                                foreach ($employmentTypes as $employmentType) {
                                                    $selected = ($evidence && $evidence->employmentProofID == $employmentType->ID) ? 'selected' : '';
                                                ?>
                                                    <option value="<?php echo $employmentType->ID ?>" <?php echo $selected; ?>><?php echo $employmentType->type ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <small class="form-text text-muted">Select the type of employment verification document you're uploading</small>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label">Upload Document:</label>
                                    <div class="col-md-9">
                                        <input type="file" name="employment" class="dropify"
                                            data-allowed-file-extensions="jpg jpeg png pdf" required>
                                        <small class="form-text text-muted">Supported formats: JPG, PNG, PDF. Maximum size: 5MB</small>
                                        <div class="file-size-display"></div>
                                    </div>
                                </div>

                                <div class="form-group row mt-4">
                                    <div class="col-md-9 offset-md-3">
                                        <button type="submit" class="btn btn-info btn-lg">
                                            <i class="fas fa-upload mr-1"></i> Upload Document
                                        </button>
                                        <a href="index.php?id=<?php echo $link; ?>" class="btn btn-danger btn-lg ml-2">
                                            <i class="fas fa-times mr-1"></i> Cancel
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="doc-examples">
                            <h5><i class="fas fa-lightbulb mr-2"></i> Acceptable documents</h5>
                            <p>The following documents are typically accepted as proof of employment:</p>
                            <ul>
                                <li>Recent payslip (within the last 3 months)</li>
                                <li>Employment contract</li>
                                <li>Offer letter from employer</li>
                                <li>Self-employment documentation</li>
                                <li>Tax returns (if self-employed)</li>
                            </ul>
                            <p class="mt-2 mb-0"><small>Please ensure all sensitive information is visible but you may redact/blur your bank details if they appear on the document.</small></p>
                        </div>

                        <div class="text-center mt-4">
                            <p><small>If you're having trouble uploading, please contact our support team for assistance.</small></p>
                            <p class="mb-0"><small>Powered by magn8</small></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php get_footer(); ?>

    <!-- Required JavaScript -->
    <script src="../assets/node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../dist/js/dropify.min.js"></script>
    <script>
        $(function() {
            // Initialize file upload
            $('.dropify').dropify({
                messages: {
                    default: 'Drag and drop a file here or click',
                    replace: 'Drag and drop or click to replace',
                    remove: 'Remove',
                    error: 'Oops, something went wrong.'
                }
            });

            // Form validation
            $('form').on('submit', function(e) {
                var docType = $('select[name="employmentType"]').val();
                var file = $('input[name="employment"]').val();

                if (!docType) {
                    alert('Please select a document type');
                    e.preventDefault();
                    return false;
                }

                if (!file) {
                    alert('Please select a file to upload');
                    e.preventDefault();
                    return false;
                }

                // Show loading indicator
                if (docType && file) {
                    $('button[type="submit"]').html('<i class="fas fa-spinner fa-spin mr-1"></i> Uploading...').attr('disabled', true);

                    // Add loading overlay
                    $('body').append('<div id="loading-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; justify-content: center; align-items: center;"><div style="background: white; padding: 20px; border-radius: 5px; text-align: center;"><i class="fas fa-spinner fa-spin" style="font-size: 30px; margin-bottom: 10px; color: #2193b0;"></i><p>Uploading your document...</p></div></div>');
                }
            });

            // Handle error notifications
            $('.alert-dismissible').each(function() {
                var alert = $(this);
                setTimeout(function() {
                    alert.alert('close');
                }, 5000);
            });

            // Add file type validation
            $('.dropify').on('change', function() {
                if (this.files[0]) {
                    var fileExtension = this.files[0].name.split('.').pop().toLowerCase();
                    var allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];

                    if ($.inArray(fileExtension, allowedExtensions) == -1) {
                        alert('Invalid file type. Please upload a JPG, PNG, or PDF file.');
                        this.value = '';
                        return false;
                    }

                    var fileSize = this.files[0].size / 1024 / 1024; // in MB
                    if (fileSize > 5) {
                        alert('File size exceeds 5MB. Please upload a smaller file.');
                        this.value = '';
                        return false;
                    }

                    // Display file size
                    var fileSizeText = (this.files[0].size / 1024).toFixed(2) + ' KB';
                    $('.file-size-display').text('Selected file size: ' + fileSizeText);
                }
            });

            // Add tooltip for more information
            $('[data-toggle="tooltip"]').tooltip();

            // Enhance document type selection
            $('select[name="employmentType"]').on('change', function() {
                if ($(this).val()) {
                    $(this).addClass('is-valid').removeClass('is-invalid');
                } else {
                    $(this).addClass('is-invalid').removeClass('is-valid');
                }
            });

            // Add confirmation before cancel
            $('.btn-danger').on('click', function(e) {
                if (!confirm('Are you sure you want to cancel? Any unsaved changes will be lost.')) {
                    e.preventDefault();
                    return false;
                }
            });
        });
    </script>
</body>

</html>