<?php
include 'load.php';
$cus = getCustomer();
if (!$cus) {
    $_SESSION['onboardingID'] = "New";
    header('Location: assessment-contact-details.php?addlearner=1');
}


$conditions =
    [
        'ID' => $_SESSION['onboardingID']
    ];

$learner = simpleRow('leads', $conditions);

$page = $scdb->get_row("SELECT title, step FROM onboardingPages WHERE url = 'assessment-recruiter-declaration.php';");
$step = $page->step;
$pageTitle = $_SESSION['onboardingID'] == "New" ? "Onboarding Form" : "Edit " . $learner->firstName . " " . $learner->lastName;
$next = $scdb->get_results("SELECT url FROM onboardingPages WHERE step > " . $step . " AND active = 1 ORDER BY step ASC;")[0]->url;
$conditions =
    [
        'ID' => $_SESSION['onboardingID']
    ];




$learner = simpleRow('leads', $conditions);

$rdConditions =
    [
        'leadID' => $_SESSION['onboardingID']
    ];

$recruiterDeclarationData = simpleRow('onboarding_recruiter_declaration', $rdConditions);

//var_dump($recruiterDeclarationData);


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $data = [
        'leadID' => $_POST['leadID'],
        'identificationID' => $_POST['identificationID'],
        'nationalityID' => $_POST['nationalityID'],
        'last4Ref' => $_POST['last4Ref'],
        'otherProofOfEmployment' => $_POST['otherProofOfEmployment'],
        'proofOfAddressID' => $_POST['proofOfAddressID'],
        'otherProofOfAddress' => $_POST['otherProofOfAddress'],
        'otherProofOfBenefits' => $_POST['otherProofOfBenefits'],
        'dateOnAddressDocument' => strtotime($_POST['dateOnAddressDocument']),
        'proofOfEmploymentID' => $_POST['proofOfEmploymentID'],
        'dateOnEmploymentDocument' => strtotime($_POST['dateOnEmploymentDocument']),
        'proofOfBenefitsID' => $_POST['proofOfBenefitsID'],
        'dateOnBenefitsDocument' => strtotime($_POST['dateOnBenefitsDocument'])
    ];

    if (!$recruiterDeclarationData) {
        $result = simpleInsert('onboarding_recruiter_declaration', $data);
    } else {
        unset($data['leadID']);
        $conditions = [
            'leadID' => $_POST['leadID']
        ];
        $result = simpleUpdate('onboarding_recruiter_declaration', $data, $conditions);
    }

    $_SESSION['onboardingID'] = $_POST['leadID'];
    $_SESSION['cid'] = $_POST['leadID'];

    header("Location: " . $next);
}


get_header_top();
?>

<link rel="stylesheet" href="dist/css/assessment-modern.css">

<?php
get_header_end('assessment');


?>



<?php

echo '<div class="page-header-container mt-2">
    <h2 class="text-themecolor w600"><b>' . $pageTitle . '</b></h2>
    <a href="get-learner.php?id=' . $learner->ID . '">
        <button type="button" class="btn btn-info back-to-learner-btn">
            <i class="fas fa-user mr-2"></i> Back To Learner
        </button>
    </a>
</div>';
?>



