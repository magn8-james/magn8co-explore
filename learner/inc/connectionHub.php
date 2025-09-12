<?php
use ezsql\Database;
use ezsql\Database\ez_pdo;
try {
    $scdb = Database::initialize('pdo', ['mysql:host=localhost;dbname=magn8designs_demoadmin;charset=utf8', 'magn8designs_maguser23', 'M8Co.2023!!!']);
    $petdb = Database::initialize('pdo', ['mysql:host=localhost;dbname=magn8co_petadmin;charset=utf8', 'magn8co_petuser', 'PeTxI.2023!!!'], true);
} catch (Exception $e) {
    die($e->getMessage());
}

