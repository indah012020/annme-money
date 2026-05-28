<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Income;
use App\Models\Expense;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        // 1. Ambil parameter filter
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $keyword = $request->input('keyword');
        $categoryId = $request->input('category_id');

        // 2. Inisialisasi Query Dasar (Gunakan Eager Loading untuk efisiensi)
        $incomeQuery = Income::with('category')->where('user_id', $userId);
        $expenseQuery = Expense::with('category')->where('user_id', $userId);

        // 3. Terapkan Filter secara efisien jika ada parameter masuk
        foreach ([$incomeQuery, $expenseQuery] as $query) {
            if ($fromDate) $query->whereDate('date', '>=', $fromDate);
            if ($toDate) $query->whereDate('date', '<=', $toDate);
            if ($keyword) $query->where('title', 'like', '%' . $keyword . '%');
            if ($categoryId) $query->where('category_id', $categoryId);
        }

        // 4. Hitung Nilai Agregasi Finansial (Lebih cepat dieksekusi langsung di Database)
        $totalIncome = $incomeQuery->sum('amount');
        $totalExpense = $expenseQuery->sum('amount');
        $balance = $totalIncome - $totalExpense;

        // 5. Batasi jumlah pengambilan transaksi terakhir (Terbuka untuk performa skala besar)
        $recentIncome = $incomeQuery->latest('date')->latest('created_at')->take(10)->get()->map(function ($item) {
            $item->type = 'income';
            return $item;
        });

        $recentExpense = $expenseQuery->latest('date')->latest('created_at')->take(10)->get()->map(function ($item) {
            $item->type = 'expense';
            return $item;
        });

        // 6. Gabungkan dan urutkan transaksi terbaru secara kronologis
        $recentTransactions = $recentIncome->concat($recentExpense)
            ->sortByDesc(function ($trx) {
                return $trx->date . ' ' . $trx->created_at;
            })
            ->take(10); // Pastikan hasil akhir dashboard maksimal tetap 10 item teratas

        // 7. Ambil semua opsi kategori untuk dropdown penapisan filter
        $categories = Category::orderBy('name', 'asc')->get();

        return view('dashboard', compact(
            'balance',
            'totalIncome',
            'totalExpense',
            'recentTransactions',
            'categories'
        ));
    } 
}