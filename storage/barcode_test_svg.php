<?php
require __DIR__ . '/../vendor/autoload.php';

try {
    $g = new Picqer\Barcode\BarcodeGeneratorSVG();
    $svg = $g->getBarcode('TEST123', Picqer\Barcode\BarcodeGenerator::TYPE_CODE_128);
    echo 'len:'.strlen($svg) . PHP_EOL;
    $out = __DIR__ . '/barcode_test.svg';
    file_put_contents($out, $svg);
    echo 'wrote: '. $out . PHP_EOL;
} catch (Throwable $e) {
    echo 'ERROR: ' . $e->getMessage() . PHP_EOL;
}
