<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';
include 'inc/simple-table.php';

get_header_top();

// function unixToDate($unix)
// {
//     if (!is_numeric($unix)) {
//         return false;
//     }

//     return date('d/m/Y', (int)$unix);
// }
?>

<link href="dist/css/simple-table.css" rel="stylesheet">
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">paperwork manager</p>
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
                calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Paperwork Manager");
                bread_button("Add Paperwork", "paperwork-builder.php", "plus-square");
                close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <?php
                                $table = new simpleTable("paperworkManager");

                                $table->setHeaders(["Paperwork Name", "Details", "Last Updated", "Updated By", "Created At", "Edit"]);
                                $table->setQuery("SELECT * FROM paperworks");
                                $table->setPageControl();
                                $table->setLengthControl();
                                $table->setSearchable();
                                $table->setFullSort();
                                $table->setSort(2, "DESC");
                                $table->setEmptyText("There are no paperworks currently mapped out in the system");
                                $table->setLengthControlText("Paperwork");
                                $table->setLengthOptions([0, 10, 25, 50, 100]);
                                // $table->setRowSelect();
                                // $table->setRowSelectButtons(
                                //     [
                                //         (object)
                                //         [
                                //             "title" => "test",
                                //             "style" => "info",
                                //             "filePath" => "/inc/sms-mark-read.js"
                                //         ],
                                //         (object)
                                //         [
                                //             "title" => "test",
                                //             "style" => "info",
                                //             "filePath" => "/inc/sms-mark-unread.js"
                                //         ]
                                //     ]
                                // );

                                $table->setMappings(function ($record) use ($scdb) {



                                    $usersName = $scdb->get_row("SELECT firstName, lastName FROM admin_users WHERE userID = '" . $record->updatedBy . "'");


                                    $lastUpdated = date('d/m/Y', $record->updatedAt);

                                    $createdAt = date('d/m/Y', $record->createdAt);

                                    $userFirstAndLastName = $usersName->firstName . " " . $usersName->lastName;

                                    $viewIcon = "<a href='paperwork-builder.php?id=" . $record->ID . "' title='view paperwork template' target='_blank'><i class='fas fa-pencil-alt fa-lg'></i></a>";


                                    return [
                                        [$record->paperworkName, $record->paperworkDetails, $lastUpdated, $userFirstAndLastName, $createdAt, $viewIcon],
                                        [$record->paperworkName, $record->paperworkDetails, $record->updateAt, $userFirstAndLastName, $record->createdAt, $viewIcon]


                                    ];
                                });

                                $table->buildTable();
                                ?>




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

    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <!--Custom JavaScript -->
    <script src="dist/js/custom.min.js"></script>
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <script>
        // Your custom JavaScript code here
    </script>
</body>

</html>