<?php

namespace App\Filament\Resources\NilaiMapelResource\Pages;

use App\Filament\Resources\NilaiMapelResource;
use App\Models\NilaiMapel;
use App\Models\TahunAjaran;
use Filament\Resources\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;

use Filament\Tables\Actions\Action;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
class LaporanNilaiMapel extends Page implements Tables\Contracts\HasTable
{
    use InteractsWithTable;

    protected static string $resource = NilaiMapelResource::class;
    protected static string $view = 'filament.resources.nilai-mapel-resource.pages.laporan-nilai-mapel';
    protected static ?string $title = 'Laporan Nilai Mapel';

    public function table(Table $table): Table
    {
        return $table
            ->query(NilaiMapel::query()->with(['siswa', 'mapel', 'tahunAjaran', 'lembaga']))
            ->columns([
                Tables\Columns\TextColumn::make('siswa.nama')->label('Siswa')->searchable(),
                Tables\Columns\TextColumn::make('mapel.nama_mapel')->label('Mapel')->sortable(),
                Tables\Columns\TextColumn::make('nilai')->label('Nilai')->alignCenter(),
                Tables\Columns\TextColumn::make('predikat')->label('Predikat')->alignCenter(),
                Tables\Columns\TextColumn::make('deskripsi')->label('Deskripsi')->limit(60),
                Tables\Columns\TextColumn::make('tahunAjaran.nama')
                    ->label('Tahun Ajaran')
                    ->description(fn($record) => 'Semester ' . ucfirst($record->tahunAjaran->semester ?? '-')),
                Tables\Columns\TextColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->visible(fn() => auth()->user()?->isYayasan()),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('lembaga_id')
                    ->label('Filter Lembaga')
                    ->relationship('lembaga', 'nama')
                    ->visible(fn() => auth()->user()?->isYayasan()),
                Tables\Filters\SelectFilter::make('mapel_id')
                    ->label('Filter Mapel')
                    ->relationship('mapel', 'nama_mapel'),
                Tables\Filters\SelectFilter::make('tahun_ajaran_id')
                    ->label('Filter Tahun Ajaran')
                    ->options(
                        TahunAjaran::orderByDesc('id')->get()->mapWithKeys(fn($t) => [
                            $t->id => "{$t->nama} - Semester " . ucfirst($t->semester),
                        ])
                    ),
            ])
            ->headerActions([
                Action::make('export_excel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->action(fn() => $this->exportExcel()),

                Action::make('export_pdf')
                    ->label('Export PDF')
                    ->icon('heroicon-o-printer')
                    ->color('danger')
                    ->action(fn() => $this->exportPdf()),
            ])
            ->defaultSort('id', 'desc');
    }

    /** 🧮 Export ke Excel */
    public function exportExcel()
    {
        $filename = 'laporan_nilai_mapel_' . now()->format('Y_m_d_His') . '.xlsx';

        return Excel::download(new class implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings {
            public function collection()
            {
                return NilaiMapel::with(['siswa', 'mapel', 'tahunAjaran'])->get()->map(function ($n) {
                    return [
                        'Siswa' => $n->siswa->nama ?? '-',
                        'Mapel' => $n->mapel->nama_mapel ?? '-',
                        'Nilai' => $n->pengetahuan ?? $n->nilai ?? '-',
                        'Predikat' => $n->predikat_pengetahuan ?? $n->predikat ?? '-',
                        'Deskripsi' => $n->deskripsi_pengetahuan ?? $n->deskripsi ?? '-',
                        'Tahun Ajaran' => $n->tahunAjaran->nama ?? '-',
                        'Semester' => ucfirst($n->tahunAjaran->semester ?? '-'),
                    ];
                });
            }
            public function headings(): array
            {
                return ['Siswa', 'Mapel', 'Nilai', 'Predikat', 'Deskripsi', 'Tahun Ajaran', 'Semester'];
            }
        }, $filename);
    }

    /** 🧾 Export ke PDF */
    public function exportPdf()
    {
        $data = NilaiMapel::with(['siswa', 'mapel', 'tahunAjaran'])->get();
        $pdf = Pdf::loadView('exports.laporan-nilai-mapel', ['data' => $data]);
        return response()->streamDownload(fn() => print($pdf->output()), 'laporan_nilai_mapel.pdf');
    }
}