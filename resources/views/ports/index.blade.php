@use('Illuminate\Support\Number')
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Which of the most popular Laravel PHP packages have been ported to the {{ $languages->pluck('name')->join(', ', ' and ') }} versions of Laravel, and which still need a port.">

        <title>Laravel Package Port Status</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-zinc-50 font-sans text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex max-w-screen-2xl flex-col gap-10 px-4 py-10 sm:px-6 lg:px-8">
            <header class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="flex max-w-3xl flex-col gap-3">
                    <p class="text-sm font-semibold tracking-wide text-red-600 uppercase dark:text-red-400">Laravel, beyond PHP</p>
                    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Laravel Package Port Status</h1>
                    <p class="text-base text-zinc-600 dark:text-zinc-400">
                        Laravel now runs in more than PHP. This tracks the {{ $packages->count() }} most-used Laravel PHP packages
                        and whether each one has been ported to {{ $languages->pluck('name')->join(', ', ' and ') }}.
                        Find something to build, or tell us about a port we're missing.
                    </p>
                </div>

                <div class="flex shrink-0 flex-wrap gap-3">
                    <a href="{{ $repositoryUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-zinc-700 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200">
                        Contribute on GitHub
                    </a>
                    <a href="{{ $addPackageUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2 text-sm font-medium text-zinc-900 shadow-sm ring-1 ring-zinc-300 hover:bg-zinc-50 dark:bg-zinc-900 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-800">
                        Add a package
                    </a>
                    <a href="{{ route('ports.json') }}" class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2 text-sm font-medium text-zinc-900 shadow-sm ring-1 ring-zinc-300 hover:bg-zinc-50 dark:bg-zinc-900 dark:text-zinc-100 dark:ring-zinc-700 dark:hover:bg-zinc-800">
                        JSON
                    </a>
                </div>
            </header>

            <section class="grid gap-4 md:grid-cols-2" aria-label="Progress by language">
                @foreach ($summaries as $summary)
                    <div class="flex flex-col gap-4 rounded-xl bg-white p-5 shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 dark:ring-zinc-800">
                        <div class="flex items-baseline justify-between gap-4">
                            <div>
                                <h2 class="text-lg font-semibold">{{ $summary['language']->name }}</h2>
                                @if ($summary['language']->framework)
                                    <a href="{{ $summary['language']->frameworkUrl }}" target="_blank" rel="noopener" class="text-sm text-zinc-500 hover:underline dark:text-zinc-400">{{ $summary['language']->framework }} ↗</a>
                                @endif
                            </div>
                            <p class="text-right">
                                <span class="text-2xl font-semibold tabular-nums">{{ $summary['percent'] }}%</span>
                                <span class="block text-xs text-zinc-500 dark:text-zinc-400">{{ $summary['covered'] }} of {{ $summary['total'] }} covered</span>
                            </p>
                        </div>

                        @php($barStatuses = [App\Enums\PortStatus::Ported, App\Enums\PortStatus::BuiltIn, App\Enums\PortStatus::NotApplicable, App\Enums\PortStatus::InProgress])

                        <div class="flex h-2 overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800">
                            @foreach ($barStatuses as $status)
                                @if ($summary['counts'][$status->value] > 0)
                                    <div class="{{ $status->barClasses() }}" style="width: {{ $summary['counts'][$status->value] / max($summary['total'], 1) * 100 }}%" title="{{ $status->label() }}: {{ $summary['counts'][$status->value] }}"></div>
                                @endif
                            @endforeach
                        </div>

                        <dl class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-zinc-600 dark:text-zinc-400">
                            @foreach ([...$barStatuses, App\Enums\PortStatus::NeedsPort] as $status)
                                <div class="flex items-center gap-1.5" title="{{ $status->description() }}">
                                    <dt class="flex items-center gap-1.5"><span class="size-2.5 shrink-0 rounded-full {{ $status->barClasses() }}" aria-hidden="true"></span>{{ $status->label() }}</dt>
                                    <dd class="font-semibold tabular-nums text-zinc-900 dark:text-zinc-100">{{ $summary['counts'][$status->value] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endforeach
            </section>

            <section class="flex flex-col gap-4" aria-label="Packages">
                <div class="flex flex-col gap-3 rounded-xl bg-white p-4 shadow-sm ring-1 ring-zinc-200 lg:flex-row lg:items-center dark:bg-zinc-900 dark:ring-zinc-800" data-filters>
                    <label class="flex-1">
                        <span class="sr-only">Search packages</span>
                        <input type="search" data-filter="search" placeholder="Search packages…" class="w-full rounded-lg border-0 bg-zinc-50 px-3 py-2 text-sm ring-1 ring-zinc-300 ring-inset placeholder:text-zinc-400 focus:ring-2 focus:ring-red-500 dark:bg-zinc-950 dark:ring-zinc-700">
                    </label>

                    <div class="flex flex-wrap gap-3">
                        <x-select label="Language" data-filter="language">
                            <option value="">Any language</option>
                            @foreach ($languages as $language)
                                <option value="{{ $language->key }}">{{ $language->name }}</option>
                            @endforeach
                        </x-select>

                        <x-select label="Port status" data-filter="status">
                            <option value="">Any status</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}">{{ $status->label() }}</option>
                            @endforeach
                        </x-select>

                        <x-select label="Sort by" data-sort>
                            <option value="monthly">Sort: monthly downloads</option>
                            <option value="total">Sort: total downloads</option>
                            <option value="stars">Sort: GitHub stars</option>
                            <option value="name">Sort: name</option>
                        </x-select>

                        <x-select label="Maintainer" data-filter="party">
                            <option value="">All packages</option>
                            <option value="first">First-party only</option>
                            <option value="third">Third-party only</option>
                        </x-select>
                    </div>
                </div>

                <p class="text-sm text-zinc-500 dark:text-zinc-400">
                    Showing <span data-visible-count>{{ $packages->count() }}</span> of {{ $packages->count() }} packages.
                    @if ($statsGeneratedAt)
                        Download and star counts from Packagist, updated {{ $statsGeneratedAt->diffForHumans() }}.
                    @endif
                </p>

                <div class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-zinc-200 dark:bg-zinc-900 dark:ring-zinc-800">
                    <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-800">
                        <thead class="bg-zinc-50 text-left text-xs font-semibold tracking-wide text-zinc-500 uppercase dark:bg-zinc-900 dark:text-zinc-400">
                            <tr>
                                <th scope="col" class="w-10 px-4 py-3 text-right">#</th>
                                <th scope="col" class="px-4 py-3">Package</th>
                                <th scope="col" class="px-4 py-3 text-right">Popularity</th>
                                @foreach ($languages as $language)
                                    <th scope="col" class="px-4 py-3 text-zinc-900 dark:text-zinc-100">{{ $language->name }}</th>
                                @endforeach
                                <th scope="col" class="px-4 py-3"><span class="sr-only">Edit</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800" data-rows>
                            @foreach ($packages as $package)
                                <tr
                                    class="align-top hover:bg-zinc-50 dark:hover:bg-zinc-800/50"
                                    data-row
                                    data-name="{{ $package->name }}"
                                    data-search="{{ Str::lower($package->name.' '.$package->description) }}"
                                    data-first-party="{{ $package->firstParty ? '1' : '0' }}"
                                    data-monthly="{{ $package->monthlyDownloads }}"
                                    data-total="{{ $package->totalDownloads }}"
                                    data-stars="{{ $package->stars }}"
                                    @foreach ($languages as $language)
                                        data-status-{{ $language->key }}="{{ $package->portFor($language)->status->value }}"
                                    @endforeach
                                >
                                    <td class="px-4 py-3 text-right text-zinc-400 tabular-nums" data-rank>{{ $loop->iteration }}</td>
                                    <td class="max-w-md px-4 py-3">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a href="{{ $package->repository }}" target="_blank" rel="noopener" class="font-mono font-medium text-zinc-900 hover:text-red-600 hover:underline dark:text-zinc-100 dark:hover:text-red-400">{{ $package->name }}</a>
                                            @if ($package->firstParty)
                                                <span class="rounded bg-red-50 px-1.5 py-0.5 text-[10px] font-semibold tracking-wide text-red-700 uppercase dark:bg-red-500/10 dark:text-red-300">First-party</span>
                                            @endif
                                            @if ($package->abandoned)
                                                <span class="rounded bg-zinc-100 px-1.5 py-0.5 text-[10px] font-semibold tracking-wide text-zinc-600 uppercase dark:bg-zinc-800 dark:text-zinc-400">Abandoned</span>
                                            @endif
                                        </div>
                                        <p class="mt-1 text-zinc-500 dark:text-zinc-400">{{ $package->description }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap tabular-nums">
                                        <dl class="flex flex-col gap-0.5">
                                            <div title="{{ Number::format($package->monthlyDownloads) }} downloads in the last month">
                                                <dt class="sr-only">Monthly downloads</dt>
                                                <dd><span class="font-medium">{{ Number::abbreviate($package->monthlyDownloads, maxPrecision: 1) }}</span> <span class="text-xs text-zinc-500 dark:text-zinc-400">/mo</span></dd>
                                            </div>
                                            <div class="text-xs text-zinc-500 dark:text-zinc-400" title="{{ Number::format($package->totalDownloads) }} downloads all-time">
                                                <dt class="sr-only">Total downloads</dt>
                                                <dd>{{ Number::abbreviate($package->totalDownloads, maxPrecision: 1) }} total</dd>
                                            </div>
                                            <div class="text-xs text-zinc-500 dark:text-zinc-400" title="{{ Number::format($package->stars) }} GitHub stars">
                                                <dt class="sr-only">GitHub stars</dt>
                                                <dd>★ {{ Number::abbreviate($package->stars, maxPrecision: 1) }}</dd>
                                            </div>
                                        </dl>
                                    </td>
                                    @foreach ($languages as $language)
                                        <td class="px-4 py-3">
                                            <x-port-status :port="$package->portFor($language)" />
                                        </td>
                                    @endforeach
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <a href="{{ $editUrl($package) }}" target="_blank" rel="noopener" class="text-xs font-medium text-zinc-500 hover:text-red-600 hover:underline dark:text-zinc-400 dark:hover:text-red-400" title="Edit {{ $package->dataFile() }} on GitHub">Edit</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <p class="hidden px-4 py-10 text-center text-sm text-zinc-500 dark:text-zinc-400" data-empty>No packages match those filters.</p>
                </div>
            </section>

            <footer class="grid gap-8 border-t border-zinc-200 pt-8 text-sm text-zinc-600 md:grid-cols-2 dark:border-zinc-800 dark:text-zinc-400">
                <div class="flex flex-col gap-3">
                    <h2 class="font-semibold text-zinc-900 dark:text-zinc-100">What the statuses mean</h2>
                    <dl class="flex flex-col gap-2">
                        @foreach ($statuses as $status)
                            <div class="flex items-start gap-3">
                                <dt class="w-28 shrink-0"><span class="inline-flex items-center whitespace-nowrap rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $status->badgeClasses() }}">{{ $status->label() }}</span></dt>
                                <dd>{{ $status->description() }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <p>
                        Ports and in-progress ports are either <strong class="font-semibold text-zinc-900 dark:text-zinc-100">Official</strong>, made by the package's original author,
                        or <strong class="font-semibold text-zinc-900 dark:text-zinc-100">Community</strong>, made by someone else. Both count the same in the totals.
                    </p>
                </div>

                <div class="flex flex-col gap-3">
                    <h2 class="font-semibold text-zinc-900 dark:text-zinc-100">Help keep this accurate</h2>
                    <p>
                        Every package is a small JSON file in <code class="rounded bg-zinc-100 px-1 py-0.5 font-mono text-xs dark:bg-zinc-800">data/packages/</code>.
                        Know of a port, or started one? Click <strong>Edit</strong> on its row, add the port, and open a pull request. No setup required.
                    </p>
                    <pre class="overflow-x-auto rounded-lg bg-zinc-900 p-4 font-mono text-xs text-zinc-100 dark:bg-black">"ports": {
    "{{ $languages->first()?->key ?? 'rust' }}": {
        "status": "ported",
        "name": "my-port",
        "url": "https://github.com/you/my-port"
    }
}</pre>
                    <a href="{{ $addPackageUrl }}" target="_blank" rel="noopener" class="font-medium text-red-600 hover:underline dark:text-red-400">Read the contributing guide →</a>
                </div>
            </footer>
        </div>
    </body>
</html>
