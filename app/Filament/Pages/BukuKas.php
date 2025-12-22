<?php

namespace App\Filament\Pages;

use App\Models\KasTransaksi;
use App\Models\Lembaga;
use Filament\Forms;
use Filament\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;

class BukuKas extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationLabel = 'Buku Kas';
    protected static ?string $navigationGroup = 'Keuangan';
    protected static ?string $navigationIcon  = 'heroicon-o-banknotes';
protected static ?int $navigationSort     = 9;
    protected static string $view = 'filament.pages.buku-kas';

    public ?string $dari       = null;
    public ?string $sampai     = null;
    public ?int    $lembaga_id = null;

    public function mount(): void
    {
        $this->dari   = now()->startOfMonth()->toDateString();
        $this->sampai = now()->toDateString();

        $this->form->fill([
            'dari'       => $this->dari,
            'sampai'     => $this->sampai,
            'lembaga_id' => $this->lembaga_id,
        ]);
    }

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\Grid::make(3)->schema([
                Forms\Components\DatePicker::make('dari')
                    ->label('Dari Tanggal')
                    ->reactive()
                    ->afterStateUpdated(fn ($state) => $this->dari = $state),

                Forms\Components\DatePicker::make('sampai')
                    ->label('Sampai Tanggal')
                    ->reactive()
                    ->afterStateUpdated(fn ($state) => $this->sampai = $state),

                Forms\Components\Select::make('lembaga_id')
                    ->label('Lembaga')
                    ->options(Lembaga::orderBy('nama')->pluck('nama', 'id'))
                    ->searchable()
                    ->placeholder('Semua Lembaga')
                    ->reactive()
                    ->afterStateUpdated(fn ($state) => $this->lembaga_id = $state),
            ]),
        ];
    }

    /** DATA KAS DALAM PERIODE */
    public function getKas()
{
    $start = $this->dari . ' 00:00:00';
    $end   = $this->sampai . ' 23:59:59';

    return \App\Models\KasTransaksi::with('lembaga')
        ->whereBetween('tanggal', [$start, $end])
        ->when($this->lembaga_id, fn($q) =>
            $q->where('lembaga_id', $this->lembaga_id)
        )
        ->orderBy('tanggal', 'asc')
        ->get();
}


    /** SALDO AWAL (sebelum tanggal "dari") */
    public function getSaldoAwal(): float
{
    $before = \App\Models\KasTransaksi::where('tanggal', '<', $this->dari . ' 00:00:00')
        ->when($this->lembaga_id, fn($q) =>
            $q->where('lembaga_id', $this->lembaga_id)
        )
        ->get();

    return $before->where('tipe', 'masuk')->sum('nominal')
         - $before->where('tipe', 'keluar')->sum('nominal');
}


    /** SALDO AKHIR */
    public function getSaldoAkhir(): float
    {
        $kas = $this->getKas();

        $masuk  = $kas->where('tipe', 'masuk')->sum('nominal');
        $keluar = $kas->where('tipe', 'keluar')->sum('nominal');

        return $this->getSaldoAwal() + $masuk - $keluar;
    }
}
