<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$data = [
    'category_id' => 1,
    'name' => 'Test',
    'slug' => 'test-1',
    'description' => 'Test',
    'price' => '100',
    'stock_quantity' => 10,
    'is_active' => true,
    'product_type' => 'preorder',
    'shipping_type' => 'standard_fee',
    'preorder_deposit_type' => 'fixed_amount',
    'preorder_deposit_value' => '',
    'expected_arrival_date' => null,
];

try {
    $p = App\Models\Product::updateOrCreate(['id' => null], $data);
    echo "SUCCESS\n";
} catch (\Exception $e) {
    echo "ERROR: " . get_class($e) . " - " . $e->getMessage() . "\n";
}
