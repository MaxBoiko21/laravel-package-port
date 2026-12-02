<?php

namespace App\Exceptions\Catalog;

use Exception;

class InvalidCatalogData extends Exception
{
    public static function inFile(string $path, string $problem): self
    {
        return new self("Invalid catalog data in [{$path}]: {$problem}");
    }
}
