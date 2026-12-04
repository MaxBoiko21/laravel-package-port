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
            self::BuiltIn => 'The framework covers it out of the box, so no package is needed.',
            self::NotApplicable => 'Only makes sense in PHP, like PHP-specific tooling.',
            self::NeedsPort => 'No port exists yet.',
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
     * The fill for this status in a language's coverage bar, also used for its status block.
     * Needs port has no segment: it is the bar's track.
     */
    public function barClasses(): string
    {
        return match ($this) {
            self::Ported => 'bg-emerald-600',
            self::BuiltIn => 'bg-sky-600',
            self::NotApplicable => 'bg-zinc-300',
            self::InProgress => 'bg-amber-400',
            self::NeedsPort => 'bg-rose-600',
        };
    }

    /**
     * A solid status block: the bar's fill with a legible label on top.
     */
    public function badgeClasses(): string
    {
        $text = match ($this) {
            self::Ported, self::BuiltIn, self::NeedsPort => 'text-white',
            self::NotApplicable, self::InProgress => 'text-black',
        };

        return "{$this->barClasses()} {$text}";
    }
}
