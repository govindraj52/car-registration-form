<?php
declare(strict_types=1);

/*
 * Database connection configuration.
 * Update DB_USER and DB_PASS to match your local MySQL account.
 */
const DB_HOST = '127.0.0.1';
const DB_NAME = 'car_registration_db';
const DB_USER = 'root';
const DB_PASS = ''; // Enter your MySQL password here if one is configured.

function getPDO(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
