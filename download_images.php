<?php
$url = 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?q=80&w=600&auto=format&fit=crop';
$local = 'products/logitech-gpro.jpg';

$context = stream_context_create([
    'http' => [
        'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36\r\n"
    ],
    'ssl' => [
        'verify_peer' => false,
        'verify_peer_name' => false
    ]
]);

$path = __DIR__ . '/public/images/' . $local;
$content = @file_get_contents($url, false, $context);
if ($content) {
    file_put_contents($path, $content);
    echo "Downloaded $local\n";
} else {
    echo "Failed to download $url\n";
}
