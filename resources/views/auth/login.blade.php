@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto px-4 pt-10 pb-28 bg-gray-50 min-h-screen font-sans antialiased flex flex-col justify-center">
    
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-6">
        
        <div class="text-center">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Akses Aplikasi</p>
            <h2 class="text-xl font-black text-gray-800 mt-0.5">Selamat Datang Kembali</h2>
            <p class="text-xs text-gray-400 mt-1">Silakan masuk untuk mengelola keuanganmu</p>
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

        <form id="loginForm" method="POST" action="{{ route('login') }}" class="space-y-4">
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

            <div>
                <label for="password" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Kata Sandi</label>
                <div class="relative w-full flex items-center">
                    <input id="password" type="password" name="password" required
                           class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border @error('password') border-red-400 focus:border-red-500 @else border-gray-200 focus:border-indigo-500 @enderror rounded-xl focus:outline-none focus:bg-white transition duration-150 placeholder:text-gray-300 pr-10"
                           placeholder="••••••••">
                    
                    <button type="button" id="eyeButton" onclick="togglePasswordVisibility()" class="absolute right-3 text-gray-400 hover:text-gray-600 p-1 rounded-lg transition focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width: 18px; height: 18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.478 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="inline-flex items-center text-gray-500 cursor-pointer select-none">
                    <input type="checkbox" name="remember"
                           class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 focus:ring-offset-0 cursor-pointer">
                    <span class="ml-2 font-medium">Ingat saya</span>
                </label>
                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-indigo-600 font-bold hover:underline">
                        Lupa password?
                    </a>
                @endif
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold text-sm hover:bg-indigo-700 active:scale-95 transition duration-200 shadow-sm shadow-indigo-100 flex items-center justify-center gap-2">
                    Masuk ke Akun
                </button>
            </div>
        </form>

        <div class="flex items-center my-4">
            <hr class="flex-grow border-t border-gray-100">
            <span class="mx-3 text-gray-400 font-bold text-[10px] uppercase tracking-wider">Atau masuk dengan</span>
            <hr class="flex-grow border-t border-gray-100">
        </div>

        <a href="{{ route('auth.google') }}"
           class="flex items-center justify-center gap-2.5 bg-white text-gray-700 font-bold text-xs border border-gray-200 rounded-xl px-4 py-3 shadow-none hover:bg-gray-50 active:scale-95 transition w-full"> 
            <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google" class="h-4 w-4" width="16" height="16" style="width: 16px; height: 16px;">
            Masuk dengan Google
        </a>

        <p class="text-center text-xs text-gray-500 font-medium">
            Belum punya akun? 
            <a href="{{ route('register') }}" class="text-indigo-600 font-bold hover:underline ml-0.5">Daftar sekarang</a>
        </p>

    </div>
</div>

<script>
    // Manajer Pengalih Enkripsi Sensor Sandi Mata (Menggunakan Taktik InnerHTML Container Button Aman)
    let isPasswordHidden = true;
    
    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('password');
        const eyeButtonEl = document.getElementById('eyeButton');
        
        isPasswordHidden = !isPasswordHidden;
        passwordInput.type = isPasswordHidden ? 'password' : 'text';
        
        if (eyeButtonEl) {
            if (isPasswordHidden) {
                eyeButtonEl.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" style="width: 18px; height: 18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.478 0-8.268-2.943-9.542-7z"/>
                    </svg>
                `;
            } else {
                eyeButtonEl.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" style="width: 18px; height: 18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.978 9.978 0 012.284-3.668M9.88 9.88a3 3 0 104.24 4.24M15 12a3 3 0 00-3-3M3 3l18 18"/>
                    </svg>
                `;
            }
        }
    }

    // Deteksi Proteksi WebView Aplikasi Seluler Internal
    function isWebView() {
        const ua = navigator.userAgent || navigator.vendor || window.opera;
        return /(FBAN|FBAV|Instagram|Line|Twitter|WebView|iPhone.*Safari\/(?!.*Chrome)|Android.*(wv))/.test(ua);
    }

    document.addEventListener("DOMContentLoaded", function () {
        const googleBtn = document.querySelector('a[href*="auth/google"]');
        if (isWebView() && googleBtn) {
            googleBtn.addEventListener('click', function (e) {
                e.preventDefault();
                alert("Login Google tidak dapat dibuka di dalam aplikasi in-app browser. Silakan buka halaman ini menggunakan browser bawaan seperti Safari atau Google Chrome.");
            });
        }
    });
</script>
@endsection