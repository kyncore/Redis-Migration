<?php

// Load environment variables from .env file
require 'vendor/autoload.php';
use Dotenv\Dotenv;

// Load environment variables from .env
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$mysqlHost = $_ENV['MYSQL_HOST'];
$mysqlUser = $_ENV['MYSQL_USER'];
$mysqlPassword = $_ENV['MYSQL_PASSWORD'];
$mysqlDb = 'fukui_stg_db';

$redisHost = $_ENV['REDIS_HOST'];
$redisPort = $_ENV['REDIS_PORT'];

// MySQL connection
$pdo = new PDO("mysql:host=$mysqlHost;dbname=$mysqlDb", $mysqlUser, $mysqlPassword);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
echo "Hello PHP!!";
// Fetch data from MySQL
function fetchDataFromMySQL($pdo) {
    $sql = "SELECT * FROM ms_sho_detail LIMIT 5000";
    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $rows;
}

// Cache data to Redis
function cacheToRedis($data) {
    $redis = new Redis();
    $redis->connect($GLOBALS['redisHost'], $GLOBALS['redisPort']);

    foreach ($data as $row) {
        $key = "SHOHINCD:" . $row['SHOHINCD'];
        $key = "HINBAN:" . $row['HINBAN'];
        $key = "YEAR:" . $row['YEAR'];
        $key = "SEASON:" . $row['SEASON'];
        $key = "BRCD:" . $row['BRCD'];
        $key = "ITEMCD:" . $row['ITEMCD'];
        $key = "STRDLVDATE:" . $row['STRDLVDATE'];
        $key = "UPDSTATUS:" . $row['UPDSTATUS'];
        $key = "VENDKBNCD:" . $row['VENDKBNCD'];
        $key = "CLCD:" . $row['CLCD'];
        $key = "CLNAME:" . $row['CLNAME'];
        $key = "SZCD:" . $row['SZCD'];
        $key = "SZNAME:" . $row['SZNAME'];
        $key = "SHOGENDER:" . $row['SHOGENDER'];
        $key = "GROUPCD:" . $row['GROUPCD'];
        $key = "HINMEI:" . $row['HINMEI'];
        $key = "LABELCD:" . $row['LABELCD'];
        $key = "GYTCD:" . $row['GYTCD'];
        $key = "BRNAMECD:" . $row['BRNAMECD'];
        $key = "BRNAMEMEI:" . $row['BRNAMEMEI'];
        $key = "BRNAMEKN:" . $row['BRNAMEKN'];
        $key = "CTGRYCD:" . $row['CTGRYCD'];
        $key = "SUBCTGRYCD:" . $row['SUBCTGRYCD'];
        $key = "CREDATE:" . $row['CREDATE'];
        $redis->hmset($key, $row); // Store the row as a Redis hash
        echo "Cached data: " . json_encode($row) . "\n";
    }

    echo "Data cached to Redis successfully.\n";
}

try {
    $data = fetchDataFromMySQL($pdo);

    if (count($data) > 0) {
        cacheToRedis($data);
    } else {
        echo "No data found in MySQL.\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

