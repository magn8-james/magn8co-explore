<?php
use ezsql\Database;
use ezsql\Database\ez_pdo;
try {
    $scdb = Database::initialize('pdo', ['mysql:host=localhost;dbname=magn8co_explore;charset=utf8', 'magn8co_exploreuser', '4J8do9Pb33YW0fVP']);
    $demodb = Database::initialize('pdo', ['mysql:host=localhost;dbname=magn8co_thehub;charset=utf8', 'magn8co_thehub', '59JA3X9XupydIojP'], true);
    $lardb = Database::initialize('pdo', ['mysql:host=localhost;dbname=magn8co_larsdb;charset=utf8', 'magn8co_larsdb', 'eCNR62Avor944Xty'], true);
} catch (Exception $e) {
    die($e->getMessage());
}

