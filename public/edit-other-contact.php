<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php'; 

$ocid = isset($_GET['ocid']) ? $_GET['ocid'] : 0;

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['edit-contact'] == 'edit-contact') 
{
    $editResult = $scdb->query("UPDATE other_contacts SET
        companyName = '" . $_POST['companyName'] . "',
        website = '" . $_POST['website'] . "',
        companyTel = '" . $_POST['companyTel'] . "',
        companyEmail = '" . $_POST['companyEmail'] . "',
        location = '" . $_POST['location'] . "',
        address1 = '" . $_POST['address1'] . "',
        address2 = '" . $_POST['address2'] . "',
        address3 = '" . $_POST['address3'] . "',
        postcode = '" . $_POST['postcode'] . "',
        intID = '" . $_POST['intID'] . "',
        active = '1'
        WHERE ID = '" . $ocid . "'
    ");

    // var_dump($updateQuery);
    // var_dump($editResult);
	// header('Location: other-contacts.php');
}
    $contacts = $scdb->get_results("SELECT * FROM employer_contacts WHERE contactEmployer = " . $ocid . " ORDER BY contactName DESC");

if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_employer_contact'] == 'add_employer_contact') {
    $newContact = $scdb->query("INSERT employer_contacts SET contactEmployer = " . $ocid . ", contactName = '".$_POST['newContactName']."', contactRole = '".$_POST['newContactRole']."', contactTel = '".$_POST['newContactTel']."', contactEmail = '".$_POST['newContactEmail']."'");
    $contacts = $scdb->get_results("SELECT * FROM employer_contacts WHERE contactEmployer = " . $ocid . " ORDER BY contactName DESC");
    // header('Location: edit-employer.php?eid='.$ocid);
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['update_contact'] == 'update_contact') {
    $updatecon = $scdb->query("UPDATE employer_contacts SET contactName = '".$_POST['contactName']."', contactRole = '".$_POST['contactRole']."', contactTel = '".$_POST['contactTel']."', contactEmail = '".$_POST['contactEmail']."' WHERE ID = '" . $_POST['idgrab'] . "';");
    // header('Location: view-employer.php?eid='.$ocid);
}
if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['del_employer_contact']) 
{
    $newContact = $scdb->query("DELETE FROM employer_contacts WHERE ID = '".$_POST['idgrab']."';");
    // header('Location: edit-employer.php?eid='.$ocid);
}

