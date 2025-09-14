<?php

namespace Tests\Unit;

use App\Modules\Media\Application\MediaMetadataService;
use App\Modules\Media\Domain\Media;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

class MediaMetadataServiceTest extends TestCase
{
    public function test_enrich_adds_host_and_extension(): void
    {
        $media = new Media(
            uuid: 'x',
            type: 'image',
            title: 't',
            description: '',
            sourceUrl: 'https://assets.example.org/photos/cover.JPG?x=1',
            uploadedAt: new DateTimeImmutable(),
            metadata: [],
        );

        $service = new MediaMetadataService();
        $enriched = $service->enrich($media);

        $this->assertSame('assets.example.org', $enriched['source_host']);
        $this->assertSame('jpg', $enriched['extension']);
        $this->assertTrue($enriched['is_visual']);
    }
}

