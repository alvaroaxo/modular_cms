<?php

namespace App\Modules\Media\Application;

use App\Modules\Media\Domain\Media;

class MediaMetadataService
{
    public function enrich(Media $media): array
    {
        $metadata = $media->metadata;

        // Extract source host
        $host = parse_url($media->sourceUrl, PHP_URL_HOST);
        if ($host && !isset($metadata['source_host'])) {
            $metadata['source_host'] = $host;
        }

        // Extract file extension from URL path
        $path = parse_url($media->sourceUrl, PHP_URL_PATH) ?: '';
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        if ($ext && !isset($metadata['extension'])) {
            $metadata['extension'] = strtolower($ext);
        }

        // Type-specific default flags
        if ($media->type === 'image') {
            $metadata['is_visual'] = true;
        } elseif (in_array($media->type, ['video', 'audio'], true)) {
            $metadata['has_duration'] = $metadata['has_duration'] ?? false;
        } else {
            $metadata['is_downloadable'] = $metadata['is_downloadable'] ?? true;
        }

        return $metadata;
    }
}

