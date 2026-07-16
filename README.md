# Bytecrunch Auth Suite

Reusable authentication + authorization + activity log + Filament SPA dashboard for Laravel 12 apps.

Bundles:
- **Authentication** — Filament panel login/logout/password-reset (Laravel session guard, no separate Breeze/Fortify needed).
- **Authorization** — [`spatie/laravel-permission`](https://spatie.be/docs/laravel-permission) roles/permissions, auto-enforced on every Filament resource via [`bezhansalleh/filament-shield`](https://filamentphp.com/plugins/bezhansalleh-shield).
- **Activity log** — [`spatie/laravel-activitylog`](https://spatie.be/docs/laravel-activitylog) with a read-only Filament resource (before/after diff viewer).
- **SPA dashboard** — a `Filament\Contracts\Plugin` (`AuthSuitePlugin`) you register on your own panel.

## Installation

1. Add the path repository (already done in this repo's root `composer.json` if developing alongside the harness app) and require the package:

   ```bash
   composer require bytecrunch/auth-suite:*
   ```

2. Install Filament (if not already installed) and create a panel:

   ```bash
   composer require filament/filament:"^3.3"
   php artisan filament:install --panels
   ```

3. Register the plugin on your panel (e.g. `app/Providers/Filament/AdminPanelProvider.php`):

   ```php
   use Bytecrunch\AuthSuite\AuthSuitePlugin;

   public function panel(Panel $panel): Panel
   {
       return $panel
           // ...
           ->plugin(AuthSuitePlugin::make());
   }
   ```

4. Add the `HasAuthSuite` trait to your `User` model:

   ```php
   use Bytecrunch\AuthSuite\Concerns\HasAuthSuite;

   class User extends Authenticatable
   {
       use HasAuthSuite;
   }
   ```

5. Install Filament Shield and generate policies for your resources:

   ```bash
   composer require bezhansalleh/filament-shield
   php artisan shield:install admin
   ```

6. Run the auth-suite installer — publishes/migrates the Spatie Permission + Activitylog tables, publishes `config/auth-suite.php`, and seeds a `super_admin` role:

   ```bash
   php artisan auth-suite:install
   ```

7. Create your first admin user and grant it the super-admin role:

   ```bash
   php artisan make:filament-user
   php artisan tinker --execute="\App\Models\User::first()->assignRole('super_admin');"
   ```

Visit `/admin/login` — Users, Roles (from Shield), and Activity Log now appear in the sidebar.

## Configuration

Published to `config/auth-suite.php`:

| Key | Purpose |
|---|---|
| `super_admin_role` | Role name granted blanket Gate access (default `super_admin`) |
| `navigation_group` | Filament nav group for Users/Activity Log |
| `activity_log.enabled` | Toggle the Activity Log resource |
| `activity_log.retention_days` | Used with Spatie's `activitylog:clean` command |
| `user_model` | Eloquent model managed by `UserResource` |

## Testing

From this package directory:

```bash
composer install
vendor/bin/phpunit
```
