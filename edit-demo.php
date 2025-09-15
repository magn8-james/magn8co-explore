<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
include 'load.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['updateSetup'] == 'updateSetup') 
{
    #region Navigation
    if (!empty($_POST['navigationHeaderIDs']))
    {
        foreach ($_POST['navigationHeaderIDs'] as $index => $headerID)
        {
            $title = $scdb->escape($_POST['navigationHeaderTitles'][$index]);
            $icon = $scdb->escape($_POST['navigationHeaderIcons'][$index]);
            $filePath = $scdb->escape($_POST['navigationHeaderFilePaths'][$index]);
            $active = in_array($headerID, $_POST['navigationHeaderActive']) ? 1 : 0;
            $ordering = $index + 1;

            $scdb->query("UPDATE navigation SET 
                title = '" . $title . "', 
                icon = '" . $icon . "', 
                filePath = '" . $filePath . "', 
                active = '" . $active . "', 
                ordering = '" . $ordering . "'
                WHERE ID = '" . $headerID . "'
            ");
        }
    }

    if (!empty($_POST['navigationOptionIDs']))
    {
        $options = [];

        foreach ($_POST['navigationOptionIDs'] as $index => $id)
        {
            $parent = intval($_POST['navigationOptionParents'][$index]);

            $options[$parent][] = 
            [
                'id' => intval($id),
                'title' => $scdb->escape($_POST['navigationOptionTitles'][$index]),
                'icon' => $scdb->escape($_POST['navigationOptionIcons'][$index]),
                'filePath' => $scdb->escape($_POST['navigationOptionFilePaths'][$index]),
                'active' => in_array($id, $_POST['navigationOptionActive']) ? 1 : 0,
            ];
        }

        foreach ($options as $parentID => $group) 
        {
            foreach ($group as $ordering => $option) 
            {
                $ordering++;
                $scdb->query("
                    UPDATE navigation 
                    SET 
                        title = '" . $option['title'] . "', 
                        icon = '" . $option['icon'] . "', 
                        filePath = '" . $option['filePath'] . "', 
                        active = '" . $option['active'] . "', 
                        ordering = '" . $ordering . "'
                    WHERE ID = '" . $option['id'] . "'
                ");
            }
        }
    }
    #endregion

    #region Details

    $companyName = $scdb->escape($_POST['companyName']);
    $imgPrefix = $scdb->escape($_POST['imgPrefix']);
    $companyEmail = $scdb->escape($_POST['fromEmail']);
    $companyEmailPassword = $scdb->escape($_POST['emailPassword']);
    $companyTelephone = $scdb->escape($_POST['phone']);
    
    $clickSendUsername = $scdb->escape($_POST['clickSendUsername']);
    $clickSendPassword = $scdb->escape($_POST['clickSendPassword']);
    $clickSendBulkUsername = $scdb->escape($_POST['clickSendBulkUsername']);
    $clickSendBulkPassword = $scdb->escape($_POST['clickSendBulkPassword']);

    $getAddressKey = $scdb->escape($_POST['getAddressKey']);

    $updated = $scdb->query("UPDATE admin_options SET optionValue = '" . $companyName . "' WHERE optionName = 'companyName';");
    $updated = $scdb->query("UPDATE admin_options SET optionValue = '" . $imgPrefix . "' WHERE optionName = 'imgPrefix';");
    $updated = $scdb->query("UPDATE admin_options SET optionValue = '" . $companyEmail . "' WHERE optionName = 'fromEmail';");
    $updated = $scdb->query("UPDATE admin_options SET optionValue = '" . $companyEmailPassword . "' WHERE optionName = 'emailPassword';");
    $updated = $scdb->query("UPDATE admin_options SET optionValue = '" . $companyTelephone . "' WHERE optionName = 'phone';");

    $updated = $scdb->query("UPDATE admin_options SET optionValue = '" . $clickSendUsername . "' WHERE optionName = 'clicksendUsername';");
    $updated = $scdb->query("UPDATE admin_options SET optionValue = '" . $clickSendPassword . "' WHERE optionName = 'clicksendPassword';");
    $updated = $scdb->query("UPDATE admin_options SET optionValue = '" . $clickSendBulkUsername . "' WHERE optionName = 'clicksendBulkUsername';");
    $updated = $scdb->query("UPDATE admin_options SET optionValue = '" . $clickSendBulkPassword . "' WHERE optionName = 'clicksendBulkPassword';");

    $updated = $scdb->query("UPDATE admin_options SET optionValue = '" . $getAddressKey . "' WHERE optionName = 'getAddressKey';");

    #endregion

    #region Styling

    $topbarColour = $scdb->escape($_POST['topbarColour']);
    $headerColour = $scdb->escape($_POST['headerColour']);
    $secondaryColour = $scdb->escape($_POST['secondaryColour']);
    $sectionColour = $scdb->escape($_POST['sectionColour']);
    $textColour = $scdb->escape($_POST['textColour']);

    $updated = $scdb->query("UPDATE admin_options SET optionValue = '" . $topbarColour . "' WHERE optionName = 'topbarColour';");
    $updated = $scdb->query("UPDATE admin_options SET optionValue = '" . $headerColour . "' WHERE optionName = 'headerColour';");
    $updated = $scdb->query("UPDATE admin_options SET optionValue = '" . $secondaryColour . "' WHERE optionName = 'secondaryColour';");
    $updated = $scdb->query("UPDATE admin_options SET optionValue = '" . $sectionColour . "' WHERE optionName = 'sectionColour';");
    $updated = $scdb->query("UPDATE admin_options SET optionValue = '" . $textColour . "' WHERE optionName = 'textColour';");

    #endregion

    #region Onboarding

    if (!empty($_POST['onboardingPageIDs']))
    {
        foreach ($_POST['onboardingPageIDs'] as $index => $pageID)
        {
            $title = $scdb->escape($_POST['onboardingPageTitles'][$index]);
            $url = $scdb->escape($_POST['onboardingPageURLs'][$index]);
            $active = in_array($pageID, $_POST['onboardingPageActive']) ? 1 : 0;
            $ordering = $index + 1;

            $scdb->query("UPDATE onboardingPages SET 
                title = '" . $title . "', 
                url = '" . $url . "',
                active = '" . $active . "', 
                step = '" . $ordering . "'
                WHERE ID = '" . $pageID . "'
            ");
        }
    }

    #endregion
}

$imgPrefix = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'imgPrefix';");
$companyName = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'companyName';");
$fromEmail = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'fromEmail';");
$emailPassword = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'emailPassword';");
$phone = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'phone';");

$clickSendUsername = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clicksendUsername';");
$clickSendPassword = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clicksendPassword';");
$clickSendBulkUsername = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clicksendBulkUsername';");
$clickSendBulkPassword = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'clicksendBulkPassword';");

$getAddressKey = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'getAddressKey';");

$topbarColour = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'topbarColour';");
$headerColour = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'headerColour';");
$secondaryColour = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'secondaryColour';");
$sectionColour = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'sectionColour';");
$textColour = $scdb->get_var("SELECT optionValue FROM admin_options WHERE optionName = 'textColour';");

if ($_SESSION['currentPreset']) 
{
    $presetName = $scdb->get_row("SELECT presetName FROM presets WHERE ID = " . $_SESSION['currentPreset'] . ";")->presetName;
}

get_header_top(); ?>
<!-- INSERT PAGE DEPENDANT HEAD FILES -->
<link href="dist/css/pages/dashboard1.css" rel="stylesheet">
<link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
<link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
<script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

<body class="horizontal-nav skin-megna fixed-layout">
    <?php get_header_end(); ?>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Edit Demo</p>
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
                    calc_breadcrumbs($_SERVER['PHP_SELF'], $_GET, "System Setup");
                    close_breadcrumbs();
                ?>

                <form class="row" method="POST">
                    <div class="col-8">
                        <ul class="nav nav-tabs customtab" role="tablist" id="myTab">
                            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#details" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Details</span></a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#styling" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Styling</span></a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#navigation" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Navigation</span></a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#learnerTabs" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Learner Tabs</span></a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#onboardingForm" role="tab"><span class="hidden-sm-up"><i class="fas fa-clipboard-list"></i></span><span class="hidden-xs-down">Onboarding Form</span></a></li>
                        </ul>
                        <div class="tab-content mt-2">
                            <div class="tab-pane active" id="details" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">System Details</h4>
                                        <hr class="mt-2 mb-0">
                                        <div class="row py-2">
                                            <div class="col-8 d-flex align-items-center"><strong>Company Name:</strong></div>
                                            <div class="col-4">
                                                <input type="text" name="companyName" class="form-control" id="companyName" value="<?= $companyName; ?>" placeholder="Company Name..." required>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-8 d-flex align-items-center"><strong>Image Prefix:</strong></div>
                                            <div class="col-4">
                                                <input type="text" name="imgPrefix" class="form-control" id="imgPrefix" value="<?= $imgPrefix; ?>" placeholder="Image Prefix..." required>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-8 d-flex align-items-center"><strong>Company Email:</strong></div>
                                            <div class="col-4">
                                                <input type="text" name="fromEmail" class="form-control" id="fromEmail" value="<?= $fromEmail; ?>" placeholder="Company Email..." required>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-8 d-flex align-items-center"><strong>Email Password:</strong></div>
                                            <div class="col-4">
                                                <input type="text" name="emailPassword" class="form-control" id="emailPassword" value="<?= $emailPassword; ?>" placeholder="Email Password..." required>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-8 d-flex align-items-center"><strong>Company Telephone:</strong></div>
                                            <div class="col-4">
                                                <input type="text" name="phone" class="form-control" id="phone" value="<?= $phone; ?>" placeholder="Phone Number..." required>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-8 d-flex align-items-center"><strong>ClickSend Username:</strong></div>
                                            <div class="col-4">
                                                <input type="text" name="clickSendUsername" class="form-control" id="clickSendUsername" value="<?= $clickSendUsername; ?>" placeholder="ClickSend Username..." required>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-8 d-flex align-items-center"><strong>ClickSend Password:</strong></div>
                                            <div class="col-4">
                                                <input type="text" name="clickSendPassword" class="form-control" id="clickSendPassword" value="<?= $clickSendPassword; ?>" placeholder="ClickSend Password..." required>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-8 d-flex align-items-center"><strong>ClickSend Bulk Username:</strong></div>
                                            <div class="col-4">
                                                <input type="text" name="clickSendBulkUsername" class="form-control" id="clickSendBulkUsername" value="<?= $clickSendBulkUsername; ?>" placeholder="ClickSend Bulk Username..." required>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-8 d-flex align-items-center"><strong>ClickSend Bulk Password:</strong></div>
                                            <div class="col-4">
                                                <input type="text" name="clickSendBulkPassword" class="form-control" id="clickSendBulkPassword" value="<?= $clickSendBulkPassword; ?>" placeholder="ClickSend Bulk Password..." required>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-8 d-flex align-items-center"><strong>GetAddress Key:</strong></div>
                                            <div class="col-4">
                                                <input type="text" name="getAddressKey" class="form-control" id="getAddressKey" value="<?= $getAddressKey; ?>" placeholder="GetAddress Key..." required>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="styling" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">System Styling</h4>
                                        <hr class="mt-2 mb-0">
                                        <div class="row py-2">
                                            <div class="col-7 d-flex align-items-center"><strong>Topbar Colour:</strong></div>
                                            <div class="col-1"><div style="width: 100%; height: 100%; border-radius: 5px; background-color: <?= $topbarColour; ?>; border: 1px dashed #00000077;"></div></div>
                                            <div class="col-4">
                                                <input type="text" name="topbarColour" class="form-control colourInput" id="topbarColour" value="<?= $topbarColour; ?>" placeholder="Hex Value...">
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-7 d-flex align-items-center"><strong>Primary Colour:</strong></div>
                                            <div class="col-1"><div style="width: 100%; height: 100%; border-radius: 5px; background-color: <?= $headerColour; ?>; border: 1px dashed #00000077;"></div></div>
                                            <div class="col-4">
                                                <input type="text" name="headerColour" class="form-control colourInput" id="headerColour" value="<?= $headerColour; ?>" placeholder="Hex Value...">
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-7 d-flex align-items-center"><strong>Secondary Colour:</strong></div>
                                            <div class="col-1"><div style="width: 100%; height: 100%; border-radius: 5px; background-color: <?= $secondaryColour; ?>; border: 1px dashed #00000077;"></div></div>
                                            <div class="col-4">
                                                <input type="text" name="secondaryColour" class="form-control colourInput" id="secondaryColour" value="<?= $secondaryColour; ?>" placeholder="Hex Value...">
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-7 d-flex align-items-center"><strong>Section Colour:</strong></div>
                                            <div class="col-1"><div style="width: 100%; height: 100%; border-radius: 5px; background-color: <?= $sectionColour; ?>; border: 1px dashed #00000077;"></div></div>
                                            <div class="col-4">
                                                <input type="text" name="sectionColour" class="form-control colourInput" id="sectionColour" value="<?= $sectionColour; ?>" placeholder="Hex Value...">
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="row py-2">
                                            <div class="col-7 d-flex align-items-center"><strong>Text Colour:</strong></div>
                                            <div class="col-1"><div style="width: 100%; height: 100%; border-radius: 5px; background-color: <?= $textColour; ?>; border: 1px dashed #00000077;"></div></div>
                                            <div class="col-4">
                                                <input type="text" name="textColour" class="form-control colourInput" id="textColour" value="<?= $textColour; ?>" placeholder="Hex Value...">
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                    </div>

                                    <script>
                                        $(".colourInput").on("change", function ()
                                        {
                                            let colour = $(this).val();
                                            $(this).parent().prev().children().first().css("background-color", colour);
                                        });
                                    </script>
                                </div>
                            </div>
                            <div class="tab-pane" id="navigation" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Navigation Permissions</h4>
                                        <hr class="mt-2 mb-0">
                                        <div id="navigationRecords">
                                            <?php
                                                $navigationHeaders = $scdb->get_results("SELECT * FROM navigation WHERE isHeader = 1 ORDER BY ordering ASC;");
                                                foreach ($navigationHeaders as $header)
                                                {
                                            ?>
                                                    <div style="background-color: #FFFFFF;">
                                                        <div class="row py-2">
                                                            <div class="col-3">
                                                                <input type="text" class="form-control" name="navigationHeaderTitles[]" id="<?= $header->ID; ?>_title" value="<?= $header->title; ?>" placeholder="Navigation Title...">
                                                                <input type="hidden" name="navigationHeaderIDs[]" value="<?= $header->ID; ?>" hidden>
                                                            </div>
                                                            <div class="col-2">
                                                                <input type="text" class="form-control" name="navigationHeaderIcons[]" id="<?= $header->ID; ?>_icon" value="<?= $header->icon; ?>" placeholder="Navigation Icon...">
                                                            </div>
                                                            <div class="col-2">
                                                                <input type="text" class="form-control" name="navigationHeaderFilePaths[]" id="<?= $header->ID; ?>_filePath" value="<?= $header->filePath; ?>" placeholder="Navigation File Path...">
                                                            </div>
                                                            <div class="col-2">
                                                                <button type="button" class="btn btn-block btn-success addOption" id="<?= $header->ID; ?>_addOption">Add Option</button>
                                                            </div>
                                                            <div class="col-1 switchContainer">
                                                                <label class="switch mb-0">
                                                                    <input type="checkbox" name="navigationHeaderActive[]" class="criteriaSelector" value="<?= $header->ID; ?>" <?php echo $header->active == 1 ? "checked" : null ?>>
                                                                    <span class="slider" style="width: 40px;"></span>
                                                                </label>
                                                            </div>
                                                            <div class="col-2 row">
                                                                <div class="col-9">
                                                                    <button type="button" class="btn btn-block btn-danger delHeader" id="<?= $header->ID; ?>_removeQuestion">Remove</button>
                                                                </div>
                                                                <div class="col-3 d-flex justify-content-end align-items-center dragIcon">
                                                                    <i class="fas fa-lg fa-grip-lines"></i>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="pl-3 pr-2 py-2 mb-2 optionList" style="border-left: 1px solid #CCCCCC; background-color: #F5F5F5;">
                                                            <?php 
                                                                $options = $scdb->get_results("SELECT * FROM navigation WHERE parent = '" . $header->ID . "' ORDER BY ordering ASC;");
                                                                
                                                                foreach ($options as $key => $option)
                                                                {
                                                                    $margin = $key >= 1 ? "2" : "0";
                                                            ?>
                                                                    <div class="row mt-<?= $margin ?>">
                                                                        <div class="col-3">
                                                                            <input type="text" class="form-control" name="navigationOptionTitles[]" id="<?= $option->ID; ?>_title" value="<?= $option->title; ?>" placeholder="Navigation Title...">
                                                                            <input type="hidden" name="navigationOptionIDs[]" value="<?= $option->ID; ?>" hidden>
                                                                        </div>
                                                                        <div class="col-3">
                                                                            <input type="text" class="form-control" name="navigationOptionIcons[]" id="<?= $option->ID; ?>_icon" value="<?= $option->icon; ?>" placeholder="Navigation Icon...">
                                                                        </div>
                                                                        <div class="col-3">
                                                                            <input type="text" class="form-control" name="navigationOptionFilePaths[]" id="<?= $option->ID; ?>_filePath" value="<?= $option->filePath; ?>" placeholder="Navigation File Path...">
                                                                        </div>
                                                                        <div class="col-1 switchContainer">
                                                                            <label class="switch mb-0">
                                                                                <input type="checkbox" name="navigationOptionActive[]" class="criteriaSelector" value="<?= $option->ID; ?>" <?php echo $option->active == 1 ? "checked" : null ?>>
                                                                                <span class="slider" style="width: 40px;"></span>
                                                                            </label>
                                                                        </div>
                                                                        <div class="col-2 row">
                                                                            <div class="col-9">
                                                                                <button type="button" class="btn btn-block btn-danger delOption" id="<?= $option->ID; ?>_removeOption">Remove</button>
                                                                            </div>
                                                                            <div class="col-3 d-flex justify-content-end align-items-center dragIconOption">
                                                                                <i class="fas fa-lg fa-grip-lines"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                            <?php
                                                                }

                                                                if (count($options) == 0)
                                                                {
                                                            ?>
                                                                    <span>This header has no options.</span>
                                                            <?php
                                                                }
                                                            ?>
                                                        </div>
                                                        <hr class="my-0">
                                                    </div>
                                            <?php
                                                }
                                            ?>
                                        </div>
                                        <button type="button" class="addHeader btn btn-md btn-success mt-2">Add Header</button>
                                    </div>
                                </div>

                                <script>
                                    $("#navigationRecords").sortable(
                                    {
                                        handle: ".dragIcon",
                                        containment: "parent",
                                        start: function(event, ui) 
                                        {
                                            ui.item.css(
                                            {
                                                "box-shadow": "0px 10px 15px rgba(0, 0, 0, 0.2)",
                                                "z-index": "1000",
                                                "background-color": "#FFFFFF",
                                                "border-radius": "5px"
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

                                    $(".optionList").sortable(
                                    {
                                        handle: ".dragIconOption",
                                        containment: "parent",
                                        start: function(event, ui) 
                                        {
                                            ui.item.css(
                                            {
                                                "box-shadow": "0px 10px 15px rgba(0, 0, 0, 0.2)",
                                                "z-index": "1000",
                                                "background-color": "#F5F5F5",
                                                "border-radius": "5px"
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

                                    $(".addHeader").click(function ()
                                    {
                                        let review = $(this).val();
                                        $.ajax(
                                        {
                                            type: 'POST',
                                            url: 'add-navigation-header.php',
                                            success: function(navigationID) 
                                            {
                                                $("#navigationRecords").append(`
                                                    <div style="background-color: #FFFFFF;">
                                                        <div class="row py-2">
                                                            <div class="col-3">
                                                                <input type="text" class="form-control" name="navigationHeaderTitles[]" id="${navigationID}_title" placeholder="Navigation Title...">
                                                                <input type="hidden" name="navigationHeaderIDs[]" value="${navigationID}" hidden>
                                                            </div>
                                                            <div class="col-2">
                                                                <input type="text" class="form-control" name="navigationHeaderIcons[]" id="${navigationID}_icon" placeholder="Navigation Icon...">
                                                            </div>
                                                            <div class="col-2">
                                                                <input type="text" class="form-control" name="navigationHeaderFilePaths[]" id="${navigationID}_filePath" placeholder="Navigation File Path...">
                                                            </div>
                                                            <div class="col-2">
                                                                <button type="button" class="btn btn-block btn-success addOption" id="${navigationID}_addOption">Add Option</button>
                                                            </div>
                                                            <div class="col-1 switchContainer">
                                                                <label class="switch mb-0">
                                                                    <input type="checkbox" name="navigationHeaderActive[]" class="criteriaSelector" value="${navigationID}" checked>
                                                                    <span class="slider" style="width: 40px;"></span>
                                                                </label>
                                                            </div>
                                                            <div class="col-2 row">
                                                                <div class="col-9">
                                                                    <button type="button" class="btn btn-block btn-danger delHeader" id="${navigationID}_removeQuestion">Remove</button>
                                                                </div>
                                                                <div class="col-3 d-flex justify-content-end align-items-center dragIcon">
                                                                    <i class="fas fa-lg fa-grip-lines"></i>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="pl-3 pr-2 py-2 mb-2 optionList" style="border-left: 1px solid #CCCCCC; background-color: #F5F5F5;">
                                                            <span>This header has no options.</span>
                                                        </div>
                                                        <hr class="my-0">
                                                    </div>
                                                `);
                                            }
                                        });
                                    });

                                    $(document).on("click", ".delHeader", function ()
                                    {
                                        let headerID = $(this).attr("id").split("_")[0];
                                        let header = $(this).parent().parent().parent().parent();
                                        $.ajax(
                                        {
                                            type: 'POST',
                                            url: 'del-navigation.php',
                                            data: 
                                            {
                                                ID: headerID
                                            },
                                            success: function(data) 
                                            {
                                                $(header).remove();
                                            }
                                        });
                                    });

                                    $(document).on("click", ".delOption", function ()
                                    {
                                        let optionID = $(this).attr("id").split("_")[0];
                                        let option = $(this).parent().parent().parent();
                                        $.ajax(
                                        {
                                            type: 'POST',
                                            url: 'del-navigation.php',
                                            data: 
                                            {
                                                ID: optionID
                                            },
                                            success: function(data) 
                                            {
                                                if($(option).parent().children().length == 1)
                                                {
                                                    $(option).parent().append("<span>This question has no options.</span>");
                                                }
                                                $(option).remove();
                                            }
                                        });
                                    });

                                    $(document).on("click", ".addOption", function ()
                                    {
                                        let headerID = $(this).attr("id").split("_")[0];
                                        let header = $(this).parent().parent();
                                        $.ajax(
                                        {
                                            type: 'POST',
                                            url: 'add-navigation-option.php',
                                            data: 
                                            {
                                                parentID: headerID
                                            },
                                            success: function(optionID) 
                                            {
                                                console.log($(header).next().children().not("span").length);
                                                let margin = $(header).next().children().not("span").length >= 1 ? "2" : "0";
                                                $(header).next().find("span").remove();

                                                $(header).next().append(`
                                                    <div class="row mt-${margin}">
                                                        <div class="col-3">
                                                            <input type="text" class="form-control" name="navigationOptionTitles[]" id="${optionID}_title" placeholder="Navigation Title...">
                                                            <input type="hidden" name="navigationOptionIDs[]" value="${optionID}" hidden>
                                                        </div>
                                                        <div class="col-3">
                                                            <input type="text" class="form-control" name="navigationOptionIcons[]" id="${optionID}_icon" placeholder="Navigation Icon...">
                                                        </div>
                                                        <div class="col-3">
                                                            <input type="text" class="form-control" name="navigationOptionFilePaths[]" id="${optionID}_filePath" placeholder="Navigation File Path...">
                                                        </div>
                                                        <div class="col-1 switchContainer">
                                                            <label class="switch mb-0">
                                                                <input type="checkbox" name="navigationOptionActive[]" class="criteriaSelector" value="${optionID}" checked>
                                                                <span class="slider" style="width: 40px;"></span>
                                                            </label>
                                                        </div>
                                                        <div class="col-2 row">
                                                            <div class="col-9">
                                                                <button type="button" class="btn btn-block btn-danger delOption" id="${optionID}_removeOption">Remove</button>
                                                            </div>
                                                            <div class="col-3 d-flex justify-content-end align-items-center dragIconOption">
                                                                <i class="fas fa-lg fa-grip-lines"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                `);
                                            }
                                        });
                                    });
                                </script>
                            </div>
                            <div class="tab-pane" id="learnerTabs" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Learner Tabs</h4>
                                        <hr class="mt-2 mb-0">
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="onboardingForm" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title section_title">Onboarding Pages</h4>
                                        <hr class="mt-2 mb-0">
                                        <div id="onboardingPages">
                                            <?php
                                                $onboardingPages = $scdb->get_results("SELECT * FROM onboardingPages ORDER BY step ASC;");
                                                foreach ($onboardingPages as $page)
                                                {
                                            ?>
                                                    <div style="background-color: #FFFFFF;">
                                                        <div class="row py-2">
                                                            <div class="col-4">
                                                                <input type="text" class="form-control" name="onboardingPageTitles[]" id="<?= $page->ID; ?>_pageTitle" value="<?= $page->title; ?>" placeholder="Page Title...">
                                                                <input type="hidden" name="onboardingPageIDs[]" value="<?= $page->ID; ?>" hidden>
                                                            </div>
                                                            <div class="col-5">
                                                                <input type="text" class="form-control" name="onboardingPageURLs[]" id="<?= $page->ID; ?>_url" value="<?= $page->url; ?>" placeholder="Page URL...">
                                                            </div>
                                                            <div class="col-1 switchContainer">
                                                                <label class="switch mb-0">
                                                                    <input type="checkbox" name="onboardingPageActive[]" class="criteriaSelector" value="<?= $page->ID; ?>" <?php echo $page->active == 1 ? "checked" : null ?>>
                                                                    <span class="slider" style="width: 40px;"></span>
                                                                </label>
                                                            </div>
                                                            <div class="col-2 row">
                                                                <div class="col-9">
                                                                    <button type="button" class="btn btn-block btn-danger delPage" id="<?= $page->ID; ?>_removePage">Remove</button>
                                                                </div>
                                                                <div class="col-3 d-flex justify-content-end align-items-center dragIcon">
                                                                    <i class="fas fa-lg fa-grip-lines"></i>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr class="my-0">
                                                    </div>
                                            <?php
                                                }
                                            ?>
                                        </div>
                                        <button type="button" class="addHeader btn btn-md btn-success mt-2">Add Header</button>
                                    </div>
                                </div>

                                <script>
                                    $("#onboardingPages").sortable(
                                    {
                                        handle: ".dragIcon",
                                        containment: "parent",
                                        start: function(event, ui) 
                                        {
                                            ui.item.css(
                                            {
                                                "box-shadow": "0px 10px 15px rgba(0, 0, 0, 0.2)",
                                                "z-index": "1000",
                                                "background-color": "#FFFFFF",
                                                "border-radius": "5px"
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
                                </script>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title section_title">Update Setup</h4>
                                <hr class="mt-2 mb-0">
                                <div class="row py-2">
                                    <div class="col-8 d-flex align-items-center"><strong>Temporary Edit:</strong></div>
                                    <div class="col-4">
                                        <button type="submit" name="updateSetup" value="updateSetup" class="btn btn-success btn-block">Temporary Edit</button>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Update Preset:</strong></div>
                                    <div class="col-4">
                                        <select name="saveAsPreset" id="saveAsPreset" class="form-control">
                                            <option value="">--- Please Select ---</option>
                                            <?php
                                                $presets = $scdb->get_results("SELECT * FROM setupPresets ORDER BY presetName ASC;");
                                                foreach ($presets as $preset) 
                                                {
                                            ?>
                                                    <option value="<?= $preset->ID; ?>"><?= $preset->presetName; ?></option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <button type="submit" name="updatePreset" value="updatePreset" class="btn btn-success btn-block">Update Preset</button>
                                    </div>
                                </div>
                                <hr class="my-0">
                                <div class="row py-2">
                                    <div class="col-4 d-flex align-items-center"><strong>Create Preset:</strong></div>
                                    <div class="col-4">
                                        <input type="text" name="newPreset" class="form-control" placeholder="Preset Name...">
                                    </div>
                                    <div class="col-4">
                                        <button type="submit" name="createPreset" value="createPreset" class="btn btn-success btn-block">Create Preset</button>
                                    </div>
                                </div>
                                <hr class="my-0">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <style>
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
        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->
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
</body>

</html>