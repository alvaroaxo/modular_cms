<?php

namespace App\Modules\Article\Application\Console;

use App\Modules\Article\Application\MediaResolverService;
use App\Modules\Article\Domain\Article;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ArticleShowCommand extends Command
{
    protected $signature = 'article:show \
        {--headline=} \
        {--content=} \
        {--images=} \
        {--attachments=}';

    protected $description = 'Display article content and resolved media';

    public function handle(MediaResolverService $resolver): int
    {
        $headline = (string) ($this->option('headline') ?? '');
        $content = (string) ($this->option('content') ?? '');
        $images = array_filter(array_map('trim', explode(',', (string) ($this->option('images') ?? ''))));

        $attachmentsJson = (string) ($this->option('attachments') ?? '');
        $attachments = [];
        if ($attachmentsJson !== '') {
            $decoded = json_decode($attachmentsJson, true);
            if (!is_array($decoded)) {
                $this->error('Invalid --attachments JSON');
                return self::INVALID;
            }
            $attachments = $decoded;
        }

        $article = new Article(
            articleUuid: (string) Str::uuid(),
            headline: $headline,
            content: $content,
            imageUuidList: $images,
            mediaAttachments: $attachments,
        );

        $resolved = $resolver->resolveForArticle($article);

        $this->info('Article: ' . $article->headline);
        $this->line($article->content);
        $this->newLine();
        $this->info('Images');
        foreach ($resolved['images'] as $m) {
            $this->line(sprintf('- %s | %s', $m->uuid, $m->title));
        }
        $this->newLine();
        $this->info('Attachments');
        foreach ($resolved['attachments'] as $type => $list) {
            $this->line(strtoupper($type));
            foreach ($list as $m) {
                $this->line(sprintf('- %s | %s', $m->uuid, $m->title));
            }
        }

        return self::SUCCESS;
    }
}

