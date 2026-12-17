<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserManagementController extends Controller
{
    /**
     * Menampilkan daftar seluruh pengguna.
     */
    public function index()
    {
        $users = User::orderByRaw(
            "CASE WHEN role = 'admin' THEN 0 ELSE 1 END"
        )
        ->orderBy('name')
        ->get();

        return view('users.index', compact('users'));
    }

    /**
     * Mengubah role pengguna.
     */
    public function updateRole(Request $request, $id)
    {
        $validated = $request->validate([
            'role' => [
                'required',
                'in:user,admin',
            ],
        ], [
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Pilihan role tidak valid.',
        ]);

        $targetUser = User::findOrFail($id);

        // Admin tidak boleh mengubah role akun sendiri.
        if ($targetUser->id === Auth::id()) {
            return back()->with(
                'error',
                'Anda tidak dapat mengubah peran akun Anda sendiri.'
            );
        }

        $hasil = DB::transaction(function () use (
            $targetUser,
            $validated
        ) {
            // Kunci data Admin untuk mencegah perubahan bersamaan.
            $jumlahAdmin = User::where('role', 'admin')
                ->lockForUpdate()
                ->count();

            // Cegah penghapusan hak Admin terakhir.
            if (
                $targetUser->role === 'admin' &&
                $validated['role'] !== 'admin' &&
                $jumlahAdmin <= 1
            ) {
                return false;
            }

            $targetUser->update([
                'role' => $validated['role'],
            ]);

            return true;
        });

        if (!$hasil) {
            return back()->with(
                'error',
                'Perubahan ditolak. Sistem harus memiliki minimal satu akun Administrator.'
            );
        }

        $roleLabel = $validated['role'] === 'admin'
            ? 'Administrator'
            : 'Staf / Pengguna';

        return back()->with(
            'success',
            "Peran akun {$targetUser->name} berhasil diubah menjadi {$roleLabel}."
        );
    }

    /**
     * Menghapus akun pengguna.
     */
    public function destroy($id)
    {
        $targetUser = User::findOrFail($id);

        // Akun yang sedang digunakan tidak boleh dihapus.
        if ($targetUser->id === Auth::id()) {
            return back()->with(
                'error',
                'Anda tidak dapat menghapus akun yang sedang digunakan.'
            );
        }

        $nama = $targetUser->name;

        $berhasil = DB::transaction(function () use ($targetUser) {
            $jumlahAdmin = User::where('role', 'admin')
                ->lockForUpdate()
                ->count();

            // Admin terakhir tidak boleh dihapus.
            if (
                $targetUser->role === 'admin' &&
                $jumlahAdmin <= 1
            ) {
                return false;
            }

            $targetUser->delete();

            return true;
        });

        if (!$berhasil) {
            return back()->with(
                'error',
                'Akun Administrator terakhir tidak dapat dihapus.'
            );
        }

        return back()->with(
            'success',
            "Akun {$nama} berhasil dihapus dari sistem."
        );
    }
}
