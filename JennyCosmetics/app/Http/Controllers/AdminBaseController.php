<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AdminBaseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->checkAdminAccess();
    }

    protected function checkAdminAccess()
    {
        $adminEmail = 'admin@jennycosmetics.com';
        $adminPassword = 'admin12345'; // Yahan apna password set karein
        
        if (Auth::user()->email !== $adminEmail) {
            abort(403, 'Unauthorized access.');
        }
    }
}
