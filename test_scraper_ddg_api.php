<?php
$query = "iPhone 15 Pro Max";
$url = "https://duckduckgo.com/?q=" . urlencode($query) . "&t=h_&iax=images&ia=images";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124');
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$html = curl_exec($ch);

if (preg_match('/vqd=([\'"]?)(.*?)\1/', $html, $matches)) {
    $vqd = $matches[2];
    $apiUrl = "https://duckduckgo.com/i.js?q=" . urlencode($query) . "&o=json&vqd=" . urlencode($vqd);
    
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    $json = curl_exec($ch);
    $data = json_decode($json, true);
    
    if (isset($data['results']) && count($data['results']) > 0) {
        echo "SUCCESS! Found image: " . $data['results'][0]['image'] . "\n";
    } else {
        echo "No results in JSON\n";
    }
} else {
    echo "No VQD found. Blocked?\n";
}
curl_close($ch);
