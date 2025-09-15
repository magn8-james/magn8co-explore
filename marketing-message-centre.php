<?php
/*error_reporting(E_ALL);
ini_set("display_errors", 1);*/
include 'load.php';

$emails = $scdb->get_results("SELECT * FROM marketing_emails WHERE active = 1 ORDER BY subjectA ASC");

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
<link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="dist/css/custom.css">
<link href="assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Marketing Message Centre</p>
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
                //calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "Marketing Message Centre");
                //close_breadcrumbs();
                ?>

                <!--- PAGE CONTENT --->
                <div class="row mt-2">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="mb-0 text-white">Marketing Campaign Manager</h4>
                            </div>
                            <div class="card-body">
                                <div class="d-flex mb-4 justify-content-end">
                                    <a href="add-marketing-email.php" class="mr-2">
                                        <button type="button" class="btn btn-info">Create Campaign</button>
                                    </a>
                                    <a href="email-builder.php">
                                        <button type="button" class="btn btn-info">Build Email Template</button>
                                    </a>
                                </div>

                                <div class="table-responsive">
                                    <table id="example" class="table display table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Campaign Name</th>
                                                <th>Format</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $campaigns = $scdb->get_results("SELECT * FROM marketing_emails WHERE active = 1 ORDER BY name ASC", ARRAY_A);

                                            foreach ($campaigns as $campaign) {
                                                // Convert format code to readable text
                                                $formatText = '';
                                                switch ($campaign['format']) {
                                                    case 'E':
                                                        $formatText = 'Email';
                                                        break;
                                                    case 'S':
                                                        $formatText = 'SMS';
                                                        break;
                                                    case 'E&S':
                                                        $formatText = 'Email & SMS';
                                                        break;
                                                    default:
                                                        $formatText = $campaign['format'];
                                                }

                                                echo "<tr class='campaign-row' data-href='edit-marketing-email.php?eid=" . $campaign['ID'] . "'>";
                                                echo "<td>" . htmlspecialchars($campaign['name']) . "</td>";
                                                echo "<td>" . $formatText . "</td>";
                                                echo "</tr>";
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
    <script src="assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>


    <!-- Add this CSS -->
    <style>
        :root {
            /* Default values that will be overridden by setCSSVariables() */
            --primaryColour: #211047;
            --secondaryColour: #2a1659;
            --topbarColour: #021327;
            --textColour: #FFFFFF;
            --sectionColour: #707070;
            --backgroundColor: #f4f6f8;
            --cardBackground: #ffffff;
            --borderColor: #e0e0e0;
            --footerBackground: #ffffff;
        }

        .campaign-row {
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .campaign-row:hover {
            background-color: rgba(var(--primaryColour-rgb, 33, 16, 71), 0.05);
        }

        .card-header {
            background-color: var(--primaryColour, #211047) !important;
        }

        .card-header h4 {
            color: var(--textColour, #FFFFFF);
        }

        .btn-info {
            background-color: var(--primaryColour, #211047) !important;
            border-color: var(--primaryColour, #211047) !important;
            color: var(--textColour, #FFFFFF) !important;
        }

        .btn-info:hover {
            background-color: var(--secondaryColour, #2a1659) !important;
            border-color: var(--secondaryColour, #2a1659) !important;
        }

        /* DataTables styling */
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: var(--primaryColour, #211047) !important;
            color: var(--textColour, #FFFFFF) !important;
            border-color: var(--primaryColour, #211047) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: var(--secondaryColour, #2a1659) !important;
            color: var(--textColour, #FFFFFF) !important;
            border-color: var(--secondaryColour, #2a1659) !important;
        }

        table.dataTable thead th,
        table.dataTable thead td {
            border-bottom: 2px solid var(--borderColor, #e0e0e0);
        }

        .table-bordered td,
        .table-bordered th {
            border: 1px solid var(--borderColor, #e0e0e0);
        }

        /* Card styling */
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            background-color: var(--cardBackground, #ffffff);
        }
    </style>
    <script>
        $(function() {
            // Calculate RGB values for CSS Variables
            function hexToRgb(hex) {
                // Remove the hash if it exists
                hex = hex.replace('#', '');

                // Parse the hex values
                var r = parseInt(hex.substring(0, 2), 16);
                var g = parseInt(hex.substring(2, 4), 16);
                var b = parseInt(hex.substring(4, 6), 16);

                return r + ', ' + g + ', ' + b;
            }

            // Set RGB values for the primary color (used for transparency)
            const primaryColor = getComputedStyle(document.documentElement).getPropertyValue('--primaryColour').trim();
            if (primaryColor && primaryColor.startsWith('#')) {
                document.documentElement.style.setProperty('--primaryColour-rgb', hexToRgb(primaryColor));
            }

            // Initialize DataTable
            $('#example').DataTable({
                "order": [
                    [0, 'asc']
                ],
                "displayLength": 25,
                "columnDefs": [{
                    "targets": [0, 1],
                    "className": "align-middle"
                }]
            });

            // Make rows clickable
            $(document).on('click', '.campaign-row', function() {
                window.location = $(this).data('href');
            });
        });
    </script>
</body>

</html>