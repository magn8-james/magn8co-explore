<?php 
    include 'load-hub.php'; 
    // error_reporting(E_ALL);
    // ini_set("display_errors", 1);
    
    $icon_path = 'assets/images/magn8-favicon.png';
    $title = 'Magn8 Hub | powered by magn8';

    $id = $_GET['id'];
    
    if($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateClient'] == "updateClient")
    {
        $clientName = isset($_POST['clientName']) ? addslashes($_POST['clientName']) : "";
        $clientAbbr = isset($_POST['clientAbbr']) ? addslashes($_POST['clientAbbr']) : "";
        $clientStatus = isset($_POST['clientStatus']) ? addslashes($_POST['clientStatus']) : "";
        $clientManager = isset($_POST['clientManager']) ? addslashes($_POST['clientManager']) : "";
        $clientOwner = isset($_POST['clientOwner']) ? addslashes($_POST['clientOwner']) : "";
        $minFee = isset($_POST['minFee']) ? addslashes($_POST['minFee']) : "";
        $learnerFee = isset($_POST['learnerFee']) ? addslashes($_POST['learnerFee']) : "";

        $updated = $scdb->query("UPDATE supportClients SET
            name = '" . $clientName . "',
            abbr = '" . $clientAbbr . "',
            manager = '" . $clientManager . "',
            developer = '" . $clientOwner . "',
            status = '" . $clientStatus . "',
            minFee = '" . $minFee . "',
            learnerFee = '" . $learnerFee . "'
            WHERE ID = '" . $id . "';"
        );

        header('Location: view-client.php?id=' . $id);
    }

    $id = $_GET['id'];
    $client = $scdb->get_row("SELECT * FROM supportClients WHERE ID = " . $id . ";");
    $users = [];
    $levels = [];
    switch ($id)
    {
        case 1:
            $users = $b2db->get_results("SELECT * FROM admin_users ORDER BY userID DESC;");
            $levels = $b2db->get_results("SELECT * FROM user_levels;");
            $months = $scdb->get_results("SELECT * FROM tracker WHERE client = 'Back 2 Work' ORDER BY ID DESC LIMIT 6;");
            break;
        case 2:
            $users = $cvdb->get_results("SELECT * FROM admin_users ORDER BY userID DESC;");
            $levels = $cvdb->get_results("SELECT * FROM user_levels;");
            $months = $scdb->get_results("SELECT * FROM tracker WHERE client = 'Castle View' ORDER BY ID DESC LIMIT 6;");
            break;
        case 3:
            $users = $fsdb->get_results("SELECT * FROM admin_users ORDER BY userID DESC;");
            $levels = $fsdb->get_results("SELECT * FROM user_levels;");
            $months = $scdb->get_results("SELECT * FROM tracker WHERE client = 'Forward Step Training' ORDER BY ID DESC LIMIT 6;");
            break;
        case 4:
            $users = $hsdb->get_results("SELECT * FROM admin_users ORDER BY userID DESC;");
            $levels = $hsdb->get_results("SELECT * FROM user_levels;");
            $months = $scdb->get_results("SELECT * FROM tracker WHERE client = 'Health & Safety Training' ORDER BY ID DESC LIMIT 6;");
            break;
        case 5:
            $users = $obdb->get_results("SELECT * FROM admin_users ORDER BY userID DESC;");
            $levels = $obdb->get_results("SELECT * FROM user_levels;");
            $months = $scdb->get_results("SELECT * FROM tracker WHERE client = 'Orange Box' ORDER BY ID DESC LIMIT 6;");
            break;
        case 6:
            $users = $pedb->get_results("SELECT * FROM admin_users ORDER BY userID DESC;");
            $levels = $pedb->get_results("SELECT * FROM user_levels;");
            $months = $scdb->get_results("SELECT * FROM tracker WHERE client = 'PET-XI' ORDER BY ID DESC LIMIT 6;");
            break;
        case 8:
            $users = $scdb->get_results("SELECT * FROM admin_users ORDER BY userID DESC;");
            $levels = $scdb->get_results("SELECT * FROM user_levels;");
            $months = $scdb->get_results("SELECT * FROM tracker WHERE client = 'Demo System' ORDER BY ID DESC LIMIT 6;");
            break;
        case 9:
            $users = $dgdb->get_results("SELECT * FROM admin_users ORDER BY userID DESC;");
            $levels = $dgdb->get_results("SELECT * FROM user_levels;");
            $months = $scdb->get_results("SELECT * FROM tracker WHERE client = 'Daruma Group' ORDER BY ID DESC LIMIT 6;");
            break;
        case 10:
            $users = $ftdb->get_results("SELECT * FROM admin_users ORDER BY userID DESC;");
            $levels = $ftdb->get_results("SELECT * FROM user_levels;");
            $months = $scdb->get_results("SELECT * FROM tracker WHERE client = 'FTW Training' ORDER BY ID DESC LIMIT 6;");
            break;
        case 11:
            $users = $netdb->get_results("SELECT * FROM admin_users ORDER BY userID DESC;");
            $levels = $netdb->get_results("SELECT * FROM user_levels;");
            $months = $scdb->get_results("SELECT * FROM tracker WHERE client = 'FTW Training' ORDER BY ID DESC LIMIT 6;");
            break;
        case 12:
            $users = $drgdb->get_results("SELECT * FROM admin_users ORDER BY userID DESC;");
            $levels = $drgdb->get_results("SELECT * FROM user_levels;");
            $months = $scdb->get_results("SELECT * FROM tracker WHERE client = 'FTW Training' ORDER BY ID DESC LIMIT 6;");
            break;
        case 13:
            $users = $laudb->get_results("SELECT * FROM admin_users ORDER BY userID DESC;");
            $levels = $laudb->get_results("SELECT * FROM user_levels;");
            $months = $scdb->get_results("SELECT * FROM tracker WHERE client = 'FTW Training' ORDER BY ID DESC LIMIT 6;");
            break;
        case 14:
            $users = $aimdb->get_results("SELECT * FROM admin_users ORDER BY userID DESC;");
            $levels = $aimdb->get_results("SELECT * FROM user_levels;");
            $months = $scdb->get_results("SELECT * FROM tracker WHERE client = 'FTW Training' ORDER BY ID DESC LIMIT 6;");
            break;
        case 15:
            $users = $nisdb->get_results("SELECT * FROM admin_users ORDER BY userID DESC;");
            $levels = $nisdb->get_results("SELECT * FROM user_levels;");
            $months = $scdb->get_results("SELECT * FROM tracker WHERE client = 'FTW Training' ORDER BY ID DESC LIMIT 6;");
            break;
        case 16:
            $users = $qrtdb->get_results("SELECT * FROM admin_users ORDER BY userID DESC;");
            $levels = $qrtdb->get_results("SELECT * FROM user_levels;");
            $months = $scdb->get_results("SELECT * FROM tracker WHERE client = 'FTW Training' ORDER BY ID DESC LIMIT 6;");
            break;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo $icon_path ?>">
    <title><?php echo $title ?></title>
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
	<link href="dist/css/style.min.css" rel="stylesheet">
    <link href="dist/css/hub.css" rel="stylesheet">
	<link href="assets/node_modules/chartist-js/dist/chartist.min.css" rel="stylesheet">
    <link href="assets/node_modules/chartist-js/dist/chartist-init.css" rel="stylesheet">
    <link href="assets/node_modules/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css" rel="stylesheet">
    <link href="assets/node_modules/css-chart/css-chart.css" rel="stylesheet">
</head>
<body>
    <div class="hubNav">
        <img src="assets/images/system-logo.jpg" alt="Magn8 Logo">
        <div class="navItems">
            <a href="hub.php" class="navItem" id="portalNavItem">Portal</a>
            <a href="hub.php" class="navItem navCurrent" id="dashboardNavItem">Dashboard</a>
            <a href="hub.php" class="navItem" id="workflowNavItem">Workflow</a>
            <a href="hub.php" class="navItem" id="calendarNavItem">Calendar</a>
            <a href="hub.php" class="navItem" id="libraryNavItem">Library</a>
        </div>
    </div>

    <script>
        function updateClientStatus (id, value) 
        {
            $.ajax(
            {
                url:"updateClientStatus.php",
                type:'post',
                data:
                {
                    clientID: id, 
                    newValue: value
                }
            });
        };
    </script>

    <div class="row mt-2 ml-2 mr-2">
        <div class="col-6">
            <h2><span class="hubAbbr"><?php echo $client->name; ?></h2>
        </div>
        <div class="col-6 d-flex justify-content-end">
            <a href="client-documents.php?id=<?php echo $id; ?>"><button type="button" class="btn btn-info btn-hub ml-2">View Documents</button></a>
        </div>
    </div>

    <div class="row mt-2 ml-2">
        <div class="col-sm-2">
            <div class="card ticketDetails mr-2">
                <div class="card-body">
                    <div class="row ticketDetailsTitle ml-0 mr-0">
                        <h3>Admin Logins:</h3>
                    </div>
                    <div>
                        <canvas id="chartAdminLogins" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-2">
            <div class="card ticketDetails mr-2">
                <div class="card-body">
                    <div class="row ticketDetailsTitle ml-0 mr-0">
                        <h3>Tutor Logins:</h3>
                    </div>
                    <div>
                        <canvas id="chartTutorLogins" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-2">
            <div class="card ticketDetails mr-2">
                <div class="card-body">
                    <div class="row ticketDetailsTitle ml-0 mr-0">
                        <h3>Learners Onboarded:</h3>
                    </div>
                    <div>
                        <canvas id="chartLearners" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-2">
            <div class="card ticketDetails mr-2">
                <div class="card-body">
                    <div class="row ticketDetailsTitle ml-0 mr-0">
                        <h3>Cohorts Created:</h3>
                    </div>
                    <div>
                        <canvas id="chartCohorts" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-2">
            <div class="card ticketDetails mr-2">
                <div class="card-body">
                    <div class="row ticketDetailsTitle ml-0 mr-0">
                        <h3>Learners Put On ILR:</h3>
                    </div>
                    <div>
                        <canvas id="chartIlr" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-2">
            <div class="card ticketDetails mr-2">
                <div class="card-body">
                    <div class="row ticketDetailsTitle ml-0 mr-0">
                        <h3>Tickets Submitted:</h3>
                    </div>
                    <div>
                        <canvas id="chartTickets" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2 justify-content-center ml-2 mr-0 mb-5">
        <div class="col-6">
            <div class="card ticketDetails">
                <div class="card-body">
                    <div class="row ticketDetailsTitle ml-0 mr-0">
                        <h3>Client Details:</h3>
                    </div>
                    <form method="POST">
                        <div class="form-group row">
                            <div class="col-sm-6">
                                <label for="clientName" class="col-sm-12 control-label">Client Name</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                    <input type="text" name="clientName" class="form-control" placeholder="Client Name..." value="<?php echo $client->name; ?>">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label for="clientAbbr" class="col-sm-12 control-label">Client Abbreviation</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-tag"></i></span></div>
                                    <input type="text" name="clientAbbr" class="form-control" placeholder="Client Abbreviation" value="<?php echo $client->abbr; ?>">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-6">
                                <label for="clientStatus" class="col-sm-12 control-label">Client Status</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
                                    <select name="clientStatus" class="form-control">
                                        <option value="" selected>--- Please Select ---</option>
                                        <?php
                                            $statuses = $scdb->get_results("SELECT * FROM clientStatuses;");
                                            foreach ($statuses as $status)
                                            {
                                        ?>
                                                <option value="<?php echo $status->ID; ?>" <?php echo $status->ID == $client->status ? "selected" : null; ?>><?php echo $status->name; ?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-6">
                                <label for="clientManager" class="col-sm-12 control-label">Client Manager</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user-tie"></i></span></div>
                                    <select name="clientManager" class="form-control">
                                        <option value="" selected>--- Please Select ---</option>
                                        <?php
                                            $allStaff = $scdb->get_results("SELECT * FROM supportAgents;");
                                            foreach ($allStaff as $staff)
                                            {
                                        ?>
                                                <option value="<?php echo $staff->ID; ?>" <?php echo $staff->ID == $client->manager ? "selected" : null; ?>><?php echo $staff->name; ?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label for="clientOwner" class="col-sm-12 control-label">Client Owner</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-crown"></i></span></div>
                                    <select name="clientOwner" class="form-control">
                                        <option value="" selected>--- Please Select ---</option>
                                        <?php
                                            $allStaff = $scdb->get_results("SELECT * FROM supportAgents;");
                                            foreach ($allStaff as $staff)
                                            {
                                        ?>
                                                <option value="<?php echo $staff->ID; ?>" <?php echo $staff->ID == $client->developer ? "selected" : null; ?>><?php echo $staff->name; ?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-6">
                                <label for="minFee" class="col-sm-12 control-label">Minimum Fee</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-coins"></i></span></div>
                                    <input type="number" name="minFee" class="form-control" placeholder="Minimum Monthly Fee..." value="<?php echo $client->minFee; ?>">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label for="learnerFee" class="col-sm-12 control-label">Learner Fee</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-coins"></i></span></div>
                                    <input type="number" name="learnerFee" class="form-control" placeholder="Learner Onboarding Fee..." step='0.01' value="<?php echo $client->learnerFee; ?>">
                                </div>
                            </div>
                        </div>
                        <button type="submit" name="updateClient" value="updateClient" class="btn btn-md btn-info btn-hub">Update Client</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="card ticketDetails">
                <div class="card-body">
                    <div class="row ticketDetailsTitle ml-0 mr-0">
                        <h3>Admin Accounts:</h3>
                    </div>
                    <table id="usersTable" class="table display table-bordered table-striped hubTable">
                        <thead>
                            <tr>
                                <th>Full Name</th>
                                <th>Email Address</th>
                                <th>User Type</th>
                                <th>Departments</th>
                                <th>Tools</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                foreach ($users as $user) 
                                {
                                    foreach ($levels as $level)
                                    {
                                        if ($level->ID == $user->userLevel)
                                        {
                                            $levelName = $level->userType;
                                        }
                                    }
                            ?>
                                    <tr>
                                        <td><?php echo $user->firstName . " " . $user->lastName; ?></td>
                                        <td><?php echo $user->emailAddress; ?></td>
                                        <td><?php echo $levelName; ?></td>
                                        <td>
                                            <?php 		
                                                $departments = $scdb->get_results("SELECT * FROM user_department WHERE active = 1 ORDER BY department ASC;", ARRAY_A);
                                                $dep_types = unserialize($user->departments) ?: [];
                                                foreach ($departments as $i => $dep) 
                                                { 														
                                                    $show_dep = in_array($dep['ID'], $dep_types) ? $dep['department']."<br>" : '';
                                                    echo $show_dep;
                                                } 
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                                if($user->active == 1)
                                                {
                                            ?>
                                                    <a href="deactivate-hub-user.php?uid=<?php echo $user->userID;?>&cid=<?php echo $id; ?>" style="color: #9fc51a;cursor: pointer;" title="Deactivate Account" ><i class="fas fa-check-circle fa-lg"></i></a>
                                            <?php 
                                                } 
                                                else 
                                                {
                                            ?>
                                                    <a href="activate-hub-user.php?uid=<?php echo $user->userID;?>&cid=<?php echo $id; ?>" style="color: red;" title="Activate Account"><i class="fas fa-ban fa-lg"></i></a>
                                            <?php 
                                                }
                                            ?>
                                        </td>
                                    </tr>
                            <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(".navItem").click(function(e)
        {
            let newName = $(e.target).attr('id');
            setPage(newName);
        });

        function setPage (pageName) 
        {
            $.ajax(
            {
                url:"setHubPage.php",
                type:'post',
                data:
                {
                    pageName: pageName
                }
            });
        };
    </script>

    <script src="assets/node_modules/tinymce/tinymce.min.js"></script>
	<script src="assets/node_modules/Chart.js/chartjs.init.js"></script>
    <script src="assets/node_modules/Chart.js/Chart.min.js"></script>
	<script src="assets/node_modules/sparkline/jquery.sparkline.min.js"></script>
    <script src="assets/node_modules/gauge/gauge.min.js"></script>

    <script>
        $(function () {
            $('#usersTable').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25,
            });
        });
    </script>

    <?php
        $monthString = "";
        $adminLoginString = "";
        $tutorLoginString = "";
        $learnerString = "";
        $cohortString = "";
        $ilrString = "";
        $ticketString = "";
        $months = array_reverse($months);
        foreach ($months as $key => $month)
        {
            if ($key == 0)
            {
                $monthString .= "'" . $month->Month . "'";
                $adminLoginString .= "'" . $month->adminLogins . "'";
                $tutorLoginString .= "'" . $month->tutorLogins . "'";
                $learnerString .= "'" . $month->learners . "'";
                $cohortString .= "'" . $month->cohorts . "'";
                $ilrString .= "'" . $month->ilr . "'";
                $ticketString .= "'" . $month->tickets . "'";
            }
            else
            {
                $monthString .= ",'" . $month->Month . "'";
                $adminLoginString .= ",'" . $month->adminLogins . "'";
                $tutorLoginString .= ",'" . $month->tutorLogins . "'";
                $learnerString .= ",'" . $month->learners . "'";
                $cohortString .= ",'" . $month->cohorts . "'";
                $ilrString .= ",'" . $month->ilr . "'";
                $ticketString .= ",'" . $month->tickets . "'";
            }
        }
    ?>

    <script>
		new Chart(document.getElementById("chartAdminLogins"),
        {
            "type":"bar",
            "data":
            {
                "labels":
                [
                    <?php echo $monthString; ?>
                ],
                "datasets":
                [
                    {
                        "label":"Logins",
                        "data":
                        [
                            <?php echo $adminLoginString; ?>
                        ],
                        "fill": false,
                        "backgroundColor":
                        [
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0"
                        ],
                        "hoverBackgroundColor":
                        [
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF"
                        ],
                        "borderWidth": 0
                    }
                ]
            },
            options: 
            {
                maintainAspectRatio: false,
                legend: 
                {
                    display: false
                },
                scales: 
                {
                    yAxes: 
                    [
                        {
                            gridLines: 
                            {
                                display: true
                            },
                            stacked: false,
                            ticks: 
                            {
                                fontColor: "#4ec4e0",
                                beginAtZero: true
                            }
                        }
                    ],
                    xAxes: 
                    [
                        {
                            stacked: false,
                            ticks: 
                            {
                                fontColor: "#4ec4e0",
                                autoSkip: false
                            },
                            gridLines: 
                            {
                                color: "transparent"
                            }
                        }
                    ]
                }
            }
        });
        new Chart(document.getElementById("chartTutorLogins"),
        {
            "type":"bar",
            "data":
            {
                "labels":
                [
                    <?php echo $monthString; ?>
                ],
                "datasets":
                [
                    {
                        "label":"Logins",
                        "data":
                        [
                            <?php echo $tutorLoginString; ?>
                        ],
                        "fill": false,
                        "backgroundColor":
                        [
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0"
                        ],
                        "hoverBackgroundColor":
                        [
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF"
                        ],
                        "borderWidth": 0
                    }
                ]
            },
            options: 
            {
                maintainAspectRatio: false,
                legend: 
                {
                    display: false
                },
                scales: 
                {
                    yAxes: 
                    [
                        {
                            gridLines: 
                            {
                                display: true
                            },
                            stacked: false,
                            ticks: 
                            {
                                fontColor: "#4ec4e0",
                                beginAtZero: true
                            }
                        }
                    ],
                    xAxes: 
                    [
                        {
                            stacked: false,
                            ticks: 
                            {
                                fontColor: "#4ec4e0",
                                autoSkip: false
                            },
                            gridLines: 
                            {
                                color: "transparent"
                            }
                        }
                    ]
                }
            }
        });
        new Chart(document.getElementById("chartLearners"),
        {
            "type":"bar",
            "data":
            {
                "labels":
                [
                    <?php echo $monthString; ?>
                ],
                "datasets":
                [
                    {
                        "label":"Learners Onboarded",
                        "data":
                        [
                            <?php echo $learnerString; ?>
                        ],
                        "fill": false,
                        "backgroundColor":
                        [
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0"
                        ],
                        "hoverBackgroundColor":
                        [
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF"
                        ],
                        "borderWidth": 0
                    }
                ]
            },
            options: 
            {
                maintainAspectRatio: false,
                legend: 
                {
                    display: false
                },
                scales: 
                {
                    yAxes: 
                    [
                        {
                            gridLines: 
                            {
                                display: true
                            },
                            stacked: false,
                            ticks: 
                            {
                                fontColor: "#4ec4e0",
                                beginAtZero: true
                            }
                        }
                    ],
                    xAxes: 
                    [
                        {
                            stacked: false,
                            ticks: 
                            {
                                fontColor: "#4ec4e0",
                                autoSkip: false
                            },
                            gridLines: 
                            {
                                color: "transparent"
                            }
                        }
                    ]
                }
            }
        });
        new Chart(document.getElementById("chartCohorts"),
        {
            "type":"bar",
            "data":
            {
                "labels":
                [
                    <?php echo $monthString; ?>
                ],
                "datasets":
                [
                    {
                        "label":"Cohorts Created",
                        "data":
                        [
                            <?php echo $cohortString; ?>
                        ],
                        "fill": false,
                        "backgroundColor":
                        [
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0"
                        ],
                        "hoverBackgroundColor":
                        [
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF"
                        ],
                        "borderWidth": 0
                    }
                ]
            },
            options: 
            {
                maintainAspectRatio: false,
                legend: 
                {
                    display: false
                },
                scales: 
                {
                    yAxes: 
                    [
                        {
                            gridLines: 
                            {
                                display: true
                            },
                            stacked: false,
                            ticks: 
                            {
                                fontColor: "#4ec4e0",
                                beginAtZero: true
                            }
                        }
                    ],
                    xAxes: 
                    [
                        {
                            stacked: false,
                            ticks: 
                            {
                                fontColor: "#4ec4e0",
                                autoSkip: false
                            },
                            gridLines: 
                            {
                                color: "transparent"
                            }
                        }
                    ]
                }
            }
        });
        new Chart(document.getElementById("chartIlr"),
        {
            "type":"bar",
            "data":
            {
                "labels":
                [
                    <?php echo $monthString; ?>
                ],
                "datasets":
                [
                    {
                        "label":"Learners Added to ILR",
                        "data":
                        [
                            <?php echo $ilrString; ?>
                        ],
                        "fill": false,
                        "backgroundColor":
                        [
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0"
                        ],
                        "hoverBackgroundColor":
                        [
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF"
                        ],
                        "borderWidth": 0
                    }
                ]
            },
            options: 
            {
                maintainAspectRatio: false,
                legend: 
                {
                    display: false
                },
                scales: 
                {
                    yAxes: 
                    [
                        {
                            gridLines: 
                            {
                                display: true
                            },
                            stacked: false,
                            ticks: 
                            {
                                fontColor: "#4ec4e0",
                                beginAtZero: true
                            }
                        }
                    ],
                    xAxes: 
                    [
                        {
                            stacked: false,
                            ticks: 
                            {
                                fontColor: "#4ec4e0",
                                autoSkip: false
                            },
                            gridLines: 
                            {
                                color: "transparent"
                            }
                        }
                    ]
                }
            }
        });
        new Chart(document.getElementById("chartTickets"),
        {
            "type":"bar",
            "data":
            {
                "labels":
                [
                    <?php echo $monthString; ?>
                ],
                "datasets":
                [
                    {
                        "label":"Tickets Submitted",
                        "data":
                        [
                            <?php echo $ticketString; ?>
                        ],
                        "fill": false,
                        "backgroundColor":
                        [
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0",
                            "#4ec4e0"
                        ],
                        "hoverBackgroundColor":
                        [
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF",
                            "#FFFFFF"
                        ],
                        "borderWidth": 0
                    }
                ]
            },
            options: 
            {
                maintainAspectRatio: false,
                legend: 
                {
                    display: false
                },
                scales: 
                {
                    yAxes: 
                    [
                        {
                            gridLines: 
                            {
                                display: true
                            },
                            stacked: false,
                            ticks: 
                            {
                                fontColor: "#4ec4e0",
                                beginAtZero: true
                            }
                        }
                    ],
                    xAxes: 
                    [
                        {
                            stacked: false,
                            ticks: 
                            {
                                fontColor: "#4ec4e0",
                                autoSkip: false
                            },
                            gridLines: 
                            {
                                color: "transparent"
                            }
                        }
                    ]
                }
            }
        });
	</script>
</body>