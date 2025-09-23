<?php
try {
    $redis = new Redis();
    $redis->connect('127.0.0.1', 6888);
    echo "Redis is running on port 6888";
} catch (Exception $e) {
    echo "Redis connection failed: " . $e->getMessage();
}
?>
