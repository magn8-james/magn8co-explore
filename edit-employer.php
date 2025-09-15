<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

function getRoleName($roleID) {
    global $scdb;
    return $scdb->get_var("SELECT roleName FROM employer_roles WHERE ID = " . intval($roleID));
}


$eid = isset($_GET['eid']) ? $_GET['eid'] : 0;

if ($aul == 22)
{
    $userEmployer = $scdb->get_var("SELECT employerID FROM admin_users WHERE userID = '" . $auid . "';");
    if ($userEmployer != $eid)
    {
        header("Location: edit-employer.php?eid=" . $userEmployer);
        exit;
    }
}

$employer = $scdb->get_row("SELECT * FROM employers WHERE ID = '" . $eid . "';");
$contacts = $scdb->get_results("SELECT * FROM employer_contacts WHERE contactEmployer = " . $eid . " ORDER BY contactName DESC");

$pageTitle = $eid == 0 ? "Add Employer" : "Edit " . $employer->companyName;

$financeRoleIDs = [1, 2, 4, 5]; 

$employerStaffID = $scdb->get_var("SELECT employerStaff from admin_users WHERE userID = " . $auid);

$contactRoleID = $scdb->get_var("SELECT contactRole FROM employer_contacts WHERE ID = '" . $employerStaffID . "'");

