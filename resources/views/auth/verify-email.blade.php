@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto px-4 pt-10 pb-28 bg-gray-50 min-h-screen font-sans antialiased flex flex-col justify-center">
    
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-6">
        
        <div class="text-center">
            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 stroke-[2]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 19v-8.93a2 2 0 01.89-1.664l8-5.333a2 2 0 012.22 0l8 5.333A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-2.25-1.5a2 2 0 00-2.22 0l-2.25 1.5" />
                </svg>
            </div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Validasi Registrasi</p>
            <h2 class="text-xl font-black text-gray-800 mt-0.5">Verifikasi Email</h2>
            <p class="text-xs text-gray-400 mt-2 px-1 leading-relaxed">
                Terima kasih sudah mendaftar! Sebelum memulai, silakan klik tautan verifikasi yang baru saja kami kirimkan ke alamat emailmu. Jika tidak menerima email, kami bisa mengirimkan ulang.
            </p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="bg-emerald-50 text-emerald-700 px-4 py-3 rounded-xl border border-emerald-100 text-xs font-semibold flex items-center gap-2 leading-relaxed">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Tautan verifikasi baru telah dikirim ke alamat email yang kamu daftarkan.
            </div>
        @endif

        <div class="space-y-3 pt-2">
            <form method="POST" action="{{ route('verification.send') }}" class="m-0 p-0">
                @csrf
                <button type="submit"
                        class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold text-sm hover:bg-indigo-700 active:scale-95 transition duration-200 shadow-sm shadow-indigo-100">
                    Kirim Ulang Email Verifikasi
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="m-0 p-0 flex justify-center">
                @csrf
                <button type="submit" class="text-xs font-bold text-gray-400 hover:text-rose-500 transition underline tracking-wide py-1">
                    Keluar Sesi Akun
                </button>
            </form>
        </div>
    </div>
</div>
@endsection