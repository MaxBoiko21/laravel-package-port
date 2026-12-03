<?php

namespace App\Catalog;

use App\Enums\PortStatus;
use Illuminate\Support\Str;

class Port
{
    /**
     * @param  bool  $official  Whether the package's original author made this port; otherwise it is a community port.
     * @param  list<array{name: string, url: string, official: bool}>  $alternatives  Other ports of the same package.
     */
    public function __construct(
        public readonly PortStatus $status,
        public readonly ?string $name = null,
        public readonly ?string $url = null,
        public readonly ?string $notes = null,
        public readonly array $alternatives = [],
        public readonly bool $official = false,
    ) {}

    public static function needed(): self
    {
        return new self(PortStatus::NeedsPort);
    }

    /**
     * The status label, plus who made the port when there is one, e.g. "Ported · Official".
     */
    public function label(): string
    {
        if (! $this->status->isPort()) {
            return $this->status->label();
        }

        return $this->status->label().' · '.($this->official ? 'Official' : 'Community');
    }

    /**
     * The name without a github.com/{owner}/ prefix, so Go module paths stay short in the table.
     */
    public function shortName(): ?string
    {
        if ($this->name === null || ! str_starts_with($this->name, 'github.com/')) {
            return $this->name;
        }

        return Str::of($this->name)->after('github.com/')->after('/')->toString();
    }

    /**
     * @return array{status: string, name: ?string, url: ?string, official: bool, notes: ?string, alternatives: list<array{name: string, url: string, official: bool}>}
     */
    public function toArray(): array
    {
        return [
            'status' => $this->status->value,
            'name' => $this->name,
            'url' => $this->url,
            'official' => $this->official,
            'notes' => $this->notes,
            'alternatives' => $this->alternatives,
        ];
    }
}
