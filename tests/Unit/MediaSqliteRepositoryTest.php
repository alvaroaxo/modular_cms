<?php

namespace Tests\Unit;

use App\Modules\Media\Application\MediaManagerService;
use App\Modules\Media\Application\MediaMetadataService;
use App\Modules\Media\Domain\MediaValidator;
use App\Modules\Media\Infrastructure\SqliteMediaRepository;
use PHPUnit\Framework\TestCase;

class MediaSqliteRepositoryTest extends TestCase
{
    private string $db;

    protected function setUp(): void
    {
        parent::setUp();
        $this->db = sys_get_temp_dir() . '/media-unit-' . uniqid() . '.sqlite';
        // no-op
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    public function test_store_find_search(): void
    {
        $repo = new SqliteMediaRepository($this->db);
        $service = new MediaManagerService($repo, new MediaValidator(['image','video','audio','graph','file']), new MediaMetadataService());

        $m1 = $service->create([
            'type' => 'audio',
            'title' => 'Podcast 1',
            'description' => 'desc',
            'source_url' => 'https://cdn.example.com/p1.mp3',
        ]);

        $m2 = $service->create([
            'type' => 'audio',
            'title' => 'Podcast 2',
            'description' => 'desc',
            'source_url' => 'https://cdn.example.com/p2.mp3',
        ]);

        $found = $service->search('audio', '2');
        $this->assertCount(1, $found);
        $this->assertSame($m2->uuid, $found[0]->uuid);

        $refetched = $repo->findByUuid($m1->uuid);
        $this->assertNotNull($refetched);
        $this->assertSame($m1->uuid, $refetched->uuid);
    }
}
