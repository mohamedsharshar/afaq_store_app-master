<?php
namespace Modules\Admin\Providers;
// namespace App\Providers\Filament;

use CactusGalaxy\FilamentAstrotomic\FilamentAstrotomicTranslatablePlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Modules\Admin\Filament\Resources\RoleResource;
use Modules\Admin\Filament\Resources\SettingMsResource;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('A_ms_admin')
            ->path('A_ms_admin')
            ->login()
            ->default()
            ->sidebarWidth('17rem')
            ->colors([
                'primary' => Color::Amber,
            ])
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->globalSearch(true)
            ->discoverResources(in: base_path(path: 'Modules/Admin/Filament/Resources'), for: 'Modules\\Admin\\Filament\\Resources')
            ->discoverPages(in: base_path('Modules/Admin/Filament/Pages'), for: 'Modules\\Admin\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
             ->discoverWidgets(in: app_path('Filament/Admin/Widgets'), for: 'App\\Filament\\Admin\\Widgets')
            ->discoverWidgets(in: base_path('Modules/Admin/Filament/Widgets'), for: 'Modules\\Admin\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                //Widgets\FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->plugins([
                FilamentAstrotomicTranslatablePlugin::make(),
            ])
            ->navigationItems([
                NavigationItem::make('settings')
                    ->label(__('ms_lang.Settings'))
                    ->url(fn() => SettingMsResource::getUrl('edit', ['record' => 1]))
                    ->icon('heroicon-o-cog-6-tooth')
                    ->sort(13),
            ]);
    }
}