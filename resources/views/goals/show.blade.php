@extends('layouts.app')
@include('components.bottom-nav')

@section('content')
<div class="max-w-md mx-auto px-4 pt-6 pb-28 bg-gray-50 min-h-screen font-sans antialiased">
    
    <div class="mb-4">
        <a href="{{ route('goals.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-gray-500 hover:text-teal-600 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Goals
        </a>
    </div>

    @php
        $percentage = $goal->target > 0 ? ($goal->progress / $goal->target) * 100 : 0;
        $isAchieved = $goal->progress >= $goal->target;
    @endphp

    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm space-y-4 mb-5">
        <div class="min-w-0">
            <div class="flex items-start justify-between gap-2">
                <h1 class="text-lg font-black text-gray-800 leading-snug break-words">{{ $goal->title }}</h1>
                @if ($isAchieved)
                    <span class="inline-block px-2.5 py-1 text-[10px] font-bold text-green-600 bg-green-50 rounded-lg whitespace-nowrap shrink-0">
                        🎉 Goal Tercapai!
                    </span>
                @else
                    <span class="inline-block px-2 py-0.5 text-[10px] font-black text-teal-600 bg-teal-50 rounded-md whitespace-nowrap shrink-0">
                        {{ number_format($percentage, 1) }}%
                    </span>
                @endif
            </div>
            <p class="text-xs text-gray-400 mt-1.5 leading-relaxed whitespace-pre-line">{{ $goal->description ?? 'Tidak ada deskripsi.' }}</p>
        </div>

        <div class="space-y-2 border-t border-gray-50 pt-3">
            <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-teal-500 rounded-full transition-all duration-700 ease-out"
                     style="width: {{ $percentage > 100 ? 100 : $percentage }}%;">
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-2 text-center pt-1">
                <div class="bg-gray-50 p-2 rounded-xl border border-gray-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Terkumpul</p>
                    <p class="text-xs font-bold text-teal-600 mt-0.5">Rp {{ number_format($goal->progress, 0, ',', '.') }}</p>
                </div>
                <div class="bg-gray-50 p-2 rounded-xl border border-gray-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Target Akhir</p>
                    <p class="text-xs font-bold text-gray-700 mt-0.5">Rp {{ number_format($goal->target, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>
    
    @if (!$isAchieved)
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm space-y-4 mb-6">
            <h2 class="text-xs font-bold text-gray-800 uppercase tracking-wider flex items-center gap-1.5">
                <span class="w-1.5 h-3 bg-teal-500 rounded-full"></span>
                Update Progress Tabungan
            </h2>
            
            <form id="progressForm" action="{{ route('goals.updateProgress', $goal->id) }}" method="POST" class="space-y-3.5">
                @csrf
                @method('PUT')
                
                <div>
                    <label for="progress_update" class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1.5">Tambah Nominal</label>
                    <input type="text" name="progress_update" id="progress_update" placeholder="Rp 0"
                           class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl font-bold text-teal-600 focus:outline-none focus:border-teal-500 focus:bg-white transition duration-150"
                           required>
                </div>

                <button type="submit" 
                        class="w-full bg-teal-600 text-white py-2.5 rounded-xl font-bold text-xs hover:bg-teal-700 active:scale-95 transition duration-200 shadow-sm flex items-center justify-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Simpan Progress
                </button>
            </form>
        </div>
        
        <script>
            const progressInput = document.getElementById('progress_update');
            const progressForm = document.getElementById('progress_form_submit_handler'); // Alias form

            function formatRupiah(angka, prefix = 'Rp ') {
                let number_string = angka.toString().replace(/[^,\d]/g, '');
                let split = number_string.split(',');
                let sisa = split[0].length % 3;
                let rupiah = split[0].substr(0, sisa);
                let ribuan = split[0].substr(sisa).match(/\d{3}/gi);
                
                if (ribuan) {
                    let separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }

                rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                return prefix + rupiah;
            }

            // Menerapkan masking rupiah saat diketik
            progressInput.addEventListener('keyup', function(e) {
                e.target.value = formatRupiah(this.value);
            });

            // Pembersihan tanda titik dan mata uang sebelum dikirim ke backend Laravel
            document.getElementById('progressForm').addEventListener('submit', function() {
                let rawValue = progressInput.value.replace(/\D/g, '');
                progressInput.value = rawValue;
            });
        </script>
    @endif    

    <div class="space-y-3">
        <h2 class="text-xs font-bold text-gray-800 uppercase tracking-wider flex items-center gap-1.5 px-1">
            <span class="w-1.5 h-3 bg-gray-400 rounded-full"></span>
            Riwayat Alokasi Dana
        </h2>

        <div class="space-y-2">
            @if ($transactions->isEmpty())
                <div class="text-center py-10 bg-white rounded-2xl border border-gray-100 p-4">
                    <p class="text-xs font-semibold text-gray-400">Belum ada riwayat pengisian dana untuk goal ini. 😢</p>
                </div>
            @else
                @foreach ($transactions as $transaction)
                    <div class="bg-white p-3.5 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-gray-700 truncate leading-snug">{{ $transaction->title }}</p>
                            <p class="text-[10px] text-gray-400 mt-0.5 font-medium">
                                {{ \Carbon\Carbon::parse($transaction->date)->translatedFormat('d M Y') }}
                            </p>
                        </div>
                        <div class="flex-shrink-0 text-right">
                            <p class="text-xs font-black text-teal-600">
                                + Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

</div>
@endsection