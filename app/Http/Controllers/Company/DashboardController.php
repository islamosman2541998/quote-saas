<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Quotation;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        abort_unless(auth()->user()->can('dashboard.view'), 403);

        $stats = [
            'total_quotations' => Quotation::count(),
            'total_customers' => Customer::count(),
            'total_products' => Product::count(),
            'total_quotation_value' => Quotation::sum('grand_total'),
        ];

        $recentQuotations = Quotation::with(['customer', 'template', 'creator'])
            ->latest('quotation_date')
            ->limit(10)
            ->get();

        return view('dashboard', compact('stats', 'recentQuotations'));
    }
}
