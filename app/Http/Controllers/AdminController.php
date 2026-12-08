<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

// Semua route di controller ini dilindungi middleware role:admin (lihat routes/web.php)
class AdminController extends Controller
{
    public function users()
    {
        $users = User::withCount('calculations')->orderBy('created_at')->get();

        return view('admin.users', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate(['role' => 'required|in:' . implode(',', User::ROLES)]);

        abort_if($user->id === $request->user()->id, 403, 'Tidak bisa mengubah peran akun sendiri.');

        $user->update($data);

        return back()->with('status', "Peran {$user->name} diubah.");
    }

    public function destroyUser(Request $request, User $user)
    {
        abort_if($user->id === $request->user()->id, 403, 'Tidak bisa menghapus akun sendiri.');

        $user->delete();

        return back()->with('status', 'Pengguna dihapus.');
    }

    // Log yang ditulis oleh trigger database
    public function logs()
    {
        $logs = ActivityLog::with('user:id,name')->latest('id')->limit(200)->get();

        return view('admin.logs', compact('logs'));
    }
}
