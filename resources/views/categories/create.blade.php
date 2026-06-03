@extends('layouts.app')
@include('components.bottom-nav')

@section('content')
<div class="max-w-md mx-auto px-4 pt-6 pb-28 bg-gray-50 min-h-screen font-sans antialiased">
    
    <div class="mb-4">
        <a href="{{ request('redirect_to') ?? route('categories.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-gray-500 hover:text-teal-600 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            @if(request('redirect_to'))
                Kembali
            @else
                Kembali ke Daftar
            @endif
        </a>
    </div>

    <div class="mb-6">
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Manajemen Kategori</p>
        <h1 class="text-xl font-black text-gray-800 mt-0.5">Tambah Kategori</h1>
    </div>

    <form action="{{ route('categories.store') }}" method="POST">
        @include('categories.form', ['submit' => 'Buat Kategori Baru'])
    </form>
</div>
@endsection