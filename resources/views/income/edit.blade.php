@extends('layouts.app')
@include('components.bottom-nav')

@section('content')
<div class="max-w-md mx-auto px-4 pt-6 pb-28 bg-gray-50 min-h-screen font-sans antialiased">
    
    <div class="mb-4">
        <a href="{{ route('income.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-gray-500 hover:text-green-600 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Daftar
        </a>
    </div>

    <div class="mb-6">
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Formulir Keuangan</p>
        <h1 class="text-xl font-black text-gray-800 flex items-center gap-2 mt-0.5">
            <span class="p-2 bg-yellow-100 text-yellow-600 rounded-xl flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </span>
            Edit Pemasukan
        </h1>
    </div>

    <form id="incomeForm" action="{{ route('income.update', $income->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm space-y-4">
            
            <div>
                <label for="title" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Judul Pemasukan</label>
                <input type="text" name="title" id="title" value="{{ old('title', $income->title) }}" placeholder="Contoh: Gaji Bulanan"
                       class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-green-500 focus:bg-white transition duration-150" required>
            </div>
        
            <div>
                <label for="amount" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Jumlah Uang (Rp)</label>
                <input type="text" name="amount" id="amount" value="{{ old('amount', $income->amount) }}" placeholder="Rp 0"
                       class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl font-bold text-green-600 focus:outline-none focus:border-green-500 focus:bg-white transition duration-150" required>
            </div>
        
            <div>
                <label for="date" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Tanggal Diterima</label>
                <input type="date" name="date" id="date" 
                       value="{{ old('date', is_string($income->date) ? \Carbon\Carbon::parse($income->date)->toDateString() : $income->date->toDateString()) }}"
                       class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-green-500 focus:bg-white transition duration-150 cursor-pointer text-gray-700"
                       onclick="this.showPicker()" required>
            </div>

            <div>
                <label for="category_id" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Kategori</label>
                <div class="relative">
                    <select name="category_id" id="category_id"
                            class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-green-500 focus:bg-white transition duration-150 appearance-none text-gray-700 cursor-pointer">
                        <option value="" class="text-gray-400">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $income->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="w-full bg-green-600 text-white py-3 rounded-xl font-bold text-sm hover:bg-green-700 active:scale-95 transition duration-200 shadow-sm shadow-green-100 flex items-center justify-center gap-2">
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
    const amountInput = document.getElementById('amount');
    const incomeForm = document.getElementById('incomeForm');

    // Format input menjadi Rupiah otomatis saat mengetik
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

    amountInput.addEventListener('keyup', function(e) {
        e.target.value = formatRupiah(this.value);
    });

    // Otomatis jalankan format pada value pertama yang diambil dari database saat halaman selesai dimuat
    if (amountInput.value) {
        let existedValue = amountInput.value;
        
        // Jika ada titik desimal dari database (ex: 123123.00), ambil angka depannya saja
        if (existedValue.includes('.')) {
            existedValue = existedValue.split('.')[0];
        }
        
        // Format nilai bersih tersebut ke Rupiah
        amountInput.value = formatRupiah(existedValue);
    }

    // Bersihkan format "Rp" dan titik ribuan sesaat sebelum dikirim ke backend Laravel
    incomeForm.addEventListener('submit', function() {
        let rawValue = amountInput.value.replace(/[^0-9\d]/g, '');
        amountInput.value = rawValue;
    });
</script>
@endsection