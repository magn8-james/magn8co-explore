<?php
session_start();

$_SESSION['st_array'] = $st_array;
$allLearners = $scdb->get_var("SELECT COUNT(*) FROM onboarding_contact_details WHERE leadID IN (" . $st_array . ")");
?>


<div class="row mt-4">
    <div class="col-12">
		
		<div class="dashcont mt-4">
					<div class="mt-5 text-center text-lg-left">
                        <h3 class="dashtitle"><strong>Funding Spend Report</strong></h3>
                    </div>
                    <div class="mt-3 row">
        <div class="col-12 col-md-4 text-center">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title" style="margin-bottom: 0;">Total Learners</h4>
                    <h2 class="dashval active" style="margin-bottom: 0;"><?php echo $allLearners; ?></h2>
                    <h4 class="card-title section_title" style="margin-bottom: 0;">Total Funding Spent</h4>
                    <h2 class="dashval" style="margin-bottom: 0;">&pound;<?php echo number_format($fundingSpent, 2); ?></h2>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 text-center">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title" style="margin-bottom: 0;">Total Quals Started</h4>
                    <h2 class="dashval" style="margin-bottom: 0;"><?php echo $totalQuals; ?></h2>
                    <h4 class="card-title section_title" style="margin-bottom: 0;">Total Completions</h4>
                    <h2 class="dashval" style="margin-bottom: 0;"><?php echo $totalCompletions; ?></h2>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 text-center">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title" style="margin-bottom: 0;">Male Learners</h4>
                    <h2 class="dashval active" style="margin-bottom: 0;"><?php echo $allMale; ?></span> <span class="small">(<?php echo number_format($allMalePerc, 2); ?>%)</span></h2>
                    <h4 class="card-title section_title" style="margin-bottom: 0;">Female Learners</h4>
                    <h2 class="dashval" style="margin-bottom: 0;"><?php echo $allFemale; ?></span> <span class="small">(<?php echo number_format($allFemalePerc, 2); ?>%)</span></h2>



                </div>
            </div>
        </div>
    </div>

                    <div class="form-group row mt-4">
        <div class="col-sm-3">
            <label for="viewTable" class="col-sm-12 control-label">View Learners by: </label>
            <div class="input-group">
                <div class="input-group-prepend"><span class="input-group-text"><i class="icon-user"></i></span></div>
                <select class="form-control" name="viewTale" id="viewTable">
                    <option value="" selected>--- please select ---</option>
                    <option value="1">Prior Attainment</option>
                    <option value="2">Ethnicity</option>
                    <option value="3">Disability</option>
                    <option value="4">Age</option>
                    <option value="5">Gender</option>
                </select>
                <script>
                    $("#viewTable").change(function() {
                        if ($(this).val() == 1) {
                            $("#lprior").removeClass('hidden');
                            $("#lethnic").addClass('hidden');
                            $("#ldisable").addClass('hidden');
                            $("#lage").addClass('hidden');
                            $("#lgender").addClass('hidden');
                        } else if ($(this).val() == 2) {
                            $("#lprior").addClass('hidden');
                            $("#lethnic").removeClass('hidden');
                            $("#ldisable").addClass('hidden');
                            $("#lage").addClass('hidden');
                            $("#lgender").addClass('hidden');
                        } else if ($(this).val() == 3) {
                            $("#lprior").addClass('hidden');
                            $("#lethnic").addClass('hidden');
                            $("#ldisable").removeClass('hidden');
                            $("#lage").addClass('hidden');
                            $("#lgender").addClass('hidden');
                        } else if ($(this).val() == 4) {
                            $("#lprior").addClass('hidden');
                            $("#lethnic").addClass('hidden');
                            $("#ldisable").addClass('hidden');
                            $("#lage").removeClass('hidden');
                            $("#lgender").addClass('hidden');
                        } else if ($(this).val() == 5) {
                            $("#lprior").addClass('hidden');
                            $("#lethnic").addClass('hidden');
                            $("#ldisable").addClass('hidden');
                            $("#lage").addClass('hidden');
                            $("#lgender").removeClass('hidden');
                        } else {
                            $("#lprior").addClass('hidden');
                            $("#lethnic").addClass('hidden');
                            $("#ldisable").addClass('hidden');
                            $("#lage").addClass('hidden');
                            $("#lgender").addClass('hidden');
                        }
                    });
                </script>
            </div>
        </div>
    </div>

    <div class="row mt-3 hidden" id="lprior">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title text-center">Learners by Prior Attainment</h4>
                    <div class="row align-items-center">
                        <div class="col-12">
                            <!--
							<h4 class="card-title section_title" style="margin-bottom: 0;">Declared Learning Difficulties</h4>									
                    		<h2 class="dashval" style="margin-bottom: 0;"><?php echo $allLLDD; ?></span> <span class="small">(<?php echo number_format($allLLDDPerc, 2); ?>%)</span></h2>
