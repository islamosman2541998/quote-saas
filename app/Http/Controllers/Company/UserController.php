<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $users = User::query()
            ->where('company_id', auth()->user()->company_id)
            ->with('roles')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('company.users.index', compact('users'));
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        $roles = Role::where('company_id', auth()->user()->company_id)->orderBy('name')->get();

        return view('company.users.create', compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', Rule::exists('roles', 'name')->where('company_id', auth()->user()->company_id)],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'status' => 'active',
            'created_by' => auth()->id(),
        ]);

        $user->assignRole($validated['role']);

        return redirect()->route('company.users.index')
            ->with('success', app()->getLocale() === 'ar' ? 'تم إنشاء المستخدم بنجاح.' : 'User created successfully.');
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        $roles = Role::where('company_id', auth()->user()->company_id)->orderBy('name')->get();

        return view('company.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', 'string', Rule::exists('roles', 'name')->where('company_id', auth()->user()->company_id)],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $user->syncRoles([$validated['role']]);

        return redirect()->route('company.users.index')
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث المستخدم.' : 'User updated.');
    }

    public function activate(User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $user->update(['status' => 'active']);

        return back()->with('success', app()->getLocale() === 'ar' ? 'تم تفعيل المستخدم.' : 'User activated.');
    }

    public function deactivate(User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        if ($user->id === auth()->id()) {
            return back()->with('error', app()->getLocale() === 'ar' ? 'لا يمكنك إيقاف حسابك الخاص.' : 'You cannot deactivate your own account.');
        }

        $user->update(['status' => 'inactive']);

        return back()->with('success', app()->getLocale() === 'ar' ? 'تم إيقاف المستخدم.' : 'User deactivated.');
    }

    public function resetPassword(User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        Password::sendResetLink(['email' => $user->email]);

        return back()->with('success', app()->getLocale() === 'ar' ? 'تم إرسال رابط إعادة تعيين كلمة المرور.' : 'Password reset link sent.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        $user->delete();

        return redirect()->route('company.users.index')
            ->with('success', app()->getLocale() === 'ar' ? 'تم حذف المستخدم.' : 'User deleted.');
    }
}
