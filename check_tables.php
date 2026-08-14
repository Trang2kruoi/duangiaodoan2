<?php
$pdo = new PDO('mysql:host=103.200.23.142;charset=utf8mb4', 'protechs_dangnhap', 'Trang28052006@');
$stmt = $pdo->query('SHOW DATABASES');
foreach($stmt->fetchAll(PDO::FETCH_COLUMN) as $db) {
    echo $db . "\n";
    try {
        $stmt2 = $pdo->query('SHOW TABLES IN `' . $db . '`');
        foreach($stmt2->fetchAll(PDO::FETCH_COLUMN) as $t) {
            echo "  - " . $t . "\n";
        }
    } catch(Exception $e) {}
}
