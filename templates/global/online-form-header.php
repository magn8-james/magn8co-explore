<!DOCTYPE html>
<html lang="en">
<?php
// error_reporting(E_ALL);
// ini_set("display_errors", 1);
$icon_path = '../assets/images/redstone-favicon.png';
$title = strtoupper(img_prefix()) . ' | powered by magn8';
?>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo $icon_path ?>">
    <title><?php echo $title ?> NCT | Online Form | powered by magn8</title>
    <link href="../dist/css/style.min.css" rel="stylesheet">
    <script src="../assets/node_modules/jquery/jquery-3.2.1.min.js"> </script>
    <link href="../dist/css/pages/dashboard1.css" rel="stylesheet">
    <link href="../dist/css/online.css" rel="stylesheet">
    <link href="../dist/css/assessment.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="../assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="../assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css">
    <link href="../assets/node_modules/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
</head>