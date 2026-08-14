<?php
$xmlPath = 'd:\DATN\temp_camerahikvision\word\document.xml';
if (!file_exists($xmlPath)) {
    die("File not found: " . $xmlPath);
}
$xml = simplexml_load_file($xmlPath);
$xml->registerXPathNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
$paragraphs = $xml->xpath('//w:p');

$content = "";
foreach ($paragraphs as $p) {
    $texts = $p->xpath('.//w:t');
    $paragraphText = "";
    foreach ($texts as $t) {
        $paragraphText .= (string)$t;
    }
    if (trim($paragraphText) !== "") {
        $content .= trim($paragraphText) . "\n";
    }
}
echo "--- EXTRACTED TEXT ---\n";
echo $content;
?>
