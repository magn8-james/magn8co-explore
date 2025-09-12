<?php
include 'validate.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
session_start();

if ($details->docType == "exit-review")
{
    $doc = $scdb->get_row("SELECT * FROM cohort_exit_reviews WHERE ID = '" . $id . "';");
    $filePath = "/portal/" . $doc->filePath;
    $cus = getCustomer($doc->learnerID);
}
else if ($details->docType == "timesheet")
{
    $doc = $scdb->get_row("SELECT * FROM cohort_timesheets WHERE ID = '" . $id . "';");
    $filePath = "/portal/" . $doc->filePath;
    $cus = getCustomer($doc->learnerID);
}
else
{
    $doc = $scdb->get_row("SELECT * FROM learner_docs WHERE ID = '" . $id . "';");
    $filePath = "/uploaded_docs/" . $doc->docName;
    $cus = getCustomer($doc->leadID);
}
$updated = $scdb->query("UPDATE esign_details SET readDate = '".date('Y-m-d H:i:s')."' WHERE docID = '" . $id."' AND seclink = '" . $sec . "';");
$learner = $scdb->get_row("SELECT * FROM leads WHERE ID = '" . $doc->learnerID . "';");
$learnerCourse = $scdb->get_row("SELECT * FROM learner_courses WHERE learnerID = '" . $learner->ID . "' ORDER BY ID ASC;");
$allAims = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $learnerCourse->cohortID . "' ORDER BY ID ASC");
$allUnits = [];
$totalGLH = 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['submitFeedback'] == "submitFeedback") 
{
    $register = isset($_POST['session']) ? addslashes($_POST['session']) : "";
    $activity = isset($_POST['activity']) ? addslashes($_POST['activity']) : "";
    $feedback = isset($_POST['feedback']) ? addslashes($_POST['feedback']) : "";
    if($feedback != ''){

      $check = $scdb->get_row("SELECT * FROM timesheet_feedback WHERE registerID = '" . $register . "';");
      if (!$check)
      {
        $inserted = $scdb->insert("timesheet_feedback",
        [
            "registerID" => $register,
            "activity" => $activity,
            "note" => $feedback,
            "createdAt" => time()
        ]);
      }
      else
      {
        $updated = $scdb->query("UPDATE timesheet_feedback SET activity = '" . $activity . "', note = '" . $feedback . "', createdAt = '" . date('Y-m-d H:i:s') . "' WHERE registerID = '" . $register . "';");
      }
    }
    $check = $scdb->get_var("SELECT COUNT(ID) FROM learner_docs WHERE leadID = '" . $doc->learnerID . "' AND fileType = '85';");
    if ($check >= 1)
    {
      $updated = $scdb->query("UPDATE learner_docs SET docName = '" . $filePath . "', uploadDate = '" . date('Y-m-d H:i:s') . "' WHERE leadID = '" . $doc->learnerID . "' AND displayName = 'Learner Signed Timesheet' AND fileType = '85';");
    }
    else
    {
      $inserted = $scdb->insert('learner_docs',
      [
        'leadID' => $doc->learnerID,
        'docName' => $filePath,
        'displayName' => 'Learner Signed Timesheet',
        'fileType' => 85,
        'uploadDate' => time()
      ]);
    }
}

$remaining = false;
foreach ($allAims as $aim) 
{
    $sessions = $scdb->get_results("SELECT * FROM cohort_aim_register WHERE cohortAimID = '" . $aim->ID . "' AND learnerID = '" . $learner->ID . "';");
    foreach ($sessions as $session) 
    {
        $noteCheck = $scdb->get_row("SELECT * FROM timesheet_feedback WHERE registerID = '" . $session->ID . "';");
        if (!isset($noteCheck))
        {
            $remaining = true;
        }
    }
}