<div class="row mt-2" id="assessment">
    <div class="assessment-nav">
        <?php include 'templates/partial/process.php'; ?>
    </div>
    <div class="col-12 col-md-6">
        <form class="form-horizontal" method="post">

            <input type="hidden" name="leadID" value="<?php echo $_SESSION['onboardingID'] ?>">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title"><?php echo $page->title ?></h2>
                    <hr class="mb-2">
                    <div class="form-group row mt-2">
                        <div class="col-sm-12">
                            <label for="identificationID">Identification Evidence Supplied: </label>
                            <select class="form-control" name="identificationID" id="identificationID">
                                <option value="">-- Please Select --</option>
                                <?php
                                $identificationDocuments = $scdb->get_results("SELECT * FROM identification_proof_documents WHERE active = 1");
                                foreach ($identificationDocuments as $identificationDocument) { ?>
                                    <option value="<?php echo $identificationDocument->ID ?>" <?php echo isset($recruiterDeclarationData->identificationID) && $recruiterDeclarationData->identificationID == $identificationDocument->ID ? 'selected' : ''; ?>><?php echo $identificationDocument->type ?></option>
                                <?php }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label for="nationalityID">Country Identification Issued By: </label>
                            <select class="form-control" name="nationalityID" id="nationalityID">
                                <option value="">-- Please Select --</option>
                                <?php
                                $countries = $scdb->get_results("SELECT * FROM countries");
                                foreach ($countries as $country) { ?>
                                    <option value="<?php echo $country->ID ?>" <?php echo isset($recruiterDeclarationData->nationalityID) && $recruiterDeclarationData->nationalityID == $country->ID ? 'selected' : ''; ?>>
                                        <?php echo $country->country; ?>
                                    </option>
                                <?php }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label for="last4Ref">Last 4 digits of identification evidence supplied: </label>
                            <input type="text" class="form-control" name="last4Ref" id="last4Ref" maxlength="4"
                                placeholder="XXXX"
                                value="<?php echo isset($recruiterDeclarationData->last4Ref) ? $recruiterDeclarationData->last4Ref : ''; ?>">

                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label for="proofOfAddressID">Proof of address in the combined authority area supplied:
                            </label>
                            <select class="form-control" name="proofOfAddressID" id="proofOfAddressID">
                                <option value="">-- Please Select --</option>
                                <?php
                                $addressDocuments = $scdb->get_results("SELECT * FROM address_proof_documents WHERE active = 1");
                                foreach ($addressDocuments as $addressDocument) { ?>
                                    <option value="<?php echo $addressDocument->ID ?>" <?php echo isset($recruiterDeclarationData->proofOfAddressID) && $recruiterDeclarationData->proofOfAddressID == $addressDocument->ID ? 'selected' : ''; ?>><?php echo $addressDocument->type ?></option>
                                <?php }
                                ?>
                            </select>
                        </div>
                    </div>


                    <div class="form-group row hidden" id="poaOther">
                        <div class="col-sm-12">
                            <label for="otherProofOfAddress">Proof of address type ‘other’: </label>
                            <input type="text" class="form-control" name="otherProofOfAddress" id="otherProofOfAddress"
                                placeholder="Other Proof Of Address"
                                value="<?php echo isset($recruiterDeclarationData->otherProofOfAddress) ? $recruiterDeclarationData->otherProofOfAddress : ''; ?>">
                        </div>
                    </div>

                    <?php
                    // For Date on proof of address
                    $dateOnAddress = isset($recruiterDeclarationData->dateOnAddressDocument) && $recruiterDeclarationData->dateOnAddressDocument != 0 ? date('Y-m-d', $recruiterDeclarationData->dateOnAddressDocument) : '';
                    ?>

                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label for="dateOnAddressDocument">Date on proof of address: </label>
                            <input type="date" class="form-control" name="dateOnAddressDocument"
                                id="dateOnAddressDocument" value="<?php echo $dateOnAddress; ?>">
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label for="proofOfEmploymentID">Proof of employment status supplied: </label>
                            <select class="form-control" name="proofOfEmploymentID" id="proofOfEmploymentID">
                                <option value="">-- Please Select --</option>
                                <?php
                                $employmentDocuments = $scdb->get_results("SELECT * FROM employment_proof_documents WHERE active = 1");
                                foreach ($employmentDocuments as $employmentDocument) { ?>
                                    <option value="<?php echo $employmentDocument->ID ?>" <?php echo isset($recruiterDeclarationData->proofOfEmploymentID) && $recruiterDeclarationData->proofOfEmploymentID == $employmentDocument->ID ? 'selected' : ''; ?>><?php echo $employmentDocument->type ?></option>
                                <?php }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row hidden" id="poeOther">
                        <div class="col-sm-12">
                            <label for="otherProofOfEmployment">Proof of employment type ‘other’: </label>
                            <input type="text" class="form-control" name="otherProofOfEmployment"
                                id="otherProofOfEmployment" placeholder="Other Proof Of Employment"
                                value="<?php echo isset($recruiterDeclarationData->otherProofOfEmployment) ? $recruiterDeclarationData->otherProofOfEmployment : ''; ?>">
                        </div>
                    </div>

                    <?php
                    // For Date on proof of employment
                    $dateOnEmployment = isset($recruiterDeclarationData->dateOnEmploymentDocument) && $recruiterDeclarationData->dateOnEmploymentDocument != 0 ? date('Y-m-d', $recruiterDeclarationData->dateOnEmploymentDocument) : '';
                    ?>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label for="dateOnEmploymentDocument">Date on proof of employment: </label>
                            <input type="date" class="form-control" name="dateOnEmploymentDocument"
                                id="dateOnEmploymentDocument" value="<?php echo $dateOnEmployment; ?>">
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label for="proofOfBenefitsID">Proof of benefits claimed supplied: </label>
                            <select class="form-control" name="proofOfBenefitsID" id="proofOfBenefitsID">
                                <option value="">-- Please Select --</option>
                                <?php
                                $benefitsDocuments = $scdb->get_results("SELECT * FROM benefits_proof_documents WHERE active = 1");
                                foreach ($benefitsDocuments as $benefitDocument) { ?>
                                    <option value="<?php echo $benefitDocument->ID ?>" <?php echo isset($recruiterDeclarationData->proofOfBenefitsID) && $recruiterDeclarationData->proofOfBenefitsID == $benefitDocument->ID ? 'selected' : ''; ?>><?php echo $benefitDocument->type ?></option>
                                <?php }
                                ?>
                            </select>
                        </div>
                    </div>


                    <div class="form-group row hidden" id="pobOther">
                        <div class="col-sm-12">
                            <label for="otherProofOfBenefits">Proof of benefits claimed type ‘other’: </label>
                            <input type="text" class="form-control" name="otherProofOfBenefits"
                                id="otherProofOfBenefits" placeholder="Other Proof Of Benefits"
                                value="<?php echo isset($recruiterDeclarationData->otherProofOfBenefits) ? $recruiterDeclarationData->otherProofOfBenefits : ''; ?>">
                        </div>
                    </div>


                    <?php
                    // For Date on benefits evidence
                    $dateOnBenefits = isset($recruiterDeclarationData->dateOnBenefitsDocument) && $recruiterDeclarationData->dateOnBenefitsDocument != 0 ? date('Y-m-d', $recruiterDeclarationData->dateOnBenefitsDocument) : '';
                    ?>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <label for="dateOnBenefitsDocument">Date on benefits evidence: </label>
                            <input type="date" class="form-control" name="dateOnBenefitsDocument"
                                id="dateOnBenefitsDocument" value="<?php echo $dateOnBenefits; ?>">
                        </div>
                    </div>
                </div>
            </div>
            <button class="btn btn-md btn-auto bg-blue text-white block">Submit</button>
        </form>
    </div>
    <div class="col-12 col-md-3">
        <div class="assessment-detail mb-3" style="max-width: 100% !important">
            <h3><strong>Information</strong></h3>
            <p>Fill in all fields possible. Pressing submit will move you onto the next section.</p>
            <p>All fields marked with a * are mandatory</p>
        </div>

        <div class="card bg-dark mt-2" style="display: none">
            <div class="card-body">
                <h4 class="card-title section_title">Add Evidence Type</h4>
                <form id="addEvidenceTypeForm">
                    <div class="form-group">
                        <label for="evidenceType">Evidence Type:</label>
                        <select class="form-control" id="evidenceType" name="evidenceType">
                            <option value="">-- Please Select --</option>
                            <option value="1">Identification evidence</option>
                            <option value="2">Address evidence</option>
                            <option value="3">Employment evidence</option>
                            <option value="4">Benefits evidence</option>
                        </select>
                    </div>
                    <div class="form-group" id="typeInputGroup" style="display: none;">
                        <label for="evidenceText">Enter Evidence Type:</label>
                        <input type="text" class="form-control" id="evidenceText" name="evidenceText"
                            placeholder="Enter evidence type">
                    </div>
                    <button type="button" class="btn btn-primary" id="submitEvidenceType">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>

