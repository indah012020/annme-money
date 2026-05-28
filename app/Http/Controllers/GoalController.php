<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GoalController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // 1. Ambil data goals dengan pagination (Query 1)
        $goals = Goal::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // 2. Ambil semua statistik dalam SATU query tunggal (Query 2)
        // Menggunakan CASE WHEN untuk menghitung jumlah goal yang achieved dengan aman
        $stats = Goal::where('user_id', $userId)
            ->selectRaw("
                SUM(progress) as total_progress,
                SUM(target) as total_target,
                COUNT(*) as total_count,
                SUM(CASE WHEN progress >= target THEN 1 ELSE 0 END) as achieved_count
            ")
            ->first();

        // 3. Ekstrak data dari hasil query agregat
        $totalProgress = $stats->total_progress ?? 0;
        $totalTarget = $stats->total_target ?? 0;
        $totalGoalsCount = $stats->total_count ?? 0;
        $achievedGoalsCount = (int) ($stats->achieved_count ?? 0);

        // 4. Hitung data kalkulatif tambahan di level PHP
        $leftToSave = max(0, $totalTarget - $totalProgress);
        $successRate = $totalGoalsCount > 0 ? ($achievedGoalsCount / $totalGoalsCount) * 100 : 0;

        return view('goals.index', compact(
            'goals', 
            'totalProgress', 
            'leftToSave', 
            'successRate',
            'achievedGoalsCount',
            'totalGoalsCount'
        ));
    }

    public function create()
    {
        return view('goals.create');
    }

    public function store(Request $request)
    {
        // Validasi data yang dimasukkan oleh user
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'target' => 'required|integer|min:1',
        ]);

        // Membuat goal baru
        Goal::create([
            'title' => $request->title,
            'description' => $request->description,
            'target' => $request->target,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('goals.index')->with('success', 'Goal berhasil dibuat!');
    }

    public function edit(Goal $goal)
    {
        // Pastikan hanya user yang memiliki goal yang bisa mengeditnya
        if ($goal->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        return view('goals.edit', compact('goal'));
    }

    public function update(Request $request, Goal $goal)
    {
        // Pastikan hanya goal milik user yang bisa diupdate
        if ($goal->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        // Validasi inputan
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'target' => 'required|integer|min:1',
        ]);

        // Update data goal
        $goal->update($request->only('title', 'description', 'target'));

        return redirect()->route('goals.index')->with('success', 'Goal berhasil diperbarui!');
    }

    public function destroy(Goal $goal)
    {
        // Pastikan hanya goal milik user yang bisa dihapus
        if ($goal->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $goal->delete();

        return redirect()->route('goals.index')->with('success', 'Goal berhasil dihapus!');
    }

    public function updateProgress(Request $request, $goalId)
    {
        $goal = Goal::findOrFail($goalId);

        $cleanAmount = preg_replace('/[^\d]/', '', $request->progress_update);
        $progressToAdd = (int) $cleanAmount;

        $request->merge([
            'progress_update' => $progressToAdd
        ]);

        $request->validate([
            'progress_update' => 'required|numeric|min:0',
        ]);

        $newProgress = $goal->progress + $progressToAdd;

        if ($newProgress > $goal->target) {
            return redirect()->back()->with('error', 'Progress tidak boleh melebihi target.');
        }

        $goal->update([
            'progress' => $newProgress,
        ]);

        \App\Models\Transaction::create([
            'goal_id' => $goal->id,
            'title' => 'Update Progress',
            'amount' => $progressToAdd,
            'date' => now(),
        ]);

        return redirect()->route('goals.show', $goal->id)->with('success', 'Progress berhasil diperbarui dan transaksi disimpan!');
    }    

    public function show($id)
    {
        $goal = Goal::findOrFail($id);

        $transactions = $goal->transactions()
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();;

        return view('goals.show', compact('goal', 'transactions'));
    }

    public function storeTransaction(Request $request, $goalId)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'date' => 'required|date',
        ]);

        $goal = Goal::findOrFail($goalId);

        $goal->transactions()->create([
            'title' => $request->title,
            'amount' => $request->amount,
            'date' => $request->date,
        ]);

        return redirect()->route('goals.show', $goal->id)->with('success', 'Transaksi berhasil ditambahkan!');
    }
}
