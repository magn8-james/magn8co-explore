<?php
include 'load.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
$id = isset($_GET['cid']) ? $_GET['cid'] : 0;

$cohort = $scdb->get_row("SELECT * FROM course_cohorts cc LEFT JOIN courses c ON cc.courseID = c.ID LEFT JOIN cohort_aims ca ON cc.ID = ca.cohortID LEFT JOIN accounts a ON a.ID = ca.tutorID LEFT JOIN our_aims oa ON oa.ID = ca.aimID WHERE ca.ID = $id", ARRAY_A);
$learners = [];
$learners = $scdb->get_results("SELECT * FROM learner_courses WHERE cohortID = '" . $cohort['cohortID'] . "' AND active = 1");
$tcid = $cohort['courseID'];
$message = $_GET['message'] ?: '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['takeRegister'] == 'takeRegister') {
    $unitType = $_POST['unitType'];
    header('Location: update-matrix.php?cid=' . $id . '&unitType=' . $unitType);
}
?>
<!DOCTYPE html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/magn8-favicon.png">
    <title>Demo | Expression of Interest | powered by magn8</title>
    <link href="dist/css/style.min.css" rel="stylesheet">
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
    <!--	<link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/3.2.4/css/fixedColumns.bootstrap.min.css">-->
</head>

