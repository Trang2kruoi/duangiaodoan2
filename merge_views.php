<?php
$aboutPath = __DIR__ . '/resources/views/about.blade.php';
$servicesPath = __DIR__ . '/resources/views/services/index.blade.php';

$aboutContent = file_get_contents($aboutPath);
$servicesContent = file_get_contents($servicesPath);

// Extract the body from services
// From <div class="section-header text-center"> to the end before </div>\n@endsection
preg_match('/<div class="section-header text-center">.*<div class="cta-section[^>]+>.*?<\/div>/s', $servicesContent, $matches);
if (!empty($matches)) {
    $servicesBody = $matches[0];
    
    // Change h1 to h2 in services section for better SEO hierarchy
    $servicesBody = str_replace('<h1 class="section-title">', '<h2 class="section-title">', $servicesBody);
    $servicesBody = str_replace('</h1>', '</h2>', $servicesBody);
    
    // Replace the end of about.blade.php with the new content
    $replacement = "    </section>\n\n    <!-- DỊCH VỤ (Tích hợp từ trang dịch vụ cũ) -->\n    <hr style=\"margin: 60px 0; border: 0; border-top: 1px solid #eaeaea;\">\n    " . $servicesBody . "\n</div>\n@endsection";
    
    $aboutContent = preg_replace('/    <\/section>\s*<\/div>\s*@endsection/s', $replacement, $aboutContent);
    
    file_put_contents($aboutPath, $aboutContent);
    echo "Successfully merged!";
} else {
    echo "Could not find services body.";
}
