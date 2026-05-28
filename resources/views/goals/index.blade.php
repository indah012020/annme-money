@extends('layouts.app')
@include('components.bottom-nav')

@section('content')
<div class="max-w-md mx-auto px-4 pt-6 pb-28 bg-gray-50 min-h-screen font-sans antialiased">
    
    <div class="flex items-center justify-between gap-4 mb-5">
        <div class="min-w-0">
            <p class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-widest">Rencana Masa Depan</p>
            <h1 class="text-xl sm:text-2xl font-black text-gray-800 flex items-center gap-2 mt-0.5 truncate">
                <span class="p-2 bg-teal-100 text-teal-600 rounded-xl flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2" />
                        <circle cx="12" cy="12" r="10" />
                    </svg>
                </span>
                Goals
            </h1>
        </div>

        @if(!$goals->isEmpty())
            <a href="{{ route('goals.create') }}"
               class="bg-teal-600 text-white px-3.5 py-2 rounded-xl font-semibold text-xs sm:text-sm hover:bg-teal-700 active:scale-95 transition duration-200 shadow-sm flex items-center gap-1.5 flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 stroke-[3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah
            </a>
        @endif
    </div>

    @if(!$goals->isEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6">
            
            <div class="bg-gradient-to-br from-teal-600 to-teal-700 p-3.5 sm:p-4 rounded-2xl text-white shadow-sm shadow-teal-100 flex flex-col justify-between">
                <div>
                    <p class="text-[10px] sm:text-[9px] font-bold uppercase tracking-wider text-teal-200 opacity-90">Total Dana</p>
                    <p class="text-sm sm:text-xs font-black mt-1 break-all sm:truncate">Rp {{ number_format($totalProgress, 0, ',', '.') }}</p>
                </div>
                <p class="text-[9px] sm:text-[8px] text-teal-100 mt-1 sm:mt-0.5 opacity-75">Telah diamankan</p>
            </div>

            <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between">
                <div>
                    <p class="text-[10px] sm:text-[9px] font-bold uppercase tracking-wider text-gray-400">Sisa Target</p>
                    <p class="text-sm sm:text-xs font-black text-gray-800 mt-1 break-all sm:truncate">Rp {{ number_format($leftToSave, 0, ',', '.') }}</p>
                </div>
                <p class="text-[9px] sm:text-[8px] text-gray-400 mt-1 sm:mt-0.5">Kekurangan dana</p>
            </div>

            <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between">
                <div>
                    <p class="text-[10px] sm:text-[9px] font-bold uppercase tracking-wider text-gray-400">Success Rate</p>
                    <div class="text-sm sm:text-xs font-black text-emerald-600 mt-1 flex items-center gap-1 sm:gap-0.5">
                        <span>{{ number_format($successRate, 0) }}%</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 sm:w-3 sm:h-3 text-emerald-500 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.297a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                <p class="text-[9px] sm:text-[8px] text-gray-400 mt-1 sm:mt-0.5">{{ $achievedGoalsCount }}/{{ $totalGoalsCount }} Goal sukses</p>
            </div>

        </div>
    @endif

    <div class="space-y-4">
        @if($goals->isEmpty())
            <div class="text-center py-16 px-4 flex flex-col items-center">
                <div class="w-20 h-20 bg-teal-50 rounded-full flex items-center justify-center text-teal-500 mb-4 animate-pulse">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2" />
                        <circle cx="12" cy="12" r="10" />
                    </svg>
                </div>
                <h3 class="text-base font-bold text-gray-700">Belum ada Goal 😢</h3>
                <p class="text-xs text-gray-400 max-w-xs mt-1 px-4">Ayo buat impian dan target keuangan jangka panjangmu dari sekarang!</p>
                
                <a href="{{ route('goals.create') }}"
                   class="mt-4 bg-teal-600 text-white px-5 py-2.5 rounded-xl font-bold text-xs hover:bg-teal-700 shadow-sm transition duration-200">
                    + Buat Goal Baru
                </a>
            </div>
        @else
            @foreach ($goals as $goal)
                @php
                    $percentage = $goal->target > 0 ? ($goal->progress / $goal->target) * 100 : 0;
                    $isAchieved = $goal->progress >= $goal->target;
                @endphp
                
                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm space-y-3.5 hover:border-gray-200 transition duration-150">
                    
                    <div class="flex justify-between items-start gap-3">
                        <div class="min-w-0 flex-1">
                            <h2 class="font-bold text-gray-800 text-sm sm:text-base truncate leading-snug">{{ $goal->title }}</h2>
                            <p class="text-xs text-gray-400 mt-0.5 line-clamp-2 leading-relaxed whitespace-pre-line">{{ $goal->description ?? 'Tidak ada deskripsi.' }}</p>
                        </div>
                        
                        <div class="flex-shrink-0 text-right">
                            @if ($isAchieved)
                                <span class="inline-block px-2.5 py-1 text-[10px] font-bold text-emerald-600 bg-emerald-50 rounded-lg whitespace-nowrap">
                                    🎉 Tercapai!
                                </span>
                            @else
                                <span class="inline-block px-2 py-0.5 text-[10px] font-black text-teal-600 bg-teal-50 rounded-md whitespace-nowrap mb-1">
                                    {{ number_format($percentage, 1) }}%
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-teal-500 rounded-full transition-all duration-700 ease-out"
                                 style="width: {{ $percentage > 100 ? 100 : $percentage }}%;">
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center text-[10px] sm:text-xs text-gray-400">
                            <span>Progress Terkumpul</span>
                            <span class="font-semibold text-gray-700">
                                Rp {{ number_format($goal->progress, 0, ',', '.') }} <span class="font-normal text-gray-400">/ Rp {{ number_format($goal->target, 0, ',', '.') }}</span>
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 border-t border-gray-50 pt-2 w-full">
                        <a href="{{ route('goals.show', $goal->id) }}" 
                           class="p-1.5 text-gray-500 hover:text-teal-600 bg-gray-50 hover:bg-teal-50 rounded-md transition active:scale-90 flex items-center justify-center gap-1 text-[11px] font-bold px-2.5" 
                           title="Detail">
                            <span>Detail & Riwayat</span>
                        </a>

                        @if (!$isAchieved)
                            <a href="{{ route('goals.edit', $goal->id) }}" 
                               class="p-1.5 text-gray-400 hover:text-yellow-500 bg-gray-50 hover:bg-yellow-50 rounded-md transition active:scale-90 flex items-center justify-center" 
                               title="Edit">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                        @endif
                        
                        <form action="{{ route('goals.destroy', $goal->id) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus goal ini?');" 
                              class="block m-0 p-0 flex items-center justify-center">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="p-1.5 text-gray-400 hover:text-red-500 bg-gray-50 hover:bg-red-50 rounded-md transition active:scale-90 flex items-center justify-center" 
                                    title="Hapus">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </div>

                </div>
            @endforeach

            @if($goals->hasPages())
                <div class="mt-6 px-2 custom-pagination">
                    {{ $goals->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection