<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Admin\Settings\SettingsRepository;
use App\Repositories\Admin\SettingsRepositoryInterface;


class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(
            SettingsRepositoryInterface::class,
            SettingsRepository::class
        );
    }
}