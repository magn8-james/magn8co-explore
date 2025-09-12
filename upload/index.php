<?php
include 'validate.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

session_start();

//get company information
$company = $scdb->get_row("SELECT * FROM company_info WHERE id = 1");
$company_name = $company->name ?? site_name();
$company_logo = $company->logo ?? img_prefix() . '-favicon.png';

//check document status
$evidence = $scdb->get_row("SELECT * FROM learner_proof_document_uploads WHERE leadID = '" . $lid . "'");

//check if maximum documents have been uploaded
$space = ($evidence && $evidence->evidence1File != null && $evidence->evidence2File != null &&
	$evidence->evidence3File != null && $evidence->evidence4File != null);

//get document status
$id_status = $evidence && $evidence->identificationProofID ? 'Uploaded' : 'Pending';
$employment_status = $evidence && $evidence->employmentProofID ? 'Uploaded' : 'Pending';
$address_status = $evidence && $evidence->addressProofID ? 'Uploaded' : 'Pending';
$benefits_status = $evidence && $evidence->benefitsProofID ? 'Uploaded' : 'Pending';

//get learner info
$learner = $scdb->get_row("SELECT * FROM leads WHERE leadID = '" . $lid . "'");
$learner_name = $learner ? $learner->firstName . ' ' . $learner->lastName : 'Learner';


