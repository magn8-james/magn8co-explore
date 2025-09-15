<?php
require_once __DIR__ . "/../../vendor/autoload.php";

use ezsql\Database;

try {
    $scdb = Database::initialize('pdo', ['mysql:host=45.145.100.187;dbname=magn8co_explore;charset=utf8', 'magn8co_exploreuser', '4J8do9Pb33YW0fVP']);
    $demodb = Database::initialize('pdo', ['mysql:host=45.145.100.187;dbname=magn8co_thehub;charset=utf8', 'magn8co_thehub', '59JA3X9XupydIojP'], true);
    $lardb = Database::initialize('pdo', ['mysql:host=45.145.100.187;dbname=magn8co_larsdb;charset=utf8', 'magn8co_larsdb', 'eCNR62Avor944Xty'], true);

    $hubDB = Database::initialize("pdo", ["mysql:host=45.145.100.187;dbname=newm8co_devadmin;charset=utf8", "newm8co_devuser", "I7MGePqeANuX"], true);

    $baseDB = Database::initialize('pdo', ['mysql:host=45.145.100.187;dbname=magn8co_launchadmin;charset=utf8', 'magn8co_launchuser', 'pPT0ML5co294oHMd'], true);
    $syncDB = Database::initialize('pdo', ['mysql:host=45.145.100.187;dbname=magn8co_gittest;charset=utf8', 'magn8co_gittestuser', '8lEZLJO)A@3c'], true);
} 
catch (Exception $e) 
{
    die($e->getMessage());
}