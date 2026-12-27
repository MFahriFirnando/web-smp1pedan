<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserFormRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * User & role management (PRD §4.4, §12.1): admin accounts are created by
 * a Super Administrator — there is no public self-registration. Each
 * person uses an individual account; shared credentials are prohibited.
 */
class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->with('roles')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('q'), fn ($query) => $query->where(fn ($q) => $q
                ->where('name', 'like', '%'.$request->string('q').'%')
                ->orWhere('email', 'like', '%'.$request->string('q').'%')))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', [
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }

    public function store(UserFormRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'status' => $data['status'],
            'mfa_enabled' => $data['mfa_enabled'] ?? false,
        ]);

        $user->roles()->sync($data['roles']);

        $auditLogger->log('user.created', $user, [
            'roles' => Role::query()->whereIn('id', $data['roles'])->pluck('slug')->all(),
        ]);

        return redirect()
            ->route('admin.users.edit', $user)
            ->with('success', 'Akun administrator baru dibuat.');
    }

    public function show(User $user): View
    {
        return view('admin.users.show', [
            'user' => $user->load('roles.permissions'),
        ]);
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user->load('roles'),
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UserFormRequest $request, User $user, AuditLogger $auditLogger): RedirectResponse
    {
        $data = $request->validated();

        $user->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'status' => $data['status'],
        ]);

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        $user->roles()->sync($data['roles']);

        $auditLogger->log('user.updated', $user, [
            'roles' => Role::query()->whereIn('id', $data['roles'])->pluck('slug')->all(),
        ]);

        return back()->with('success', 'Akun administrator diperbarui.');
    }

    public function destroy(User $user, AuditLogger $auditLogger): RedirectResponse
    {
        // Prefer disabling over deleting so the audit trail stays intact.
        $user->update(['status' => 'disabled']);

        $auditLogger->log('user.disabled', $user);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun dinonaktifkan (bukan dihapus).');
    }
}
