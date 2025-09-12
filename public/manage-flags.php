<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['update_flags'] == 'update_flags')
{
    $flagTypes = $scdb->get_results("SELECT * FROM flag_types ORDER BY ID ASC;");
    foreach($flagTypes as $key => $flagType)
    {
        $newTemplate = isset($_POST['email_' . $key]) ? addslashes($_POST['email_' . $key]) : 0;
        $updated = $scdb->query("UPDATE flag_types SET emailTemplate = '" . $newTemplate . "' WHERE ID = '" . $flagType->ID . "';");
    }
	header('Location: message-centre.php');
}

get_header_top();?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <body class="horizontal-nav skin-megna fixed-layout">
	<link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
	<script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
<script src="https://cdn.getaddress.io/scripts/getaddress-autocomplete-1.1.3.min.js"></script>
		
<!-- END OF PAGE HEAD FILES -->
<?php get_header_end();?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Manage Flags</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php 
            get_topbar();
            get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <?php 
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Manage Flags");
                    close_breadcrumbs();
                ?>
				
				<!--- PAGE CONTENT --->
				<div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
								<h4 class="card-title section_title">Custom Flags</h4>
                                <form class="form-horizontal" method="post">
                                    <div class="row">
                                        <div class="col-3">
                                            <strong>Flag</strong>
                                        </div>
                                        <div class="col-4">
                                            <strong>Description</strong>
                                        </div>
                                        <div class="col-2">
                                            <strong>Priority</strong>
                                        </div>
                                        <div class="col-3">
                                            <strong>Email Template</strong>
                                        </div>
                                    </div>
									<?php
                                        $templates = $scdb->get_results("SELECT * FROM emails;");
                                        $flagTypes = $scdb->get_results("SELECT * FROM flag_types ORDER BY ID ASC;");
                                        foreach ($flagTypes as $key => $flagType)
                                        {
                                            switch ($flagType->severity)
                                            {
                                                case 1:
                                                    $priority = "Low";
                                                    $colour = "#339933";
                                                    break;
                                                case 2:
                                                    $priority = "Medium";
                                                    $colour = "#FF5000";
                                                    break;
                                                case 3:
                                                    $priority = "High";
                                                    $colour = "#993333";
                                                    break;
                                            }
                                    ?>
                                            <hr class="my-2">
                                            <div class="row">
                                                <div class="col-3 d-flex flex-column justify-content-center">
                                                    <strong><?php echo $flagType->name; ?></strong>
                                                </div>
                                                <div class="col-4 d-flex flex-column justify-content-center">
                                                    <?php echo $flagType->description; ?>
                                                </div>
                                                <div class="col-2 d-flex flex-column justify-content-center" style="color: <?php echo $colour; ?>">
                                                    <?php echo $priority; ?>
                                                </div>
                                                <div class="col-3">
                                                    <select name="email_<?php echo $key; ?>" class="form-control">
                                                        <option value="0">None</option>
                                                        <?php 
                                                            foreach ($templates as $template)
                                                            {
                                                        ?>
                                                                <option value="<?php echo $template->ID; ?>" <?php echo $template->ID == $flagType->emailTemplate ? "selected" : null; ?>><?php echo $template->subject; ?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                    <?php
                                        }
                                    ?>
								</div>
							</div>
							<div class="form-group row mt-4">
                                <div class="col-sm-9">
                                    <button type="submit" name="update_flags" value="update_flags" class="btn btn-info btn-lg waves-effect waves-light">Update Flags</button> <a href="message-centre.php"><button type="button" class="btn btn-secondary btn-lg">Cancel</button></a>
                                </div>
                            </div>
                        </form>
                    </div>
					<div class="col-12 col-md-4">
						<div class="card bg-dark">
							<div class="card-body">
								<h4 class="card-title section_title">Information</h4>
								<p>All flags in this list are automatically applied based on their conditions. In the case you require extra flags, please request them through the support system.</p>
                                <p>When adding an email template to a flag, whenever that flag is applied to a learner, they will be sent the assigned email. Flags with no email template will not alert the learner.</p>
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
	<script src="dist/js/pca.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <script>
        document.addEventListener("getaddress-autocomplete-address-selected", function(e)
        {
            $("#findAddress").val("");
        })
        getAddress.autocomplete(
            'findAddress',
            'dtoken_hEDzcyiWMr10upUnneq6u8TdVbjhcjXFa6eqNECF0mWMiIVFSCaxbY1eyhADhPZyvAn5L8YMvvU9H24HKAa8DYra2ZWtLwk9sL_kAdBlERCcAcOwLh9HdJC7lXMr-kmwuNDmScS5mnoKJwAUGooTCfT63avurJC5E21_fnX80wrbEARER566QUZRj2BB1lwYWYSsd2neHs0vMetEJarCYg',
            /*options*/{
                output_fields:
                {
                    line_1: 'formatted_address_0',
                    line_2: 'formatted_address_1',
                    town_or_city: 'formatted_address_2',
                    postcode: 'postcode'
                },
                minimum_characters: 4
            }
        );
        $("#getAddress-autocomplete-container").width("80%")
    </script>
</body>

</html>