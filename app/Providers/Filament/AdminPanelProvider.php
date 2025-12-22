<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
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
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Facades\Filament;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use App\Models\Yayasan;

class AdminPanelProvider extends PanelProvider
{


    public function userMenuItems(): array
    {
        $user = Filament::auth()->user();

        return [
            \Filament\Navigation\UserMenuItem::make()
                ->label($user->name)
                ->url(route('filament.admin.pages.profile-page'))
                ->icon('heroicon-o-user'),

            \Filament\Navigation\UserMenuItem::make()
                ->label($user->email)
                ->url(route('filament.admin.pages.profile-page'))
                ->icon('heroicon-o-envelope'),
            \Filament\Navigation\UserMenuItem::make()
                ->label('Keluar')
                ->url(route('filament.admin.auth.logout'))
                ->icon('heroicon-o-arrow-right-on-rectangle')
                ->color('danger')
                ->extraAttributes(['class' => 'text-red-500 font-semibold']),

        ];
    }

    public function getUserAvatar(): ?string
    {
        $user = Filament::auth()->user();
        return $user->profile_photo
            ? asset('storage/' . $user->profile_photo)
            : null;
    }

    public function panel(Panel $panel): Panel
    {
        $yayasan = Yayasan::first();

        // 🖼️ Tentukan logo & favicon (fallback aman)
        $logoPath = $yayasan?->logo
            ? 'storage/' . $yayasan->logo
            : 'images/logo.png';

        $faviconPath = $yayasan?->logo
            ? 'storage/' . $yayasan->logo
            : 'images/favicon.png';
        $logo = $yayasan?->getLogoUrlAttribute();
        // 🎨 Brand name dari nama yayasan
        $brandName = $yayasan?->nama ?? 'Yayasan Sekolah';

        // 💬 Warna default (bisa diset manual atau dari tema)
        $warnaUtama = '#4f46e5'; // Indigo default

        // 🧱 Return panel Filament
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->favicon(asset($logoPath))
            ->brandName($brandName)
            ->brandLogo(fn() => view('filament.brand', [
                'logo' => $logo,
                'name' => $brandName,
            ]))

            ->colors([
                'primary' => $warnaUtama,
            ])
            ->renderHook(
            'panels::head.end',
            fn () => <<<'HTML'
                <!-- Ionicons Loader -->
                <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
                <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
            HTML
        )
        ->renderHook(
            'panels::body.end',
            fn () => <<<'HTML'
                <!-- Re-Init Ionicons after Livewire DOM updates -->
                <script>
                    document.addEventListener("livewire:navigated", () => {
                        if (!customElements.get("ion-icon")) {
                            const s = document.createElement("script");
                            s.type = "module";
                            s.src = "https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js";
                            document.head.appendChild(s);
                        }
                    });
                </script>
            HTML
        )
            ->maxContentWidth('full')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->sidebarCollapsibleOnDesktop()
            ->spa()

            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->navigationGroups([
                NavigationGroup::make('Landing Page')->icon('heroicon-o-globe-alt'),
                NavigationGroup::make('Data Master')->icon('heroicon-o-folder-open'),
                NavigationGroup::make('Pengaturan Kartu')->icon('heroicon-o-credit-card'),
                NavigationGroup::make('Manajemen Kantin')->icon('heroicon-o-shopping-bag'),
                NavigationGroup::make('Akademik')->icon('heroicon-o-academic-cap'),
                NavigationGroup::make('Keuangan')->icon('heroicon-o-banknotes'),
                NavigationGroup::make('Tahfidz & Pembinaan')->icon('heroicon-o-book-open'),
                NavigationGroup::make('Rekap & Statistik')->icon('heroicon-o-chart-bar'),
                NavigationGroup::make('PPDB')->icon('heroicon-o-identification'),
                NavigationGroup::make('Sistem')->icon('heroicon-o-cog-6-tooth'),


            ])

            ->widgets([

                \App\Filament\Widgets\SiswaPerLembagaChart::class,
                \App\Filament\Widgets\TunggakanPerLembagaChart::class,
                \App\Filament\Widgets\TopTahfidz::class,
                \App\Filament\Widgets\TopPrestasi::class,
                \App\Filament\Widgets\TopPelanggaran::class,
                \App\Filament\Widgets\TopIzin::class,
                \App\Filament\Widgets\StatsOverviewKampus::class,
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

            ->bootUsing(function () {
                Filament::serving(function () {
                    if (auth()->check()) {
                        Filament::registerRenderHook(
                            'panels::body.start',
                            fn() => view('components.role-banner')
                        );
                    }
                });
            });
    }
}
