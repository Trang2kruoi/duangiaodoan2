<?php
$query = urlencode("iPhone 15 Pro Max 1TB");
$url = "https://www.bing.com/images/search?q=$query";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.0.0 Safari/537.36');
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$html = curl_exec($ch);
curl_close($ch);
if ($html) {
    preg_match_all('/<img[^>]+src=["\'](https:\/\/tse\d+\.mm\.bing\.net\/th\?id=[^"\']+)["\']/i', $html, $matches);
    if (!empty($matches[1])) {
        echo "Found: " . $matches[1][0] . "\n";
    } else {
        echo "No image found in HTML\n";
    }
} else {
    echo "Failed to fetch Yahoo: " . curl_error($ch) . "\n";
}
