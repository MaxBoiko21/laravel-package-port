@props(['status'])

<span {{ $attributes->class(['inline-flex px-2 py-1 text-xs/3.5 font-bold tracking-[.01em] whitespace-nowrap', $status->badgeClasses()]) }}>{{ $status->label() }}</span>
