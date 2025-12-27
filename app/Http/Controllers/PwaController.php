<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use Illuminate\Support\Facades\Storage;

class PwaController extends Controller
{
    public function manifest()
    {
        // Ambil company aktif
        $company = CompanySetting::where('is_active', true)->first();

        // ======================
        // SAFE DEFAULT VALUE
        // ======================
        $appName = $company?->nama_brand
            ?? $company?->nama_perusahaan
            ?? config('app.name', 'Rumah Aplikasi');

        $description = $company?->slogan
            ?? 'Aplikasi layanan Rumah Aplikasi ' . $appName;

        $themeColor = $company?->warna_utama ?? '#4f46e5';
        $bgColor    = $company?->warna_sekunder ?? '#0b1220';

        // ======================
        // ICON HANDLING
        // ======================
        if ($company?->logo && Storage::disk('public')->exists($company->logo)) {
            $iconPath = asset('storage/' . $company->logo);
        } else {
            $iconPath = asset('pwa/icon-512.png');
        }

        return response()->json([
            // ======================
            // BASIC INFO
            // ======================
            'name'        => $appName,
            'short_name' => mb_strimwidth($appName, 0, 12, ''),
            'description'=> $description,

            // ======================
            // PWA BEHAVIOR
            // ======================
            'start_url'  => '/member/login?source=pwa',
            'scope'      => '/member/',
            'display'    => 'standalone',
            'orientation'=> 'any',

            // ======================
            // THEME
            // ======================
            'background_color' => $bgColor,
            'theme_color'      => $themeColor,

            // ======================
            // ICONS
            // ======================
            'icons' => [
                [
                    'src'     => $iconPath,
                    'sizes'   => '192x192',
                    'type'    => 'image/png',
                    'purpose' => 'any maskable',
                ],
                [
                    'src'     => $iconPath,
                    'sizes'   => '512x512',
                    'type'    => 'image/png',
                    'purpose' => 'any maskable',
                ],
            ],

            // ======================
            // SHORTCUTS (ANDROID)
            // ======================
            'shortcuts' => [
                [
                    'name' => 'Login Anggota',
                    'url'  => '/member/login?source=pwa',
                    'icons' => [
                        [
                            'src'     => $iconPath,
                            'sizes'   => '192x192',
                            'type'    => 'image/png',
                            'purpose' => 'any',
                        ],
                    ],
                ],
            ],

            // ======================
            // META
            // ======================
            'categories' => ['finance', 'business', 'productivity'],
            'lang'       => 'id-ID',
        ], 200, [
            'Content-Type' => 'application/manifest+json',
        ]);
    }
}
