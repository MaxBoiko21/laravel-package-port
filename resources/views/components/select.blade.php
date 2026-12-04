@props(['label'])

<label class="flex flex-col gap-1">
    <span class="text-[11px]/[14px] font-bold lg:sr-only">{{ $label }}</span>
    <span class="relative inline-flex">
        <select {{ $attributes->class('h-11 w-full appearance-none bg-white pr-9 pl-3 text-[15px] font-medium text-black ring-2 ring-black ring-inset focus:ring-red-500 focus:outline-none dark:bg-zinc-950 dark:text-white dark:ring-white') }}>
            {{ $slot }}
        </select>
        <svg class="pointer-events-none absolute top-1/2 right-3 size-4 -translate-y-1/2" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
        </svg>
    </span>
</label>
