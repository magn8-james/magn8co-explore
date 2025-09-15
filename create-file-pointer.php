<?php
include "load.php"; 

$filepath = isset($_POST["filepath"]) ? addslashes($_POST["filepath"]) : "";

echo generateFilePointer($filepath);