@props(['label'])

<label class="relative inline-flex">
    <span class="sr-only">{{ $label }}</span>
    <select {{ $attributes->class('w-full appearance-none rounded-lg border-0 bg-zinc-50 py-2 pr-9 pl-3 text-sm ring-1 ring-zinc-300 ring-inset focus:ring-2 focus:ring-red-500 focus:outline-none dark:bg-zinc-950 dark:ring-zinc-700') }}>
        {{ $slot }}
    </select>
    <svg class="pointer-events-none absolute top-1/2 right-3 size-4 -translate-y-1/2 text-zinc-500 dark:text-zinc-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
        <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
    </svg>
</label>
