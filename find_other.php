<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$p = App\Models\Product::where('CategoryId', 21)->get();
foreach($p as $x) {
    $n = strtolower($x->Name);
    if(strpos($n, 'camera') !== false) {
        echo 'Cam: '.$x->Name."\n";
    } elseif(strpos($n, 'pc') === false && strpos($n, 'máy trạm') === false && strpos($n, 'phím') === false && strpos($n, 'máy chủ') === false && strpos($n, 'server') === false && strpos($n, 'nas') === false && strpos($n, 'synology') === false) {
        echo 'Other: '.$x->Name."\n";
    }
}
