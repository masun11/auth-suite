<?php

namespace Bytecrunch\AuthSuite;

use Bytecrunch\AuthSuite\Filament\Resources\ActivityResource;
use Bytecrunch\AuthSuite\Filament\Resources\UserResource;
use Bytecrunch\AuthSuite\Filament\Widgets\AuthSuiteOverviewWidget;
use Filament\Contracts\Plugin;
use Filament\Panel;

class AuthSuitePlugin implements Plugin
{
    public static function make(): static
    {
        return new static();
    }

    public function getId(): string
    {
        return 'auth-suite';
    }

    public function register(Panel $panel): void
    {
        $resources = [UserResource::class];

        if (config('auth-suite.activity_log.enabled', true)) {
            $resources[] = ActivityResource::class;
        }

        $panel
            ->resources($resources)
            ->widgets([
                AuthSuiteOverviewWidget::class,
            ]);
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
