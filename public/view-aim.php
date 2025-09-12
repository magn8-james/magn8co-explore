<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';

$aid = isset($_GET['aid']) ? $_GET['aid'] : '';
$aim = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $aid . "'", ARRAY_A)[0];
if ($aim['milestone'] == 1) {
    $milestone = 'Yes';
} else {
    $milestone = 'No';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['add_aut'] == 'add_aut') {
    $pos = $scdb->get_results("SELECT * FROM aim_titles WHERE aimID = '" . $aid . "' ORDER BY ID DESC", ARRAY_A)[0];
    if (!$pos) {
        $po = 1;
    } else {
        $po = $pos['position_order'] + 1;
    }

    $unitDesc = isset($_POST['unitDesc']) ? addslashes($_POST['unitDesc']) : "";

    $inserted = $scdb->insert(
        'aim_titles',
        [
            'aimID' => $aid,
            'aimTitle' => $_POST['unit_title'],
            'description' => $unitDesc,
            'position_order' => $po
        ]
    );
}
get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <link href="https://services.postcodeanywhere.co.uk/css/address-3.40.min.css" rel="stylesheet" type="text/css" />
    <script src="https://services.postcodeanywhere.co.uk/js/address-3.40.min.js" type="text/javascript"></script>
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">View Aim</p>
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
                    <div class="col-md-7 align-self-center">
                        <h3 class="text-themecolor w600"><?php echo $aim['aimName']; ?></h3>
                    </div>
                    <div class="col-md-5 align-self-center text-right">
                        <div class="d-flex justify-content-end align-items-center">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="our-aims.php">System Aims</a></li>
                                <li class="breadcrumb-item active">View Aim</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Learning Aim Details</h4>
                                <?php
                                $aimType = $scdb->get_var("SELECT be_display FROM ilr_AimType WHERE code = '" . $aim['aimType'] . "';");
                                $progType = $scdb->get_var("SELECT be_display FROM ilr_ProgType WHERE code = '" . $aim['progType'] . "';");
                                $fundModel = $scdb->get_var("SELECT be_display FROM ilr_FundModel WHERE code = '" . $aim['fundModel'] . "';");
                                $sof = $scdb->get_col("SELECT be_display FROM ilr_LearnDelFAMType_SOF lookup LEFT JOIN our_aims_funding_sources oafs ON oafs.fundingSourceID = lookup.code WHERE oafs.ourAimID = '" . $aim['ID'] . "';");
                                ?>
                                <div class="row my-2">
                                    <div class="col-sm-6 d-flex flex-column justify-content-center">
                                        <strong>Aim Reference:</strong>
                                    </div>
                                    <div class="col-sm-6 d-flex flex-column justify-content-center text-right">
                                        <?php echo $aim['aimRef']; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row my-2">
                                    <div class="col-sm-6 d-flex flex-column justify-content-center">
                                        <strong>Aim Type:</strong>
                                    </div>
                                    <div class="col-sm-6 d-flex flex-column justify-content-center text-right">
                                        <?php echo $aimType; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row my-2">
                                    <div class="col-sm-6 d-flex flex-column justify-content-center">
                                        <strong>Programme Type:</strong>
                                    </div>
                                    <div class="col-sm-6 d-flex flex-column justify-content-center text-right">
                                        <?php echo $progType; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row my-2">
                                    <div class="col-sm-6 d-flex flex-column justify-content-center">
                                        <strong>Funding Model:</strong>
                                    </div>
                                    <div class="col-sm-6 d-flex flex-column justify-content-center text-right">
                                        <?php echo $fundModel; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row my-2">
                                    <div class="col-sm-6 d-flex flex-column justify-content-center">
                                        <strong>Milestone Aim:</strong>
                                    </div>
                                    <div class="col-sm-6 d-flex flex-column justify-content-center text-right">
                                        <?php echo $milestone; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row my-2">
                                    <div class="col-sm-6 d-flex flex-column justify-content-center">
                                        <strong>Aim Provider Monitoring Fields:</strong>
                                    </div>
                                    <div class="col-sm-6 d-flex flex-column justify-content-center text-right">
                                        <?php echo $aim['apmFields'] == "Y" ? "Yes" : "No"; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="mt-2">
                                    <a href="edit-aim.php?aid=<?php echo $aid; ?>">
                                        <button type="button" class="btn btn-md btn-info waves-effect waves-light">Edit Details</button>
                                    </a>
                                    <a href="duplicate-aim.php?aid=<?php echo $aid; ?>">
                                        <button type="button" class="btn btn-md btn-danger waves-effect waves-light">Duplicate Aim</button>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Funding</h4>
                                <p class="mt-2">
                                    <strong>Source of Funding: </strong><br><?php echo join(',<br>', $sof); ?>
                                </p>

                                <hr class="my-0">
                                <div class="row my-2">
                                    <div class="col-sm-8 d-flex flex-column justify-content-center">
                                        <strong>Funding Value:</strong>
                                    </div>
                                    <div class="col-sm-4 d-flex flex-column justify-content-center text-right">
                                        <?php echo $aim['aimRef']; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row my-2">
                                    <div class="col-sm-8 d-flex flex-column justify-content-center">
                                        <strong>Guided Learning Hours:</strong>
                                    </div>
                                    <div class="col-sm-4 d-flex flex-column justify-content-center text-right">
                                        <?php echo $aim['glh'] ?: 'Not Provided'; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row my-2">
                                    <div class="col-sm-8 d-flex flex-column justify-content-center">
                                        <strong>Minimum Ofqual guided learning hours:</strong>
                                    </div>
                                    <div class="col-sm-4 d-flex flex-column justify-content-center text-right">
                                        <?php echo $aim['min_glh'] ?: 'Not Provided'; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row my-2">
                                    <div class="col-sm-8 d-flex flex-column justify-content-center">
                                        <strong>Maximum Ofqual guided learning hours:</strong>
                                    </div>
                                    <div class="col-sm-4 d-flex flex-column justify-content-center text-right">
                                        <?php echo $aim['max_glh'] ?: 'Not Provided'; ?>
                                    </div>
                                </div>
                                <hr class="my-0">
                            </div>
                        </div>


                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Aim FAM Types</h4>
                                <?php

                                $setAimFamTypes = $scdb->get_results("
                                     SELECT * 
                                     FROM learner_learningDeliveryFAM 
                                     WHERE aimID = '" . $aid . "' 
                                     AND (learnerID IS NULL OR learnerID = '0') 
                                     AND famLOC = '1'
                                     ");


                                $varcharFamTypes = array('DAM', 'LDM');
                                $famGroups = array();


                                foreach ($setAimFamTypes as $aimfam) {
                                    $famType = $aimfam->famType;
                                    $famCode = $aimfam->famCode;

                                    if (in_array($famType, $varcharFamTypes)) {
                                        $famCode = str_pad($famCode, 3, '0', STR_PAD_LEFT);
                                    } else {
                                        $famCode = intval($famCode);
                                    }

                                    if (!isset($famGroups[$famType])) {
                                        $famGroups[$famType] = array();
                                    }

                                    $famGroups[$famType][] = $famCode;
                                }

                                if (!empty($setAimFamTypes)) {

                                    echo '<div class="aim-deets">';

                                    //collapsible header
                                    echo '<div class="form-group row mt-2 mb-1">';
                                    echo '<div class="col-sm-12">';
                                    echo '<div class="card border-0 shadow-sm">';
                                    echo '<div class="card-header bg-white" style="cursor: pointer;" data-toggle="collapse" data-target="#famTypesContent_' . $aid . '">';
                                    echo '<h5 class="mb-0 d-flex justify-content-between align-items-center">';
                                    echo '<span style="color: #2c3e50;">Click To View Aim FAM Types</span>';
                                    echo '<i class="fas fa-chevron-down text-muted"></i>';
                                    echo '</h5>';
                                    echo '</div>';

                                    //collapsible content
                                    echo '<div id="famTypesContent_' . $aid . '" class="collapse">';
                                    echo '<div class="card-body p-0">';

                                    foreach ($famGroups as $famType => $famCodes) {

                                        echo "<div class='border-bottom'>";
                                        echo "<div class='p-3' style='background-color: #f8f9fa;'>";
                                        echo "<h6 class='mb-0 font-weight-bold' style='color: #2c3e50;'>FAM Type: $famType</h6>";
                                        echo "</div>";
                                        echo "<div class='p-3'>";
                                        echo "<ul class='list-unstyled mb-0'>";

                                        $tableName = "ilr_LearnDelFAMType_" . $scdb->escape($famType);
                                        $tableExists = $scdb->get_var("SHOW TABLES LIKE '$tableName'");

                                        if ($tableExists) {
                                            $isVarcharType = in_array($famType, $varcharFamTypes);

                                            $escapedFamCodes = array();
                                            foreach ($famCodes as $code) {
                                                if ($isVarcharType) {
                                                    $escapedFamCodes[] = "'" . $scdb->escape($code) . "'";
                                                } else {
                                                    $escapedFamCodes[] = intval($code);
                                                }
                                            }

                                            $codesList = implode(',', $escapedFamCodes);
                                            $query = "SELECT code, be_display FROM $tableName WHERE code IN ($codesList)";
                                            $famDisplays = $scdb->get_results($query);

                                            //var_dump($famDisplays);

                                            foreach ($famCodes as $famCode) {
                                                $displayCode = $famCode;
                                                $be_display = 'Unknown Code';

                                                foreach ($famDisplays as $display) {
                                                    $dbCode = $isVarcharType ? $display->code : intval($display->code);
                                                    $compareCode = $isVarcharType ? $famCode : intval($famCode);

                                                    if ($dbCode == $compareCode) {
                                                        $be_display = $display->be_display;
                                                        break;
                                                    }
                                                }

                                                // Styled list items
                                                echo "<li class='py-2'>";
                                                echo "<div class='d-flex align-items-start'>";
                                                echo "<span class='badge badge-light mr-2 pt-1' style='min-width: 40px; '>{$displayCode}</span>";
                                                echo "<span>{$be_display}</span>";
                                                echo "</div>";
                                                echo "</li>";
                                            }
                                        } else {
                                            echo "<li class='py-2 text-muted'>Table for FAM Type $famType does not exist.</li>";
                                        }

                                        echo "</ul>";
                                        echo "</div>"; //end of content padding
                                        echo "</div>"; //end of FAM Type section
                                    }

                                    echo '</div>'; //card-body
                                    echo '</div>'; //collapse
                                    echo '</div>'; //card
                                    echo '</div></div></div>';
                                }
                                ?>


                                <style>
                                    .aim-deets .card {
                                        border-radius: 0.5rem;
                                        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
                                    }

                                    .aim-deets .card-header {
                                        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
                                        transition: background-color 0.2s ease;
                                    }

                                    .aim-deets .card-header:hover {
                                        background-color: #f8f9fa !important;
                                    }

                                    .aim-deets .fam-type-section {
                                        transition: all 0.2s ease;
                                    }

                                    .aim-deets .fam-type-section:hover {
                                        background-color: #f8f9fa;
                                    }

                                    .aim-deets .fam-item {
                                        transition: all 0.2s ease;
                                        margin: 4px 0;
                                    }

                                    .aim-deets .fam-item:hover {
                                        background-color: #f8f9fa;
                                        transform: translateX(5px);
                                    }

                                    .aim-deets .badge {
                                        font-family: monospace;
                                        font-size: 0.9rem;
                                        transition: all 0.2s ease;
                                    }

                                    .aim-deets .badge {
                                        background-color: #211047;
                                        color: white;
                                    }

                                    .aim-deets .fam-item:hover .badge {
                                        transform: scale(1.05);
                                    }

                                    .aim-deets .fam-description {
                                        color: #2c3e50;
                                        font-size: 0.95rem;
                                    }

                                    .aim-deets .text-primary {
                                        color: #1a73e8 !important;
                                    }

                                    .aim-deets .badge-primary {
                                        background-color: #1a73e8;
                                    }
                                </style>

                                <script>
                                    $(document).ready(function() {
                                        // Handle collapse toggle for specific aim ID
                                        $('[data-target="#famTypesContent_<?php echo $aid; ?>"]').on('click', function() {
                                            $(this).find('i.fas').toggleClass('fa-chevron-down fa-chevron-up');
                                        });
                                    });
                                </script>

                            </div>

                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Aim Units</h4>
                                <?php
                                $aimTitles = $scdb->get_results("SELECT * FROM aim_titles WHERE aimID = '" . $aid . "' ORDER BY position_order ASC");
                                if (!$aimTitles) {
                                    echo "<p class='mt-3'>No unit titles have been added for this aim.";
                                } else {
                                ?>
                                    <table class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Unit #</th>
                                                <th>Title</th>
                                                <th>Description</th>
                                                <th>&nbsp;</th>
                                            </tr>
                                        </thead>
                                        <tbody class="row_position">
                                            <?php
                                            foreach ($aimTitles as $aimTitle) {
                                            ?>
                                                <tr id="<?php echo $aimTitle->ID; ?>">
                                                    <td><?php echo $aimTitle->position_order; ?></td>
                                                    <td><?php echo $aimTitle->aimTitle; ?></td>
                                                    <td><?php echo $aimTitle->description; ?></td>
                                                    <td><a data-href="del-aim-title.php?tid=<?php echo $aimTitle->ID; ?>&aid=<?php echo $aid; ?>" title="delete title" class="delete" style="cursor: pointer"><i class="fa fa-trash-alt fa-lg ml-2" style="color:red;"></i></a></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card bg-dark">
                            <div class="card-body">
                                <h4 class="card-title section_title">Information</h4>
                                <p>Here are the Learning Aim details and Aim Units which have been added.</p>
                                <p>The Aim Units will used to create on Online Skills Scan document for this Aim. To add an Aim Unit, use the form below, you can then drag and drop the aim into the correct order within the displayed table.</p>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Add an Aim Unit</h4>
                                <form method="post">
                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <label for="unit_title" class="col-sm-12 control-label">Title</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                                <input type="text" class="form-control" name="unit_title" placeholder="Unit Title" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <label for="unitDesc" class="col-sm-12 control-label">Description</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-clipboard-list"></i></span></div>
                                                <textarea name="unitDesc" class="form-control" rows="3" placeholder="Description of learning to be delivered..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" name="add_aut" value="add_aut" class="btn btn-info btn-lg waves-effect waves-light mt-3">Add Unit</button>
                                </form>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script type="text/javascript">
        $(".row_position").sortable({
            delay: 150,
            stop: function() {
                var selectedData = new Array();
                $('.row_position>tr').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                updateOrder(selectedData);
            }
        });

        function updateOrder(data) {
            $.ajax({
                url: "aim_title_position.php",
                type: 'post',
                data: {
                    position: data
                },
                success: function(data) {
                    //toastr.success('Your Change Successfully Saved.');
                }
            })
        }

        $('.delete').on('click', function() {
            let response = confirm("Are you sure you want to delete this?");

            if (response) {
                window.location.href = $(this).data('href');
            }
        });
    </script>



    <style>
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
            background: #ffffff;
        }

        .card-header {
            background-color: #0d80c1;
            color: white;
            border-top-left-radius: 8px !important;
            border-top-right-radius: 8px !important;
            border-bottom: 0;
            padding: 1rem 1.25rem;
        }

        .card-header h5 {
            font-weight: 700;
            margin-bottom: 0;
            font-size: 1.1rem;
            line-height: 1.4;
        }

        .card-body {
            padding: 1.5rem;
            background-color: #ffffff;
            border-bottom-left-radius: 8px;
            border-bottom-right-radius: 8px;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group label {
            font-weight: normal;
            color: #212529;
            margin-bottom: 0.5rem;
            line-height: 1.5;
        }


        .form-control {
            background-color: #f8f9fa;
            border: 1px solid #ced4da;
            border-radius: 4px;
            padding: 0.5rem 0.75rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .form-control:focus {
            border-color: #6a0dad;
            /* Purple border color */
            box-shadow: 0 0 0 0.2rem rgba(106, 13, 173, 0.25);
            /* Purple box-shadow */
        }



        .form-check-input[type="radio"],
        .form-check-input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin: 0;
            margin-right: 0.35rem;
            border: 1px solid #ced4da;
            border-radius: 3px !important;
            cursor: pointer;
            position: relative;
            top: 0;
            appearance: none;
            -webkit-appearance: none;
            background-color: #fff;
        }

        .form-check-input[type="radio"]:checked,
        .form-check-input[type="checkbox"]:checked {
            background-color: #6244a6;
            border-color: #6a0dad;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='M6 10l3 3l6-6'/%3e%3c/svg%3e");
            background-position: center;
            background-repeat: no-repeat;
            background-size: 14px;
        }

        .form-check-input[type="radio"]:hover,
        .form-check-input[type="checkbox"]:hover {
            border-color: #6a0dad;
        }

        .form-check-input[type="radio"]:focus,
        .form-check-input[type="checkbox"]:focus {
            border-color: #6a0dad;
            box-shadow: 0 0 0 0.2rem rgba(106, 13, 173, 0.25);
            outline: none;
        }

        .form-check {
            display: inline-flex;
            align-items: center;
            margin: 0;
            padding: 0;
            min-height: auto;
        }

        .form-check-label {
            font-size: 1rem;
            margin: 0;
            padding: 0;
            cursor: pointer;
            color: #495057;
            font-weight: normal;
        }


        .checkbox-group,
        .d-flex.gap-3 {
            display: flex !important;
            gap: 3rem !important;
            margin: 0.75rem 0;
            align-items: center;
            flex-wrap: nowrap;
        }


        .btn-success {
            background-color: #211047;
            border-color: #0d80c1;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            box-shadow: 0 2px 4px rgba(13, 128, 193, 0.2);
        }

        .btn-success:hover {
            background-color: #6244a6;
            border-color: #0b6da3;
            box-shadow: 0 4px 6px rgba(13, 128, 193, 0.3);
        }


        .input-group-prepend .input-group-text {
            background-color: #f8f9fa;
            border-color: #dee2e6;
        }


        .text-muted {
            color: #6c757d !important;
            font-size: 0.9rem;
            margin-left: 0.5rem;
        }


        input[type="date"].form-control {
            padding: 0.375rem 0.75rem;
            height: calc(1.5em + 0.75rem + 2px);
        }


        .form-control-light {
            background-color: #e9ecef;
        }


        .row {
            margin-top: 0.5rem;
        }

        .input-group-custom {
            display: flex;
            flex-direction: column;
        }


        .gx-4 {
            --bs-gutter-x: 2rem;
        }
    </style>



</body>




</html>