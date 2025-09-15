<?php
include 'load.php'; 
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$tid = isset($_GET['id']) ? $_GET['id'] : 0;

if ($tid > 0)
{
    $template = $scdb->get_row("SELECT * FROM sms_templates WHERE ID = '" . $tid . "';");
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['editTemplate'] == 'editTemplate') 
{
    $name = isset($_POST['name']) ? addslashes($_POST['name']) : '';
    $content = isset($_POST['content']) ? addslashes($_POST['content']) : '';
    if ($tid > 0)
    {
        $updated = $scdb->query("UPDATE sms_templates SET name = '" . $name . "', content = '" . $content . "' WHERE ID = '" . $tid . "';");
    }
    else
    {
        $inserted = $scdb->insert("sms_templates", 
        [
            "name" => $name,
            "content" => $content,
            "createdBy" => $auid,
            "createdAt" => time()
        ]);
    }
	header('Location: sms-overview.php');
}
get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
	<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
    
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
<body class="horizontal-nav skin-megna fixed-layout">
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Create Email</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php 
		    get_topbar();
            get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
					<!--- BREADCUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600">Edit Email</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item"><a href="message-centre.php">View Emails</a></li>
                                <li class="breadcrumb-item active">Edit Email</li>
                            </ol>
                        </div>
                    </div>
                </div> 
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-8">
                        <form method="post">
                            <div class="card mb-0">
                                <div class="card-body">
                                    <div class="form-group row">
                                        <div class="col-6">
                                            <h4 class="card-title"><b>Message Name</b></h4>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-star"></i></span></div>
                                                <input type="text" class="form-control" name="name" value="<?php echo $template->name; ?>" placeholder="Template Name...">
                                            </div>
                                        </div>
                                    </div>
                                    <h4 class="card-title mt-4"><b>Message Content</b></h4>
                                    <textarea name="content" class="form-control" rows="3" placeholder="Content..."><?php echo $template->content; ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-0 mt-2">
                                <div class="col-12">
                                    <button type="submit" name="editTemplate" value="editTemplate" class="btn btn-success waves-effect waves-light mr-2"><?php echo $tid > 0 ? "Edit" : "Create"; ?> Template</button> 
                                    <a href="sms-overview.php"><button type="button" class="btn btn-info">Cancel</button></a>
                                </div>
                            </div>
                        </form>
                    </div>
					<div class="col-4">
						<div class="card bg-dark">
							<div class="card-body">
								<h3>Template Placeholders</h3>
                                <p>You can use the following placeholders in the sms content:</p>
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>Placeholder</strong></div>
                                    <div class="col-sm-8 text-right"><strong>Replaced By</strong></div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%firstName%</strong></div>
                                    <div class="col-sm-8 text-right">Learner first name.</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%lastName%</strong></div>
                                    <div class="col-sm-8 text-right">Learner last name</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%agentName%</strong></div>
                                    <div class="col-sm-8 text-right">Sender full name.</div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-1">
                                    <div class="col-sm-4"><strong>%agentEmail%</strong></div>
                                    <div class="col-sm-8 text-right">Sender email.</div>
                                </div>
							</div>
						</div>
					</div>
                </div>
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
    <!--<script src="assets/node_modules/popper/popper.min.js"></script>-->
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <!--Wave Effects -->
    <script src="dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="dist/js/custom.min.js"></script>
	<script src="assets/node_modules/tinymce/tinymce.min.js"></script>
    
	<script src="assets/node_modules/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
	<script>
        $(function () {
            // For select 2
            $(".select2").select2();
            $(".ajax").select2({
                ajax: {
                    url: "https://api.github.com/search/repositories",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term, // search term
                            page: params.page
                        };
                    },
                    processResults: function (data, params) {
                        // parse the results into the format expected by Select2
                        // since we are using custom formatting functions we do not need to
                        // alter the remote JSON data, except to indicate that infinite
                        // scrolling can be used
                        params.page = params.page || 1;
                        return {
                            results: data.items,
                            pagination: {
                                more: (params.page * 30) < data.total_count
                            }
                        };
                    },
                    cache: true
                },
                escapeMarkup: function (markup) {
                    return markup;
                }, // let our custom formatter work
                minimumInputLength: 1,
                //templateResult: formatRepo, // omitted for brevity, see the source of this page
                //templateSelection: formatRepoSelection // omitted for brevity, see the source of this page
            });
        });

    </script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
</body>

</html>