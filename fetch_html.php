<?php
    $host = '103.200.23.142';
    $db   = 'protechs_webdatn';
    $user = 'protechs_dangnhap';
    $pass = 'Trang28052006@';
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $stmt = $pdo->query("SELECT Id FROM Products WHERE Name LIKE '%FA210%'");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $url = "http://localhost:8000/products/detail/" . $row['Id'];
        echo "Fetching $url ...\n";
        $html = file_get_contents($url);
        
        $pos = strpos($html, 'Thông Số Kỹ Thuật');
        if ($pos !== false) {
            $start = max(0, $pos - 400);
            $end = min(strlen($html), $pos + 800);
            echo substr($html, $start, $end - $start);
        } else {
            echo "Text not found in HTML\n";
        }
    } else {
        echo "Product not found in DB\n";
    }
?>
