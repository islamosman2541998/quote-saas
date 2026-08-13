<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'total_companies' => Company::count(),
            'active_companies' => Company::where('status', 'active')->count(),
            'suspended_companies' => Company::where('status', 'suspended')->count(),
            'total_users' => User::where('is_super_admin', false)->count(),
            'total_customers' => Customer::withoutGlobalScopes()->count(),
            'total_products' => Product::withoutGlobalScopes()->count(),
            'total_quotations' => Quotation::withoutGlobalScopes()->count(),
        ];

        $recentCompanies = Company::withCount(['users', 'quotations'])
            ->with(['users' => fn ($q) => $q->oldest('id')->limit(1)])
            ->latest()
            ->limit(10)
            ->get();

        return view('super-admin.dashboard', compact('stats', 'recentCompanies'));
    }
}
