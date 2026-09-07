<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\QueryException;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();

        return view('admin.users.index', compact('users'));
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'Akun yang sedang digunakan tidak dapat dihapus.'
            );
        }

        try {
            $user->delete();

            return redirect()
                ->route('admin.users.index')
                ->with('success', 'Pengguna berhasil dihapus.');
        } catch (QueryException $e) {
            return back()->with(
                'error',
                'Pengguna tidak dapat dihapus karena masih memiliki data terkait.'
            );
        }
    }
}