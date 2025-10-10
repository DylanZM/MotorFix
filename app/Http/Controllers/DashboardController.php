<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // rutas del dashboard de los usuarios por roles 
    public function admin()
    {
        return view('dashboard.admin');
    }

    public function user()
    {
        return view('dashboard.user');
    }

    public function mechanic()
    {
        return view('dashboard.mechanic');
    }
}