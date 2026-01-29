<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function showCustomers()
    {
        $customers = Customer::all();
        return view('admin.customers', compact('customers'));
    }
}
