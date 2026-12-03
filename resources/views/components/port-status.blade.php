@props(['port'])

@php
    $classes = 'inline-flex items-center gap-1 whitespace-nowrap rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset '.$port->status->badgeClasses();
    $title = $port->status->description();

    if ($port->status->isPort()) {
        $title .= $port->official ? ' Made by the package\'s original author.' : ' Made by the community, not the package\'s original author.';
    }
@endphp

<div class="flex max-w-64 flex-col items-start gap-1">
    @if ($port->url)
        <a href="{{ $port->url }}" target="_blank" rel="noopener" title="{{ $title }}" class="{{ $classes }} hover:underline">
            {{ $port->label() }}
            <span aria-hidden="true">↗</span>
        </a>
    @else
        <span title="{{ $title }}" class="{{ $classes }}">{{ $port->label() }}</span>
    @endif

    @if ($port->name)
        <span class="font-mono text-[11px] text-zinc-500 dark:text-zinc-400">{{ $port->name }}</span>
    @endif

    @if ($port->notes)
        <p class="text-xs text-zinc-600 dark:text-zinc-400 [&_code]:rounded [&_code]:bg-zinc-100 [&_code]:px-1 [&_code]:font-mono [&_code]:text-[11px] dark:[&_code]:bg-zinc-800">{!! Str::inlineMarkdown($port->notes, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</p>
    @endif

    @if ($port->alternatives)
        <span class="text-[11px] text-zinc-500 dark:text-zinc-400">
            Also:
            @foreach ($port->alternatives as $alternative)
                <a href="{{ $alternative['url'] }}" target="_blank" rel="noopener" class="font-mono hover:text-red-600 hover:underline dark:hover:text-red-400">{{ $alternative['name'] }}</a>@if ($alternative['official']) <span class="rounded bg-emerald-50 px-1 text-[10px] font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300" title="Made by the package's original author">Official</span>@endif{{ $loop->last ? '' : ', ' }}
            @endforeach
        </span>
    @endif
</div>
