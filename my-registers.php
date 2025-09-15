<?php
include 'load.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
?>
<!DOCTYPE html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/magn8-favicon.png">
    <title>Netcom | Expression of Interest | powered by magn8</title>
    <link href="dist/css/style.min.css" rel="stylesheet">
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
</head>

<body>
    <?php get_topbar(); ?>
    <section id="eoi-hero">
        <h1 class="text-center">MY REGISTERS</h1>
    </section>

    <section id="portal_dashboard">
        <div class="container-fluid">
            <div class="row page-titles">
                <div class="col-md-12 align-self-center text-center">
                    <div class="d-flex justify-content-center align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item active">My Registers</li>
                        </ol>
                    </div>
                </div>
            </div>


            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Active Cohorts</h4>
                            <table id="active_cohorts" class="table display table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Cohort</th>
                                        <th>Source of Funding</th>
                                        <th>Aim Ref#</th>
                                        <th>Postcode</th>
                                        <th>Planned GLH</th>
                                        <th>Start</th>
                                        <th>End</th>
                                        <th>Learners</th>
                                        <th>Teams Link</th>
                                        <th>Tools</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $chts = $scdb->get_results("SELECT * FROM cohort_aims WHERE tutorID = '" . $auid . "'");
                                    foreach ($chts as $cht) {
                                        $plh = $cht->plh;
                                        $cid = $scdb->get_results("SELECT * FROM course_cohorts WHERE ID = '" . $cht->cohortID . "'", ARRAY_A)[0];
                                        $sof = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_SOF WHERE code = '" . $cid['sof'] . "'", ARRAY_A)[0];
                                        $aidc = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $cht->aimID . "'", ARRAY_A)[0];
                                        $aimref = $aidc['aimRef'];
                                        $learners = $scdb->get_var("SELECT COUNT(*) FROM learner_courses WHERE cohortID = '" . $cht->cohortID . "' AND active = 1");

                                        if ($cht->deliveryPostcode <= 97 && $cht->deliveryPostcode != 0) {
                                            $pc = $scdb->get_results("SELECT * FROM venues WHERE ID = '" . $cht->deliveryPostcode . "'", ARRAY_A)[0];
                                            $po = $pc['postcode'];
                                        } elseif ($cht->deliveryPostcode == 0) {
                                            $po = 'ZZ99 9ZZ';
                                        } else {
                                            $po = $ca->postcodeOther;
                                        }

                                        $start_date = date('d/m/Y', strtotime($cht->start_date));
                                        $end_date = date('d/m/Y', strtotime($cht->end_date));
                                        if ($cht->end_date >= date('Y-m-d')) { ?>
                                            <tr>
                                                <td><?php echo $cid['cohortNumber']; ?></td>
                                                <td><?php echo $sof['be_display']; ?></td>
                                                <td><?php echo $aimref; ?></td>
                                                <td><?php echo $po; ?></td>
                                                <td><?php echo $plh; ?></td>
                                                <td><?php echo $start_date; ?></td>
                                                <td><?php echo $end_date; ?></td>
                                                <td><?php echo $learners; ?></td>
                                                <td><?php echo $cht->meetingLink; ?></td>
                                                <td><a href="view-register.php?cid=<?php echo $cht->ID; ?>" title="View Register"><i class="fas fa-search fa-lg"></i></a></td>
                                            </tr>
                                    <?php }
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title section_title">Completed Cohorts</h4>
                            <table id="completed_cohorts" class="table display table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Cohort</th>
                                        <th>Source of Funding</th>
                                        <th>Aim Ref#</th>
                                        <th>Postcode</th>
                                        <th>Start</th>
                                        <th>End</th>
                                        <th>Learners</th>
                                        <th>Teams Link</th>
                                        <th>Tools</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $chts = $scdb->get_results("SELECT * FROM cohort_aims WHERE tutorID = '" . $auid . "'");
                                    foreach ($chts as $cht) {
                                        $cid = $scdb->get_results("SELECT * FROM course_cohorts WHERE ID = '" . $cht->cohortID . "'", ARRAY_A)[0];
                                        $sof = $scdb->get_results("SELECT * FROM ilr_LearnDelFAMType_SOF WHERE code = '" . $cid['sof'] . "'", ARRAY_A)[0];
                                        $aidc = $scdb->get_results("SELECT * FROM our_aims WHERE ID = '" . $cht->aimID . "'", ARRAY_A)[0];
                                        $aimref = $aidc['aimRef'];
                                        $learners = $scdb->get_var("SELECT COUNT(*) FROM learner_courses WHERE cohortID = '" . $cht->cohortID . "' AND active = 1");

                                        if ($cht->deliveryPostcode <= 97 && $cht->deliveryPostcode != 0) {
                                            $pc = $scdb->get_results("SELECT * FROM venues WHERE ID = '" . $cht->deliveryPostcode . "'", ARRAY_A)[0];
                                            $po = $pc['postcode'];
                                        } elseif ($cht->deliveryPostcode == 0) {
                                            $po = 'ZZ99 9ZZ';
                                        } else {
                                            $po = $ca->postcodeOther;
                                        }

                                        $start_date = date('d/m/Y', strtotime($cht->start_date));
                                        $end_date = date('d/m/Y', strtotime($cht->end_date));
                                        if ($cht->end_date < date('Y-m-d')) { ?>
                                            <tr>
                                                <td><?php echo $cid['cohortNumber']; ?></td>
                                                <td><?php echo $sof['be_display']; ?></td>
                                                <td><?php echo $aimref; ?></td>
                                                <td><?php echo $po; ?></td>
                                                <td><?php echo $start_date; ?></td>
                                                <td><?php echo $end_date; ?></td>
                                                <td><?php echo $learners; ?></td>
                                                <td><?php echo $cht->meetingLink; ?></td>
                                                <td><a href="view-register.php?cid=<?php echo $cht->ID; ?>" title="View Register"><i class="fas fa-search fa-lg"></i></a></td>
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
    </section>
    <section id="footer">
        <div class="container-fluid row">
            <div class="col-md-6 text-center text-md-left">
                <a href="#hero">
                    <img src="../assets/images/system-logo.jpg" style="max-width:140px;" alt="homepage">
                </a>
            </div>
            <div class="col-md-6 text-md-right text-center mt-5 mt-md-0">
                <label style="margin:0;">Socials.</label>
                <p class="mt-3"><a href="" target="_blank"><i class="fab fa-twitter fa-lg"></i></a><a href="" target="_blank"><i class="fab fa-facebook fa-lg ml-3"></i></a><a href="" target="_blank"><i class="fab fa-linkedin fa-lg ml-3"></i></a></p>
            </div>
        </div>
        <div class="col-12 mt-4 text-center mb-2">
            &copy; <?php echo date('Y'); ?> Netcom | Web Portal | powered by magn8
        </div>
    </section>
    <script>
        AOS.init();
    </script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script>
        $(function() {
            $('#active_cohorts').DataTable({
                "order": [
                    [0, 'asc']
                ],

                "displayLength": 25
            });
        });
        $(function() {
            $('#completed_cohorts').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25
            });
        });
    </script>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>

<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/cookieconsent@3/build/cookieconsent.min.css" />
<script src="https://cdn.jsdelivr.net/npm/cookieconsent@3/build/cookieconsent.min.js" data-cfasync="false"></script>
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

</html>
</body>