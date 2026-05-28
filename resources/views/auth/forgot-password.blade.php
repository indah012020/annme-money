@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto px-4 pt-10 pb-28 bg-gray-50 min-h-screen font-sans antialiased flex flex-col justify-center">
    
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-6">
        
        <div class="text-center">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Pemulihan Akun</p>
            <h2 class="text-xl font-black text-gray-800 mt-0.5">Lupa Kata Sandi?</h2>
            <p class="text-xs text-gray-400 mt-1.5 px-2 leading-relaxed">
                Tidak masalah. Masukkan alamat emailmu di bawah ini dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi baru.
            </p>
        </div>

        @if (session('status'))
            <div class="bg-emerald-50 text-emerald-700 px-4 py-3 rounded-xl border border-emerald-100 text-xs font-semibold flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" style="width: 16px; height: 16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border @error('email') border-red-400 focus:border-red-500 @else border-gray-200 focus:border-indigo-500 @enderror rounded-xl focus:outline-none focus:bg-white transition duration-150 placeholder:text-gray-300"
                       placeholder="nama@email.com">
                @error('email')
                    <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold text-sm hover:bg-indigo-700 active:scale-95 transition duration-200 shadow-sm shadow-indigo-100">
                    Kirim Tautan Atur Ulang
                </button>
            </div>
        </form>

        <p class="text-center text-xs text-gray-500 font-medium">
            <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline inline-flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke halaman login
            </a>
        </p>
    </div>
</div>
@endsection