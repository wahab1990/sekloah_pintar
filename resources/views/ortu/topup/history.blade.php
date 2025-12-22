@extends('ortu.layouts.app')

@section('title', 'Riwayat Topup')

@section('content')
<div class="p-4 space-y-6">

    <h2 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-3">Riwayat Topup</h2>

    <ul class="space-y-3">
        @forelse($deposits as $dep)
            <li class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-semibold">
                            {{ ucfirst($dep->method) }} 
                            @if($dep->status === 'failed')
                                <span class="text-red-500 text-xs">(Ditolak)</span>
                            @endif
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ $dep->created_at->format('d M Y H:i') }}
                        </p>
                    </div>
                    <p class="@if($dep->status === 'success') text-green-500 @elseif($dep->status === 'failed') text-red-500 @else text-yellow-500 @endif font-bold">
                        Rp {{ number_format($dep->amount,0,',','.') }}
                    </p>
                </div>

                {{-- Jika ada bukti transfer --}}
                @if($dep->proof)
                    <div class="mt-2">
                        <a href="{{ asset('storage/'.$dep->proof) }}" target="_blank" class="text-xs text-orange-500 hover:underline">
                            Lihat Bukti Transfer
                        </a>
                    </div>
                @endif

                {{-- Jika ditolak tampilkan alasan --}}
                @if($dep->status === 'failed' && $dep->keterangan)
                    <div class="mt-3 p-2 rounded bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-200 text-sm">
                        <ion-icon name="alert-circle-outline" class="inline-block mr-1"></ion-icon>
                        <span>Alasan Ditolak: {{ $dep->keterangan }}</span>
                    </div>
                @endif
            </li>
        @empty
            <li class="bg-gray-100 dark:bg-gray-700 p-3 text-gray-500 dark:text-gray-300 text-center">
                Belum ada riwayat topup
            </li>
        @endforelse
    </ul>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $deposits->links() }}
    </div>
</div>
@endsection
