<?php
include 'validate.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
session_start();

$evidence = $scdb->get_row("SELECT * FROM onboarding_identification WHERE leadID = " . $lid . ";");
if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
	$image = $_FILES['likeness'];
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

		$newFileName = "likeness-" . time() . ".$extension";
		$moved = move_uploaded_file($image['tmp_name'], "$folder/$newFileName");
	
		if($moved) 
		{
			if($evidence) 
			{
				$scdb->query("UPDATE onboarding_identification SET likenessFile = '" . $newFileName . "', likenessType = " . $_POST['type'] . " WHERE leadID = " . $lid . ";");
			} else 
			{
				$scdb->insert("onboarding_identification", [
					"leadID" => $lid,
					"likenessFile" => $newFileName
				]);
			}
		}
	}
	
	if(isset($_POST['likeness'])) 
	{
		$type = $_POST['likeness']['type'] ?: 1;
	
		if($evidence) 
		{
			$scdb->query("UPDATE onboarding_identification SET likenessType = " . $type . " WHERE leadID = " . $lid . ";");
		} 
		else 
		{
			$scdb->insert("onboarding_identification", [
				'leadID' => $lid,
				"likenessType" => $type
			]);
		}
	}

	$evidence = $scdb->get_row("SELECT * FROM onboarding_identification WHERE leadID = " . $lid . ";");

	$benefits = $scdb->get_row("SELECT benefits FROM onboarding_unemployment WHERE leadID = " . $lid . ";")->benefits;
	$national = $scdb->get_row("SELECT res_status FROM onboarding_residence_eligibility WHERE leadID = " . $lid . ";")->res_status;

	$showLikeness = $evidence->likenessFile == NULL;
	$showAddress = $evidence->proofAddressFile == NULL;
	$showBenefits = $evidence->proofBenefitFile == NULL && $benefits != 0;

	if (!($showLikeness || $showAddress || $showBenefits))
	{
		$updated = $scdb->query("UPDATE onboarding_identification SET status = 1 WHERE leadID = " . $lid . ";");
		sendIDInternalEmail($lid);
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
					<h4 class="card-title mb-0">Proof of Identification</h4>
				</div>
				<label class="mt-2">You have been asked to provide a picture of yourself to prove your identity. This is to ensure that nobody else can steal your identity. Click on the box below or drag in a file to upload an image.</label>
				<form class="form-horizontal" method="post" enctype="multipart/form-data">
					<div class="form-group row mt-2">
						<div class="col-sm-6">
							<label class="form-label mt-2">Document Type: </label>
							<div class="input-group">
								<div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-file"></i></span></div>
								<select class="form-control" name="type">
									<option value="" selected>--- please select ---</option>
									<option value="1" <?php echo $images['likenessType'] == '1' ? 'selected' : ''; ?>>UK Passport</option>
									<option value="2" <?php echo $images['likenessType'] == '2' ? 'selected' : ''; ?>>UK Full A4 Birth Certificate</option>
									<option value="3" <?php echo $images['likenessType'] == '3' ? 'selected' : ''; ?>>Evisa &amp; EU Passport</option>
									<option value="4" <?php echo $images['likenessType'] == '3' ? 'selected' : ''; ?>>Valid Residency Permit</option>
								</select>
							</div>
						</div>
					</div>
					<div class="form-group row mt-2">
						<div class="col-sm-9">
							<div class="input-group col-sm-9 pl-0">
								<input type="file" name="likeness" class="dropify" data-default-file="<?php echo './uploads/' . $lid . '/' . $evidence->likenessFile; ?>">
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