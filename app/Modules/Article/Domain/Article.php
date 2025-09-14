<?php

namespace App\Modules\Article\Domain;

class Article
{
    public function __construct(
        public string $articleUuid,
        public string $headline,
        public string $content,
        /** @var string[] */
        public array $imageUuidList = [],
        /** @var array<string, string[]> */
        public array $mediaAttachments = [],
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            articleUuid: $data['article_uuid'],
            headline: $data['headline'] ?? '',
            content: $data['content'] ?? '',
            imageUuidList: $data['image_uuid_list'] ?? [],
            mediaAttachments: $data['media_attachments'] ?? [],
        );
    }
}

