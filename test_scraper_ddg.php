<?php
$query = urlencode("iPhone 15 Pro Max");
$url = "https://html.duckduckgo.com/html/?q=$query+image";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124');
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$html = curl_exec($ch);
curl_close($ch);

if ($html) {
    preg_match_all('/<img[^>]+src=["\']([^"\']+)["\']/i', $html, $matches);
    print_r($matches[1]);
} else {
    echo "Failed to fetch\n";
}
