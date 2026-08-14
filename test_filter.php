<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\ProductController;

$req = Request::create('/products', 'GET', [
    'min_price' => 10000000,
    'max_price' => 20000000
]);

$controller = new ProductController();
$view = $controller->index($req);

$products = $view->gatherData()['products'];
echo "Found " . count($products) . " products.\n";
foreach($products as $p) {
    echo $p->Name . " - " . $p->Price . "\n";
}