$showFinance = in_array($contactRoleID, $financeRoleIDs);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['edit_employer'] == 'edit_employer') 
{
    $insertArgs =
    [
        'companyName' => $_POST['companyName'],
        'employeeCount' => $_POST['employeeCount'],
        'companiesHouse' => $_POST['companiesHouse'],
        'address1' => $_POST['address1'],
        'address2' => $_POST['address2'],
        'address3' => $_POST['address3'],
        'postcode' => $_POST['postcode'],
        'companyTel' => $_POST['companyTel'],
        'companyEmail' => $_POST['companyEmail'],
        'website' => $_POST['website'],
        'coverage' => $_POST['coverageArea'],
        'intID' => $_POST['intID'],
        'sector' => $_POST['sector']
    ];

    if ($aul == 1 || $account->mainEmployer == 1 || ($aul == 22 && $showFinance)) {
        $insertArgs['accountName'] = $_POST['accountName'];
        $insertArgs['accountNumber'] = $_POST['accountNumber'];
        $insertArgs['sortCode'] = $_POST['sortCode'];
    }


    if ($eid == 0) 
    {
        $insertArgs["createdAt"] = time();
        $inserted = simpleInsert("employers", $insertArgs);
        $eid = $inserted->ID;
    } 
    else 
    {
        $conditions =
        [
            'ID' => $eid
        ];

        $updated = simpleUpdate("employers", $insertArgs, $conditions);
    }

    $contactIDs = isset($_POST['contactID']) ? $_POST['contactID'] : [];
    $contactNames = isset($_POST['contactName']) ? $_POST['contactName'] : [];
    $contactRoles = isset($_POST['contactRole']) ? $_POST['contactRole'] : [];
    $contactEmails = isset($_POST['contactEmail']) ? $_POST['contactEmail'] : [];
    $contactTels = isset($_POST['contactTel']) ? $_POST['contactTel'] : [];

    foreach ($contacts as $contact) 
    {
        if (!in_array($contact->ID, $contactIDs)) 
        {
            $deleted = $scdb->query("DELETE FROM employer_contacts WHERE ID = '" . $contact->ID . "';");
        }
    }

    foreach ($contactIDs as $key => $contactID) 
    {
        if ($contactID != "New") 
        {
            $oldEmail = $scdb->get_var("SELECT contactEmail FROM employer_contacts WHERE ID = '" . $contactID . "';");
            $newEmail = $contactEmails[$key];

            // Normalize to lowercase for checking duplicates
            $newEmailLower = addslashes(strtolower($newEmail));

            // Check if the new email exists for this employer (excluding this contact)
            $duplicateEmail = $scdb->get_var("
                SELECT COUNT(*) 
                FROM employer_contacts 
                WHERE contactEmployer = '" . $eid . "' 
                AND LOWER(contactEmail) = '" . $newEmailLower . "' 
                AND ID != '" . $contactID . "'
            ");

            if ($duplicateEmail > 0) {
                echo "<script>
                        alert('The email \"" . $newEmail . "\" is already used by another contact for this employer. Please use a different email address.');
                        window.history.back();
                    </script>";
                exit;
            }

            // If the email changed, update admin_users too
            if ($oldEmail !== $newEmail) {
                $scdb->query("
                UPDATE admin_users 
                SET emailAddress = '" . $newEmail . "', username = '" . $newEmail . "' 
                WHERE employerStaff = '" . $contactID . "';");
            }

            // Update employer_contacts with new values
            $updated = $scdb->query("
            UPDATE employer_contacts 
            SET contactName = '" . $contactNames[$key] . "',
                contactRole = '" . $contactRoles[$key] . "',
                contactTel = '" . $contactTels[$key] . "',
                contactEmail = '" . ($newEmail) . "' 
            WHERE ID = '" . $contactID . "';");

        }
        
        else 
        {
            // Get and sanitize the new email
            $newEmail = addslashes(trim(strtolower($contactEmails[$key])));

            // Check for case-insensitive duplicates for this employer
            $duplicateEmail = $scdb->get_var("
                SELECT COUNT(*) 
                FROM employer_contacts 
                WHERE contactEmployer = '" . $eid . "' 
                AND LOWER(contactEmail) = '" . $newEmail . "'
            ");

            if ($duplicateEmail > 0) {
                echo "<script>
                        alert('A contact with the email \"" . $contactEmails[$key] . "\" already exists for this employer. Please use a different email address.');
                        window.history.back();
                    </script>";
                exit;
            }

            // Insert new contact
            $inserted = $scdb->insert("employer_contacts",
            [
                "contactEmployer" => $eid,
                "contactName" => $contactNames[$key],
                "contactRole" => $contactRoles[$key],
                "contactTel" => $contactTels[$key],
                "contactEmail" => $contactEmails[$key]
            ]);
        }
    }

    header('Location: view-employer.php?eid=' . $eid);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_employer_contact'] == 'add_employer_contact') 
{
    $newContact = $scdb->query("INSERT employer_contacts SET contactEmployer = " . $eid . ", contactName = '" . $_POST['newContactName'] . "', contactRole = '" . $_POST['newContactRole'] . "', contactTel = '" . $_POST['newContactTel'] . "', contactEmail = '" . $_POST['newContactEmail'] . "'");
    $contacts = $scdb->get_results("SELECT * FROM employer_contacts WHERE contactEmployer = " . $eid . " ORDER BY contactName DESC");
    header('Location: edit-employer.php?eid=' . $eid);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['update_contact'] == 'update_contact') 
{
    $updatecon = $scdb->query("UPDATE employer_contacts SET contactName = '" . $_POST['contactName'] . "', contactRole = '" . $_POST['contactRole'] . "', contactTel = '" . $_POST['contactTel'] . "', contactEmail = '" . $_POST['contactEmail'] . "' WHERE ID = '" . $_POST['idgrab'] . "';");
    header('Location: view-employer.php?eid=' . $eid);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['del_employer_contact']) 
{
    $newContact = $scdb->query("DELETE FROM employer_contacts WHERE ID = '" . $_POST['idgrab'] . "';");
    header('Location: edit-employer.php?eid=' . $eid);
}

$empRoles = $scdb->get_results("SELECT * FROM employer_roles WHERE active = 1 ORDER BY ID ASC;");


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
            <p class="loader__label">Edit Employer</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, $pageTitle);
                    close_breadcrumbs();
                ?>

                <form class="row" method="POST">
                    <div class="col-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Company Information</h4>
                                <hr class="mt-2 mb-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Company Name:</strong></div>
                                    <div class="col-8">
                                        <input type="text" name="companyName" class="form-control" value="<?= $employer->companyName; ?>" placeholder="Company Name...">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Companies House Number:</strong></div>
                                    <div class="col-8">
                                        <input type="text" name="companiesHouse" class="form-control" value="<?= $employer->companiesHouse; ?>" placeholder="Number...">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Company Website:</strong></div>
                                    <div class="col-8">
                                        <input type="text" name="website" class="form-control" value="<?= $employer->website; ?>" placeholder="www.company.com">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Company Telephone:</strong></div>
                                    <div class="col-8">
                                        <input type="text" name="companyTel" class="form-control" value="<?= $employer->companyTel; ?>" placeholder="Company Telephone...">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Company Email:</strong></div>
                                    <div class="col-8">
                                        <input type="text" name="companyEmail" class="form-control" value="<?= $employer->companyEmail; ?>" placeholder="Company Email...">
                                    </div>
                                </div>
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Employees:</strong></div>
                                    <div class="col-8">
                                        <input type="number" name="employeeCount" class="form-control" value="<?= $employer->employeeCount; ?>" min="0" placeholder="Number of employees...">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Address Line 1:</strong></div>
                                    <div class="col-8">
                                        <input type="text" name="address1" id="formatted_address_0" class="form-control" value="<?= $employer->address1; ?>" placeholder="Street...">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Address Line 2:</strong></div>
                                    <div class="col-8">
                                        <input type="text" name="address2" id="formatted_address_1" class="form-control" value="<?= $employer->address2; ?>" placeholder="Town...">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Address Line 3:</strong></div>
                                    <div class="col-8">
                                        <input type="text" name="address3" id="formatted_address_2" class="form-control" value="<?= $employer->address3; ?>" placeholder="County...">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Postcode:</strong></div>
                                    <div class="col-8">
                                        <input type="text" name="postcode" id="postcode" class="form-control" value="<?= $employer->postcode; ?>" placeholder="Postcode...">
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Owner:</strong></div>
                                    <div class="col-8">
                                        <select class="form-control" name="intID">
                                            <option value="" selected>--- Please Select ---</option>
                                            <?php
                                            $users = $scdb->get_results("SELECT * FROM admin_users WHERE userLevel != 22 ORDER BY firstName ASC");
                                            foreach ($users as $user) {
                                            ?>
                                                <option value="<?= $user->userID; ?>" <?= $user->userID == $employer->intID ? "selected" : null; ?>><?= $user->firstName . " " . $user->lastName; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Location:</strong></div>
                                    <div class="col-8">
                                        <select class="form-control" name="coverageArea">
                                            <?php
                                                $coverageAreas = $scdb->get_results("SELECT * FROM coverages WHERE active = 1 ORDER BY name ASC;");

                                                foreach ($coverageAreas as $area) 
                                                {
                                            ?>
                                                    <option value="<?= $area->ID; ?>" <?= $area->ID == $employer->coverage ? "selected" : ""; ?>><?= $area->name; ?></option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Sector:</strong></div>
                                    <div class="col-8">
                                        <select class="form-control" name="sector" required>
                                            <option value="" selected>--- Please Select ---</option>
                                            <?php
                                                $sectors = $scdb->get_results("SELECT * FROM sectors ORDER BY name ASC;");

                                                foreach ($sectors as $sector) 
                                                {
                                            ?>
                                                    <option value="<?= $sector->ID; ?>" <?= $employer->sector == $sector->ID ? "selected" : null; ?>><?= $sector->name; ?></option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <?php
                                    if ($aul == 1 || $account->mainEmployer == 1 || ($aul == 22 && $showFinance))
                                    {
                                ?>
                                        <hr class="mt-0 mb-2">
                                        <div style="background-color: #EEEEEE; border-left: 2px solid #CCCCCC; padding: 0px 10px; border-radius: 0px 5px 5px 0px;">
                                            <h4 class="pt-2"><strong>Finance Information</strong></h4>
                                            <div class="row pb-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Account Holder's Name:</strong></div>
                                                <div class="col-8">
                                                    <input type="text" name="accountName" id="accountName" class="form-control" value="<?= $employer->accountName; ?>" placeholder="Account Name...">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-4 d-flex align-items-center"><strong>Account Number:</strong></div>
                                                <div class="col-8">
                                                    <input type="text" name="accountNumber" id="accountNumber" class="form-control" value="<?= $employer->accountNumber; ?>" placeholder="Account Number...">
                                                </div>
                                            </div>
                                            <div class="row py-2">
                                                <div class="col-4 d-flex align-items-center"><strong>Sort Code:</strong></div>
                                                <div class="col-8">
                                                    <input type="text" name="sortCode" id="sortCode" class="form-control" value="<?= $employer->sortCode; ?>" placeholder="Sort Code...">
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="mt-2 mb-0">
                                <?php
                                    }
                                    else
                                    {
                                ?>
                                        <hr class="my-0">
                                <?php
                                    }
                                ?>
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Update Employer:</strong></div>
                                    <div class="col-8">
                                        <button type="submit" name="edit_employer" value="edit_employer" class="btn btn-success btn-block">Update Employer</button>
                                    </div>
                                </div>
                                <hr class="my-0">
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Staff</h4>
                                <hr class="mt-2 mb-0">
                                <div id="contacts">
                                    <?php
                                    foreach ($contacts as $contact) {
                                    ?>
                                        <div class="py-1">
                                            <div class="row pt-1">
                                                <div class="col-4 d-flex align-items-center"><strong>Staff Name:</strong></div>
                                                <div class="col-8">
                                                    <input type="text" name="contactName[]" class="form-control" value="<?= $contact->contactName; ?>" placeholder="Staff Name...">
                                                    <input type="hidden" name="contactID[]" value="<?= $contact->ID; ?>">
                                                </div>
                                            </div>
                                                <div class="row pt-1">
                                                    <div class="col-4 d-flex align-items-center"><strong>Role:</strong></div>
                                                    <div class="col-8">
                                                        <?php if ($contactRoleID != 3): ?>
                                                            <select name="contactRole[]" class="form-control">
                                                                <option value="">--- Please Select ---</option>
                                                                <?php foreach ($empRoles as $empRole) { ?>
                                                                    <option value="<?= $empRole->ID; ?>" <?= $empRole->ID == $contact->contactRole ? "selected" : ""; ?>>
                                                                        <?= $empRole->roleName; ?>
                                                                    </option>
                                                                <?php } ?>
                                                            </select>
                                                        <?php else: ?>
                                                            <input type="text" class="form-control" value="<?= getRoleName($contact->contactRole); ?>" readonly>
                                                            <input type="hidden" name="contactRole[]" value="<?= $contact->contactRole; ?>">
                                                        <?php endif; ?>

                                                    </div>
                                                </div>
                                            <div class="row pt-1">
                                                <div class="col-4 d-flex align-items-center"><strong>Email:</strong></div>
                                                <div class="col-8">
                                                    <input type="text" name="contactEmail[]" class="form-control" value="<?= $contact->contactEmail; ?>" placeholder="Staff Email...">
                                                </div>
                                            </div>
                                            <div class="row pt-1">
                                                <div class="col-4 d-flex align-items-center"><strong>Tel:</strong></div>
                                                <div class="col-8">
                                                    <input type="text" name="contactTel[]" class="form-control" value="<?= $contact->contactTel; ?>" placeholder="Staff Tel...">
                                                </div>
                                            </div>
                                            <div class="row pt-1">
                                                <div class="col-4 d-flex align-items-center"><strong>Remove:</strong></div>
                                                <div class="col-8">
                                                    <button type="button" class="btn btn-danger btn-block removeContact">Remove Staff</button>
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                    <?php
                                    }
                                    ?>
                                </div>
                                <?php if ($contactRoleID != 3): ?>
                                <div class="row py-1">
                                    <div class="col-4 d-flex align-items-center"><strong>Add Staff:</strong></div>
                                    <div class="col-8"><button type="button" class="btn btn-block btn-success addContact">Add Staff</button></div>
                                </div>
                                <?php endif; ?>
                                <hr class="my-0">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <script>
            $(document).on("click", ".removeContact", function() {
                $(this).parent().parent().parent().next().remove();
                $(this).parent().parent().parent().remove();
            });
        <?php if ($contactRoleID != 3): ?>
            $(".addContact").on("click", function() {
                $("#contacts").append(`
                    <div class="py-1">
                        <div class="row pt-1">
                            <div class="col-4 d-flex align-items-center"><strong>Staff Name:</strong></div>
                            <div class="col-8">
                                <input type="text" name="contactName[]" class="form-control" placeholder="Staff Name...">
                                <input type="hidden" name="contactID[]" value="New">
                            </div>
                        </div>
                        <div class="row pt-1">
                            <div class="col-4 d-flex align-items-center"><strong>Role:</strong></div>
                            <div class="col-8">
                                <select name="contactRole[]" class="form-control">
                                    <option value="">--- Please Select ---</option>
                                    <?php
                                        $empRoles = $scdb->get_results("SELECT * FROM employer_roles WHERE active = 1 ORDER BY ID ASC;");
                                        foreach ($empRoles as $empRole) 
                                        {
                                    ?>
                                        <option value="<?= $empRole->ID; ?>" <?= $empRole->ID == $contact->contactRole ? "selected" : null; ?>><?= $empRole->roleName; ?></option>
                                    <?php
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="row pt-1">
                            <div class="col-4 d-flex align-items-center"><strong>Email:</strong></div>
                            <div class="col-8">
                                <input type="text" name="contactEmail[]" class="form-control" placeholder="Staff Email...">
                            </div>
                        </div>
                        <div class="row pt-1">
                            <div class="col-4 d-flex align-items-center"><strong>Tel:</strong></div>
                            <div class="col-8">
                                <input type="text" name="contactTel[]" class="form-control" placeholder="Staff Tel...">
                            </div>
                        </div>
                        <div class="row pt-1">
                            <div class="col-4 d-flex align-items-center"><strong>Remove:</strong></div>
                            <div class="col-8">
                                <button type="button" class="btn btn-danger btn-block removeContact">Remove Staff</button>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                `);
            });
            <?php endif; ?>
        </script>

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
    <!-- Select2 CSS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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