<?php

namespace Tests\Unit;

use App\Modules\Article\Application\MediaResolverService;
use App\Modules\Article\Domain\Article;
use App\Modules\Media\Application\MediaManagerService;
use App\Modules\Media\Application\MediaMetadataService;
use App\Modules\Media\Domain\MediaValidator;
use App\Modules\Media\Infrastructure\JsonFileMediaRepository;
use PHPUnit\Framework\TestCase;

class ArticleMediaResolverTest extends TestCase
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

    public function test_resolves_article_media(): void
    {
        $repo = new JsonFileMediaRepository($this->file);
        $manager = new MediaManagerService($repo, new MediaValidator(['image','video','audio','graph','file']), new MediaMetadataService());
        $resolver = new MediaResolverService($repo);

        $img = $manager->create([
            'type' => 'image',
            'title' => 'Header',
            'description' => '',
            'source_url' => 'https://cdn/img.png',
        ]);
        $vid = $manager->create([
            'type' => 'video',
            'title' => 'Clip',
            'description' => '',
            'source_url' => 'https://cdn/clip.mp4',
        ]);

        $article = new Article(
            articleUuid: 'a1',
            headline: 'H',
            content: 'C',
            imageUuidList: [$img->uuid],
            mediaAttachments: ['video' => [$vid->uuid]],
        );

        $resolved = $resolver->resolveForArticle($article);

        $this->assertCount(1, $resolved['images']);
        $this->assertSame($img->uuid, $resolved['images'][0]->uuid);
        $this->assertArrayHasKey('video', $resolved['attachments']);
        $this->assertSame($vid->uuid, $resolved['attachments']['video'][0]->uuid);
    }
}
