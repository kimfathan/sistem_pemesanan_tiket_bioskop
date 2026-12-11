<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Controller pengelolaan User (khusus ADMIN).
 */
class UserController extends Controller
{
    public function index(): View
    {
        $users = User::withCount('bookings')->latest()->get();

        return view('dashboard.users.index', ['users' => $users]);
    }

    public function create(): View
    {
        return view('dashboard.users.form', ['user' => new User]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Password di-hash oleh Laravel (lihat cast 'password' => 'hashed' di model User).
        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('dashboard.users.form', ['user' => $user]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        // Password kosong = biarkan password lama.
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        // Jangan sampai admin menghapus akunnya sendiri.
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}
