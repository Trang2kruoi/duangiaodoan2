<?php
$ch = curl_init('https://source.unsplash.com/random/600x400?router,network');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_NOBODY, true);
$res = curl_exec($ch);
echo $res;