if (!$remaining)
{
    header("Location: sign-doc.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<?php 
    get_eoi_header_top();
    get_header_end(); 
?>
<body>
<style>
    #sig-canvas {
      border: 2px dotted #CCCCCC;
      border-radius: 15px;
      cursor: crosshair;
    }
</style>
<div id="eoi_nav" style="background-color: <?php echo topbar_colour(); ?>">
    <div class="eoi-container-large">
        <div id="eoi-nav-wrapper">
			<div id="nav-logo" class="text-center text-md-left">
				<a href="#eoi-hero">
					<img src="../assets/images/<?php echo img_prefix();?>-logo.png" style="max-width:140px;" alt="homepage">
				</a>
			</div>
            
            <div id="nav-nav">   
                &nbsp;
            </div>
        </div>
    </div>
</div>

<div class="row mt-5">
	<div class="col-12 col-md-6 offset-md-3">
		<div class="card mt-5">
			<div class="card-body">
				<div class="esign_section_title">
					<h4 class="card-title mb-0">Session Feedback</h4>
				</div>
				<div class="form-group mt-2">
					<p>Before signing your timesheet, please let us know what you learnt and provide feedback on your sessions. If you wish to edit any feedback, please do this before you submit feedback sessions requiring feedback.</p>
                    <form method="POST">
                        <div class="form-group row">
                            <div class="col-sm-6">
                                <label for="session" class="col-sm-12 control-label">Session Time*</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                    <select name="session" class="form-control" required>
                                        <option value="" selected>--- Please Select ---</option>
                                        <?php
                                            $allAims = $scdb->get_results("SELECT * FROM cohort_aims WHERE cohortID = '" . $learnerCourse->cohortID . "' ORDER BY ID ASC");
                                            $allUnits = [];
                                            $totalGLH = 0;

                                            foreach ($allAims as $aim) 
                                            {
                                                $sessions = $scdb->get_results("SELECT * FROM cohort_aim_register WHERE cohortAimID = '" . $aim->ID . "' AND learnerID = '" . $learner->ID . "' ORDER BY regDate ASC;");
                                                foreach ($sessions as $session) 
                                                {
                                                    $totalGLH += $session->sessionLength;
                                                    $regDate = $session->regDate;
                                                    $noteCheck = $scdb->get_row("SELECT * FROM timesheet_feedback WHERE registerID = '" . $session->ID . "';");
                                        ?>
                                                    <option value="<?php echo $session->ID; ?>" data-feedback="<?php echo isset($noteCheck) ? stripslashes($noteCheck->note) : ''; ?>" data-activity="<?php echo isset($noteCheck) ? stripslashes($noteCheck->activity) : ''; ?>">
                                                        <?php echo date("jS F Y", strtotime($session->regDate)) . (isset($noteCheck) ? ' - Edit Feedback' : ' - Feedback Required'); ?>
                                                    </option>
                                        <?php
                                                }
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-6">
                                <label for="session" class="col-sm-12 control-label">Please let us know what activity you did in this session.*</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                    <textarea name="activity" id="activity" class="form-control" rows="3" required></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-6">
                                <label for="session" class="col-sm-12 control-label">Please let us know what you learnt in this session and provide any feedback you have.*</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                    <textarea name="feedback" id="feedback" class="form-control" rows="3" required></textarea>
                                </div>
                            </div>
                        </div>
                        <button name="submitFeedback" value="submitFeedback" class="btn btn-md btn-info">Submit Feedback</button>
                    </form>
                </div>
			</div>
		</div>
	</div>
</div>
<script>

$(document).ready(function () {
    $('select[name="session"]').on('change', function () {
        // Get the selected option
        var selectedOption = $(this).find('option:selected');
        // Get feedback from the data attribute
        var activity = selectedOption.data('activity') || '';
        var feedback = selectedOption.data('feedback') || '';
        // Populate the textarea with the feedback (if any)
        $('#activity').val(activity);
        $('#feedback').val(feedback);
    });
});

(function() {
  window.requestAnimFrame = (function(callback) {
    return window.requestAnimationFrame ||
      window.webkitRequestAnimationFrame ||
      window.mozRequestAnimationFrame ||
      window.oRequestAnimationFrame ||
      window.msRequestAnimaitonFrame ||
      function(callback) {
        window.setTimeout(callback, 1000 / 60);
      };
  })();

  var canvas = document.getElementById("sig-canvas");
  var ctx = canvas.getContext("2d");
  ctx.strokeStyle = "#222222";
  ctx.lineWidth = 4;

  var drawing = false;
  var mousePos = {
    x: 0,
    y: 0
  };
  var lastPos = mousePos;

  canvas.addEventListener("mousedown", function(e) {
    drawing = true;
    lastPos = getMousePos(canvas, e);
  }, false);

  canvas.addEventListener("mouseup", function(e) {
    drawing = false;
  }, false);

  canvas.addEventListener("mousemove", function(e) {
    mousePos = getMousePos(canvas, e);
  }, false);

  // Add touch event support for mobile
  canvas.addEventListener("touchstart", function(e) {

  }, false);

  canvas.addEventListener("touchmove", function(e) {
    var touch = e.touches[0];
    var me = new MouseEvent("mousemove", {
      clientX: touch.clientX,
      clientY: touch.clientY
    });
    canvas.dispatchEvent(me);
  }, false);

  canvas.addEventListener("touchstart", function(e) {
    mousePos = getTouchPos(canvas, e);
    var touch = e.touches[0];
    var me = new MouseEvent("mousedown", {
      clientX: touch.clientX,
      clientY: touch.clientY
    });
    canvas.dispatchEvent(me);
  }, false);

  canvas.addEventListener("touchend", function(e) {
    var me = new MouseEvent("mouseup", {});
    canvas.dispatchEvent(me);
  }, false);

  function getMousePos(canvasDom, mouseEvent) {
    var rect = canvasDom.getBoundingClientRect();
    return {
      x: mouseEvent.clientX - rect.left,
      y: mouseEvent.clientY - rect.top
    }
  }

  function getTouchPos(canvasDom, touchEvent) {
    var rect = canvasDom.getBoundingClientRect();
    return {
      x: touchEvent.touches[0].clientX - rect.left,
      y: touchEvent.touches[0].clientY - rect.top
    }
  }

  function renderCanvas() {
    if (drawing) {
      ctx.moveTo(lastPos.x, lastPos.y);
      ctx.lineTo(mousePos.x, mousePos.y);
      ctx.stroke();
      lastPos = mousePos;
    }
  }

  // Prevent scrolling when touching the canvas
  document.body.addEventListener("touchstart", function(e) {
    if (e.target == canvas) {
      e.preventDefault();
    }
  }, false);
  document.body.addEventListener("touchend", function(e) {
    if (e.target == canvas) {
      e.preventDefault();
    }
  }, false);
  document.body.addEventListener("touchmove", function(e) {
    if (e.target == canvas) {
      e.preventDefault();
    }
  }, false);

  (function drawLoop() {
    requestAnimFrame(drawLoop);
    renderCanvas();
  })();

  function clearCanvas() {
    canvas.width = canvas.width;
  }

  // Set up the UI
  var sigText = document.getElementById("sig-dataUrl");
  var sigImage = document.getElementById("sig-image");
  var clearBtn = document.getElementById("sig-clearBtn");
  var submitBtn = document.getElementById("sig-submitBtn");
  clearBtn.addEventListener("click", function(e) {
    clearCanvas();
    sigText.innerHTML = "Data URL for your signature will go here!";
    sigImage.setAttribute("src", "");
  }, false);
  submitBtn.addEventListener("click", function(e) {
    var dataUrl = canvas.toDataURL();
    sigText.innerHTML = dataUrl;
    sigImage.setAttribute("src", dataUrl);
  }, false);

})();
</script>