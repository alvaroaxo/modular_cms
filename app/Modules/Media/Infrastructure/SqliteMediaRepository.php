<?php

namespace App\Modules\Media\Infrastructure;

use App\Modules\Media\Contracts\MediaRepositoryInterface;
use App\Modules\Media\Domain\Media;
use PDO;

class SqliteMediaRepository implements MediaRepositoryInterface
{
    private PDO $pdo;

    public function __construct(?string $filePath = null)
    {
        $dbPath = $filePath ?? storage_path('app/media.sqlite');
        $dir = dirname($dbPath);
        if (! is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $this->pdo = new PDO('sqlite:' . $dbPath, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        $this->ensureSchema();
    }

    public function save(Media $media): void
    {
        $sql = 'INSERT INTO media (uuid, type, title, description, source_url, uploaded_at, metadata)
                VALUES (:uuid, :type, :title, :description, :source_url, :uploaded_at, :metadata)
                ON CONFLICT(uuid) DO UPDATE SET
                   type = excluded.type,
                   title = excluded.title,
                   description = excluded.description,
                   source_url = excluded.source_url,
                   uploaded_at = excluded.uploaded_at,
                   metadata = excluded.metadata';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':uuid' => $media->uuid,
            ':type' => $media->type,
            ':title' => $media->title,
            ':description' => $media->description,
            ':source_url' => $media->sourceUrl,
            ':uploaded_at' => $media->uploadedAt->format(DATE_ATOM),
            ':metadata' => json_encode($media->metadata, JSON_UNESCAPED_SLASHES),
        ]);
    }

    public function findByUuid(string $uuid): ?Media
    {
        $stmt = $this->pdo->prepare('SELECT * FROM media WHERE uuid = :uuid LIMIT 1');
        $stmt->execute([':uuid' => $uuid]);
        $row = $stmt->fetch();
        return $row ? $this->mapRow($row) : null;
    }

    public function search(?string $type = null, ?string $titleQuery = null): array
    {
        $where = [];
        $params = [];
        if ($type !== null) {
            $where[] = 'LOWER(type) = LOWER(:type)';
            $params[':type'] = $type;
        }
        if ($titleQuery !== null) {
            $where[] = 'title LIKE :title';
            $params[':title'] = '%' . $titleQuery . '%';
        }

        $sql = 'SELECT * FROM media';
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY uploaded_at DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $res = [];
        while ($row = $stmt->fetch()) {
            $res[] = $this->mapRow($row);
        }
        return $res;
    }

    private function ensureSchema(): void
    {
        $this->pdo->exec('CREATE TABLE IF NOT EXISTS media (
            uuid TEXT PRIMARY KEY,
            type TEXT NOT NULL,
            title TEXT NOT NULL,
            description TEXT NOT NULL,
            source_url TEXT NOT NULL,
            uploaded_at TEXT NOT NULL,
            metadata TEXT NOT NULL
        )');
    }

    private function mapRow(array $row): Media
    {
        $data = [
            'uuid' => $row['uuid'],
            'type' => $row['type'],
            'title' => $row['title'],
            'description' => $row['description'],
            'source_url' => $row['source_url'],
            'uploaded_at' => $row['uploaded_at'],
            'metadata' => json_decode($row['metadata'] ?: '[]', true) ?: [],
        ];
        return Media::fromArray($data);
    }
}

