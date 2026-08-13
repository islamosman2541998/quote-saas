<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Actions\CreateDefaultCompanyRoles;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanySequence;
use App\Models\CompanySetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\PermissionRegistrar;

class CompanyController extends Controller
{
    public function index(Request $request): View
    {
        $companies = Company::query()
            ->withCount('users')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('super-admin.companies.index', compact('companies'));
    }

    public function create(): View
    {
        return view('super-admin.companies.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'admin_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($validated) {
            $company = Company::create([
                'name' => $validated['name'],
                'slug' => $this->generateUniqueSlug($validated['name']),
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'status' => 'active',
            ]);

            CompanySetting::create([
                'company_id' => $company->id,
                'email' => $validated['email'] ?? null,
            ]);

            CompanySequence::create([
                'company_id' => $company->id,
                'last_quotation_number' => 0,
            ]);

            $admin = User::create([
                'company_id' => $company->id,
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'password' => Hash::make($validated['admin_password']),
                'status' => 'active',
            ]);

            app(CreateDefaultCompanyRoles::class)->execute($company);

            $registrar = app(PermissionRegistrar::class);
            $previousTeamId = $registrar->getPermissionsTeamId();
            $registrar->setPermissionsTeamId($company->id);
            $admin->assignRole('Company Admin');
            $registrar->setPermissionsTeamId($previousTeamId);
        });

        return redirect()->route('super-admin.companies.index')
            ->with('success', app()->getLocale() === 'ar' ? 'تم إنشاء الشركة بنجاح.' : 'Company created successfully.');
    }

    public function edit(Company $company): View
    {
        return view('super-admin.companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'slug' => [
                'required', 'string', 'max:255', 'alpha_dash',
                Rule::unique('companies', 'slug')->ignore($company->id),
            ],
        ]);

        $company->update($validated);

        return redirect()->route('super-admin.companies.index')
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث بيانات الشركة.' : 'Company updated.');
    }

    public function activate(Company $company): RedirectResponse
    {
        $company->update(['status' => 'active']);

        return back()->with('success', app()->getLocale() === 'ar' ? 'تم تفعيل الشركة.' : 'Company activated.');
    }

    public function suspend(Company $company): RedirectResponse
    {
        $company->update(['status' => 'suspended']);

        return back()->with('success', app()->getLocale() === 'ar' ? 'تم إيقاف الشركة.' : 'Company suspended.');
    }

    private function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'company';
        $slug = $base;
        $i = 1;

        while (Company::withTrashed()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
