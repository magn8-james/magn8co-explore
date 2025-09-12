<?php
include 'validate.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

session_start();

$evidence = $scdb->get_row("SELECT * FROM learner_proof_document_uploads WHERE leadID = '" . $lid . "'");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

	//define the base directory
	$baseDir = '../uploaded_docs/';
	$targetDir = $baseDir . 'extra_evidence_learner/';

	//check if the 'learner_docs' directory exists, if not, create it
	if (!is_dir($targetDir)) {
		mkdir($targetDir, 0777, true);
	}

	//handle file uploads and document types
	if (!empty($_FILES['evidence']['name'][0])) {
		$fileNames = [];
		foreach ($_FILES['evidence']['tmp_name'] as $key => $tmpName) {
			$documentType = $_POST['document_type'][$key]; //get the corresponding document type

			//only proceed if the document type is not empty and file size is greater than 0
			if (!empty($documentType) && $_FILES['evidence']['size'][$key] > 0) {
				$rand = rand(10001, 99999);
				$fileName = $rand . "_" . $lid . "_" . $_FILES['evidence']['name'][$key];
				$filePath = $targetDir . $fileName;

				//move the file to the 'learner_docs' directory
				if (move_uploaded_file($tmpName, $filePath)) {
					$fileNames[] = 'learner_docs/' . $fileName; //store relative path

					// Insert into learner_docs
					$scdb->insert("learner_docs", [
						"leadID" => $lid,
						"docName" => $fileName,
						"displayName" => $documentType,
						"fileType" => 63, //set the file type as 63 which is additional evidence
						"agentID" => 0,
						"additionalInfo" => $documentType //store document type in additionalInfo
					]);
				} else {
					echo "Failed to upload file: " . $_FILES['evidence']['name'][$key];
				}
			}
		}
		$data['docPath'] = implode(',', $fileNames); //store all file paths in a comma-separated string

	}

	//redirect
	header("Location: index.php?id=" . $id);
	exit;
}
?>

<!DOCTYPE html>

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="">
	<meta name="author" content="">
	<link rel="icon" type="image/png" sizes="16x16" href="../assets/images/netcom-favicon.png">
	<title><?php echo site_name(); ?> | powered by magn8</title>
	<link href="../dist/css/style.min.css" rel="stylesheet">
	<script src="../assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<link rel="stylesheet" href="../assets/node_modules/dropify/dist/css/dropify.min.css">
	<link href="../dist/css/pages/dashboard1.css" rel="stylesheet">
</head>

<body>
	<?php get_upload_topbar(); ?>

	<div class="row mt-5">
		<div class="col-12 col-md-3">
			&nbsp;
		</div>
		<div class="col-12 col-md-6">
			<div class="card mt-2">
				<div class="card-body">
					<div class="section_title">
						<h4 class="card-title mb-0">Additional Evidence</h4>
					</div>
					<label class="mt-2">This upload is optional unless you have been requested to upload any extra documents. You may remove and replace this file at any time. You can only upload one extra document at a time.</label>
					<form class="form-horizontal" method="post" enctype="multipart/form-data">

						<!-- Container for the dynamic file inputs -->
						<div class="form-group row" id="file-upload-container">
							<div class="col-sm-12">
								<!-- Document Type Input -->
								<label for="document-type-1" class="col-form-label">Document Type:</label>
								<div class="input-group mb-2">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-file"></i></span></div>
									<input type="text" class="form-control" name="document_type[]" id="document-type-1" placeholder="Specify the type of document">
								</div>
								<!-- Evidence Upload Input -->
								<label class="col-sm-12 control-label">Evidence Upload:</label>
								<div class="input-group">
									<input type="file" name="evidence[]" class="form-control file-input" id="evidence1" data-index="1">
								</div>
							</div>
						</div>

						<!-- Template for new file inputs -->
						<template id="file-input-template">
							<div class="input-group mt-4">
								<!-- Document Type Input -->
								<label for="document-type-{{index}}" class="col-form-label">Document Type:</label>
								<div class="input-group mb-2">
									<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-file"></i></span></div>
									<input type="text" class="form-control" name="document_type[]" id="document-type-{{index}}" placeholder="Specify the type of document">
								</div>
								<!-- Evidence Upload Input -->
								<input type="file" name="evidence[]" class="form-control file-input" id="evidence{{index}}" data-index="{{index}}">
							</div>
						</template>

						<div class="mt-4">
							<button type="submit" class="btn btn-primary">Submit</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<?php get_footer(); ?>
	<script src="/dist/js/dropify.min.js"></script>
	<script>
		$(document).ready(function() {

			var fileIndex = 2; //start with the second file input

			//event listener for file input changes
			$(document).on('change', '.file-input', function() {
				var $this = $(this);
				var index = $this.data('index');

				//check if a file is selected and the current number of inputs is less than maxFiles
				if ($this.val() && index === fileIndex - 1) {
					//clone the template and set the new index
					var $newInput = $($('#file-input-template').html().replace(/{{index}}/g, fileIndex));
					//append the new input to the container
					$('#file-upload-container').append($newInput);
					//initialize Dropify on the new input
					$newInput.find('input[type="file"]').dropify();
					//increment the file index
					fileIndex++;

				}
			});

			//initialize Dropify on the first input
			$('.file-input').dropify();
		})
	</script>

</body>

</html>