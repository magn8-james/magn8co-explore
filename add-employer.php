<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_employer'] == 'add_employer') 
{
    $insertArgs =
    [
        'parentID' => $_GET['sub'],
        'companyName' => $_POST['companyName'],
        'sector' => $_POST['sector'], 
        'location' => $_POST['location'], 
        'address1' => $_POST['address1'], 
        'address2' => $_POST['address2'], 
        'address3' => $_POST['address3'], 
        'postcode' => $_POST['postcode'], 
        'companyTel' => $_POST['companyTel'], 
        'companyEmail' => $_POST['companyEmail'], 
        'website' => $_POST['website'], 
        'coverage' => $_POST['coverage'], 
        'intID' => $_POST['intID']
    ];
    
    $inserted = simpleInsert("employers", $insertArgs);
    
    if (isset($_GET['sub']))
    {
	    header('Location: view-employer.php?eid=' . $_GET['sub']);
    }
    else
    {
	    header('Location: view-employer.php?eid=' . $inserted->ID);
    }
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
            <p class="loader__label">Add Employer</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Add Employer");
                    close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Company Information</h4>

                                <form class="form-horizontal p-t-20" method="post">
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="companyName" class="col-sm-12 control-label">Company
                                                Name*</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-id-badge"></i></span></div>
                                                <input type="text" name="companyName" class="form-control"
                                                    id="companyName" placeholder="Company Name">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="website" class="col-sm-12 control-label">Company Website</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-globe"></i></span></div>
                                                <input type="text" name="website" class="form-control" id="website"
                                                    placeholder="www.company.com">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="companyTel" class="col-sm-12 control-label">Company Tel</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-phone"></i></span></div>
                                                <input type="text" name="companyTel" class="form-control"
                                                    id="companyTel" placeholder="Company Tel">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="companyEmail" class="col-sm-12 control-label">Company
                                                Email</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-envelope"></i></span></div>
                                                <input type="email" name="companyEmail" class="form-control"
                                                    id="companyEmail" placeholder="Company Email">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="companyTel" class="col-sm-12 control-label">Sector</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-phone"></i></span></div>
                                                <select name="sector" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <?php
                                                        $sectors = $scdb->get_results("SELECT * FROM sectors WHERE active = 1;");
                                                        foreach($sectors AS $sector)
                                                        {
                                                    ?>
                                                    <option value="<?php echo $sector->ID; ?>">
                                                        <?php echo $sector->name; ?></option>
                                                    <?php
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="companyEmail" class="col-sm-12 control-label">Location</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-envelope"></i></span></div>
                                                <select name="location" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <?php
                                                        $locations = $scdb->get_results("SELECT * FROM locations WHERE active = 1;");
                                                        foreach($locations AS $location)
                                                        {
                                                    ?>
                                                    <option value="<?php echo $location->ID; ?>">
                                                        <?php echo $location->location; ?></option>
                                                    <?php
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <h4 class="card-title section_title mt-5">Company Address</h4>

                                    <div class="form-group mt-4">
                                        <label for="tel" class="control-label"><strong>Address Search</strong></label>
                                        <p>Please type in the address or postcode in the field below to find the company
                                            address details.</p>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i
                                                        class="icon-map"></i></span></div>
                                            <input type="text" class="form-control" id="findAddress"
                                                class="finder-field" onfocus="hideHintSeparateField();"
                                                onblur="showHintSeparateField()" autocomplete="off"
                                                placeholder="Search Address Here...">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 1</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="address1"
                                                    value="<?php echo $user['address1'];?>" id="formatted_address_0"
                                                    placeholder="Address Line 1">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 2</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="address2"
                                                    value="<?php echo $user['address2'];?>" id="formatted_address_1"
                                                    placeholder="Address Line 2">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 3</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="address3"
                                                    value="<?php echo $user['address3'];?>" id="formatted_address_2"
                                                    placeholder="Address Line 3">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Postcode *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="postcode"
                                                    value="<?php echo $user['postcode'];?>" id="postcode"
                                                    placeholder="Postcode">
                                            </div>
                                        </div>
                                    </div>

                                    <h4 class="card-title section_title mt-5">Company Contacts</h4>

                                    <p>Create the employer to add a contact.</p>

                                    <h4 class="card-title section_title mt-5">Coverage Area</h4>

                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <label for="userlevel" class="col-sm-12 control-label">Please select the
                                                Coverage area: </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-building"></i></span></div>
                                                <select class="form-control" name="coverage" required>
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php
                                                        $coverages = $scdb->get_results("SELECT * FROM coverages");
                                                        
                                                        foreach ($coverages as $coverage) {
                                                            echo '<option value="' . $coverage->ID . '">' . htmlspecialchars($coverage->name) . '</option>';
                                                        }
                                                    ?>
                                                </select>

                                            </div>
                                        </div>
                                    </div>

                                    <h4 class="card-title section_title mt-5">Internal Owner</h4>
                                    <p>The member of staff who is the owner for this employer relationship.</p>
                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <label for="userlevel" class="col-sm-12 control-label">Please select the
                                                owner: </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-building"></i></span></div>
                                                <select class="form-control" name="intID">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $users = $scdb->get_results("SELECT * FROM admin_users ORDER BY firstName ASC");
                                                    foreach ($users as $user){?>
                                                    <option value="<?php echo $user->userID;?>">
                                                        <?php echo $user->firstName." ".$user->lastName;?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                        </div>
                        <div class="form-group row mt-4">
                            <div class="col-sm-9">
                                <button type="submit" name="add_employer" value="add_employer"
                                    class="btn btn-info btn-lg waves-effect waves-light">Add Employer</button>
                                    <a href="<?= isset($_GET['sub']) ? "view-employer.php?eid=" . $_GET['sub'] : "employers.php"; ?>"><button type="button" class="btn btn-danger btn-lg">Cancel</button></a>
                            </div>
                        </div>
                        </form>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h4 class="card-title section_title">Information</h4>
                                <p>When adding a new employer, follow the next 3 steps.</p>
                                <p><strong>STEP 1: </strong> Add the company name and contact details.</p>
                                <p><strong>STEP 2: </strong> Add your company contact details.</p>
                                <p><strong>STEP 3: </strong> Choose which funding area they cover.</p>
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
    document.addEventListener("getaddress-autocomplete-address-selected", function(e) {
        $("#findAddress").val("");
    })
    getAddress.autocomplete(
        'findAddress',
        'dtoken_hEDzcyiWMr10upUnneq6u8TdVbjhcjXFa6eqNECF0mWMiIVFSCaxbY1eyhADhPZyvAn5L8YMvvU9H24HKAa8DYra2ZWtLwk9sL_kAdBlERCcAcOwLh9HdJC7lXMr-kmwuNDmScS5mnoKJwAUGooTCfT63avurJC5E21_fnX80wrbEARER566QUZRj2BB1lwYWYSsd2neHs0vMetEJarCYg',
        /*options*/
        {
            output_fields: {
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