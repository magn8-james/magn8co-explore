<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);

include 'load.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_referral_partner'] == 'add_referral_partner') {
    $partnerName = isset($_POST['partnerName']) ? addslashes($_POST['partnerName']) : "";
    $partnerType = isset($_POST['partnerType']) ? addslashes($_POST['partnerType']) : "";
    $otherType = $scdb->get_var("SELECT ID FROM referral_types WHERE typeName = 'Other';");

    if ($partnerType == $otherType) {
        $otherTypeName = isset($_POST['otherTypeName']) ? addslashes($_POST['otherTypeName']) : "";
        $otherTypes = $scdb->get_col("SELECT otherTypeName FROM referral_types WHERE typeName = '';");

        if (in_array($otherTypeName, $otherTypes)) {
            $partnerType = $scdb->get_var("SELECT ID FROM referral_types WHERE otherTypeName = '" . $otherTypeName . "';");
        } else {
            $scdb->insert('referral_types', ['otherTypeName' => $otherTypeName]);
            $partnerType = $scdb->get_var("SELECT ID FROM referral_types WHERE otherTypeName = '" . $otherTypeName . "';");
        }
    }

    $address1 = isset($_POST['address1']) ? addslashes($_POST['address1']) : "";
    $address2 = isset($_POST['address2']) ? addslashes($_POST['address2']) : "";
    $address3 = isset($_POST['address3']) ? addslashes($_POST['address3']) : "";
    $postcode = isset($_POST['postcode']) ? addslashes($_POST['postcode']) : "";
    $partnerTel = isset($_POST['partnerTel']) ? addslashes($_POST['partnerTel']) : "";
    $partnerEmail = isset($_POST['partnerEmail']) ? addslashes($_POST['partnerEmail']) : "";

    $scdb->insert('referral_partners', [
        'partnerName' => $partnerName,
        'partnerType' => $partnerType,
        'address1' => $address1,
        'address2' => $address2,
        'address3' => $address3,
        'postcode' => $postcode,
        'partnerTel' => $partnerTel,
        'partnerEmail' => $partnerEmail
    ]);

    // Retrieve the ID of the newly inserted referral partner
    $pid = $scdb->get_var("SELECT ID FROM referral_partners WHERE partnerName = '$partnerName' AND partnerType = '$partnerType' AND address1 = '$address1' AND address2 = '$address2' AND address3 = '$address3' AND postcode = '$postcode' AND partnerTel = '$partnerTel' AND partnerEmail = '$partnerEmail' ORDER BY dateAdded DESC LIMIT 1");

    if (!empty($_POST['newContactName'])) {
        foreach ($_POST['newContactName'] as $index => $newContactName) {
            $newContactRole = $_POST['newContactRole'][$index];
            $newContactTel = $_POST['newContactTel'][$index];
            $newContactEmail = $_POST['newContactEmail'][$index];

            $scdb->query("INSERT INTO referral_contacts (contactPartner, contactName, contactRole, contactTel, contactEmail) VALUES ($pid, '$newContactName', '$newContactRole', '$newContactTel', '$newContactEmail')");
        }
    }

    header('Location: referral-partners.php');
    exit();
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
                        <h2 class="text-themecolor w600"><?php echo $tc['partnerName']; ?></h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="referral-partners.php">All Referral Partners</a></li>
                                <li class="breadcrumb-item active">Add a Referral Partner</li>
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
                                            <label for="partnerName" class="col-sm-12 control-label">Partner Name*</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-id-badge"></i></span></div>
                                                <input type="text" name="partnerName" class="form-control" id="partnerName" placeholder="Partner Name">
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
                                                        <option value="<?php echo $type->ID; ?>"><?php echo $type->typeName; ?></option>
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
                                            <label for="prisonTel" class="col-sm-12 control-label">Partner Tel</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                                <input type="tel" name="partnerTel" class="form-control" id="partnerTel" placeholder="Partner Tel" pattern="^[0-9+\s\-]{7,15}$">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="partnerEmail" class="col-sm-12 control-label">Partner Email</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                                <input type="email" name="partnerEmail" class="form-control" id="partnerEmail" placeholder="Partner Email">
                                            </div>
                                        </div>
                                    </div>

                                    <h4 class="card-title section_title mt-5">Partner Address</h4>

                                    <div class="form-group mt-4">
                                        <label for="tel" class="control-label"><strong>Address Search</strong></label>
                                        <p>Please type in the address or postcode in the field below to find the centre address details.</p>
                                        <div class="input-group">
                                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                            <input type="text" class="form-control" id="findAddress" class="finder-field" autocomplete="off" placeholder="Search Address Here...">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 1</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                                <input type="text" class="form-control" name="address1" value="<?php echo $user['address1']; ?>" id="formatted_address_0" placeholder="Address Line 1">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 2</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                                <input type="text" class="form-control" name="address2" value="<?php echo $user['address2']; ?>" id="formatted_address_1" placeholder="Address Line 2">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Address Line 3</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                                <input type="text" class="form-control" name="address3" value="<?php echo $user['address3']; ?>" id="formatted_address_2" placeholder="Address Line 3">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="tel" class="control-label">Postcode *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                                <input type="text" class="form-control" name="postcode" value="<?php echo $user['postcode']; ?>" id="postcode" placeholder="Postcode">
                                            </div>
                                        </div>
                                    </div>

                                    <h4 class="card-title section_title">Company Contacts</h4>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="newContactName" class="col-sm-12 control-label">Contact Name*</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-id-badge"></i></span></div>
                                                <input type="text" name="newContactName[]" class="form-control" id="newContactName" value="" placeholder="Contact Name">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="newContactRole" class="col-sm-12 control-label">Contact Role</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pen"></i></span></div>
                                                <input type="text" name="newContactRole[]" class="form-control" id="newContactRole" value="" placeholder="Contact Role">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="newCompanyTel" class="col-sm-12 control-label">Contact Tel</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                                <input type="tel" name="newContactTel[]" class="form-control" id="newContactTel" value="" placeholder="Contact Tel" pattern="^[0-9+\s\-]{7,15}$">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="newCompanyEmail" class="col-sm-12 control-label">Contact Email</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                                <input type="email" name="newContactEmail[]" class="form-control" id="newContactEmail" value="" placeholder="Contact Email">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <div class="input-group">
                                                <button type="submit" name="add_referral_partner" value="add_referral_partner" class="btn btn-info btn-lg waves-effect waves-light">Add Referral Partner</button>
                                                <a href="referral-partners.php"><button type="button" class="btn btn-secondary btn-lg">Cancel</button></a>
                                            </div>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>

    <!-- All Jquery -->
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <script src="dist/js/waves.js"></script>
    <script src="dist/js/sidebarmenu.js"></script>
    <script src="dist/js/custom.min.js"></script>
    <script src="dist/js/pca.js"></script>
    <script>
        document.addEventListener("getaddress-autocomplete-address-selected", function(e) {
            $("#findAddress").val("");
        })
        getAddress.autocomplete(
            'findAddress',
            'dtoken_hEDzcyiWMr10upUnneq6u8TdVbjhcjXFa6eqNECF0mWMiIVFSCaxbY1eyhADhPZyvAn5L8YMvvU9H24HKAa8DYra2ZWtLwk9sL_kAdBlERCcAcOwLh9HdJC7lXMr-kmwuNDmScS5mnoKJwAUGooTCfT63avurJC5E21_fnX80wrbEARER566QUZRj2BB1lwYWYSsd2neHs0vMetEJarCYg', {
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