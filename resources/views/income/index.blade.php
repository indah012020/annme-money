@extends('layouts.app')
@include('components.bottom-nav')

@section('content')
<div class="max-w-md mx-auto px-4 pt-6 pb-28 bg-gray-50 min-h-screen font-sans antialiased">
    
    <div class="flex items-center justify-between gap-4 mb-6">
        <div class="min-w-0">
            <p class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-widest">Catatan Keuangan</p>
            <h1 class="text-xl sm:text-2xl font-black text-gray-800 flex items-center gap-2 mt-0.5 truncate">
                <span class="p-2 bg-green-100 text-green-600 rounded-xl flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
                Pemasukan
            </h1>
        </div>

        @if($incomes->isNotEmpty())
            <a href="{{ route('income.create') }}"
               class="bg-green-600 text-white px-3.5 py-2 rounded-xl font-semibold text-xs sm:text-sm hover:bg-green-700 active:scale-95 transition duration-200 shadow-sm flex items-center gap-1.5 flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 stroke-[3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah
            </a>
        @endif
    </div>

    @if($incomes->isNotEmpty())
        <div class="bg-gradient-to-br from-green-600 to-emerald-500 rounded-2xl p-5 text-white shadow-md mb-6">
            <p class="text-green-100 text-[10px] sm:text-xs font-semibold tracking-wider uppercase">Total Pemasukan Bulan Ini</p>
            <p class="text-2xl sm:text-3xl font-black mt-1 tracking-tight">
                Rp {{ number_format($totalIncomeThisMonth, 0, ',', '.') }}
            </p>
        </div>
    @endif

    <div class="space-y-3">
        @if($incomes->isEmpty())
            <div class="text-center py-12 px-4 flex flex-col items-center">
                <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center text-green-500 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </div>
                <h3 class="text-base font-bold text-gray-700">Belum ada Pemasukan</h3>
                <p class="text-xs text-gray-400 max-w-xs mt-1 px-4">Dompetmu masih sepi nih, yuk catat pemasukan pertamamu sekarang!</p>
                
                <a href="{{ route('income.create') }}"
                   class="mt-4 bg-green-600 text-white px-5 py-2.5 rounded-xl font-bold text-xs hover:bg-green-700 shadow-sm transition duration-200">
                    + Catat Pemasukan
                </a>
            </div>
        @else
            @foreach($incomes as $income)
                <div class="bg-white p-3.5 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between gap-3 hover:border-gray-200 transition duration-150">
                    
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center text-green-600 flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h2 class="font-bold text-gray-800 text-xs sm:text-sm truncate leading-snug">{{ $income->title }}</h2>
                            <div class="flex items-center gap-1.5 mt-0.5 text-[10px] sm:text-xs text-gray-400 flex-wrap">
                                <span class="bg-gray-100 px-1.5 py-0.5 rounded text-gray-500 font-medium whitespace-nowrap">
                                    {{ optional($income->category)->name ?? 'Umum' }}
                                </span>
                                <span class="text-gray-300">•</span>
                                <span class="whitespace-nowrap">{{ \Carbon\Carbon::parse($income->date)->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col items-end justify-between self-stretch flex-shrink-0">
                        <p class="font-extrabold text-green-600 text-sm sm:text-base whitespace-nowrap">
                            +Rp {{ number_format($income->amount, 0, ',', '.') }}
                        </p>
                        
                        <div class="flex items-center justify-end gap-1 mt-2 border-t border-gray-50 pt-2 w-full">
                            <a href="{{ route('income.edit', $income->id) }}" 
                            class="p-2 text-gray-400 hover:text-yellow-500 bg-gray-50 hover:bg-yellow-50 rounded-lg transition active:scale-95 flex items-center justify-center" 
                            title="Edit">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-4.5 sm:h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>

                            <form action="{{ route('income.destroy', $income->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus pemasukan ini?');" 
                                class="block m-0 p-0 flex items-center justify-center">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="p-2 text-gray-400 hover:text-red-500 bg-gray-50 hover:bg-red-50 rounded-lg transition active:scale-95 flex items-center justify-center" 
                                        title="Hapus">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-4.5 sm:h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            @endforeach

            @if($incomes->hasPages())
                <div class="mt-6 px-2 custom-pagination">
                    {{ $incomes->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection