<?php
include 'load.php';
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
$id = isset($_GET['cid']) ? $_GET['cid'] : 0;
$unitType = isset($_GET['unitType']) ? $_GET['unitType'] : '';
if ($unitType == 'First Day of Learning Question') {
    $unitTitle = 'First Day of Learning Question';
    $unitID = 0;
} else {
    $aim = $scdb->get_results("SELECT * FROM aim_titles WHERE ID = '" . $unitType . "'", ARRAY_A)[0];
    $unitTitle = $aim['aimTitle'];
    $unitID = $unitType;
}
$cohort = $scdb->get_row("SELECT * FROM course_cohorts cc LEFT JOIN courses c ON cc.courseID = c.ID LEFT JOIN cohort_aims ca ON cc.ID = ca.cohortID LEFT JOIN accounts a ON a.ID = ca.tutorID LEFT JOIN our_aims oa ON oa.ID = ca.aimID WHERE ca.ID = $id", ARRAY_A);
$learners = [];
$learners = $scdb->get_results("SELECT * FROM learner_courses WHERE cohortID = '" . $cohort['cohortID'] . "' AND active = 1");
$learnerCnt = $scdb->get_var("SELECT COUNT(*) FROM learner_courses WHERE cohortID = '" . $cohort['cohortID'] . "' AND active = 1");
$tcid = $cohort['courseID'];
$message = $_GET['message'] ?: '';

//if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['addRegister'] == 'addRegister') {
//	for($i = 1; $i<=$learnerCnt; $i++){
//		$learnerID = $_POST['learnerID_'.$i];	
//		$attended = $_POST['attended_'.$i];
//		$inserted = $scdb->insert('cohort_aim_register',['cohortAimID' => $id, 'learnerID' => $learnerID, 'sessionType' => $sessionType, 'regDate' => $regDate, 'attended' => $attended]);
//	}
//	header('Location: view-register.php?cid='.$id);
//}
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
</head>

