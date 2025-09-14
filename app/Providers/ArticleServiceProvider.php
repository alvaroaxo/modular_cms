<?php

namespace App\Providers;

use App\Modules\Article\Application\Console\ArticleShowCommand;
use Illuminate\Support\ServiceProvider;

class ArticleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // No bindings needed for now
    }

    public function boot(): void
    {
        $this->commands([
            ArticleShowCommand::class,
        ]);
    }
}

