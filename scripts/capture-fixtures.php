<?php

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

$expected = realpath(base_path('docs/work/assignment-preview.sqlite'));
$actual = realpath(DB::connection()->getDatabaseName());

if (DB::getDriverName() !== 'sqlite' || ! $expected || $actual !== $expected) {
    throw new RuntimeException('Screenshot fixtures require the separate assignment-preview.sqlite database.');
}

if (($argv[1] ?? '') === 'reset') {
    Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
    echo "Screenshot database restored.\n";
} elseif (($argv[1] ?? '') === 'empty-catalogue') {
    DB::transaction(function () {
        foreach (['carts', 'transaction_details', 'transactions', 'products', 'categories'] as $table) {
            DB::table($table)->delete();
        }
    });
    echo "Empty catalogue fixtures prepared.\n";
} else {
    throw new RuntimeException('Unknown screenshot fixture action.');
}
