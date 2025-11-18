<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function admin()
    {
        return view('admin.dashboard');
    }

    public function customer()
    {
        return view('customer.dashboard');
    }

    public function vendor()
    {
        return view('vendor.dashboard');
    }
}
