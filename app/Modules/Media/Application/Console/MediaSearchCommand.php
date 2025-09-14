<?php

namespace App\Modules\Media\Application\Console;

use App\Modules\Media\Application\MediaManagerService;
use Illuminate\Console\Command;

class MediaSearchCommand extends Command
{
    protected $signature = 'media:search {--type=} {--title=}';

    protected $description = 'Search media by type or title';

    public function handle(MediaManagerService $manager): int
    {
        $type = $this->option('type');
        $title = $this->option('title');

        try {
            $items = $manager->search($type ? (string) $type : null, $title ? (string) $title : null);
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }

        if (!$items) {
            $this->info('No results');
            return self::SUCCESS;
        }

        foreach ($items as $media) {
            $this->line(sprintf('%s | %s | %s', $media->uuid, $media->type, $media->title));
        }

        return self::SUCCESS;
    }
}

