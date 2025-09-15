<?php
include 'load.php';
include 'load-assessment.php';

$title = "My Aims";
$step = 15;

$aims = $scdb->get_results("SELECT * FROM assessment_aims WHERE assessmentID = $_SESSION[assessmentID]", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

	$scdb->query("DELETE FROM assessment_aims WHERE assessmentID = $_SESSION[assessmentID]");

    foreach ($_POST['aims'] as $aim) {
        $scdb->insert("assessment_aims", [
            'assessmentID' => $_SESSION['assessmentID'],
            'aim' => $aim,
        ]);
    }

    $scdb->query("UPDATE assessments SET status = $step WHERE ID = $_SESSION[assessmentID] AND status < $step", ARRAY_A);

    header("Location: /");
}

get_header_top();
get_header_end('assessment'); ?>

<div class="container-lg">
	<div class="row" id="assessment">
		<div class="assessment-nav">
            <?php include 'templates/partial/process.php'; ?>
		</div>
		<div class="assessment-form">
			<form class="form-horizontal p-t-20" method="post">
				<p>What are your Aims on these courses?</p>
				<div class="row">
					<div class="col-12 p-0">
						<div id="comp_choices">
                            <?php if($aims) {foreach ($aims as $aim) { ?>
							<div class="d-flex cchoice mt-3 align-items-center">
								<div class="col-11">
									<textarea name="aims[]"><?php echo $aim['aim'];?></textarea>
								</div>
								<div class="col-sm-1 text-center"><a href="#repeater" class="ccremove"><i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a></div>
							</div>
							<?php }} else {?>
							<div class="d-flex cchoice mt-3 align-items-center">
								<div class="col-11">
									<textarea name="aims[]"></textarea>
								</div>
								<div class="col-sm-1 text-center"><a href="#repeater" class="ccremove"><i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a></div>
							</div>
							<?php }?>
						</div>
					</div>
				</div>
				<div class="my-8">
					<button type="button" id="comp_add" class="btn btn-md btn-auto bg-blue text-white block">Add Aim</button>
				</div>
				<script>
                    $("#comp_add").click(function () {
                        var html = '<div class="d-flex cchoice mt-3 align-items-center"><div class="col-11"><textarea name="aims[]" ></textarea></div> <div class="col-sm-1 text-center"><a href="#repeater" class="ccremove"><i class="fas fa-trash-alt fa-lg" style="color:red;"></i></a></div></div>';

                        $("#comp_choices").append(html);
                    });

                    //REMOVE
                    $("#comp_choices").on('click', '.ccremove', function () {
                        $(this).closest('.cchoice').remove();
                    });
				</script>
				<button class="btn btn-md btn-auto bg-blue text-white block">Submit</button>
			</form>
		</div>
		<div class="assessment-detail">
			<h3>Description</h3>
			<p>Some descriptive text here...</p>
		</div>
	</div>
</div>

<?php get_footer(); ?>
