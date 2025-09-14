<?php

namespace App\Modules\Media\Application\Console;

use App\Modules\Media\Application\MediaManagerService;
use Illuminate\Console\Command;

class MediaEnrichCommand extends Command
{
    protected $signature = 'media:enrich {uuid}';

    protected $description = 'Enrich media metadata by UUID';

    public function handle(MediaManagerService $manager): int
    {
        $uuid = (string) $this->argument('uuid');
        $media = $manager->enrich($uuid);
        if (! $media) {
            $this->error('Media not found: ' . $uuid);
            return self::FAILURE;
        }
        $this->info('Metadata enriched for: ' . $uuid);
        $this->line(json_encode($media->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        return self::SUCCESS;
    }
}

