<?php

namespace Bytecrunch\AuthSuite\Concerns;

use Filament\Panel;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;

/**
 * Add to your host app's User model to opt it into auth-suite:
 * roles/permissions (Spatie), activity logging (Spatie), and
 * Filament panel access.
 */
trait HasAuthSuite
{
    use HasRoles;
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Default Filament panel gate: any authenticated user may enter the
     * panel, with per-resource access controlled by Filament Shield policies.
     * Override in your User model if you need coarser panel-level gating.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }
}
