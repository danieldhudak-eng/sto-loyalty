<?php

declare(strict_types=1);

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $customer = auth()->user()->customer;

        return view('customer.dashboard', compact('customer'));
    }
}
