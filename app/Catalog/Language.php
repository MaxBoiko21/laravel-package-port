<?php

namespace App\Catalog;

class Language
{
    public function __construct(
        public readonly string $key,
        public readonly string $name,
        public readonly ?string $framework = null,
        public readonly ?string $frameworkUrl = null,
    ) {}

    /**
     * @return array{key: string, name: string, framework: ?string, framework_url: ?string}
     */
    public function toArray(): array
    {
        return [
            'key' => $this->key,
            'name' => $this->name,
            'framework' => $this->framework,
            'framework_url' => $this->frameworkUrl,
        ];
    }
}
