<?php
include 'load.php'; 
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
session_start();

$existingSignature = $scdb->get_row("SELECT signature FROM admin_users WHERE userID = '" . $auid . "';")->signature;

if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    $signature = isset($_POST['signature']) ? addslashes($_POST['signature']) : "";
    if ($signature) 
    {
        $scdb->query("UPDATE admin_users SET signature = '" . $_POST['signature'] . "' WHERE userID = '" . $auid . "';");
    }
    header("Location: index.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<?php 
    get_header_top(); 
    get_topbar();
?>
<body>
<style>
    #sig-canvas 
    {
        border: 2px dotted #CCCCCC;
        border-radius: 15px;
        cursor: crosshair;
    }
</style>

<div class="row mt-5">
	<div class="col-12 col-md-6 offset-md-3">
		<div class="card mt-5">
			<div class="card-body">
				<form method="post">
                    <div class="esign_section_title">
                        <h4 class="card-title mb-0">Create your signature</h4>
                    </div>
                    <p class="mt-4">This signature will be automatically applied to any documents you choose to esign within the Magn8 system.</p>
                    <?php 
                        if (isset($existingSignature) && $existingSignature != "")
                        {
                    ?>
                            <p class="mt-4" style="color: red;">You have already uploaded your signature, submitting a new signature will override your previous signature.</p>
                    <?php
                        }
                    ?>
                    <div class="row">
                        <div class="col-md-12">
                            <canvas id="sig-canvas" style="touch-action: none;" width="360" height="160" value="<?php echo $existingSignature; ?>">
                                Get a better browser, bro.
                            </canvas>
                        </div>
                    </div>
					<textarea id="sig-dataUrl" name="signature" class="form-control hidden" rows="5">Data URL for your signature will go here!</textarea>
                    <div class="row">
                        <div class="col-md-12">
                            <button class="btn btn-primary" id="sig-submitBtn">Submit Signature</button>
                            <button type="button" class="btn btn-default" id="sig-clearBtn">Clear Signature</button>
                        </div>
                    </div>
				</form>
			</div>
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