<?php

namespace App\Providers\Filament;

use App\Filament\Auth\MandatoryEmailAuthentication;
use App\Filament\Pages\Auth\EditAdminProfile;
use App\Filament\Pages\Auth\RobotLogin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('loginadmn')
            ->login(RobotLogin::class)
            ->profile(EditAdminProfile::class)
            /*
             * Changing the address sends a confirmation link to the new mailbox
             * and a "this wasn't me" link to the old one, so an account cannot
             * be quietly walked away with.
             */
            ->emailChangeVerification()
            ->multiFactorAuthentication([
                MandatoryEmailAuthentication::make(),
            ], isRequired: true)
            ->colors([
                'primary' => Color::Cyan,
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(
                    '<script async src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>'
                ),
            )
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): View => view('filament.panel-transitions'),
            )
            /*
             * Loaded here rather than from the page's own view: a Livewire
             * component must have a single root element, and asset tags at the
             * top of that view would be adopted as the root instead of the page.
             */
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(
                    Vite::useHotFile('hot')->withEntryPoints([
                        'resources/css/login-robot.css',
                        'resources/js/login-robot.ts',
                    ])->toHtml()
                ),
                scopes: RobotLogin::class,
            )
            /*
             * Navigating swaps the page in place instead of reloading the
             * document, so the sidebar stays put and there is no white flash
             * between pages — which is what makes an entry animation read as
             * movement rather than as a redraw.
             */
            ->spa()
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