-->
                            <button id="download-prior" class="btn btn-success btn-md waves-effect waves-light ml-2">Download Table</button>
                            <table id="example_prior" class="table my-0 example_prior">
                                <thead style="background:#151d3f;">
                                    <th>&nbsp;</th>
                                    <th>Max Prior Attainment Level</th>
                                    <th class="text-center">Count</th>
                                    <th class="text-center">% of Learners</th>
                                </thead>
                                <tbody>
                                    <?php
                                    $dpas = $scdb->get_results("SELECT * FROM onboarding_prior_attainments WHERE leadID IN (" . $st_array . ") GROUP BY maxLevel");
                                    foreach ($dpas as $dpa) {
                                        $dlevel = $scdb->get_var("SELECT fe_display FROM ilr_PriorLevel WHERE code = '" . $dpa->maxLevel . "'");
                                        $dlcnt = $scdb->get_var("SELECT COUNT(DISTINCT(leadID)) FROM onboarding_prior_attainments WHERE leadID IN (" . $st_array . ") AND maxLevel = '" . $dpa->maxLevel . "'");
                                        if ($dlcnt >= 1) {
                                            if ($dpa->maxLevel == 1) {
                                                $dpacol = '#3dfbb2';
                                            }
                                            if ($dpa->maxLevel == 2) {
                                                $dpacol = '#8e367b';
                                            }
                                            if ($dpa->maxLevel == 3) {
                                                $dpacol = '#033f21';
                                            }
                                            if ($dpa->maxLevel == 4) {
                                                $dpacol = '#2A6478';
                                            }
                                            if ($dpa->maxLevel == 5) {
                                                $dpacol = '#6a2216';
                                            }
                                            if ($dpa->maxLevel == 6) {
                                                $dpacol = '#ff66cc';
                                            }
                                            if ($dpa->maxLevel == 7) {
                                                $dpacol = '#636a4d';
                                            }
                                            if ($dpa->maxLevel == 8) {
                                                $dpacol = '#6600ff';
                                            }
                                            if ($dpa->maxLevel == 9) {
                                                $dpacol = '#3399ff';
                                            }
                                            if ($dpa->maxLevel == 10) {
                                                $dpacol = '#ccff66';
                                            }
                                            if ($dpa->maxLevel == 97) {
                                                $dpacol = '#ff6666';
                                            }
                                            if ($dpa->maxLevel == 98) {
                                                $dpacol = '#ff9933';
                                            }
                                            if ($dpa->maxLevel == 99) {
                                                $dpacol = '#dbbda0';
                                            } 
                                            ?>
                                            <tr>
                                                <td style="background:<?php echo $dpacol; ?>">&nbsp;</td>
                                                <td style="font-weight:bold"><?php echo $dlevel; ?></td>
                                                <td style="font-weight:bold" class="text-center"><a href="view-learners-funder.php?prior=<?php echo urlencode($dpa->maxLevel) ?>"><?php echo $dlcnt; ?></a></td>
                                                <td style="font-weight:bold" class="text-center"><?php echo number_format(($dlcnt / $allLearners) * 100, 2); ?>%</td>
                                            </tr>
                                    <?php }
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3 hidden" id="lethnic">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title text-center">Learners by Ethnicity</h4>
                    <div class="row align-items-center">
                        <div class="col-12">
                            <button id="download-ethnic" class="btn btn-success btn-md waves-effect waves-light ml-2">Download Table</button>
                            <table id="example_ethnic" class="table my-0 example_ethnic">
                                <thead style="background:#151d3f;">
                                    <th>&nbsp;</th>
                                    <th>Ethicity</th>
                                    <th class="text-center">Count</th>
                                    <th class="text-center">% of Learners</th>
                                </thead>
                                <tbody>
                                    <?php
                                    $dpas = $scdb->get_results("SELECT * FROM ilr_ethnicity");
                                    foreach ($dpas as $dpa) {
                                        $dlevel = $dpa->fe_display;

                                        $dlcnt = $scdb->get_var("SELECT COUNT(*) FROM onboarding_equal_opportunities WHERE leadID IN (" . $st_array . ") AND ethnicity = '" . $dpa->code . "'");
                                        if ($dlcnt >= 1) {
                                            if ($dpa->code == 31) {
                                                $dccol = '#b22929';
                                            }
                                            if ($dpa->code == 32) {
                                                $dccol = '#8e367b';
                                            }
                                            if ($dpa->code == 33) {
                                                $dccol = '#033f21';
                                            }
                                            if ($dpa->code == 34) {
                                                $dccol = '#6a2216';
                                            }
                                            if ($dpa->code == 35) {
                                                $dccol = '#636a4d';
                                            }
                                            if ($dpa->code == 36) {
                                                $dccol = '#dbbda0';
                                            }
                                            if ($dpa->code == 37) {
                                                $dccol = '#60b0ac';
                                            }
                                            if ($dpa->code == 38) {
                                                $dccol = '#461753';
                                            }
                                            if ($dpa->code == 39) {
                                                $dccol = '#0c80b6';
                                            }
                                            if ($dpa->code == 40) {
                                                $dccol = '#f66e05';
                                            }
                                            if ($dpa->code == 41) {
                                                $dccol = '#48827d';
                                            }
                                            if ($dpa->code == 42) {
                                                $dccol = '#ad7eb1';
                                            }
                                            if ($dpa->code == 43) {
                                                $dccol = '#4bca38';
                                            }
                                            if ($dpa->code == 44) {
                                                $dccol = '#f4178c';
                                            }
                                            if ($dpa->code == 45) {
                                                $dccol = '#a5c80a';
                                            }
                                            if ($dpa->code == 46) {
                                                $dccol = '#902373';
                                            }
                                            if ($dpa->code == 47) {
                                                $dccol = '#415155';
                                            }
                                            if ($dpa->code == 98) {
                                                $dccol = '#6bcfd8';
                                            }
                                            if ($dpa->code == 99) {
                                                $dccol = '#eecc60';
                                            } ?>
                                            <tr>
                                                <td style="background:<?php echo $dccol; ?>">&nbsp;</td>
                                                <td style="font-weight:bold"><?php echo $dlevel; ?></td>
                                                <td style="font-weight:bold" class="text-center"><a href="view-learners-funder.php?ethnicity=<?php echo urlencode($dpa->code) ?>"><?php echo $dlcnt; ?></a></td>
                                                <td style="font-weight:bold" class="text-center"><?php echo number_format(($dlcnt / $allLearners) * 100, 2); ?>%</td>
                                            </tr>
                                    <?php }
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3 hidden" id="ldisable">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title text-center">Learners by Disability</h4>
                    <div class="row align-items-center">
                        <div class="col-12">
                            <button id="download-disable" class="btn btn-success btn-md waves-effect waves-light ml-2">Download Table</button>
                            <table id="example_disable" class="table my-0 example_disable">
                                <thead style="background:#151d3f;">
                                    <th>&nbsp;</th>
                                    <th>Disability</th>
                                    <th class="text-center">Count</th>
                                    <th class="text-center">% of Learners</th>
                                </thead>
                                <tbody>
                                    <?php
                                    $disability = $scdb->get_results("SELECT * FROM ilr_LDDCat");
                                    foreach ($disability as $dis) {
                                        $llddcnt = $scdb->get_var("SELECT COUNT(DISTINCT(leadID)) FROM onboarding_lldd_health WHERE leadID IN (" . $st_array . ") AND lldd = '" . $dis->code . "'");
                                        if ($llddcnt >= 1) {
                                            if ($dis->code == 1) {
                                                $discol = '#b22929';
                                            }
                                            if ($dis->code == 2) {
                                                $discol = '#1E2460';
                                            }
                                            if ($dis->code == 3) {
                                                $discol = '#8e367b';
                                            }
                                            if ($dis->code == 4) {
                                                $discol = '#3dfbb2';
                                            }
                                            if ($dis->code == 5) {
                                                $discol = '#9C9C9C';
                                            }
                                            if ($dis->code == 6) {
                                                $discol = '#033f21';
                                            }
                                            if ($dis->code == 7) {
                                                $discol = '#6a2216';
                                            }
                                            if ($dis->code == 8) {
                                                $discol = '#636a4d';
                                            }
                                            if ($dis->code == 9) {
                                                $discol = '#ff66cc';
                                            }
                                            if ($dis->code == 10) {
                                                $discol = '#6600ff';
                                            }
                                            if ($dis->code == 11) {
                                                $discol = '#3399ff';
                                            }
                                            if ($dis->code == 12) {
                                                $discol = '#ccff66';
                                            }
                                            if ($dis->code == 13) {
                                                $discol = '#ff6666';
                                            }
                                            if ($dis->code == 14) {
                                                $discol = '#ff9933';
                                            }
                                            if ($dis->code == 15) {
                                                $discol = '#ffff66';
                                            }
                                            if ($dis->code == 16) {
                                                $discol = '#00ffcc';
                                            }
                                            if ($dis->code == 17) {
                                                $discol = '#99ccff';
                                            }
                                            if ($dis->code == 18) {
                                                $discol = '#ffcc99';
                                            }
                                            if ($dis->code == 93) {
                                                $discol = '#660066';
                                            }
                                            if ($dis->code == 94) {
                                                $discol = '#993333';
                                            }
                                            if ($dis->code == 95) {
                                                $discol = '#006600';
                                            }
                                            if ($dis->code == 96) {
                                                $discol = '#009999';
                                            }
                                            if ($dis->code == 97) {
                                                $discol = '#cc99ff';
                                            }
                                            if ($dis->code == 98) {
                                                $discol = '#ccffff';
                                            }
                                            if ($dis->code == 99) {
                                                $discol = '#cc6699';
                                            }
                                    ?>
                                            <tr>
                                                <td style="background:<?php echo $discol; ?>"></td>
                                                <td style="font-weight:bold"><?php echo $dis->fe_display; ?></td>
                                                <td style="font-weight:bold" class="text-center"><a href="view-learners-funder.php?disability=<?php echo urlencode($dis->code) ?>"><?php echo $llddcnt; ?></a></td>
                                                <td style="font-weight:bold" class="text-center"><?php echo number_format(($llddcnt / $allLearners) * 100, 2); ?>%</td>
                                            </tr>
                                    <?php }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3 hidden" id="lage">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title text-center">Learners by Age</h4>
                    <div class="row align-items-center">
                        <div class="col-12">
                            <button id="download-age" class="btn btn-success btn-md waves-effect waves-light ml-2">Download Table</button>
                            <table id="example_age" class="table my-0 example_age">
                                <thead style="background:#151d3f;">
                                    <tr>
                                        <th>&nbsp;</th>
                                        <th>Age</th>
                                        <th class="text-center">Count</th>
                                        <th class="text-center">% of Learners</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $age_groups = [
                                        '19-23' => ['min' => 19, 'max' => 23, 'color' => '#b22929'],
                                        '24-49' => ['min' => 24, 'max' => 49, 'color' => '#8e367b'],
                                        '50+'   => ['min' => 50, 'max' => PHP_INT_MAX, 'color' => '#033f21']
                                    ];


                                    foreach ($age_groups as $age_range => $details) {
                                        $min_date = date('Y-m-d', strtotime('-' . $details['max'] . ' years'));
                                        $max_date = date('Y-m-d', strtotime('-' . $details['min'] . ' years'));

                                        if ($details['max'] == PHP_INT_MAX) {
                                            $query = "SELECT COUNT(*) FROM onboarding_contact_details WHERE dob <= '$max_date' AND leadID IN (" . $st_array . ")";
                                        } else {
                                            $query = "SELECT COUNT(*) FROM onboarding_contact_details WHERE dob BETWEEN '$min_date' AND '$max_date' AND leadID IN (" . $st_array . ")";
                                        }

                                        $dlcnt = $scdb->get_var($query);
                                        if ($dlcnt > 0) {
                                            $percentage = number_format(($dlcnt / $allLearners) * 100, 2);
                                    ?>
                                            <tr>
                                                <td style="background:<?php echo $details['color'] ?>">&nbsp;</td>
                                                <td style="font-weight:bold"><?php echo $age_range ?></td>
                                                <td style="font-weight:bold" class='text-center'><a href='view-learners-funder.php?age=<?php echo urlencode($age_range) ?>'><?php echo $dlcnt ?></a></td>
                                                <td style="font-weight:bold" class='text-center'><?php echo $percentage ?>%</td>
                                            </tr>
                                    <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-3 hidden" id="lgender">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title section_title text-center">Learners by Gender</h4>
                    <div class="row align-items-center">
                        <div class="col-12">
                            <button id="download-gender" class="btn btn-success btn-md waves-effect waves-light ml-2">Download Table</button>
                            <table id="example_gender" class="table my-0 example_gender">
                                <thead style="background:#151d3f;">
                                    <th>&nbsp;</th>
                                    <th>Gender</th>
                                    <th class="text-center">Count</th>
                                    <th class="text-center">% of Learners</th>
                                </thead>
                                <tbody>
                                    <?php
                                    $dpas = ['M', 'F', 'NA'];
                                    foreach ($dpas as $dpa) {
                                        if ($dpa == 'M') {
                                            $dlevel = "Male";
                                        } elseif ($dpa == 'F') {
                                            $dlevel = "Female";
                                        } else {
                                            $dlevel = "Not Specified";
                                        }

                                        $dlcnt = $scdb->get_var("SELECT COUNT(*) FROM onboarding_contact_details WHERE leadID IN (" . $st_array . ") AND gender = '" . $dpa . "'");
                                        if ($dlcnt >= 1) {
                                            if ($dpa == 'M') {
                                                $dccol = '#b22929';
                                            }
                                            if ($dpa == 'F') {
                                                $dccol = '#8e367b';
                                            }
                                            if ($dpa == 'NA') {
                                                $dccol = '#033f21';
                                            } ?>
                                            <tr>
                                                <td style="background:<?php echo $dccol; ?>">&nbsp;</td>
                                                <td style="font-weight:bold"><?php echo $dlevel; ?></td>
                                                <td style="font-weight:bold" class="text-center"><a href="view-learners-funder.php?gender=<?php echo urlencode($dpa) ?>"><?php echo $dlcnt; ?></a></td>
                                                <td style="font-weight:bold" class="text-center"><?php echo number_format(($dlcnt / $allLearners) * 100, 2); ?>%</td>
                                            </tr>
                                    <?php }
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
					
				</div>
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-beta4/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    function downloadTablePDF(tableID, fileName) {
        html2canvas(document.getElementById(tableID)).then(canvas => {
            const { jsPDF } = window.jspdf;
            const imgData = canvas.toDataURL("image/png");
            const pdf = new jsPDF("l", "mm", "a4");
            const imgWidth = 295;
            const pageHeight = 210;
            const imgHeight = canvas.height * imgWidth / canvas.width;
            let heightLeft = imgHeight;
            let position = 0;

            pdf.addImage(imgData, "PNG", 0, position, imgWidth, imgHeight);
            heightLeft -= pageHeight;

            while (heightLeft >= 0) {
                position -= pageHeight;
                pdf.addPage();
                pdf.addImage(imgData, "PNG", 0, position, imgWidth, imgHeight);
                heightLeft -= pageHeight;
            }

            pdf.save(fileName + ".pdf");
        });
    }

    document.getElementById("download-prior")?.addEventListener("click", () => downloadTablePDF("example_prior", "prior_attainment_data"));
    document.getElementById("download-ethnic")?.addEventListener("click", () => downloadTablePDF("example_ethnic", "ethnicity_data"));
    document.getElementById("download-disable")?.addEventListener("click", () => downloadTablePDF("example_disable", "disability_data"));
    document.getElementById("download-age")?.addEventListener("click", () => downloadTablePDF("example_age", "age_data"));
    document.getElementById("download-gender")?.addEventListener("click", () => downloadTablePDF("example_gender", "gender_data"));
});
</script>
