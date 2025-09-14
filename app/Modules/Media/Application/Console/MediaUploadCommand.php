<?php

namespace App\Modules\Media\Application\Console;

use App\Modules\Media\Application\MediaManagerService;
use Illuminate\Console\Command;

class MediaUploadCommand extends Command
{
    protected $signature = 'media:upload \
        {--type= : Media type (image, video, audio, graph, file)} \
        {--title= : Title} \
        {--description= : Description} \
        {--source= : Source URL} \
        {--metadata= : JSON metadata}';

    protected $description = 'Simulate media upload and store an entry';

    public function handle(MediaManagerService $manager): int
    {
        $type = (string) $this->option('type');
        $title = (string) $this->option('title');
        $source = (string) $this->option('source');
        $description = (string) ($this->option('description') ?? '');
        $metadataJson = (string) ($this->option('metadata') ?? '');

        if ($metadataJson !== '') {
            $metadata = json_decode($metadataJson, true);
            if (!is_array($metadata)) {
                $this->error('Invalid --metadata JSON');
                return self::INVALID;
            }
        } else {
            $metadata = [];
        }

        try {
            $media = $manager->create([
                'type' => $type,
                'title' => $title,
                'description' => $description,
                'source_url' => $source,
                'metadata' => $metadata,
            ]);
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }

        $this->info('Media uploaded: ' . $media->uuid);
        $this->line(json_encode($media->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        return self::SUCCESS;
    }
}

