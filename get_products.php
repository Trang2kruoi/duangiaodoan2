<?php
$host = '103.200.23.142';
$db   = 'protechs_webdatn';
$user = 'protechs_dangnhap';
$pass = 'Trang28052006@';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

$stmt = $pdo->query('
    SELECT c.Name as CategoryName, p.Name as ProductName
    FROM Products p
    LEFT JOIN Categories c ON p.CategoryId = c.Id
    ORDER BY c.Name, p.Name
');

$results = $stmt->fetchAll();

if (empty($results)) {
    echo "Không có sản phẩm nào.";
} else {
    foreach ($results as $row) {
        $category = $row['CategoryName'] ?: 'Không có danh mục';
        echo "- Danh mục: " . $category . " | Sản phẩm: " . $row['ProductName'] . "\n";
    }
}
?>