<body>
    <?php get_topbar(); ?>
    <section id="eoi-hero">
        <h1 class="text-center">MARKING MATRIX</h1>
    </section>

    <section id="portal_dashboard">
        <div class="container-fluid">
            <div class="row page-titles">
                <div class="col-md-12 align-self-center text-center">
                    <div class="d-flex justify-content-center align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item"><a href="my-marking-matrices.php">My Marking Matrices</a></li>
                            <li class="breadcrumb-item active">Marking Matrix</li>
                        </ol>
                    </div>
                </div>
            </div>
            <form method="post">
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-6">
                                <h4 class="card-title section_title" style="margin-bottom:0px;">Edit Unit Progress</h4>
                            </div>
                            <div class="col-12 col-md-3">
                                <select name="unitType" class="form-control" required>
                                    <option value="" selected>--- select unit ---</option>
                                    <option value="First Day of Learning Question">First Day of Learning Question</option>
                                    <?php
                                    $i = 1;
                                    $units = $scdb->get_results("SELECT * FROM aim_titles WHERE aimID = '" . $cohort['aimID'] . "' ORDER BY position_order ASC");
                                    foreach ($units as $unit) { ?>
                                        <option value="<?php echo $unit->ID; ?>">Unit <?php echo $i; ?> - <?php echo $unit->aimTitle; ?></option>
                                    <?php $i++;
                                    } ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-3">
                                <button type="submit" name="takeRegister" value="takeRegister" class="btn btn-block btn-md btn-success">Update Progress</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <div class="row">
                <div class="col-12 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <?php if ($message) { ?>
                                <div class="more_bg">
                                    <?php echo $message; ?>
                                </div>
                            <?php } ?>
                            <div class="row" style="background: #edf1f5;padding: 10px;">
                                <div class="col-12 col-md-6">
                                    <h3><strong><?php echo $cohort['courseName']; ?></strong></h3>
                                    <p><?php echo $cohort['aimName'] . " - " . $cohort['aimRef']; ?><br><?php echo date('jS F Y', strtotime($cohort['start_date'])) . " - " . date('jS F Y', strtotime($cohort['end_date'])); ?></p>
                                </div>
                                <div class="col-12 col-md-6 text-right">
                                    <h3><strong>Key:</strong></h3>
                                    <table style="float:right;">
                                        <tr>
                                            <td style="background:#ceedd0;text-align:center;padding:5px 10px;min-width:150px;">Completed</td>
                                            <td style="background:#fceba6;text-align:center;padding:5px 10px;min-width:150px;">In Progress</td>
                                            <td style="background:#f6c9ce;text-align:center;padding:5px 10px;min-width:150px;">Not Started</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="table-responsive mt-40">
                                <table id="examples" class="table table-striped table-bordered nowrap" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th style="min-width:200px">Learner Name</th>
                                            <th style="min-width:200px">Contact Tel</th>
                                            <th style="min-width:200px">Email</th>
                                            <th style="max-width:280px;text-align:center;text-wrap:wrap;">First Day of Learning Question</th>
                                            <?php
                                            $i = 1;
                                            $fds = $scdb->get_results("SELECT * FROM aim_titles WHERE aimID = '" . $cohort['aimID'] . "' ORDER BY position_order ASC");
                                            foreach ($fds as $fd) { ?>
                                                <th style="max-width:280px;text-align:center;text-wrap:wrap;">Unit <?php echo $i; ?> - <?php echo $fd->aimTitle; ?></th>
                                            <?php $i++;
                                            } ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        foreach ($learners as $learner) {
                                            $ln = $scdb->get_results("SELECT * FROM leads WHERE ID = '" . $learner->learnerID . "'", ARRAY_A)[0];
                                        ?>
                                            <tr>
                                                <td><?php echo $ln['firstName'] . " " . $ln['lastName']; ?></td>
                                                <td><?php echo $ln['tel']; ?></td>
                                                <td><?php echo $ln['emailAddress']; ?></td>
                                                <?php
                                                $fdol = $scdb->get_var("SELECT COUNT(*) FROM cohort_marking_matrix WHERE cohortAimID = '" . $id . "' AND learnerID = '" . $ln['ID'] . "' AND fdol = '1'");
                                                $note = $scdb->get_results("SELECT * FROM cohort_marking_matrix WHERE cohortAimID = '" . $id . "' AND learnerID = '" . $ln['ID'] . "' AND fdol = '1' AND note != ''", ARRAY_A)[0];
                                                if ($fdol) {
                                                    $fdol_style = 'style="background:#ceedd0;text-align:center;padding:5px 10px;min-width:150px;"';
                                                    $fdol_prog = 'Completed';
                                                } else {
                                                    $fdol_style = 'style="background:#f6c9ce;text-align:center;padding:5px 10px;min-width:150px;"';
                                                    $fdol_prog = 'Not Started';
                                                }
                                                ?>
                                                <td <?php echo $fdol_style; ?>><?php echo $fdol_prog; ?><?php if ($note) { ?><a href="#" class="noteBtn<?php echo $note['ID']; ?>"><i class="fas fa-envelope ml-2"></i></a><?php } ?></td>
                                                <script>
                                                    $('.noteBtn<?php echo $note['ID']; ?>').on('click', function() {
                                                        $('.modal-body').load('noteDetails.php?id=<?php echo $note['ID']; ?>', function() {
                                                            $('#myModal').modal({
                                                                show: true
                                                            });
                                                        });
                                                    });
                                                </script>
                                                <?php
                                                $i = 1;
                                                $fds = $scdb->get_results("SELECT * FROM aim_titles WHERE aimID = '" . $cohort['aimID'] . "' ORDER BY position_order ASC");
                                                foreach ($fds as $fd) {
                                                    $unit = $scdb->get_results("SELECT * FROM cohort_marking_matrix WHERE cohortAimID = '" . $id . "' AND learnerID = '" . $ln['ID'] . "' AND aimTitleID = '" . $fd->ID . "'", ARRAY_A)[0];
                                                    $note = $scdb->get_results("SELECT * FROM cohort_marking_matrix WHERE cohortAimID = '" . $id . "' AND learnerID = '" . $ln['ID'] . "' AND aimTitleID = '" . $fd->ID . "' AND note != ''", ARRAY_A)[0];
                                                    if ($unit['progress'] == 'Completed') {
                                                        $unit_style = 'style="background:#ceedd0;text-align:center;padding:5px 10px;min-width:150px;"';
                                                        $unit_prog = 'Completed';
                                                    }
                                                    if ($unit['progress'] == 'In Progress') {
                                                        $unit_style = 'style="background:#fceba6;text-align:center;padding:5px 10px;min-width:150px;"';
                                                        $unit_prog = 'In Progress';
                                                    }
                                                    if (!$unit || $unit['progress'] == 'Not Started') {
                                                        $unit_style = 'style="background:#f6c9ce;text-align:center;padding:5px 10px;min-width:150px;"';
                                                        $unit_prog = 'Not Started';
                                                    } ?>
                                                    <td <?php echo $unit_style; ?>><?php echo $unit_prog; ?><?php if ($note) { ?><a href="#" class="noteBtn<?php echo $note['ID']; ?>"><i class="fas fa-envelope ml-2"></i><?php } ?></a></td>
                                                    <script>
                                                        $('.noteBtn<?php echo $note['ID']; ?>').on('click', function() {
                                                            $('.modal-body').load('noteDetails.php?id=<?php echo $note['ID']; ?>', function() {
                                                                $('#myModal').modal({
                                                                    show: true
                                                                });
                                                            });
                                                        });
                                                    </script>
                                                <?php } ?>

                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- Modal -->
    <div class="modal fade" id="myModal" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <!-- Modal content-->
            <div class="modal-content" style="max-width:70%;margin:auto;">
                <div class="modal-header">
                    <h4 class="modal-title">Progression Notes</h4>
                    <button type="button" class="close ml-3" data-dismiss="modal">&times;</button>

                </div>
                <div class="modal-body modal-back">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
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
            &copy; <?php echo date('Y'); ?> Demo | Web Portal | powered by magn8
        </div>
    </section>
    <script>
        AOS.init();
    </script>
    <!--
<script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>

<script src="dist/js/FixedColumns.js"></script>
<script>
    $(document).ready(function() {
    var table = $('#example').DataTable( {
        scrollY:        "300px",
        scrollX:        true,
        scrollCollapse: true,
        paging:         false,
        fixedColumns:   {
            leftColumns: 1
         }
    });
} );
</script>
-->
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <script>
        $(function() {
            $('#example').DataTable({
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