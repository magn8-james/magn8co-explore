<?php
include 'load.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addNewLearner'] == 'addNewLearner') {
    $shortTitle = img_prefix();
    $companyName = company_name();
    $phoneNumber = phone_number();
    //$email = from_email();

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['submitForm'] == 'submitForm') {

        $fields = ['refFirstName', 'refLastName', 'refContactEmail', 'refContactTel'];
        $structuredData = [];

        foreach ($fields as $field) {
            if (isset($_POST[$field][$i])) {
                $entry[$field] = $_POST[$field][$i];
            } else {
                $entry[$field] = null;
            }
        }
        $structuredData[] = $entry;

        $referrerDetails = serialize($structuredData);

        $firstName = isset($_POST['firstName']) ? addslashes($_POST['firstName']) : "";
        $lastName = isset($_POST['lastName']) ? addslashes($_POST['lastName']) : "";
        $contactEmail = isset($_POST['contactEmail']) ? addslashes($_POST['contactEmail']) : "";
        $contactTel = isset($_POST['contactTel']) ? addslashes($_POST['contactTel']) : "";
        $year = isset($_POST['year']) ? addslashes($_POST['year']) : "";
        $gender = isset($_POST['gender']) ? addslashes($_POST['gender']) : "";
        $genderIdentity = isset($_POST['genderIdentity']) ? addslashes($_POST['genderIdentity']) : "";
        $looked = isset($_POST['looked']) ? addslashes($_POST['looked']) : "";
        $protection = isset($_POST['protection']) ? addslashes($_POST['protection']) : "";
        $need = isset($_POST['need']) ? addslashes($_POST['need']) : "";
        $sen = isset($_POST['sen']) ? addslashes($_POST['sen']) : "";
        $ehcp = isset($_POST['ehcp']) ? addslashes($_POST['ehcp']) : "";
        $meals = isset($_POST['meals']) ? addslashes($_POST['meals']) : "";
        $comms = isset($_POST['comms']) ? addslashes($_POST['comms']) : "";
        $cognition = isset($_POST['cognition']) ? addslashes($_POST['cognition']) : "";
        $social = isset($_POST['social']) ? addslashes($_POST['social']) : "";
        $sensory = isset($_POST['sensory']) ? addslashes($_POST['sensory']) : "";
        $medical = isset($_POST['medical']) ? addslashes($_POST['medical']) : "";
        $other = isset($_POST['other']) ? addslashes($_POST['other']) : "";
        $status = isset($_POST['status']) ? addslashes($_POST['status']) : "";
        $reason = isset($_POST['reason']) ? addslashes($_POST['reason']) : "";
        $profile = isset($_POST['profile']) ? addslashes($_POST['profile']) : "";
        $attainment = isset($_POST['attainment']) ? addslashes($_POST['attainment']) : "";
        $additional = isset($_POST['additional']) ? addslashes($_POST['additional']) : "";
        $consider = isset($_POST['consider']) ? addslashes($_POST['consider']) : "";
        $risks = isset($_POST['risks']) ? addslashes($_POST['risks']) : "";
        $staff = isset($_POST['staff']) ? addslashes($_POST['staff']) : "";
        $district = isset($_POST['district']) ? addslashes($_POST['district']) : "";
        $online = isset($_POST['online']) ? addslashes($_POST['online']) : "";
        $access = isset($_POST['access']) ? addslashes($_POST['access']) : "";
        $startDate = isset($_POST['startDate']) ? addslashes($_POST['startDate']) : "";
        $endDate = isset($_POST['endDate']) ? addslashes($_POST['endDate']) : "";
        $monday = isset($_POST['monday']) ? addslashes($_POST['monday']) : "";
        $tuesday = isset($_POST['tuesday']) ? addslashes($_POST['tuesday']) : "";
        $wednesday = isset($_POST['wednesday']) ? addslashes($_POST['wednesday']) : "";
        $thursday = isset($_POST['thursday']) ? addslashes($_POST['thursday']) : "";
        $friday = isset($_POST['friday']) ? addslashes($_POST['friday']) : "";
        $total = isset($_POST['total']) ? addslashes($_POST['total']) : "";
        $barriers = isset($_POST['barriers']) ? addslashes($_POST['barriers']) : "";
        $outcomes = isset($_POST['outcomes']) ? addslashes($_POST['outcomes']) : "";
        $requirements = isset($_POST['requirements']) ? addslashes($_POST['requirements']) : "";
        $transport = isset($_POST['transport']) ? addslashes($_POST['transport']) : "";
        $budget = isset($_POST['budget']) ? addslashes($_POST['budget']) : "";

        $fields = ['pcFirstName', 'pcLastName', 'pcRelation', 'pcContactEmail', 'pcContactTel'];
        $entries = isset($_POST['pcFirstName']) ? count($_POST['pcFirstName']) : 0;
        $structuredData = [];

        for ($i = 0; $i < $entries; $i++) {
            $entry = [];
            foreach ($fields as $field) {
                if (isset($_POST[$field][$i])) {
                    $entry[$field] = $_POST[$field][$i];
                } else {
                    $entry[$field] = null;
                }
            }
            $structuredData[] = $entry;
        }

        $parentCarerDetails = serialize($structuredData);

        $scdb->insert('prison_leads', [
            'referrerDetails' => $referrerDetails,
            'firstName' => $firstName,
            'lastName' => $lastName,
            'year' => $year,
            'gender' => $gender,
            'genderIdentity' => $genderIdentity,
            'looked' => $looked,
            'protection' => $protection,
            'need' => $need,
            'sen' => $sen,
            'ehcp' => $ehcp,
            'meals' => $meals,
            'parentCarerDetails' => $parentCarerDetails,
            'comms' => $comms,
            'cognition' => $cognition,
            'social' => $social,
            'sensory' => $sensory,
            'medical' => $medical,
            'other' => $other,
            'status' => $status,
            'reason' => $reason,
            'profile' => $profile,
            'attainment' => $attainment,
            'additional' => $additional,
            'consider' => $consider,
            'risks' => $risks,
            'staff' => $staff,
            'district' => $district,
            'online' => $online,
            'access' => $access,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'monday' => $monday,
            'tuesday' => $tuesday,
            'wednesday' => $wednesday,
            'thursday' => $thursday,
            'friday' => $friday,
            'total' => $total,
            'barriers' => $barriers,
            'requirements' => $requirements,
            'transport' => $transport
        ]);

        $leadID = $scdb->get_var("SELECT ID FROM prison_leads WHERE firstName = '" . $firstName . "' AND lastName = '" . $lastName . "'");

        header('Location: ap-risk-assessment.php?lid='.$leadID);
    }
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<link rel="stylesheet" href="assets/node_modules/dropify/dist/css/dropify.min.css">
<link href="assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Add AP Learner</p>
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
                $crumbs = array("Home=index.php", "Add AP Learner");
                echo get_breadcrumbs("Add AP Learner", $crumbs);
                ?>

                <!--- PAGE CONTENT --->

                <div class="row mt-2">
                    <div class="col-12 col-md-8">
                        <form method="POST">
                            <div class="card mb-2">
                                <div class="card-body">
                                    <h3><strong>Referrer Details</strong></h3>
                                    <div class="form-group row mt-1">
                                        <div class="col-sm-6">
                                            <label for="refFirstName" class="control-label mb-0"><strong>First Name</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <input type="text" class="form-control" name="refFirstName" placeholder="First Name...">
                                            </div>
                                        </div>
                                        <div class=" col-sm-6">
                                            <label for="refLastName" class="control-label mb-0"><strong>Last Name</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <input type="text" class="form-control" name="refLastName" placeholder="Last Name...">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row mt-1">
                                        <div class="col-sm-6">
                                            <label for="refContactEmail" class="control-label mb-0"><strong>Contact Email</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                                <input type="text" class="form-control" name="refContactEmail" placeholder="Contact Email...">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="refContactTel" class="control-label mb-0"><strong>Contact Tel</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                                <input type="text" class="form-control" name="refContactTel" placeholder="Contact Tel...">
                                            </div>
                                        </div>
                                    </div>
                                    <h3><strong>Learner Details</strong></h3>
                                    <div class="form-group row mt-1">
                                        <div class="col-sm-6">
                                            <label for="firstName" class="control-label mb-0"><strong>First Name</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <input type="text" class="form-control" name="firstName" placeholder="First Name...">
                                            </div>
                                        </div>
                                        <div class=" col-sm-6">
                                            <label for="lastName" class="control-label mb-0"><strong>Last Name</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <input type="text" class="form-control" name="lastName" placeholder="Last Name...">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row mt-1">
                                        <div class="col-sm-6">
                                            <label for="year" class="control-label mb-0"><strong>Current School Year</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <select name="year" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="5">Year 5</option>
                                                    <option value="6">Year 6</option>
                                                    <option value="7">Year 7</option>
                                                    <option value="8">Year 8</option>
                                                    <option value="9">Year 9</option>
                                                    <option value="10">Year 10</option>
                                                    <option value="11">Year 11</option>
                                                    <option value="12">Post 16</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="currentSchool" class="control-label mb-0"><strong>Current School</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-map"></i></span></div>
                                                <input type="text" class="form-control" name="currentSchool" placeholder="Current School...">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="gender" class="control-label mb-0"><strong>Sex assigned at birth</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-venus-mars"></i></span></div>
                                                <select name="gender" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="1">Male</option>
                                                    <option value="2">Female</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="genderIdentity" class="control-label mb-0"><strong>Gender Identity</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-venus-mars"></i></span></div>
                                                <input type="text" class="form-control" name="genderIdentity" placeholder="Gender Identity...">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="looked" class="control-label mb-0"><strong>Looked After Child?</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clipboard-list"></i></span></div>
                                                <select name="looked" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="1">Yes</option>
                                                    <option value="2">No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="protection" class="control-label mb-0"><strong>Child Protection Plan</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-car"></i></span></div>
                                                <select name="protection" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="1">Yes</option>
                                                    <option value="2">No</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="need" class="control-label mb-0"><strong>Child in Need?</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clipboard-list"></i></span></div>
                                                <select name="need" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="1">Yes</option>
                                                    <option value="2">No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="sen" class="control-label mb-0"><strong>On SEN Register?</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-car"></i></span></div>
                                                <select name="sen" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="1">Yes</option>
                                                    <option value="2">No</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="ehcp" class="control-label mb-0"><strong>Have EHCP?</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clipboard-list"></i></span></div>
                                                <select name="ehcp" class="form-control" id="ehcpSelect">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="1">Yes</option>
                                                    <option value="2">No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="meals" class="control-label mb-0"><strong>Eligible for Free School Meals?</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-car"></i></span></div>
                                                <select name="meals" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="1">Yes</option>
                                                    <option value="2">No</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="ehcpDoc" class="form-group row hidden">
                                        <div class="col-sm-12">
                                            <label class="form-label"><strong>Upload EHCP</strong></label>
                                            <input type="file" name="ehcpDoc" class="dropify">
                                        </div>
                                    </div>
                                    <div id="ehcpCom" class="form-group row hidden">
                                        <div class="col-sm-6">
                                            <label class="form-label"><strong>EHCP Additional Comments</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clipboard-list"></i></span></div>
                                                <input type="text" name="ehcp_comments" class="form-control" placeholder="Additional Comments...">
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            const selectElement = document.getElementById('ehcpSelect');
                                            const ehcpDocDiv = document.getElementById('ehcpDoc');
                                            const ehcpComDiv = document.getElementById('ehcpCom');

                                            selectElement.addEventListener('change', function() {
                                                if (selectElement.value === "1") {
                                                    ehcpDocDiv.classList.remove('hidden');
                                                    ehcpComDiv.classList.add('hidden');
                                                } else {
                                                    ehcpDocDiv.classList.add('hidden');
                                                    ehcpComDiv.classList.remove('hidden');
                                                }
                                            });
                                        });
                                    </script>
                                    <div id="parentContainer">
                                        <div class="form-section">
                                            <h3><strong>Parent / Carer Details</strong></h3>
                                            <div class="form-group row mt-1">
                                                <div class="col-sm-6">
                                                    <label for="pcFirstName" class="control-label mb-0"><strong>First Name</strong></label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                        <input type="text" class="form-control" name="pcFirstName[]" placeholder="First Name...">
                                                    </div>
                                                </div>
                                                <div class=" col-sm-6">
                                                    <label for="pcLastName" class="control-label mb-0"><strong>Last Name</strong></label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                        <input type="text" class="form-control" name="pcLastName[]" placeholder="Last Name...">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row mt-1">
                                                <div class="col-sm-6">
                                                    <label for="pcRelation" class="control-label mb-0"><strong>Relation To Learner</strong></label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-users"></i></span></div>
                                                        <input type="text" class="form-control" name="pcRelation[]" placeholder="Relation To Learner...">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group row mt-1">
                                                <div class="col-sm-6">
                                                    <label for="pcContactEmail" class="control-label mb-0"><strong>Contact Email</strong></label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                                                        <input type="text" class="form-control" name="pcContactEmail[]" placeholder="Contact Email...">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <label for="pcContactTel" class="control-label mb-0"><strong>Contact Tel</strong></label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-phone"></i></span></div>
                                                        <input type="text" class="form-control" name="pcContactTel[]" placeholder="Contact Tel...">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Button to add new section -->
                                    <button class="btn btn-primary" id="addSection">Add Another Parent/Carer</button>
                                    <hr class="mt-2 mb-2">
                                    <h3><strong>Challenges</strong></h3>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="comms" class="control-label mb-0"><strong>Communication & Interaction</strong></label>
                                            <div class="mt-2 switchContainer d-flex flex-column justify-content-center align-items-center">
                                                <input type="checkbox" class="jp-tick" name="comCheck" value="1" />
                                            </div>
                                            <div id="com" class="mt-2 input-group hidden">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <textarea name="comms" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="cognition" class="control-label mb-0"><strong>Cognition & Learning</strong></label>
                                            <div class="mt-2 switchContainer d-flex flex-column justify-content-center align-items-center">
                                                <input type="checkbox" class="jp-tick" name="cogCheck" value="1" />
                                            </div>
                                            <div id="cog" class="mt-2 input-group hidden">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <textarea name="cognition" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="social" class="control-label mb-0"><strong>Social, Emotional & Mental Health</strong></label>
                                            <div class="mt-2 switchContainer d-flex flex-column justify-content-center align-items-center">
                                                <input type="checkbox" class="jp-tick" name="socCheck" value="1" />
                                            </div>
                                            <div id="soc" class="mt-2 input-group hidden">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <textarea name="social" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="sensory" class="control-label mb-0"><strong>Sensory & Physical</strong></label>
                                            <div class="mt-2 switchContainer d-flex flex-column justify-content-center align-items-center">
                                                <input type="checkbox" class="jp-tick" name="senCheck" value="1" />
                                            </div>
                                            <div id="sen" class="mt-2 input-group hidden">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <textarea name="sensory" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="medical" class="control-label mb-0"><strong>Medical</strong></label>
                                            <div class="mt-2 switchContainer d-flex flex-column justify-content-center align-items-center">
                                                <input type="checkbox" class="jp-tick" name="medCheck" value="1" />
                                            </div>
                                            <div id="med" class="mt-2 input-group hidden">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <textarea name="medical" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="other" class="control-label mb-0"><strong>Other (Please Specify)</strong></label>
                                            <div class="mt-2 switchContainer d-flex flex-column justify-content-center align-items-center">
                                                <input type="checkbox" class="jp-tick" name="othCheck" value="1" />
                                            </div>
                                            <div id="oth" class="mt-2 input-group hidden">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <textarea name="other" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            const checkbox = document.querySelector('input[name="comCheck"]');
                                            const othDiv = document.getElementById('com');

                                            checkbox.addEventListener('change', function() {
                                                if (checkbox.checked) {
                                                    othDiv.classList.remove('hidden');
                                                } else {
                                                    othDiv.classList.add('hidden');
                                                }
                                            });
                                        });
                                        document.addEventListener('DOMContentLoaded', function() {
                                            const checkbox = document.querySelector('input[name="cogCheck"]');
                                            const othDiv = document.getElementById('cog');

                                            checkbox.addEventListener('change', function() {
                                                if (checkbox.checked) {
                                                    othDiv.classList.remove('hidden');
                                                } else {
                                                    othDiv.classList.add('hidden');
                                                }
                                            });
                                        });
                                        document.addEventListener('DOMContentLoaded', function() {
                                            const checkbox = document.querySelector('input[name="socCheck"]');
                                            const othDiv = document.getElementById('soc');

                                            checkbox.addEventListener('change', function() {
                                                if (checkbox.checked) {
                                                    othDiv.classList.remove('hidden');
                                                } else {
                                                    othDiv.classList.add('hidden');
                                                }
                                            });
                                        });
                                        document.addEventListener('DOMContentLoaded', function() {
                                            const checkbox = document.querySelector('input[name="senCheck"]');
                                            const othDiv = document.getElementById('sen');

                                            checkbox.addEventListener('change', function() {
                                                if (checkbox.checked) {
                                                    othDiv.classList.remove('hidden');
                                                } else {
                                                    othDiv.classList.add('hidden');
                                                }
                                            });
                                        });
                                        document.addEventListener('DOMContentLoaded', function() {
                                            const checkbox = document.querySelector('input[name="medCheck"]');
                                            const othDiv = document.getElementById('med');

                                            checkbox.addEventListener('change', function() {
                                                if (checkbox.checked) {
                                                    othDiv.classList.remove('hidden');
                                                } else {
                                                    othDiv.classList.add('hidden');
                                                }
                                            });
                                        });
                                        document.addEventListener('DOMContentLoaded', function() {
                                            const checkbox = document.querySelector('input[name="othCheck"]');
                                            const othDiv = document.getElementById('oth');

                                            checkbox.addEventListener('change', function() {
                                                if (checkbox.checked) {
                                                    othDiv.classList.remove('hidden');
                                                } else {
                                                    othDiv.classList.add('hidden');
                                                }
                                            });
                                        });
                                    </script>

                                    <hr class="mt-2 mb-2">
                                    <h3><strong>Referral Information</strong></h3>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="status" class="control-label mb-0"><strong>Current Provision Status</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <textarea name="status" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="reason" class="control-label mb-0"><strong>Reason For Referral</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <textarea name="reason" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <label class="form-label"><strong>Upload Pupil Profile</strong></label>
                                            <input type="file" name="pupilProfileFile" class="dropify">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <label for="profile" class="control-label mb-0"><strong>Pupil Profile</strong></label>&nbsp;<a href="" title="Include the pupil's views, areas of enjoyment, strengths, interests, other agency involvement etc." onclick="return false"><i class="fas fa-info" style="color:blue;"></i></a>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <textarea name="profile" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="attainment" class="control-label mb-0"><strong>Current Attainment Levels</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <textarea name="attainment" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="additional" class="control-label mb-0"><strong>Additional Information</strong></label>&nbsp;<a href="" title="Any specific needs that need to be met e.g. relifious, ESOL, dietary needs, allergies, medication being taken etc." onclick="return false"><i class="fas fa-info" style="color:blue;"></i></a>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <textarea name="additional" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="consider" class="control-label mb-0"><strong>Specific Needs to be considered</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <textarea name="consider" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="risks" class="control-label mb-0"><strong>Risks to be considered</strong></label>&nbsp;<a href="" title="Examples of this could be; -Certain geographical areas YP cannot be taken -Specific learners they cannot be placed with -Ongoing criminal investigations or pending charges" onclick="return false"><i class="fas fa-info" style="color:blue;"></i></a>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <textarea name="risks" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="staff" class="control-label mb-0"><strong>Staffing Requests</strong></label>&nbsp;<a href="" title="Please detail whether the learner requires specialist 1:1 2:1 support or gender specific key workers" onclick="return false"><i class="fas fa-info" style="color:blue;"></i></a>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <textarea name="staff" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <hr class="mt-2 mb-2">
                                    <h3><strong>Provision Requested</strong></h3>
                                    <div class="form-group row mt-1">
                                        <div class="col-sm-6">
                                            <label for="district" class="control-label mb-0"><strong>Home District</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                                <input type="text" class="form-control" name="district" placeholder="Home District...">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="online" class="control-label mb-0"><strong>Suitable for online learning?</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clipboard-list"></i></span></div>
                                                <select name="online" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="1">Yes</option>
                                                    <option value="2">No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="access" class="control-label mb-0"><strong>Access to accredited qualifications?</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-car"></i></span></div>
                                                <select name="access" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="1">Yes</option>
                                                    <option value="2">No</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="startDate" class="control-label mb-0"><strong>Proposed Start Date</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clipboard-list"></i></span></div>
                                                <input type="date" class="form-control" name="startDate">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="endDate" class="control-label mb-0"><strong>Proposed End Date</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-car"></i></span></div>
                                                <input type="date" class="form-control" name="endDate">
                                            </div>
                                        </div>
                                    </div>
                                    <hr class="mt-2 mb-2">
                                    <h3><strong>Learning Hours</strong></h3>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="monday" class="control-label mb-0"><strong>Monday</strong></label>
                                            <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                                <input type="checkbox" class="jp-tick q1" name="monday" value="1" />
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="tuesday" class="control-label mb-0"><strong>Tuesday</strong></label>
                                            <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                                <input type="checkbox" class="jp-tick q1" name="tuesday" value="1" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="wednesday" class="control-label mb-0"><strong>Wednesday</strong></label>
                                            <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                                <input type="checkbox" class="jp-tick q1" name="wednesday" value="1" />
                                            </div>
                                        </div>
                                        <div class=" col-sm-6">
                                            <label for="thursday" class="control-label mb-0"><strong>Thursday</strong></label>
                                            <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                                <input type="checkbox" class="jp-tick q1" name="thursday" value="1" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="friday" class="control-label mb-0"><strong>Friday</strong></label>
                                            <div class="col-1 switchContainer d-flex flex-column justify-content-center align-items-center">
                                                <input type="checkbox" class="jp-tick q1" name="friday" value="1" />
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="total" class="control-label mb-0"><strong>Total Hours Contracted</strong></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-car"></i></span></div>
                                                <select name="total" class="form-control">
                                                    <option value="">--- Please Select ---</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                    <option value="6">6</option>
                                                    <option value="7">7</option>
                                                    <option value="8">8</option>
                                                    <option value="9">9</option>
                                                    <option value="10">10</option>
                                                    <option value="11">11</option>
                                                    <option value="12">12</option>
                                                    <option value="13">13</option>
                                                    <option value="14">14</option>
                                                    <option value="15">15</option>
                                                    <option value="16">16</option>
                                                    <option value="17">17</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- ADD COUNTER TO CHECK NO MORE THAN 16 HOURS TOTAL -->
                                    <hr class="mt-2 mb-2">
                                    <h3><strong>Delivery Information</strong></h3>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="barriers" class="control-label mb-0"><strong>Barriers to delivery</strong></label>&nbsp;<a href="" title="e.g. parental availability/work commitments at specific times and days" onclick="return false"><i class="fas fa-info" style="color:blue;"></i></a>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <textarea name="barriers" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="requirements" class="control-label mb-0"><strong>Additional Requirements</strong></label>&nbsp;<a href="" title="e.g. supporting EHCNA, EHCP, annual reviews, PEPs, CP, TAC, CiN Meetings." onclick="return false"><i class="fas fa-info" style="color:blue;"></i></a>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <textarea name="requirements" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <label for="transport" class="control-label mb-0"><strong>Transport Requirements</strong></label>&nbsp;<a href="" title="Does the learner require transport ot and from the provision? How does the learner currently travel to school/setting? Does the learner have experience using public transport or deos travel training need to be incorporated into the intervention to support independence?" onclick="return false"><i class="fas fa-info" style="color:blue;"></i></a>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar"></i></span></div>
                                                <textarea name="transport" rows="3" class="form-control" placeholder="Please give details here..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" name="submitForm" value="submitForm" class="btn btn-md btn-success mb-4">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>



        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>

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
    <!--morris JavaScript -->
    <script src="assets/node_modules/dropify/dist/js/dropify.min.js"></script>
    <script src="assets/node_modules/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>

    <script>
    $(document).ready(function() {
        $('#addSection').click(function(e) {
            e.preventDefault();
            //clone the form section
            var newSection = $('.form-section:last').clone();

            //increment name attributes by appending the count of current sections
            var index = $('.form-section').length; //this will get the number of current form-sections
            console.log(index);
            newSection.find('input').each(function() {

                $(this).val(''); //clear input values in the clone
            });

            //append the new section before the button
            newSection.insertBefore(this);
        });
    });
    $(function() {
        $('.dropify').dropify();

    });
    </script>
    <script>
        window.addEventListener("load", function() {
            window.cookieconsent.initialise({
                "palette": {
                    "popup": {
                        "background": "#f5f5f5"
                    },
                    "button": {
                        "background": "#302e47",
                        "text": "#ffffff"
                    }
                },
                "theme": "classic",
                "content": {
                    "dismiss": "Accept",
                    "link": "Privacy Policy",
                    "href": "privacy-policy"
                }
            })
        });
    </script>

    <script>
        $("[data-toggle=tooltip").tooltip();
    </script>

</body>

</html>