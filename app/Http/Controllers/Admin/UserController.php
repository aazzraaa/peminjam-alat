<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LogAktivitasService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(): Response
    {
        $users = User::orderBy('id_user', 'desc')->get();

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'unique:user,username'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:admin,petugas,peminjam'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $user = User::create([
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => $validated['status'],
        ]);

        LogAktivitasService::catat(
            'Menambahkan user: ' . $user->nama .
            ' (' . $user->username . ')'
        );

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function update(
        Request $request,
        User $user
    ): RedirectResponse {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => [
                'required',
                'string',
                'max:50',
                'unique:user,username,' . $user->id_user . ',id_user',
            ],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', 'in:admin,petugas,peminjam'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $namaLama = $user->nama;
        $usernameLama = $user->username;

        $data = [
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'role' => $validated['role'],
            'status' => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make(
                $validated['password']
            );
        }

        $user->update($data);

        LogAktivitasService::catat(
            'Mengubah user: ' .
            $namaLama .
            ' (' . $usernameLama . ') menjadi ' .
            $user->nama .
            ' (' . $user->username . ')'
        );

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if (Auth::user()?->id_user === $user->id_user) {
            return back()->with(
                'error',
                'User yang sedang login tidak dapat dihapus.'
            );
        }

        $namaUser = $user->nama;
        $usernameUser = $user->username;

        $user->delete();

        LogAktivitasService::catat(
            'Menghapus user: ' .
            $namaUser .
            ' (' . $usernameUser . ')'
        );

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}