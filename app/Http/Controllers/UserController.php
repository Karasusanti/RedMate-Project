<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $role = trim((string) $request->query('role', ''));
        $status = $request->query('status');

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('grade_class', 'like', "%{$search}%");
                });
            })
            ->when(in_array($role, ['pelatih', 'murid', 'guest'], true), fn ($q) => $q->where('role', $role))
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->orderBy('role')
            ->orderBy('username')
            ->get();

        $trashedUsers = User::onlyTrashed()->latest('deleted_at')->get();

        return view('pelatih.users.index', compact('users', 'trashedUsers', 'search', 'role', 'status'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'min:4', 'max:100', 'alpha_dash', 'unique:ms_users,username'],
            'email' => ['required', 'email', 'max:150', 'unique:ms_users,email'],
            'password' => ['required', 'string', 'min:8', 'max:32'],
            'role' => ['required', 'in:pelatih,murid,guest'],
            'grade_class' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'grade_class' => $validated['grade_class'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('coach.users.index')->with('success', 'Data pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('pelatih.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'min:4', 'max:100', 'alpha_dash', Rule::unique('ms_users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('ms_users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'max:32'],
            'role' => ['required', 'in:pelatih,murid,guest'],
            'grade_class' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $payload = [
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'grade_class' => $validated['grade_class'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        return redirect()->route('coach.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.']);
        }

        $user->delete();

        return redirect()->route('coach.users.index')->with('success', 'Pengguna dihapus sementara dan dapat dipulihkan.');
    }

    public function restore(int $id): RedirectResponse
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->route('coach.users.index')->with('success', 'Data pengguna berhasil dipulihkan.');
    }
}
