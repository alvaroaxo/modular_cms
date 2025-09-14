<?php

namespace App\Modules\Media\Contracts;

use App\Modules\Media\Domain\Media;

interface MediaRepositoryInterface
{
    public function save(Media $media): void;

    public function findByUuid(string $uuid): ?Media;

    /**
     * @return Media[]
     */
    public function search(?string $type = null, ?string $titleQuery = null): array;
}

