<?php

namespace App\Modules\Article\Application;

use App\Modules\Article\Domain\Article;
use App\Modules\Media\Contracts\MediaRepositoryInterface;
use App\Modules\Media\Domain\Media;

class MediaResolverService
{
    public function __construct(private readonly MediaRepositoryInterface $repository)
    {
    }

    /**
     * @return array{
     *   images: Media[],
     *   attachments: array<string, Media[]>
     * }
     */
    public function resolveForArticle(Article $article): array
    {
        $images = [];
        foreach ($article->imageUuidList as $uuid) {
            $m = $this->repository->findByUuid($uuid);
            if ($m) {
                $images[] = $m;
            }
        }

        $attachments = [];
        foreach ($article->mediaAttachments as $type => $uuids) {
            $attachments[$type] = [];
            foreach ($uuids as $uuid) {
                $m = $this->repository->findByUuid($uuid);
                if ($m) {
                    $attachments[$type][] = $m;
                }
            }
        }

        return [
            'images' => $images,
            'attachments' => $attachments,
        ];
    }
}

