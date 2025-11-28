<?php
require __DIR__ . '/../vendor/autoload.php';

try {
    $g = new Picqer\Barcode\BarcodeGeneratorPNG();
    $png = $g->getBarcode('TEST123', Picqer\Barcode\BarcodeGenerator::TYPE_CODE_128);
    echo 'len:'.strlen($png) . PHP_EOL;
    $out = __DIR__ . '/barcode_test.png';
    file_put_contents($out, $png);
    echo 'wrote: '. $out . PHP_EOL;
} catch (Throwable $e) {
    echo 'ERROR: ' . $e->getMessage() . PHP_EOL;
}
