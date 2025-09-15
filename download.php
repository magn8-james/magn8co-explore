<?php
include 'load.php';

$file = $_GET['file'] ?? '';
$filepath = PATH . '/uploaded_docs/' . $file;

if (file_exists($filepath)) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $file . '"');
    readfile($filepath);
    exit;
}

echo "File not found";
