@csrf
<div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm space-y-4">
    
    <input type="hidden" name="redirect_to" value="{{ request('redirect_to') }}">

    <div>
        <label for="name" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Nama Kategori</label>
        <input type="text" name="name" id="name" value="{{ old('name', $category->name ?? '') }}" required autocomplete="off"
               placeholder="Contoh: Belanja Bulanan, Investasi..."
               class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border @error('name') border-red-400 focus:border-red-500 @else border-gray-200 focus:border-teal-500 @enderror rounded-xl focus:outline-none focus:bg-white transition duration-150">
        @error('name')
            <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="type" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Tipe Arus Kas</label>
        <select name="type" id="type" required
                class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border @error('type') border-red-400 focus:border-red-500 @else border-gray-200 focus:border-teal-500 @enderror rounded-xl focus:outline-none focus:bg-white transition duration-150">
            <option value="income" {{ old('type', request('type') ?? $category->type ?? '') == 'income' ? 'selected' : '' }}>🟢 Pemasukan (Income)</option>
            <option value="expense" {{ old('type', request('type') ?? $category->type ?? '') == 'expense' ? 'selected' : '' }}>🔴 Pengeluaran (Expense)</option>
        </select>
        @error('type')
            <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="pt-2">
        <button type="submit"
                class="w-full bg-teal-600 text-white py-3 rounded-xl font-bold text-sm hover:bg-teal-700 active:scale-95 transition duration-200 shadow-sm shadow-teal-100 flex items-center justify-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            {{ $submit ?? 'Simpan Kategori' }}
        </button>
    </div>
</div>