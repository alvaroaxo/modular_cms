<?php

namespace App\Modules\Media\Application;

use App\Modules\Media\Contracts\MediaRepositoryInterface;
use App\Modules\Media\Domain\Media;
use App\Modules\Media\Domain\MediaValidator;
use DateTimeImmutable;
use Illuminate\Support\Str;

class MediaManagerService
{
    public function __construct(
        private readonly MediaRepositoryInterface $repository,
        private readonly MediaValidator $validator,
        private readonly MediaMetadataService $metadataService,
    ) {
    }

    /**
     * @param array{type:string,title:string,description?:string,source_url:string,uploaded_at?:string,metadata?:array} $payload
     */
    public function create(array $payload): Media
    {
        $this->validator->assertValidType($payload['type']);

        $media = new Media(
            uuid: (string) Str::uuid(),
            type: $payload['type'],
            title: $payload['title'],
            description: $payload['description'] ?? '',
            sourceUrl: $payload['source_url'],
            uploadedAt: isset($payload['uploaded_at']) ? new DateTimeImmutable($payload['uploaded_at']) : new DateTimeImmutable(),
            metadata: $payload['metadata'] ?? [],
        );

        $this->repository->save($media);
        return $media;
    }

    public function enrich(string $uuid): ?Media
    {
        $media = $this->repository->findByUuid($uuid);
        if (! $media) {
            return null;
        }
        $media->metadata = $this->metadataService->enrich($media);
        $this->repository->save($media);
        return $media;
    }

    /**
     * @return Media[]
     */
    public function search(?string $type = null, ?string $title = null): array
    {
        if ($type !== null) {
            $this->validator->assertValidType($type);
        }
        return $this->repository->search($type, $title);
    }
}

