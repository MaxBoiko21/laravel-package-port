<?php

namespace App\Enums;

enum PortStatus: string
{
    case Ported = 'ported';
    case InProgress = 'in-progress';
    case BuiltIn = 'built-in';
    case NotApplicable = 'not-applicable';
    case NeedsPort = 'needs-port';

    public function label(): string
    {
        return match ($this) {
            self::Ported => 'Ported',
            self::InProgress => 'In progress',
            self::BuiltIn => 'Built in',
            self::NotApplicable => 'Not applicable',
            self::NeedsPort => 'Needs port',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Ported => 'A port exists and is usable.',
            self::InProgress => 'Someone is actively working on a port.',
            self::BuiltIn => 'The framework covers this out of the box, so no package is needed.',
            self::NotApplicable => 'This package only makes sense in PHP (e.g. PHP-specific tooling).',
            self::NeedsPort => 'Nobody has ported this yet. Up for grabs!',
        };
    }

    /**
     * Whether developers in this language already have this need covered.
     */
    public function isCovered(): bool
    {
        return in_array($this, [self::Ported, self::BuiltIn, self::NotApplicable], true);
    }

    /**
     * Whether a port exists or is being built. A port must link to where it lives,
     * and is either official (by the package's original author) or community.
     */
    public function isPort(): bool
    {
        return in_array($this, [self::Ported, self::InProgress], true);
    }

    /**
     * The fill for this status in a language's progress bar, also used for its legend swatch.
     * Needs port has no segment: it is the bar's empty track.
     */
    public function barClasses(): string
    {
        return match ($this) {
            self::Ported => 'bg-emerald-500',
            self::BuiltIn => 'bg-sky-500',
            self::NotApplicable => 'bg-zinc-400',
            self::InProgress => 'bg-amber-400',
            self::NeedsPort => 'bg-zinc-100 ring-1 ring-zinc-300 ring-inset dark:bg-zinc-800 dark:ring-zinc-600',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Ported => 'bg-emerald-100 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-500/15 dark:text-emerald-300 dark:ring-emerald-400/30',
            self::InProgress => 'bg-amber-100 text-amber-800 ring-amber-600/20 dark:bg-amber-500/15 dark:text-amber-300 dark:ring-amber-400/30',
            self::BuiltIn => 'bg-sky-100 text-sky-800 ring-sky-600/20 dark:bg-sky-500/15 dark:text-sky-300 dark:ring-sky-400/30',
            self::NotApplicable => 'bg-zinc-100 text-zinc-600 ring-zinc-500/20 dark:bg-zinc-500/15 dark:text-zinc-400 dark:ring-zinc-400/30',
            self::NeedsPort => 'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/30',
        };
    }
}