<body>
    <?php get_topbar(); ?>
    <section id="eoi-hero">
        <h1 class="text-center">UPDATE MATRIX</h1>
    </section>

    <section id="portal_dashboard">
        <div class="container-fluid">
            <div class="row page-titles">
                <div class="col-md-12 align-self-center text-center">
                    <div class="d-flex justify-content-center align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item"><a href="my-marking-matrices.php">My Matrices</a></li>
                            <li class="breadcrumb-item"><a href="view-marking-matrix.php?cid=<?php echo $id; ?>">View Matrix</a></li>
                            <li class="breadcrumb-item active">Update Matrix</li>
                        </ol>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-12 col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <?php if ($message) { ?>
                                <div class="more_bg">
                                    <?php echo $message; ?>
                                </div>
                            <?php } ?>
                            <div class="row" style="background: #edf1f5;padding: 10px; margin-top: 15px;">
                                <div class="col-12 col-md-6">
                                    <h3><strong><?php echo $cohort['courseName']; ?></strong></h3>
                                    <p><?php echo $cohort['aimName'] . " - " . $cohort['aimRef']; ?><br><strong>Unit Title: </strong><?php echo $unitTitle; ?></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <h3><strong>Key:</strong></h3>
                                    <table>
                                        <tr>
                                            <td style="background:#ceedd0;text-align:center;padding:5px 10px;min-width:150px;">Completed</td>
                                            <td style="background:#fceba6;text-align:center;padding:5px 10px;min-width:150px;">In Progress</td>
                                            <td style="background:#f6c9ce;text-align:center;padding:5px 10px;min-width:150px;">Not Started</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="table-responsive mt-40">
                                <form method="post">
                                    <table id="example" class="table display table-bordered table-striped mt-3">
                                        <thead>
                                            <tr>
                                                <th>Learner Name</th>
                                                <th>Tel</th>
                                                <th>Email</th>
                                                <th>Progress Status</th>
                                                <th class="text-center">Tools</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <?php
                                            $i = 1;
                                            foreach ($learners as $learner) {
                                                $ln = $scdb->get_results("SELECT * FROM leads WHERE ID = '" . $learner->learnerID . "'", ARRAY_A)[0];
                                            ?>
                                                <tr valign="middle">
                                                    <td><?php echo $ln['firstName'] . " " . $ln['lastName']; ?> <input type="hidden" name="learnerID_<?php echo $i; ?>" value="<?php echo $ln['ID']; ?>" </td>
                                                    <td><?php echo $ln['tel']; ?></td>
                                                    <td><?php echo $ln['emailAddress']; ?></td>
                                                    <?php
                                                    if ($unitID == 0) {
                                                        $regCheck = $scdb->get_results("SELECT * FROM cohort_marking_matrix WHERE cohortAimID = '" . $id . "' AND learnerID = '" . $ln['ID'] . "' AND fdol = '1'", ARRAY_A)[0];
                                                        $note = $scdb->get_results("SELECT * FROM cohort_marking_matrix WHERE cohortAimID = '" . $id . "' AND learnerID = '" . $ln['ID'] . "' AND fdol = '1' AND note != ''", ARRAY_A)[0];
                                                        if (!$regCheck) {
                                                            $prog_style = 'style="background:#f6c9ce;text-align:center;"';
                                                            $progress = 'Not Started';
                                                        } else {
                                                            $prog_style = 'style="background:#ceedd0;text-align:center;"';
                                                            $progress = 'Completed';
                                                        } ?>
                                                        <td <?php echo $prog_style; ?>><?php echo $progress; ?><?php if ($note) { ?><i class="fas fa-envelope ml-2"></i><?php } ?></td>
                                                    <?php
                                                    } else {
                                                        $regCheck = $scdb->get_results("SELECT * FROM cohort_marking_matrix WHERE cohortAimID = '" . $id . "' AND learnerID = '" . $ln['ID'] . "' AND aimTitleID = '" . $unitID . "'", ARRAY_A)[0];
                                                        $note = $scdb->get_results("SELECT * FROM cohort_marking_matrix WHERE cohortAimID = '" . $id . "' AND learnerID = '" . $ln['ID'] . "' AND aimTitleID = '" . $unitID . "' AND note != ''", ARRAY_A)[0];
                                                        if (!$regCheck) {
                                                            $prog_style = 'style="background:#f6c9ce;text-align:center;"';
                                                            $progress = 'Not Started';
                                                        } elseif ($regCheck['progress'] == 'Completed') {
                                                            $prog_style = 'style="background:#ceedd0;text-align:center;"';
                                                            $progress = 'Completed';
                                                        } elseif ($regCheck['progress'] == 'In Progress') {
                                                            $prog_style = 'style="background:#fceba6;text-align:center;"';
                                                            $progress = 'In Progress';
                                                        } ?>
                                                        <td <?php echo $prog_style; ?>><?php echo $progress; ?><?php if ($note) { ?><i class="fas fa-envelope ml-2"></i><?php } ?></td>
                                                    <?php } ?>

                                                    <?php
                                                    if ($unitID == 0) {
                                                        $check = $scdb->get_var("SELECT COUNT(*) FROM cohort_marking_matrix WHERE cohortAimID = '" . $id . "' AND learnerID = '" . $ln['ID'] . "' AND fdol = '1'");
                                                    } else {
                                                        $check = $scdb->get_var("SELECT COUNT(*) FROM cohort_marking_matrix WHERE cohortAimID = '" . $id . "' AND learnerID = '" . $ln['ID'] . "' AND aimTitleID = '" . $unitID . "'");
                                                    } ?>

                                                    <td class="text-center">
                                                        <?php if (!$check) { ?>
                                                            <a href="completedMatrix.php?lid=<?php echo $ln['ID']; ?>&id=<?php echo $id; ?>&unitType=<?php echo $unitType; ?>">
                                                                <button type="button" class="btn btn-sm btn-success">Completed</button>
                                                            </a>
                                                            <?php if ($unitID != 0) { ?>
                                                                <a href="progressMatrix.php?lid=<?php echo $ln['ID']; ?>&id=<?php echo $id; ?>&unitType=<?php echo $unitType; ?>">
                                                                    <button type="button" class="btn btn-sm btn-info">In Progress</button>
                                                                </a>
                                                            <?php } ?>

                                                            <a href="removeMatrix.php?lid=<?php echo $ln['ID']; ?>&id=<?php echo $id; ?>&unitType=<?php echo $unitType; ?>">
                                                                <button type="button" class="btn btn-sm btn-danger">Not Started</button>
                                                            </a>
                                                        <?php } else { ?>
                                                            <a href="changeMatrix.php?lid=<?php echo $ln['ID']; ?>&id=<?php echo $id; ?>&unitType=<?php echo $unitType; ?>">
                                                                <button type="button" class="btn btn-sm btn-info">change</button>
                                                            </a>
                                                        <?php } ?>
                                                        <a href="#" class="noteBtn<?php echo $ln['ID']; ?>">
                                                            <button type="button" class="btn btn-sm btn-primary">Add Note</button>
                                                        </a>
                                                    </td>
                                                    <script>
                                                        $('.noteBtn<?php echo $ln['ID']; ?>').on('click', function() {
                                                            $('.modal-body').load('noteMatrix.php?lid=<?php echo $ln['ID']; ?>&id=<?php echo $id; ?>&unitType=<?php echo $unitID; ?>', function() {
                                                                $('#myModal').modal({
                                                                    show: true
                                                                });
                                                            });
                                                        });
                                                    </script>
                                                </tr>
                                            <?php $i++;
                                            } ?>
                                        </tbody>
                                    </table>
                                    <a href="view-marking-matrix.php?cid=<?php echo $id; ?>">
                                        <button type="button" class="btn btn-info btn-md mt-3" name="addRegister" value="addRegister">Matrix Updated</button>
                                    </a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card bg-dark">
                        <div class="card-body">
                            <h4 class="card-title section_title">Information</h4>
                            <p>When submitting the register for a particular session (date and session shown above the learners), click the button required and complete the pop-up forms for both absence and lateness.</p>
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
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add a Note</h4>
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