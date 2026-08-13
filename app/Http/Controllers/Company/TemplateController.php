<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function index(): View
    {
        $this->authorize('templates.view');

        return view('company.templates.index');
    }
}
