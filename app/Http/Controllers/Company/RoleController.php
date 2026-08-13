<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use Database\Seeders\PermissionSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Role::class);

        $roles = Role::where('company_id', auth()->user()->company_id)
            ->withCount('users')
            ->orderBy('name')
            ->get();

        return view('company.roles.index', compact('roles'));
    }

    public function create(): View
    {
        $this->authorize('create', Role::class);

        $permissions = $this->groupedPermissions();

        return view('company.roles.create', compact('permissions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Role::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->where('company_id', auth()->user()->company_id)],
            'permissions' => ['array'],
            'permissions.*' => ['string', Rule::in(PermissionSeeder::PERMISSIONS)],
        ]);

        $role = Role::create(['name' => $validated['name'], 'guard_name' => 'web']);
        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()->route('company.roles.index')
            ->with('success', app()->getLocale() === 'ar' ? 'تم إنشاء الدور بنجاح.' : 'Role created successfully.');
    }

    public function edit(Role $role): View
    {
        $this->authorize('update', $role);

        $permissions = $this->groupedPermissions();
        $assigned = $role->permissions->pluck('name')->all();

        return view('company.roles.edit', compact('role', 'permissions', 'assigned'));
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $this->authorize('update', $role);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->where('company_id', auth()->user()->company_id)->ignore($role->id)],
            'permissions' => ['array'],
            'permissions.*' => ['string', Rule::in(PermissionSeeder::PERMISSIONS)],
        ]);

        $role->update(['name' => $validated['name']]);
        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()->route('company.roles.index')
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث الدور.' : 'Role updated.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        $this->authorize('delete', $role);

        if ($role->users()->exists()) {
            return back()->with('error', app()->getLocale() === 'ar'
                ? 'لا يمكن حذف دور مرتبط بمستخدمين. أعد تعيين المستخدمين أولًا.'
                : 'Cannot delete a role assigned to users. Reassign those users first.');
        }

        $role->delete();

        return redirect()->route('company.roles.index')
            ->with('success', app()->getLocale() === 'ar' ? 'تم حذف الدور.' : 'Role deleted.');
    }

    private function groupedPermissions(): array
    {
        $permissions = Permission::whereIn('name', PermissionSeeder::PERMISSIONS)->get();

        return $permissions->groupBy(fn (Permission $permission) => explode('.', $permission->name)[0])->all();
    }
}
