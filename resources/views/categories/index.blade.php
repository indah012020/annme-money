@extends('layouts.app')
@include('components.bottom-nav')

@section('content')
<div class="max-w-md mx-auto px-4 pt-6 pb-28 bg-gray-50 min-h-screen font-sans antialiased">
    
    <div class="mb-4">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-gray-500 hover:text-indigo-600 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Beranda
        </a>
    </div>

    <div class="flex justify-between items-center gap-4 mb-6">
        <div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Pengaturan Data</p>
            <h1 class="text-xl font-black text-gray-800 mt-0.5">Kelola Kategori</h1>
        </div>
        <a href="{{ route('categories.create') }}"
           class="bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition shadow-sm shadow-teal-100 flex items-center gap-1 active:scale-95">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-[3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah
        </a>
    </div>

    @if(session('status'))
        <div class="bg-emerald-50 text-emerald-700 px-4 py-3 rounded-xl mb-4 border border-emerald-100 text-xs font-semibold flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            {{ session('status') }}
        </div>
    @endif

    <div class="space-y-2.5">
        @forelse($categories as $category)
            <div class="bg-white p-3.5 rounded-2xl border border-gray-100 shadow-sm flex justify-between items-center gap-4 hover:border-gray-200 transition">
                <div class="min-w-0">
                    <p class="font-bold text-gray-700 text-sm truncate leading-snug">{{ $category->name }}</p>
                    
                    <span class="inline-block text-[9px] font-black uppercase tracking-wider px-2 py-0.5 rounded-md mt-1.5 {{ $category->type === 'income' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-rose-50 text-rose-500 border border-rose-100' }}">
                        {{ $category->type === 'income' ? '🟢 Pemasukan' : '🔴 Pengeluaran' }}
                    </span>
                </div>
                
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('categories.edit', $category) }}"
                    class="p-2 bg-gray-50 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition active:scale-95 flex items-center justify-center"
                    title="Ubah Kategori">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </a>
                    
                    <form action="{{ route('categories.destroy', $category) }}" method="POST"
                        onsubmit="return confirm('Menghapus kategori ini dapat memengaruhi relasi data transaksi terkait. Yakin hapus?')"
                        class="flex items-center m-0 p-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="p-2 bg-gray-50 text-gray-400 hover:text-rose-500 hover:bg-rose-50 rounded-xl transition active:scale-95 flex items-center justify-center focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-12 bg-white rounded-2xl border border-gray-100 p-4">
                <p class="text-xs font-semibold text-gray-400">Belum ada kategori yang dibuat.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection