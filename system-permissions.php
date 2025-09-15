<?php
//error_reporting(E_ALL);
//ini_set("display_errors", 1);
include 'load.php';
include 'inc/simple-table.php';

$roles = $scdb->get_results("SELECT * FROM new_roles ORDER BY heirarchy ASC;");
$permissionCategories = $scdb->get_results("SELECT * FROM permission_categories ORDER BY name ASC;");
$totalPermissions = $scdb->get_var("SELECT COUNT(*) FROM permissions;");

get_header_top(); 
?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<link href="dist/css/simple-table.css" rel="stylesheet">
<link href="dist/css/custom.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

<body class="horizontal-nav skin-megna fixed-layout">
    <!-- END OF PAGE HEAD FILES -->
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">System Permissions</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "System Permissions");
                    close_breadcrumbs();
                ?>

                <div class="row">
                    <div class="col-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="section_title">Roles</h4>
                                <hr class="mt-2 mb-0">
                                <div id="allRoles">
                                    <?php
                                        foreach ($roles as $key => $role) 
                                        {
                                            $overrideYes = $scdb->get_var("SELECT COUNT(*) FROM role_permissions WHERE roleID = '" . $role->ID . "' AND type = '1';");
                                            $overrideNo = $scdb->get_var("SELECT COUNT(*) FROM role_permissions WHERE roleID = '" . $role->ID . "' AND type = '2';");
                                            $neutral = $totalPermissions - $overrideYes - $overrideNo;
                                    ?>
                                            <div class="roleObject roleHeader" data-id="<?= $role->ID; ?>">
                                                <div class="d-flex py-2">
                                                    <div class="col-7 d-flex align-items-center" data-id="<?= $role->ID; ?>"><strong><?= $role->name; ?></strong></div>
                                                    <div class="col-4" data-id="<?= $role->ID; ?>">
                                                        <div class="boxSelector">
                                                            <div class="boxSelectorButton selectorSuccess active" title="<?= $overrideYes; ?> Granted Permissions."><?= $overrideYes; ?></div>
                                                            <div class="boxSelectorButton active" title="<?= $neutral; ?> Inherited Permissions."><?= $neutral; ?></div>
                                                            <div class="boxSelectorButton selectorDanger active" title="<?= $overrideNo; ?> Restricted Permissions."><?= $overrideNo; ?></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-1 d-flex justify-content-center align-items-center dragIcon">
                                                        <i class="fas fa-lg fa-grip-lines"></i>
                                                    </div>
                                                </div>
                                                <hr class="my-0">
                                            </div>
                                    <?php
                                        }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="section_title mb-2">Permissions</h4>
                                <div id="noRoleSelected">
                                    <hr class="my-0">
                                    <div class="d-flex py-2 justify-content-center">Select a role to view the permissions.</div>
                                    <hr class="my-0">
                                </div>
                                <div id="permissionSearch" class="hidden">
                                    <hr class="my-0">
                                    <div class="row py-2">
                                        <div class="col-4">
                                            <input type="text" class="form-control" id="permissionSearchBox" placeholder="Search Permissions...">
                                        </div>
                                    </div>
                                </div>
                                <div id="rolePermissions" class="hidden">
                                    <?php
                                        foreach ($permissionCategories as $key => $category) 
                                        {
                                            $permissions = $scdb->get_results("SELECT * FROM permissions WHERE categoryID = '" . $category->ID . "' ORDER BY ordering ASC;");
                                    ?>
                                            <hr class="my-0">
                                            <h4 class="py-2 my-0"><strong><?= $category->name; ?></strong></h4>
                                    <?php
                                            foreach ($permissions as $key => $permission) 
                                            {
                                    ?>
                                                <div class="row py-2">
                                                    <div class="col-9 d-flex align-items-center"><strong class="pl-3"><?= $permission->name; ?></strong></div>
                                                    <div class="col-3 d-flex justify-content-end">
                                                        <div class="boxSelector" data-permission="<?= $permission->ID; ?>">
                                                            <div class="boxSelectorButton selectable selectorSuccess" title="Grant Permission."><i class="fas fa-lg fa-check"></i></div>
                                                            <div class="boxSelectorButton selectable" title="Inherit From Parent."><i class="fas fa-lg fa-minus"></i></div>
                                                            <div class="boxSelectorButton selectable selectorDanger" title="Restrict Permission."><i class="fas fa-lg fa-times"></i></div>
                                                        </div>
                                                    </div>
                                                </div>
                                    <?php
                                            }
                                        }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            $('#permissionSearchBox').on('input', function () 
            {
                let searchText = $(this).val().toLowerCase();

                $('#rolePermissions').children('h4').each(function () 
                {
                    let header = $(this);
                    let categoryBlock = $(header).nextUntil('hr');
                    let anyMatch = false;

                    $(categoryBlock).each(function () 
                    {
                        let row = $(this);
                        if ($(row).hasClass('row')) 
                        {
                            let permissionText = $(row).find('strong').text().toLowerCase();
                            if (permissionText.includes(searchText)) 
                            {
                                $(row).show();
                                anyMatch = true;
                            }
                            else 
                            {
                                $(row).hide();
                            }
                        }
                    });

                    if (anyMatch) 
                    {
                        $(header).show();
                        $(header).prev('hr').show();
                    } 
                    else 
                    {
                        $(header).hide();
                        $(header).prev('hr').hide();
                    }
                });
            });
        </script>


        <script>
            $("#allRoles").sortable(
            {
                handle: ".dragIcon",
                containment: "parent",
                start: function(event, ui) 
                {
                    ui.item.css(
                    {
                        "box-shadow": "0px 5px 10px rgba(0, 0, 0, 0.2)",
                        "z-index": "1000"
                    });
                },
                stop: function(event, ui) 
                {
                    ui.item.css(
                    {
                        "box-shadow": "none",
                        "z-index": "1"
                    });
                }
            });
            
            $(document).on("click", ".roleHeader", function ()
            {
                $(".roleHeader").removeClass("active");
                $(this).addClass("active");

                $("#noRoleSelected").addClass("hidden");
                $("#rolePermissions").removeClass("hidden");
                $("#permissionSearch").removeClass("hidden");

                let roleID = $(this).data("id");

                $.ajax(
                {
                    type: "POST",
                    url: "get-role-permissions-display.php",
                    dataType: "json",
                    data: 
                    {
                        role: roleID
                    },
                    success: function(permissions) 
                    {
                        $("#rolePermissions .boxSelectorButton").removeClass("active");
                        permissions.forEach(permission => 
                        {
                            $(".boxSelector[data-permission='" + permission.ID + "']").children().eq(permission.state).addClass("active");
                        });
                    }
                });
            });

            $(document).on("click", ".boxSelectorButton.selectable", function ()
            {
                $(this).parent().children().removeClass("active");
                $(this).addClass("active");
                
                let permissionID = $(this).parent().data("permission");
                let index = $(this).index();
                let state = 0;

                if (index < 2)
                {
                    state = index == 0 ? 1 : 0;
                }
                else
                {
                    state = 2;
                }

                $.ajax(
                {
                    type: "POST",
                    url: "update-role-permission.php",
                    dataType: "json",
                    data: 
                    {
                        permissionID: permissionID,
                        state: state
                    },
                    success: function(permission) 
                    {
                        console.log("success");
                    }
                });
            });
        </script>

        <style>
            .roleHeader:hover
            {
                cursor: pointer;
            }
            
            .roleHeader
            {
                border-left: 2px solid #FFFFFF;
            }

            .roleHeader:hover
            {
                background-color: #F5F5F5;
                border-left: 2px solid #CCCCCC;
            }

            .roleHeader.active
            {
                background-color: #EEEEEE;
                border-left: 2px solid #CCCCCC;
            }
            
            .dragIcon:hover,
            .dragIconOption:hover
            {
                cursor: grab;
            }

            .dragIcon:active,
            .dragIconOption:active
            {
                cursor: grabbing;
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