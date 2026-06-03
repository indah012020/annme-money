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
            <span class="p-2 bg-green-100 text-green-600 rounded-xl flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
            </span>
            Tambah Pemasukan
        </h1>
    </div>

    <form id="incomeForm" action="{{ route('income.store') }}" method="POST" class="space-y-4">
        @csrf
        
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm space-y-4">
            
            <div>
                <label for="title" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Judul Pemasukan</label>
                <input type="text" name="title" id="title" placeholder="Contoh: Gaji Bulanan"
                       class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-green-500 focus:bg-white transition duration-150" required>
            </div>
        
            <div>
                <label for="amount" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Jumlah Uang (Rp)</label>
                <input type="text" name="amount" id="amount" placeholder="Rp 0"
                       class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl font-bold text-green-600 focus:outline-none focus:border-green-500 focus:bg-white transition duration-150" required>
            </div>
        
            <div>
                <label for="date" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Tanggal Diterima</label>
                <input type="date" name="date" id="date"
                       class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-green-500 focus:bg-white transition duration-150 cursor-pointer text-gray-700"
                       onclick="this.showPicker()" required>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="category_id" class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Kategori</label>
                    <a onclick="saveToLocal()" href="{{ route('categories.create', ['type' => 'income', 'redirect_to' => url()->current()]) }}" class="text-[11px] font-bold text-red-500 hover:text-red-700 flex items-center gap-0.5 transition active:scale-95">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Buat Baru
                    </a>
                </div>
                
                <div class="relative">
                    <select name="category_id" id="category_id" required
                            class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-red-500 focus:bg-white transition duration-150 appearance-none text-gray-700 cursor-pointer">
                        <option value="" class="text-gray-400">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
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
                    Simpan Transaksi
                </button>
            </div>

        </div>    
    </form>
</div>

@endsection

@section('scripts')
<script>
    const amountInput = document.getElementById('amount');
    const incomeForm = document.getElementById('incomeForm');

    // Mengubah angka biasa menjadi format Rupiah otomatis saat mengetik
    function formatRupiah(angka, prefix = 'Rp ') {
        let number_string = angka.replace(/[^,\d]/g, '').toString();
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

    if (amountInput.value) {
        let existedValue = amountInput.value;
        
        // Jika ada titik desimal dari database (ex: 123123.00), ambil angka depannya saja
        if (existedValue.includes('.')) {
            existedValue = existedValue.split('.')[0];
        }
        
        // Format nilai bersih tersebut ke Rupiah
        amountInput.value = formatRupiah(existedValue);
    }

    // Bersihkan string "Rp" dan titik sebelum form dikirim ke controller Laravel
    incomeForm.addEventListener('submit', function() {
        let rawValue = amountInput.value.replace(/[^0-8\d]/g, ''); // Hanya ambil angka murni
        amountInput.value = rawValue;
    });

    // Fungsi menyimpan inputan sementara sebelum pindah halaman
    function saveToLocal() {
        localStorage.setItem('casaku_income_title', document.getElementById('title').value);
        localStorage.setItem('casaku_income_amount', document.getElementById('amount').value);
        localStorage.setItem('casaku_income_date', document.getElementById('date').value);
    }

    // Fungsi memulihkan kembali data dari LocalStorage saat halaman dimuat ulang
    document.addEventListener("DOMContentLoaded", function() {
        if(localStorage.getItem('casaku_income_title')) {
            document.getElementById('title').value = localStorage.getItem('casaku_income_title');
        }
        if(localStorage.getItem('casaku_income_amount')) {
            const amountInput = document.getElementById('amount');
            amountInput.value = localStorage.getItem('casaku_income_amount');
            // Triger fungsi format rupiah bawaan Anda jika ada isinya
            if (typeof formatRupiah === "function" && amountInput.value) {
                amountInput.value = formatRupiah(amountInput.value);
            }
        }
        if(localStorage.getItem('casaku_income_date')) {
            document.getElementById('date').value = localStorage.getItem('casaku_income_date');
        }
    });

    // Bersihkan memori local storage saat form utama benar-benar disubmit sukses
    incomeForm.addEventListener('submit', function() {
        let rawValue = amountInput.value.replace(/\D/g, ''); 
        amountInput.value = rawValue;
        
        // Hapus penyimpanan lokal karena transaksi sudah final disimpan ke DB
        localStorage.removeItem('casaku_income_title');
        localStorage.removeItem('casaku_income_amount');
        localStorage.removeItem('casaku_income_date');
    });
</script>
@endsection