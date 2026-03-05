<?php

// Load environment variables from .env file
require 'vendor/autoload.php';
use Dotenv\Dotenv;

// Load environment variables from .env
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Redis connection settings
$redisHost = $_ENV['REDIS_HOST'];
$redisPort = $_ENV['REDIS_PORT'];

// Connect to Redis
$redis = new Redis();
$redis->connect($redisHost, $redisPort);

// Function to fetch data from Redis using the key
function fetchDataFromRedis($key)
{
    global $redis;

    // Fetch the data stored as a Redis hash
    $data = $redis->hGetAll($key);

    if ($data) {
        return $data;
    } else {
        echo "No data found for key: $key\n";
        return null;
    }
}

// $allKeys = $redis->keys("SHOHINCD:*"); 

// if (count($allKeys) > 0) {
//     echo "Found keys in Redis:\n";
//     foreach ($allKeys as $key) {
//         $data = fetchDataFromRedis($key);
//         if ($data) {
//             echo "Data for key $key:\n";
//             print_r($data);
//         }
//     }
// } else {
//     echo "No matching keys found in Redis.\n";
// }
$iterator = null;
$allKeys = [];
do {
    list($iterator, $keys) = $redis->scan($iterator,"SHOHINCD:*");
    // print_r("Keys: " . $keys);
    if (!is_array($keys)) {
        $keys = [$keys];
    }
    $allKeys = array_merge($allKeys, $keys);
} while ($iterator > 0);

if (count($allKeys) > 0) {
    echo "Found keys in Redis:\n";
    foreach ($allKeys as $key) {
        $data = fetchDataFromRedis($key);
        if ($data) {
            echo "Data for key $key:\n";
            print_r($data);
        }
    }
} else {
    echo "No matching keys found in Redis.\n";
}