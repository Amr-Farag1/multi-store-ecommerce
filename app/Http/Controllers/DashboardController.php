<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
// dd('Dashboard Controller');
        return view('dashboard.index');
    }
}
