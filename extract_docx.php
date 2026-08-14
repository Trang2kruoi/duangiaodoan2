<?php
$file = 'd:/DATN/Bài-viết/Máy Chấm Công Nhận Diện Khuôn Mặt Ronald Jack FA210.docx';
$zip = new ZipArchive;
if ($zip->open($file) === TRUE) {
    echo "Contents of word/media:\n";
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $stat = $zip->statIndex($i);
        if (strpos($stat['name'], 'word/media/') === 0) {
            echo $stat['name'] . " (" . $stat['size'] . " bytes)\n";
        }
    }
    
    $xml = $zip->getFromName('word/document.xml');
    $zip->close();
    
    $xml = str_replace('</w:p>', "\n\n", $xml);
    $text = strip_tags($xml);
    echo "\nText snippet (first 1000 chars):\n";
    echo mb_substr($text, 0, 1000);
} else {
    echo "Failed to open zip";
}
?>
