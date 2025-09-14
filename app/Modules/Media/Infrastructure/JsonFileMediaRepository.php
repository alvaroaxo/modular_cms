<?php

namespace App\Modules\Media\Infrastructure;

use App\Modules\Media\Contracts\MediaRepositoryInterface;
use App\Modules\Media\Domain\Media;

class JsonFileMediaRepository implements MediaRepositoryInterface
{
    private string $filePath;

    /** @var array<string, array> */
    private array $cache = [];

    public function __construct(?string $filePath = null)
    {
        $this->filePath = $filePath ?? storage_path('app/media.json');
        $this->load();
    }

    public function save(Media $media): void
    {
        $this->cache[$media->uuid] = $media->toArray();
        $this->persist();
    }

    public function findByUuid(string $uuid): ?Media
    {
        $data = $this->cache[$uuid] ?? null;
        return $data ? Media::fromArray($data) : null;
    }

    public function search(?string $type = null, ?string $titleQuery = null): array
    {
        $results = [];
        foreach ($this->cache as $row) {
            if ($type !== null && strcasecmp($row['type'], $type) !== 0) {
                continue;
            }
            if ($titleQuery !== null && stripos($row['title'], $titleQuery) === false) {
                continue;
            }
            $results[] = Media::fromArray($row);
        }
        return $results;
    }

    private function load(): void
    {
        if (! is_file($this->filePath)) {
            $this->cache = [];
            return;
        }
        $json = file_get_contents($this->filePath) ?: '';
        $data = json_decode($json, true);
        $this->cache = is_array($data) ? $data : [];
    }

    private function persist(): void
    {
        $dir = dirname($this->filePath);
        if (! is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($this->filePath, json_encode($this->cache, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }
}

