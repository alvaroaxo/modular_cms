<?php

namespace Tests\Unit;

use App\Modules\Media\Application\MediaManagerService;
use App\Modules\Media\Application\MediaMetadataService;
use App\Modules\Media\Domain\MediaValidator;
use App\Modules\Media\Infrastructure\JsonFileMediaRepository;
use PHPUnit\Framework\TestCase;

class MediaRepositoryValidationTest extends TestCase
{
    private string $file;

    protected function setUp(): void
    {
        parent::setUp();
        $this->file = sys_get_temp_dir() . '/media-unit-' . uniqid() . '.json';
    }

    protected function tearDown(): void
    {
        if (is_file($this->file)) {
            unlink($this->file);
        }
        parent::tearDown();
    }

    public function test_store_and_search_media(): void
    {
        $repo = new JsonFileMediaRepository($this->file);
        $service = new MediaManagerService($repo, new MediaValidator(['image','video','audio','graph','file']), new MediaMetadataService());

        $m1 = $service->create([
            'type' => 'image',
            'title' => 'Cover Photo',
            'description' => 'desc',
            'source_url' => 'https://cdn.example.com/a.jpg',
        ]);

        $m2 = $service->create([
            'type' => 'video',
            'title' => 'Interview',
            'description' => 'desc',
            'source_url' => 'https://video.example.com/v.mp4',
        ]);

        $found = $service->search('image', 'Cover');

        $this->assertCount(1, $found);
        $this->assertSame($m1->uuid, $found[0]->uuid);
    }

    public function test_rejects_unknown_type(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $repo = new JsonFileMediaRepository($this->file);
        $service = new MediaManagerService($repo, new MediaValidator(['image','video','audio','graph','file']), new MediaMetadataService());
        $service->create([
            'type' => 'unknown',
            'title' => 'X',
            'description' => '',
            'source_url' => 'https://ex/x',
        ]);
    }
}
