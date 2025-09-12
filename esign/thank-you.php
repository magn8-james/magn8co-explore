<?php
include 'validate.php';
include 'send-email.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

session_start();

$doc = $scdb->get_results("SELECT * FROM learner_docs WHERE ID = $id", ARRAY_A)[0];



$cus = getCustomer($doc['leadID']);
sendSuccessfulSigniningEmail($doc['leadID']);

$signature = $scdb->get_row("SELECT * FROM onboarding_signature WHERE leadID = '" . $doc['leadID'] . "'", ARRAY_A);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

  if ($signature) {

    $scdb->query("UPDATE onboarding_signature SET learnerSignature = '" . $_POST['signature'] . "' WHERE leadID = '" . $doc['leadID'] . "'");
  } else {
    $scdb->insert('onboarding_signature', [
      'leadID' => $doc['leadID'],
      'learnerSignature' => $_POST['signature'],
    ]);
  }
  $updated = $scdb->query("UPDATE esign_details SET signedDate = '" . date('Y-m-d H:i:s') . "' WHERE docID = '" . $id . "' AND seclink = '" . $sec . "'");
  header("Location: esignTVCA.php");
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
            <img src="../assets/images/<?php echo img_prefix(); ?>-logo.png" style="max-width:140px;" alt="homepage">
          </a>
        </div>

        <div id="nav-nav">
          &nbsp;
        </div>
      </div>
    </div>
  </div>
  <section id="eoi-hero">
    <h1 class="text-center">Application Signed</h1>
  </section>
  <div class="row mt-5">
    <div class="col-12 col-md-6 offset-md-3">
      <div class="card mt-5">
        <div class="card-body">
          <div class="esign_section_title">
            <h4 class="card-title mb-0">Thank You</h4>
          </div>
          <p>Your application has been successfully signed.</p>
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
  <?php get_footer(); ?>