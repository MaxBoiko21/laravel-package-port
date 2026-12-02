<?php

use App\Catalog\PortCatalog;

/*
 * Guards the real data/ directory, so contributor pull requests fail CI with a
 * readable message instead of breaking the site.
 */

test('every catalog data file is valid', function () {
    $catalog = new PortCatalog(base_path('data'));

    $catalog->validate();

    expect($catalog->packages())->not->toBeEmpty()
        ->and($catalog->languages())->not->toBeEmpty();
});

test('language keys are unique', function () {
    $keys = (new PortCatalog(base_path('data')))->languages()->pluck('key');

    expect($keys->duplicates())->toBeEmpty();
});
