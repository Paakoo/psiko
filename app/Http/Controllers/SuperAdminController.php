<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SuperAdminController extends Controller
{
    /**
     * Tampilkan dasbor
     */
    public function dashboard()
    {
        $admins = User::where('role', 'admin')->latest()->get();
        $totalAdmins = $admins->count();
        $totalPeserta = User::where('role', 'peserta')->count();
        
        return view('superadmin.dashboard', compact('admins', 'totalAdmins', 'totalPeserta'));
    }

    /**
     * Tampilkan formulir untuk membuat admin
     */
    public function createAdmin()
    {
        return view('superadmin.create-admin');
    }

    /**
     * Simpan admin baru
     */
    public function storeAdmin(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
        ]);

        return redirect()->route('superadmin.dashboard')
            ->with('success', 'Admin berhasil ditambahkan!');
    }

    /**
     * Tampilkan formulir edit admin
     */
    public function editAdmin(User $user)
    {
        if ($user->role !== 'admin') {
            return redirect()->route('superadmin.dashboard')
                ->with('error', 'User ini bukan admin!');
        }

        return view('superadmin.edit-admin', compact('user'));
    }

    /**
     * Perbarui admin
     */
    public function updateAdmin(Request $request, User $user)
    {
        if ($user->role !== 'admin') {
            return redirect()->route('superadmin.dashboard')
                ->with('error', 'User ini bukan admin!');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('superadmin.dashboard')
            ->with('success', 'Admin berhasil diupdate!');
    }

    /**
     * Hapus admin
     */
    public function deleteAdmin(User $user)
    {
        if ($user->role !== 'admin') {
            return redirect()->route('superadmin.dashboard')
                ->with('error', 'User ini bukan admin!');
        }

        $user->delete();

        return redirect()->route('superadmin.dashboard')
            ->with('success', 'Admin berhasil dihapus!');
    }

    /**
     * Tampilkan daftar peserta
     */
    public function pesertaIndex()
    {
        $peserta = User::where('role', 'peserta')->latest()->get();
        
        return view('superadmin.peserta.index', compact('peserta'));
    }

    /**
     * Tampilkan formulir untuk membuat peserta
     */
    public function pesertaCreate()
    {
        return view('superadmin.peserta.create');
    }

    /**
     * Simpan peserta baru
     */
    public function pesertaStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'peserta',
        ]);

        return redirect()->route('superadmin.peserta.index')
            ->with('success', 'Peserta berhasil ditambahkan!');
    }

    /**
     * Tampilkan formulir edit peserta
     */
    public function pesertaEdit(User $user)
    {
        if ($user->role !== 'peserta') {
            return redirect()->route('superadmin.peserta.index')
                ->with('error', 'User ini bukan peserta!');
        }

        return view('superadmin.peserta.edit', compact('user'));
    }

    /**
     * Perbarui peserta
     */
    public function pesertaUpdate(Request $request, User $user)
    {
        if ($user->role !== 'peserta') {
            return redirect()->route('superadmin.peserta.index')
                ->with('error', 'User ini bukan peserta!');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('superadmin.peserta.index')
            ->with('success', 'Peserta berhasil diupdate!');
    }

    /**
     * Hapus peserta
     */
    public function pesertaDelete(User $user)
    {
        if ($user->role !== 'peserta') {
            return redirect()->route('superadmin.peserta.index')
                ->with('error', 'User ini bukan peserta!');
        }

        $user->delete();

        return redirect()->route('superadmin.peserta.index')
            ->with('success', 'Peserta berhasil dihapus!');
    }
}
