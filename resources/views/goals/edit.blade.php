@extends('layouts.app')
@include('components.bottom-nav')

@section('content')
<div class="max-w-md mx-auto px-4 pt-6 pb-28 bg-gray-50 min-h-screen font-sans antialiased">
    
    <div class="mb-4">
        <a href="{{ route('goals.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-gray-500 hover:text-teal-600 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Daftar
        </a>
    </div>

    <div class="mb-6">
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Formulir Impian</p>
        <h1 class="text-xl font-black text-gray-800 flex items-center gap-2 mt-0.5">
            <span class="p-2 bg-teal-100 text-teal-600 rounded-xl flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </span>
            Edit Goal
        </h1>
    </div>

    <form id="goalForm" action="{{ route('goals.update', $goal->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm space-y-4">
            
            <div>
                <label for="title" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Judul Goal / Impian</label>
                <input type="text" name="title" id="title" value="{{ old('title', $goal->title) }}" placeholder="Contoh: Beli Laptop Baru"
                       class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-teal-500 focus:bg-white transition duration-150" required>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Deskripsi Singkat</label>
                <textarea name="description" id="description" rows="3" placeholder="Tulis catatan atau detail impianmu di sini..."
                          class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-teal-500 focus:bg-white transition duration-150 resize-none">{{ old('description', $goal->description) }}</textarea>
            </div>

            <div>
                <label for="target" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Target Nominal (Rp)</label>
                <input type="text" name="target" id="target" value="{{ old('target', $goal->target) }}" placeholder="Rp 0"
                       class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl font-bold text-teal-600 focus:outline-none focus:border-teal-500 focus:bg-white transition duration-150" required>
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="w-full bg-teal-600 text-white py-3 rounded-xl font-bold text-sm hover:bg-teal-700 active:scale-95 transition duration-200 shadow-sm shadow-teal-100 flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Perubahan
                </button>
            </div>

        </div>
    </form>
</div>

<script>
    const targetInput = document.getElementById('target');
    const goalForm = document.getElementById('goalForm');

    // Fungsi Format Rupiah Universal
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

    // Event saat user mengetik nominal baru
    targetInput.addEventListener('keyup', function(e) {
        e.target.value = formatRupiah(this.value);
    });

    // Eksekusi pertama kali (Khusus memotong .00 desimal dari Database)
    if (targetInput.value) {
        let existedValue = targetInput.value;
        if (existedValue.includes('.')) {
            existedValue = existedValue.split('.')[0];
        }
        targetInput.value = formatRupiah(existedValue);
    }

    // Bersihkan format masker Rupiah sebelum dikirim ke backend Laravel
    goalForm.addEventListener('submit', function(e) {
        let rawValue = targetInput.value.replace(/\D/g, '');
        targetInput.value = rawValue;
    });
</script>
@endsection