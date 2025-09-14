<?php

namespace App\Modules\Media\Domain;

use DateTimeImmutable;

class Media
{
    public function __construct(
        public string $uuid,
        public string $type,
        public string $title,
        public string $description,
        public string $sourceUrl,
        public DateTimeImmutable $uploadedAt,
        public array $metadata = [],
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            uuid: $data['uuid'],
            type: $data['type'],
            title: $data['title'],
            description: $data['description'] ?? '',
            sourceUrl: $data['source_url'] ?? $data['sourceUrl'] ?? '',
            uploadedAt: new DateTimeImmutable($data['uploaded_at'] ?? 'now'),
            metadata: $data['metadata'] ?? [],
        );
    }

    public function toArray(): array
    {
        return [
            'uuid' => $this->uuid,
            'type' => $this->type,
            'title' => $this->title,
            'description' => $this->description,
            'source_url' => $this->sourceUrl,
            'uploaded_at' => $this->uploadedAt->format(DATE_ATOM),
            'metadata' => $this->metadata,
        ];
    }
}

