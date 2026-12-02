<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->directory = storage_path('framework/testing/catalog-stats');
    File::copyDirectory(base_path('tests/Fixtures/catalog'), $this->directory);
    config(['ports.data_path' => $this->directory]);
});

afterEach(fn () => File::deleteDirectory(storage_path('framework/testing')));

test('it writes packagist stats and keeps old values when a fetch fails', function () {
    Http::preventStrayRequests();
    Http::fake([
        'packagist.org/packages/acme/popular.json' => Http::response(['package' => [
            'downloads' => ['total' => 123456, 'monthly' => 7890],
            'github_stars' => 42,
        ]]),
        'packagist.org/packages/acme/quiet.json' => Http::response(status: 500),
    ]);

    $this->artisan('ports:refresh-stats')
        ->expectsOutputToContain('Could not fetch 1 package(s)')
        ->assertSuccessful();

    $stats = json_decode(File::get("{$this->directory}/stats.json"), true);

    expect($stats['packages']['acme/popular'])->toBe([
        'total_downloads' => 123456,
        'monthly_downloads' => 7890,
        'stars' => 42,
    ])->and($stats['packages']['acme/quiet'])->toBe([
        'total_downloads' => 9000,
        'monthly_downloads' => 10,
        'stars' => 5,
    ])->and($stats['generated_at'])->not->toBe('2026-11-01T00:00:00+00:00');
});