<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<script>
    $(document).ready(function() {
        // Function to handle the 'Other' option for a select element and toggle the corresponding input field
        function handleOtherRequirement(selectElementId, otherFieldId) {
            var selectedOptionText = $(selectElementId + ' option:selected').text();

            if (selectedOptionText.toLowerCase() === 'other') {
                $(otherFieldId).prop('required', true).closest('.form-group').removeClass('hidden');
            } else {
                $(otherFieldId).prop('required', false).closest('.form-group').addClass('hidden');
                $(otherFieldId).val(''); // Clear the input field when hiding
            }
        }

        // Function to handle the date requirement based on whether a valid option is selected in the dropdown
        function handleDateRequirement(selectElementId, dateFieldId) {
            var selectedOptionValue = $(selectElementId).val();
            if (selectedOptionValue !== "") {
                $(dateFieldId).prop('required', true);
            } else {
                $(dateFieldId).prop('required', false);
            }
        }

        // Proof of Address change event
        $('#proofOfAddressID').change(function() {
            handleOtherRequirement('#proofOfAddressID', '#otherProofOfAddress');
            handleDateRequirement('#proofOfAddressID', '#dateOnAddressDocument');
        });

        // Proof of Employment change event
        $('#proofOfEmploymentID').change(function() {
            handleOtherRequirement('#proofOfEmploymentID', '#otherProofOfEmployment');
            handleDateRequirement('#proofOfEmploymentID', '#dateOnEmploymentDocument');
        });

        // Proof of Benefits change event
        $('#proofOfBenefitsID').change(function() {
            handleOtherRequirement('#proofOfBenefitsID', '#otherProofOfBenefits');
            handleDateRequirement('#proofOfBenefitsID', '#dateOnBenefitsDocument');
        });

        // Initial trigger of change events to handle page load with any pre-filled values
        $('#proofOfAddressID').trigger('change');
        $('#proofOfEmploymentID').trigger('change');
        $('#proofOfBenefitsID').trigger('change');
    });
