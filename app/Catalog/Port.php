<?php

namespace App\Catalog;

use App\Enums\PortStatus;

class Port
{
    /**
     * @param  list<array{name: string, url: string}>  $alternatives  Other ports of the same package.
     */
    public function __construct(
        public readonly PortStatus $status,
        public readonly ?string $name = null,
        public readonly ?string $url = null,
        public readonly ?string $notes = null,
        public readonly array $alternatives = [],
    ) {}

    public static function needed(): self
    {
        return new self(PortStatus::NeedsPort);
    }

    /**
     * @return array{status: string, name: ?string, url: ?string, notes: ?string, alternatives: list<array{name: string, url: string}>}
     */
    public function toArray(): array
    {
        return [
            'status' => $this->status->value,
            'name' => $this->name,
            'url' => $this->url,
            'notes' => $this->notes,
            'alternatives' => $this->alternatives,
        ];
    }
}
