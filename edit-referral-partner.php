<?php
include 'load.php';
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

$pid = isset($_GET['pid']) ? $_GET['pid'] : 0;
$contacts = $scdb->get_results("SELECT * FROM referral_contacts WHERE contactPartner = " . $pid . " ORDER BY contactName DESC");
$p = $scdb->get_row("SELECT * FROM referral_partners WHERE ID = '" . $pid . "'", ARRAY_A);
$partnerTypeName = $scdb->get_var("SELECT typeName FROM referral_types WHERE ID = " . $p['partnerType']);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_referral_partner'] == 'add_referral_partner') {
    $udpated = $scdb->query("UPDATE referral_partners SET partnerName = '" . $_POST['partnerName'] . "', address1 = '" . $_POST['address1'] . "', address2 = '" . $_POST['address2'] . "', address3 = '" . $_POST['address3'] . "', postcode = '" . $_POST['postcode'] . "', partnerTel = '" . $_POST['partnerTel'] . "', partnerEmail = '" . $_POST['partnerEmail'] . "' WHERE ID = '" . $pid . "'");
    header('Location: view-referral-partner.php?pid=' . $pid);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_referral_partner_contact'] == 'add_referral_partner_contact') {
    $newContact = $scdb->query("INSERT referral_contacts SET contactPartner = " . $pid . ", contactName = '" . $_POST['newContactName'] . "', contactRole = '" . $_POST['newContactRole'] . "', contactTel = '" . $_POST['newContactTel'] . "', contactEmail = '" . $_POST['newContactEmail'] . "'");
    $contacts = $scdb->get_results("SELECT * FROM referral_contacts WHERE contactPartner = " . $pid . " ORDER BY contactName DESC");
    header('Location: edit-referral-partner.php?pid=' . $pid);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['update_contact'] == 'update_contact') {
    $updatecon = $scdb->query("UPDATE referral_contacts SET contactName = '" . $_POST['contactName'] . "', contactRole = '" . $_POST['contactRole'] . "', contactTel = '" . $_POST['contactTel'] . "', contactEmail = '" . $_POST['contactEmail'] . "' WHERE ID = '" . $_POST['idgrab'] . "';");
    header('Location: edit-referral-partner.php?pid=' . $pid);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['del_referral_partner_contact']) {
    $newContact = $scdb->query("DELETE FROM referral_contacts WHERE ID = '" . $_POST['idgrab'] . "';");
    header('Location: edit-referral-partner.php?pid=' . $pid);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['edit_referral_partner']) {
    $partnerName = isset($_POST['partnerName']) ? addslashes($_POST['partnerName']) : "";

    $partnerType = isset($_POST['partnerType']) ? addslashes($_POST['partnerType']) : "";
    $otherType = $scdb->get_var("SELECT ID FROM referral_types WHERE typeName = 'Other';");
    if ($partnerType == $otherType) {
        $otherTypeName = isset($_POST['otherTypeName']) ? addslashes($_POST['otherTypeName']) : "";
        $otherTypes = $scdb->get_col("SELECT otherTypeName FROM referral_types WHERE typeName = '';");

        if (in_array($otherTypeName, $otherTypes)) {
            $partnerType = $scdb->get_var("SELECT ID FROM referral_types WHERE otherTypeName = '" . $otherTypeName . "';");
        } else {
            $inserted = $scdb->insert('referral_types', [
                'otherTypeName' => $otherTypeName
            ]);
            $partnerType = $scdb->get_var("SELECT ID FROM referral_types WHERE otherTypeName = '" . $otherTypeName . "';");
        }
    }

    $address1 = isset($_POST['address1']) ? addslashes($_POST['address1']) : "";
    $address2 = isset($_POST['address2']) ? addslashes($_POST['address2']) : "";
    $address3 = isset($_POST['address3']) ? addslashes($_POST['address3']) : "";
    $postcode = isset($_POST['postcode']) ? addslashes($_POST['postcode']) : "";
    $partnerTel = isset($_POST['partnerTel']) ? addslashes($_POST['partnerTel']) : "";
    $partnerEmail = isset($_POST['partnerEmail']) ? addslashes($_POST['partnerEmail']) : "";

    $sql = "UPDATE referral_partners SET 
            partnerName = '" . $partnerName . "', 
            partnerType = '" . $partnerType . "',
            address1 = '" . $address1 . "', 
            address2 = '" . $address2 . "', 
            address3 = '" . $address3 . "', 
            postcode = '" . $postcode . "', 
            partnerTel = '" . $partnerTel . "', 
            partnerEmail = '" . $partnerEmail . "'
            WHERE ID = " . $pid . ";";

    // Execute the query
    $updated = $scdb->query($sql);
    header('Location: view-referral-partner.php?pid=' . $pid);
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
    <script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
    <script src="https://cdn.getaddress.io/scripts/getaddress-autocomplete-1.1.3.min.js"></script>

    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Add Referral Partner</p>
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
                        <h2 class="text-themecolor w600"><?php echo $p['partnerName']; ?></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="referral-partners.php">All Referral Partners</a></li>
                                <li class="breadcrumb-item active">Edit Referral Partner</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Partner Information</h4>
                                <form class="form-horizontal p-t-20" method="post">
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="partnerName" class="col-sm-12 control-label">Partner
                                                Name*</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-id-badge"></i></span></div>
                                                <input type="text" name="partnerName" class="form-control" id="partnerName" value="<?php echo $p['partnerName']; ?>" placeholder="Partner Name">
                                            </div>
                                        </div>
                                        <!-- <div class="col-sm-6">
                                            <label for="partnerType" class="col-sm-12 control-label">Type of Organisation</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-id-badge"></i></span></div>
                                                <select class="form-control" name="partnerType" id="partnerType" required>
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $types = $scdb->get_results("SELECT * FROM referral_types WHERE active = 1 AND typeName != '' ORDER BY typeName ASC");
                                                    foreach ($types as $type) {
                                                    ?>
                                                        <option value="<?php echo $type->ID; ?>" <?php echo ($p['partnerType'] == $type->ID) ? 'selected' : ''; ?>><?php echo $type->typeName; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div> -->
                                    </div>

                                    <div id="otherOrganisationType" class="hidden">
                                        <div class="form-group row">
                                            <div class="col-sm-6">
                                                <label for="otherTypeName" class="col-sm-12 control-label">Other Organisation Type*</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-id-badge"></i></span></div>
                                                    <input type="text" name="otherTypeName" class="form-control" id="otherTypeName" placeholder="Organisation Type">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                &nbsp;
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        $("#partnerType").change(function() {
                                            $("#otherOrganisationType").addClass('hidden');
                                            if ($(this).val() == 7) {
                                                $("#otherOrganisationType").removeClass('hidden');
                                            }
                                        });
                                    </script>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="partnerTel" class="col-sm-12 control-label">Partner Tel</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                                <input type="text" name="partnerTel" class="form-control" id="partnerTel" value="<?php echo $p['partnerTel']; ?>" placeholder="Partner Tel">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="partnerEmail" class="col-sm-12 control-label">Partner
                                                Email</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                                <input type="email" name="partnerEmail" class="form-control" id="partnerEmail" value="<?php echo $p['partnerEmail']; ?>" placeholder="Partner Email">
                                            </div>
                                        </div>
                                    </div>

                                    <h4 class="card-title section_title mt-5">Partner Address</h4>

                                    <div class="form-group mt-4">
                                        <label for="tel" class="control-label"><strong>Address Search</strong></label>
                                        <p>Please type in the address or postcode in the field below to find the centre
                                            address details.</p>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                            <input type="text" class="form-control" id="findAddress" class="finder-field" onfocus="hideHintSeparateField();" onblur="showHintSeparateField()" autocomplete="off" placeholder="Search Address Here...">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 1</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                                <input type="text" class="form-control" name="address1" value="<?php echo $p['address1']; ?>" id="formatted_address_0" placeholder="Address Line 1">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 2</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                                <input type="text" class="form-control" name="address2" value="<?php echo $p['address2']; ?>" id="formatted_address_1" placeholder="Address Line 2">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 3</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                                <input type="text" class="form-control" name="address3" value="<?php echo $p['address3']; ?>" id="formatted_address_2" placeholder="Address Line 3">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Postcode *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                                <input type="text" class="form-control" name="postcode" value="<?php echo $p['postcode']; ?>" id="postcode" placeholder="Postcode">
                                            </div>
                                        </div>
                                    </div>
                            </div>
                        </div>
                        <div class="form-group row mt-4">
                            <div class="col-sm-9">
                                <button type="submit" name="edit_referral_partner" value="edit_referral_partner" class="btn btn-info btn-lg waves-effect waves-light">Edit Referral Partner</button> <a href="view-referral-partner.php?pid=<?php echo $pid; ?>"><button type="button" class="btn btn-danger btn-lg">Cancel</button></a>
                            </div>
                        </div>
                        </form>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Company Contacts</h4>
                                <form class="form-horizontal" method="post">
                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <?php
                                            foreach ($contacts as $contact) {
                                            ?>
                                                <div class="form-group row">
                                                    <div class="col-sm-6">
                                                        <label for="contactName" class="col-sm-12 control-label">Contact Name*</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-id-badge"></i></span></div>
                                                            <input type="text" name="contactName" class="form-control" id="contactName" value="<?php echo $contact->contactName; ?>" placeholder="Contact Name">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <label for="contactRole" class="col-sm-12 control-label">Contact Role</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pen"></i></span></div>
                                                            <input type="text" name="contactRole" class="form-control" id="contactRole" value="<?php echo $contact->contactRole; ?>" placeholder="Contact Role">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <div class="col-sm-6">
                                                        <label for="companyTel" class="col-sm-12 control-label">Contact Tel</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                                            <input type="text" name="contactTel" class="form-control" id="contactTel" value="<?php echo $contact->contactTel; ?>" placeholder="Contact Tel">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <label for="companyEmail" class="col-sm-12 control-label">Contact Email</label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                                            <input type="email" name="contactEmail" class="form-control" id="contactEmail" value="<?php echo $contact->contactEmail; ?>" placeholder="Contact Email">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group row mt-4">
                                                    <div class="col-sm-9">
                                                        <input type="hidden" value="<?php echo $contact->ID; ?>" name="idgrab" id="idgrab">
                                                        <button type="submit" name="update_contact" value="update_contact" class="btn btn-info btn-lg waves-effect waves-light">Update Contact</button>
                                                        <button type="submit" name="del_referral_partner_contact" value="del_referral_partner_contact" class="btn btn-danger btn-lg waves-effect waves-light" formnovalidate="formnovalidate">Delete Contact</button>
                                                    </div>
                                                </div>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </form>

                                <form class="form-horizontal" method="post">
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="newContactName" class="col-sm-12 control-label">Contact
                                                Name*</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-id-badge"></i></span></div>
                                                <input type="text" name="newContactName" class="form-control" id="newContactName" value="" placeholder="Contact Name">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="newContactRole" class="col-sm-12 control-label">Contact
                                                Role</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pen"></i></span></div>
                                                <input type="text" name="newContactRole" class="form-control" id="newContactRole" value="" placeholder="Contact Role">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="newCompanyTel" class="col-sm-12 control-label">Contact
                                                Tel</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                                <input type="text" name="newContactTel" class="form-control" id="newContactTel" value="" placeholder="Contact Tel">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="newCompanyEmail" class="col-sm-12 control-label">Contact
                                                Email</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                                <input type="email" name="newContactEmail" class="form-control" id="newContactEmail" value="" placeholder="Contact Email">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <div class="input-group">
                                                <button type="submit" name="add_referral_partner_contact" value="add_referral_partner_contact" class="btn btn-info btn-lg waves-effect waves-light">Add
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
                                <p>When adding a new referral partner, follow the next 2 steps.</p>
                                <p><strong>STEP 1: </strong> Add the referral partner name and contact details.</p>
                                <p><strong>STEP 2: </strong> Add your referral partner contact details.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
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