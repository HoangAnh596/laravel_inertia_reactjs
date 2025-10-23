<?php

namespace App\Http\Controllers\Backend\V1;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        
    }

    public function index(Request $request)
    {
        return Inertia::render('dashboard');
    }
}
