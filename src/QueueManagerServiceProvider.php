<?php

namespace LaveroAdmin\Admin\QueueManager;

use Illuminate\Support\ServiceProvider;

class QueueManagerServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the Queue Manager extension services.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'lavero-admin-queue-manager');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'lavero-admin-queue-manager');

        $this->registerPublishing();

        QueueManager::boot();
    }

    /**
     * Register publishable resources for safe customization.
     *
     * @return void
     */
    protected function registerPublishing(): void
    {
        $langPath = function_exists('lang_path')
            ? lang_path('vendor/lavero-admin-queue-manager')
            : resource_path('lang/vendor/lavero-admin-queue-manager');

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/lavero-admin-queue-manager'),
        ], 'lavero-admin-queue-manager-views');

        $this->publishes([
            __DIR__.'/../resources/lang' => $langPath,
        ], 'lavero-admin-queue-manager-lang');
    }
}
