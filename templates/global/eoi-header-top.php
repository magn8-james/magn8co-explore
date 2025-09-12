<!DOCTYPE html>
<html lang="en">
<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
$icon_path = '../assets/images/magn8-favicon.png';
$title = strtoupper(img_prefix()) . ' | powered by magn8';
?>

<script>
    function setCSSVariables() {
        //NOTE USE THIS TO SET VARIABLES FOR ALL THEMED ELEMENTS IE BUTTONS, TEXT, SIDEBAR ETC
        var r = document.querySelector(':root');
        r.style.setProperty('--primaryColour', '<?php echo header_colour(); ?>');
        r.style.setProperty('--secondaryColour', '<?php echo secondary_colour(); ?>');
        r.style.setProperty('--topbarColour', '<?php echo topbar_colour(); ?>');
        r.style.setProperty('--textColour', '<?php echo text_colour(); ?>');
        r.style.setProperty('--sectionColour', '<?php echo section_colour(); ?>');
    }
    setCSSVariables();
</script>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo $icon_path ?>">
    <title><?php echo $title ?> | Expression of Interest | powered by magn8</title>
    <link href="../dist/css/style.min.css" rel="stylesheet">
    <script src="../assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <link href="../dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="../dist/css/custom.css" rel="stylesheet">
    <style>
        #example thead tr th,
        .pagination .active .page-link,
        .branding-button {
            background-color: <?php echo header_colour() ?>;
            border-color: <?php echo header_colour() ?>;
            color: #FFFFFF;
        }

        .breadcrumb .active {
            color: <?php echo header_colour() ?> !important;
        }

        .branding-button:hover {
            background-color: <?php echo secondary_colour() ?>;
            border-color: <?php echo secondary_colour() ?>;
        }
    </style>