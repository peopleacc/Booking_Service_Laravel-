<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index()
    {
        $customer = Customer::find(Session::get('user_id'));
        return view('customer.dashboard', compact('customer'));
    }
}
