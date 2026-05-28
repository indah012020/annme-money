@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto px-4 pt-10 pb-28 bg-gray-50 min-h-screen font-sans antialiased flex flex-col justify-center">
    
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-6">
        
        <div class="text-center">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Kredensial Baru</p>
            <h2 class="text-xl font-black text-gray-800 mt-0.5">Atur Ulang Sandi</h2>
            <p class="text-xs text-gray-400 mt-1">Silakan masukkan kata sandi barumu di bawah ini</p>
        </div>

        <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
            @csrf
            
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div>
                <label for="email" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autocomplete="email"
                       class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border @error('email') border-red-400 focus:border-red-500 @else border-gray-200 focus:border-indigo-500 @enderror rounded-xl focus:outline-none focus:bg-white transition duration-150">
                @error('email')
                    <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Kata Sandi Baru</label>
                <div class="relative w-full flex items-center">
                    <input id="password" type="password" name="password" required autofocus autocomplete="new-password"
                           class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border @error('password') border-red-400 focus:border-red-500 @else border-gray-200 focus:border-indigo-500 @enderror rounded-xl focus:outline-none focus:bg-white transition duration-150 pr-10"
                           placeholder="Minimal 8 karakter">
                    
                    <button type="button" class="absolute right-3 text-gray-400 hover:text-gray-600 p-1 rounded-lg transition focus:outline-none" 
                            onclick="togglePasswordInput('password', 'eyeIconNew')">
                        <svg id="eyeIconNew" xmlns="http://www.w3.org/2000/svg" style="width: 18px; height: 18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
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
                           class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border @error('password_confirmation') border-red-400 focus:border-red-500 @else border-gray-200 focus:border-indigo-500 @enderror rounded-xl focus:outline-none focus:bg-white transition duration-150 pr-10"
                           placeholder="Ulangi sandi baru">
                    
                    <button type="button" class="absolute right-3 text-gray-400 hover:text-gray-600 p-1 rounded-lg transition focus:outline-none" 
                            onclick="togglePasswordInput('password_confirmation', 'eyeIconConfirm')">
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
                        class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold text-sm hover:bg-indigo-700 active:scale-95 transition duration-200 shadow-sm shadow-indigo-100">
                    Simpan Sandi Baru
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function togglePasswordInput(fieldId, iconId) {
        const input = document.getElementById(fieldId);
        const iconContainer = document.getElementById(iconId);
        if (!input || !iconContainer) return;

        const isTypePassword = input.type === 'password';
        input.type = isTypePassword ? 'text' : 'password';
        
        iconContainer.innerHTML = isTypePassword
            ? `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.978 9.978 0 012.284-3.668M9.88 9.88a3 3 0 104.24 4.24M15 12a3 3 0 00-3-3M3 3l18 18"/>`
            : `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.478 0-8.268-2.943-9.542-7z"/>`;
    }
</script>
@endsection