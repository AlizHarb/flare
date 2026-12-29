<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

test('flare style and script directives render', function () {
    config([
        'flare.asset_path' => '/vendor/flare/flare.js',
        'flare.css_path' => '/vendor/flare/flare.css',
    ]);

    $styles = Blade::render('@flareStyles');
    $scripts = Blade::render('@flareScripts');

    expect($styles)->toContain('rel="stylesheet"')
        ->toContain('/vendor/flare/flare.css');
    expect($scripts)->toContain('<script')
        ->toContain('/vendor/flare/flare.js');
});

test('flare toasts component renders', function () {
    $html = Blade::render('<x-flare::toasts />');

    expect($html)->toContain('wire:id');
});