$all_docs_uploaded = false;
if (
	$evidence &&
	$evidence->identificationProofID &&
	$evidence->employmentProofID &&
	$evidence->addressProofID &&
	$evidence->benefitsProofID
) {
	$all_docs_uploaded = true;
}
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
	<title><?php echo $company_name; ?> | Document Upload Portal</title>
	<link href="../dist/css/style.min.css" rel="stylesheet">
	<link href="../dist/css/pages/dashboard1.css" rel="stylesheet">
	<script src="../assets/node_modules/jquery/jquery-3.2.1.min.js"></script>

	<style>
		.upload-card {
			border-radius: 8px;
			box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
			transition: all 0.3s ease;
			margin-bottom: 20px;
		}

		.upload-card:hover {
			box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
			transform: translateY(-5px);
		}

		.portal-header {
			background: linear-gradient(135deg, #2193b0, #6dd5ed);
			color: white;
			padding: 20px;
			border-radius: 8px 8px 0 0;
			margin-bottom: 20px;
		}

		.document-section {
			padding: 15px;
			border-left: 4px solid #2193b0;
			margin-bottom: 20px;
			background-color: #f9f9f9;
			border-radius: 0 4px 4px 0;
		}

		.document-section h4 {
			margin-bottom: 10px;
			color: #333;
		}

		.status-badge {
			display: inline-block;
			padding: 5px 10px;
			border-radius: 20px;
			font-size: 12px;
			font-weight: bold;
			margin-left: 10px;
		}

		.status-pending {
			background-color: #ffeaa7;
			color: #d35400;
		}

		.status-uploaded {
			background-color: #55efc4;
			color: #00b894;
		}

		.upload-btn {
			border-radius: 4px;
			padding: 8px 15px;
			transition: all 0.3s ease;
		}

		.upload-btn:hover {
			transform: scale(1.05);
		}

		.welcome-message {
			margin-bottom: 20px;
			padding: 15px;
			background-color: #f8f9fa;
			border-radius: 4px;
			border-left: 4px solid #6c5ce7;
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
						<h2><i class="fas fa-upload mr-2"></i> <?php echo $company_name; ?> Upload Portal</h2>
						<p class="mb-0">Welcome, <?php echo $learner_name; ?>! Please upload the required documents to proceed with your training.</p>
					</div>

					<div class="card-body">
						<div class="welcome-message">
							<p><strong><?php echo $company_name; ?></strong> has requested that you upload various documents as evidence required to proceed with your training.</p>
							<p>For each document, you'll need to select the document type from a dropdown menu and upload the corresponding file.</p>
							<p>You may return to this page at any time if you need to gather your evidence first.</p>

							<?php if ($space): ?>
								<div class="alert alert-warning">
									<i class="fas fa-exclamation-triangle mr-2"></i> You have reached your maximum number of additional documents.
									If you need to upload additional documents, please contact a member of our staff for assistance.
								</div>
							<?php endif; ?>
						</div>



						<?php if ($all_docs_uploaded): ?>
							<div class="alert alert-success mb-4">
								<div class="d-flex align-items-center">
									<div class="mr-3">
										<i class="fas fa-check-circle" style="font-size: 2rem;"></i>
									</div>
									<div>
										<h4 class="alert-heading mb-1">All Documents Uploaded!</h4>
										<p class="mb-0">Thank you for uploading all required documents. Our team will review them shortly. If we need any additional information, we'll contact you.</p>
									</div>
								</div>
							</div>
						<?php endif; ?>

						<h4 class="card-title mb-4"><i class="fas fa-file-alt mr-2"></i> Required Documents</h4>

						<!-- Proof of Identification -->
						<div class="document-section">
							<h4>
								<i class="fas fa-id-card mr-2"></i> Proof of Identification
								<span class="status-badge <?php echo $id_status == 'Uploaded' ? 'status-uploaded' : 'status-pending'; ?>">
									<?php echo $id_status; ?>
								</span>
							</h4>
							<p>Upload a valid government-issued photo ID to verify your identity.</p>
							<a href="likeness.php?id=<?php echo $link; ?>" class="btn btn-primary upload-btn">
								<?php echo $id_status == 'Uploaded' ? '<i class="fas fa-sync-alt mr-1"></i> Update' : '<i class="fas fa-upload mr-1"></i> Upload'; ?>
							</a>
						</div>

						<!-- Proof of Employment -->
						<div class="document-section">
							<h4>
								<i class="fas fa-briefcase mr-2"></i> Proof of Employment
								<span class="status-badge <?php echo $employment_status == 'Uploaded' ? 'status-uploaded' : 'status-pending'; ?>">
									<?php echo $employment_status; ?>
								</span>
							</h4>
							<p>Upload a recent payslip or employment contract as proof of your current employment.</p>
							<a href="upload_payslip.php?id=<?php echo $link; ?>" class="btn btn-primary upload-btn">
								<?php echo $employment_status == 'Uploaded' ? '<i class="fas fa-sync-alt mr-1"></i> Update' : '<i class="fas fa-upload mr-1"></i> Upload'; ?>
							</a>
						</div>

						<!-- Proof of Address -->
						<div class="document-section">
							<h4>
								<i class="fas fa-home mr-2"></i> Proof of Address
								<span class="status-badge <?php echo $address_status == 'Uploaded' ? 'status-uploaded' : 'status-pending'; ?>">
									<?php echo $address_status; ?>
								</span>
							</h4>
							<p>Upload a utility bill, bank statement, or other document showing your current residential address.</p>
							<a href="address.php?id=<?php echo $link; ?>" class="btn btn-primary upload-btn">
								<?php echo $address_status == 'Uploaded' ? '<i class="fas fa-sync-alt mr-1"></i> Update' : '<i class="fas fa-upload mr-1"></i> Upload'; ?>
							</a>
						</div>

						<!-- Proof of Benefits -->
						<div class="document-section">
							<h4>
								<i class="fas fa-hand-holding-heart mr-2"></i> Proof of Benefits
								<span class="status-badge <?php echo $benefits_status == 'Uploaded' ? 'status-uploaded' : 'status-pending'; ?>">
									<?php echo $benefits_status; ?>
								</span>
							</h4>
							<p>Upload documentation showing your eligibility for the benefits you have claimed.</p>
							<a href="benefits.php?id=<?php echo $link; ?>" class="btn btn-primary upload-btn">
								<?php echo $benefits_status == 'Uploaded' ? '<i class="fas fa-sync-alt mr-1"></i> Update' : '<i class="fas fa-upload mr-1"></i> Upload'; ?>
							</a>
						</div>

						<div class="text-center mt-4">
							<p>If you have any questions or need assistance, please contact our support team.</p>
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
	<script src="../assets/node_modules/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
	<script src="../dist/js/waves.js"></script>
	<script src="../dist/js/custom.min.js"></script>
	<script>
		$(function() {
			//initialize tooltips
			$('[data-toggle="tooltip"]').tooltip();

			//check for completed uploads
			// const totalDocs = 4;
			// const uploadedDocs = document.querySelectorAll('.status-uploaded').length;

			// if (uploadedDocs === totalDocs) {
			// 	alert('Thank you! You have successfully uploaded all required documents.');
			// }
		});
	</script>
</body>

</html>