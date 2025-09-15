<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 

get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
    <body class="horizontal-nav skin-megna fixed-layout">
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">System Settings</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php 
			get_topbar();get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php
                    $crumbs = array("Home=index.php", "Support=support.php", "Create Ticket");
                    echo get_breadcrumbs("Create Ticket", $crumbs); 
                ?> 
				
				<!--- PAGE CONTENT --->
                <form action="submit_ticket.php" method="post" class="form-container" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-12 col-md-8">
                            <div class="card">
                                <div class="card-body">
                                    <?php 
                                        if ($_GET['submitted'] == "true") 
                                        {
                                    ?>
                                            <h3>Ticket Created:</h3>
                                            <h5>An email has been sent to your inbox with a link to view your ticket.</h5>
                                    <?php 
                                        }
                                        else
                                        {
                                    ?>
                                    <h3>Create A Support Ticket</h3>

                                    <div class="form-group row mt-1">
                                        <div class="col-6">
                                            <label for="supportCategory" class="control-label mb-0">Request Type:</label>
                                            <div class="input-group">
                                                <select class="form-control" id="category" name="supportCategory" required>
                                                    <option value="" selected>--- Please Select ---</option>
                                                    <option value="1">General Enquiry</option>
                                                    <option value="2">Feature Request</option>
                                                    <option value="3">Report an issue</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row mt-1">
                                        <div class="col-6">
                                            <label for="supportCategory" class="control-label mb-0">Priority:</label>
                                            <div class="input-group">
                                                <select class="form-control" id="priority" name="supportPriority" required>
                                                    <option value="" selected>--- Please Select ---</option>
                                                    <option value="1">Low</option>
                                                    <option value="2">Medium</option>
                                                    <option value="3">High</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <label for="supportCategory" class="control-label mb-0">Impact:</label>
                                            <div class="input-group">
                                                <select class="form-control" id="impact" name="supportImpact" required>
                                                    <option value="" selected>--- Please Select ---</option>
                                                    <option value="1">Minimal</option>
                                                    <option value="2">Occasional</option>
                                                    <option value="3">Disruptive</option>
                                                    <option value="4">Blocker</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-12">
                                            <label for="supportTitle" class="control-label">Ticket Title:</label>
                                            <div class="input-group">
                                                <input type="text" name="supportTitle" class="form-control" placeholder="Ticket Title..." required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-12">
                                            <label for="supportMessage" class="control-label">How can we help:</label>
                                            <div class="input-group">
                                                <textarea name="supportMessage" class="form-control supportMessage" placeholder="Please explain what you need help with..." rows="5" oninput='this.style.height = "";this.style.height = this.scrollHeight + 3 + "px"' required></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="issueBox" class="form-group row hidden">
                                        <div class="col-12">
                                            <label for="steps" class="control-label">Steps to recreate the issue:</label>
                                            <div class="input-group">
                                                <textarea name="steps" class="form-control supportMessage" id="issueBoxBox" placeholder="Give as much detail as you can about what you did leading up to the issue..." rows="5" oninput='this.style.height = "";this.style.height = this.scrollHeight + 3 + "px"'></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <script>
                                        $("#category").change(function ()
                                        {
                                            var current = $("#category").val();
                                            if (current == 3)
                                            {
                                                $("#issueBox").removeClass("hidden");
                                                $("#issueBoxBox").prop("required", true);
                                            }
                                            else
                                            {
                                                $("#issueBox").addClass("hidden");
                                                $("#issueBoxBox").prop("required", false);
                                            }
                                        });
                                    </script>

                                    <div class="supportBtns">
                                        <button type="submit" class="btn btn-md btn-info">Submit Ticket</button>
                                    </div>
                                    <?php 
                                        }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="card bg-dark">
                                <div class="card-body">
                                    <h3>Information</h3>
                                    <p>To ensure we help out as soon as possible, please provide us with as much information as you can. Some examples of useful information that help us out are listed below, please include any that are applicable to your issue.</p>
                                    <ul>
                                        <li>The account you are using.</li>
                                        <li>The specific items you are working on (i.e. Learner name or Cohort Number).</li>
                                        <li>The action you are trying to do (i.e. Data being inputted or button being clicked)</li>
                                        <li>The expected result.</li>
                                        <li>How long you have experienced this issue.</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card bg-dark">
                                <div class="card-body">
                                    <div class="row justify-content-between ml-0 mr-0">
                                        <h3>Attachments:</h3>
                                        <div>
                                            <button type="button" class="btn btn-md btn-info btn-hub" id="showAttachMenu">Add New</button>
                                        </div>
                                    </div>
                                    <div class="hidden" id="attachMenu">
                                        <div class="form-group row mb-0 mt-2">
                                            <div class="col-6">
                                                <label for="fileType" class="ticketSelect">File Type:</label>
                                                <div class="input-group">
                                                    <select name="fileType" class="form-control ticketInput">
                                                        <option value="">--- Please Select ---</option>
                                                        <option value="Image">Image</option>
                                                        <option value="PDF">PDF</option>
                                                        <option value="CSV">CSV</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-0 mt-2">
                                            <div class="col-12">
                                                <label for="fileType" class="ticketSelect">Upload File:</label>
                                                <div class="input-group">
                                                    <input type="file" name="fileToUpload1" class="dropify">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row col-12">
                                            <button type="button" id="hideAttachMenu" class="btn btn-md btn-danger ml-2 mt-2">Cancel</button>
                                        </div>
                                    </div>
                                    <script>
                                        $("#showAttachMenu").click(function()
                                        {
                                            $("#attachMenu").removeClass("hidden");
                                            $("#showAttachMenu").addClass("hidden");
                                        });
                                        $("#hideAttachMenu").click(function()
                                        {
                                            $("#attachMenu").addClass("hidden");
                                            $("#showAttachMenu").removeClass("hidden");
                                        });
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <footer class="footer">
            <?php include("inc/footer-text.php");?>
        </footer>
        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <!--Wave Effects -->
    <script src="dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="dist/js/custom.min.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script>
        $(function () 
        {
            $('.dropify').dropify();
        });
	</script>
</body>

</html>