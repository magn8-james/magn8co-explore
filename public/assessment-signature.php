<?php
include 'load.php';
include 'load-assessment.php';

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-declaration.php';");
$step = $page->step;
$ssa_values = [];

$companyName = company_name();

$signature = $scdb->get_row("SELECT * FROM onboarding_signature WHERE leadID = $_SESSION[onboardingID]", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if ($signature) {

        $scdb->query("UPDATE onboarding_signature SET learnerSignature = '".$_POST['signature']."' WHERE leadID = $_SESSION[onboardingID]");
    } else {
        $scdb->insert('onboarding_signature', [
            'leadID' => $_SESSION['onboardingID'],
            'learnerSignature' => $_POST['signature'],
        ]);
    }

   // header("Location: get-learner.php?id=" . $_SESSION['onboardingID']);
}
?>
<style>
    #sig-canvas {
      border: 2px dotted #CCCCCC;
      border-radius: 15px;
      cursor: crosshair;
    }
</style>
<div id="main-wrapper">
<?php
    get_header_top();
    get_header_end('assessment'); 
?>

<?php
	$crumbs = array("Home=index.php", "View Learners=latest-learners.php", "View Learner=view-learner.php", "Onboarding");
	$buttons = array("Back To Learner=fa-user=view-learner.php");
	echo get_breadcrumbs("Onboarding Form", $crumbs, $buttons); 
?> 
	<div class="row mt-2" id="assessment">
		<div class="assessment-nav">
            <?php include 'templates/partial/process.php'; ?>
		</div>
		<div class="col-12 col-md-6">
			<form class="form-horizontal" method="post">
				<div class="card">
					<div class="card-body">
							<!-- Content -->
                        <div class="container">
                            <div class="row">
                                <div class="col-md-12">
                                    <h1>E-Signature</h1>
                                    <p>Sign in the canvas below and save your signature as an image!</p>
									<img src="<?php echo $signature['learnerSignature'];?>">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <canvas id="sig-canvas" width="620" height="160">
                                        Get a better browser, bro.
                                    </canvas>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <button class="btn btn-primary" id="sig-submitBtn">Submit Signature</button>
                                    <button type="button" class="btn btn-default" id="sig-clearBtn">Clear Signature</button>
                                </div>
                            </div>
                            <br/>
                            <div class="row">
                                <div class="col-md-12">
                                    <textarea id="sig-dataUrl" name="signature" class="form-control hidden" rows="5">Data URL for your signature will go here!</textarea>
                                </div>
                            </div>
                            <br/>
                            <div class="row hidden">
                                <div class="col-md-12">
                                    <img id="sig-image" src="" alt="Your signature will go here!"/>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="btn btn-md btn-auto bg-blue text-white block mt-4">Confirm</button>
            </form>
        </div>
        <div class="assessment-detail">
			<h3>Information</h3>
			<p>Fill in all fields possible. Pressing submit will move you onto the next section.</p>
			<p>All fields marked with a * are mandatory</p>
		</div>
    </div>
</div>

<script>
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

<?php get_footer(); ?>
