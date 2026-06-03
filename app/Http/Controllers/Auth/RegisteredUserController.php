<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $defaultCategories = [
            // Kategori Pengeluaran (expense)
            ['user_id' => $user->id, 'name' => '🏠 Kebutuhan Rumah', 'type' => 'expense', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $user->id, 'name' => '🍔 Makanan & Minuman', 'type' => 'expense', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $user->id, 'name' => '⚡ Internet & Pulsa', 'type' => 'expense', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $user->id, 'name' => '🛵 Transportasi', 'type' => 'expense', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $user->id, 'name' => '🧺 Lain-lain', 'type' => 'expense', 'created_at' => now(), 'updated_at' => now()],

            // Kategori Pemasukan (income)
            ['user_id' => $user->id, 'name' => '💼 Gaji / Bulanan', 'type' => 'income', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $user->id, 'name' => '🏪 Usaha / Dagang', 'type' => 'income', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => $user->id, 'name' => '🎁 Lainnya', 'type' => 'income', 'created_at' => now(), 'updated_at' => now()],
        ];
        \App\Models\Category::insert($defaultCategories);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
