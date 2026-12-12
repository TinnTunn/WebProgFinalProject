<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $role = Auth::user()->role;

        if ($role == 'admin') {
            return redirect('/report');
        }

        if ($role == 'penjual') {
            return redirect('/order/incoming');
        }

        return redirect('/');
    }
}
