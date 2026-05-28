@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto px-4 pt-10 pb-28 bg-gray-50 min-h-screen font-sans antialiased flex flex-col justify-center">
    
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-6">
        
        <div class="text-center">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Pendaftaran Akun</p>
            <h2 class="text-xl font-black text-gray-800 mt-0.5">Buat Akun Baru</h2>
            <p class="text-xs text-gray-400 mt-1">Mulai kelola dan catat keuanganmu dengan rapi</p>
        </div>

        @if(session('status'))
            <div class="bg-emerald-50 text-emerald-700 px-4 py-3 rounded-xl border border-emerald-100 text-xs font-semibold flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('status') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="bg-rose-50 text-rose-600 px-4 py-3 rounded-xl border border-rose-100 text-xs font-semibold flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                       class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border @error('name') border-red-400 focus:border-red-500 @else border-gray-200 focus:border-indigo-500 @enderror rounded-xl focus:outline-none focus:bg-white transition duration-150 placeholder:text-gray-300"
                       placeholder="Nama lengkap Anda">
                @error('name')
                    <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                       class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border @error('email') border-red-400 focus:border-red-500 @else border-gray-200 focus:border-indigo-500 @enderror rounded-xl focus:outline-none focus:bg-white transition duration-150 placeholder:text-gray-300"
                       placeholder="nama@email.com">
                @error('email')
                    <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Kata Sandi</label>
                <div class="relative w-full flex items-center">
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                           class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border @error('password') border-red-400 focus:border-red-500 @else border-gray-200 focus:border-indigo-500 @enderror rounded-xl focus:outline-none focus:bg-white transition duration-150 placeholder:text-gray-300 pr-10"
                           placeholder="Minimal 8 karakter">
                    
                    <button type="button" class="absolute right-3 text-gray-400 hover:text-gray-600 p-1 rounded-lg transition focus:outline-none"
                            onclick="togglePasswordVisibility('password', 'eyeIcon')">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" style="width: 18px; height: 18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.478 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Konfirmasi Kata Sandi</label>
                <div class="relative w-full flex items-center">
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                           class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border @error('password_confirmation') border-red-400 focus:border-red-500 @else border-gray-200 focus:border-indigo-500 @enderror rounded-xl focus:outline-none focus:bg-white transition duration-150 placeholder:text-gray-300 pr-10"
                           placeholder="Ulangi kata sandi">
                    
                    <button type="button" class="absolute right-3 text-gray-400 hover:text-gray-600 p-1 rounded-lg transition focus:outline-none"
                            onclick="togglePasswordVisibility('password_confirmation', 'eyeIconConfirm')">
                        <svg id="eyeIconConfirm" xmlns="http://www.w3.org/2000/svg" style="width: 18px; height: 18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.478 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                @error('password_confirmation')
                    <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold text-sm hover:bg-indigo-700 active:scale-95 transition duration-200 shadow-sm shadow-indigo-100 flex items-center justify-center gap-2">
                    Daftar Akun Baru
                </button>
            </div>
        </form>

        <p class="text-center text-xs text-gray-500 font-medium pt-2">
            Sudah memiliki akun? 
            <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline ml-0.5">Masuk di sini</a>
        </p>

    </div>
</div>

<script>
    function togglePasswordVisibility(inputId, iconId) {
        const inputField = document.getElementById(inputId);
        const eyeIconEl = document.getElementById(iconId);
        
        if (!inputField || !eyeIconEl) return;
        
        const isHidden = inputField.type === 'password';
        inputField.type = isHidden ? 'text' : 'password';
        
        if (isHidden) {
            // Mengubah ke bentuk mata dicoret (Teks terlihat)
            eyeIconEl.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.978 9.978 0 012.284-3.668M9.88 9.88a3 3 0 104.24 4.24M15 12a3 3 0 00-3-3M3 3l18 18"/>
            `;
        } else {
            // Mengubah kembali ke bentuk mata terbuka normal (Teks disensor)
            eyeIconEl.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.478 0-8.268-2.943-9.542-7z"/>
            `;
        }
    }
</script>
@endsection