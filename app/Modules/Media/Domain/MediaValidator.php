<?php

namespace App\Modules\Media\Domain;

use InvalidArgumentException;

class MediaValidator
{
    /** @var string[] */
    private array $allowedTypes;

    /**
     * @param string[] $allowedTypes
     */
    public function __construct(array $allowedTypes)
    {
        $this->allowedTypes = array_values(array_unique(array_map('strtolower', $allowedTypes)));
    }

    public function assertValidType(string $type): void
    {
        if (! in_array(strtolower($type), $this->allowedTypes, true)) {
            throw new InvalidArgumentException('Unsupported media type: ' . $type);
        }
    }
}

