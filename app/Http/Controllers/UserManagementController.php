<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserManagementRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        return view('users.index', [
            'users' => User::with('role')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('users.form', [
            'user' => new User(),
            'roles' => Role::orderBy('display_name')->get(),
        ]);
    }

    public function store(UserManagementRequest $request, AuditLogService $auditLogService): RedirectResponse
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        $auditLogService->record('create_user', $user, 'Membuat user.');

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('users.form', [
            'user' => $user,
            'roles' => Role::orderBy('display_name')->get(),
        ]);
    }

    public function update(UserManagementRequest $request, User $user, AuditLogService $auditLogService): RedirectResponse
    {
        $data = $request->validated();

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);
        $auditLogService->record('update_user', $user, 'Mengubah user.');

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user, AuditLogService $auditLogService): RedirectResponse
    {
        if ($user->is(auth()->user())) {
            return back()->withErrors(['user' => 'User yang sedang login tidak dapat dihapus.']);
        }

        $auditLogService->record('delete_user', $user, 'Menghapus user.');
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}