</script>

<script>
    $(document).ready(function() {
        // Function to fetch the options via AJAX and populate the select element
        function fetchOptions(type, selectElement) {
            $.ajax({
                url: 'fetch-evidence-data.php',
                type: 'POST',
                data: {
                    type: type
                },
                success: function(response) {
                    let data = JSON.parse(response);
                    if (data.success) {
                        let options = '<option value="">-- Please Select --</option>';
                        $.each(data.data, function(index, item) {
                            options += `<option value="${item.ID}">${item.type}</option>`;
                        });
                        $(selectElement).html(options);

                        let selectedValue = $(selectElement).attr('data-initial-value');
                        if (selectedValue) {
                            $(selectElement).val(selectedValue);
                            $(selectElement).removeAttr('data-initial-value');
                        }
                    } else {
                        alert(data.message);
                    }
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                }
            });
        }

        // Function to set the initial select value if present and fetch options
        function setInitialSelectValue(selectId, type, value) {
            if (value !== null) {
                $(selectId).attr('data-initial-value', value); // Set initial value as attribute
                fetchOptions(type, selectId); // Fetch options via AJAX
            }
        }

        // Set initial values if present (from PHP variables)
        setInitialSelectValue('#identificationID', 'identification', <?php echo isset($recruiterDeclarationData->identificationID) ? $recruiterDeclarationData->identificationID : 'null'; ?>);
        setInitialSelectValue('#proofOfAddressID', 'address', <?php echo isset($recruiterDeclarationData->proofOfAddressID) ? $recruiterDeclarationData->proofOfAddressID : 'null'; ?>);
        setInitialSelectValue('#proofOfEmploymentID', 'employment', <?php echo isset($recruiterDeclarationData->proofOfEmploymentID) ? $recruiterDeclarationData->proofOfEmploymentID : 'null'; ?>);
        setInitialSelectValue('#proofOfBenefitsID', 'benefits', <?php echo isset($recruiterDeclarationData->proofOfBenefitsID) ? $recruiterDeclarationData->proofOfBenefitsID : 'null'; ?>);

    });
</script>



<?php get_footer(); ?>