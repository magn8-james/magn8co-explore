<?php
include 'validate.php'; 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
session_start();

$evidence = $scdb->get_row("SELECT * FROM onboarding_identification WHERE leadID = " . $lid . ";");
if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
	$image = $_FILES['evidence'];
	$moved = false;

	if ($image) 
	{
		$imageInfo = pathinfo($image['name']);
		$folder = "../uploads/$lid";
		$extension = $imageInfo['extension'];

		if (!file_exists($folder)) 
		{
			mkdir($folder, 755, true);
		}

		$newFileName = "evidence-" . time() . ".$extension";
		$moved = move_uploaded_file($image['tmp_name'], "$folder/$newFileName");
	
		if($moved) 
		{
			if($evidence) 
			{
                if (!$evidence->evidence1File)
                {
                    $scdb->query("UPDATE onboarding_identification SET evidence1File = '" . $newFileName . "' WHERE leadID = " . $lid . ";");
                    $scdb->query("UPDATE onboarding_identification SET evidence1Type = '" . $_POST['type'] . "' WHERE leadID = " . $lid . ";");
                }
                else if (!$evidence->evidence2File)
                {
                    $scdb->query("UPDATE onboarding_identification SET evidence2File = '" . $newFileName . "' WHERE leadID = " . $lid . ";");
                    $scdb->query("UPDATE onboarding_identification SET evidence2Type = '" . $_POST['type'] . "' WHERE leadID = " . $lid . ";");
                }
                else if (!$evidence->evidence3File)
                {
                    $scdb->query("UPDATE onboarding_identification SET evidence3File = '" . $newFileName . "' WHERE leadID = " . $lid . ";");
                    $scdb->query("UPDATE onboarding_identification SET evidence3Type = '" . $_POST['type'] . "' WHERE leadID = " . $lid . ";");
                }
                else if (!$evidence->evidence4File)
                {
                    $scdb->query("UPDATE onboarding_identification SET evidence4File = '" . $newFileName . "' WHERE leadID = " . $lid . ";");
                    $scdb->query("UPDATE onboarding_identification SET evidence4Type = '" . $_POST['type'] . "' WHERE leadID = " . $lid . ";");
                }
			} 
            else 
			{
				$scdb->insert("onboarding_identification", [
					"leadID" => $lid,
					"evidence1File" => $newFileName,
                    "evidence1Type" => $type
				]);
			}
		}
	}
    header("Location: index.php?id=" . $id);
}

?>
<!DOCTYPE html><head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/magn8-cv-favicon.jpg">
    <title><?php echo site_name(); ?> | powered by magn8</title>
	<link href="../dist/css/style.min.css" rel="stylesheet">
	<script src="../assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<link rel="stylesheet" href="../assets/node_modules/dropify/dist/css/dropify.min.css">
	<link href="../dist/css/pages/dashboard1.css" rel="stylesheet">
</head>
<body>
<?php get_upload_topbar();?>

<div class="row mt-5">
	<div class="col-12 col-md-6 offset-md-3">
		<div class="card mt-2">
			<div class="card-body">
				<div class="section_title">
					<h4 class="card-title mb-0">Additional Evidence</h4>
				</div>
				<label class="mt-2">This upload is optional unless you have been requested to upload any extra documents. You may remove and replace this file at any time. You can only upload one extra document at a time.</label>
				<form class="form-horizontal" method="post" enctype="multipart/form-data">
					<div class="form-group row mt-2">
						<div class="col-sm-6">
							<label class="form-label mt-2">Document Type: </label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-file"></i></span></div>
								<input type="text" class="form-control" name="type" value="<?php echo $evidence->evidenceType; ?>" placeholder="What kind of file are you uploading?">
							</div>
						</div>
					</div>
					<div class="form-group row mt-2">
						<div class="col-sm-9">
							<label for="evidence">Upload Document:</label>
							<div class="input-group col-sm-9 pl-0">
								<input type="file" name="evidence" class="dropify" data-default-file="<?php echo './uploads/' . $lid . '/' . $evidence->evidenceFile; ?>">
							</div>
							<button type="submit" class="mt-3 btn btn-lg btn-info">Upload</button> &nbsp; <a href="index.php"><button class="mt-3 btn btn-lg btn-danger">Cancel</button></a>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
<?php get_footer();?>
<script src="/dist/js/dropify.min.js"></script>
<script>
    $(function () {
        $('.dropify').dropify();
    });
</script>
</body>