<?php

namespace App\Console\Commands;

use App\Catalog\Package;
use App\Catalog\PortCatalog;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

#[Signature('ports:refresh-stats')]
#[Description('Pull download and star counts from Packagist into data/stats.json')]
class RefreshPackageStats extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(PortCatalog $catalog): int
    {
        $statsPath = $catalog->path('stats.json');
        $previous = is_file($statsPath) ? json_decode(file_get_contents($statsPath), true) : [];
        $stats = [];
        $failures = 0;

        $this->withProgressBar($catalog->packages()->chunk(20), function ($chunk) use (&$stats, &$failures, $previous): void {
            $responses = Http::pool(fn (Pool $pool) => $chunk->map(
                fn (Package $package) => $pool->as($package->name)
                    ->timeout(15)
                    ->get("https://packagist.org/packages/{$package->name}.json")
            )->all());

            foreach ($responses as $name => $response) {
                $package = $response instanceof Response && $response->successful() ? $response->json('package') : null;

                if ($package === null) {
                    $failures++;
                    $stats[$name] = $previous['packages'][$name] ?? [];

                    continue;
                }

                $stats[$name] = [
                    'total_downloads' => (int) ($package['downloads']['total'] ?? 0),
                    'monthly_downloads' => (int) ($package['downloads']['monthly'] ?? 0),
                    'stars' => (int) ($package['github_stars'] ?? $package['favers'] ?? 0),
                ];
            }
        });

        ksort($stats);

        file_put_contents($statsPath, json_encode([
            'generated_at' => now()->toIso8601String(),
            'packages' => $stats,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n");

        $this->newLine(2);

        if ($failures > 0) {
            $this->components->warn("Could not fetch {$failures} package(s); kept their previous stats.");
        }

        $this->components->info('Refreshed stats for '.count($stats).' packages.');

        return self::SUCCESS;
    }
}
