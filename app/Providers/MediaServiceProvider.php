<?php

namespace App\Providers;

use App\Modules\Media\Application\Console\MediaEnrichCommand;
use App\Modules\Media\Application\Console\MediaSearchCommand;
use App\Modules\Media\Application\Console\MediaUploadCommand;
use App\Modules\Media\Application\MediaMetadataService;
use App\Modules\Media\Contracts\MediaRepositoryInterface;
use App\Modules\Media\Domain\MediaValidator;
use App\Modules\Media\Infrastructure\JsonFileMediaRepository;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;

class MediaServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public function register(): void
    {
        $this->app->singleton(MediaRepositoryInterface::class, function () {
            return match (config('media.repository.driver')) {
                'sqlite' => new \App\Modules\Media\Infrastructure\SqliteMediaRepository(
                    config('media.repository.sqlite.path')
                ),
                default => new JsonFileMediaRepository(
                    config('media.repository.json_file.path')
                ),
            };
        });

        $this->app->singleton(MediaValidator::class, function () {
            $types = config('media.allowed_types');
            return new MediaValidator($types);
        });

        $this->app->singleton(MediaMetadataService::class, fn () => new MediaMetadataService());
    }

    public function boot(): void
    {
        $this->commands([
            MediaUploadCommand::class,
            MediaSearchCommand::class,
            MediaEnrichCommand::class,
        ]);
    }

    public function provides(): array
    {
        return [
            MediaRepositoryInterface::class,
            MediaValidator::class,
            MediaMetadataService::class,
        ];
    }
}