$oc= $scdb->get_row("SELECT * FROM other_contacts WHERE ID = '".$ocid."';");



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
            <p class="loader__label">Add Other Contact</p>
        </div>
    </div>

    <div id="main-wrapper">
        <?php 
		get_topbar();get_leftbar();
		?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
                    <!--- BREADCUMBS --->
                    <div class="col-md-5 align-self-center">
                        <h2 class="text-themecolor w600"><?php echo $oc->companyName;?></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="other-contacts.php">Other Contacts</a></li>
                                <li class="breadcrumb-item active">Add Other Contact</li>
                            </ol>
                        </div>
                    </div>
                </div>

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
                                                    id="companyName" placeholder="Company Name" value="<?php echo $oc->companyName;?>">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="website" class="col-sm-12 control-label">Company Website</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-globe"></i></span></div>
                                                <input type="text" name="website" class="form-control" id="website"
                                                    placeholder="www.company.com" value= "<?php echo $oc->website;?>">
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
                                                    id="companyTel" placeholder="Company Tel" value="<?php echo $oc->companyTel;?>">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="companyEmail" class="col-sm-12 control-label">Company
                                                Email</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-envelope"></i></span></div>
                                                <input type="email" name="companyEmail" class="form-control"
                                                    id="companyEmail" placeholder="Company Email" value="<?php echo $oc->companyEmail;?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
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
                                                    <option value="<?php echo $location->ID; ?>" <?php echo ($location->ID == $oc->location) ? 'selected' : ''; ?>>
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
                                                    value= <?php echo $oc->address1;?> id="formatted_address_0"
                                                    placeholder="Address Line 1">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 2</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="address2"
                                                    value="<?php echo $oc->address2;?>" id="formatted_address_1"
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
                                                    value="<?php echo $oc->address3;?>" id="formatted_address_2"
                                                    placeholder="Address Line 3">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Postcode *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="icon-map"></i></span></div>
                                                <input type="text" class="form-control" name="postcode"
                                                    value="<?php echo $oc->postcode;?>" id="postcode"
                                                    placeholder="Postcode">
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
                                                    <option value="<?php echo $user->userID;?>" <?php echo ($user->userID == $oc->intID) ? 'selected' : ''; ?>>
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
                                <button type="submit" name="edit-contact" value="edit-contact"
                                    class="btn btn-info btn-lg waves-effect waves-light">Edit Contact</button> <a
                                    href="other-contacts.php"><button type="button"
                                        class="btn btn-danger btn-lg">Cancel</button></a>
                            </div>
                        </div>
                        </form>

                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title mt-2">Company Contacts</h4>
                                <form class="form-horizontal p-t-4" method="post">
                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <?php
                                                foreach ($contacts as $contact) 
                                                {
                                            ?>
                                            <div class="form-group row">
                                                <div class="col-sm-6">
                                                    <label for="contactName" class="col-sm-12 control-label">Contact
                                                        Name*</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span
                                                                class="input-group-text"><i
                                                                    class="fas fa-id-badge"></i></span></div>
                                                        <input type="text" name="contactName" class="form-control"
                                                            id="contactName" value="<?php echo $contact->contactName;?>"
                                                            placeholder="Contact Name">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <label for="contactRole" class="col-sm-12 control-label">Contact
                                                        Role</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span
                                                                class="input-group-text"><i
                                                                    class="fas fa-pen"></i></span></div>
                                                        <input type="text" name="contactRole" class="form-control"
                                                            id="contactRole" value="<?php echo $contact->contactRole;?>"
                                                            placeholder="Contact Role">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="col-sm-6">
                                                    <label for="companyTel" class="col-sm-12 control-label">Contact
                                                        Tel</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span
                                                                class="input-group-text"><i
                                                                    class="fas fa-phone"></i></span></div>
                                                        <input type="text" name="contactTel" class="form-control"
                                                            id="contactTel" value="<?php echo $contact->contactTel;?>"
                                                            placeholder="Contact Tel">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <label for="companyEmail" class="col-sm-12 control-label">Contact
                                                        Email</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span
                                                                class="input-group-text"><i
                                                                    class="fas fa-envelope"></i></span></div>
                                                        <input type="email" name="contactEmail" class="form-control"
                                                            id="contactEmail"
                                                            value="<?php echo $contact->contactEmail;?>"
                                                            placeholder="Contact Email">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row mt-4">
                                                <div class="col-sm-9">
                                                    <input type="hidden" value="<?php echo $contact->ID; ?>"
                                                        name="idgrab" id="idgrab">
                                                    <button type="submit" name="update_contact" value="update_contact"
                                                        class="btn btn-info btn-lg waves-effect waves-light">Update
                                                        Contact</button> <button type="submit"
                                                        name="del_employer_contact" value="del_employer_contact"
                                                        class="btn btn-danger btn-lg waves-effect waves-light"
                                                        formnovalidate="formnovalidate">Delete Contact</button>
                                                </div>
                                            </div>
                                            <?php
                                                }
                                            ?>
                                        </div>
                                    </div>
                                </form>

                                <form class="form-horizontal p-t-20" method="post">
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="newContactName" class="col-sm-12 control-label">Contact
                                                Name*</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-id-badge"></i></span></div>
                                                <input type="text" name="newContactName" class="form-control"
                                                    id="newContactName" value="" placeholder="Contact Name">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="newContactRole" class="col-sm-12 control-label">Contact
                                                Role</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-pen"></i></span></div>
                                                <input type="text" name="newContactRole" class="form-control"
                                                    id="newContactRole" value="" placeholder="Contact Role">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="newCompanyTel" class="col-sm-12 control-label">Contact
                                                Tel</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-phone"></i></span></div>
                                                <input type="text" name="newContactTel" class="form-control"
                                                    id="newContactTel" value="" placeholder="Contact Tel">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="newCompanyEmail" class="col-sm-12 control-label">Contact
                                                Email</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i
                                                            class="fas fa-envelope"></i></span></div>
                                                <input type="email" name="newContactEmail" class="form-control"
                                                    id="newContactEmail" value="" placeholder="Contact Email">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <div class="input-group">
                                                <button type="submit" name="add_employer_contact"
                                                    value="add_employer_contact"
                                                    class="btn btn-info btn-lg waves-effect waves-light">Add
                                                    Contact</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h4 class="card-title section_title">Information</h4>
                                <p>When adding a new "Other Contact", follow the next 2 steps.</p>
                                <p><strong>STEP 1: </strong> Add the company name and contact details.</p>
                                <p><strong>STEP 2: </strong> Add the internal owner (the staff member responsible for
                                    this company relationship).</p>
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