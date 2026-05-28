@extends('layouts.app')
@include('components.bottom-nav')

@section('content')
<div class="max-w-md mx-auto px-4 pt-6 pb-28 bg-gray-50 min-h-screen font-sans antialiased relative">
    
    <div class="flex items-center justify-between gap-4 mb-6">
        <div class="min-w-0">
            <h1 class="text-base font-black text-gray-800 truncate">Halo, {{ Auth::user()->name }} 👋</h1>
            <p class="text-[11px] font-medium text-gray-400 mt-0.5 italic leading-snug" id="quoteText">Loading motivasi...</p>
        </div>
        
        <div class="relative flex-shrink-0">
            <button id="avatarButton" class="relative focus:outline-none block active:scale-95 transition">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=ccfbf1&color=0f766e&bold=true" 
                     alt="Avatar" class="w-10 h-10 rounded-xl shadow-sm border-2 border-white object-cover">
            </button>
            <div id="avatarMenu" class="hidden absolute right-0 mt-2 w-44 bg-white rounded-xl shadow-xl border border-gray-100 py-1.5 z-50 transform origin-top-right transition duration-150">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-3 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 hover:text-teal-600">
                    Profile Saya
                </a>
                <a href="{{ route('categories.index') }}" class="flex items-center gap-2 px-3 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 hover:text-teal-600 {{ request()->routeIs('categories.*') ? 'bg-teal-50 text-teal-600' : '' }}">
                    Kelola Kategori
                </a>
                <div class="border-t border-gray-50 my-1"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 text-xs font-bold text-red-500 hover:bg-red-50">
                        Keluar Aplikasi
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-teal-600 to-cyan-700 text-white p-5 rounded-2xl shadow-md shadow-teal-100 mb-4 relative overflow-hidden"
         id="balanceCard"
         data-balance="Rp {{ number_format($balance, 0, ',', '.') }}"
         data-income="Rp {{ number_format($totalIncome, 0, ',', '.') }}"
         data-expense="Rp {{ number_format($totalExpense, 0, ',', '.') }}">
        
        <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white opacity-10 rounded-full blur-xl"></div>
        <div class="absolute -left-4 -top-4 w-16 h-16 bg-cyan-400 opacity-20 rounded-full blur-lg"></div>

        <div class="flex justify-between items-center relative z-10">
            <p class="text-[10px] font-bold uppercase tracking-widest text-teal-100 opacity-90">Total Saldo Kas</p>
            <button id="eyeButton" onclick="toggleBalanceVisibility()" class="text-teal-100 hover:text-white p-1 rounded-lg transition active:scale-90 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.478 0-8.268-2.943-9.542-7z"/>
                </svg>
            </button>
        </div>
        <p id="balanceAmount" class="text-2xl font-black mt-1.5 tracking-wide relative z-10">••••••••</p>
    </div>

    <div class="grid grid-cols-2 gap-3 mb-5">
        <a href="{{ route('income.index') }}" class="bg-white p-3 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-3 hover:border-gray-200 transition active:scale-95">
            <div class="p-2 bg-emerald-50 text-emerald-600 rounded-xl shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-[3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Total Masuk</p>
                <p class="text-xs font-black text-emerald-600 mt-0.5 truncate" id="incomeAmount">••••••••</p>
            </div>
        </a>
      
        <a href="{{ route('expense.index') }}" class="bg-white p-3 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-3 hover:border-gray-200 transition active:scale-95">
            <div class="p-2 bg-rose-50 text-rose-500 rounded-xl shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-[3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Total Keluar</p>
                <p class="text-xs font-black text-rose-500 mt-0.5 truncate" id="expenseAmount">••••••••</p>
            </div>
        </a>
    </div>
    
    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm mb-6">
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 text-center">Komposisi Penggunaan Dana</p>
        <div class="relative w-full h-28 flex items-center justify-center">
            <canvas id="summaryChart"></canvas>
        </div>
    </div>

    <div class="flex items-center justify-between mb-3 px-1">
        <h4 class="text-xs font-bold text-gray-800 uppercase tracking-wider flex items-center gap-1.5">
            <span class="w-1.5 h-3 bg-teal-500 rounded-full"></span>
            Transaksi Terakhir
        </h4>
        @if(request()->has('from_date') || request()->has('keyword') || request()->has('category_id'))
            <a href="{{ route('dashboard') }}" class="text-[10px] font-bold text-rose-500 hover:underline">Hapus Filter</a>
        @endif
    </div>

    <div class="space-y-2.5">
        @forelse ($recentTransactions as $trx)
            <div class="bg-white p-3 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center gap-3 hover:border-gray-200 transition">
                <div class="flex items-center gap-2.5 min-w-0 flex-1">
                    <div class="p-2 rounded-xl shrink-0 {{ $trx->type === 'income' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-500' }}">
                        @if($trx->type === 'income')
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 13l-7 7m0 0l-7-7m7 7V6" />
                            </svg>
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 11l7-7m0 0l7 7m-7-7v14" />
                            </svg>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-gray-700 text-xs truncate leading-snug">{{ $trx->title }}</p>
                        <div class="flex items-center gap-1.5 mt-0.5">
                            <span class="text-[9px] font-black uppercase px-1.5 py-0.5 bg-gray-50 text-gray-400 border border-gray-100 rounded-md">
                                {{ $trx->category->name ?? 'Umum' }}
                            </span>
                            <span class="text-[9px] text-gray-400 font-medium">
                                {{ \Carbon\Carbon::parse($trx->date)->translatedFormat('d M Y') }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="text-right shrink-0">
                    <p class="{{ $trx->type === 'income' ? 'text-emerald-600' : 'text-rose-500' }} font-black text-xs">
                        {{ $trx->type === 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                    </p>
                    @if($trx->description)
                        <p class="text-[9px] text-gray-400 max-w-[120px] truncate mt-0.5" title="{{ $trx->description }}">{{ $trx->description }}</p>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-10 bg-white rounded-2xl border border-gray-100 p-4">
                <p class="text-xs font-semibold text-gray-400">Belum ada transaksi terekam. 😅</p>
            </div>
        @endforelse
    </div>

    <div id="filterDrawer" class="fixed inset-0 z-50 pointer-events-none hidden" role="dialog" aria-modal="true">
        <div id="drawerBackdrop" class="absolute inset-0 bg-black/40 opacity-0 transition-opacity duration-300 pointer-events-auto"></div>
        
        <div class="absolute bottom-0 inset-x-0 max-w-md mx-auto bg-white rounded-t-3xl shadow-2xl p-5 transform translate-y-full transition-transform duration-300 pointer-events-auto max-h-[85vh] overflow-y-auto">
            <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-4"></div>
            
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-sm font-black text-gray-800 uppercase tracking-wider">Filter Analisis Data</h3>
                <button type="button" id="closeFilter" class="text-gray-400 hover:text-gray-600 p-1 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="GET" action="{{ route('dashboard') }}" class="space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Mulai Dari</label>
                        <input type="date" name="from_date" value="{{ request('from_date') }}" class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-teal-500 focus:bg-white transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Sampai Dengan</label>
                        <input type="date" name="to_date" value="{{ request('to_date') }}" class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-teal-500 focus:bg-white transition">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Kata Kunci</label>
                    <input type="text" name="keyword" value="{{ request('keyword') }}" class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-teal-500 focus:bg-white transition" placeholder="Contoh: Gaji, Internet, Kopi...">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Kategori Alokasi</label>
                    <select name="category_id" class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-teal-500 focus:bg-white transition">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2">
                    <button type="button" onclick="window.location.href='{{ route('dashboard') }}';" class="w-full bg-gray-100 text-gray-600 py-2.5 rounded-xl text-xs font-bold hover:bg-gray-200 transition">
                        Reset
                    </button>
                    <button type="submit" class="w-full bg-teal-600 text-white py-2.5 rounded-xl text-xs font-bold hover:bg-teal-700 transition shadow-sm shadow-teal-100">
                        Terapkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <button id="toggleFilter" class="fixed bottom-20 right-6 bg-teal-600 text-white p-3.5 rounded-full shadow-lg hover:bg-teal-700 active:scale-90 transition z-40 flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
        </svg>
    </button>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // 1. Manajer Drawer Filter (Slide Up & Down Efek Seluler)
    const toggleFilterBtn = document.getElementById('toggleFilter');
    const filterDrawer = document.getElementById('filterDrawer');
    const drawerBackdrop = document.getElementById('drawerBackdrop');
    const drawerContent = filterDrawer.querySelector('.absolute.bottom-0');
    const closeFilterBtn = document.getElementById('closeFilter');

    function openDrawer() {
        filterDrawer.classList.remove('hidden');
        setTimeout(() => {
            drawerBackdrop.classList.remove('opacity-0');
            drawerBackdrop.classList.add('opacity-100');
            drawerContent.classList.remove('translate-y-full');
            drawerContent.classList.add('translate-y-0');
        }, 10);
    }

    function closeDrawer() {
        drawerBackdrop.classList.remove('opacity-100');
        drawerBackdrop.classList.add('opacity-0');
        drawerContent.classList.remove('translate-y-0');
        drawerContent.classList.add('translate-y-full');
        setTimeout(() => {
            filterDrawer.classList.add('hidden');
        }, 300);
    }

    toggleFilterBtn.addEventListener('click', openDrawer);
    closeFilterBtn.addEventListener('click', closeDrawer);
    drawerBackdrop.addEventListener('click', closeDrawer);

    // 2. Avatar Dropdown Menu Handler
    const avatarButton = document.getElementById('avatarButton');
    const avatarMenu = document.getElementById('avatarMenu');
    avatarButton.addEventListener('click', function(e) {
        e.stopPropagation();
        avatarMenu.classList.toggle('hidden');
    });
    document.addEventListener('click', function(e) {
        if (!avatarMenu.contains(e.target) && !avatarButton.contains(e.target)) {
            avatarMenu.classList.add('hidden');
        }
    });

    // 3. Sistem Pengingat & Kutipan Finansial Acak Pintar
    const quotes = [
        "Ayo catat transaksi hari ini agar keuanganmu selalu terkontrol rapi!",
        "Disiplin menabung hari ini, panen kenyamanan finansial di masa depan.",
        "Sudah cek pembukuan tokomu hari ini? Yuk, hindari bon bocor!",
        "Setiap pengeluaran kecil berharga. Kendalikan pos belanjamu."
    ];
    document.getElementById("quoteText").innerText = `"${quotes[Math.floor(Math.random() * quotes.length)]}"`;

    // 4. Implementasi Masking Finansial (Toggle Eye) Aman dari Inspeksi DOM
    let isBalanceMasked = localStorage.getItem('isBalanceMasked') !== 'false';
    const balanceCard = document.getElementById('balanceCard');
    
    const elementsToMask = {
        balance: { el: document.getElementById('balanceAmount'), data: balanceCard.getAttribute('data-balance') },
        income: { el: document.getElementById('incomeAmount'), data: balanceCard.getAttribute('data-income') },
        expense: { el: document.getElementById('expenseAmount'), data: balanceCard.getAttribute('data-expense') }
    };

    // Fungsi untuk memperbarui UI berdasarkan status visibilitas
    function updateBalanceUI() {
        for (const key in elementsToMask) {
            elementsToMask[key].el.innerText = isBalanceMasked ? '••••••••' : elementsToMask[key].data;
        }

        const eyeButtonEl = document.getElementById('eyeButton');
        if (eyeButtonEl) {
            eyeButtonEl.innerHTML = isBalanceMasked ? ` 
                <svg xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.478 0-8.268-2.943-9.542-7z"/>
                </svg>` : `
                <svg xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.978 9.978 0 012.284-3.668M9.88 9.88a3 3 0 104.24 4.24M15 12a3 3 0 00-3-3M3 3l18 18"/>
                </svg>`;
        }
    }

    function toggleBalanceVisibility() {
        isBalanceMasked = !isBalanceMasked;
        localStorage.setItem('isBalanceMasked', isBalanceMasked);
        updateBalanceUI()
    }

    // Initialize initial view state
    updateBalanceUI();

    // 5. Chart.js Engine Render (Doughnut Setup)
    const ctx = document.getElementById('summaryChart').getContext('2d');
    const incomeValue = parseFloat("{{ $totalIncome }}") || 0;
    const expenseValue = parseFloat("{{ $totalExpense }}") || 0;

    // Jika belum ada data sama sekali, tampilkan chart dummy berwarna abu-abu agar tidak error/kosong melongpong
    const isDataEmpty = incomeValue === 0 && expenseValue === 0;

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: isDataEmpty ? ['Belum Ada Data'] : ['Masuk', 'Keluar'],
            datasets: [{
                data: isDataEmpty ? [100] : [incomeValue, expenseValue],
                backgroundColor: isDataEmpty ? ['#f3f4f6'] : ['#10b981', '#f43f5e'],
                hoverBackgroundColor: isDataEmpty ? ['#e5e7eb'] : ['#059669', '#e11d48'],
                borderWidth: 0,
                weight: 0.5
            }]
        },
        options: {
            cutout: '78%',
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 10,
                        font: { size: 10, weight: 'bold' },
                        padding: 12
                    }
                }
            }
        }
    });
</script>
@endsection