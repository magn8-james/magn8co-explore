<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
include 'inc/simple-table.php';

$options = $scdb->get_results("SELECT * FROM system_options WHERE active = 1 ORDER BY plural ASC;");

get_header_top(); 
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<link href="dist/css/simple-table.css" rel="stylesheet">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">System Options</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "System Options");
                    close_breadcrumbs();
                ?>

                <div class="row">
                    <div class="col-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="section_title">System Options</h4>
                                <hr class="mt-2 mb-0">
                                <?php
                                    foreach ($options as $key => $option) 
                                    {
                                        $count = $scdb->get_var("SELECT COUNT(*) FROM " . $option->table . ";");
                                        $plural = $count != 1 ? "s" : "";
                                ?>
                                        <div class="d-flex py-2 optionCategory" data-content="<?= $option->ID; ?>">
                                            <div class="col-9"><strong><?= $option->plural; ?></strong></div>
                                            <div class="col-3 text-right"><?= $count . " item" . $plural; ?></div>
                                        </div>
                                        <hr class="my-0">
                                <?php
                                    }
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-8">
                        <?php
                            foreach ($options as $key => $option) 
                            {
                                $columns = explode(",", $option->columns);
                                foreach ($columns as $key => $column) 
                                {
                                    if (strpos($column, "`name`") !== false)
                                    {
                                        $nameColumn = explode(" ", trim($column))[0];
                                    }
                                }
                        ?>
                                <div id="<?= $option->ID; ?>" class="optionContent hidden">
                                    <ul class="nav nav-tabs customtab" role="tablist">
                                        <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#existing<?= $option->ID; ?>" role="tab"><?= $option->plural; ?></a></li>
                                        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#add<?= $option->ID; ?>" role="tab">Add <?= $option->name; ?></a></li>
                                    </ul>

                                    <div class="tab-content mt-2">
                                        <div class="tab-pane active" id="existing<?= $option->ID; ?>" role="tabpanel">
                                            <?php
                                                $table = new simpleTable("systemOptions_" . $option->ID);

                                                $table->setHeaders(["Name", "Tools"]);
                                                $table->setQuery("SELECT " . $option->columns . ", '" . $option->table . "' AS `table` FROM " . $option->table . ";");

                                                $table->setSearchable();
                                                $table->setPageControl();
                                                $table->setLengthControl();
                                                $table->setFullSort(false);
                                                $table->setPartialSort(false);
                                                $table->setSort(0, "ASC");
                                                $table->setEmptyText("There are no " . $option->plural . " that match your search.");

                                                $table->setMappings(function ($record) use ($scdb)
                                                {
                                                    if ($record->active == 1)
                                                    {
                                                        $activeClasses = "fas";
                                                    }
                                                    else
                                                    {
                                                        $activeClasses = "far";
                                                    }
                                                    
                                                    $tools = <<<HTML
                                                        <div class="d-flex justify-content-center">
                                                            <i class="{$activeClasses} fa-lg fa-check-square toggleRecord" data-table="{$record->table}" data-id="{$record->ID}" style="font-size: 24px; color: #339933;"></i>
                                                        </div>
                                                    HTML;

                                                    return [
                                                        [$record->name, $tools],
                                                        [$record->name, $record->active]
                                                    ];
                                                });

                                                $table->buildTable();
                                            ?>
                                        </div>
                                        <div class="tab-pane" id="add<?= $option->ID; ?>" role="tabpanel">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h4 class="section_title">Add <?= $option->name; ?></h4>
                                                    <hr class="mt-2 mb-0">
                                                    <div class="creationMessage hidden">
                                                        <div class="d-flex justify-content-center align-items-center mt-2" style="background-color: #339933; border-radius: 5px; color: #FFFFFF; height: 40px; font-weight: 600;">A new <?= $option->name; ?> was created.</div>
                                                        <hr class="mt-2 mb-0">
                                                    </div>
                                                    <div class="row py-2">
                                                        <div class="col-8 d-flex align-items-center"><strong>Name:</strong></div>
                                                        <div class="col-4">
                                                            <input type="text" class="form-control optionName" placeholder="Name..." data-column="<?= $nameColumn; ?>">
                                                        </div>
                                                    </div>
                                                    <hr class="my-0">
                                                    <div class="row py-2">
                                                        <div class="col-8 d-flex align-items-center"><strong>Create:</strong></div>
                                                        <div class="col-4">
                                                            <button type="button" class="btn btn-block btn-success optionCreate" data-table="<?= $option->table; ?>">Create</button>
                                                        </div>
                                                    </div>
                                                    <hr class="my-0">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        <?php
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <script>
            $(document).on("click", ".optionCreate", function ()
            {
                let table = $(this).data("table");
                let nameInput = $(this).closest(".card-body").find(".optionName");
                let name = $(nameInput).val();
                let nameColumn = $(nameInput).data("column");

                $.ajax(
                {
                    type: "POST",
                    url: "create-item.php",
                    data: 
                    {
                        table: table,
                        name: name,
                        nameColumn: nameColumn
                    },
                    success: function(html) 
                    {
                        $(nameInput).val("");
                        $(nameInput).closest(".card-body").find(".creationMessage").removeClass("hidden");
                        $(nameInput).closest(".optionContent").find(".simpleTableUpdate").click();
                    }
                });
            });

            $(document).on("click", ".optionCategory", function ()
            {
                let id = $(this).data("content");
                $(".optionContent").addClass("hidden");
                $("#" + id).removeClass("hidden");
            });

            $(document).on("click", ".toggleRecord", function ()
            {
                let toggle = $(this);
                let table = $(toggle).data("table");
                let id = $(toggle).data("id");
                        
                $.ajax(
                {
                    type: "POST",
                    url: "toggle-item.php",
                    data: 
                    {
                        table: table,
                        id: id
                    },
                    success: function(html) 
                    {
                        $(toggle).toggleClass("fas");
                        $(toggle).toggleClass("far");
                        
                        $(toggle).toggleClass("toggleActive");
                        $(toggle).toggleClass("toggleInactive");
                    }
                });
            });
        </script>

        <style>
            .toggleRecord:hover,
            .optionCategory:hover
            {
                cursor: pointer;
            }
            
            .optionCategory
            {
                border-left: 2px solid #FFFFFF;
            }

            .optionCategory:hover
            {
                background-color: #F5F5F5;
                border-left: 2px solid #CCCCCC;
            }
        </style>

        <footer class="footer">
            <?php include("inc/footer-text.php"); ?>
        </footer>
    </div>
    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="dist/js/perfect-scrollbar.jquery.min.js"></script>
    <script src="dist/js/waves.js"></script>
    <script src="dist/js/sidebarmenu.js"></script>
    <script src="dist/js/custom.min.js"></script>
</body>

</html>