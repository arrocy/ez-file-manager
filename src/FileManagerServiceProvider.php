<?php

namespace Arrocy\FileManager;

use Illuminate\Support\ServiceProvider;

class FileManagerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/file-manager.php', 'file-manager');
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'file-manager');

        $this->injectSidebarMenu();
    }

    protected function injectSidebarMenu(): void
    {
        $items = config('menu.sidebar.workspace.items');

        if (isset($items)) {
            $items[] = ['label' => 'File Manager', 'icon' => 'fa-solid fa-folder-tree fa-fw', 'route' => 'file-manager.index'];
            config(['menu.sidebar.workspace.items' => $items]);
        }
    }
}
