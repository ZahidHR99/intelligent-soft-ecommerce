<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     *
     * This controller is protected by the 'admin' middleware,
     * which ensures only users with admin role can access it.
     */
    public function dashboard()
    {
        return view('admin.dashboard');
    }
}
