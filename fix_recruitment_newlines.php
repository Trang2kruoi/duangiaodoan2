<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\RecruitmentPost;

$posts = RecruitmentPost::all();
foreach ($posts as $post) {
    // Replace literal '\n' string with actual newline character
    $post->Description = str_replace('\n', "\n", $post->Description);
    $post->Requirements = str_replace('\n', "\n", $post->Requirements);
    $post->Benefits = str_replace('\n', "\n", $post->Benefits);
    $post->save();
}

echo "Successfully replaced literal \\n with actual newlines in all recruitment posts!\n";
