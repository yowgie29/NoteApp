<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\NoteService;
use App\Repositories\NoteRepositoryInterface;
use App\Repositories\NoteRepository;

class NoteServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Binding interface ke repository
        $this->app->bind(NoteRepositoryInterface::class, NoteRepository::class);
        
        // Binding service ke container
        $this->app->singleton(NoteService::class, function ($app) {
            return new NoteService($app->make(NoteRepositoryInterface::class));
        });
    }

    public function boot(): void
    {
        // Load routes, views, dll
    }
}