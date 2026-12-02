@props(['port'])

@php
    $classes = 'inline-flex items-center gap-1 whitespace-nowrap rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset '.$port->status->badgeClasses();
    $title = collect([$port->name, $port->notes ?: $port->status->description()])->filter()->implode(' — ');
@endphp

<div class="flex flex-col items-start gap-1">
    @if ($port->url)
        <a href="{{ $port->url }}" target="_blank" rel="noopener" title="{{ $title }}" class="{{ $classes }} hover:underline">
            {{ $port->status->label() }}
            <span aria-hidden="true">↗</span>
        </a>
    @else
        <span title="{{ $title }}" class="{{ $classes }}">{{ $port->status->label() }}</span>
    @endif

    @if ($port->name)
        <span class="font-mono text-[11px] text-zinc-500 dark:text-zinc-400">{{ $port->name }}</span>
    @endif

    @if ($port->alternatives)
        <span class="text-[11px] text-zinc-500 dark:text-zinc-400">
            Also:
            @foreach ($port->alternatives as $alternative)
                <a href="{{ $alternative['url'] }}" target="_blank" rel="noopener" class="font-mono hover:text-red-600 hover:underline dark:hover:text-red-400">{{ $alternative['name'] }}</a>@if (! $loop->last), @endif
            @endforeach
        </span>
    @endif
</div>
