<?php

namespace App\Forms\Components;

use Closure;
use Filament\Forms\Components\Field;

class IoniconPicker extends Field
{
    protected string $view = 'forms.components.ionicon-picker';

    protected array | Closure $icons = [];
    
    protected function setUp(): void
    {
        parent::setUp();

        $this->extraAttributes([
            'wire:ignore' => true,
        ]);
    }
 public function icons(array | Closure $icons): static
    {
        $this->icons = $icons;
        return $this;
    }
    public function getIcons(): array
    {
        $icons = $this->evaluate($this->icons);

        if (!empty($icons)) {
            return $icons;
        }
        return [

            // Main UI
            'home-outline',
            'menu-outline',
            'grid-outline',
            'search-outline',
            'settings-outline',
            'options-outline',
            'refresh-outline',
            'close-outline',
            'add-outline',

            // User / Role
            'person-outline',
            'people-outline',
            'person-add-outline',
            'person-circle-outline',

            // Pendidikan
            'school-outline',
            'book-outline',
            'document-text-outline',
            'library-outline',
            'pencil-outline',
            'trophy-outline',
            'medal-outline',

            // Keuangan & Kantin
            'cash-outline',
            'wallet-outline',
            'pricetags-outline',
            'cart-outline',
            'bag-handle-outline',
            'qr-code-outline',

            // Absensi & Aktivitas
            'calendar-checkmark-outline',
            'checkmark-done-outline',
            'walk-outline',
            'alarm-outline',

            // Komunikasi & Notifikasi
            'chatbubbles-outline',
            'notifications-outline',
            'call-outline',
            'mail-outline',

            // Asrama & Fasilitas
            'bed-outline',
            'bus-outline',
            'bicycle-outline',

            // Keamanan
            'shield-checkmark-outline',
            'finger-print-outline',
            'key-outline',

            // Statistik
            'stats-chart-outline',
            'pie-chart-outline',

            // Media
            'camera-outline',
            'image-outline',

        ];
    }
}
