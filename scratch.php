<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$tables = DB::select('SELECT table_name FROM information_schema.tables WHERE table_schema = \'public\'');
foreach($tables as $table) {
    echo $table->table_name . PHP_EOL;
    foreach(Schema::getColumnListing($table->table_name) as $col) {
        echo '  - ' . $col . PHP_EOL;
    }
}
