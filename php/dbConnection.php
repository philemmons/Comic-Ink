<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

//echo "Initializing database connection...\n";

$appName = $_ENV['APP_NAME'] ?? 'Comic-Ink';
$appEnvironment = $_ENV['APP_ENV'];

function getDBConnection()
{
    /*******  UPdated 10.20.23
    // https://devcenter.heroku.com/articles/jawsdb#using-jawsdb-with-php
    $url = getenv('JAWSDB_URL');
    $dbparts = parse_url($url);
    $host = $dbparts['host'];
    $username = $dbparts['user'];
    $password = $dbparts['pass'];
    $dbname= ltrim($dbparts['path'],'/');
     *******/

    $dbHost = $_ENV['DB_HOST'];
    $dbUser = $_ENV['DB_USER'];
    $dbPW = $_ENV['DB_PASSWORD'];
    $dbName = $_ENV['DB_NAME'];

    try {
        // Creating database connection
        $dbConn = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPW);
        // Setting Error handling to Exception
        $dbConn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        //echo "Connected successfully";
    } catch (PDOException $e) {
        echo "There was an issue connecting with the database! Error: $e";
        http_response_code(503);
        exit('Service temporarily unavailable.');
    }
    return $dbConn;
}
