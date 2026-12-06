<?php
require_once __DIR__.'/config.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
function db(): mysqli {
    static $connection;
    if (!$connection) { $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME); $connection->set_charset('utf8mb4'); }
    return $connection;
}
