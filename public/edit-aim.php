<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
include 'load.php';

$aid = isset($_GET['aid']) ? $_GET['aid'] : '';
$aim = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $aid . "'", ARRAY_A)[0];
$sofs = $scdb->get_col("SELECT fundingSourceID FROM our_aims_funding_sources WHERE ourAimID = $aid");


function logToLukesLog(...$values)
{
    //define the path to the log file in the root directory
    $logFile = $_SERVER['DOCUMENT_ROOT'] . '/aim_edit_lc.log';

    //open the file for appending. If it doesn't exist, it will be created.
    $fileHandle = fopen($logFile, 'a');

    if ($fileHandle) {
        //loop through each variable and write to the log file
        foreach ($values as $value) {
            //convert the variable to a readable string (for arrays/objects)
            $output = print_r($value, true);
            //write the output to the file, followed by a newline for separation
            fwrite($fileHandle, "[" . date("Y-m-d H:i:s") . "] " . $output . PHP_EOL);
        }

        //close the file after writing
        fclose($fileHandle);
    } else {
        //if the file can't be opened, log an error to the default error log
        error_log("Failed to open lukeTesting.log for writing.");
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['edit_aim'] == 'edit_aim') {
    $funderConRef = isset($_POST['funderConRef']) ? addslashes($_POST['funderConRef']) : null;

    $updated = $scdb->query("UPDATE our_aims SET 
        aimRef = '" . $_POST['aim_ref'] . "', 
        aimName = '" . $_POST['aim_name'] . "', 
        aimType = '" . $_POST['aimType'] . "', 
        funderConRef = '" . $funderConRef . "', 
        fundingVal = '" . $_POST['funding_value'] . "', 
        glh = '" . $_POST['glh'] . "', 
        min_glh = '" . $_POST['min_glh'] . "', 
        max_glh = '" . $_POST['max_glh'] . "', 
        progType = '" . $_POST['progType'] . "', 
        fundModel = '" . $_POST['fundModel'] . "', 
        milestone = '" . $_POST['milestone'] . "', 
        apmFields = '" . $_POST['apmFields'] . "'
        WHERE ID = '" . $aid . "'
    ;");

    $scdb->query("DELETE FROM our_aims_funding_sources WHERE ourAimID = $aid");
    foreach ($_POST['funders'] as $funder) {
        $scdb->insert(
            'our_aims_funding_sources',
            [
                'ourAimID' => $aid,
                'fundingSourceID' => $funder
            ]
        );
    }

    if (isset($_POST['famType']) && isset($_POST['famCodes'])) {
        logToLukesLog("Starting FAM processing");

        $deleteQuery = "DELETE FROM learner_learningDeliveryFAM 
        WHERE aimID = '$aid' 
        AND (learnerID IS NULL OR learnerID = '0') 
        AND famLOC = '1'";
        $deleteResult = $scdb->query($deleteQuery);
        logToLukesLog("Delete query result:", $deleteResult);

        $famTypes = $_POST['famType'];
        $famCodes = $_POST['famCodes'];

        logToLukesLog("Processing FAM Types:", $famTypes);

        foreach ($famTypes as $index => $famType) {
            logToLukesLog("Processing FAM Type:", $famType);

            // Skip if FAM type is empty
            if (empty($famType)) {
                logToLukesLog("Skipping empty FAM type");
                continue;
            }

            // Get codes for this FAM type
            if (isset($famCodes[$famType])) {
                $rawCodes = $famCodes[$famType];
                logToLukesLog("Raw codes:", $rawCodes);

                // Handle case where codes come in as array
                if (is_array($rawCodes)) {
                    $jsonString = $rawCodes[0]; // Get the JSON string from array
                    logToLukesLog("JSON string from array:", $jsonString);

                    // Parse the JSON string
                    $codes = json_decode($jsonString, true);
                    logToLukesLog("Decoded codes:", $codes);

                    if (is_array($codes)) {
                        foreach ($codes as $code) {
                            logToLukesLog("Processing code:", $code);

                            // Prepare data for insert
                            $insertData = [
                                'aimID' => $aid,
                                'learnerID' => null,
                                'famType' => $famType,
                                'famCode' => $code,
                                'famLOC' => '1'
                            ];
                            logToLukesLog("Insert data prepared:", $insertData);

                            try {
                                // Use simpleInsert function
                                $insertResult = simpleInsert('learner_learningDeliveryFAM', $insertData);
                                logToLukesLog("Insert result:", $insertResult);
                            } catch (Exception $e) {
                                logToLukesLog("Insert error:", $e->getMessage());
                            }
                        }
                    } else {
                        logToLukesLog("Failed to decode JSON string:", $jsonString);
                        logToLukesLog("JSON error:", json_last_error_msg());
                    }
                } else {
                    logToLukesLog("Unexpected format for codes - not an array:", $rawCodes);
                }
            } else {
                logToLukesLog("No codes found for FAM type $famType");
            }
        }

        logToLukesLog("FAM processing completed");
    }
    header('Location: view-aim.php?aid=' . $aid);
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
    <script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Edit an Aim</p>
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
                        <h2 class="text-themecolor w600">Edit an Aim</h2>
                    </div>
                    <div class="col-md-7 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="our-aims.php">System Aim</a></li>
                                <li class="breadcrumb-item active">Edit an Aim</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-8">
                        <form class="form-horizontal" method="post">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Learning Aim Details</h4>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="email_address" class="col-sm-12 control-label">Aim Reference</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-asterisk"></i></span></div>
                                                <input type="text" name="aim_ref" class="form-control" id="Aim Ref" value="<?php echo $aim['aimRef']; ?>" placeholder="Aim Reference Number">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            &nbsp;
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <label for="email_address" class="col-sm-12 control-label">Name</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                                <input type="text" name="aim_name" class="form-control" id="Aim Name" value="<?php echo $aim['aimName']; ?>" placeholder="Name">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row mt-3">
                                        <div class="col-sm-12">
                                            <label for="userlevel" class="col-sm-12 control-label">Select the Aim type: </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <select class="form-control" name="aimType">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php $ats = $scdb->get_results("SELECT * FROM ilr_AimType ORDER BY code ASC");
                                                    foreach ($ats as $at) { ?>
                                                        <option value="<?php echo $at->code; ?>" <?php if ($aim['aimType'] == $at->code) { ?>selected<?php } ?>><?php echo $at->be_display; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row mt-3">
                                        <div class="col-sm-12">
                                            <label for="progType" class="col-sm-12 control-label">Select the programme type:</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <select class="form-control" name="progType">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php
                                                    $progTypes = $scdb->get_results("SELECT * FROM ilr_ProgType ORDER BY code ASC;");
                                                    foreach ($progTypes as $progType) {
                                                    ?>
                                                        <option value="<?php echo $progType->code; ?>" <?php echo $aim['progType'] == $progType->code ? "selected" : null; ?>><?php echo $progType->be_display; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row mt-3">
                                        <div class="col-sm-12">
                                            <label for="fundingModel" class="col-sm-12 control-label">Select the funding model:</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <select class="form-control" name="fundModel">
                                                    <option value="" selected>--- please select ---</option>
                                                    <?php
                                                    $fundModels = $scdb->get_results("SELECT * FROM ilr_FundModel ORDER BY code ASC;");
                                                    foreach ($fundModels as $fundModel) {
                                                    ?>
                                                        <option value="<?php echo $fundModel->code; ?>" <?php echo $aim['fundModel'] == $fundModel->code ? "selected" : null; ?>><?php echo $fundModel->be_display; ?></option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row mt-3">
                                        <div class="col-sm-12">
                                            <label for="fundingModel" class="col-sm-12 control-label">Is this a Milestone Aim:</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <select class="form-control" name="milestone">
                                                    <option value="" selected>--- please select ---</option>
                                                    <option value="1" <?php echo $aim['milestone'] == 1 ? "selected" : null; ?>>Yes</option>
                                                    <option value="0" <?php echo $aim['milestone'] == 0 ? "selected" : null; ?>>No</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row mt-3">
                                        <div class="col-sm-12">
                                            <label for="apmFields" class="col-sm-12 control-label">Does this aim require Aim Provider Monitoring Fields?</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-building"></i></span></div>
                                                <select class="form-control" name="apmFields" id="apmFields" required>
                                                    <option value="" selected>--- please select ---</option>
                                                    <option value="Y" <?php echo $aim['apmFields'] == "Y" ? "selected" : null; ?>>Yes</option>
                                                    <option value="N" <?php echo $aim['apmFields'] == "N" ? "selected" : null; ?>>No</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="apmFieldContainer" class="col-6 <?php echo $aim['apmFields'] != "Y" ? "hidden" : null; ?>">
                                        <hr class="my-0">
                                        <div class="row my-2">
                                            <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                <strong>A</strong>
                                            </div>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" name="apmA" placeholder="Value..." value="<?php echo $aim['apmA']; ?>">
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row my-2">
                                            <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                <strong>B</strong>
                                            </div>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" name="apmB" placeholder="Value..." value="<?php echo $aim['apmB']; ?>">
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row my-2">
                                            <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                <strong>C</strong>
                                            </div>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" name="apmC" placeholder="Value..." value="<?php echo $aim['apmC']; ?>">
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row my-2">
                                            <div class="col-sm-2 d-flex flex-column justify-content-center">
                                                <strong>D</strong>
                                            </div>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" name="apmD" placeholder="Value..." value="<?php echo $aim['apmD']; ?>">
                                            </div>
                                        </div>
                                        <hr class="my-2">
                                    </div>

                                    <script>
                                        $("#apmFields").change(function() {
                                            $("#apmFieldContainer").addClass("hidden");
                                            if ($(this).val() == "Y") {
                                                $("#apmFieldContainer").removeClass("hidden");
                                            }
                                        });
                                    </script>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">Source of funding</h4>
                                    <div class="form-group row mt-3">
                                        <div class="col-sm-12">
                                            <div class="col-sm-6">
                                                <label for="tel" class="control-label">Contract Reference</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="icon-map"></i></span></div>
                                                    <input type="text" class="form-control" name="funderConRef" placeholder="Funder Contract Reference" value="<?php echo $aim['funderConRef']; ?>">
                                                </div>
                                            </div>
                                            <div class="d-flex flex-wrap">
                                                <?php $funders = $scdb->get_results("SELECT * FROM funders ORDER BY sofCode ASC");
                                                foreach ($funders as $funder) {
                                                    $sof = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_SOF WHERE code = '" . $funder->sofCode . "'", ARRAY_A)[0]; ?>
                                                    <div class="col-4">
                                                        <label class="row align-items-center mt-4">
                                                            <div class="col-2 text-center">
                                                                <input type="checkbox" name="funders[]" class="jp-tick" value="<?php echo $funder->sofCode; ?>" <?php echo in_array($funder->sofCode, $sofs) ? 'checked' : ''; ?>>
                                                            </div>
                                                            <div class="col-9">
                                                                <span class="control-label"><?php echo $sof['be_display']; ?></span>
                                                            </div>
                                                        </label>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="email_address" class="col-sm-12 control-label">Funding Value</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-pound-sign"></i></span></div>
                                                <input type="number" step="0.01" name="funding_value" class="form-control" id="fundval" value="<?php echo $aim['fundingVal']; ?>" placeholder="150.00">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="email_address" class="col-sm-12 control-label">Guided Learning Hours</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clock"></i></span></div>
                                                <input type="text" name="glh" class="form-control" id="glh" value="<?php echo $aim['glh'] ?: 'Not Provided'; ?>" placeholder="eg. 15">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="email_address" class="col-sm-12 control-label">Minimum Ofqual guided learning hours</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clock"></i></span></div>
                                                <input type="text" name="min_glh" class="form-control" id="minglh" value="<?php echo $aim['min_glh'] ?: 'Not Provided'; ?>" placeholder="eg. 1">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="email_address" class="col-sm-12 control-label">Maximum Ofqual guided learning hours</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clock"></i></span></div>
                                                <input type="text" name="max_glh" class="form-control" id="maxglh" value="<?php echo $aim['max_glh'] ?: 'Not Provided'; ?>" placeholder="eg. 50">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title section_title">FAM Types</h4>
                                    <div id="fam-sections-container">
                                        <!-- Initial FAM section -->
                                        <div class="fam-section row mb-3" id="fam-section-1" data-section-id="fam-section-1">
                                            <div class="col-sm-11">
                                                <div class="form-group">
                                                    <label class="col-sm-12 control-label">FAM Type</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-graduation-cap"></i></span>
                                                        </div>
                                                        <select name="famType[]" class="form-control fam-type-select">
                                                            <option value="" selected>--- Please Select ---</option>
                                                            <?php
                                                            $famTypes = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType WHERE code != 'SOF';");
                                                            foreach ($famTypes as $famType) {
                                                            ?>
                                                                <option value="<?php echo $famType->code; ?>"
                                                                    data-fe-display="<?php echo $famType->fe_display; ?>">
                                                                    <?php echo $famType->be_display; ?>
                                                                </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-sm-12">
                                            <button type="button" id="add-fam-section" class="btn btn-purple">
                                                <i class="fas fa-plus"></i> Add Another FAM Type
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <div class="form-group row mb-5">
                                <div class="col-sm-9">
                                    <button type="submit" name="edit_aim" value="edit_aim" class="btn btn-info btn-lg waves-effect waves-light">Edit Learning Aim</button> <a href="view-aim.php?aid=<?php echo $aid; ?>"><button type="button" class="btn btn-danger btn-lg">Cancel</button></a>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h4 class="card-title section_title">Information</h4>
                                <p>When editing this learning aim, check all the prepopulated data and edit as you seem fit.</p>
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
</body>







<script>
    const existingFamData = <?php
                            // Get existing FAM data for this aim
                            $famData = $scdb->get_results("
                            SELECT famType, famCode 
                            FROM learner_learningDeliveryFAM 
                            WHERE aimID = '$aid' 
                            AND (learnerID IS NULL OR learnerID = '0')
                            AND famLOC = '1'
                            ORDER BY famType", ARRAY_A);

                            // Group by FAM type and ensure proper JSON format
                            $groupedFams = [];
                            foreach ($famData as $fam) {
                                if (!isset($groupedFams[$fam['famType']])) {
                                    $groupedFams[$fam['famType']] = [];
                                }
                                $groupedFams[$fam['famType']][] = $fam['famCode'];
                            }

                            // Log for debugging
                            logToLukesLog("FAM Data Query:", $famData);
                            logToLukesLog("Grouped FAMs:", $groupedFams);

                            echo json_encode($groupedFams);
                            ?>;


    console.log('Loaded FAM data:', existingFamData);
    $(document).ready(function() {
        // Existing variables remain the same
        let sectionCounter = 1;
        const famSections = new Map();
        const selectedFamTypes = new Set();

        // Modified loadExistingFamData function
        function loadExistingFamData() {
            if (!existingFamData || Object.keys(existingFamData).length === 0) {
                console.log('No existing FAM data to load');
                return;
            }

            console.log('Loading existing FAM data:', existingFamData);

            Object.entries(existingFamData).forEach(([famType, codes], index) => {
                console.log(`Processing FAM type ${famType} with codes:`, codes);

                // Create new section for additional FAM types if needed
                if (index > 0) {
                    createNewFamSection();
                }

                // Get current section
                const sectionId = `fam-section-${index + 1}`;
                const section = $(`#${sectionId}`);

                // Select the FAM type
                const famTypeSelect = section.find('.fam-type-select');
                famTypeSelect.val(famType).trigger('change');

                // Initialize codes after AJAX load
                const checkForSelect = setInterval(() => {
                    const codeSelect = section.find('.fam-code-select');
                    if (codeSelect.length && codeSelect.find('option').length > 1) {
                        clearInterval(checkForSelect);

                        const sectionData = famSections.get(sectionId);
                        if (!sectionData) {
                            console.log('Creating new section data for', sectionId);
                            famSections.set(sectionId, {
                                selectedCodes: new Map()
                            });
                        }

                        // Pre-populate codes
                        codes.forEach(code => {
                            console.log('Setting code:', code);
                            const option = codeSelect.find(`option[value="${code}"]`);
                            if (option.length) {
                                sectionData.selectedCodes.set(code, {
                                    display: option.text()
                                });
                            }
                        });

                        sectionData.updateDisplay();

                    }
                }, 200);
            });
        }


        // Make sure to call loadExistingFamData after all initialization
        setTimeout(loadExistingFamData, 500);





        function updateFamTypeSelects() {
            //get all currently selected FAM types
            selectedFamTypes.clear();
            $('.fam-type-select').each(function() {
                const selectedValue = $(this).val();
                if (selectedValue) {
                    selectedFamTypes.add(selectedValue);
                }
            });

            //update each select's options
            $('.fam-type-select').each(function() {
                const currentSelect = $(this);
                const currentValue = currentSelect.val();

                currentSelect.find('option').each(function() {
                    const optionValue = $(this).val();
                    if (optionValue && optionValue !== currentValue) {
                        $(this).prop('disabled', selectedFamTypes.has(optionValue));
                    }
                });
            });
        }

        function initializeFamSection(sectionId) {
            console.log('Initializing section:', sectionId);

            if (!famSections.has(sectionId)) {
                famSections.set(sectionId, {
                    selectedCodes: new Map()
                });
            }

            $(`#${sectionId} .fam-type-select`).on('change', function() {
                const selectedFamType = $(this).val();
                const feDisplay = $(this).find("option:selected").data('fe-display');
                const section = $(this).closest('.fam-section');

                // Update disabled options in all selects when selection changes
                updateFamTypeSelects();

                console.log('FAM Type selected:', selectedFamType);
                console.log('Display:', feDisplay);

                // Remove existing code select area from this section
                section.find('.dynamic-code-area').remove();

                // Reset the sectionData for this section
                famSections.set(sectionId, {
                    selectedCodes: new Map()
                });

                if (selectedFamType) {
                    const dynamicSelect = `
                <div class="col-sm-11">
                    <div class="dynamic-code-area mt-3">
                        <label class="control-label">${feDisplay}</label>
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-code"></i>
                                </span>
                            </div>
                            <select class="form-control fam-code-select">
                                <option value="">Loading...</option>
                            </select>
                        </div>
                        <div class="selected-fams mt-2"></div>
                        <small class="text-muted">You can select up to 6 options</small>
                        <input type="hidden" name="famCodes[${selectedFamType}][]" class="fam-codes-hidden">
                    </div>
                </div>
            `;

                    section.append(dynamicSelect);
                    initializeCodeSelect(section, selectedFamType, sectionId);
                }
            });
        }


        function createNewFamSection() {
            sectionCounter++;
            const newSectionId = `fam-section-${sectionCounter}`;

            //start with an empty string instead of the default option
            let famTypeOptions = '';
            $('.fam-type-select').first().find('option').each(function() {
                const value = $(this).val();
                const text = $(this).text();
                const feDisplay = $(this).data('fe-display');
                const isDisabled = value && selectedFamTypes.has(value);

                //skip if this is the first "Please Select" option to avoid duplication
                if (!(text === '--- Please Select ---' && value === '')) {
                    famTypeOptions += `
                <option value="${value}" 
                    ${feDisplay ? `data-fe-display="${feDisplay}"` : ''} 
                    ${isDisabled ? 'disabled' : ''}>
                    ${text}
                </option>`;
                }
            });

            const newSection = `
            <div class="fam-section row mb-3" id="${newSectionId}" data-section-id="${newSectionId}">
                <div class="col-sm-11">
                    <div class="form-group">
                        <label class="col-sm-12 control-label">FAM Type</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-graduation-cap"></i></span>
                            </div>
                            <select name="famType[]" class="form-control fam-type-select">
                                <option value="" selected>--- Please Select ---</option>
                                ${famTypeOptions}
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-sm-1">
                    <button type="button" class="btn btn-danger remove-section" style="margin-top: 32px;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;

            $('#fam-sections-container').append(newSection);
            initializeFamSection(newSectionId);
        }

        //initialize first section
        initializeFamSection('fam-section-1');

        //handle adding new sections
        $('#add-fam-section').on('click', function() {
            createNewFamSection();
        });

        //handle removing sections
        $(document).on('click', '.remove-section', function() {
            const section = $(this).closest('.fam-section');
            const sectionId = section.attr('data-section-id');
            const famTypeSelect = section.find('.fam-type-select');

            //remove the FAM type from selectedFamTypes before removing the section
            const selectedValue = famTypeSelect.val();
            if (selectedValue) {
                selectedFamTypes.delete(selectedValue);
            }

            famSections.delete(sectionId);
            section.remove();

            //update remaining selects
            updateFamTypeSelects();
        });


        function initializeCodeSelect(section, famType, sectionId) {
            const sectionData = famSections.get(sectionId);

            //make AJAX call to get codes
            $.ajax({
                url: 'get-fam-codes.php',
                type: 'POST',
                data: {
                    famType: famType
                },
                dataType: 'json',
                success: function(response) {
                    console.log('AJAX Response for', famType, ':', response);

                    let options = '<option value="">--- Please Select ---</option>';

                    if (Array.isArray(response)) {
                        response.forEach(function(code) {
                            options += `<option value="${code.code}">${code.code} - ${code.be_display}</option>`;
                        });
                    }

                    const select = section.find('.fam-code-select');
                    select.html(options);

                    // Re-bind the change event
                    select.off('change').on('change', function() {
                        const selectedOption = $(this).find('option:selected');
                        const code = selectedOption.val();

                        if (code && !sectionData.selectedCodes.has(code) && sectionData.selectedCodes.size < 6) {
                            sectionData.selectedCodes.set(code, {
                                display: selectedOption.text()
                            });
                            updateDisplay();
                            $(this).val('');
                        } else if (sectionData.selectedCodes.size >= 6) {
                            alert('You can only select up to 6 options');
                            $(this).val('');
                        }
                    });
                    // Make updateDisplay accessible outside
                    sectionData.updateDisplay = updateDisplay;

                    //initial display update
                    updateDisplay();
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error for', famType, ':', error);
                    section.find('.fam-code-select').html('<option value="">Error loading codes</option>');
                }
            });

            function updateDisplay() {
                const container = section.find('.selected-fams');
                const select = section.find('.fam-code-select');
                const totalSelected = sectionData.selectedCodes.size;

                container.empty();

                //add selection counter if there are selections
                if (totalSelected > 0) {
                    container.append(`
                        <div class="selection-counter">
                            <strong>${totalSelected}</strong> of <strong>6</strong> items selected
                        </div>
                    `);
                }

                select.find('option').prop('disabled', false).removeClass('selected-option');

                sectionData.selectedCodes.forEach((value, code) => {
                    //add badge for selected item
                    const badge = $(`
                        <div class="badge badge-info mr-2 mb-2 p-2" data-code="${code}">
                            ${value.display}
                            <i class="fas fa-times ml-2 remove-fam" style="cursor: pointer;"></i>
                        </div>
                    `);

                    badge.find('.remove-fam').on('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        sectionData.selectedCodes.delete(code);
                        updateDisplay();
                    });

                    container.append(badge);

                    //mark option as selected in dropdown
                    select.find(`option[value="${code}"]`)
                        .prop('disabled', true)
                        .addClass('selected-option');
                });

                section.find('.fam-codes-hidden').val(JSON.stringify(Array.from(sectionData.selectedCodes.keys())));
            }
        }

        //initialize first section
        initializeFamSection('fam-section-1');


        $('#add-fam-section').off('click').on('click', function() {
            sectionCounter++;
            const newSectionId = `fam-section-${sectionCounter}`;

            //start with the initial Please Select option
            let famTypeOptions = '<option value="">--- Please Select ---</option>';

            //only add non-empty value options from the existing select
            $('.fam-type-select').first().find('option').each(function() {
                const value = $(this).val();
                const text = $(this).text();
                const feDisplay = $(this).data('fe-display');
                const isDisabled = value && selectedFamTypes.has(value);

                //only add options that have a value, skip please select section
                if (value !== '') {
                    famTypeOptions += `
                <option value="${value}" 
                    ${feDisplay ? `data-fe-display="${feDisplay}"` : ''} 
                    ${isDisabled ? 'disabled' : ''}>
                    ${text}
                </option>`;
                }
            });

            const newSection = `
            <div class="fam-section row mb-3" id="${newSectionId}" data-section-id="${newSectionId}">
                <div class="col-sm-11">
                    <div class="form-group">
                        <label class="col-sm-12 control-label">FAM Type</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-graduation-cap"></i></span>
                            </div>
                            <select name="famType[]" class="form-control fam-type-select">
                                ${famTypeOptions}
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-sm-1">
                    <button type="button" class="btn btn-danger remove-section" style="margin-top: 32px;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            `;

            $('#fam-sections-container').append(newSection);
            initializeFamSection(newSectionId);
        });




        //handle removing sections
        $(document).on('click', '.remove-section', function() {
            const section = $(this).closest('.fam-section');
            const sectionId = section.attr('data-section-id');
            famSections.delete(sectionId);
            section.remove();
        });
    });
</script>



<style>
    .fam-section {
        position: relative;
        margin-bottom: 15px;
        padding: 15px;
        border: 1px solid #e9ecef;
        border-radius: 4px;
    }

    .remove-section {
        margin-top: 32px;
    }


    .selected-fams {
        min-height: 42px;
        border-radius: 4px;
        padding: 12px;
        background-color: #f8f9fa;
        box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
    }


    .badge {
        font-size: 0.95em;
        padding: 10px 15px;
        margin-right: 10px;
        margin-bottom: 10px;
        display: inline-flex;
        align-items: center;
        border-radius: 20px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: all 0.2s ease;
    }

    .badge i {
        font-size: 0.9em;
        margin-left: 10px;
    }

    .badge-info {
        background: linear-gradient(45deg, #2962FF, #3d7dff);
        color: white;
        border: 1px solid #2952cc;
    }

    .badge:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.15);
    }

    .remove-fam:hover {
        opacity: 0.7;
        cursor: pointer;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        padding: 2px;
    }


    .fam-code-select option:disabled {
        background-color: #e9ecef;
        color: #777;
        font-style: italic;
        padding: 8px;
    }


    .fam-code-select option[disabled].selected-option {
        background-color: #2962FF20;
        color: #2962FF;
        font-weight: bold;
        border-left: 4px solid #2962FF;
        padding-left: 12px;
    }


    .selection-counter {
        font-size: 0.9em;
        color: #666;
        margin-top: 8px;
        padding: 4px 8px;
        background: #fff;
        border-radius: 4px;
        display: inline-block;
    }

    .selection-counter strong {
        color: #2962FF;
    }


    .selected-fams:before {
        content: 'Selected Items:';
        display: block;
        font-size: 0.9em;
        color: #666;
        margin-bottom: 8px;
        border-bottom: 1px solid #e0e0e0;
        padding-bottom: 4px;
    }


    .selected-fams:empty:before {
        content: 'No items selected';
        color: #999;
        font-style: italic;
        border-bottom: none;
    }


    .badge-info:hover {
        background: linear-gradient(45deg, #2952cc, #3d7dff);
    }

    .badge-info .remove-fam {
        transition: all 0.2s ease;
    }

    .badge-info .remove-fam:hover {
        transform: rotate(90deg);
    }


    .fam-type-select option:disabled {
        background-color: #e9ecef !important;
        color: #999 !important;
        font-style: italic;
        padding: 8px;
        text-decoration: line-through;
    }


    .fam-type-select option:disabled::before {
        content: '🔒 ';
        opacity: 0.7;
    }


    .fam-type-select option:checked {
        background: linear-gradient(45deg, #2962FF, #3d7dff) !important;

        font-weight: bold;
        padding: 8px;
    }


    .fam-type-select:has(option:checked:not([value=""])) {
        border-color: #2962FF;
        box-shadow: 0 0 0 1px #2962FF;
    }


    .fam-type-select option:not(:disabled):hover {
        background-color: #f8f9fa;
        cursor: pointer;
    }


    .fam-type-select option:disabled {
        position: relative;
        background: repeating-linear-gradient(45deg,
                #f5f5f5,
                #f5f5f5 10px,
                #e9ecef 10px,
                #e9ecef 20px) !important;
    }
</style>

</html>