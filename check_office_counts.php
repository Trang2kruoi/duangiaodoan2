<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$p = App\Models\Product::where('CategoryId', 21)->get(); 
$pc = 0; $kb = 0; $cam = 0; $lap = 0; $srv = 0; 
foreach($p as $x) { 
    $n = strtolower($x->Name); 
    if(strpos($n, 'pc') !== false || strpos($n, 'máy trạm') !== false) {
        $pc++; 
    } elseif(strpos($n, 'phím') !== false) {
        $kb++; 
    } elseif(strpos($n, 'camera') !== false) {
        $cam++; 
    } elseif(strpos($n, 'laptop') !== false) {
        $lap++; 
    } elseif(strpos($n, 'máy chủ') !== false || strpos($n, 'server') !== false || strpos($n, 'nas') !== false || strpos($n, 'synology') !== false) {
        $srv++; 
    } else {
        echo 'Unknown: ' . $x->Name . "\n"; 
        // fallback might be mouse/headphone
        if (strpos($n, 'chuột') !== false || strpos($n, 'tai nghe') !== false) {
            // These are accessories too
        }
    }
} 
echo "PC:$pc KB:$kb Cam:$cam Lap:$lap Srv:$srv\n";
